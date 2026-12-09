<?php
/**
 * Title: Product page buttons
 * Slug: polan-thailand/product-actions
 * Inserter: false
 * Description: Salon supply and class buttons on product pages.
 *
 * @package PolanThailand
 */

?>
<!-- wp:buttons {"className":"polan-product__actions"} -->
<div class="wp-block-buttons polan-product__actions"><!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="#pending-salon-enquiries">Ask about salon supply</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo \PolanThailand\url( '/classes/' ); ?>">Learn to use it in class</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
