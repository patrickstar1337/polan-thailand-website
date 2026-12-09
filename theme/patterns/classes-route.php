<?php
/**
 * Title: Classes · From China to Thailand
 * Slug: polan-thailand/classes-route
 * Categories: polan-sections
 * Description: Where Guo Jing has taught, ending with his first stage demonstration in Thailand.
 *
 * @package PolanThailand
 */

$stops = array(
	array( 'China', 'Courses across the country, 2009–2017' ),
	array( 'Vietnam', 'Ho Chi Minh City and Hanoi' ),
	array( 'Malaysia', 'Courses' ),
	array( 'Singapore', 'Two lectures in a row' ),
	array( 'Japan', 'Tokyo' ),
	array( 'South Korea', 'Seoul, 2024' ),
	array( 'Taiwan', 'September 2024' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-route-section","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-route-section has-white-background-color has-background"><!-- wp:group {"className":"polan-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading">From China to Thailand.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-section-head__body"} -->
<p class="polan-section-head__body">Guo Jing has taught across Asia. In May 2025 he took the stage in Thailand for the first time.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-stops","layout":{"type":"default"}} -->
<div class="wp-block-group polan-stops">
<?php foreach ( $stops as $stop ) : ?>
<!-- wp:group {"className":"polan-stop","layout":{"type":"default"}} -->
<div class="wp-block-group polan-stop"><!-- wp:heading {"level":3,"className":"polan-stop__place"} -->
<h3 class="wp-block-heading polan-stop__place"><?php echo esc_html( $stop[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-stop__detail"} -->
<p class="polan-stop__detail"><?php echo esc_html( $stop[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>

<!-- wp:group {"className":"polan-stop polan-stop--current","backgroundColor":"butter","textColor":"ink","layout":{"type":"default"}} -->
<div class="wp-block-group polan-stop polan-stop--current has-ink-color has-butter-background-color has-text-color has-background"><!-- wp:heading {"level":3,"className":"polan-stop__place"} -->
<h3 class="wp-block-heading polan-stop__place">Thailand</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-stop__detail"} -->
<p class="polan-stop__detail">May 2025, Guo Jing’s first stage demonstration in Thailand</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
