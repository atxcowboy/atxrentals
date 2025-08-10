<?php

/**
 * Settings Page
 */


// create plugin settings menu
add_action( 'admin_menu', 'wl_erecht24_plugin_create_menu' );

function wl_erecht24_plugin_create_menu() {


	add_options_page(
		__( 'eRecht24 Einstellungen', 'wl' ),
		__( 'eRecht24 Rechtstexte', 'wl' ),
		'manage_options',
		__FILE__,
		'wl_erecht24_plugin_settings_page'
	);

	//call register settings function
	add_action( 'admin_init', 'register_wl_erecht24_plugin_settings' );
}

// register the settings for the plugin
function register_wl_erecht24_plugin_settings() {
	register_setting( 'wl-erecht24-plugin-settings-group', 'imprint_text' );
	register_setting( 'wl-erecht24-plugin-settings-group', 'privacy_text' );
	register_setting( 'wl-erecht24-plugin-settings-group', 'google_optout_script', '1' );
	register_setting( 'wl-erecht24-plugin-settings-group', 'google_script' );
	register_setting( 'wl-erecht24-plugin-settings-group', 'google_tracking_id' );
	register_setting( 'wl-erecht24-plugin-settings-group', 'google_preloading' );
}


// create the settings page
function wl_erecht24_plugin_settings_page() {
	?>
	<div class="wrap">
		<a href="https://www.e-recht24.de" title="eRecht24" target="_blank">
			<img src="<?php echo plugins_url( '/assets/img/logo-erecht24.png', __FILE__ ); ?>" title="eRecht24"
				 alt="eRecht24"/>
		</a>
		<h1><?php echo __( 'Plugin Einstellungen', 'wl' ); ?></h1>
		<div style="border:1px solid #333;background-color:#f8f8f8;max-width:800px;padding:5px 10px;">
		<h2>Integrieren des Impressums</h2>
		<ol>
		<li>Erstellen Sie Ihr Impressum mit dem <a target="_blank" href="https://www.e-recht24.de/impressum-generator.html">Impressum-Generator von eRecht24</a>.</li>
		<li>Kopieren Sie anschlie&szlig;end den Quellcode des fertigen Impressums in das zugeh&ouml;rige Feld in diesem Plugin hier und speichern Sie die Einstellung.</li>
		<li>F&uuml;gen Sie den Shortcode <code>[impressum]</code> in den Text-Editor der Seite ein, welcher Ihr Impressum f&uuml;r die Besucher Ihrer Seite anzeigen soll und speichern Sie anschlie&szlig;end die Seite.</li>
		<li>Stellen Sie sicher, dass die Seite mit Ihrem Impressum auf jeder Seite Ihrer Webseite erreichbar ist (z.B. durch Men&uuml;eintrag).</li>
		<li>Der Shortcode wird dann, sofern dieses Plugin aktiviert ist, auf der Webseite beim Anzeigen Ihrer Impressum-Seite durch den Impressum-Quellcode ersetzt.</li>
		</ol>
		<h2>Integrieren der Datenschutzerkl&auml;rung</h2><ol>
		<li>Erstellen Sie Ihre Datenschutzerkl&auml;rung zusammen mit dem Impressum mit dem <a target="_blank" href="https://www.e-recht24.de/impressum-generator.html">Impressum-Generator von eRecht24</a> oder nutzen Sie den <a target="_blank" href="https://www.e-recht24.de/muster-datenschutzerklaerung.html">eRecht24 Generator f&uuml;r Datenschutzerkl&auml;rungen</a>.</li>
		<li>Kopieren Sie anschlie&szlig;end den Quellcode der fertigen Datenschutzerkl&auml;rung in das zugeh&ouml;rige Feld in diesem Plugin hier und speichern Sie die Einstellung.</li>
		<li>F&uuml;gen Sie den Shortcode <code>[datenschutz]</code> in den Text-Editor der Seite ein, welche Ihre Datenschutzerklärung f&uuml;r die Besucher Ihrer Seite anzeigen soll und speichern Sie anschlie&szlig;end die Seite.</li>
		<li>Stellen Sie sicher, dass die Seite mit Ihrer Datenschutzerklärung auf jeder Seite Ihrer Webseite erreichbar ist (z.B. durch Men&uuml;eintrag).</li>
		<li>Der Shortcode wird dann, sofern dieses Plugin aktiviert ist, auf der Webseite bei Anzeigen Ihres Datenschutz-Artikels durch den Datenschutzerkl&auml;rungs-Quellcode ersetzt.</li>
		</ol>
		<p><strong>Wichtig:</strong> Stellen Sie sicher, dass Impressum und Datenschutzerkl&auml;rung jeweils auf einer eigenen Unterseite erreichbar sind.</p>
		<h2>Integrieren des Google Universal Analytics Codes (nur wenn Sie Google Analytics nutzen möchten)</h2>
		<ol>
		<li>Erstellen Sie mit Ihrem Google Account einen einen Tracking-Code f&uuml;r Ihre Webseite (<a target="_blank" href="https://support.google.com/analytics/answer/1008015?hl=de">Hier finden Sie die Anleitung</a>)</li>
		<li>Kopieren Sie anschlie&szlig;end die ID des Tracking-Codes (Beispiel: UA-1234567-1) in das zugeh&ouml;rige Feld in diesem Plugin hier</li>
		<li>Sofern Sie den Google Analytics Tracking Code nicht über ein anderes Plugin oder Ihr Wordpress-Theme einbinden möchten, aktivieren Sie die Checkbox "Google Analytics"</li>
		<li>Sofern Sie nicht über ein anderes Plugin oder Ihr Wordpress-Theme den Javascript-Quellcode für den Google Analytics Opt Out Cookie eingebunden haben, aktivieren Sie die Checkbox "Google Analytics Opt Out". <br />
		    <strong>Wichtig:</strong> Der Quellcode für den Google Analytics Opt Out muss muss auf Ihrer Webseite dann auf jeder Seite vor Ihrem Google Analytics Tracking Code eingebunden sein, sonst funktioniert das Opt Out nicht. Wenn Sie auf Nummer sicher gehen möchten, integrieren Sie Google Analytics ausschließlich über dieses Plugin hier.</li>
		<li>Moderne Browser unterstützen Preloading, welches die Performance beim Laden des Google Analytics Tracking Codes leicht verbessert. Sofern der Google Analytics Tracking Code dies auf Ihrer Webseite unterstützen soll, so aktivieren Sie diese Option.<br /><strong>Hinweis</strong>: Beim IE 9 und älteren mobilen Browseern kann diese Einstellung zu Performanceverlusten führen.</li>
		<li>Speichern Sie die Einstellung. Der komplette Quellcode f&uuml;r Google-Analytics wird nun, sofern dieses Plugin ver&ouml;ffentlicht ist, in Ihre Webseite integriert.</li>
		</ol>
		</div>
		
		<?php //echo __( '<b>Verwendung: </b>Fügen Sie einfach die von uns zur Verfügung gestellten HTML-Code in das jeweilige Feld ein. <br /> Danach können Sie die Shortcodes <code>[impressum]</code> und <code>[datenschutz]</code> in ihre Beiträge und Seiten einfügen.', 'wl' ); ?></p>


		<form method="post" action="options.php">
			<?php settings_fields( 'wl-erecht24-plugin-settings-group' ); ?>
			<?php do_settings_sections( 'wl-erecht24-plugin-settings-group' ); ?>
			<table class="form-table">
				<tr valign="top">
					<th scope="row"><?php echo __( 'Impressum', 'wl' ); ?>
						<br />
						<span style="font-weight: normal;"><?php echo __('Fügen Sie hier den HTML-Code des generierten Impressums ein', 'wl'); ?></span>
					</th>
					<td>
						<textarea name="imprint_text" rows="10"
								  cols="70"><?php echo esc_attr( get_option( 'imprint_text' ) ); ?></textarea>
					</td>
				</tr>

				<tr valign="top">
					<th scope="row"><?php echo __( 'Datenschutz', 'wl' ); ?>
						<br />
						<span style="font-weight: normal;"><?php echo __('Fügen Sie hier den HTML-Code der generierten Datenschutzerklärung ein', 'wl'); ?></span>
					</th>
					<td>
						<textarea name="privacy_text" rows="10"
								  cols="70"><?php echo esc_attr( get_option( 'privacy_text' ) ); ?></textarea>
					</td>
				</tr>
				
				<tr valign="top" id="google_analytics">
					<th scope="row">
						<?php echo __( 'Google Tracking ID ', 'wl' ); ?>
					</th>
					<td>
						<input type="text" name="google_tracking_id" placeholder="<?php echo __( 'UA-XXXXXXX-X', 'wl' ); ?>" value="<?php echo esc_attr( get_option( 'google_tracking_id' ) ); ?>" />
					</td>
				</tr>
				
				<tr valign="top">
					<th scope="row">
						<?php echo __( 'Google Analytics', 'wl' ); ?>
						<br />
						<span style="font-weight: normal;"><?php echo __('Möchten Sie den Google Analytics Tracking Code rechtssicher einbinden?', 'wl'); ?></span>
					</th>
					<td>
						<label><input type="checkbox" name="google_script" value="1" <?php checked( '1', get_option( 'google_script' ) ); ?>/>Google Analytics einbinden</label>
					</td>
				</tr>

				<tr valign="top">
					<th scope="row">
						<?php echo __( 'Google Analytics Opt Out', 'wl' ); ?>
						<br />
						<span style="font-weight: normal;"><?php echo __('Möchten Sie den Google Analytics OptOut Code einbinden?', 'wl'); ?></span>
					</th>
					<td>
						<label><input type="checkbox" name="google_optout_script" value="1" <?php checked( '1', get_option( 'google_optout_script' ) ); ?>/>Google Analytics OptOut Code einbinden</label>
					</td>
				</tr>
				
				<tr valign="top">
					<th scope="row">
						<?php echo __( 'Google Analytics Preloading (async)', 'wl' ); ?>
						<br />
						<span style="font-weight: normal;"><?php echo __('Möchten Sie für Google Analytics Preloading ermöglichen?', 'wl'); ?></span>
					</th>
					<td>
						<label><input type="checkbox" name="google_preloading" value="1" <?php checked( '1', get_option( 'google_preloading', 1 ) ); ?>/>Google Analytics Preloading ermöglichen</label>
					</td>
				</tr>

				
				
			</table>

			<?php submit_button(); ?>

		</form>
		<p class="wl-copyright">© 2017 by <a href="https://weslink.de" title="Weslink - your link to WordPress" target="_blank">Weslink - your link to WordPress</a></p>
	</div>
<?php }