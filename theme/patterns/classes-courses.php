<?php
/**
 * Title: Classes · What the courses cover
 * Slug: polan-thailand/classes-courses
 * Categories: polan-sections
 * Description: The course topics, each with a colour swatch and its teachers.
 *
 * @package PolanThailand
 */

$topics = array(
	array( 'butter', 'Bleaching and lightening', 'Ruishen, ZiYu' ),
	array( 'pigment-copper', 'Highlights and balayage', 'ZiYu' ),
	array( 'pigment-wine', 'Commercial colour mixing', 'ZiYu' ),
	array( 'pigment-rose', 'Subtle trend colours', 'CC' ),
	array( 'rust', 'Everyday colour and shampoo-in dye', 'Zihao' ),
	array( 'pigment-indigo', 'Stage colour demonstrations', 'Guo Jing' ),
	array( 'pigment-ice', 'Video and live streaming for salons', 'Awei' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-index-section","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-index-section has-white-background-color has-background"><!-- wp:group {"className":"polan-aside-grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-aside-grid"><!-- wp:group {"className":"polan-aside-grid__intro","layout":{"type":"default"}} -->
<div class="wp-block-group polan-aside-grid__intro"><!-- wp:heading -->
<h2 class="wp-block-heading">What the courses cover.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every topic is led by the teacher on the POLAN team who specialises in it.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Thai course list to confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-index","layout":{"type":"default"}} -->
<div class="wp-block-group polan-index">
<?php foreach ( $topics as $topic ) : ?>
<!-- wp:group {"className":"polan-index__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-index__row"><!-- wp:paragraph {"className":"polan-swatch","backgroundColor":"<?php echo esc_attr( $topic[0] ); ?>"} -->
<p class="polan-swatch has-<?php echo esc_attr( $topic[0] ); ?>-background-color has-background"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"polan-index__title"} -->
<h3 class="wp-block-heading polan-index__title"><?php echo esc_html( $topic[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-index__detail"} -->
<p class="polan-index__detail"><?php echo esc_html( $topic[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
