<?php
/**
 * Title: Home · Classes
 * Slug: polan-thailand/home-education
 * Categories: polan-sections
 * Description: Navy section with class photos, the places POLAN has taught and a link to Thai classes.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-education","backgroundColor":"navy","textColor":"paper","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-education has-paper-color has-navy-background-color has-text-color has-background"><!-- wp:group {"className":"polan-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading">Classes, from the chair to the stage.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-section-head__body"} -->
<p class="polan-section-head__body">POLAN courses and stage demonstrations have run in cities across Asia, from hands-on sessions to full halls.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-photo-set","layout":{"type":"default"}} -->
<div class="wp-block-group polan-photo-set"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-photo-set__main"} -->
<figure class="wp-block-image size-full polan-photo-set__main"><img src="<?php echo image( 'education-stage.jpg' ); ?>" alt="The POLAN team demonstrating on a model in front of a seated audience"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-photo-set__small"} -->
<figure class="wp-block-image size-full polan-photo-set__small"><img src="<?php echo image( 'education-hands-on.jpg' ); ?>" alt="A full audience at a POLAN stage event"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-photo-set__small"} -->
<figure class="wp-block-image size-full polan-photo-set__small"><img src="<?php echo image( 'education-lecture.jpg' ); ?>" alt="A speaker addressing a packed seminar hall"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-education__foot","layout":{"type":"default"}} -->
<div class="wp-block-group polan-education__foot"><!-- wp:pattern {"slug":"polan-thailand/places"} /-->

<!-- wp:group {"className":"polan-actions","layout":{"type":"default"}} -->
<div class="wp-block-group polan-actions"><!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Thai class dates to confirm</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light-arrow"} -->
<div class="wp-block-button is-style-light-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo url( '/classes/#register' ); ?>">Ask about classes in Thailand</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
