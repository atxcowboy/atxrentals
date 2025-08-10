<?php


/**
 * Enqueue a custom  JavaScript for the TinyMCE Editor
 */
function enqueue_plugin_scripts($plugin_array)
{
	$plugin_array["wl_erecht24_plugin"] =  plugin_dir_url(__FILE__) . "/assets/js/wl-tinymce.js";
	return $plugin_array;
}
add_filter("mce_external_plugins", "enqueue_plugin_scripts");


/**
 * Register the button in the TinyMCE Editor
 */
function register_buttons_editor($buttons)
{
	array_push($buttons, "erecht24");
	return $buttons;
}
add_filter("mce_buttons", "register_buttons_editor");


