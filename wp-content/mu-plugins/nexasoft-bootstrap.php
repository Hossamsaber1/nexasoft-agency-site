<?php
/**
 * Bootstrap for the NexaSoft demo: loads Contact Form 7 and seeds the
 * project inquiry form on first run.
 *
 * @package NexaSoft
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WPCF7' ) && file_exists( WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php' ) ) {
			require_once WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php';
		}
	},
	1
);

add_action(
	'init',
	function () {
		if ( ! class_exists( 'WPCF7_ContactForm' ) || get_option( 'nexasoft_reservation_form' ) ) {
			return;
		}

		$form_markup = implode(
			"\n",
			array(
				'<div class="ns-form">',
				'  <div class="ns-form__row">',
				'    [text* your-name placeholder "Full name"]',
				'    [email* your-email placeholder "Work email"]',
				'  </div>',
				'  <div class="ns-form__row">',
				'    [text company placeholder "Company (optional)"]',
				'    [select* budget "$500 - $1,000" "$1,000 - $5,000" "$5,000+" "Not sure yet"]',
				'  </div>',
				'  [textarea details x4 placeholder "What are you building? A sentence or two is enough."]',
				'  [submit class:ns-btn "Send inquiry"]',
				'</div>',
			)
		);

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'wpcf7_contact_form',
				'post_title'   => 'Project inquiry',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		update_post_meta( $post_id, '_form', $form_markup );
		update_post_meta(
			$post_id,
			'_mail',
			array(
				'active'    => true,
				'subject'   => 'New project inquiry: [your-name]',
				'sender'    => '[your-name] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
				'recipient' => get_option( 'admin_email' ),
				'body'      => "Name: [your-name]\nEmail: [your-email]\nCompany: [company]\nBudget: [budget]\nDetails: [details]",
			)
		);

		update_option( 'nexasoft_reservation_form', $post_id );
	},
	20
);
