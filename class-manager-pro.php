<?php
/**
 * Plugin Name: Class Manager Pro
 * Description: Advanced Class, Batch, Student and Payment Management System with Tutor LMS and Razorpay Integration
 * Version: 4.4.1
 * Author: Swaraj Fugare
 * Author URI: https://portfolio.matoshreecollection.in
 * Text Domain: class-manager-pro
 *
 * @package ClassManagerPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CMP_VERSION', '4.4.1' );
define( 'CMP_SCHEMA_VERSION', '4.4.0' );
define( 'CMP_PLUGIN_FILE', __FILE__ );
define( 'CMP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CMP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Returns whether the current request targets a Class Manager Pro REST webhook.
 *
 * Skips loading ~900 KB of plugin modules on Gutenberg /wp-json/wp/v2/ and WooCommerce REST requests.
 *
 * @return bool
 */
function cmp_is_cmp_rest_request() {
	$uri        = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	$rest_route = isset( $_GET['rest_route'] ) ? sanitize_text_field( wp_unslash( $_GET['rest_route'] ) ) : '';

	if ( '' !== $rest_route && false !== stripos( $rest_route, 'cmp/' ) ) {
		return true;
	}

	return '' !== $uri && ( false !== stripos( $uri, '/cmp/v1' ) || false !== stripos( $uri, 'rest_route=/cmp' ) || false !== stripos( $uri, 'rest_route=%2Fcmp' ) );
}

/**
 * Returns whether the current request is a public student registration form page or submission.
 *
 * @return bool
 */
function cmp_is_public_batch_request() {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
	if ( 'cmp_submit_public_batch_form' === $action ) {
		return true;
	}

	return ! is_admin() && ( isset( $_GET['token'] ) || isset( $_GET['cmp_batch_form'] ) );
}

/**
 * Returns whether the current wp-admin screen is a User Profile screen (for teacher signature fields).
 *
 * @return bool
 */
function cmp_is_profile_screen_request() {
	if ( ! is_admin() ) {
		return false;
	}

	global $pagenow;
	if ( isset( $pagenow ) && in_array( $pagenow, array( 'profile.php', 'user-edit.php' ), true ) ) {
		return true;
	}

	$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( (string) $_SERVER['SCRIPT_NAME'] ) : '';
	return in_array( $script, array( 'profile.php', 'user-edit.php' ), true ) || isset( $_POST['cmp_teacher_signature_url'] );
}

/**
 * Returns whether the current request needs Class Manager Pro admin files loaded.
 *
 * Avoids parsing ~380 KB of wp-admin page code on unrelated admin screens,
 * WordPress Heartbeat calls, and third-party AJAX requests.
 *
 * @return bool
 */
function cmp_should_load_admin_files() {
	if ( ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return true;
	}

	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
	if ( '' !== $action && 0 === strpos( $action, 'cmp_' ) ) {
		return true;
	}

	if ( ! is_admin() ) {
		return false;
	}

	if ( isset( $_GET['page'] ) ) {
		$page = sanitize_key( wp_unslash( $_GET['page'] ) );
		if ( 0 === strpos( $page, 'cmp-' ) || 0 === strpos( $page, 'cmp_' ) || 'class-manager-pro' === $page ) {
			return true;
		}
	}

	return false;
}

/**
 * Returns whether the current request needs the core Class Manager Pro PHP modules loaded.
 *
 * Keeps frontend blog/shop/course pages, Gutenberg editor saves, Heartbeat AJAX,
 * and unrelated wp-admin screens completely free of ~920 KB plugin parsing overhead.
 *
 * @return bool
 */
function cmp_should_load_core_files() {
	return cmp_should_load_admin_files()
		|| cmp_is_public_batch_request()
		|| cmp_is_cmp_rest_request()
		|| cmp_is_profile_screen_request();
}

/**
 * Loads core plugin modules on demand (idempotent).
 *
 * @param bool $include_public Whether to also load public form rendering helpers.
 * @return void
 */
