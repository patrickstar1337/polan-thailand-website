<?php
/**
 * Product search box. Submits to the catalogue page; keeps the current
 * category tab and sort order.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search form.
$request = catalogue_request( $_GET );
$label   = '' !== ( $attributes['label'] ?? '' ) ? $attributes['label'] : __( 'Search products', 'polan-thailand-core' );
$id      = wp_unique_id( 'polan-search-' );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-search' ) );
?>
<form <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> role="search" method="get" action="<?php echo esc_url( catalogue_url() ); ?>#catalogue">
	<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
	<input class="polan-search__input" id="<?php echo esc_attr( $id ); ?>" type="search" name="q" value="<?php echo esc_attr( $request['q'] ); ?>" placeholder="<?php echo esc_attr( $label ); ?>" autocomplete="off" maxlength="80">
	<?php if ( '' !== $request['type'] ) : ?>
		<input type="hidden" name="type" value="<?php echo esc_attr( $request['type'] ); ?>">
	<?php endif; ?>
	<?php if ( 'category' !== $request['sort'] ) : ?>
		<input type="hidden" name="sort" value="<?php echo esc_attr( $request['sort'] ); ?>">
	<?php endif; ?>
	<button class="polan-search__submit" type="submit"><span class="screen-reader-text"><?php esc_html_e( 'Search', 'polan-thailand-core' ); ?></span></button>
</form>
