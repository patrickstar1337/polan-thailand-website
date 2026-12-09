<?php
/**
 * WP-CLI command: wp polan seed
 *
 * Fills an empty site with the starting catalogue and pages. Safe to run
 * again: every record it creates is tagged with a seed key, and anything
 * that already exists (in any status, even in the Bin) is left alone, so
 * staff edits are never overwritten and nothing is duplicated.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * Seed POLAN content.
 */
class Seed_Command {

	/**
	 * Create the starting products, product categories, pages and settings.
	 *
	 * Existing records are never changed. Run it again after adding a product
	 * to seed/products.json and only the new product is created.
	 *
	 * ## OPTIONS
	 *
	 * [--images=<folder>]
	 * : Folder with the product photos named in seed/products.json.
	 * Defaults to design/concept-shade-index-guo-jing/assets/products in the repository.
	 *
	 * [--skip-pages]
	 * : Do not create the Home, Products, Classes, About and Journal pages.
	 *
	 * [--skip-settings]
	 * : Do not set the home page, posts page, catalogue page or permalinks.
	 *
	 * ## EXAMPLES
	 *
	 *     studio wp polan seed
	 *     studio wp polan seed --skip-pages
	 *
	 * @param array<int,string>    $args       Positional arguments.
	 * @param array<string,string> $assoc_args Options.
	 */
	public function seed( array $args, array $assoc_args ): void {
		$file = POLAN_CORE_DIR . 'seed/products.json';
		$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		if ( ! is_array( $data ) ) {
			\WP_CLI::error( 'Could not read seed/products.json.' );
		}

		$images = $assoc_args['images'] ?? dirname( (string) realpath( POLAN_CORE_DIR ) ) . '/design/concept-shade-index-guo-jing/assets/products';

		$this->seed_terms( $data['terms'] ?? array() );
		$this->seed_products( $data['products'] ?? array(), $images );

		if ( empty( $assoc_args['skip-pages'] ) ) {
			$this->seed_pages();
		}
		if ( empty( $assoc_args['skip-settings'] ) ) {
			$this->seed_settings();
		}

		\WP_CLI::success( 'Seed finished.' );
	}

	/**
	 * Terms are matched by slug; existing terms keep their names and order.
	 *
	 * @param array<string,array<int,array<string,mixed>>> $groups Terms by taxonomy key.
	 */
	private function seed_terms( array $groups ): void {
		$map = taxonomies();
		foreach ( $groups as $key => $terms ) {
			if ( empty( $map[ $key ] ) ) {
				\WP_CLI::warning( "Unknown taxonomy key {$key}." );
				continue;
			}
			foreach ( $terms as $term ) {
				if ( get_term_by( 'slug', $term['slug'], $map[ $key ] ) ) {
					continue;
				}
				$made = wp_insert_term( $term['name'], $map[ $key ], array( 'slug' => $term['slug'] ) );
				if ( is_wp_error( $made ) ) {
					\WP_CLI::warning( "{$term['name']}: " . $made->get_error_message() );
					continue;
				}
				update_term_meta( $made['term_id'], 'polan_order', (int) ( $term['order'] ?? 0 ) );
				\WP_CLI::log( "Created {$key} {$term['name']}." );
			}
		}
	}

