<?php
/**
 * Title: Home · Work with POLAN in Thailand
 * Slug: polan-thailand/home-thailand
 * Categories: polan-sections
 * Description: Enquiry routes for salons, stylists and distributors, and contact channels still to confirm.
 *
 * @package PolanThailand
 */

use function PolanThailand\url;

$routes = array(
	array( 'Salons', 'Stock POLAN colour, lightener and care for your colour bar.', 'Ask about salon supply', '#pending-salon-enquiries' ),
	array( 'Stylists', 'Learn POLAN techniques in a class or stage demonstration.', 'Ask about classes', url( '/classes/#register' ) ),
	array( 'Distributors', 'Represent POLAN professional products in your region.', 'Discuss distribution', '#pending-distribution' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"work-with-polan","align":"full","className":"polan-section polan-thailand","backgroundColor":"butter","textColor":"ink","layout":{"type":"constrained"}} -->
<section id="work-with-polan" class="wp-block-group alignfull polan-section polan-thailand has-ink-color has-butter-background-color has-text-color has-background"><!-- wp:group {"className":"polan-thailand__grid","layout":{"type":"default"}} -->
<div class="wp-block-group polan-thailand__grid"><!-- wp:group {"className":"polan-thailand__head","layout":{"type":"default"}} -->
<div class="wp-block-group polan-thailand__head"><!-- wp:heading {"className":"polan-display"} -->
<h2 class="wp-block-heading polan-display">Work with POLAN in Thailand.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tell us who you are and we will put you in touch with the right person. Thai product availability, pricing and contact channels are still being confirmed.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-thailand__body","layout":{"type":"default"}} -->
<div class="wp-block-group polan-thailand__body"><!-- wp:group {"className":"polan-routes","layout":{"type":"default"}} -->
<div class="wp-block-group polan-routes">
<?php foreach ( $routes as $route ) : ?>
<!-- wp:group {"className":"polan-route","layout":{"type":"default"}} -->
<div class="wp-block-group polan-route"><!-- wp:heading {"level":3,"className":"polan-route__title"} -->
<h3 class="wp-block-heading polan-route__title"><?php echo esc_html( $route[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"polan-route__text"} -->
<p class="polan-route__text"><?php echo esc_html( $route[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-route__link"} -->
<p class="polan-route__link"><a href="<?php echo esc_attr( $route[3] ); ?>"><?php echo esc_html( $route[2] ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-channels","layout":{"type":"default"}} -->
<div class="wp-block-group polan-channels">
<?php foreach ( array( 'LINE Official Account', 'Email', 'Phone' ) as $channel ) : ?>
<!-- wp:group {"className":"polan-channel","layout":{"type":"default"}} -->
<div class="wp-block-group polan-channel"><!-- wp:paragraph {"className":"polan-channel__name"} -->
<p class="polan-channel__name"><?php echo esc_html( $channel ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-to-confirm"} -->
<p class="is-style-to-confirm">To confirm</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
