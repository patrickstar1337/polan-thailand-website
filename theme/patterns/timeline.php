<?php
/**
 * Title: Guo Jing timeline
 * Slug: polan-thailand/timeline
 * Categories: polan-sections
 * Description: Four years from Guo Jing's career, in a row.
 *
 * @package PolanThailand
 */

$years = array(
	'2009' => 'Enters the beauty industry to study hairdressing.',
	'2017' => 'Turns from the salon chair to hairdressing education.',
	'2023' => 'Launches his own brand, POLAN.',
	'2025' => 'Founds the YACHAO International Dye Factory.',
);
?>
<!-- wp:group {"className":"polan-facts-row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-facts-row">
<?php foreach ( $years as $year => $text ) : ?>
<!-- wp:group {"className":"polan-fact","layout":{"type":"default"}} -->
<div class="wp-block-group polan-fact"><!-- wp:paragraph {"className":"polan-fact__value"} -->
<p class="polan-fact__value"><?php echo esc_html( $year ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-fact__text"} -->
<p class="polan-fact__text"><?php echo esc_html( $text ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
