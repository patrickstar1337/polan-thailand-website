<?php
/**
 * Title: Home · The colour service
 * Slug: polan-thailand/home-colour-service
 * Categories: polan-sections
 * Description: Four steps (lighten, colour, develop, care) with products read from Products.
 *
 * @package PolanThailand
 */

use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-service","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-service"><!-- wp:group {"className":"polan-section-head polan-section-head--link","layout":{"type":"default"}} -->
<div class="wp-block-group polan-section-head polan-section-head--link"><!-- wp:heading -->
<h2 class="wp-block-heading">The colour service, in the order you use it.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-arrow-link polan-section-head__link"} -->
<p class="is-style-arrow-link polan-section-head__link"><a href="<?php echo url( '/products/' ); ?>">View all products</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-service__steps","layout":{"type":"default"}} -->
<div class="wp-block-group polan-service__steps"><!-- wp:polan/product-feature {"step":"1","label":"Lighten","title":"Hair bleaching powder, 1000 g","products":["hair-bleaching-powder-orange","hair-bleaching-powder-blue","hair-bleaching-powder-purple"],"detail":"term"} /-->

<!-- wp:polan/product-feature {"step":"2","label":"Colour","title":"Hair dye cream, two series","products":["delicate-tone-hair-dye-cream","intense-color-hair-dye-cream"],"imageProduct":"intense-color-hair-dye-cream","detail":"size"} /-->

<!-- wp:polan/product-feature {"step":"3","label":"Develop","title":"Hair oxidant cream, 1000 ml","note":"One version for each dye series.","products":["delicate-tone-oxidant-cream","intense-color-oxidant-cream"],"imageProduct":"intense-color-oxidant-cream","display":"options"} /-->

<!-- wp:polan/product-feature {"step":"4","label":"Care","title":"Repair and scalp care","products":["anti-breakage-repair-serum","collagen-silk-protein-mask","scalp-isolation-spray"],"detail":"size"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
