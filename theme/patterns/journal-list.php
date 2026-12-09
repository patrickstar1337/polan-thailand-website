<?php
/**
 * Title: Journal posts
 * Slug: polan-thailand/journal-list
 * Inserter: false
 * Description: Grid of journal posts with an honest empty state.
 *
 * @package PolanThailand
 */

?>
<!-- wp:query {"queryId":1,"query":{"inherit":true,"perPage":12},"align":"full","className":"polan-journal","layout":{"type":"constrained"}} -->
<div class="wp-block-query alignfull polan-journal"><!-- wp:post-template {"className":"polan-journal__grid","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:post-date {"className":"polan-journal__date"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"className":"polan-journal__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"polan-journal__pages","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"polan-empty-state","layout":{"type":"default"}} -->
<div class="wp-block-group polan-empty-state"><!-- wp:paragraph -->
<p>There are no journal posts yet.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-arrow-link"} -->
<p class="is-style-arrow-link"><a href="<?php echo \PolanThailand\url( '/products/' ); ?>">Browse the products</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
