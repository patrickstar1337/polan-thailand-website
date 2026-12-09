<?php
/**
 * Product feature block: one step of the colour service on the home page
 * (Lighten, Colour, Develop, Care) with a few chosen products.
 *
 * The products are stored by slug, so the block keeps working when the
 * site is moved. Drafts and deleted products are simply left out.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$products = products_by_slug( (array) ( $attributes['products'] ?? array() ) );
if ( ! $products ) {
	echo editor_placeholder( __( 'Choose published products for this feature in the block settings.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$image_from = $products[0];
if ( ! empty( $attributes['imageProduct'] ) ) {
	foreach ( $products as $product ) {
		if ( $product['slug'] === $attributes['imageProduct'] ) {
			$image_from = $product;
		}
	}
}

$step    = (string) ( $attributes['step'] ?? '' );
$label   = (string) ( $attributes['label'] ?? '' );
$title   = (string) ( $attributes['title'] ?? '' );
$note    = (string) ( $attributes['note'] ?? '' );
$display = 'options' === ( $attributes['display'] ?? 'list' ) ? 'options' : 'list';
$detail  = (string) ( $attributes['detail'] ?? 'summary' );

/**
 * The short detail shown at the end of a list row.
 *
 * @param array<string,mixed> $product Product.
 */
$row_detail = static function ( array $product ) use ( $detail ): string {
	if ( 'term' === $detail ) {
		$term = first_term( $product, 'condition' ) ?? first_term( $product, 'series' );
		if ( $term ) {
			return $term->name;
		}
	}
	if ( 'size' === $detail && '' !== $product['size'] ) {
		return $product['size'];
	}
	return '' !== $product['summary'] ? $product['summary'] : $product['size'];
};

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-feature polan-feature--' . $display ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php if ( '' !== $label ) : ?>
		<h3 class="polan-feature__step">
			<?php if ( '' !== $step ) : ?>
				<span class="polan-feature__number"><?php echo esc_html( $step ); ?></span>
			<?php endif; ?>
			<span class="polan-feature__label"><?php echo esc_html( $label ); ?></span>
		</h3>
	<?php endif; ?>

	<a class="polan-feature__media" href="<?php echo esc_url( $image_from['url'] ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo product_image( $image_from, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in product_image(). ?>
	</a>

	<?php if ( '' !== $title ) : ?>
		<?php
		// With strength buttons there is no list of product links, so the
		// title links to the products of this category in the catalogue.
		$category = 'options' === $display ? first_term( $products[0], 'type' ) : null;
		?>
		<p class="polan-feature__title">
			<?php if ( $category ) : ?>
				<a href="<?php echo esc_url( catalogue_url( array( 'type' => $category->slug ) ) . '#catalogue' ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $title ); ?>
			<?php endif; ?>
		</p>
	<?php endif; ?>

	<?php if ( 'options' === $display ) : ?>
		<?php
		$options = $products[0]['options'];
		if ( $options ) :
			?>
			<ul class="polan-pills" aria-label="<?php esc_attr_e( 'Strengths', 'polan-thailand-core' ); ?>">
				<?php foreach ( $options as $option ) : ?>
					<li class="polan-pill"><?php echo esc_html( $option ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php else : ?>
		<ul class="polan-spec-list">
			<?php foreach ( $products as $product ) : ?>
				<li class="polan-spec-list__row">
					<a class="polan-spec-list__link" href="<?php echo esc_url( $product['url'] ); ?>">
						<?php if ( $product['accent'] ) : ?>
							<span class="polan-spec-list__dot" style="--polan-dot:<?php echo esc_attr( $product['accent'] ); ?>" aria-hidden="true"></span>
						<?php endif; ?>
						<span class="polan-spec-list__name"><?php echo esc_html( $product['short_name'] ); ?></span>
						<span class="polan-spec-list__detail"><?php echo esc_html( $row_detail( $product ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( '' !== $note ) : ?>
		<p class="polan-feature__note"><?php echo esc_html( $note ); ?></p>
	<?php endif; ?>
</div>
