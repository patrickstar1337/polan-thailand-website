<?php
/**
 * Title: Home · Hero
 * Slug: polan-thailand/home-hero
 * Categories: polan-sections
 * Description: Headline, intro, two entry cards and the founder photo pair.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-hero"><!-- wp:group {"className":"polan-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-hero__grid"><!-- wp:heading {"level":1,"className":"polan-hero__title"} -->
<h1 class="wp-block-heading polan-hero__title">Hair colour, and the classes to master it.</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"polan-hero__support","layout":{"type":"default"}} -->
<div class="wp-block-group polan-hero__support"><!-- wp:paragraph {"className":"polan-hero__intro"} -->
<p class="polan-hero__intro">POLAN makes professional colour, lightener, developer and care for salons, and teaches stylists to use them in hands-on courses and stage demonstrations.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"polan-entries","layout":{"type":"default"}} -->
<div class="wp-block-group polan-entries"><!-- wp:group {"className":"polan-entry","backgroundColor":"ink","textColor":"paper","layout":{"type":"default"}} -->
<div class="wp-block-group polan-entry has-paper-color has-ink-background-color has-text-color has-background"><!-- wp:paragraph {"className":"polan-entry__title"} -->
<p class="polan-entry__title"><a href="<?php echo url( '/products/' ); ?>">Products</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-entry__text"} -->
<p class="polan-entry__text">Colour, lightener, developer and aftercare</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-entry","backgroundColor":"navy","textColor":"paper","layout":{"type":"default"}} -->
<div class="wp-block-group polan-entry has-paper-color has-navy-background-color has-text-color has-background"><!-- wp:paragraph {"className":"polan-entry__title"} -->
<p class="polan-entry__title"><a href="<?php echo url( '/classes/' ); ?>">Classes</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-entry__text"} -->
<p class="polan-entry__text">Hands-on courses and stage demonstrations</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-diptych","layout":{"type":"default"}} -->
<div class="wp-block-group polan-diptych"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-diptych__main polan-label-photo"} -->
<figure class="wp-block-image size-full polan-diptych__main polan-label-photo"><img src="<?php echo image( 'guo-jing-portrait.jpg' ); ?>" alt="Portrait of Guo Jing"/><figcaption class="wp-element-caption"><strong>Guo Jing</strong> Founder of POLAN · hairstylist and educator</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-diptych__side polan-label-photo"} -->
<figure class="wp-block-image size-full polan-diptych__side polan-label-photo"><img src="<?php echo image( 'intense-color-smears.jpg' ); ?>" alt="Smears of Intense Color hair dye cream"/><figcaption class="wp-element-caption"><strong>Intense Color</strong> Hair dye cream</figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
