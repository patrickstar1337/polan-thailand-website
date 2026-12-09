<?php
/**
 * Breadcrumbs for a product page: Products / Category / Product.
 *
 * @package PolanCore
 *
 * @var WP_Block $block Block instance.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$product = context_product( $block );
if ( ! $product ) {
	echo editor_placeholder( __( 'Breadcrumbs appear here on product pages.', 'polan-thailand-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	return;
}

$category = first_term( $product, 'type' );
$page_id  = (int) get_option( 'polan_catalogue_page', 0 );
$products = $page_id ? get_the_title( $page_id ) : __( 'Products', 'polan-thailand-core' );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-breadcrumbs' ) );
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> aria-label="<?php esc_attr_e( 'Breadcrumb', 'polan-thailand-core' ); ?>">
	<ol class="polan-breadcrumbs__list">
		<li><a href="<?php echo esc_url( catalogue_url() ); ?>"><?php echo esc_html( $products ); ?></a></li>
		<?php if ( $category ) : ?>
			<li><a href="<?php echo esc_url( catalogue_url( array( 'type' => $category->slug ) ) . '#catalogue' ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
		<?php endif; ?>
		<li><span aria-current="page"><?php echo esc_html( $product['title'] ); ?></span></li>
	</ol>
</nav>
