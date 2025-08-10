<?php
/*
* Plugin Name: eRecht24 Safe Sharing
* Description: Dieses Plugin ermöglicht das rechtssichere Platzieren von Share-Buttons für Facebook, Twitter und anderen sozialen Netzwerken.
* Version: 2.0.22
* Author: eRecht24.de, Jan-Peter Lambeck & 3UU
* Author URI: https://www.e-recht24.de/
* License: MIT
* License URI: http://opensource.org/licenses/MIT
*/

// prevent direct calls to shariff.php
if ( ! class_exists('WP') ) { die(); }

require __DIR__ . '/vendor/autoload.php';

/**
 * Show hint that shariff 3UU and eRecht24 are conflicting
 */
if( function_exists( 'shariff3uu_update' ) ) {
	eRecht24shariff_load_plugin_textdomain();
	die( __( 'Please deactivate the plugin Shariff Wrapper. eRecht24 Safe Sharing fully replaces this plugin.', 'eRecht24shariff' ) );
} elseif( function_exists( 'erechtshare_update' )) {
	eRecht24shariff_load_plugin_textdomain();
	die( __( 'Please deactivate and uninstall the old version of eRecht24 Safe Sharing plugin.', 'eRecht24shariff' ) );
} else {
	require_once( 'shariff.php' );
}

/**
 * Load textdomain eRecht24shariff
 */
function eRecht24shariff_load_plugin_textdomain() {
    //load_plugin_textdomain('eRecht24shariff');
	load_plugin_textdomain( 'eRecht24shariff', FALSE, basename( dirname( __FILE__ ) ) . '/languages/' );
	load_plugin_textdomain( 'shariff', FALSE, basename( dirname( __FILE__ ) ) . '/languages/' );
}
add_action( 'plugins_loaded', 'eRecht24shariff_load_plugin_textdomain' );

/**
 * Enqueue scripts and styles
 */
function eRecht24shariff_admin_style() {
	add_action( 'plugins_loaded', 'eRecht24shariff_load_plugin_textdomain' );
	wp_enqueue_style( 'eRecht24shariffStyle',  plugins_url( 'css/eRecht24shariff.css', __FILE__ ));
}

add_action( 'admin_enqueue_scripts', 'eRecht24shariff_admin_style' );

/**
 * Echo html for angularJS sortable drag&drop list
 * @param $services
 */
function eRecht24shariff_echoSortableServiceList($services) {
	echo '<div ng-app="erechtshare" ng-controller="ServiceSelectionController">';
	echo '<h4>' . __('Active services', 'eRecht24shariff') . '</h4>
<ul dnd-list="activatedServices">
	<li
	ng-repeat="item in activatedServices"
	ng-bind="item.label"
	dnd-draggable="item"
	dnd-moved="activatedServices.splice($index, 1)"
    dnd-effect-allowed="move"
        dnd-selected="item.selected = !item.selected"
    ng-class="{\'selected\': item.selected}"
	></li></ul>';

	echo '<h4>' . __('Available services', 'eRecht24shariff') . '</h4>
<ul dnd-list="availableServices" style="margin-top:.5em">
	<li
	ng-repeat="item in availableServices"
	ng-bind="item.label"
	dnd-draggable="item"
	dnd-moved="availableServices.splice($index, 1)"
    dnd-effect-allowed="move"
    dnd-selected="item.selected = !item.selected"
    ng-class="{\'selected\': item.selected}"
	></li>
</ul>
';
	echo '<input type="hidden" name="shariff3uu_basic[services]" value="' . esc_html($services) . '">';
	echo '</div>';
}

// help section

