<?php
/**
 * Product details: named shades (if any), then a table of the product's
 * facts. Only facts that are filled in are shown. The last row says what is
 * still to be confirmed for Thailand; its wording is a block setting.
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
	echo editor_placeholder( __( 'Product details appear here on product pages.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$names = static fn( string $key ) => implode( ', ', wp_list_pluck( $product['terms'][ $key ], 'name' ) );

$rows = array(
	__( 'Size', 'polan-thailand-core' )           => $product['size'],
	__( 'Category', 'polan-thailand-core' )       => $names( 'type' ),
	__( 'Series', 'polan-thailand-core' )         => $names( 'series' ),
	__( 'Hair condition', 'polan-thailand-core' ) => $names( 'condition' ),
	__( 'Format', 'polan-thailand-core' )         => $names( 'format' ),
	__( 'Shades', 'polan-thailand-core' )         => $product['shade_count'] ? number_format_i18n( $product['shade_count'] ) : '',
	__( 'Strengths', 'polan-thailand-core' )      => implode( ', ', $product['options'] ),
);
$rows = array_filter( $rows, 'strlen' );

$pending_label = (string) ( $attributes['pendingLabel'] ?? '' );
$pending_value = (string) ( $attributes['pendingValue'] ?? '' );

$shade_count = count( $product['shades'] );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-facts' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php if ( $shade_count ) : ?>
		<div class="polan-facts__shades">
			<h2 class="polan-facts__heading">
				<?php
				/* translators: %s: number of shades. */
				echo esc_html( sprintf( _n( '%s shade', '%s shades', $shade_count, 'polan-thailand-core' ), number_format_i18n( $shade_count ) ) );
				?>
			</h2>
			<ul class="polan-swatches">
				<?php foreach ( $product['shades'] as $shade ) : ?>
					<li class="polan-swatches__item" style="--polan-shade:<?php echo esc_attr( $shade['color'] ?: '#D8D4CD' ); ?>"><?php echo esc_html( $shade['name'] ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<dl class="polan-facts__list">
		<?php foreach ( $rows as $label => $value ) : ?>
			<div class="polan-facts__row">
				<dt><?php echo esc_html( $label ); ?></dt>
				<dd><?php echo esc_html( $value ); ?></dd>
			</div>
		<?php endforeach; ?>
		<?php if ( '' !== $pending_label ) : ?>
			<div class="polan-facts__row">
				<dt><?php echo esc_html( $pending_label ); ?></dt>
				<dd><span class="polan-to-confirm"><?php echo esc_html( $pending_value ); ?></span></dd>
			</div>
		<?php endif; ?>
	</dl>
</div>
