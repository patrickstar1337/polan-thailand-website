<?php
/**
 * Related products: other published products in the same category.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 * @var WP_Block            $block      Block instance.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$product = context_product( $block );
if ( ! $product ) {
	echo editor_placeholder( __( 'Related products appear here on product pages.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$category = first_term( $product, 'type' );
if ( ! $category ) {
	return;
}

$count = max( 1, min( 8, (int) ( $attributes['count'] ?? 4 ) ) );
$posts = get_posts(
	array(
		'post_type'      => POST_TYPE,
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'post__not_in'   => array( $product['id'] ),
		'no_found_rows'  => true,
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small catalogue.
		'tax_query'      => array(
			array(
				'taxonomy' => 'polan_product_category',
				'field'    => 'term_id',
				'terms'    => $category->term_id,
			),
		),
	)
);
$related = array_values( array_filter( array_map( __NAMESPACE__ . '\product_data', $posts ) ) );
usort( $related, sort_callback( 'category' ) );
$related = array_slice( $related, 0, $count );

if ( ! $related ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-related' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> aria-labelledby="polan-related-title">
	<div class="polan-related__head">
		<h2 class="polan-related__title" id="polan-related-title">
			<?php
			/* translators: %s: category name. */
			echo esc_html( sprintf( __( 'More in %s', 'polan-thailand-core' ), $category->name ) );
			?>
		</h2>
		<a class="polan-arrow-link" href="<?php echo esc_url( catalogue_url( array( 'type' => $category->slug ) ) . '#catalogue' ); ?>">
			<?php
			/* translators: %s: category name. */
			echo esc_html( sprintf( __( 'View all %s', 'polan-thailand-core' ), $category->name ) );
			?>
		</a>
	</div>
	<div class="polan-related__grid">
		<?php
		foreach ( $related as $item ) {
			echo product_card( $item, array( 'show_tags' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in product_card().
		}
		?>
	</div>
</section>
