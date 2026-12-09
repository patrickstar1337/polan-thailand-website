<?php
/**
 * Admin screens: the "Product details" box on the product editor, extra
 * columns in the product list, and a "Display order" field for product
 * categories, series, hair conditions and formats.
 *
 * Loaded only in wp-admin.
 *
 * @package PolanCore
 */

namespace PolanCore;

defined( 'ABSPATH' ) || exit;

const DETAILS_NONCE = 'polan_product_details';

/**
 * Add the "Product details" box below the product text.
 */
function add_details_box(): void {
	add_meta_box(
		'polan-product-details',
		__( 'Product details', 'polan-thailand-core' ),
		__NAMESPACE__ . '\render_details_box',
		POST_TYPE,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_' . POST_TYPE, __NAMESPACE__ . '\add_details_box' );

/**
 * The box's fields.
 *
 * @param \WP_Post $post Product being edited.
 */
function render_details_box( \WP_Post $post ): void {
	$fields = meta_fields();
	$value  = static fn( $key ) => get_post_meta( $post->ID, $key, true );

	wp_nonce_field( DETAILS_NONCE, DETAILS_NONCE . '_nonce' );
	?>
	<div class="polan-details">
		<p class="polan-details__intro">
			<?php esc_html_e( 'These details appear on product cards, the product page and the Products filters. Write the product description in the main text area above, and choose the categories in the sidebar.', 'polan-thailand-core' ); ?>
		</p>

		<?php
		foreach ( array( 'polan_size', 'polan_summary', 'polan_short_name' ) as $key ) :
			$id = 'polan-field-' . $key;
			?>
			<p class="polan-details__field">
				<label for="<?php echo esc_attr( $id ); ?>"><strong><?php echo esc_html( $fields[ $key ]['label'] ); ?></strong></label><br>
				<input class="regular-text" type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( (string) $value( $key ) ); ?>" maxlength="120" aria-describedby="<?php echo esc_attr( $id ); ?>-help">
				<span class="description" id="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_html( $fields[ $key ]['description'] ); ?></span>
			</p>
		<?php endforeach; ?>

		<p class="polan-details__field">
			<label for="polan-field-polan_shade_count"><strong><?php echo esc_html( $fields['polan_shade_count']['label'] ); ?></strong></label><br>
			<input class="small-text" type="number" min="0" max="999" step="1" id="polan-field-polan_shade_count" name="polan_shade_count" value="<?php echo esc_attr( $value( 'polan_shade_count' ) ? (string) (int) $value( 'polan_shade_count' ) : '' ); ?>" aria-describedby="polan-field-polan_shade_count-help">
			<span class="description" id="polan-field-polan_shade_count-help"><?php echo esc_html( $fields['polan_shade_count']['description'] ); ?></span>
		</p>

		<p class="polan-details__field">
			<label for="polan-field-polan_options"><strong><?php echo esc_html( $fields['polan_options']['label'] ); ?></strong></label><br>
			<input class="regular-text" type="text" id="polan-field-polan_options" name="polan_options" value="<?php echo esc_attr( implode( ', ', (array) $value( 'polan_options' ) ) ); ?>" aria-describedby="polan-field-polan_options-help">
			<span class="description" id="polan-field-polan_options-help"><?php echo esc_html( $fields['polan_options']['description'] ); ?></span>
		</p>

		<?php $accent = (string) $value( 'polan_accent' ); ?>
		<fieldset class="polan-details__field">
			<legend><strong><?php echo esc_html( $fields['polan_accent']['label'] ); ?></strong></legend>
			<label>
				<input type="checkbox" name="polan_accent_use" value="1"<?php checked( '' !== $accent ); ?>>
				<?php esc_html_e( 'Show a colour dot', 'polan-thailand-core' ); ?>
			</label>
			<label class="polan-details__colour">
				<span class="screen-reader-text"><?php esc_html_e( 'Colour', 'polan-thailand-core' ); ?></span>
				<input type="color" name="polan_accent" value="<?php echo esc_attr( $accent ? $accent : '#974024' ); ?>">
			</label>
			<p class="description"><?php echo esc_html( $fields['polan_accent']['description'] ); ?></p>
		</fieldset>

		<fieldset class="polan-details__field polan-shades-editor">
			<legend><strong><?php echo esc_html( $fields['polan_shades']['label'] ); ?></strong></legend>
			<p class="description"><?php echo esc_html( $fields['polan_shades']['description'] ); ?> <?php esc_html_e( 'Leave a name empty to remove that row.', 'polan-thailand-core' ); ?></p>
			<table class="widefat striped polan-shades-editor__table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Shade name', 'polan-thailand-core' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Colour on screen', 'polan-thailand-core' ); ?></th>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'polan-thailand-core' ); ?></span></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$rows = (array) $value( 'polan_shades' );
					// Without JavaScript there is no "Add shade" button, so offer a few empty rows.
					$rows = array_merge( $rows, array_fill( 0, 3, array( 'name' => '', 'color' => '' ) ) );
					foreach ( array_values( $rows ) as $i => $row ) {
						shade_row( $i, $row );
					}
					?>
				</tbody>
			</table>
			<template class="polan-shades-editor__template"><?php shade_row( '__i__', array( 'name' => '', 'color' => '' ) ); ?></template>
			<p><button type="button" class="button polan-shades-editor__add" hidden><?php esc_html_e( 'Add shade', 'polan-thailand-core' ); ?></button></p>
		</fieldset>
	</div>
	<?php
}

/**
 * One row of the shades table.
 *
 * @param int|string          $i   Row number.
 * @param array<string,mixed> $row Shade.
 */
function shade_row( $i, array $row ): void {
	$name = 'polan_shades[' . $i . ']';
	?>
	<tr class="polan-shades-editor__row">
		<td>
			<label class="screen-reader-text" for="polan-shade-name-<?php echo esc_attr( (string) $i ); ?>"><?php esc_html_e( 'Shade name', 'polan-thailand-core' ); ?></label>
			<input type="text" class="regular-text" id="polan-shade-name-<?php echo esc_attr( (string) $i ); ?>" name="<?php echo esc_attr( $name ); ?>[name]" value="<?php echo esc_attr( (string) ( $row['name'] ?? '' ) ); ?>" maxlength="120">
		</td>
		<td>
			<label class="screen-reader-text" for="polan-shade-colour-<?php echo esc_attr( (string) $i ); ?>"><?php esc_html_e( 'Colour on screen', 'polan-thailand-core' ); ?></label>
			<input type="color" id="polan-shade-colour-<?php echo esc_attr( (string) $i ); ?>" name="<?php echo esc_attr( $name ); ?>[color]" value="<?php echo esc_attr( ! empty( $row['color'] ) ? (string) $row['color'] : '#E6E0D4' ); ?>">
		</td>
		<td><button type="button" class="button-link button-link-delete polan-shades-editor__remove" hidden><?php esc_html_e( 'Remove', 'polan-thailand-core' ); ?></button></td>
	</tr>
	<?php
}

/**
 * Save the box. Runs for the classic form post that the block editor sends
 * for meta boxes after it saves the product.
 *
 * @param int $post_id Product ID.
 */
function save_details_box( int $post_id ): void {
	if ( ! isset( $_POST[ DETAILS_NONCE . '_nonce' ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ DETAILS_NONCE . '_nonce' ] ) ), DETAILS_NONCE ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Plain text fields. The sanitisers registered in meta.php run on update_post_meta().
	foreach ( array( 'polan_size', 'polan_summary', 'polan_short_name' ) as $key ) {
		$raw = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		save_or_delete( $post_id, $key, $raw );
	}

	$count = isset( $_POST['polan_shade_count'] ) ? absint( wp_unslash( $_POST['polan_shade_count'] ) ) : 0;
	save_or_delete( $post_id, 'polan_shade_count', $count );

	$options = isset( $_POST['polan_options'] ) ? sanitize_options( sanitize_text_field( wp_unslash( $_POST['polan_options'] ) ) ) : array();
	save_or_delete( $post_id, 'polan_options', $options );

	$accent = ! empty( $_POST['polan_accent_use'] ) && isset( $_POST['polan_accent'] ) ? sanitize_colour( sanitize_text_field( wp_unslash( $_POST['polan_accent'] ) ) ) : '';
	save_or_delete( $post_id, 'polan_accent', $accent );

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each row is sanitised by sanitize_shades().
	$shades = isset( $_POST['polan_shades'] ) && is_array( $_POST['polan_shades'] ) ? sanitize_shades( wp_unslash( $_POST['polan_shades'] ) ) : array();
	save_or_delete( $post_id, 'polan_shades', $shades );
}
add_action( 'save_post_' . POST_TYPE, __NAMESPACE__ . '\save_details_box' );

/**
 * Store a value, or remove the field when it is empty so the default applies.
 *
 * @param int    $post_id Product ID.
 * @param string $key     Meta key.
 * @param mixed  $value   Value.
 */
function save_or_delete( int $post_id, string $key, $value ): void {
	if ( '' === $value || 0 === $value || array() === $value || null === $value ) {
		delete_post_meta( $post_id, $key );
	} else {
		update_post_meta( $post_id, $key, $value );
	}
}

/**
 * Admin styles and the small script for adding and removing shade rows.
 *
 * @param string $hook Admin page.
 */
function admin_assets( string $hook ): void {
	$screen = get_current_screen();
	if ( ! $screen || POST_TYPE !== $screen->post_type ) {
		return;
	}
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_script( 'polan-core-admin', POLAN_CORE_URL . 'assets/js/admin.js', array(), VERSION, true );
	}
	wp_add_inline_style(
		'wp-admin',
		'.polan-details__intro{max-width:52em;color:#50575e}'
		. '.polan-details__field{margin:0 0 18px;border:0;padding:0}'
		. '.polan-details__field .description{display:block;margin-top:4px}'
		. '.polan-details__colour{margin-inline-start:12px}'
		. '.polan-details__colour input,.polan-shades-editor input[type=color]{width:48px;height:32px;padding:2px;vertical-align:middle}'
		. '.polan-shades-editor__table{max-width:640px;margin-top:8px}'
		. '.polan-shades-editor__table td{vertical-align:middle}'
		. '.column-polan_thumb{width:56px}.column-polan_thumb img{width:44px;height:44px;object-fit:cover;border-radius:3px}'
		. '.column-polan_order{width:80px}'
	);
}
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\admin_assets' );

/**
 * Product list columns: a photo before the name, and the pack size.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function product_columns( array $columns ): array {
	$out = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$out['polan_thumb'] = '<span class="screen-reader-text">' . esc_html__( 'Photo', 'polan-thailand-core' ) . '</span>';
		}
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['polan_size'] = esc_html__( 'Pack size', 'polan-thailand-core' );
		}
	}
	return $out;
}
add_filter( 'manage_' . POST_TYPE . '_posts_columns', __NAMESPACE__ . '\product_columns' );

/**
 * Column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Product ID.
 */
function product_column_value( string $column, int $post_id ): void {
	if ( 'polan_thumb' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 88, 88 ), array( 'alt' => '' ) );
	} elseif ( 'polan_size' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'polan_size', true ) );
	}
}
add_action( 'manage_' . POST_TYPE . '_posts_custom_column', __NAMESPACE__ . '\product_column_value', 10, 2 );