function cmp_load_core_files( $include_public = false ) {
	static $core_loaded         = false;
	static $public_loaded       = false;
	static $razorpay_loaded     = false;
	static $smartcertify_loaded = false;
	static $whatsapp_loaded     = false;

	if ( ! $core_loaded ) {
		$core_loaded = true;
		require_once CMP_PLUGIN_DIR . 'includes/functions.php';
		require_once CMP_PLUGIN_DIR . 'includes/next-version.php';
		require_once CMP_PLUGIN_DIR . 'includes/tutor.php';
	}

	$is_cli_or_cron  = ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'WP_CLI' ) && WP_CLI );
	$is_ajax_request = function_exists( 'wp_doing_ajax' ) && wp_doing_ajax();
	$action          = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
	$page            = ( is_admin() && isset( $_GET['page'] ) ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	$is_public_flow  = $include_public || cmp_is_public_batch_request();
	$is_unscoped     = $is_cli_or_cron || $is_ajax_request || $is_public_flow || '' !== $action || '' === $page || cmp_is_cmp_rest_request();

	if ( ! $razorpay_loaded && ( $is_unscoped || in_array( $page, array( 'cmp-razorpay-import', 'cmp-batches', 'cmp-payments', 'cmp-settings' ), true ) ) ) {
		$razorpay_loaded = true;
		require_once CMP_PLUGIN_DIR . 'includes/razorpay.php';
	}

	if ( ! $smartcertify_loaded && ( $is_unscoped || in_array( $page, array( 'cmp-batches', 'cmp-students', 'cmp-classes', 'cmp-settings' ), true ) ) ) {
		$smartcertify_loaded = true;
		require_once CMP_PLUGIN_DIR . 'includes/smartcertify-integration.php';
	}

	if ( ! $whatsapp_loaded && ( $is_unscoped || in_array( $page, array( 'cmp-batches', 'cmp-students', 'cmp-interested-students', 'cmp-settings' ), true ) ) ) {
		$whatsapp_loaded = true;
		require_once CMP_PLUGIN_DIR . 'includes/whatsapp.php';
	}

	if ( $is_public_flow && ! $public_loaded ) {
		$public_loaded = true;
		require_once CMP_PLUGIN_DIR . 'includes/public.php';
	}
}

/**
 * Loads only the admin screen file(s) required for the current CMP screen or action.
 *
 * @return void
 */
function cmp_load_scoped_admin_files() {
	$is_cli_or_cron = ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'WP_CLI' ) && WP_CLI );
	$action         = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
	$page           = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	$page_map = array(
		'cmp-dashboard'           => array( 'admin/dashboard.php' ),
		'cmp-all-data'            => array( 'admin/all-data.php' ),
		'cmp-classes'             => array( 'admin/classes.php' ),
		'cmp-batches'             => array( 'admin/batches.php' ),
		'cmp-students'            => array( 'admin/students.php' ),
		'cmp-interested-students' => array( 'admin/interested-students.php' ),
		'cmp-add-new'             => array( 'admin/add-new.php', 'admin/batches.php', 'admin/students.php' ),
		'cmp-payments'            => array( 'admin/payments.php' ),
		'cmp-payments-trash'      => array( 'admin/payments.php' ),
		'cmp-razorpay-import'     => array( 'admin/razorpay-import.php', 'admin/payments.php' ),
		'cmp-teacher-console'     => array( 'admin/teacher-console.php', 'admin/batches.php' ),
		'cmp-analytics'           => array( 'admin/analytics.php' ),
		'cmp-settings'            => array( 'admin/settings.php' ),
		'class-manager-pro'       => array( 'admin/dashboard.php' ),
	);

	if ( ! $is_cli_or_cron && '' === $action && '' !== $page && isset( $page_map[ $page ] ) ) {
		foreach ( $page_map[ $page ] as $rel_file ) {
			require_once CMP_PLUGIN_DIR . $rel_file;
		}
		return;
	}

	// AJAX/post actions or CRON/WP-CLI may invoke cross-module helpers (payment rows, razorpay detection).
	foreach ( array(
		'admin/dashboard.php',
		'admin/all-data.php',
		'admin/classes.php',
		'admin/batches.php',
		'admin/students.php',
		'admin/interested-students.php',
		'admin/add-new.php',
		'admin/payments.php',
		'admin/razorpay-import.php',
		'admin/teacher-console.php',
		'admin/analytics.php',
		'admin/settings.php',
	) as $rel_file ) {
		require_once CMP_PLUGIN_DIR . $rel_file;
	}
}

if ( cmp_should_load_core_files() ) {
	cmp_load_core_files();
	if ( cmp_should_load_admin_files() ) {
		cmp_load_scoped_admin_files();
	}
}

register_activation_hook( __FILE__, 'cmp_activate_plugin' );
register_deactivation_hook( __FILE__, 'cmp_deactivate_plugin' );

