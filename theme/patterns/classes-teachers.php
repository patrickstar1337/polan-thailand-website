<?php
/**
 * Title: Classes · Teachers
 * Slug: polan-thailand/classes-teachers
 * Categories: polan-sections
 * Description: Guo Jing and the POLAN technical team, with a card about Thai teachers still to confirm.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;

$teachers = array(
	array( 'Guo Jing', 'Founder of POLAN; leads the stage demonstrations', 'guo-jing-portrait.jpg' ),
	array( 'ZiYu', 'Bleaching, highlights, balayage and commercial colour mixing', 'teacher-ziyu.jpg' ),
	array( 'CC', 'Subtle trend colours; runs a hair colouring salon', 'teacher-cc.jpg' ),
	array( 'Ruishen', 'Bleaching specialist; leads POLAN’s bleaching and colour courses and product testing', 'teacher-ruishen.jpg' ),
	array( 'Awei', 'Founder of Hug Coloring; video, live streaming and e-commerce', 'teacher-awei.jpg' ),
	array( 'Zihao', 'Everyday colour and shampoo-in dye techniques', 'teacher-zihao.jpg' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"polan-section polan-teachers-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull polan-section polan-teachers-section"><!-- wp:group {"className":"polan-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading">Taught by Guo Jing and the POLAN technical team.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">Teachers for Thai classes to confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-teachers","layout":{"type":"default"}} -->
<div class="wp-block-group polan-teachers">
<?php foreach ( $teachers as $teacher ) : ?>
<!-- wp:group {"className":"polan-teacher","layout":{"type":"default"}} -->
<div class="wp-block-group polan-teacher"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo image( $teacher[2] ); ?>" alt="Portrait of <?php echo esc_attr( $teacher[0] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"polan-teacher__name"} -->
<h3 class="wp-block-heading polan-teacher__name"><?php echo esc_html( $teacher[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-teacher__role"} -->
<p class="polan-teacher__role"><?php echo esc_html( $teacher[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>

<!-- wp:group {"className":"polan-note-card","backgroundColor":"navy","textColor":"paper","layout":{"type":"default"}} -->
<div class="wp-block-group polan-note-card has-paper-color has-navy-background-color has-text-color has-background"><!-- wp:heading {"level":3,"className":"polan-note-card__title"} -->
<h3 class="wp-block-heading polan-note-card__title">Who will teach in Thailand?</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"polan-note-card__foot","layout":{"type":"default"}} -->
<div class="wp-block-group polan-note-card__foot"><!-- wp:paragraph -->
<p>The teachers for Thai classes are still being confirmed.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light-arrow"} -->
<div class="wp-block-button is-style-light-arrow"><a class="wp-block-button__link wp-element-button" href="#register">Ask about classes</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