/**
 * "Display order" on the add and edit screens of every product taxonomy,
 * and as a column in their lists.
 */
function register_term_order_fields(): void {
	foreach ( taxonomies() as $taxonomy ) {
		add_action( $taxonomy . '_add_form_fields', __NAMESPACE__ . '\term_order_add_field' );
		add_action( $taxonomy . '_edit_form_fields', __NAMESPACE__ . '\term_order_edit_field' );
		add_action( 'created_' . $taxonomy, __NAMESPACE__ . '\save_term_order' );
		add_action( 'edited_' . $taxonomy, __NAMESPACE__ . '\save_term_order' );
		add_filter( 'manage_edit-' . $taxonomy . '_columns', __NAMESPACE__ . '\term_order_column' );
		add_filter( 'manage_' . $taxonomy . '_custom_column', __NAMESPACE__ . '\term_order_column_value', 10, 3 );
	}
}
add_action( 'admin_init', __NAMESPACE__ . '\register_term_order_fields' );

/**
 * Help text shared by both forms.
 */
function term_order_help(): string {
	return __( 'Lower numbers come first in tabs, filters and lists on the website.', 'polan-thailand-core' );
}

/**
 * Field on the "Add new" form.
 */
function term_order_add_field(): void {
	?>
	<div class="form-field">
		<label for="polan-order"><?php esc_html_e( 'Display order', 'polan-thailand-core' ); ?></label>
		<input type="number" id="polan-order" name="polan_order" value="0" step="1" min="0" max="999">
		<p><?php echo esc_html( term_order_help() ); ?></p>
	</div>
	<?php
}