function eRecht24shariff_help_section_callback() {
	echo '<p>';
	echo __( 'The WordPress plugin "eRecht24 Safe Sharing" has been developed in order to help protect the privacy of your visitors.', 'eRecht24shariff');
	echo ' ' . __( 'It is based on the Wordpress plugin "Shariff Wrapper" by <a href="https://www.jplambeck.de" target="_blank" rel="nofollow noopener noreferrer">Jan-Peter Lambeck</a> and <a href="http://www.datenverwurstungszentrale.com" target="_blank" rel="nofollow noopener noreferrer">3UU</a>.', 'eRecht24shariff' );
	echo ' ' . __( 'Both plugins are based on the original Shariff buttons developed by the German computer magazin <a href="http://ct.de/shariff" target="_blank" rel="nofollow noopener noreferrer">c\'t</a> that fullfill the strict data protection laws in Germany.', 'eRecht24shariff' );
	echo '</p>';
	echo '<p>';
	echo __( 'This is a list of all available options for the <code>[erechtshare]</code> shortcode:', 'eRecht24shariff' );
	echo '</p>';
	// shortcode table
	echo '<div style="display:table;background-color:#fff">';
	// head
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px;font-weight:bold">' . __( 'Name', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px;font-weight:bold">' . __( 'Options', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px;font-weight:bold">' . __( 'Default', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px;font-weight:bold">' . __( 'Example', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px;font-weight:bold">' . __( 'Description', 'shariff' ) . '</div>';
	echo '</div>';
	// services
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">services</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">facebook<br>twitter<br>whatsapp<br>threema<br>pinterest<br>linkedin<br>xing<br>tumblr<br>printer<br>rss</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">twitter|facebook|linkedin</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare services="facebook|twitter|xing"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Determines which buttons to show and in which order.', 'shariff' ) . '</div>';
	echo '</div>';
	// backend
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">backend</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">on<br>off</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">off</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare backend="on"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Enables share counts on the buttons.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// theme
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">theme</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">default<br>color<br>grey<br>white<br>round</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">default</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare theme="round"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Determines the main design of the buttons.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// button size
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">buttonsize</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">small<br>medium<br>large</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">medium</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare buttonsize="small"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Determines the button size regardless of theme choice.', 'shariff' ) . '</div>';
	echo '</div>';
	// buttonstretch
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">buttonstretch</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">0<br>1</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">0</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare buttonstretch="1"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Stretch buttons horizontally to full width.', 'shariff' ) . '</div>';
	echo '</div>';
	// borderradius
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">borderradius</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">1-50</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">50</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare borderradius="1"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the border radius for the round theme. 1 essentially equals a square.', 'shariff' ) . '</div>';
	echo '</div>';
	// maincolor
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">maincolor</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare maincolor="#000"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets a custom main color for all buttons (hexadecimal).', 'shariff' ) . '</div>';
	echo '</div>';
	// secondarycolor
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">secondarycolor</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare secondarycolor="#afafaf"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets a custom secondary color for all buttons (hexadecimal). The secondary color is, depending on theme, used for hover effects.', 'shariff' ) . '</div>';
	echo '</div>';
	// orientation
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">orientation</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">horizontal<br>vertical</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">horizontal</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare orientation="vertical"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the orientation of the buttons.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// alignment
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">align</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">flex-start<br>center<br>flex-end</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">flex-start</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare align="center"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the horizontal alignment of the buttons. flex-start means left, center is obvious and flex-end means right.', 'shariff' ) . '</div>';
	echo '</div>';
	// language
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">language</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">da, de, en, es, fi, fr, hr, hu, it, ja, ko, nl, no, pl, pt, ro, ru, sk, sl, sr, sv, tr, zh</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Automatically selected by browser.', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare lang="de"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the language of the share buttons.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// headline
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">headline</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare headline="&lt;hr style=\'margin:20px 0\'&gt;&lt;p&gt;' . __( 'Please share this post:', 'shariff' ) . '&lt;/p&gt;"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Adds a headline above the Share buttons. Basic HTML as well as style and class attributes can be used. To remove a headline set on the plugins options page use headline="".', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// style
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">style</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare style="margin:20px;"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Adds custom <u>style</u> attributes to the container <u>around</u> eRecht24 Safe Sharing.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// cssclass
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">cssclass</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare class="classname"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Adds a custom <u>class</u> to the container <u>around</u> eRecht24 Safe Sharing.', 'eRecht24shariff' ) . '</div>';
	echo '</div>';
	// twitter_via
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">twitter_via</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare twitter_via="your_twittername"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the Twitter via tag.', 'shariff' ) . '</div>';
	echo '</div>';
	/*
	// flattruser
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">flattruser</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare flattruser="your_username"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the Flattr username.', 'shariff' ) . '</div>';
	echo '</div>';
	// patreonid
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">patreonid</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare patreonid="your_username"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the Patreon username.', 'shariff' ) . '</div>';
	echo '</div>';
	// paypalbuttonid
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">paypalbuttonid</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare paypalbuttonid="hosted_button_id"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the PayPal hosted button ID.', 'shariff' ) . '</div>';
	echo '</div>';
	// paypalmeid
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">paypalmeid</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare paypalmeid="name"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the PayPal.Me ID. Default amount can be added with a / e.g. name/25.', 'shariff' ) . '</div>';
	echo '</div>';
	// bitcoinaddress
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">bitcoinaddress</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare bitcoinaddress="bitcoin_address"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets the bitcoin address.', 'shariff' ) . '</div>';
	echo '</div>';
	*/
	// media
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">media</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'The post featured image or the first image of the post.</div>', 'shariff' );
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare media="http://www.mydomain.com/image.jpg"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Determines the default image to share for Pinterest, if no other usable image is found.', 'shariff' ) . '</div>';
	echo '</div>';
	/*
	// info_url
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">info_url</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">http://ct.de/-2467514</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare info_url="http://www.mydomain.com/shariff-buttons"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Sets a custom link for the info button.', 'shariff' ) . '</div>';
	echo '</div>';
	*/
	// url
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">url</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'The url of the current post or page.', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare url="http://www.mydomain.com/somepost"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the url to share. Only for special use cases.', 'shariff' ) . '</div>';
	echo '</div>';
	// title
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">title</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'The title of the current post or page.', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare title="' . __( 'My Post Title', 'shariff' ) . '"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the title to share. Only for special use cases.', 'shariff' ) . '</div>';
	echo '</div>';
	// timestamp
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">timestamp</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'The timestamp of the last modification of the current post or page.', 'shariff' ) . '</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare timestamp="1473240010"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Provides the time the current post or page was last modified as a timestamp. Used for determining the dynamic cache lifespan. Only for special use cases.', 'shariff' ) . '</div>';
	echo '</div>';
	// rssfeed
	echo '<div style="display:table-row">';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">rssfeed</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px"></div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">http://www.mydomain.com/feed/rss/</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">[erechtshare rssfeed="http://www.mydomain.com/feed/rss2/"]</div>';
	echo '<div style="display:table-cell;border:1px solid;padding:10px">' . __( 'Changes the rss feed url to another feed.', 'shariff' ) . '</div>';
	echo '</div>';

	echo '</div>';
}

function eRecht24shariff_advanced_section_callback(){
	echo __( 'This configures the advanced options regarding specific services. If you are unsure about an option, take a look at the ', 'eRecht24shariff' );
	echo '<a href="' . get_bloginfo('wpurl') . '/wp-admin/options-general.php?page=erecht24share&tab=shariff3uu_help">';
	echo __( 'Help Section</a>.', 'eRecht24shariff' );
}

/**
 * Add meta links (settings and support forum) to our entry on the plugin page.
 *
 * @param array  $links Array of all current links.
 * @param string $file Path to plugin of the current element.
 *
 * @return array New array including our links to settings and support forum.
 */
function shariff3uu_meta_links( $links, $file ) {
    $plugin = plugin_basename( __FILE__ );
    // Create link.
    if ( $file === $plugin ) {
        return array_merge(
            $links,
            array( '<a href="' . site_url() . '/wp-admin/options-general.php?page=erecht24share">' . __( 'Settings', 'shariff' ) . '</a>' )
        );
    }
    return $links;
}
add_filter( 'plugin_row_meta', 'shariff3uu_meta_links', 10, 2 );

// Fix for "real category manager" Plugin
if (!class_exists('\Puc_v4p11_Autoloader')) {
    require_once(plugin_dir_path( __FILE__ ) . 'vendor/yahnis-elsts/plugin-update-checker/' . 'plugin-update-checker.php');
}

// Initiate the plugin update checker
// For Filebird Pro Plugin
$requiredClasses = [
    '\Puc_v4p11_Vcs_GitLabApi' => 'Puc/v4p11/Vcs/GitLabApi.php',
    '\Puc_v4p11_Vcs_PluginUpdateChecker' => 'Puc/v4p11/Vcs/PluginUpdateChecker.php',
];
foreach ($requiredClasses as $className => $phpfile) {
    if (!class_exists($className))
        require_once(plugin_dir_path( __FILE__ ) . 'vendor/yahnis-elsts/plugin-update-checker/' . $phpfile);
}

/* updates */
$updateChecker = new Puc_v4p11_Vcs_PluginUpdateChecker(
	new Puc_v4p11_Vcs_GitLabApi('https://git.muensmedia.de/erecht24/wordpress-safe-sharing/'),
	__FILE__,
	'e-recht24-share'
);
$updateChecker->setAuthentication('n96yn4PFAaw7w8e6Y4q1');
$updateChecker->setBranch('master');
// Add icons for Dashboard > Updates screen.
$updateChecker->addResultFilter( function( $info, $response = null ) {
	$info->icons = array(
		'1x' => plugins_url( 'assets/icon-128x128.png', __FILE__ ),
		'2x' => plugins_url( 'assets/icon-256x256.png', __FILE__ ),
	);
	return $info;
});
