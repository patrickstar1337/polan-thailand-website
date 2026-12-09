<?php
/**
 * Title: About · What POLAN makes
 * Slug: polan-thailand/about-range
 * Categories: polan-sections
 * Description: The five product categories, each linking to its tab in Products.
 *
 * @package PolanThailand
 */

use function PolanThailand\url;

$categories = array(
	array( 'butter', 'Lightener', 'Bleaching powder for healthy, resistant and damaged hair', 'lightener' ),
	array( 'pigment-wine', 'Colour', 'Hair dye cream in two series, swatch books and foam mousse', 'colour' ),
	array( 'pigment-ice', 'Developer', 'Oxidant cream from 1% to 12%, one for each dye series', 'developer' ),
	array( 'pigment-sage', 'Care', 'Repair serum, hair mask, shampoos and sprays', 'care' ),
	array( 'pigment-indigo', 'Tools', 'Dye brush, mixing bowl and salon hair dryer', 'tools' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-index-section","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-index-section has-white-background-color has-background"><!-- wp:group {"className":"polan-aside-grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-aside-grid"><!-- wp:group {"className":"polan-aside-grid__intro","layout":{"type":"default"}} -->
<div class="wp-block-group polan-aside-grid__intro"><!-- wp:heading -->
<h2 class="wp-block-heading">What POLAN makes.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Everything for the salon colour service, in the order you use it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-index polan-index--links","layout":{"type":"default"}} -->
<div class="wp-block-group polan-index polan-index--links">
<?php foreach ( $categories as $category ) : ?>
<!-- wp:group {"className":"polan-index__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-index__row"><!-- wp:paragraph {"className":"polan-swatch","backgroundColor":"<?php echo esc_attr( $category[0] ); ?>"} -->
<p class="polan-swatch has-<?php echo esc_attr( $category[0] ); ?>-background-color has-background"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"polan-index__title"} -->
<h3 class="wp-block-heading polan-index__title"><a href="<?php echo url( '/products/?type=' . $category[3] . '#catalogue' ); ?>"><?php echo esc_html( $category[1] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-index__detail"} -->
<p class="polan-index__detail"><?php echo esc_html( $category[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
