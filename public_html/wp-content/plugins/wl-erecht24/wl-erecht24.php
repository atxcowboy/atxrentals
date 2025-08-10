<?php
/*
Plugin Name: eRecht24 Rechtstexte
Description: Dieses Plugin erlaubt die einfache Einbindung von Impressum und Datenschutzerklärung von eRecht24.de
Version: 1.0.2
Author: Weslink
Author URI: https://weslink.de
License: GPL V3

*/

define( 'WL_ERECHT24_PLUGIN_VERSION', '1.0.1' );
define( 'WL_ERECHT24_PLUGIN_DIR', dirname( __FILE__ ) );
define( 'WL_ERECHT24_PLUGIN_URI', plugins_url( '', __FILE__ ) );
define( 'WL_ERECHT24_PLUGIN_NAME', 'eRecht24' );

include_once ('wl-erecht24-options.php');
include_once ('wl-erecht24-tinymce.php');
include_once ('wl-erecht24-common.php');

/**
 * Adds a custom stylesheet to the plugin
 */
function wl_add_styles() {

	wp_enqueue_style( 'erecht24css', plugins_url( '/assets/css/style.css', __FILE__ ), false, WL_ERECHT24_PLUGIN_VERSION );

}
add_action('admin_print_styles', 'wl_add_styles');


/**
 * Adds a custom script to the plugin
 */
function wl_add_scripts() {

	wp_enqueue_script( 'erecht24options', plugins_url( '/assets/js/jquery.options.js', __FILE__ ), array('jquery'), WL_ERECHT24_PLUGIN_VERSION, true );

}
add_action('admin_enqueue_scripts', 'wl_add_scripts');


/**
 * Adds a well formatted link on the plugin page
 */
function wl_erecht24_plugin_add_plugin_links($links, $file) {
	if ( $file == plugin_basename(dirname(__FILE__).'/wl-erecht24.php') ) {
		$links[] = '<a href="https://www.e-recht24.de/">' . esc_html__('in Kooperation mit eRecht24.de', 'wl') . '</a>';
	}
	return $links;
}


/**
 * Adds a easy to use Settingslink on plugin page
 */
function wl_erecht24_plugin_add_action_links ( $links ) {
	$settingsLinks = array(
		'<a href="' . admin_url( '/options-general.php?page=wl-erecht24/wl-erecht24-options.php' ) . '">'. __('Einstellungen','wl') . '</a>',
	);
	return array_merge(  $settingsLinks, $links );
}


/**
 * Adds the shortcode for the usage in the editor
 */
function wl_erecht24_plugin_shortcodes_init() {

	// add shortcode for imprint
	add_shortcode( 'impressum', 'wl_erecht24_plugin_imprint_shortcode' );

	// add shortcode for privacy policy
	add_shortcode( 'datenschutz', 'wl_erecht24_plugin_privacy_shortcode' );

	// add some links on the plugin page
	add_filter('plugin_row_meta', 'wl_erecht24_plugin_add_plugin_links', 10, 2);

	add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), 'wl_erecht24_plugin_add_action_links' );
}
add_action( 'init', 'wl_erecht24_plugin_shortcodes_init' );


/**
 * First action on activation of the plugin
 */
function wl_erecht24_plugin_activation() {

	global $wp_version;

	$php = '5.3';
	$wp  = '3.8';

	if ( version_compare( PHP_VERSION, $php, '<' ) ) {
		deactivate_plugins( basename( __FILE__ ) );
		wp_die(
			'<p>' .
			sprintf(
				__( 'Dieses Plugin benötigt mindestens PHP %1$s. Bitte wenden Sie sich an ihren Hoster.', 'wl' ),
				$php
			)
			. '</p> <a href="' . admin_url( 'plugins.php' ) . '">' . __( 'go back', 'my_plugin' ) . '</a>'
		);
	}

	if ( version_compare( $wp_version, $wp, '<' ) ) {
		deactivate_plugins( basename( __FILE__ ) );
		wp_die(
			'<p>' .
			sprintf(
				__( 'Dieses Plugin kann nicht activiert werden, da es mindestens die WordPress Version %1$s benötigt. 
				Bitte aktualisieren Sie ihr WordPress.', 'wl' ),
				$php
			)
			. '</p> <a href="' . admin_url( 'plugins.php' ) . '">' . __( 'go back', 'my_plugin' ) . '</a>'
		);
	}

	wl_send_siteinfo('activate');
}
register_activation_hook( __FILE__, 'wl_erecht24_plugin_activation' );


/**
 * Action after deactivation of the plugin
 */
function wl_erecht24_plugin_send_deactivation_homeping(){

	wl_send_siteinfo('deactivate');

}
register_deactivation_hook( __FILE__, 'wl_erecht24_plugin_send_deactivation_homeping' );


/**
 * Action after uninstall of the plugin
 */
function wl_erecht24_plugin_send_uninstall_homeping(){

	wl_send_siteinfo('deactivate');

}
register_uninstall_hook( __FILE__, 'wl_erecht24_plugin_send_deactivation_homeping' );


/**
 * Sends create information of the plugin
 */
function wl_send_siteinfo($hook) {

	global $wp_version;

	$blog_url = home_url();
	$plugin_version = WL_ERECHT24_PLUGIN_VERSION;
	$plugin_name = WL_ERECHT24_PLUGIN_NAME;

	if ($hook == 'deactivate') {
		$plugin_state = 'deactivated';
	} elseif ($hook == 'activate') {
		$plugin_state = 'activated';
	} elseif ($hook == 'uninstall') {
		$plugin_state = 'uninstalled';
	}

	$url = 'https://license.weslink.de/reg.php';

	$post_string = http_build_query(array(
		'url'               => $blog_url,
		'wpversion'         => $wp_version,
		'plugin_version'    => $plugin_version,
		'plugin_name'       => $plugin_name,
		'plugin_status'      =>  $plugin_state
		)
	);

	$ch = curl_init();

	curl_setopt($ch, CURLOPT_URL, $url );
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,	$post_string);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$server_output = curl_exec ($ch);

	curl_close($ch);

}


