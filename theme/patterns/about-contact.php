<?php
/**
 * Title: About · Contact
 * Slug: polan-thailand/about-contact
 * Categories: polan-sections
 * Description: Contact channels for Thailand, all still to confirm.
 *
 * @package PolanThailand
 */

?>
<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","className":"polan-section polan-thailand polan-contact","backgroundColor":"butter","textColor":"ink","layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull polan-section polan-thailand polan-contact has-ink-color has-butter-background-color has-text-color has-background"><!-- wp:group {"className":"polan-thailand__grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-thailand__grid"><!-- wp:group {"className":"polan-thailand__head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-thailand__head"><!-- wp:heading {"className":"polan-display"} -->
<h2 class="wp-block-heading polan-display">Contact POLAN in Thailand.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Thai contact channels and company details are still being confirmed. They will be listed here as soon as they are.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-contact-list","layout":{"type":"default"}} -->
<div class="wp-block-group polan-contact-list">
<?php foreach ( array( 'LINE Official Account', 'Email', 'Phone', 'Thai company details' ) as $channel ) : ?>
<!-- wp:group {"className":"polan-contact-list__row","layout":{"type":"default"}} -->
<div class="wp-block-group polan-contact-list__row"><!-- wp:heading {"level":3,"className":"polan-contact-list__name"} -->
<h3 class="wp-block-heading polan-contact-list__name"><?php echo esc_html( $channel ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">To confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
