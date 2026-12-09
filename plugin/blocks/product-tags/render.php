<?php
/**
 * Product tags: category, series or hair condition, and format, each
 * linking to the catalogue filtered by it.
 *
 * @package PolanCore
 *
 * @var WP_Block $block Block instance.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$product = context_product( $block );
if ( ! $product ) {
	echo editor_placeholder( __( 'Product tags appear here on product pages.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$links = array();
foreach ( array( 'type', 'series', 'condition', 'format' ) as $key ) {
	foreach ( $product['terms'][ $key ] as $term ) {
		$args    = 'type' === $key ? array( 'type' => $term->slug ) : array( $key . '[]' => $term->slug );
		$links[] = array(
			'name' => $term->name,
			'url'  => catalogue_url( $args ),
		);
	}
}
if ( ! $links ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-tags polan-tags--links' ) );
?>
<ul <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> aria-label="<?php esc_attr_e( 'Product tags', 'polan-thailand-core' ); ?>">
	<?php foreach ( $links as $link ) : ?>
		<li class="polan-tag"><a href="<?php echo esc_url( $link['url'] . '#catalogue' ); ?>"><?php echo esc_html( $link['name'] ); ?></a></li>
	<?php endforeach; ?>
</ul>