/**
 * Handles plugin activation routines.
 */
function cmp_activate_plugin() {
	cmp_load_core_files( true );
	require_once CMP_PLUGIN_DIR . 'includes/db.php';
	cmp_install();
	cmp_schedule_daily_fee_reminders();
	if ( function_exists( 'cmp_schedule_daily_institute_digest' ) ) {
		cmp_schedule_daily_institute_digest();
	}
}

/**
 * Handles plugin deactivation routines.
 */
function cmp_deactivate_plugin() {
	cmp_load_core_files();
	cmp_clear_scheduled_fee_reminders();
	cmp_clear_scheduled_hook( 'cmp_daily_institute_digest_cron' );
}

/**
 * Runs database upgrades on plugin updates without loading db.php on normal requests.
 */
function cmp_maybe_upgrade() {
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return;
	}

	$installed_version = (string) get_option( 'cmp_db_version', '' );

	if ( CMP_VERSION === $installed_version ) {
		return;
	}

	$schema_version   = defined( 'CMP_SCHEMA_VERSION' ) ? CMP_SCHEMA_VERSION : CMP_VERSION;
	$installed_schema = (string) get_option( 'cmp_schema_version', '' );

	// Avoid parsing db.php or running 13 dbDelta() table checks on code-only patch updates.
	if ( $schema_version === $installed_schema || ( '' === $installed_schema && '' !== $installed_version && version_compare( $installed_version, $schema_version, '>=' ) ) ) {
		if ( $schema_version !== $installed_schema ) {
			update_option( 'cmp_schema_version', $schema_version, true );
		}
		update_option( 'cmp_db_version', CMP_VERSION, true );
		return;
	}

	$lock_key = 'cmp_upgrade_lock_' . CMP_VERSION;
	if ( get_transient( $lock_key ) ) {
		return;
	}

	set_transient( $lock_key, 1, 120 );

	try {
		cmp_load_core_files( true );
		require_once CMP_PLUGIN_DIR . 'includes/db.php';
		cmp_install();
	} finally {
		delete_transient( $lock_key );
	}
}

/**
 * Registers CMP REST routes when serving a CMP webhook endpoint.
 */
function cmp_bootstrap_rest_routes() {
	if ( ! cmp_is_cmp_rest_request() ) {
		return;
	}

	cmp_load_core_files();
	if ( class_exists( 'CMP_Razorpay_Webhook' ) ) {
		CMP_Razorpay_Webhook::register_routes();
	}
}

/**
 * Lightweight teacher batch check for admin_menu when full core files are not loaded.
 *
 * @return bool
 */
function cmp_fast_teacher_has_batches() {
	if ( function_exists( 'cmp_current_user_has_teacher_batches' ) ) {
		return cmp_current_user_has_teacher_batches();
	}

	global $wpdb;
	$user_id = get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}

	$epoch     = (string) get_option( 'cmp_cache_epoch', '1' );
	$cache_key = 'cmp_tb_' . $user_id . '_' . $epoch;
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return (bool) $cached;
	}

	$has = (bool) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT 1 FROM {$wpdb->prefix}cmp_batches WHERE teacher_user_id = %d LIMIT 1",
			$user_id
		)
	);
	set_transient( $cache_key, $has ? '1' : '0', 10 * MINUTE_IN_SECONDS );
	return $has;
}

add_action( 'admin_menu', 'cmp_register_admin_menu' );
add_action( 'admin_init', 'cmp_maybe_prevent_admin_cache' );
add_action( 'admin_enqueue_scripts', 'cmp_enqueue_admin_assets' );
add_action( 'rest_api_init', 'cmp_bootstrap_rest_routes' );
add_action( 'plugins_loaded', 'cmp_maybe_upgrade' );
if ( cmp_is_public_batch_request() ) {
	add_action( 'template_redirect', 'cmp_maybe_render_public_batch_page' );
}

/**
 * Ensures Class Manager Pro admin screens are never served from page/proxy caches.
 */
function cmp_maybe_prevent_admin_cache() {
	if ( ! is_admin() || wp_doing_ajax() || headers_sent() ) {
		return;
	}

	$page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : '';
	if ( 0 === strpos( $page, 'cmp-' ) ) {
		nocache_headers();
	}
}

/**
 * Registers wp-admin menu pages.
 */
