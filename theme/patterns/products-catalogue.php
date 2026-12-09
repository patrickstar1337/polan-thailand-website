<?php
/**
 * Title: Products · Catalogue
 * Slug: polan-thailand/products-catalogue
 * Categories: polan-sections
 * Description: Category tabs, filters and the product grid, read from Products, with a promo card for classes.
 *
 * @package PolanThailand
 */

use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-catalogue-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-catalogue-section"><!-- wp:polan/product-catalogue -->
<!-- wp:group {"className":"polan-promo-card","backgroundColor":"navy","textColor":"paper","layout":{"type":"default"}} -->
<div class="wp-block-group polan-promo-card has-paper-color has-navy-background-color has-text-color has-background"><!-- wp:group {"className":"polan-promo-card__copy","layout":{"type":"default"}} -->
<div class="wp-block-group polan-promo-card__copy"><!-- wp:heading {"className":"polan-promo-card__title"} -->
<h2 class="wp-block-heading polan-promo-card__title">Learn to use it in class.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>POLAN educators teach colour, lightening and care with these products, in hands-on courses and stage demonstrations.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-promo-card__actions","layout":{"type":"default"}} -->
<div class="wp-block-group polan-promo-card__actions"><!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Thai class dates to confirm</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light-arrow"} -->
<div class="wp-block-button is-style-light-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo url( '/classes/#register' ); ?>">Ask about classes</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:polan/product-catalogue --></section>
<!-- /wp:group -->
