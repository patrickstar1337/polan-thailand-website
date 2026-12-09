<?php
/**
 * Title: Footer
 * Slug: polan-thailand/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: false
 * Description: Brand line, language switch, link columns and legal line.
 *
 * @package PolanThailand
 */

use function PolanThailand\image;
use function PolanThailand\url;

?>
<!-- wp:group {"align":"full","className":"polan-footer","backgroundColor":"ink","textColor":"paper","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull polan-footer has-paper-color has-ink-background-color has-text-color has-background"><!-- wp:group {"className":"polan-footer__body","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__body"><!-- wp:group {"className":"polan-footer__brand","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__brand"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"polan-logo polan-logo--light"} -->
<figure class="wp-block-image size-full polan-logo polan-logo--light"><a href="<?php echo url( '/' ); ?>"><img src="<?php echo image( 'polan-logo-light.png' ); ?>" alt="POLAN home"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"polan-footer__tagline"} -->
<p class="polan-footer__tagline">Professional hair colour and colour education.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"polan-lang-pills"} -->
<div class="wp-block-buttons polan-lang-pills"><!-- wp:button {"className":"is-style-outline polan-lang-pills__th"} -->
<div class="wp-block-button is-style-outline polan-lang-pills__th"><a class="wp-block-button__link wp-element-button" href="#pending-thai-version"><span lang="th">ภาษาไทย</span></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"polan-lang-pills__en"} -->
<div class="wp-block-button polan-lang-pills__en"><a class="wp-block-button__link wp-element-button">English</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-footer__links","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__links"><!-- wp:group {"className":"polan-footer__column","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__column"><!-- wp:heading {"className":"polan-footer__heading"} -->
<h2 class="wp-block-heading polan-footer__heading">Products</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="<?php echo url( '/products/?type=colour#catalogue' ); ?>">Colour</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/products/?type=lightener#catalogue' ); ?>">Lightening</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/products/?type=developer#catalogue' ); ?>">Developer</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/products/?type=care#catalogue' ); ?>">Care</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/products/?type=tools#catalogue' ); ?>">Tools</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-footer__column","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__column"><!-- wp:heading {"className":"polan-footer__heading"} -->
<h2 class="wp-block-heading polan-footer__heading">Learn</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="<?php echo url( '/classes/' ); ?>">Classes</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/classes/#register' ); ?>">Thai class dates</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/journal/' ); ?>">Journal</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-footer__column","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__column"><!-- wp:heading {"className":"polan-footer__heading"} -->
<h2 class="wp-block-heading polan-footer__heading">Company</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="<?php echo url( '/about/' ); ?>">About POLAN</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/about/#guo-jing' ); ?>">Guo Jing</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo url( '/about/#contact' ); ?>">Contact</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-footer__column","layout":{"type":"default"}} -->
<div class="wp-block-group polan-footer__column"><!-- wp:heading {"className":"polan-footer__heading"} -->
<h2 class="wp-block-heading polan-footer__heading">Follow</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain"} -->
<ul class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="#pending-social">Facebook</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#pending-social">Instagram</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#pending-social">TikTok</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"polan-footer__legal","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group polan-footer__legal"><!-- wp:paragraph -->
<p>© POLAN · Guangzhou Polan Cosmetics Co., Ltd.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"polan-footer__legal-right"} -->
<p class="polan-footer__legal-right">Thai company details <span class="polan-to-confirm">To confirm</span> <a href="#pending-privacy">Privacy</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