function cmp_register_admin_menu() {
	add_menu_page(
		__( 'Class Manager Pro', 'class-manager-pro' ),
		__( 'Class Manager Pro', 'class-manager-pro' ),
		'manage_options',
		'cmp-dashboard',
		'cmp_render_dashboard_page',
		'dashicons-welcome-learn-more',
		26
	);

	add_submenu_page( 'cmp-dashboard', __( 'Dashboard', 'class-manager-pro' ), __( 'Dashboard', 'class-manager-pro' ), 'manage_options', 'cmp-dashboard', 'cmp_render_dashboard_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Students', 'class-manager-pro' ), __( 'Students', 'class-manager-pro' ), 'manage_options', 'cmp-students', 'cmp_render_students_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Classes & Batches', 'class-manager-pro' ), __( 'Classes & Batches', 'class-manager-pro' ), 'manage_options', 'cmp-batches', 'cmp_render_batches_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Payments', 'class-manager-pro' ), __( 'Payments', 'class-manager-pro' ), 'manage_options', 'cmp-payments', 'cmp_render_payments_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Reports & Analytics', 'class-manager-pro' ), __( 'Reports & Analytics', 'class-manager-pro' ), 'manage_options', 'cmp-analytics', 'cmp_render_analytics_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Teachers', 'class-manager-pro' ), __( 'Teachers', 'class-manager-pro' ), 'manage_options', 'cmp-teacher-console', 'cmp_render_teacher_console_page' );
	add_submenu_page( 'cmp-dashboard', __( 'Settings', 'class-manager-pro' ), __( 'Settings', 'class-manager-pro' ), 'manage_options', 'cmp-settings', 'cmp_render_settings_page' );

	$legacy_pages = array(
		array( __( 'Classes', 'class-manager-pro' ), 'cmp-classes', 'cmp_render_classes_page' ),
		array( __( 'Interested Students', 'class-manager-pro' ), 'cmp-interested-students', 'cmp_render_interested_students_page' ),
		array( __( 'All Data', 'class-manager-pro' ), 'cmp-all-data', 'cmp_render_all_data_page' ),
		array( __( 'Payment Trash', 'class-manager-pro' ), 'cmp-payments-trash', 'cmp_render_payment_trash_page' ),
		array( __( 'Razorpay Import', 'class-manager-pro' ), 'cmp-razorpay-import', 'cmp_render_razorpay_import_page' ),
	);

	foreach ( $legacy_pages as $legacy_page ) {
		add_submenu_page( null, $legacy_page[0], $legacy_page[0], 'manage_options', $legacy_page[1], $legacy_page[2] );
	}

	if ( ! current_user_can( 'manage_options' ) && cmp_fast_teacher_has_batches() ) {
		add_menu_page(
			__( 'My Classes', 'class-manager-pro' ),
			__( 'My Classes', 'class-manager-pro' ),
			'read',
			'cmp-teacher-console',
			'cmp_render_teacher_console_page',
			'dashicons-groups',
			27
		);
	}
}

/**
 * Enqueues plugin assets only on Class Manager Pro admin screens.
 *
 * @param string $hook Current admin hook.
 */
function cmp_enqueue_admin_assets( $hook ) {
	unset( $hook );

	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( 0 !== strpos( $page, 'cmp-' ) ) {
		return;
	}

	$css_version = file_exists( CMP_PLUGIN_DIR . 'assets/css/admin.css' )
		? CMP_VERSION . '.' . filemtime( CMP_PLUGIN_DIR . 'assets/css/admin.css' )
		: CMP_VERSION;

	wp_enqueue_style(
		'cmp-admin',
		CMP_PLUGIN_URL . 'assets/css/admin.css',
		array(),
		$css_version
	);

	if ( in_array( $page, array( 'cmp-analytics', 'cmp-dashboard' ), true ) ) {
		wp_enqueue_script(
			'chart-js',
			'https://cdn.jsdelivr.net/npm/chart.js',
			array(),
			'4.4.1',
			true
		);
	}

	wp_enqueue_script(
		'cmp-admin',
		CMP_PLUGIN_URL . 'assets/js/admin.js',
		array( 'jquery' ),
		CMP_VERSION,
		true
	);

	wp_localize_script(
		'cmp-admin',
		'CMPAdmin',
		array(
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'nonce'         => wp_create_nonce( 'cmp_admin_nonce' ),
			'deleteNonce'   => wp_create_nonce( 'cmp_delete_nonce' ),
			'attendanceNonce' => wp_create_nonce( 'cmp_save_attendance' ),
		)
	);
}