	/**
	 * Products are matched by their seed key.
	 *
	 * @param array<int,array<string,mixed>> $products Products.
	 * @param string                         $images   Photo folder.
	 */
	private function seed_products( array $products, string $images ): void {
		$created = 0;
		foreach ( $products as $item ) {
			$key = 'product:' . $item['key'];
			if ( $this->find_by_seed_key( $key, POST_TYPE ) ) {
				continue;
			}

			$content = implode(
				"\n\n",
				array_map(
					static fn( $p ) => "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->",
					(array) ( $item['content'] ?? array() )
				)
			);

			$post_id = wp_insert_post(
				array(
					'post_type'    => POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_name'    => $item['slug'],
					'post_excerpt' => $item['excerpt'] ?? '',
					'post_content' => $content,
					'menu_order'   => (int) ( $item['order'] ?? 0 ),
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				\WP_CLI::warning( "{$item['title']}: " . $post_id->get_error_message() );
				continue;
			}
			update_post_meta( $post_id, '_polan_seed_key', $key );

			foreach ( (array) ( $item['meta'] ?? array() ) as $meta_key => $value ) {
				if ( array_key_exists( $meta_key, meta_fields() ) ) {
					update_post_meta( $post_id, $meta_key, $value );
				}
			}

			$map = taxonomies();
			foreach ( (array) ( $item['terms'] ?? array() ) as $tax_key => $slugs ) {
				if ( ! empty( $map[ $tax_key ] ) ) {
					wp_set_object_terms( $post_id, (array) $slugs, $map[ $tax_key ] );
				}
			}

			if ( ! empty( $item['image'] ) ) {
				$image_id = $this->import_image( trailingslashit( $images ) . $item['image'], $item['title'], $post_id );
				if ( $image_id ) {
					set_post_thumbnail( $post_id, $image_id );
				}
			}

			++$created;
			\WP_CLI::log( "Created product {$item['title']}." );
		}
		\WP_CLI::log( sprintf( '%d new products, %d already there.', $created, count( $products ) - $created ) );
	}

	/**
	 * Copy a photo into the Media Library once.
	 *
	 * @param string $path    Source file.
	 * @param string $alt     Alt text.
	 * @param int    $post_id Product the photo belongs to.
	 * @return int Attachment ID, or 0.
	 */
	private function import_image( string $path, string $alt, int $post_id ): int {
		$key      = 'image:' . basename( $path );
		$existing = $this->find_by_seed_key( $key, 'attachment' );
		if ( $existing ) {
			return $existing;
		}
		if ( ! is_readable( $path ) ) {
			\WP_CLI::warning( "Photo not found: {$path}" );
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// media_handle_sideload() moves the file, so give it a copy.
		$tmp = wp_tempnam( basename( $path ) );
		copy( $path, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => basename( $path ),
				'tmp_name' => $tmp,
			),
			$post_id,
			$alt
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			\WP_CLI::warning( basename( $path ) . ': ' . $id->get_error_message() );
			return 0;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		update_post_meta( $id, '_polan_seed_key', $key );
		return (int) $id;
	}

	/**
	 * Pages are built from the theme's page patterns, so their content is
	 * ordinary blocks that staff edit in the block editor. A page is skipped
	 * if it was seeded before or a page already uses its address.
	 */
	private function seed_pages(): void {
		foreach ( $this->pages() as $slug => $page ) {
			$key = 'page:' . $slug;
			if ( $this->find_by_seed_key( $key, 'page' ) || get_page_by_path( $slug ) ) {
				continue;
			}

			$content = '';
			if ( ! empty( $page['pattern'] ) ) {
				$content = $this->pattern_content( $page['pattern'] );
				if ( '' === $content ) {
					\WP_CLI::warning( "Pattern {$page['pattern']} not found. Is the polan-thailand theme active?" );
					continue;
				}
			}

			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $slug,
					'post_content' => $content,
					'menu_order'   => $page['order'],
					// Pages built from designed sections carry their own heading.
					'page_template' => $page['pattern'] ? 'page-sections' : '',
				),
				true
			);
			if ( is_wp_error( $page_id ) ) {
				\WP_CLI::warning( "{$page['title']}: " . $page_id->get_error_message() );
				continue;
			}
			update_post_meta( $page_id, '_polan_seed_key', $key );
			\WP_CLI::log( "Created page {$page['title']}." );
		}
	}

	/**
	 * The pages and the theme pattern each starts from.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	private function pages(): array {
		return array(
			'home'     => array(
				'title'   => 'Home',
				'pattern' => 'polan-thailand/page-home',
				'order'   => 0,
			),
			'products' => array(
				'title'   => 'Products',
				'pattern' => 'polan-thailand/page-products',
				'order'   => 1,
			),
			'classes'  => array(
				'title'   => 'Classes',
				'pattern' => 'polan-thailand/page-classes',
				'order'   => 2,
			),
			'about'    => array(
				'title'   => 'About',
				'pattern' => 'polan-thailand/page-about',
				'order'   => 3,
			),
			'journal'  => array(
				'title'   => 'Journal',
				'pattern' => '',
				'order'   => 4,
			),
		);
	}

	/**
	 * A registered pattern's blocks, with any patterns inside it expanded,
	 * so the page holds its own copy of every block.
	 *
	 * @param string $name  Pattern name.
	 * @param int    $depth Nesting guard.
	 */
	private function pattern_content( string $name, int $depth = 0 ): string {
		$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( $name );
		if ( ! $pattern || $depth > 5 ) {
			return '';
		}
		return (string) preg_replace_callback(
			'#<!-- wp:pattern \{"slug":"([^"]+)"\} /-->#',
			fn( $m ) => $this->pattern_content( $m[1], $depth + 1 ),
			$pattern['content']
		);
	}

	/**
	 * Point WordPress at the seeded pages. Settings staff have already
	 * chosen are kept.
	 */
	private function seed_settings(): void {
		$home     = get_page_by_path( 'home' );
		$journal  = get_page_by_path( 'journal' );
		$products = get_page_by_path( 'products' );

		if ( $home && ! (int) get_option( 'page_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
			\WP_CLI::log( 'Home page set.' );
		}
		if ( $journal && ! (int) get_option( 'page_for_posts' ) ) {
			update_option( 'page_for_posts', $journal->ID );
			\WP_CLI::log( 'Journal set as the posts page.' );
		}
		if ( $products && ! (int) get_option( 'polan_catalogue_page' ) ) {
			update_option( 'polan_catalogue_page', $products->ID );
			\WP_CLI::log( 'Products set as the catalogue page.' );
		}
		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
			\WP_CLI::log( 'Permalinks set to /%postname%/.' );
		}
		flush_rewrite_rules();
	}

	/**
	 * Find a record created by an earlier seed, in any status.
	 *
	 * @param string $key       Seed key.
	 * @param string $post_type Post type.
	 * @return int Post ID, or 0.
	 */
	private function find_by_seed_key( string $key, string $post_type ): int {
		$ids = get_posts(
			array(
				'post_type'        => $post_type,
				'post_status'      => 'any,trash,auto-draft',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_query -- Run once from the command line.
				'meta_query'       => array(
					array(
						'key'   => '_polan_seed_key',
						'value' => $key,
					),
				),
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}
}

\WP_CLI::add_command( 'polan', __NAMESPACE__ . '\Seed_Command' );
