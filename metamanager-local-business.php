<?php
/**
 * Plugin Name: MetaManager Local Business
 * Description: Local business directory for MetaManager — industry CPTs for business listings with LocalBusiness schema, listing details, and vCard/JSON/CSV downloads.
 * Version: 1.0.12
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: Gap Creek Media
 * License: GPL-2.0-or-later
 * Text Domain: metamanager-local-business
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMLB_VERSION', '1.0.12' );
define( 'MMLB_PATH', plugin_dir_path( __FILE__ ) );
define( 'MMLB_URL', plugin_dir_url( __FILE__ ) );

require_once MMLB_PATH . 'includes/class-mmlb-settings.php';
require_once MMLB_PATH . 'includes/class-mmlb-fields.php';
require_once MMLB_PATH . 'includes/class-mmlb-directory.php';
require_once MMLB_PATH . 'includes/class-mmlb-metabox.php';
require_once MMLB_PATH . 'includes/class-mmlb-schema.php';
require_once MMLB_PATH . 'includes/class-mmlb-details.php';
require_once MMLB_PATH . 'includes/class-mmlb-updater.php';

MMLB_Updater::init();

add_action( 'wp_enqueue_scripts', static function () {
	wp_register_style( 'mmlb-directory', MMLB_URL . 'assets/mmlb-directory.css', array(), MMLB_VERSION );

	$on_listing = is_singular( MM_Local_Business_Fields::all_cpts() ) || is_post_type_archive( MM_Local_Business_Fields::all_cpts() );
	if ( $on_listing ) {
		wp_enqueue_style( 'mmlb-directory' );
		$selectors = array( '.mmlb-detail-download' );
		if ( ! MM_Local_Business_Settings::metamanager_available() ) {
			$selectors[] = '.mm-archive-card__link';
		}
		wp_add_inline_style( 'mmlb-directory', MM_Local_Business_Settings::button_css( ...$selectors ) );
	}
} );

add_action( 'admin_notices', static function () {
	if ( MM_Local_Business_Settings::metamanager_available() ) {
		return;
	}
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>MetaManager Local Business:</strong> MetaManager is not active. The directory is running in fallback mode — listings work with built-in schema and styling defaults. Activate MetaManager for shared schema nodes, sitemap inclusion, and the Button Styles / MM Archives settings.</p></div>';
} );

MM_Local_Business_Directory::init();
MM_Local_Business_Metabox::init();
MM_Local_Business_Schema::init();
MM_Local_Business_Details::init();

register_activation_hook( __FILE__, array( 'MM_Local_Business_Directory', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'MM_Local_Business_Directory', 'deactivate' ) );
