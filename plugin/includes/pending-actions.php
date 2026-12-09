<?php
/**
 * Temporary actions: buttons whose destination is not confirmed yet.
 *
 * A button or link whose URL is "#pending-<key>" (for example
 * #pending-salon-enquiries) opens an honest message saying the service is
 * not available yet. Nothing is sent anywhere.
 *
 * How it works:
 * - This file lists every key and its message, in one place.
 * - The messages are printed once, hidden, at the end of each page.
 * - With JavaScript, pending-actions.js shows the message in a dialog.
 * - Without JavaScript, the link jumps to the message, which CSS shows
 *   with :target.
 *
 * To replace a temporary action once the real service exists, edit the
 * button in the block editor and change its link from #pending-... to the
 * real address (a LINE link, a mailto: address, a form page). See
 * docs/temporary-actions.md for the list of places.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

/**
 * The temporary actions and their messages.
 *
 * @return array<string,array{title:string,message:string}>
 */
function pending_actions(): array {
	$actions = array(
		'salon-enquiries'    => array(
			'title'   => __( 'Salon enquiries are not open yet', 'polan-thailand-core' ),
			'message' => __( 'POLAN Thailand’s contact channels (LINE, email and phone) and Thai product availability are still being confirmed, so you cannot send an enquiry from this website yet. Nothing has been sent.', 'polan-thailand-core' ),
		),
		'distribution'       => array(
			'title'   => __( 'Distribution enquiries are not open yet', 'polan-thailand-core' ),
			'message' => __( 'The contact for distributors in Thailand is still being confirmed, so you cannot send an enquiry from this website yet. Nothing has been sent.', 'polan-thailand-core' ),
		),
		'class-enquiries'    => array(
			'title'   => __( 'Class enquiries are not open yet', 'polan-thailand-core' ),
			'message' => __( 'Thai class dates, venues, fees and contact channels are still being confirmed, so you cannot ask about classes from this website yet. Nothing has been sent.', 'polan-thailand-core' ),
		),
		'class-registration' => array(
			'title'   => __( 'Registration is not open yet', 'polan-thailand-core' ),
			'message' => __( 'Online registration for classes in Thailand is not available yet. Your details were not sent or saved. Please check back when Thai class dates are announced.', 'polan-thailand-core' ),
		),
		'thai-version'       => array(
			'title'   => __( 'The Thai version is not available yet', 'polan-thailand-core' ),
			'message' => __( 'This website is in English for now. The Thai version has not been translated yet.', 'polan-thailand-core' ),
		),
		'social'             => array(
			'title'   => __( 'Social media links are still being confirmed', 'polan-thailand-core' ),
			'message' => __( 'POLAN Thailand’s Facebook, Instagram and TikTok accounts have not been confirmed yet.', 'polan-thailand-core' ),
		),
		'privacy'            => array(
			'title'   => __( 'The privacy policy is being prepared', 'polan-thailand-core' ),
			'message' => __( 'POLAN Thailand’s privacy policy has not been published yet. This website does not currently collect enquiries or registrations.', 'polan-thailand-core' ),
		),
	);

	/**
	 * Filters the temporary actions. Add, change or remove keys here.
	 *
	 * @param array<string,array{title:string,message:string}> $actions Actions keyed by name.
	 */
	return (array) apply_filters( 'polan_pending_actions', $actions );
}

/**
 * The link for a temporary action, for use in PHP templates.
 *
 * @param string $key Action key.
 */
function pending_href( string $key ): string {
	return '#pending-' . sanitize_key( $key );
}

/**
 * Print the hidden messages at the end of the page.
 */
function print_pending_messages(): void {
	if ( is_admin() ) {
		return;
	}
	echo '<div class="polan-pending-messages">';
	foreach ( pending_actions() as $key => $action ) {
		$id = 'pending-' . sanitize_key( $key );
		printf(
			'<section class="polan-pending" id="%1$s" aria-labelledby="%1$s-title" tabindex="-1"><h2 class="polan-pending__title" id="%1$s-title">%2$s</h2><p class="polan-pending__message">%3$s</p><a class="polan-pending__close" href="#">%4$s</a></section>',
			esc_attr( $id ),
			esc_html( $action['title'] ),
			esc_html( $action['message'] ),
			esc_html__( 'Close', 'polan-thailand-core' )
		);
	}
	echo '</div>';
}
add_action( 'wp_footer', __NAMESPACE__ . '\print_pending_messages', 5 );

/**
 * The small script that turns those links into dialogs.
 */
function enqueue_pending_script(): void {
	wp_enqueue_script(
		'polan-pending-actions',
		POLAN_CORE_URL . 'assets/js/pending-actions.js',
		array(),
		VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'polan-pending-actions',
		'polanPending',
		array(
			'close' => __( 'Close', 'polan-thailand-core' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_pending_script' );
