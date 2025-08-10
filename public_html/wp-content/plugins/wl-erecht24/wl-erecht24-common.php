<?php


/**
 * Create Shortcodes
 */
function wl_erecht24_plugin_imprint_shortcode( $atts = [], $content = null ) {

	$imprint_text = get_option( 'imprint_text' );
	$failure_text = __('Kein Impressum vorhanden','wl');

	return wl_get_erecht24_text( $atts, $imprint_text, $failure_text );

}


function wl_erecht24_plugin_privacy_shortcode( $atts = [], $content = null ) {

	$privacy_text = get_option( 'privacy_text' );
	$failure_text = __('Keine Datenschutzerklärung vorhanden','wl');

	return wl_get_erecht24_text( $atts, $privacy_text, $failure_text );

}

/**
 * @param $atts parameter of the shortcode
 * @param $erecht_text content to be displayed
 * @param $failure_text content to be displayed if we have no valid erecht text
 *
 * @return mixed
 */
function wl_get_erecht24_text( $atts, $erecht_text, $failure_text ) {
	if ( $erecht_text == '' ) {

		return $failure_text;

	} else {

		// normalize attribute keys, lowercase
		$atts = array_change_key_case( (array) $atts, CASE_LOWER );

		// override default attributes with user attributes
		$privacy_atts = shortcode_atts( [
			'title' => "true",
		], $atts );


		//if ( $privacy_atts['title'] == 'false' ) {

			$erecht_text = wl_erecht24_delete_all_between( '<h1>', '</h1>', $erecht_text );

		//}

		return $erecht_text;
	}
}


/**
 * Add Google Analytics OptOut if chosen in options
 */
function wl_add_google_optout_analytics() {

	if (get_option('google_optout_script', '1')) {

	?>
	<script>

		/**
		 * Google OutOut Script
		 */
		var gaProperty = '<?php echo get_option( 'google_tracking_id' ) ?>';
		var disableStr = 'ga-disable-' + gaProperty;
		if (document.cookie.indexOf(disableStr + '=true') > -1) {
			window[disableStr] = true;
		}
		function gaOptout() {
			document.cookie = disableStr + '=true; expires=Thu, 31 Dec 2099	23:59:59 UTC; path=/';
			window[disableStr] = true;
			alert('Das Tracking durch Google Analytics wurde in Ihrem Browser für diese Webseite deaktiviert.');
		}

	</script>
	<?php

	}
}
add_action('wp_head', 'wl_add_google_optout_analytics');

/**
 * Add Google Analytics Tracking if chosen in options
 */
function wl_add_google_analytics() {

	if (get_option('google_script')) {
		
		if (get_option('google_preloading', 1)) {
		?>
		<script>

			/**
			 * Google Analytics Tracking Code
			 */
			 
			window.ga=window.ga||function(){(ga.q=ga.q||[]).push(arguments)};ga.l=+new Date;
			ga('create', '<?php echo get_option( 'google_tracking_id' ) ?>', 'auto');
			ga('set', 'anonymizeIp', true);
			ga('send', 'pageview');
			</script>
			<script async src='https://www.google-analytics.com/analytics.js'></script>
		<?php
		}
		else {
		?>
		<script>

			/**
			 * Google Analytics Tracking Code
			 */

			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
					(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new
				Date();a=s.createElement(o),
				m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
			})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
			ga('create', '<?php echo get_option( 'google_tracking_id' ) ?>', 'auto');
			ga('set', 'anonymizeIp', true);
			ga('send', 'pageview');


		</script>
		<?php
		}

	}
}
add_action('wp_head', 'wl_add_google_analytics');



/**
 * Helper to remove not needed content between two strings (e.g html tags)
 */
function wl_erecht24_delete_all_between( $beginning, $end, $string ) {
	$beginningPos = stripos( $string, $beginning );
	$endPos       = stripos( $string, $end );
	if ( $beginningPos === false || $endPos === false ) {
		return $string;
	}

	$textToDelete = substr( $string, $beginningPos, ( $endPos + strlen( $end ) ) - $beginningPos );

	return str_replace( $textToDelete, '', $string ); //dont use substr here, as it is slower then str_replace
}