<?php
/**
 * Title: Home · Guo Jing story
 * Slug: polan-thailand/home-story
 * Categories: polan-sections
 * Description: Stage photo, heading, quote and the four-year timeline.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-story","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-story has-white-background-color has-background"><!-- wp:group {"className":"polan-story__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-story__row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-story__photo"} -->
<figure class="wp-block-image size-full polan-story__photo"><img src="<?php echo image( 'guo-jing-stage.jpg' ); ?>" alt="Guo Jing working on a model's hair on stage"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"polan-story__copy","layout":{"type":"default"}} -->
<div class="wp-block-group polan-story__copy"><!-- wp:heading -->
<h2 class="wp-block-heading">From hairstylist to colour educator.</h2>
<!-- /wp:heading -->

<!-- wp:quote {"className":"polan-quote"} -->
<blockquote class="wp-block-quote polan-quote"><!-- wp:paragraph -->
<p>“My mission is to convey professional hair dyeing knowledge to more people, making beauty within easy reach.”</p>
<!-- /wp:paragraph --><cite>Guo Jing, founder of POLAN</cite></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo url( '/about/#guo-jing' ); ?>">Read Guo Jing’s story</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"polan-thailand/timeline"} /--></section>
<!-- /wp:group -->
