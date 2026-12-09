<?php
/**
 * Product shades block: large colour fields for a product's named shades,
 * as in the foam mousse section of the home page. Each field links to the
 * product.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$found   = products_by_slug( array( (string) ( $attributes['product'] ?? '' ) ) );
$product = $found[0] ?? null;

if ( ! $product || ! $product['shades'] ) {
	echo editor_placeholder( __( 'Choose a published product that has named shades.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-shade-fields' ) );
?>
<ul <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( '%s shades', 'polan-thailand-core' ), $product['title'] ) ); ?>">
	<?php foreach ( $product['shades'] as $shade ) : ?>
		<li class="polan-shade-fields__item" style="--polan-shade:<?php echo esc_attr( $shade['color'] ?: '#D8D4CD' ); ?>">
			<a class="polan-shade-fields__link" href="<?php echo esc_url( $product['url'] ); ?>">
				<span class="polan-shade-fields__hole" aria-hidden="true"></span>
				<span class="polan-shade-fields__name"><?php echo esc_html( $shade['name'] ); ?></span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
