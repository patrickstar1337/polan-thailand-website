<?php
/**
 * Title: Header
 * Slug: polan-thailand/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: false
 * Description: Logo, main menu, language switch and salon enquiries. On phones the menu opens full screen.
 *
 * @package PolanThailand
 */

?>
<!-- wp:group {"className":"polan-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group polan-header"><!-- wp:group {"className":"polan-header__bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group polan-header__bar"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"polan-logo"} -->
<figure class="wp-block-image size-full polan-logo"><a href="<?php echo \PolanThailand\url( '/' ); ?>"><img src="<?php echo \PolanThailand\image( 'polan-logo.png' ); ?>" alt="POLAN home"/></a></figure>
<!-- /wp:image -->

<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"ink","overlayTextColor":"paper","className":"polan-nav","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Products","url":"<?php echo \PolanThailand\url( '/products/' ); ?>","kind":"custom","description":"Colour, lightener, developer and aftercare"} /-->

<!-- wp:navigation-link {"label":"Classes","url":"<?php echo \PolanThailand\url( '/classes/' ); ?>","kind":"custom","description":"Courses and stage demonstrations"} /-->

<!-- wp:navigation-link {"label":"About","url":"<?php echo \PolanThailand\url( '/about/' ); ?>","kind":"custom","description":"POLAN and its founder, Guo Jing"} /-->

<!-- wp:buttons {"className":"polan-nav__cta"} -->
<div class="wp-block-buttons polan-nav__cta"><!-- wp:button {"className":"is-style-butter-arrow"} -->
<div class="wp-block-button is-style-butter-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo \PolanThailand\url( '/#work-with-polan' ); ?>">Salon enquiries</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:buttons {"className":"polan-nav__lang polan-lang-pills"} -->
<div class="wp-block-buttons polan-nav__lang polan-lang-pills"><!-- wp:button {"className":"is-style-outline polan-lang-pills__th"} -->
<div class="wp-block-button is-style-outline polan-lang-pills__th"><a class="wp-block-button__link wp-element-button" href="#pending-thai-version"><span lang="th">ภาษาไทย</span></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"polan-lang-pills__en"} -->
<div class="wp-block-button polan-lang-pills__en"><a class="wp-block-button__link wp-element-button">English</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:navigation -->

<!-- wp:group {"className":"polan-header__actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group polan-header__actions"><!-- wp:paragraph {"className":"polan-lang"} -->
<p class="polan-lang"><a href="#pending-thai-version" lang="th">ไทย</a> <span class="polan-lang__slash">/</span> <strong class="polan-lang__current">EN</strong></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"polan-header__cta"} -->
<div class="wp-block-buttons polan-header__cta"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo \PolanThailand\url( '/#work-with-polan' ); ?>">Salon enquiries</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
