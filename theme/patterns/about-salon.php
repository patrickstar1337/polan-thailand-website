<?php
/**
 * Title: About · GL Salon
 * Slug: polan-thailand/about-salon
 * Categories: polan-sections
 * Description: POLAN's technical base, with two facts and a photo.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-salon","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-salon"><!-- wp:group {"className":"polan-salon__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-salon__row"><!-- wp:group {"className":"polan-salon__copy","layout":{"type":"default"}} -->
<div class="wp-block-group polan-salon__copy"><!-- wp:group {"className":"polan-salon__heading","layout":{"type":"default"}} -->
<div class="wp-block-group polan-salon__heading"><!-- wp:heading -->
<h2 class="wp-block-heading">Tested in a working salon first.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>GL Salon in Hefei is POLAN’s technical base. New POLAN products are tested there before they launch.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-facts-row polan-facts-row--two","layout":{"type":"default"}} -->
<div class="wp-block-group polan-facts-row polan-facts-row--two"><!-- wp:group {"className":"polan-fact","layout":{"type":"default"}} -->
<div class="wp-block-group polan-fact"><!-- wp:paragraph {"className":"polan-fact__value"} -->
<p class="polan-fact__value">2018</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-fact__text"} -->
<p class="polan-fact__text">Opened in Hefei on 8 November</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-fact","layout":{"type":"default"}} -->
<div class="wp-block-group polan-fact"><!-- wp:paragraph {"className":"polan-fact__value"} -->
<p class="polan-fact__value">600 m²</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-fact__text"} -->
<p class="polan-fact__text">Grown from a 40 m² first space</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-salon__photo"} -->
<figure class="wp-block-image size-full polan-salon__photo"><img src="<?php echo image( 'gl-salon.jpg' ); ?>" alt="The entrance of GL Salon"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
