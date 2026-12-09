<?php
/**
 * Product catalogue block.
 *
 * Everything works as a normal HTML form: tabs are links, filters are tick
 * boxes in a GET form, so the page works without JavaScript. catalogue.js
 * adds conveniences: applying filters on change, the mobile filter sheet
 * and its live "Show N products" count.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 * @var string              $content    Inner blocks: the promo card.
 * @var WP_Block            $block      Block instance.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters in a public GET form.
$request         = catalogue_request( $_GET );
$queried         = get_queried_object_id();
$request['base'] = $queried ? get_permalink( $queried ) : catalogue_url();
$data            = catalogue_query( $request );

$has_filters = (bool) $request['filters'];
$promo       = trim( (string) $content );
$show_promo  = '' !== $promo && ! $has_filters && '' === $request['q'] && $data['total'] >= 5;
$per_page    = max( 1, (int) ( $attributes['perPage'] ?? 11 ) ) + ( $show_promo ? 0 : 1 );
$show_all    = 'all' === $request['show'] || $data['total'] <= $per_page;
$visible     = $show_all ? $data['results'] : array_slice( $data['results'], 0, $per_page );

$labels = array(
	'series'    => __( 'Series', 'polan-thailand-core' ),
	'condition' => __( 'Hair condition', 'polan-thailand-core' ),
	'format'    => __( 'Format', 'polan-thailand-core' ),
);

/* translators: %s: number of products. */
$count_text = sprintf( _n( '%s product', '%s products', $data['total'], 'polan-thailand-core' ), number_format_i18n( $data['total'] ) );

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'polan-catalogue',
		'id'    => 'catalogue',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<nav class="polan-tabs" aria-label="<?php esc_attr_e( 'Product categories', 'polan-thailand-core' ); ?>">
		<ul class="polan-tabs__list">
			<?php
			$tabs = array_merge(
				array(
					(object) array(
						'slug' => '',
						'name' => __( 'All', 'polan-thailand-core' ),
					),
				),
				ordered_terms( 'polan_product_category' )
			);
			foreach ( $tabs as $tab ) :
				$current = $tab->slug === $request['type'];
				$count   = $data['tab_counts'][ $tab->slug ] ?? 0;
				$href    = catalogue_link(
					$request,
					array_merge(
						array_fill_keys( array_keys( filter_taxonomies() ), null ),
						array(
							'type' => $tab->slug,
							'show' => null,
						)
					)
				);
				?>
				<li class="polan-tabs__item">
					<a class="polan-tabs__link" href="<?php echo esc_url( $href . '#catalogue' ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>>
						<span class="polan-tabs__name"><?php echo esc_html( $tab->name ); ?></span>
						<span class="polan-tabs__count"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<form class="polan-catalogue__form" method="get" action="<?php echo esc_url( $request['base'] ); ?>#catalogue" data-index="<?php echo esc_attr( wp_json_encode( $data['index'] ) ); ?>">
		<?php if ( '' !== $request['type'] ) : ?>
			<input type="hidden" name="type" value="<?php echo esc_attr( $request['type'] ); ?>">
		<?php endif; ?>
		<?php if ( '' !== $request['q'] ) : ?>
			<input type="hidden" name="q" value="<?php echo esc_attr( $request['q'] ); ?>">
		<?php endif; ?>

		<div class="polan-catalogue__body">
			<div class="polan-filters" id="polan-filters" role="group" aria-labelledby="polan-filters-title">
				<div class="polan-filters__head">
					<h2 class="polan-filters__title" id="polan-filters-title"><?php esc_html_e( 'Filter', 'polan-thailand-core' ); ?></h2>
					<?php if ( $has_filters ) : ?>
						<a class="polan-filters__clear" href="<?php echo esc_url( catalogue_link( $request, array_fill_keys( array_keys( filter_taxonomies() ), null ) ) . '#catalogue' ); ?>"><?php esc_html_e( 'Clear all', 'polan-thailand-core' ); ?></a>
					<?php endif; ?>
					<button class="polan-filters__close" type="button" hidden>
						<span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'polan-thailand-core' ); ?></span>
					</button>
				</div>

				<?php
				foreach ( filter_taxonomies() as $key => $taxonomy ) :
					$selected = $request['filters'][ $key ] ?? array();
					$options  = array_filter(
						ordered_terms( $taxonomy ),
						static fn( $term ) => ! empty( $data['facet_counts'][ $key ][ $term->slug ] ) || in_array( $term->slug, $selected, true )
					);
					if ( ! $options ) {
						continue;
					}
					?>
					<details class="polan-filter" open>
						<summary class="polan-filter__summary"><?php echo esc_html( $labels[ $key ] ); ?></summary>
						<fieldset class="polan-filter__options">
							<legend class="screen-reader-text"><?php echo esc_html( $labels[ $key ] ); ?></legend>
							<?php foreach ( $options as $term ) : ?>
								<label class="polan-check">
									<input class="polan-check__input" type="checkbox" name="<?php echo esc_attr( $key ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>" data-group="<?php echo esc_attr( $key ); ?>"<?php checked( in_array( $term->slug, $selected, true ) ); ?>>
									<span class="polan-check__label"><?php echo esc_html( $term->name ); ?></span>
									<span class="polan-check__count"><?php echo esc_html( number_format_i18n( $data['facet_counts'][ $key ][ $term->slug ] ?? 0 ) ); ?></span>
								</label>
							<?php endforeach; ?>
						</fieldset>
					</details>
				<?php endforeach; ?>

				<div class="polan-filters__actions">
					<?php if ( $has_filters ) : ?>
						<a class="polan-button polan-button--outline polan-filters__clear-mobile" href="<?php echo esc_url( catalogue_link( $request, array_fill_keys( array_keys( filter_taxonomies() ), null ) ) . '#catalogue' ); ?>"><?php esc_html_e( 'Clear all', 'polan-thailand-core' ); ?></a>
					<?php endif; ?>
					<button class="polan-button polan-filters__apply" type="submit" data-label-one="<?php esc_attr_e( 'Show 1 product', 'polan-thailand-core' ); ?>" data-label-many="<?php /* translators: %s: number of products. */ esc_attr_e( 'Show %s products', 'polan-thailand-core' ); ?>" data-label-none="<?php esc_attr_e( 'No matching products', 'polan-thailand-core' ); ?>">
						<?php esc_html_e( 'Apply filters', 'polan-thailand-core' ); ?>
					</button>
				</div>
			</div>

			<div class="polan-results">
				<div class="polan-results__toolbar">
					<button class="polan-button polan-button--outline polan-filters-toggle" type="button" aria-controls="polan-filters" aria-expanded="false" hidden>
						<?php esc_html_e( 'Filter', 'polan-thailand-core' ); ?>
						<?php if ( $has_filters ) : ?>
							<span class="polan-filters-toggle__count"><?php echo esc_html( number_format_i18n( array_sum( array_map( 'count', $request['filters'] ) ) ) ); ?></span>
						<?php endif; ?>
					</button>
					<p class="polan-results__count" aria-live="polite"><?php echo esc_html( $count_text ); ?>
						<?php if ( '' !== $request['q'] ) : ?>
							<span class="polan-results__query">
								<?php
								/* translators: %s: search words. */
								printf( esc_html__( 'for “%s”', 'polan-thailand-core' ), esc_html( $request['q'] ) );
								?>
								<a href="<?php echo esc_url( catalogue_link( $request, array( 'q' => null ) ) . '#catalogue' ); ?>"><?php esc_html_e( 'Clear search', 'polan-thailand-core' ); ?></a>
							</span>
						<?php endif; ?>
					</p>
					<label class="polan-sort">
						<span class="polan-sort__label"><?php esc_html_e( 'Sort by', 'polan-thailand-core' ); ?></span>
						<select class="polan-sort__select" name="sort">
							<?php foreach ( sort_options() as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $request['sort'], $value ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<button class="polan-button polan-button--outline polan-sort__apply" type="submit"><?php esc_html_e( 'Apply', 'polan-thailand-core' ); ?></button>
				</div>

				<?php if ( $visible ) : ?>
					<div class="polan-grid">
						<?php
						foreach ( $visible as $index => $product ) {
							echo product_card( $product, array( 'order' => $index * 2 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in product_card().
						}
						if ( $show_promo ) {
							echo '<div class="polan-grid__promo">' . $promo . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered block content.
						}
						?>
					</div>
				<?php else : ?>
					<div class="polan-empty">
						<h2 class="polan-empty__title"><?php esc_html_e( 'No products match.', 'polan-thailand-core' ); ?></h2>
						<p class="polan-empty__text"><?php esc_html_e( 'Try removing a filter or searching for something else.', 'polan-thailand-core' ); ?></p>
						<a class="polan-button polan-button--outline" href="<?php echo esc_url( $request['base'] . '#catalogue' ); ?>"><?php esc_html_e( 'Show all products', 'polan-thailand-core' ); ?></a>
					</div>
				<?php endif; ?>

				<?php if ( ! $show_all ) : ?>
					<div class="polan-results__more">
						<a class="polan-button polan-button--outline" href="<?php echo esc_url( catalogue_link( $request, array( 'show' => 'all' ) ) . '#catalogue' ); ?>">
							<?php
							/* translators: %s: number of products. */
							printf( esc_html__( 'Show all %s products', 'polan-thailand-core' ), esc_html( number_format_i18n( $data['total'] ) ) );
							?>
						</a>
						<p class="polan-results__showing">
							<?php
							/* translators: 1: products shown, 2: total products. */
							printf( esc_html__( 'Showing %1$s of %2$s', 'polan-thailand-core' ), esc_html( number_format_i18n( count( $visible ) ) ), esc_html( number_format_i18n( $data['total'] ) ) );
							?>
						</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</form>
</div>
