<?php
/**
 * Title: Home · Foam mousse shades
 * Slug: polan-thailand/home-mousse
 * Categories: polan-sections
 * Description: The six mousse shades as colour fields, read from the product.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-mousse","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-mousse has-white-background-color has-background"><!-- wp:group {"className":"polan-mousse__grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-mousse__grid"><!-- wp:group {"className":"polan-mousse__copy","layout":{"type":"default"}} -->
<div class="wp-block-group polan-mousse__copy"><!-- wp:heading -->
<h2 class="wp-block-heading">Foam hair dye mousse, in six shades.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-mousse__body"} -->
<p class="polan-mousse__body">Six named shades, from soft Nude Pink to Milk-tea Brown, each in its own bottle.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"polan-actions polan-mousse__actions","layout":{"type":"default"}} -->
<div class="wp-block-group polan-actions polan-mousse__actions"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-arrow"} -->
<div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo url( '/products/foam-hair-dye-mousse/' ); ?>">See the mousse shades</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Thai availability to confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-mousse__photo"} -->
<figure class="wp-block-image size-full polan-mousse__photo"><img src="<?php echo image( 'foam-mousse-ice-blue.jpg' ); ?>" alt="A bottle of POLAN foam hair dye mousse in Ice Blue"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:polan/product-shades {"product":"foam-hair-dye-mousse"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
