<?php
/**
 * Title: About · Guo Jing
 * Slug: polan-thailand/about-founder
 * Categories: polan-sections
 * Description: Guo Jing's portrait, story, quote and timeline.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"tagName":"section","anchor":"guo-jing","align":"full","className":"polan-section polan-story polan-story--portrait","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section id="guo-jing" class="wp-block-group alignfull polan-section polan-story polan-story--portrait has-white-background-color has-background"><!-- wp:group {"className":"polan-story__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-story__row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"polan-story__photo"} -->
<figure class="wp-block-image size-full polan-story__photo"><img src="<?php echo image( 'guo-jing-portrait.jpg' ); ?>" alt="Portrait of Guo Jing"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"polan-story__copy","layout":{"type":"default"}} -->
<div class="wp-block-group polan-story__copy"><!-- wp:group {"className":"polan-story__heading","layout":{"type":"default"}} -->
<div class="wp-block-group polan-story__heading"><!-- wp:heading -->
<h2 class="wp-block-heading">From leading hairstylist to education leader.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Guo Jing entered the beauty industry in 2009 to study hairdressing. In 2017 he turned from the salon chair to education, and has since taught courses and stage demonstrations across Asia. He launched POLAN in 2023.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:quote {"className":"polan-quote"} -->
<blockquote class="wp-block-quote polan-quote"><!-- wp:paragraph -->
<p>“My mission is to convey professional hair dyeing knowledge to more people, making beauty within easy reach.”</p>
<!-- /wp:paragraph --><cite>Guo Jing, founder of POLAN</cite></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo url( '/classes/' ); ?>">See where POLAN has taught</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"polan-thailand/timeline"} /--></section>
<!-- /wp:group -->
