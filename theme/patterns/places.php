<?php
/**
 * Title: Where POLAN has taught
 * Slug: polan-thailand/places
 * Categories: polan-sections
 * Description: A row of country pills, with Thailand highlighted.
 *
 * @package PolanThailand
 */

?>
<!-- wp:group {"className":"polan-places","layout":{"type":"default"}} -->
<div class="wp-block-group polan-places"><!-- wp:paragraph {"className":"polan-places__label"} -->
<p class="polan-places__label">Where POLAN has taught</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-pills"} -->
<ul class="wp-block-list is-style-pills"><?php foreach ( array( 'China', 'Japan', 'Vietnam', 'Malaysia', 'Singapore', 'South Korea', 'Taiwan' ) as $place ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $place ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?><!-- wp:list-item {"className":"is-current"} -->
<li class="is-current">Thailand</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
