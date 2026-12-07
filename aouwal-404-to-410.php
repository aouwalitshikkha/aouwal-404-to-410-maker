<?php
/**
 * Plugin Name:       Aouwal 404 to 410
 * Plugin URI:        https://github.com/aouwalitshikkha/aouwal-404-to-410-maker
 * Description:       Returns HTTP 410 Gone for front-end WordPress 404 responses and missing REST API resources.
 * Version:           0.3.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Abdul Aouwal
 * Author URI:        https://abdulaouwal.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       aouwal-404-to-410
 *
 * @package Aouwal_404_To_410
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Change the HTTP status of WordPress 404 responses from 404 to 410.
 *
 * The request still uses the theme's normal 404 template. All other
 * response types and status codes are left untouched.
 *
 * The status is set on the early `wp` action so page-cache plugins that
 * serve a cached 404 page before `template_redirect` still return 410.
 * `DONOTCACHEPAGE` asks cache plugins not to store 404 responses, whose
 * cached copies usually cannot preserve the 410 status.
 *
 * @return void
 */
function a4t_make_404_a_410() {
	if ( ! is_404() ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- DONOTCACHEPAGE is the standard cache-plugin flag.
		define( 'DONOTCACHEPAGE', true );
	}

	status_header( 410 );
}

add_action( 'wp', 'a4t_make_404_a_410', 1 );
add_action( 'template_redirect', 'a4t_make_404_a_410', 20 );

/**
 * Change REST API 404 responses for missing resources to 410.
 *
 * Unknown REST routes remain 404 so the API's routing errors are not
 * reclassified as permanently removed content.
 *
 * @param WP_Error|WP_REST_Response $response REST response.
 * @return WP_Error|WP_REST_Response
 */
function a4t_make_rest_404_a_410( $response ) {
	if ( is_wp_error( $response ) ) {
		$error_code = $response->get_error_code();

		if ( 'rest_no_route' === $error_code ) {
			return $response;
		}

		$error_data = $response->get_error_data( $error_code );

		if (
			is_array( $error_data ) &&
			isset( $error_data['status'] ) &&
			404 === (int) $error_data['status']
		) {
			$error_data['status'] = 410;
			$response->add_data( $error_data, $error_code );
		}

		return $response;
	}

	if ( $response instanceof WP_REST_Response && 404 === (int) $response->get_status() ) {
		$data = $response->get_data();

		if ( is_array( $data ) && isset( $data['code'] ) && 'rest_no_route' === $data['code'] ) {
			return $response;
		}

		$response->set_status( 410 );

		if ( is_array( $data ) && isset( $data['data'] ) && is_array( $data['data'] ) ) {
			$data['data']['status'] = 410;
			$response->set_data( $data );
		}
	}

	return $response;
}

add_filter( 'rest_post_dispatch', 'a4t_make_rest_404_a_410' );