/**
 * Field on the edit form.
 *
 * @param \WP_Term $term Term.
 */
function term_order_edit_field( \WP_Term $term ): void {
	?>
	<tr class="form-field">
		<th scope="row"><label for="polan-order"><?php esc_html_e( 'Display order', 'polan-thailand-core' ); ?></label></th>
		<td>
			<input type="number" id="polan-order" name="polan_order" value="<?php echo esc_attr( (string) term_order( $term ) ); ?>" step="1" min="0" max="999">
			<p class="description"><?php echo esc_html( term_order_help() ); ?></p>
		</td>
	</tr>
	<?php
}

/**
 * Save the order. WordPress has already checked the form's nonce
 * (add-tag or update-tag_{id}) before these hooks run.
 *
 * @param int $term_id Term ID.
 */
function save_term_order( int $term_id ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified by WordPress core before created_/edited_ hooks.
	if ( ! isset( $_POST['polan_order'] ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, 'polan_order', min( 999, absint( wp_unslash( $_POST['polan_order'] ) ) ) );
}

/**
 * Add an "Order" column.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function term_order_column( array $columns ): array {
	$columns['polan_order'] = esc_html__( 'Order', 'polan-thailand-core' );
	return $columns;
}

/**
 * "Order" column value.
 *
 * @param string $content Existing content.
 * @param string $column  Column key.
 * @param int    $term_id Term ID.
 */
function term_order_column_value( $content, string $column, int $term_id ): string {
	if ( 'polan_order' !== $column ) {
		return (string) $content;
	}
	return esc_html( (string) (int) get_term_meta( $term_id, 'polan_order', true ) );
}
