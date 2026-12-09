<?php
/**
 * Title: Classes · Three ways to learn
 * Slug: polan-thailand/classes-formats
 * Categories: polan-sections
 * Description: Courses, stage demonstrations and further study in China, each with a photo.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;

$formats = array(
	array( '01', 'Courses', 'Technique courses in colour and lightening, run by the POLAN technical team in a seminar hall.', 'classes-lecture-hall.jpg', 'Stylists filming a demonstration in a lecture hall', '' ),
	array( '02', 'Stage demonstrations', 'Guo Jing and the team colour models live on stage, in front of the whole hall.', 'guo-jing-stage.jpg', 'Guo Jing working on a model’s hair on a dark stage', '' ),
	array( '03', 'Further study in China', 'Advanced study at GL Salon in Hefei, the salon Guo Jing runs as POLAN’s technical base.', 'gl-salon.jpg', 'The entrance of GL Salon', 'For Thai stylists: to confirm' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-formats","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-formats"><!-- wp:group {"className":"polan-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading">Three ways to learn with POLAN.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-section-head__body"} -->
<p class="polan-section-head__body">From a seat in a seminar hall to a session at POLAN’s own salon in China.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-cards-3","layout":{"type":"default"}} -->
<div class="wp-block-group polan-cards-3">
<?php foreach ( $formats as $format ) : ?>
<!-- wp:group {"className":"polan-format","layout":{"type":"default"}} -->
<div class="wp-block-group polan-format"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo image( $format[3] ); ?>" alt="<?php echo esc_attr( $format[4] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"polan-format__title"} -->
<h3 class="wp-block-heading polan-format__title"><span class="polan-num"><?php echo esc_html( $format[0] ); ?></span> <?php echo esc_html( $format[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-format__text"} -->
<p class="polan-format__text"><?php echo esc_html( $format[2] ); ?></p>
<!-- /wp:paragraph --><?php if ( $format[5] ) : ?>

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm"><?php echo esc_html( $format[5] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
