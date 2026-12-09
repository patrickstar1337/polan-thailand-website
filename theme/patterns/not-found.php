<?php
/**
 * Title: Page not found
 * Slug: polan-thailand/not-found
 * Inserter: false
 * Description: Message and links shown when an address does not exist.
 *
 * @package PolanThailand
 */

use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-page-head polan-not-found","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-page-head polan-not-found"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">This page does not exist.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-intro"} -->
<p class="is-style-intro">The address may have changed. Try the products or the home page.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo url( '/products/' ); ?>">Browse products</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo url( '/' ); ?>">Go to the home page</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
