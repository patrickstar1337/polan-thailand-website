<?php
/**
 * Title: Classes · Hero
 * Slug: polan-thailand/classes-hero
 * Categories: polan-sections
 * Description: Navy page heading with a stage photo and the register-interest button.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-split-hero","backgroundColor":"navy","textColor":"paper","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-split-hero has-paper-color has-navy-background-color has-text-color has-background"><!-- wp:group {"className":"polan-split-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-split-hero__grid"><!-- wp:group {"className":"polan-split-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group polan-split-hero__text"><!-- wp:group {"className":"polan-split-hero__heading","layout":{"type":"default"}} -->
<div class="wp-block-group polan-split-hero__heading"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Classes</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-intro"} -->
<p class="is-style-intro">Courses and stage demonstrations in hair colour, taught by Guo Jing and the POLAN technical team.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-actions polan-actions--stack","layout":{"type":"default"}} -->
<div class="wp-block-group polan-actions polan-actions--stack"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light-arrow"} -->
<div class="wp-block-button is-style-light-arrow"><a class="wp-block-button__link wp-element-button" href="#register">Register interest for Thailand</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Thai class dates to confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-split-hero__photo"} -->
<figure class="wp-block-image size-full polan-split-hero__photo"><img src="<?php echo image( 'classes-stage-show.jpg' ); ?>" alt="Models on stage at a POLAN stage demonstration"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
