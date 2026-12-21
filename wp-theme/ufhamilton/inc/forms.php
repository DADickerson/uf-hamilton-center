<?php
/**
 * Contact forms: each entry is saved under Form Entries and emailed.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'dd_entry', array(
		'label'           => 'Form Entries',
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** Hidden fields and the thank-you message. $thanks is the page to show after sending, if any. */
function dd_form_fields( $thanks = '' ) {
	static $count = 0;
	$count++;
	if ( isset( $_GET['sent'] ) && (int) $_GET['sent'] === $count ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<p class="uk-width-1-1" role="status" id="form-sent"><strong>Thank you. Your message has been sent.</strong></p>';
	}
	echo '<input type="hidden" name="action" value="dd_form">';
	echo '<input type="hidden" name="dd_form_number" value="' . (int) $count . '">';
	echo '<input type="hidden" name="dd_thanks" value="' . esc_attr( $thanks ) . '">';
	echo '<input type="hidden" name="dd_page" value="' . (int) get_queried_object_id() . '">';
	echo '<input type="hidden" name="dd_nonce" value="' . esc_attr( wp_create_nonce( 'dd_form' ) ) . '">';
	echo '<input type="text" name="dd_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute!important;left:-9999px;width:1px;height:1px">';
}

function dd_handle_form() {
	$post = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification
	$page = isset( $post['dd_page'] ) ? (int) $post['dd_page'] : 0;
	$back = $page && get_permalink( $page ) ? get_permalink( $page ) : home_url( '/' );
	if ( empty( $post['dd_nonce'] ) || ! wp_verify_nonce( $post['dd_nonce'], 'dd_form' ) ) {
		wp_die( 'This form has expired. Please go back, reload the page and try again.', '', array( 'response' => 403, 'back_link' => true ) );
	}
	if ( empty( $post['dd_website'] ) ) { // Only automated senders fill this in.
		$lines = array();
		$reply = '';
		foreach ( $post as $key => $value ) {
			if ( 'action' === $key || 0 === strpos( $key, 'dd_' ) ) {
				continue;
			}
			$value = sanitize_textarea_field( is_array( $value ) ? implode( ', ', array_filter( $value, 'is_scalar' ) ) : $value );
			if ( '' === $value ) {
				continue;
			}
			$lines[] = ucwords( str_replace( array( '-', '_' ), ' ', sanitize_text_field( $key ) ) ) . ': ' . $value;
			if ( ! $reply && is_email( $value ) ) {
				$reply = $value;
			}
		}
		if ( $lines ) {
			$title = 'Form entry: ' . ( $page ? wp_strip_all_tags( get_the_title( $page ) ) : 'website' ) . ( $reply ? ' (' . $reply . ')' : '' );
			$body  = implode( "\n", $lines );
			wp_insert_post( wp_slash( array( 'post_type' => 'dd_entry', 'post_status' => 'private', 'post_title' => $title, 'post_content' => esc_html( $body ) ) ) );
			$to = function_exists( 'get_field' ) ? get_field( 'form_email', 'option' ) : '';
			wp_mail( $to ? $to : get_option( 'admin_email' ), $title, $body, $reply ? array( 'Reply-To: ' . $reply ) : array() );
		}
	}
	$thanks = isset( $post['dd_thanks'] ) ? sanitize_text_field( $post['dd_thanks'] ) : '';
	if ( $thanks && dd_imported_id( $thanks ) ) {
		wp_safe_redirect( dd_page_url( $thanks ) );
	} else {
		wp_safe_redirect( add_query_arg( 'sent', isset( $post['dd_form_number'] ) ? (int) $post['dd_form_number'] : 1, $back ) . '#form-sent' );
	}
	exit;
}
add_action( 'admin_post_dd_form', 'dd_handle_form' );
add_action( 'admin_post_nopriv_dd_form', 'dd_handle_form' );
