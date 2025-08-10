<?php
/*
Plugin Name: WP Embed Made Simple
Plugin URI: http://www.codiator.com/wp-map-listings-made-simple/
Description: Embed any other website/page in your WordPress website.
Author: Ravinder Mann
Version: 1.0
Release Date: June 09 2014
Author URI: http://www.codiator.com
*/

define('RAV_WMMS_ABS_PATH', plugin_dir_url( __FILE__));
define('RAV_WMMS_JS_PATH', RAV_WMMS_ABS_PATH.'js');
define('RAV_WMMS_IMAGE_PATH', RAV_WMMS_ABS_PATH.'images');

/* Enqueue required scripts and styles */
add_action('wp_enqueue_scripts', 'wmms_add_scripts');

/* Shortcode filter and handler function */
include_once("include/wmms-shortcodes.php");

function wmms_add_scripts(){
wp_enqueue_script('jquery');
wp_enqueue_script("wmms_custom_script",RAV_WMMS_JS_PATH.'/wmms_handler.js',array('jquery'));
}


?>
