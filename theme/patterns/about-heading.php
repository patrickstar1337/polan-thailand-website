<?php
/**
 * Title: About · Page heading
 * Slug: polan-thailand/about-heading
 * Categories: polan-sections
 * Description: Page title and intro beside it, then a wide photo.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-page-head polan-page-head--photo","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-page-head polan-page-head--photo"><!-- wp:group {"className":"polan-page-head__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-page-head__row"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">About POLAN</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-intro"} -->
<p class="is-style-intro">POLAN is a professional hair colour brand, launched in 2023 by hairstylist and educator Guo Jing. It makes colour, lightener, developer and care for salons, and teaches stylists to use them.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-page-head__photo"} -->
<figure class="wp-block-image size-full polan-page-head__photo"><img src="<?php echo image( 'education-stage.jpg' ); ?>" alt="The POLAN team demonstrating on a model in front of a seated audience"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
