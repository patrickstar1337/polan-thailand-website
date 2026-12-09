<?php
/**
 * Class interest form — NOT ACTIVE YET.
 *
 * The form shows the fields from the approved design, but online
 * registration has no confirmed destination yet. So the fields have no
 * "name" attributes (the browser never sends what is typed), and the
 * button opens the "class-registration" temporary message, which says
 * plainly that nothing was sent or saved.
 *
 * To activate it later: connect a form service or a form plugin, then
 * replace this block. See docs/temporary-actions.md.
 *
 * @package PolanCore
 *
 * @var array<string,mixed> $attributes Block attributes.
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

$topics = array_filter( array_map( 'trim', explode( "\n", (string) ( $attributes['topics'] ?? '' ) ) ) );
$button = (string) ( $attributes['buttonLabel'] ?? '' );
$notice = (string) ( $attributes['notice'] ?? '' );
$uid    = wp_unique_id( 'polan-interest-' );

$fields = array(
	'name'    => array( __( 'Name', 'polan-thailand-core' ), __( 'Your name', 'polan-thailand-core' ), 'name' ),
	'salon'   => array( __( 'Salon and city', 'polan-thailand-core' ), __( 'Salon name, city', 'polan-thailand-core' ), 'organization' ),
	'contact' => array( __( 'LINE ID or phone', 'polan-thailand-core' ), __( 'LINE ID or phone number', 'polan-thailand-core' ), 'tel' ),
	'role'    => array( __( 'Role', 'polan-thailand-core' ), __( 'Stylist, salon owner, distributor', 'polan-thailand-core' ), 'organization-title' ),
);

$wrapper = get_block_wrapper_attributes( array( 'class' => 'polan-interest-form' ) );
?>
<form <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> method="get" action="<?php echo esc_attr( pending_href( 'class-registration' ) ); ?>" data-polan-pending="class-registration" aria-describedby="<?php echo esc_attr( $uid . '-notice' ); ?>">
	<div class="polan-interest-form__grid">
		<?php foreach ( $fields as $key => $field ) : ?>
			<p class="polan-field">
				<label class="polan-field__label" for="<?php echo esc_attr( $uid . '-' . $key ); ?>"><?php echo esc_html( $field[0] ); ?></label>
				<input class="polan-field__input" id="<?php echo esc_attr( $uid . '-' . $key ); ?>" type="text" placeholder="<?php echo esc_attr( $field[1] ); ?>" autocomplete="<?php echo esc_attr( $field[2] ); ?>">
			</p>
		<?php endforeach; ?>
	</div>

	<?php if ( $topics ) : ?>
		<fieldset class="polan-chips">
			<legend class="polan-field__label"><?php esc_html_e( 'Interested in', 'polan-thailand-core' ); ?></legend>
			<?php foreach ( $topics as $topic ) : ?>
				<label class="polan-chip"><input class="polan-chip__input" type="checkbox"><span class="polan-chip__label"><?php echo esc_html( $topic ); ?></span></label>
			<?php endforeach; ?>
		</fieldset>
	<?php endif; ?>

	<?php if ( '' !== $notice ) : ?>
		<p class="polan-interest-form__notice" id="<?php echo esc_attr( $uid . '-notice' ); ?>"><?php echo esc_html( $notice ); ?></p>
	<?php endif; ?>

	<button class="polan-button polan-button--block polan-button--arrow" type="submit"><?php echo esc_html( '' !== $button ? $button : __( 'Register interest', 'polan-thailand-core' ) ); ?></button>
</form>
