<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}


/**
 * Get default logo path
 *
 * @since 1.0
 * @return string|void
 */
function wptb_default_login_logo() {
	// The SVG logo ships with core since 3.8, so no need to check for it with an HTTP request on every load.
	return admin_url( 'images/wordpress-logo.svg' );
}


/**
 * Get single option of plugin
 *
 * @since 1.0
 *
 * @param string     $key
 * @param bool|false $default
 *
 * @return mixed|void
 */
function wptb_get_option( $key = '', $default = false ) {
	$plugin_options = get_site_option( WPTB_OPTION );
	$value          = ! empty( $plugin_options[ $key ] ) ? $plugin_options[ $key ] : $default;
	$value          = apply_filters( 'wptb_get_option', $value, $key, $default );

	return apply_filters( 'wptb_get_option_' . $key, $value, $key, $default );
}
