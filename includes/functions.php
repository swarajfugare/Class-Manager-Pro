<?php
/**
 * Shared helpers, CRUD actions, AJAX handlers, and CSV exports.
 *
 * @package ClassManagerPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_cmp_save_class', 'cmp_handle_save_class' );
add_action( 'admin_post_cmp_delete_class', 'cmp_handle_delete_class' );
add_action( 'admin_post_cmp_save_batch', 'cmp_handle_save_batch' );
add_action( 'admin_post_cmp_delete_batch', 'cmp_handle_delete_batch' );
add_action( 'admin_post_cmp_save_student', 'cmp_handle_save_student' );
add_action( 'admin_post_cmp_delete_student', 'cmp_handle_delete_student' );
add_action( 'admin_post_cmp_save_payment', 'cmp_handle_save_payment' );
add_action( 'admin_post_cmp_delete_payment', 'cmp_handle_delete_payment' );
add_action( 'admin_post_cmp_restore_payment', 'cmp_handle_restore_payment' );
add_action( 'admin_post_cmp_force_delete_payment', 'cmp_handle_force_delete_payment' );
add_action( 'admin_post_cmp_undo_admin_action', 'cmp_handle_undo_admin_action' );
add_action( 'admin_post_cmp_redo_admin_action', 'cmp_handle_redo_admin_action' );
add_action( 'admin_post_cmp_save_settings', 'cmp_handle_save_settings' );
add_action( 'admin_post_cmp_save_smartcertify_settings', 'cmp_handle_save_smartcertify_settings' );
add_action( 'admin_post_cmp_generate_batch_certificates_again', 'cmp_handle_generate_batch_certificates_again' );
add_action( 'admin_post_cmp_import_detected_razorpay_keys', 'cmp_handle_import_detected_razorpay_keys' );
add_action( 'admin_post_cmp_manual_import_razorpay', 'cmp_handle_manual_import_razorpay' );
add_action( 'admin_post_cmp_import_razorpay_page_to_batch', 'cmp_handle_import_razorpay_page_to_batch' );
add_action( 'admin_post_cmp_test_razorpay_connection', 'cmp_handle_test_razorpay_connection' );
add_action( 'admin_post_cmp_import_batch_sheet_data', 'cmp_handle_import_batch_sheet_data' );
add_action( 'admin_post_cmp_import_students_file', 'cmp_handle_import_students_file' );
add_action( 'admin_post_cmp_download_batch_import_template', 'cmp_handle_download_batch_import_template' );
add_action( 'admin_post_cmp_save_expense', 'cmp_handle_save_expense' );
add_action( 'admin_post_cmp_delete_expense', 'cmp_handle_delete_expense' );
add_action( 'admin_post_cmp_save_sms_settings', 'cmp_handle_save_sms_settings' );
add_action( 'admin_post_cmp_send_fee_reminders', 'cmp_handle_send_fee_reminders' );
add_action( 'admin_post_cmp_send_student_follow_up_email', 'cmp_handle_send_student_follow_up_email' );
add_action( 'admin_post_cmp_save_attendance_settings', 'cmp_handle_save_attendance_settings' );
add_action( 'admin_post_cmp_save_attendance', 'cmp_handle_save_attendance' );
add_action( 'admin_post_cmp_sync_razorpay_payments', 'cmp_handle_sync_razorpay_payments' );
add_action( 'admin_post_cmp_sync_all_payment_pages', 'cmp_handle_sync_all_payment_pages' );
add_action( 'admin_post_cmp_enroll_student_next_course', 'cmp_handle_enroll_student_next_course' );
add_action( 'admin_post_cmp_quick_student_status_change', 'cmp_handle_quick_student_status_change' );
add_action( 'admin_post_cmp_quick_student_collect_payment', 'cmp_handle_quick_student_collect_payment' );
add_action( 'admin_post_cmp_quick_student_enroll_another_class', 'cmp_handle_quick_student_enroll_another_class' );
add_action( 'admin_post_cmp_quick_student_update_notes', 'cmp_handle_quick_student_update_notes' );
add_action( 'admin_init', 'cmp_handle_csv_export' );
add_action( 'init', 'cmp_schedule_daily_fee_reminders' );
add_action( 'init', 'cmp_disable_razorpay_payment_sync_automation' );
add_action( 'init', 'cmp_disable_auto_payment_pages_sync' );
add_action( 'init', 'cmp_schedule_daily_institute_digest' );
add_action( 'cmp_daily_fee_reminders', 'cmp_run_scheduled_fee_reminders' );
add_action( 'cmp_daily_institute_digest_cron', 'cmp_run_scheduled_daily_digest' );
add_action( 'admin_post_cmp_send_daily_digest_now', 'cmp_handle_send_daily_digest_now' );
add_action( 'cmp_smartcertify_class_saved', 'cmp_flush_dashboard_cache' );
add_action( 'cmp_smartcertify_batch_saved', 'cmp_flush_dashboard_cache' );
add_action( 'cmp_smartcertify_student_saved', 'cmp_flush_dashboard_cache' );
add_action( 'cmp_student_registered', 'cmp_flush_dashboard_cache' );
add_action( 'cmp_payment_recorded', 'cmp_flush_dashboard_cache' );
add_action( 'wp_ajax_cmp_filter_all_data', 'cmp_ajax_filter_all_data' );
add_action( 'wp_ajax_cmp_filter_students', 'cmp_ajax_filter_students' );
add_action( 'wp_ajax_cmp_filter_classes', 'cmp_ajax_filter_classes' );
add_action( 'wp_ajax_cmp_filter_batches', 'cmp_ajax_filter_batches' );
add_action( 'wp_ajax_cmp_filter_payments', 'cmp_ajax_filter_payments' );
add_action( 'wp_ajax_cmp_filter_interested_students', 'cmp_ajax_filter_interested_students' );
add_action( 'wp_ajax_cmp_delete_item', 'cmp_delete_item' );
add_action( 'wp_ajax_cmp_admin_entity_action', 'cmp_ajax_admin_entity_action' );
add_action( 'wp_ajax_cmp_bulk_student_action', 'cmp_ajax_bulk_student_action' );
add_action( 'wp_ajax_cmp_save_attendance_quick', 'cmp_ajax_save_attendance_quick' );
add_action( 'wp_ajax_cmp_send_student_follow_up_email', 'cmp_ajax_send_student_follow_up_email' );
add_action( 'wp_ajax_cmp_import_razorpay_page_to_batch', 'cmp_ajax_import_razorpay_page_to_batch' );
add_action( 'wp_ajax_cmp_process_razorpay_page_import_chunk', 'cmp_ajax_process_razorpay_page_import_chunk' );
add_action( 'wp_ajax_cmp_test_razorpay_connection', 'cmp_ajax_test_razorpay_connection' );
add_action( 'wp_ajax_cmp_import_students_file', 'cmp_ajax_import_students_file' );
add_action( 'wp_ajax_cmp_process_student_import_chunk', 'cmp_ajax_process_student_import_chunk' );
add_action( 'wp_ajax_cmp_save_class_ajax', 'cmp_ajax_save_class' );
add_action( 'wp_ajax_cmp_save_batch_ajax', 'cmp_ajax_save_batch' );
add_action( 'wp_ajax_cmp_save_student_ajax', 'cmp_ajax_save_student' );
add_action( 'wp_ajax_cmp_save_payment_ajax', 'cmp_ajax_save_payment' );
add_action( 'wp_ajax_cmp_save_interested_student_follow_up_ajax', 'cmp_ajax_save_interested_student_follow_up' );
add_action( 'wp_ajax_cmp_sync_all_payment_pages', 'cmp_ajax_sync_all_payment_pages' );
add_action( 'wp_ajax_cmp_fetch_razorpay_preview', 'cmp_ajax_fetch_razorpay_preview' );

/**
 * Returns a plugin table name.
 *
 * @param string $name Unprefixed CMP table suffix.
 * @return string
 */
function cmp_table( $name ) {
	global $wpdb;

	return $wpdb->prefix . 'cmp_' . $name;
}

/**
 * Stops execution for non-admin users.
 */
function cmp_require_manage_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access Class Manager Pro.', 'class-manager-pro' ) );
	}
}

/**
 * Stops AJAX execution for non-admin users with a JSON response.
 *
 * @return void
 */
function cmp_require_manage_options_ajax() {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}

	wp_send_json_error(
		array(
			'message' => __( 'You do not have permission to access Class Manager Pro.', 'class-manager-pro' ),
		),
		403
	);
}

/**
 * Renders the current admin notice from query args.
 */
function cmp_render_notice() {
	$message = sanitize_text_field( cmp_field( $_GET, 'cmp_message' ) );
	$type    = sanitize_key( cmp_field( $_GET, 'cmp_notice', 'success' ) );

	if ( '' === $message ) {
		return;
	}

	$class = 'notice notice-success';

	if ( 'error' === $type ) {
		$class = 'notice notice-error';
	} elseif ( 'warning' === $type ) {
		$class = 'notice notice-warning';
	}
	printf(
		'<div class="%1$s is-dismissible"><p>%2$s</p></div>',
		esc_attr( $class ),
		esc_html( $message )
	);
}

/**
 * Stores a payment operation notice for the current request.
 *
 * @param string $message Notice message.
 * @param string $type Notice type.
 * @return void
 */
function cmp_set_payment_operation_notice( $message, $type = 'warning' ) {
	$GLOBALS['cmp_payment_operation_notice'] = array(
		'message' => sanitize_text_field( $message ),
		'type'    => sanitize_key( $type ),
	);
}

/**
 * Pops a payment operation notice for the current request.
 *
 * @return array
 */
function cmp_pop_payment_operation_notice() {
	$notice = isset( $GLOBALS['cmp_payment_operation_notice'] ) && is_array( $GLOBALS['cmp_payment_operation_notice'] )
		? $GLOBALS['cmp_payment_operation_notice']
		: array();

	unset( $GLOBALS['cmp_payment_operation_notice'] );

	return array(
		'message' => sanitize_text_field( cmp_field( $notice, 'message' ) ),
		'type'    => sanitize_key( cmp_field( $notice, 'type', 'warning' ) ),
	);
}

/**
 * Builds a plugin admin URL.
 *
 * @param string $page Page slug.
 * @param array  $args Extra query args.
 * @return string
 */
function cmp_admin_url( $page, $args = array() ) {
	return add_query_arg(
		array_merge( array( 'page' => $page ), $args ),
		admin_url( 'admin.php' )
	);
}

/**
 * Renders a compact workflow tab bar.
 *
 * @param array  $tabs List of tab definitions.
 * @param string $current Current tab key.
 * @param string $label Accessible nav label.
 * @return void
 */
function cmp_render_workflow_tabs( $tabs, $current, $label = '' ) {
	if ( empty( $tabs ) || ! is_array( $tabs ) ) {
		return;
	}

	?>
	<nav class="nav-tab-wrapper cmp-tab-nav cmp-workflow-tabs" aria-label="<?php echo esc_attr( $label ? $label : __( 'Workflow sections', 'class-manager-pro' ) ); ?>">
		<?php foreach ( $tabs as $tab ) : ?>
			<?php
			$key   = sanitize_key( cmp_field( $tab, 'key' ) );
			$title = (string) cmp_field( $tab, 'label' );
			$url   = (string) cmp_field( $tab, 'url' );
			?>
			<a class="nav-tab <?php echo esc_attr( $key === $current ? 'nav-tab-active' : '' ); ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

/**
 * Renders the top-level admin workflow navigation.
 *
 * @param string $active Active page slug.
 * @return void
 */
function cmp_render_admin_workflow_nav( $active = '' ) {
	$active = sanitize_key( $active ? $active : cmp_field( $_GET, 'page', 'cmp-dashboard' ) );
	$groups = array(
		'cmp-dashboard'           => 'dashboard',
		'cmp-students'            => 'admissions',
		'cmp-interested-students'  => 'admissions',
		'cmp-classes'             => 'academics',
		'cmp-batches'             => 'academics',
		'cmp-payments'            => 'finance',
		'cmp-payments-trash'      => 'finance',
		'cmp-razorpay-import'     => 'finance',
		'cmp-analytics'           => 'reports',
		'cmp-teacher-console'     => 'teachers',
		'cmp-settings'            => 'settings',
		'cmp-all-data'            => 'settings',
	);
	$current_group = isset( $groups[ $active ] ) ? $groups[ $active ] : 'dashboard';
	$tabs = array(
		array( 'key' => 'dashboard', 'label' => __( 'Dashboard', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-dashboard' ) ),
		array( 'key' => 'admissions', 'label' => __( 'Admissions', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-students' ) ),
		array( 'key' => 'academics', 'label' => __( 'Classes & Batches', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-batches' ) ),
		array( 'key' => 'finance', 'label' => __( 'Finance', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-payments' ) ),
		array( 'key' => 'reports', 'label' => __( 'Reports', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-analytics' ) ),
		array( 'key' => 'teachers', 'label' => __( 'Teachers', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-teacher-console' ) ),
		array( 'key' => 'settings', 'label' => __( 'Settings', 'class-manager-pro' ), 'url' => cmp_admin_url( 'cmp-settings' ) ),
	);

	echo '<div class="cmp-global-nav">';
	cmp_render_workflow_tabs( $tabs, $current_group, __( 'Class Manager Pro sections', 'class-manager-pro' ) );
	echo '</div>';
}

/**
 * Redirects back to an admin page with a notice.
 *
 * @param string $page Page slug.
 * @param string $message Message.
 * @param string $type Notice type.
 * @param array  $args Extra args.
 */
function cmp_redirect( $page, $message, $type = 'success', $args = array() ) {
	wp_safe_redirect(
		cmp_admin_url(
			$page,
			array_merge(
				$args,
				array(
					'cmp_notice'  => $type,
					'cmp_message' => $message,
				)
			)
		)
	);
	exit;
}

/**
 * Sanitizes a form return page and keeps redirects inside plugin pages.
 *
 * @param string $page Raw page slug.
 * @param string $fallback Fallback page.
 * @return string
 */
function cmp_clean_return_page( $page, $fallback ) {
	$page = sanitize_key( is_scalar( $page ) ? (string) $page : '' );

	return 0 === strpos( $page, 'cmp-' ) ? $page : $fallback;
}

/**
 * Reads a scalar field from request data.
 *
 * @param array  $data Source array.
 * @param string $key Field key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function cmp_field( $data, $key, $default = '' ) {
	if ( ! isset( $data[ $key ] ) || ! is_scalar( $data[ $key ] ) ) {
		return $default;
	}

	return wp_unslash( $data[ $key ] );
}

/**
 * Normalizes a money input.
 *
 * @param mixed $value Raw value.
 * @return float
 */
function cmp_money_value( $value ) {
	$value = is_scalar( $value ) ? (string) $value : '0';
	$value = preg_replace( '/[^0-9.\-]/', '', $value );

	return max( 0, round( (float) $value, 2 ) );
}

/**
 * Returns the first non-empty scalar from a list.
 *
 * @param array $values Candidate values.
 * @return string
 */
function cmp_first_scalar_value( $values ) {
	foreach ( $values as $value ) {
		if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
			return trim( (string) $value );
		}
	}

	return '';
}

/**
 * Formats money for display.
 *
 * @param mixed $value Amount.
 * @return string
 */
function cmp_format_money( $value ) {
	return number_format_i18n( (float) $value, 2 );
}

/**
 * Current local MySQL datetime.
 *
 * @return string
 */
function cmp_current_datetime() {
	return current_time( 'mysql' );
}

/**
 * Returns the plugin log file path.
 *
 * @return string
 */
function cmp_get_log_file_path() {
	$upload_dir = wp_upload_dir();

	if ( empty( $upload_dir['basedir'] ) ) {
		return '';
	}

	return trailingslashit( $upload_dir['basedir'] ) . 'cmp-logs.txt';
}

/**
 * Writes a line to the plugin log file.
 *
 * @param string $level Log level.
 * @param string $message Message text.
 * @param array  $context Optional context.
 * @return void
 */
function cmp_log_event( $level, $message, $context = array() ) {
	$path = cmp_get_log_file_path();

	if ( '' === $path ) {
		return;
	}

	$timestamp = current_time( 'mysql' );
	$context   = is_array( $context ) && ! empty( $context ) ? ' ' . wp_json_encode( $context ) : '';
	$line      = sprintf( "[%s] %s: %s%s\n", $timestamp, strtoupper( sanitize_key( $level ) ), sanitize_text_field( $message ), $context );

	wp_mkdir_p( dirname( $path ) );
	file_put_contents( $path, $line, FILE_APPEND | LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
}

/**
 * Normalizes a list of IDs.
 *
 * @param array $values Raw values.
 * @return array
 */
function cmp_clean_absint_array( $values ) {
	if ( ! is_array( $values ) ) {
		return array();
	}

	return array_values( array_unique( array_filter( array_map( 'absint', $values ) ) ) );
}

/**
 * Stores a duplicate lead warning for the current admin user.
 *
 * @param string $message Warning message.
 * @return void
 */
function cmp_set_duplicate_lead_notice( $message ) {
	$user_id = get_current_user_id();

	if ( ! $user_id || '' === trim( (string) $message ) ) {
		return;
	}

	set_transient( 'cmp_duplicate_lead_notice_' . $user_id, sanitize_text_field( $message ), MINUTE_IN_SECONDS * 10 );
}

/**
 * Pops a duplicate lead warning for the current admin user.
 *
 * @return string
 */
function cmp_pop_duplicate_lead_notice() {
	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return '';
	}

	$key     = 'cmp_duplicate_lead_notice_' . $user_id;
	$message = (string) get_transient( $key );

	if ( '' !== $message ) {
		delete_transient( $key );
	}

	return sanitize_text_field( $message );
}

/**
 * Stores an admin audit log entry.
 *
 * @param string $action Action key.
 * @param string $object_type Object type.
 * @param int    $object_id Object ID.
 * @param string $message Optional log message.
 * @return int|WP_Error
 */
function cmp_log_admin_action( $action, $object_type, $object_id = 0, $message = '' ) {
	global $wpdb;

	$result = $wpdb->insert(
		cmp_table( 'admin_logs' ),
		array(
			'user_id'     => get_current_user_id(),
			'action'      => sanitize_key( $action ),
			'object_type' => sanitize_key( $object_type ),
			'object_id'   => absint( $object_id ),
			'message'     => sanitize_textarea_field( $message ),
			'created_at'  => cmp_current_datetime(),
		),
		array( '%d', '%s', '%s', '%d', '%s', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_admin_log_failed', __( 'Could not save admin log entry.', 'class-manager-pro' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Helper to log admin activity or events safely.
 *
 * @param string $action Action key.
 * @param string $message Activity message.
 * @param array  $context Optional context data.
 * @return int|WP_Error
 */
function cmp_log_admin_activity( $action, $message = '', $context = array() ) {
	$object_id   = isset( $context['student_id'] ) ? absint( $context['student_id'] ) : ( isset( $context['batch_id'] ) ? absint( $context['batch_id'] ) : 0 );
	$object_type = isset( $context['student_id'] ) ? 'student' : ( isset( $context['batch_id'] ) ? 'batch' : 'system' );

	return cmp_log_admin_action( $action, $object_type, $object_id, $message );
}

/**
 * Returns allowed dashboard date filters.
 *
 * @return array
 */
function cmp_dashboard_ranges() {
	return array( 'today', 'week', 'month' );
}

/**
 * Returns the selected dashboard range.
 *
 * @param string $range Requested range.
 * @return string
 */
function cmp_get_dashboard_range( $range = '' ) {
	$range = '' !== $range ? $range : cmp_field( $_GET, 'range', 'month' );
	$range = sanitize_key( $range );

	return in_array( $range, cmp_dashboard_ranges(), true ) ? $range : 'month';
}

/**
 * Returns date bounds for a dashboard or sync range.
 *
 * @param string $range Range key.
 * @return array
 */
function cmp_get_date_range_bounds( $range ) {
	$range      = cmp_get_dashboard_range( $range );
	$now        = current_time( 'timestamp' );
	$start_date = current_datetime();
	$end_date   = current_datetime();

	if ( 'today' === $range ) {
		$start_date->setTime( 0, 0, 0 );
		$end_date->setTime( 23, 59, 59 );
	} elseif ( 'week' === $range ) {
		$start_of_week = (int) get_option( 'start_of_week', 1 );
		$current_day   = (int) $start_date->format( 'w' );
		$delta         = $current_day - $start_of_week;

		if ( $delta < 0 ) {
			$delta += 7;
		}

		$start_date->modify( '-' . $delta . ' days' );
		$start_date->setTime( 0, 0, 0 );
		$end_date = clone $start_date;
		$end_date->modify( '+6 days' );
		$end_date->setTime( 23, 59, 59 );
	} else {
		$start_date->setDate( (int) wp_date( 'Y', $now ), (int) wp_date( 'm', $now ), 1 );
		$start_date->setTime( 0, 0, 0 );
		$end_date = clone $start_date;
		$end_date->modify( 'last day of this month' );
		$end_date->setTime( 23, 59, 59 );
	}

	return array(
		'start' => $start_date->format( 'Y-m-d H:i:s' ),
		'end'   => $end_date->format( 'Y-m-d H:i:s' ),
	);
}

/**
 * Returns the current admin page number.
 *
 * @return int
 */
function cmp_get_current_page_number() {
	return max( 1, absint( cmp_field( $_GET, 'paged', 1 ) ) );
}

/**
 * Returns the default records-per-page count.
 *
 * @return int
 */
function cmp_get_default_per_page() {
	return 20;
}

/**
 * Builds pagination data for list screens.
 *
 * @param int $total Total rows.
 * @param int $paged Current page.
 * @param int $per_page Rows per page.
 * @return array
 */
function cmp_get_pagination_data( $total, $paged, $per_page ) {
	$total    = max( 0, absint( $total ) );
	$paged    = max( 1, absint( $paged ) );
	$per_page = max( 1, absint( $per_page ) );

	return array(
		'total'       => $total,
		'paged'       => $paged,
		'per_page'    => $per_page,
		'total_pages' => max( 1, (int) ceil( $total / $per_page ) ),
		'offset'      => ( $paged - 1 ) * $per_page,
	);
}

/**
 * Renders simple pagination links.
 *
 * @param array $pagination Pagination data.
 * @param array $extra_args Query args to preserve.
 * @return void
 */
function cmp_render_pagination( $pagination, $extra_args = array() ) {
	$total_pages = isset( $pagination['total_pages'] ) ? absint( $pagination['total_pages'] ) : 1;
	$paged       = isset( $pagination['paged'] ) ? absint( $pagination['paged'] ) : 1;

	if ( $total_pages <= 1 ) {
		return;
	}

	$page = sanitize_key( cmp_field( $_GET, 'page' ) );
	?>
	<nav class="cmp-pagination" aria-label="<?php esc_attr_e( 'Pagination', 'class-manager-pro' ); ?>">
		<?php
		echo wp_kses_post(
			paginate_links(
				array(
					'base'      => add_query_arg(
						array_merge(
							array(
								'page'  => $page,
								'paged' => '%#%',
							),
							$extra_args
						),
						admin_url( 'admin.php' )
					),
					'format'    => '',
					'current'   => $paged,
					'total'     => $total_pages,
					'prev_text' => __( '&laquo; Previous', 'class-manager-pro' ),
					'next_text' => __( 'Next &raquo;', 'class-manager-pro' ),
					'type'      => 'plain',
				)
			)
		);
		?>
	</nav>
	<?php
}

/**
 * Inserts an activity log row.
 *
 * @param array $data Activity payload.
 * @return int|WP_Error
 */
function cmp_log_activity( $data ) {
	global $wpdb;

	$result = $wpdb->insert(
		cmp_table( 'activity_logs' ),
		array(
			'student_id'  => absint( cmp_field( $data, 'student_id', 0 ) ),
			'batch_id'    => absint( cmp_field( $data, 'batch_id', 0 ) ),
			'class_id'    => absint( cmp_field( $data, 'class_id', 0 ) ),
			'payment_id'  => absint( cmp_field( $data, 'payment_id', 0 ) ),
			'action'      => sanitize_key( cmp_field( $data, 'action' ) ),
			'message'     => sanitize_textarea_field( cmp_field( $data, 'message' ) ),
			'context'     => wp_json_encode( isset( $data['context'] ) ? $data['context'] : array() ),
			'created_by'  => get_current_user_id(),
			'created_at'  => cmp_current_datetime(),
		),
		array( '%d', '%d', '%d', '%d', '%s', '%s', '%s', '%d', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_activity_log_failed', __( 'Could not save activity log.', 'class-manager-pro' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Captures a normalized payment snapshot for audit history.
 *
 * @param object|array|null $payment Payment row.
 * @return array
 */
function cmp_get_payment_audit_snapshot( $payment ) {
	if ( is_array( $payment ) ) {
		$payment = (object) $payment;
	}

	if ( ! is_object( $payment ) ) {
		return array();
	}

	return array(
		'id'             => isset( $payment->id ) ? (int) $payment->id : 0,
		'student_id'     => isset( $payment->student_id ) ? (int) $payment->student_id : 0,
		'class_id'       => isset( $payment->class_id ) ? (int) $payment->class_id : 0,
		'batch_id'       => isset( $payment->batch_id ) ? (int) $payment->batch_id : 0,
		'amount'         => isset( $payment->amount ) ? round( (float) $payment->amount, 2 ) : 0,
		'payment_mode'   => isset( $payment->payment_mode ) ? sanitize_key( $payment->payment_mode ) : '',
		'transaction_id' => isset( $payment->transaction_id ) ? sanitize_text_field( $payment->transaction_id ) : '',
		'payment_date'   => isset( $payment->payment_date ) ? sanitize_text_field( $payment->payment_date ) : '',
		'is_deleted'     => ! empty( $payment->is_deleted ) ? 1 : 0,
	);
}

/**
 * Stores a payment audit entry.
 *
 * @param int              $payment_id Payment ID.
 * @param int              $student_id Student ID.
 * @param string           $action_type Action type.
 * @param object|array|null $old_value Old payment snapshot.
 * @param object|array|null $new_value New payment snapshot.
 * @return int|WP_Error
 */
function cmp_log_payment_audit( $payment_id, $student_id, $action_type, $old_value = null, $new_value = null ) {
	global $wpdb;

	$result = $wpdb->insert(
		cmp_table( 'payment_audit_logs' ),
		array(
			'payment_id'     => absint( $payment_id ),
			'student_id'     => absint( $student_id ),
			'old_value'      => ! empty( $old_value ) ? wp_json_encode( cmp_get_payment_audit_snapshot( $old_value ) ) : '',
			'new_value'      => ! empty( $new_value ) ? wp_json_encode( cmp_get_payment_audit_snapshot( $new_value ) ) : '',
			'action_type'    => sanitize_key( $action_type ),
			'admin_user_id'  => get_current_user_id(),
			'created_at'     => cmp_current_datetime(),
		),
		array( '%d', '%d', '%s', '%s', '%s', '%d', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_payment_audit_failed', __( 'Could not save payment audit history.', 'class-manager-pro' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Returns payment audit rows.
 *
 * @param int $payment_id Payment ID.
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_payment_audit_history( $payment_id, $limit = 20 ) {
	global $wpdb;

	$payment_id = absint( $payment_id );
	$limit      = max( 1, absint( $limit ) );

	if ( ! $payment_id ) {
		return array();
	}

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT a.*, u.display_name AS admin_name
			FROM ' . cmp_table( 'payment_audit_logs' ) . ' a
			LEFT JOIN ' . $wpdb->users . ' u ON u.ID = a.admin_user_id
			WHERE a.payment_id = %d
			ORDER BY a.created_at DESC, a.id DESC
			LIMIT %d',
			$payment_id,
			$limit
		)
	);
}

/**
 * Formats a payment audit snapshot for admin tables.
 *
 * @param string $value Stored audit snapshot JSON.
 * @return string
 */
function cmp_get_payment_audit_snapshot_summary( $value ) {
	$value = is_scalar( $value ) ? (string) $value : '';

	if ( '' === trim( $value ) ) {
		return __( 'Not available', 'class-manager-pro' );
	}

	$data = json_decode( $value, true );

	if ( ! is_array( $data ) ) {
		return sanitize_text_field( $value );
	}

	$parts = array(
		sprintf(
			/* translators: %s: student fee amount */
			__( 'Student Fee: %s', 'class-manager-pro' ),
			cmp_format_money( cmp_field( $data, 'amount', 0 ) )
		),
		sprintf(
			/* translators: %s: payment mode */
			__( 'Mode: %s', 'class-manager-pro' ),
			ucfirst( sanitize_key( cmp_field( $data, 'payment_mode', 'manual' ) ) )
		),
		sprintf(
			/* translators: %s: payment date */
			__( 'Date: %s', 'class-manager-pro' ),
			sanitize_text_field( cmp_field( $data, 'payment_date', __( 'Not set', 'class-manager-pro' ) ) )
		),
	);

	if ( (float) cmp_field( $data, 'charge_amount', 0 ) > 0 ) {
		$parts[] = sprintf(
			/* translators: %s: net amount received */
			__( 'Net Received: %s', 'class-manager-pro' ),
			cmp_format_money( cmp_field( $data, 'final_amount', cmp_field( $data, 'amount', 0 ) ) )
		);
	}

	$transaction_id = sanitize_text_field( cmp_field( $data, 'transaction_id' ) );

	if ( '' !== $transaction_id ) {
		$parts[] = sprintf(
			/* translators: %s: transaction ID */
			__( 'Transaction: %s', 'class-manager-pro' ),
			$transaction_id
		);
	}

	if ( ! empty( $data['is_deleted'] ) ) {
		$parts[] = __( 'Status: Trashed', 'class-manager-pro' );
	}

	return implode( ' | ', $parts );
}

/**
 * Returns activity logs for a batch or student.
 *
 * @param array $args Query args.
 * @return array
 */
function cmp_get_activity_logs( $args = array() ) {
	global $wpdb;

	$args = wp_parse_args(
		$args,
		array(
			'batch_id'   => 0,
			'student_id' => 0,
			'limit'      => 20,
		)
	);

	$where  = array();
	$params = array();

	$where[] = cmp_get_failed_payment_placeholder_student_where_sql( 's' );

	if ( ! empty( $args['batch_id'] ) ) {
		$where[]  = 'l.batch_id = %d';
		$params[] = absint( $args['batch_id'] );
	}

	if ( ! empty( $args['student_id'] ) ) {
		$where[]  = 'l.student_id = %d';
		$params[] = absint( $args['student_id'] );
	}

	$sql = 'SELECT l.id, l.student_id, l.batch_id, l.class_id, l.payment_id, l.action, l.message, l.context, l.created_at,
		s.name AS student_name, s.unique_id AS student_unique_id, b.batch_name, c.name AS class_name
		FROM ' . cmp_table( 'activity_logs' ) . ' l
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = l.student_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = l.batch_id
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = l.class_id';

	if ( ! empty( $where ) ) {
		$sql .= ' WHERE ' . implode( ' AND ', $where );
	}

	$sql .= ' ORDER BY l.created_at DESC, l.id DESC';

	if ( ! empty( $args['limit'] ) ) {
		$sql .= ' LIMIT ' . absint( $args['limit'] );
	}

	return ! empty( $params ) ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
}

/**
 * Returns a reusable SQL condition that excludes legacy failed-payment placeholder students.
 *
 * @param string $student_alias Students table alias.
 * @return string
 */
function cmp_get_failed_payment_placeholder_student_where_sql( $student_alias = 's' ) {
	$student_alias = preg_replace( '/[^A-Za-z0-9_]/', '', (string) $student_alias );

	if ( '' === $student_alias ) {
		$student_alias = 's';
	}

	return '(' . $student_alias . '.id IS NULL OR NOT (
		COALESCE(' . $student_alias . '.batch_id, 0) = 0
		AND COALESCE(' . $student_alias . '.paid_fee, 0) <= 0
		AND (
			LOWER(COALESCE(' . $student_alias . '.notes, \'\')) LIKE \'%payment import status: failed%\'
			OR LOWER(COALESCE(' . $student_alias . '.notes, \'\')) LIKE \'%pending payment import student%\'
		)
	))';
}

/**
 * Returns the lifetime value for a student.
 *
 * @param int $student_id Student ID.
 * @return float
 */
function cmp_get_student_ltv( $student_id ) {
	global $wpdb;

	return (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(amount), 0) FROM ' . cmp_table( 'payments' ) . ' WHERE student_id = %d AND is_deleted = 0',
			absint( $student_id )
		)
	);
}

/**
 * Returns the SQL expression for a payment's class context.
 *
 * @param string $payment_alias Payment table alias.
 * @param string $student_alias Student table alias.
 * @return string
 */
function cmp_payment_class_sql( $payment_alias = 'p', $student_alias = 's' ) {
	return 'COALESCE(NULLIF(' . $payment_alias . '.class_id, 0), ' . $student_alias . '.class_id, 0)';
}

/**
 * Returns the SQL expression for a payment's batch context.
 *
 * @param string $payment_alias Payment table alias.
 * @param string $student_alias Student table alias.
 * @return string
 */
function cmp_payment_batch_sql( $payment_alias = 'p', $student_alias = 's' ) {
	return 'COALESCE(NULLIF(' . $payment_alias . '.batch_id, 0), ' . $student_alias . '.batch_id, 0)';
}

/**
 * Returns a human label for an admin log action.
 *
 * @param string $action Action key.
 * @return string
 */
function cmp_get_admin_log_action_label( $action ) {
	$labels = array(
		'add_class'            => __( 'Add Class', 'class-manager-pro' ),
		'edit_class'           => __( 'Edit Class', 'class-manager-pro' ),
		'delete_class'         => __( 'Delete Class', 'class-manager-pro' ),
		'add_batch'            => __( 'Add Batch', 'class-manager-pro' ),
		'edit_batch'           => __( 'Edit Batch', 'class-manager-pro' ),
		'delete_batch'         => __( 'Delete Batch', 'class-manager-pro' ),
		'add_student'          => __( 'Add Student', 'class-manager-pro' ),
		'edit_student'         => __( 'Edit Student', 'class-manager-pro' ),
		'delete_student'       => __( 'Delete Student', 'class-manager-pro' ),
		'add_payment'          => __( 'Payment Added', 'class-manager-pro' ),
		'edit_payment'         => __( 'Payment Updated', 'class-manager-pro' ),
		'delete_payment'       => __( 'Payment Moved to Trash', 'class-manager-pro' ),
		'restore_payment'      => __( 'Payment Restored', 'class-manager-pro' ),
		'force_delete_payment' => __( 'Payment Permanently Deleted', 'class-manager-pro' ),
		'undo_action'          => __( 'Undo Action', 'class-manager-pro' ),
		'redo_action'          => __( 'Redo Action', 'class-manager-pro' ),
	);

	$action = sanitize_key( $action );

	if ( isset( $labels[ $action ] ) ) {
		return $labels[ $action ];
	}

	return ucwords( str_replace( '_', ' ', $action ) );
}

/**
 * Returns recent admin activity logs.
 *
 * @param int $limit Max rows.
 * @return array
 */
function cmp_get_admin_logs( $limit = 10 ) {
	global $wpdb;

	$limit = absint( $limit );
	$sql   = 'SELECT l.id, l.user_id, l.action, l.object_type, l.object_id, l.message, l.created_at,
		u.display_name AS admin_name
		FROM ' . cmp_table( 'admin_logs' ) . ' l
		LEFT JOIN ' . $wpdb->users . ' u ON u.ID = l.user_id
		ORDER BY l.created_at DESC, l.id DESC';

	if ( $limit > 0 ) {
		$sql = $wpdb->prepare( $sql . ' LIMIT %d', $limit );
	}

	return $wpdb->get_results( $sql );
}

/**
 * Retrieves a single admin activity log entry by ID.
 *
 * @param int $log_id Log ID.
 * @return object|null
 */
function cmp_get_admin_log( $log_id ) {
	global $wpdb;
	$log_id = absint( $log_id );
	if ( ! $log_id ) {
		return null;
	}
	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT l.id, l.user_id, l.action, l.object_type, l.object_id, l.message, l.created_at,
			u.display_name AS admin_name
			FROM ' . cmp_table( 'admin_logs' ) . ' l
			LEFT JOIN ' . $wpdb->users . ' u ON u.ID = l.user_id
			WHERE l.id = %d',
			$log_id
		)
	);
}

/**
 * Gets the current undo/redo state of an admin log entry.
 *
 * @param int $log_id Log ID.
 * @return string 'active' or 'undone'
 */
function cmp_get_admin_log_state( $log_id ) {
	$states = get_option( 'cmp_admin_log_action_states', array() );
	if ( ! is_array( $states ) ) {
		$states = array();
	}
	return isset( $states[ (int) $log_id ] ) ? (string) $states[ (int) $log_id ] : 'active';
}

/**
 * Sets the undo/redo state of an admin log entry.
 *
 * @param int    $log_id Log ID.
 * @param string $state 'active' or 'undone'
 * @return void
 */
function cmp_set_admin_log_state( $log_id, $state ) {
	$states = get_option( 'cmp_admin_log_action_states', array() );
	if ( ! is_array( $states ) ) {
		$states = array();
	}
	$states[ (int) $log_id ] = sanitize_key( $state );
	if ( count( $states ) > 250 ) {
		$states = array_slice( $states, -200, 200, true );
	}
	update_option( 'cmp_admin_log_action_states', $states, false );
}

/**
 * Determines whether an admin log entry can be undone.
 *
 * @param object $log Admin log row.
 * @return bool
 */
function cmp_can_undo_admin_action( $log ) {
	if ( ! $log || empty( $log->id ) || empty( $log->action ) ) {
		return false;
	}

	$action = sanitize_key( $log->action );
	if ( in_array( $action, array( 'undo_action', 'redo_action' ), true ) ) {
		return false;
	}

	$state = cmp_get_admin_log_state( (int) $log->id );
	if ( 'undone' === $state ) {
		return false;
	}

	$object_id = (int) $log->object_id;
	if ( ! $object_id ) {
		return false;
	}

	switch ( $action ) {
		case 'delete_payment':
			$payment = cmp_get_payment( $object_id, 'trash' );
			return ! empty( $payment );

		case 'add_payment':
		case 'restore_payment':
			$payment = cmp_get_payment( $object_id, 'active' );
			return ! empty( $payment );

		case 'complete_batch':
		case 'toggle_batch_status':
			$batch = cmp_get_batch( $object_id );
			return ! empty( $batch );

		case 'add_expense':
			global $wpdb;
			$exp = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . cmp_table( 'expenses' ) . ' WHERE id = %d', $object_id ) );
			return ! empty( $exp );

		default:
			return false;
	}
}

/**
 * Determines whether an admin log entry can be redone.
 *
 * @param object $log Admin log row.
 * @return bool
 */
function cmp_can_redo_admin_action( $log ) {
	if ( ! $log || empty( $log->id ) || empty( $log->action ) ) {
		return false;
	}

	$action = sanitize_key( $log->action );
	if ( in_array( $action, array( 'undo_action', 'redo_action' ), true ) ) {
		return false;
	}

	$state     = cmp_get_admin_log_state( (int) $log->id );
	$object_id = (int) $log->object_id;
	if ( ! $object_id ) {
		return false;
	}

	if ( 'undone' === $state ) {
		return true;
	}

	switch ( $action ) {
		case 'delete_payment':
			$payment = cmp_get_payment( $object_id, 'active' );
			return ! empty( $payment );

		case 'add_payment':
		case 'restore_payment':
			$payment = cmp_get_payment( $object_id, 'trash' );
			return ! empty( $payment );

		default:
			return false;
	}
}

/**
 * Performs undo for a given admin activity log.
 *
 * @param int $log_id Log ID.
 * @return array|WP_Error
 */
function cmp_perform_undo_admin_action( $log_id ) {
	$log = cmp_get_admin_log( $log_id );
	if ( ! $log ) {
		return new WP_Error( 'cmp_log_not_found', __( 'Activity log entry not found.', 'class-manager-pro' ) );
	}

	global $wpdb;
	$action    = sanitize_key( $log->action );
	$object_id = (int) $log->object_id;
	$msg       = '';

	switch ( $action ) {
		case 'delete_payment':
			$payment = cmp_get_payment( $object_id, 'trash' );
			if ( ! $payment ) {
				$payment = cmp_get_payment( $object_id, 'all' );
			}
			if ( ! $payment ) {
				return new WP_Error( 'cmp_payment_not_found', __( 'Payment record not found.', 'class-manager-pro' ) );
			}
			$result = cmp_restore_payment( $object_id );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$msg = sprintf( __( 'Undid payment deletion: Payment #%d restored.', 'class-manager-pro' ), $object_id );
			break;

		case 'add_payment':
		case 'restore_payment':
			$payment = cmp_get_payment( $object_id, 'active' );
			if ( ! $payment ) {
				return new WP_Error( 'cmp_payment_not_found', __( 'Active payment record not found to undo.', 'class-manager-pro' ) );
			}
			$result = cmp_delete_payment( $object_id );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$msg = sprintf( __( 'Undid payment: Payment #%d moved to Trash.', 'class-manager-pro' ), $object_id );
			break;

		case 'complete_batch':
		case 'toggle_batch_status':
			$batch = cmp_get_batch( $object_id );
			if ( ! $batch ) {
				return new WP_Error( 'cmp_batch_not_found', __( 'Batch not found.', 'class-manager-pro' ) );
			}
			$new_status = 'completed' === $batch->status ? 'active' : 'completed';
			$wpdb->update(
				cmp_table( 'batches' ),
				array( 'status' => $new_status ),
				array( 'id' => $object_id ),
				array( '%s' ),
				array( '%d' )
			);
			$msg = sprintf( __( 'Undid batch status change: Batch "%1$s" is now %2$s.', 'class-manager-pro' ), $batch->batch_name, ucfirst( $new_status ) );
			break;

		case 'add_expense':
			$result = cmp_delete_expense( $object_id );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$msg = sprintf( __( 'Undid expense addition: Expense #%d removed.', 'class-manager-pro' ), $object_id );
			break;

		default:
			return new WP_Error( 'cmp_undo_unsupported', sprintf( __( 'Undo is not supported for action "%s".', 'class-manager-pro' ), $action ) );
	}

	cmp_set_admin_log_state( $log_id, 'undone' );
	cmp_log_admin_action( 'undo_action', $log->object_type, $object_id, $msg );

	return array( 'success' => true, 'message' => $msg );
}

/**
 * Performs redo for a given admin activity log.
 *
 * @param int $log_id Log ID.
 * @return array|WP_Error
 */
function cmp_perform_redo_admin_action( $log_id ) {
	$log = cmp_get_admin_log( $log_id );
	if ( ! $log ) {
		return new WP_Error( 'cmp_log_not_found', __( 'Activity log entry not found.', 'class-manager-pro' ) );
	}

	global $wpdb;
	$action    = sanitize_key( $log->action );
	$object_id = (int) $log->object_id;
	$msg       = '';

	switch ( $action ) {
		case 'delete_payment':
			$payment = cmp_get_payment( $object_id, 'active' );
			if ( ! $payment ) {
				return new WP_Error( 'cmp_payment_not_found', __( 'Active payment record not found to delete.', 'class-manager-pro' ) );
			}
			$result = cmp_delete_payment( $object_id );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$msg = sprintf( __( 'Redid payment deletion: Payment #%d moved back to Trash.', 'class-manager-pro' ), $object_id );
			break;

		case 'add_payment':
		case 'restore_payment':
			$payment = cmp_get_payment( $object_id, 'trash' );
			if ( ! $payment ) {
				return new WP_Error( 'cmp_payment_not_found', __( 'Payment in trash not found to restore.', 'class-manager-pro' ) );
			}
			$result = cmp_restore_payment( $object_id );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			$msg = sprintf( __( 'Redid payment restore: Payment #%d restored.', 'class-manager-pro' ), $object_id );
			break;

		case 'complete_batch':
		case 'toggle_batch_status':
			$batch = cmp_get_batch( $object_id );
			if ( ! $batch ) {
				return new WP_Error( 'cmp_batch_not_found', __( 'Batch not found.', 'class-manager-pro' ) );
			}
			$new_status = 'completed' === $batch->status ? 'active' : 'completed';
			$wpdb->update(
				cmp_table( 'batches' ),
				array( 'status' => $new_status ),
				array( 'id' => $object_id ),
				array( '%s' ),
				array( '%d' )
			);
			$msg = sprintf( __( 'Redid batch status change: Batch "%1$s" is now %2$s.', 'class-manager-pro' ), $batch->batch_name, ucfirst( $new_status ) );
			break;

		default:
			return new WP_Error( 'cmp_redo_unsupported', sprintf( __( 'Redo is not supported for action "%s".', 'class-manager-pro' ), $action ) );
	}

	cmp_set_admin_log_state( $log_id, 'active' );
	cmp_log_admin_action( 'redo_action', $log->object_type, $object_id, $msg );

	return array( 'success' => true, 'message' => $msg );
}

/**
 * Handles admin post request to undo an admin action.
 *
 * @return void
 */
function cmp_handle_undo_admin_action() {
	cmp_require_manage_options();
	$log_id = absint( cmp_field( $_POST, 'log_id', 0 ) );
	check_admin_referer( 'cmp_undo_admin_action_' . $log_id );

	$return_url  = ! empty( $_POST['return_url'] ) ? esc_url_raw( wp_unslash( $_POST['return_url'] ) ) : '';
	$return_page = sanitize_key( cmp_field( $_POST, 'return_page', 'cmp-settings' ) );

	$result  = cmp_perform_undo_admin_action( $log_id );
	$message = is_wp_error( $result ) ? $result->get_error_message() : $result['message'];
	$type    = is_wp_error( $result ) ? 'error' : 'success';

	if ( ! empty( $return_url ) && wp_validate_redirect( $return_url ) ) {
		$redirect_to = add_query_arg(
			array(
				'cmp_notice'      => rawurlencode( $message ),
				'cmp_notice_type' => $type,
			),
			$return_url
		);
		wp_safe_redirect( $redirect_to );
		exit;
	}

	cmp_redirect( $return_page, $message, $type, array( 'tab' => 'logs' ) );
}

/**
 * Handles admin post request to redo an admin action.
 *
 * @return void
 */
function cmp_handle_redo_admin_action() {
	cmp_require_manage_options();
	$log_id = absint( cmp_field( $_POST, 'log_id', 0 ) );
	check_admin_referer( 'cmp_redo_admin_action_' . $log_id );

	$return_url  = ! empty( $_POST['return_url'] ) ? esc_url_raw( wp_unslash( $_POST['return_url'] ) ) : '';
	$return_page = sanitize_key( cmp_field( $_POST, 'return_page', 'cmp-settings' ) );

	$result  = cmp_perform_redo_admin_action( $log_id );
	$message = is_wp_error( $result ) ? $result->get_error_message() : $result['message'];
	$type    = is_wp_error( $result ) ? 'error' : 'success';

	if ( ! empty( $return_url ) && wp_validate_redirect( $return_url ) ) {
		$redirect_to = add_query_arg(
			array(
				'cmp_notice'      => rawurlencode( $message ),
				'cmp_notice_type' => $type,
			),
			$return_url
		);
		wp_safe_redirect( $redirect_to );
		exit;
	}

	cmp_redirect( $return_page, $message, $type, array( 'tab' => 'logs' ) );
}

/**
 * Renders the prominent "Last Activity by Admin" banner with Undo & Redo buttons.
 *
 * @param object|null $custom_log Optional explicit log row.
 * @return void
 */
function cmp_render_last_admin_activity_banner( $custom_log = null ) {
	$latest_log = $custom_log ? $custom_log : null;
	if ( ! $latest_log ) {
		$recent_logs = cmp_get_admin_logs( 6 );
		if ( ! empty( $recent_logs ) ) {
			foreach ( $recent_logs as $rl ) {
				if ( ! in_array( $rl->action, array( 'undo_action', 'redo_action' ), true ) ) {
					$latest_log = $rl;
					break;
				}
			}
			if ( ! $latest_log ) {
				$latest_log = $recent_logs[0];
			}
		}
	}

	if ( ! $latest_log ) {
		return;
	}

	$log_id       = (int) $latest_log->id;
	$can_undo     = cmp_can_undo_admin_action( $latest_log );
	$can_redo     = cmp_can_redo_admin_action( $latest_log );
	$state        = cmp_get_admin_log_state( $log_id );
	$action_label = cmp_get_admin_log_action_label( $latest_log->action );
	$time_ago     = human_time_diff( strtotime( $latest_log->created_at ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'class-manager-pro' );
	$admin_name   = $latest_log->admin_name ? $latest_log->admin_name : __( 'Admin', 'class-manager-pro' );
	$current_url  = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) );
	?>
	<div class="cmp-panel cmp-latest-admin-activity-bar" style="background:#ffffff; border:1px solid #e2e8f0; border-left:4px solid #3b82f6; border-radius:8px; padding:12px 18px; margin:14px 0 18px 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
		<div style="display:flex; align-items:center; gap:12px; min-width:240px; flex:1;">
			<div style="width:38px; height:38px; border-radius:50%; background:#eff6ff; display:flex; align-items:center; justify-content:center; color:#2563eb; font-size:18px; flex-shrink:0;">
				⚡
			</div>
			<div>
				<div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; display:flex; align-items:center; gap:6px;">
					<span><?php esc_html_e( 'Last Activity by Admin', 'class-manager-pro' ); ?></span>
					<?php if ( 'undone' === $state ) : ?>
						<span class="cmp-badge" style="background:#fef3c7; color:#92400e; font-size:10px; padding:2px 6px; border-radius:4px; font-weight:600;"><?php esc_html_e( 'Undone', 'class-manager-pro' ); ?></span>
					<?php endif; ?>
				</div>
				<div style="font-size:13px; font-weight:600; color:#1e293b; margin-top:2px;">
					<strong><?php echo esc_html( $action_label ); ?>:</strong>
					<?php echo esc_html( $latest_log->message ? $latest_log->message : sprintf( __( '%1$s #%2$d', 'class-manager-pro' ), ucfirst( $latest_log->object_type ), (int) $latest_log->object_id ) ); ?>
				</div>
				<div style="font-size:11px; color:#94a3b8; margin-top:2px;">
					<?php echo esc_html( sprintf( __( 'by %1$s • %2$s (%3$s)', 'class-manager-pro' ), $admin_name, $time_ago, $latest_log->created_at ) ); ?>
				</div>
			</div>
		</div>

		<div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;margin:0;">
				<input type="hidden" name="action" value="cmp_undo_admin_action">
				<input type="hidden" name="log_id" value="<?php echo esc_attr( $log_id ); ?>">
				<input type="hidden" name="return_url" value="<?php echo esc_attr( $current_url ); ?>">
				<?php wp_nonce_field( 'cmp_undo_admin_action_' . $log_id ); ?>
				<button type="submit" class="button button-secondary" <?php disabled( ! $can_undo ); ?> style="font-weight:600; color:<?php echo $can_undo ? '#2563eb' : '#94a3b8'; ?>; display:inline-flex; align-items:center; gap:4px;" title="<?php esc_attr_e( 'Undo this admin action', 'class-manager-pro' ); ?>">
					↶ <?php esc_html_e( 'Undo', 'class-manager-pro' ); ?>
				</button>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;margin:0;">
				<input type="hidden" name="action" value="cmp_redo_admin_action">
				<input type="hidden" name="log_id" value="<?php echo esc_attr( $log_id ); ?>">
				<input type="hidden" name="return_url" value="<?php echo esc_attr( $current_url ); ?>">
				<?php wp_nonce_field( 'cmp_redo_admin_action_' . $log_id ); ?>
				<button type="submit" class="button button-secondary" <?php disabled( ! $can_redo ); ?> style="font-weight:600; color:<?php echo $can_redo ? '#059669' : '#94a3b8'; ?>; display:inline-flex; align-items:center; gap:4px;" title="<?php esc_attr_e( 'Redo this admin action', 'class-manager-pro' ); ?>">
					↷ <?php esc_html_e( 'Redo', 'class-manager-pro' ); ?>
				</button>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Renders quick Undo/Redo action buttons inside an activity log table row.
 *
 * @param object $log Admin log row.
 * @return void
 */
function cmp_render_admin_log_row_actions( $log ) {
	$log_id      = (int) $log->id;
	$can_undo    = cmp_can_undo_admin_action( $log );
	$can_redo    = cmp_can_redo_admin_action( $log );
	$current_url = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) );
	?>
	<div style="display:inline-flex; gap:6px; align-items:center; flex-wrap:wrap;">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;margin:0;">
			<input type="hidden" name="action" value="cmp_undo_admin_action">
			<input type="hidden" name="log_id" value="<?php echo esc_attr( $log_id ); ?>">
			<input type="hidden" name="return_url" value="<?php echo esc_attr( $current_url ); ?>">
			<?php wp_nonce_field( 'cmp_undo_admin_action_' . $log_id ); ?>
			<button type="submit" class="button button-small" <?php disabled( ! $can_undo ); ?> style="padding:2px 8px; font-size:12px; font-weight:600; color:<?php echo $can_undo ? '#2563eb' : '#94a3b8'; ?>;" title="<?php esc_attr_e( 'Undo this action', 'class-manager-pro' ); ?>">
				↶ <?php esc_html_e( 'Undo', 'class-manager-pro' ); ?>
			</button>
		</form>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;margin:0;">
			<input type="hidden" name="action" value="cmp_redo_admin_action">
			<input type="hidden" name="log_id" value="<?php echo esc_attr( $log_id ); ?>">
			<input type="hidden" name="return_url" value="<?php echo esc_attr( $current_url ); ?>">
			<?php wp_nonce_field( 'cmp_redo_admin_action_' . $log_id ); ?>
			<button type="submit" class="button button-small" <?php disabled( ! $can_redo ); ?> style="padding:2px 8px; font-size:12px; font-weight:600; color:<?php echo $can_redo ? '#059669' : '#94a3b8'; ?>;" title="<?php esc_attr_e( 'Redo this action', 'class-manager-pro' ); ?>">
				↷ <?php esc_html_e( 'Redo', 'class-manager-pro' ); ?>
			</button>
		</form>
	</div>
	<?php
}

/**
 * Stores a teacher activity log entry.
 *
 * @param array $data Teacher log payload.
 * @return int|WP_Error
 */
function cmp_log_teacher_action( $data ) {
	global $wpdb;

	$teacher_user_id = absint( cmp_field( $data, 'teacher_user_id', get_current_user_id() ) );
	$action          = sanitize_key( cmp_field( $data, 'action' ) );

	if ( ! $teacher_user_id || '' === $action ) {
		return new WP_Error( 'cmp_teacher_log_invalid', __( 'Valid teacher log details are required.', 'class-manager-pro' ) );
	}

	$result = $wpdb->insert(
		cmp_table( 'teacher_logs' ),
		array(
			'teacher_user_id' => $teacher_user_id,
			'batch_id'        => absint( cmp_field( $data, 'batch_id', 0 ) ),
			'student_id'      => absint( cmp_field( $data, 'student_id', 0 ) ),
			'action'          => $action,
			'message'         => sanitize_textarea_field( cmp_field( $data, 'message' ) ),
			'created_at'      => cmp_current_datetime(),
		),
		array( '%d', '%d', '%d', '%s', '%s', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_teacher_log_failed', __( 'Could not save teacher activity log.', 'class-manager-pro' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Returns a human label for a teacher log action.
 *
 * @param string $action Action key.
 * @return string
 */
function cmp_get_teacher_log_action_label( $action ) {
	$labels = array(
		'batch_viewed'   => __( 'Batch Viewed', 'class-manager-pro' ),
		'student_viewed' => __( 'Student Viewed', 'class-manager-pro' ),
	);

	$action = sanitize_key( $action );

	if ( isset( $labels[ $action ] ) ) {
		return $labels[ $action ];
	}

	return ucwords( str_replace( '_', ' ', $action ) );
}

/**
 * Returns teacher activity logs.
 *
 * @param int $teacher_user_id Optional teacher user ID.
 * @param int $limit Max rows. Pass 0 for all rows.
 * @return array
 */
function cmp_get_teacher_logs( $teacher_user_id = 0, $limit = 100 ) {
	global $wpdb;

	$teacher_user_id = absint( $teacher_user_id );
	$limit           = absint( $limit );
	$where           = array();
	$params          = array();
	$sql             = 'SELECT l.id, l.teacher_user_id, l.batch_id, l.student_id, l.action, l.message, l.created_at,
		u.display_name AS teacher_name,
		b.batch_name,
		s.name AS student_name,
		s.unique_id AS student_unique_id
		FROM ' . cmp_table( 'teacher_logs' ) . ' l
		LEFT JOIN ' . $wpdb->users . ' u ON u.ID = l.teacher_user_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = l.batch_id
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = l.student_id';

	if ( $teacher_user_id ) {
		$where[]  = 'l.teacher_user_id = %d';
		$params[] = $teacher_user_id;
	}

	if ( $where ) {
		$sql .= ' WHERE ' . implode( ' AND ', $where );
	}

	$sql .= ' ORDER BY l.created_at DESC, l.id DESC';

	if ( $limit > 0 ) {
		$sql .= ' LIMIT %d';
		$params[] = $limit;
	}

	return $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
}

/**
 * Returns students with pending fees for follow-up.
 *
 * @param int $limit Max rows.
 * @return array
 */
function cmp_get_students_with_pending_fees( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.id, s.unique_id, s.name, s.phone, s.email, s.total_fee, s.paid_fee, c.name AS class_name, b.batch_name, b.fee_due_date
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE s.batch_id > 0 AND s.total_fee > s.paid_fee
			ORDER BY ( s.total_fee - s.paid_fee ) DESC, s.created_at DESC
			LIMIT %d',
			$limit
		)
	);
}

/**
 * Returns class demand values for analytics.
 *
 * @param int $limit Max rows.
 * @return array
 */
function cmp_get_course_demand_heatmap( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT COALESCE(c.name, %s) AS class_name, COUNT(s.id) AS total_students
			FROM ' . cmp_table( 'classes' ) . ' c
			LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.class_id = c.id
			GROUP BY c.id, c.name
			HAVING COUNT(s.id) > 0
			ORDER BY total_students DESC, c.name ASC
			LIMIT %d',
			__( 'Unassigned', 'class-manager-pro' ),
			$limit
		)
	);

	$labels = array();
	$values = array();

	foreach ( $rows as $row ) {
		$labels[] = $row->class_name;
		$values[] = (int) $row->total_students;
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Returns a payment status tag for a student.
 *
 * @param object $student Student row.
 * @return array
 */
function cmp_get_student_payment_status( $student ) {
	$total_fee = isset( $student->total_fee ) ? (float) $student->total_fee : 0;
	$paid_fee  = isset( $student->paid_fee ) ? (float) $student->paid_fee : 0;
	$batch_id  = isset( $student->batch_id ) ? (int) $student->batch_id : 0;

	if ( $batch_id <= 0 && $paid_fee <= 0 ) {
		return array(
			'key'   => 'unassigned',
			'label' => __( 'No Batch', 'class-manager-pro' ),
		);
	}

	if ( cmp_is_pending_payment_student( $student ) ) {
		return array(
			'key'   => 'pending',
			'label' => __( 'Pending Payment', 'class-manager-pro' ),
		);
	}

	if ( $total_fee <= 0 || $paid_fee >= $total_fee ) {
		return array(
			'key'   => 'paid',
			'label' => __( 'Paid', 'class-manager-pro' ),
		);
	}

	if ( $paid_fee > 0 ) {
		return array(
			'key'   => 'partial',
			'label' => __( 'Partial', 'class-manager-pro' ),
		);
	}

	return array(
		'key'   => 'pending',
		'label' => __( 'Pending', 'class-manager-pro' ),
	);
}

/**
 * Returns whether a student came from a failed payment import.
 *
 * @param object $student Student row.
 * @return bool
 */
function cmp_is_pending_payment_student( $student ) {
	$batch_id = isset( $student->batch_id ) ? absint( $student->batch_id ) : 0;
	$notes    = isset( $student->notes ) ? strtolower( (string) $student->notes ) : '';

	if ( $batch_id > 0 || '' === $notes ) {
		return false;
	}

	foreach ( array( 'payment import status: failed', 'pending payment import student' ) as $marker ) {
		if ( false !== strpos( $notes, $marker ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Returns a display-ready batch label for a student row.
 *
 * @param object $student Student row.
 * @return string
 */
function cmp_get_student_batch_label( $student ) {
	if ( ! empty( $student->batch_name ) ) {
		return (string) $student->batch_name;
	}

	if ( cmp_is_pending_payment_student( $student ) ) {
		return __( 'Pending Payment', 'class-manager-pro' );
	}

	return __( 'Not assigned', 'class-manager-pro' );
}

/**
 * Allowed batch statuses.
 *
 * @return array
 */
function cmp_batch_statuses() {
	return array( 'active', 'completed' );
}

/**
 * Allowed student statuses.
 *
 * @return array
 */
function cmp_student_statuses() {
	return array( 'active', 'completed', 'dropped' );
}

/**
 * Allowed payment modes.
 *
 * @return array
 */
function cmp_payment_modes() {
	return array( 'razorpay', 'upi', 'cash', 'manual' );
}

/**
 * Allowed expense categories.
 *
 * @return array
 */
function cmp_expense_categories() {
	return array( 'teacher_payment', 'meta_ads', 'ad_material', 'other' );
}

/**
 * Human labels for expense categories.
 *
 * @return array
 */
function cmp_expense_category_labels() {
	return array(
		'teacher_payment' => __( 'Teacher Payment', 'class-manager-pro' ),
		'meta_ads'        => __( 'Meta Ads', 'class-manager-pro' ),
		'ad_material'     => __( 'Ad Material', 'class-manager-pro' ),
		'other'           => __( 'Other', 'class-manager-pro' ),
	);
}

/**
 * Allowed attendance statuses.
 *
 * @return array
 */
function cmp_attendance_statuses() {
	return array( 'present', 'absent', 'leave' );
}

/**
 * Sanitizes an enum value against an allow-list.
 *
 * @param string $value Raw value.
 * @param array  $allowed Allowed values.
 * @param string $default Default value.
 * @return string
 */
function cmp_clean_enum( $value, $allowed, $default ) {
	$value = sanitize_key( $value );

	return in_array( $value, $allowed, true ) ? $value : $default;
}

/**
 * Returns the configured or detected Razorpay credentials.
 *
 * @return array
 */
function cmp_get_razorpay_credentials() {
	$key_id = trim( (string) get_option( 'cmp_razorpay_key_id', '' ) );
	$secret = trim( (string) get_option( 'cmp_razorpay_secret', '' ) );

	if ( '' !== $key_id && '' !== $secret ) {
		return array(
			'key_id' => $key_id,
			'secret' => $secret,
			'source' => 'class-manager-pro',
		);
	}

	if ( function_exists( 'cmp_detect_wordpress_razorpay' ) ) {
		$detected = cmp_detect_wordpress_razorpay();

		if ( ! empty( $detected ) ) {
			$first = reset( $detected );

			if ( is_array( $first ) && ! empty( $first['key_id'] ) && ! empty( $first['secret'] ) ) {
				return array(
					'key_id' => (string) $first['key_id'],
					'secret' => (string) $first['secret'],
					'source' => (string) key( $detected ),
				);
			}
		}
	}

	return array(
		'key_id' => '',
		'secret' => '',
		'source' => '',
	);
}

/**
 * Returns the effective fee for a batch.
 *
 * @param object|int|null $batch Batch object or ID.
 * @return float
 */
function cmp_get_batch_effective_fee( $batch ) {
	if ( is_numeric( $batch ) ) {
		$batch = cmp_get_batch( (int) $batch );
	}

	if ( ! $batch || ! is_object( $batch ) ) {
		return 0;
	}

	if ( ! empty( $batch->is_free ) ) {
		return 0;
	}

	if ( isset( $batch->batch_fee ) && (float) $batch->batch_fee > 0 ) {
		return (float) $batch->batch_fee;
	}

	if ( isset( $batch->class_total_fee ) && (float) $batch->class_total_fee > 0 ) {
		return (float) $batch->class_total_fee;
	}

	$class = ! empty( $batch->class_id ) ? cmp_get_class( (int) $batch->class_id ) : null;

	return $class ? (float) $class->total_fee : 0;
}

/**
 * Returns teacher user IDs that are assigned on any batch.
 *
 * @return array
 */
function cmp_get_assigned_teacher_user_ids() {
	global $wpdb;

	return cmp_clean_absint_array(
		$wpdb->get_col( 'SELECT DISTINCT teacher_user_id FROM ' . cmp_table( 'batches' ) . ' WHERE teacher_user_id > 0 ORDER BY teacher_user_id ASC' )
	);
}

/**
 * Returns WordPress users available for teacher assignment.
 *
 * @param int $include_user_id Optional selected legacy user ID.
 * @return array
 */
function cmp_get_teacher_users( $include_user_id = 0 ) {
	$include_user_id = absint( $include_user_id );
	$users           = cmp_get_tutor_instructors( $include_user_id );
	$user_map        = array();
	$user_ids        = cmp_get_assigned_teacher_user_ids();

	if ( $include_user_id ) {
		$user_ids[] = $include_user_id;
	}

	foreach ( $users as $user ) {
		if ( empty( $user->ID ) ) {
			continue;
		}

		$user_map[ (int) $user->ID ] = $user;
	}

	foreach ( array_values( array_unique( cmp_clean_absint_array( $user_ids ) ) ) as $user_id ) {
		if ( isset( $user_map[ $user_id ] ) ) {
			continue;
		}

		$user = get_userdata( $user_id );

		if ( ! $user ) {
			continue;
		}

		$user_map[ $user_id ] = (object) array(
			'ID'           => (int) $user->ID,
			'display_name' => $user->display_name,
			'user_email'   => $user->user_email,
			'roles'        => (array) $user->roles,
		);
	}

	if ( empty( $user_map ) ) {
		return array();
	}

	uasort(
		$user_map,
		static function ( $left, $right ) {
			$left_label  = strtolower( sanitize_text_field( isset( $left->display_name ) ? $left->display_name : '' ) );
			$right_label = strtolower( sanitize_text_field( isset( $right->display_name ) ? $right->display_name : '' ) );

			if ( $left_label === $right_label ) {
				return (int) $left->ID <=> (int) $right->ID;
			}

			return strcmp( $left_label, $right_label );
		}
	);

	return array_values( $user_map );
}

/**
 * Formats a teacher user label.
 *
 * @param int $user_id User ID.
 * @return string
 */
function cmp_get_teacher_label( $user_id ) {
	static $label_cache = array();
	$user_id            = absint( $user_id );

	if ( ! $user_id ) {
		return __( 'Not assigned', 'class-manager-pro' );
	}

	if ( isset( $label_cache[ $user_id ] ) ) {
		return $label_cache[ $user_id ];
	}

	$user = get_userdata( $user_id );

	if ( ! $user ) {
		$label_cache[ $user_id ] = __( 'Not assigned', 'class-manager-pro' );
		return $label_cache[ $user_id ];
	}

	$label_cache[ $user_id ] = trim( $user->display_name . ( $user->user_email ? ' (' . $user->user_email . ')' : '' ) );

	return $label_cache[ $user_id ];
}

/**
 * Returns the admin edit link for a WordPress user when available.
 *
 * @param int $user_id User ID.
 * @return string
 */
function cmp_get_user_edit_link( $user_id ) {
	$user_id = absint( $user_id );

	if ( ! $user_id || ! current_user_can( 'manage_options' ) || ! function_exists( 'get_edit_user_link' ) ) {
		return '';
	}

	$link = get_edit_user_link( $user_id );

	return is_string( $link ) ? esc_url_raw( $link ) : '';
}

/**
 * Returns whether the current teacher has assigned batches.
 *
 * @return bool
 */
function cmp_current_user_has_teacher_batches() {
	global $wpdb;
	static $request_cache = array();

	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return false;
	}

	if ( isset( $request_cache[ $user_id ] ) ) {
		return $request_cache[ $user_id ];
	}

	$epoch         = (string) get_option( 'cmp_cache_epoch', '1' );
	$transient_key = 'cmp_tb_' . $user_id . '_' . $epoch;
	$cached        = get_transient( $transient_key );

	if ( false !== $cached ) {
		$request_cache[ $user_id ] = (bool) $cached;
		return $request_cache[ $user_id ];
	}

	$has_batches = (bool) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT 1 FROM ' . cmp_table( 'batches' ) . ' WHERE teacher_user_id = %d LIMIT 1',
			$user_id
		)
	);

	set_transient( $transient_key, $has_batches ? '1' : '0', 10 * MINUTE_IN_SECONDS );
	$request_cache[ $user_id ] = $has_batches;

	return $has_batches;
}

/**
 * Checks teacher/admin access to a batch.
 *
 * @param int $batch_id Batch ID.
 * @return bool
 */
function cmp_current_user_can_manage_batch_attendance( $batch_id ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	$batch = cmp_get_batch( $batch_id );

	return $batch && get_current_user_id() && (int) $batch->teacher_user_id === get_current_user_id();
}

/**
 * Checks teacher/admin access to a student follow-up action.
 *
 * @param int|object $student Student row or ID.
 * @return bool
 */
function cmp_current_user_can_manage_student_follow_up( $student ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( is_numeric( $student ) ) {
		$student = cmp_get_student( (int) $student );
	}

	if ( ! $student || empty( $student->batch_id ) ) {
		return false;
	}

	return cmp_current_user_can_manage_batch_attendance( (int) $student->batch_id );
}

/**
 * Checks teacher/admin access to an interested-student follow-up action.
 *
 * @param int|object $lead Interested student row or ID.
 * @return bool
 */
function cmp_current_user_can_manage_interested_student_follow_up( $lead ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( is_numeric( $lead ) ) {
		$lead = cmp_get_interested_student( (int) $lead );
	}

	if ( ! $lead || empty( $lead->batch_id ) ) {
		return false;
	}

	return cmp_current_user_can_manage_batch_attendance( (int) $lead->batch_id );
}

/**
 * Gets batches visible in the teacher console.
 *
 * @return array
 */
function cmp_get_current_teacher_batches() {
	global $wpdb;

	if ( current_user_can( 'manage_options' ) ) {
		return cmp_get_batches();
	}

	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return array();
	}

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			WHERE b.teacher_user_id = %d
			ORDER BY b.created_at DESC, b.id DESC',
			$user_id
		)
	);
}

/**
 * Gets batches assigned to a specific teacher user.
 *
 * @param int $teacher_user_id Teacher user ID.
 * @return array
 */
function cmp_get_batches_for_teacher_user_id( $teacher_user_id ) {
	global $wpdb;

	$teacher_user_id = absint( $teacher_user_id );

	if ( ! $teacher_user_id ) {
		return array();
	}

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			WHERE b.teacher_user_id = %d
			ORDER BY b.created_at DESC, b.id DESC',
			$teacher_user_id
		)
	);
}

/**
 * Returns aggregate teacher performance metrics keyed by teacher user ID.
 *
 * @param array $teacher_user_ids Optional teacher user IDs.
 * @return array
 */
function cmp_get_teacher_metrics_map( $teacher_user_ids = array() ) {
	global $wpdb;

	$teacher_user_ids = cmp_clean_absint_array( $teacher_user_ids );
	$where            = 'WHERE b.teacher_user_id > 0';
	$params           = array();

	if ( ! empty( $teacher_user_ids ) ) {
		$where   .= ' AND b.teacher_user_id IN (' . implode( ', ', array_fill( 0, count( $teacher_user_ids ), '%d' ) ) . ')';
		$params   = $teacher_user_ids;
	}

	$sql = 'SELECT
			b.teacher_user_id,
			COUNT(DISTINCT b.id) AS assigned_batches,
			COALESCE(SUM(st.student_count), 0) AS total_students,
			COALESCE(SUM(st.pending_students), 0) AS pending_students,
			COALESCE(SUM(st.pending_amount), 0) AS pending_amount,
			COALESCE(SUM(leads.interested_students), 0) AS interested_students,
			COALESCE(SUM(exp.teacher_payment), 0) AS teacher_payment_total,
			(COALESCE(SUM(pay.revenue), 0) + COALESCE(SUM(b.manual_income), 0)) AS total_revenue
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN (
			SELECT
				batch_id,
				COUNT(*) AS student_count,
				SUM(CASE WHEN GREATEST(total_fee - paid_fee, 0) > 0 THEN 1 ELSE 0 END) AS pending_students,
				SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_amount
			FROM ' . cmp_table( 'students' ) . '
			GROUP BY batch_id
		) st ON st.batch_id = b.id
		LEFT JOIN (
			SELECT
				batch_id,
				COUNT(*) AS interested_students
			FROM ' . cmp_table( 'interested_students' ) . '
			GROUP BY batch_id
		) leads ON leads.batch_id = b.id
		LEFT JOIN (
			SELECT
				batch_id,
				SUM(CASE WHEN category = \'teacher_payment\' THEN amount ELSE 0 END) AS teacher_payment
			FROM ' . cmp_table( 'expenses' ) . '
			GROUP BY batch_id
		) exp ON exp.batch_id = b.id
		LEFT JOIN (
			SELECT
				' . cmp_payment_batch_sql( 'p', 's' ) . ' AS batch_id,
				SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS revenue
			FROM ' . cmp_table( 'payments' ) . ' p
			INNER JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
			WHERE p.is_deleted = 0
			GROUP BY batch_id
		) pay ON pay.batch_id = b.id
		' . $where . '
		GROUP BY b.teacher_user_id';

	$rows    = $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
	$metrics = array();

	foreach ( $rows as $row ) {
		$metrics[ (int) $row->teacher_user_id ] = array(
			'assigned_batches' => (int) $row->assigned_batches,
			'total_students'   => (int) $row->total_students,
			'pending_students' => (int) $row->pending_students,
			'pending_amount'   => (float) $row->pending_amount,
			'interested_students' => (int) $row->interested_students,
			'teacher_payment_total' => (float) $row->teacher_payment_total,
			'total_revenue'    => (float) $row->total_revenue,
		);
	}

	return $metrics;
}

/**
 * Returns assigned batch labels keyed by teacher user ID.
 *
 * @param array $teacher_user_ids Optional teacher user IDs.
 * @param int   $limit_per_teacher Optional batch label limit per teacher.
 * @return array
 */
function cmp_get_teacher_batch_labels_map( $teacher_user_ids = array(), $limit_per_teacher = 0 ) {
	global $wpdb;

	$teacher_user_ids = cmp_clean_absint_array( $teacher_user_ids );
	$limit_per_teacher = absint( $limit_per_teacher );
	$where            = 'WHERE b.teacher_user_id > 0';
	$params           = array();

	if ( ! empty( $teacher_user_ids ) ) {
		$where   .= ' AND b.teacher_user_id IN (' . implode( ', ', array_fill( 0, count( $teacher_user_ids ), '%d' ) ) . ')';
		$params   = $teacher_user_ids;
	}

	$sql  = 'SELECT b.teacher_user_id, b.id, b.batch_name, c.name AS class_name
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
		' . $where . '
		ORDER BY b.teacher_user_id ASC, b.created_at DESC, b.id DESC';
	$rows = $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
	$map  = array();

	foreach ( $rows as $row ) {
		$teacher_user_id = (int) $row->teacher_user_id;

		if ( ! isset( $map[ $teacher_user_id ] ) ) {
			$map[ $teacher_user_id ] = array();
		}

		if ( $limit_per_teacher > 0 && count( $map[ $teacher_user_id ] ) >= $limit_per_teacher ) {
			continue;
		}

		$map[ $teacher_user_id ][] = trim(
			sprintf(
				'%1$s / %2$s',
				$row->class_name ? $row->class_name : __( 'Unassigned', 'class-manager-pro' ),
				$row->batch_name
			)
		);
	}

	return $map;
}

/**
 * Returns teacher rows enriched with performance metrics.
 *
 * @param array $teacher_user_ids Optional teacher user IDs.
 * @param int   $limit_batch_labels Optional batch label limit per teacher.
 * @param bool  $assigned_only Whether to keep only assigned teachers.
 * @return array
 */
function cmp_get_teacher_overview_rows( $teacher_user_ids = array(), $limit_batch_labels = 3, $assigned_only = false ) {
	$teacher_user_ids  = cmp_clean_absint_array( $teacher_user_ids );
	$metrics_map       = cmp_get_teacher_metrics_map( $teacher_user_ids );
	$batch_labels_map  = cmp_get_teacher_batch_labels_map( $teacher_user_ids, $limit_batch_labels );
	$teacher_users     = cmp_get_teacher_users();
	$teacher_user_map  = array();
	$rows              = array();

	foreach ( $teacher_users as $teacher_user ) {
		$teacher_user_map[ (int) $teacher_user->ID ] = $teacher_user;
	}

	if ( ! empty( $teacher_user_ids ) ) {
		foreach ( $teacher_user_ids as $teacher_user_id ) {
			if ( isset( $teacher_user_map[ $teacher_user_id ] ) ) {
				continue;
			}

			$legacy_user = get_userdata( $teacher_user_id );

			if ( ! $legacy_user ) {
				continue;
			}

			$teacher_user_map[ $teacher_user_id ] = (object) array(
				'ID'           => (int) $legacy_user->ID,
				'display_name' => $legacy_user->display_name,
				'user_email'   => $legacy_user->user_email,
				'roles'        => (array) $legacy_user->roles,
			);
		}
	}

	foreach ( $teacher_user_map as $teacher_user_id => $teacher_user ) {
		$metrics = isset( $metrics_map[ $teacher_user_id ] ) ? $metrics_map[ $teacher_user_id ] : array(
			'assigned_batches' => 0,
			'total_students'   => 0,
			'pending_students' => 0,
			'pending_amount'   => 0,
			'interested_students' => 0,
			'teacher_payment_total' => 0,
			'total_revenue'    => 0,
		);

		if ( $assigned_only && empty( $metrics['assigned_batches'] ) ) {
			continue;
		}

		$rows[] = (object) array(
			'ID'               => (int) $teacher_user->ID,
			'display_name'     => $teacher_user->display_name,
			'user_email'       => $teacher_user->user_email,
			'assigned_batches' => (int) $metrics['assigned_batches'],
			'total_students'   => (int) $metrics['total_students'],
			'pending_students' => (int) $metrics['pending_students'],
			'pending_amount'   => (float) $metrics['pending_amount'],
			'interested_students' => (int) $metrics['interested_students'],
			'teacher_payment_total' => (float) $metrics['teacher_payment_total'],
			'total_revenue'    => (float) $metrics['total_revenue'],
			'batch_labels'     => isset( $batch_labels_map[ $teacher_user_id ] ) ? $batch_labels_map[ $teacher_user_id ] : array(),
		);
	}

	usort(
		$rows,
		static function ( $left, $right ) {
			if ( (int) $left->assigned_batches !== (int) $right->assigned_batches ) {
				return (int) $right->assigned_batches <=> (int) $left->assigned_batches;
			}

			if ( (int) $left->total_students !== (int) $right->total_students ) {
				return (int) $right->total_students <=> (int) $left->total_students;
			}

			return strcmp(
				strtolower( sanitize_text_field( $left->display_name ) ),
				strtolower( sanitize_text_field( $right->display_name ) )
			);
		}
	);

	return $rows;
}

/**
 * Returns teacher batch performance rows.
 *
 * @param int $teacher_user_id Teacher user ID.
 * @return array
 */
function cmp_get_teacher_batch_performance( $teacher_user_id ) {
	global $wpdb;

	$teacher_user_id = absint( $teacher_user_id );

	if ( ! $teacher_user_id ) {
		return array();
	}

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				b.*,
				c.name AS class_name,
				COALESCE(st.student_count, 0) AS student_count,
				COALESCE(st.pending_students, 0) AS pending_students,
				COALESCE(st.pending_amount, 0) AS pending_amount,
				COALESCE(leads.interested_students, 0) AS interested_students,
				COALESCE(exp.teacher_payment, 0) AS teacher_payment,
				(COALESCE(pay.revenue, 0) + COALESCE(b.manual_income, 0)) AS revenue
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			LEFT JOIN (
				SELECT
					batch_id,
					COUNT(*) AS student_count,
					SUM(CASE WHEN GREATEST(total_fee - paid_fee, 0) > 0 THEN 1 ELSE 0 END) AS pending_students,
					SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_amount
				FROM ' . cmp_table( 'students' ) . '
				GROUP BY batch_id
			) st ON st.batch_id = b.id
			LEFT JOIN (
				SELECT
					batch_id,
					COUNT(*) AS interested_students
				FROM ' . cmp_table( 'interested_students' ) . '
				GROUP BY batch_id
			) leads ON leads.batch_id = b.id
			LEFT JOIN (
				SELECT
					batch_id,
					SUM(CASE WHEN category = \'teacher_payment\' THEN amount ELSE 0 END) AS teacher_payment
				FROM ' . cmp_table( 'expenses' ) . '
				GROUP BY batch_id
			) exp ON exp.batch_id = b.id
			LEFT JOIN (
				SELECT
					' . cmp_payment_batch_sql( 'p', 's' ) . ' AS batch_id,
					SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS revenue
				FROM ' . cmp_table( 'payments' ) . ' p
				INNER JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
				WHERE p.is_deleted = 0
				GROUP BY batch_id
			) pay ON pay.batch_id = b.id
			WHERE b.teacher_user_id = %d
			ORDER BY b.created_at DESC, b.id DESC',
			$teacher_user_id
		)
	);
}

/**
 * Returns the current number of students assigned to a batch.
 *
 * @param int $batch_id Batch ID.
 * @return int
 */
function cmp_get_batch_student_count( $batch_id ) {
	global $wpdb;

	$batch_id = absint( $batch_id );

	if ( ! $batch_id ) {
		return 0;
	}

	return (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE batch_id = %d',
			$batch_id
		)
	);
}

/**
 * Returns whether a batch can accept another student.
 *
 * @param int $batch_id Batch ID.
 * @param int $exclude_student_id Optional student ID to exclude from the count.
 * @return true|WP_Error
 */
function cmp_validate_batch_capacity( $batch_id, $exclude_student_id = 0 ) {
	global $wpdb;

	$batch = cmp_get_batch( $batch_id );

	if ( ! $batch ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Batch not found.', 'class-manager-pro' ) );
	}

	if ( empty( $batch->intake_limit ) ) {
		return true;
	}

	$sql    = 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE batch_id = %d';
	$params = array( absint( $batch_id ) );

	if ( $exclude_student_id ) {
		$sql     .= ' AND id <> %d';
		$params[] = absint( $exclude_student_id );
	}

	$count = (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) );

	if ( $count >= (int) $batch->intake_limit ) {
		return new WP_Error( 'cmp_batch_full', __( 'This batch has reached its intake limit.', 'class-manager-pro' ) );
	}

	return true;
}

/**
 * Normalizes an entity name for fuzzy import matching.
 *
 * @param string $text Raw text.
 * @return string
 */
function cmp_normalize_name_key( $text ) {
	$text = strtolower( sanitize_text_field( (string) $text ) );
	$text = preg_replace( '/[|:>]+/', ' ', $text );
	$text = preg_replace( '/\b(fee|fees|payment|payments|link|page|form|admission|registration)\b/', ' ', $text );
	$text = preg_replace( '/[^a-z0-9]+/', ' ', $text );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );

	return $text;
}

/**
 * Cleans a human-facing title.
 *
 * @param string $text Raw text.
 * @return string
 */
function cmp_clean_title_text( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', sanitize_text_field( (string) $text ) ) );

	return '' === $text ? __( 'Imported Batch', 'class-manager-pro' ) : $text;
}

/**
 * Converts a normalized phrase to display case.
 *
 * @param string $text Text.
 * @return string
 */
function cmp_import_title_case( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', sanitize_text_field( (string) $text ) ) );

	if ( '' === $text ) {
		return '';
	}

	return ucwords( strtolower( $text ) );
}

/**
 * Builds a stable class name from a Razorpay page title.
 *
 * @param string $title Razorpay page title.
 * @return string
 */
function cmp_guess_import_class_name( $title ) {
	$title = strtolower( cmp_clean_title_text( $title ) );
	$title = preg_replace( '/[|:>\/_-]+/', ' ', $title );
	$title = preg_replace( '/\b(fee|fees|payment|payments|link|page|form|admission|registration|razorpay)\b/', ' ', $title );
	$title = trim( preg_replace( '/\s+/', ' ', $title ) );

	if ( preg_match( '/^(.+?\bclass\b)(?:\s+batch\b.*|\s+\d+.*)?$/', $title, $matches ) ) {
		return cmp_import_title_case( $matches[1] );
	}

	$base = preg_replace( '/\bbatch\b.*$/', '', $title );
	$base = preg_replace( '/\b(group|slot|morning|evening|weekend|weekday)\b.*$/', '', $base );
	$base = preg_replace( '/\b\d+\b.*$/', '', $base );
	$base = trim( preg_replace( '/\s+/', ' ', $base ) );

	if ( '' === $base ) {
		$base = $title;
	}

	if ( ! preg_match( '/\bclass\b/', $base ) ) {
		$base .= ' class';
	}

	return cmp_import_title_case( $base );
}

/**
 * Builds a batch name from a Razorpay page title and class name.
 *
 * @param string $title Raw title.
 * @param string $class_name Class name.
 * @return string
 */
function cmp_guess_import_batch_name( $title, $class_name ) {
	$clean_title = cmp_clean_title_text( $title );
	$title_key   = cmp_normalize_name_key( $clean_title );
	$class_key   = cmp_normalize_name_key( $class_name );
	$class_base  = trim( preg_replace( '/\s+class$/', '', $class_key ) );

	if ( $title_key === $class_key || ( $class_base && $title_key === $class_base ) ) {
		return cmp_import_title_case( $clean_title );
	}

	if ( $class_key && 0 === strpos( $title_key, $class_key ) ) {
		$remainder = trim( substr( $title_key, strlen( $class_key ) ) );

		if ( '' !== $remainder ) {
			return cmp_import_title_case( 0 === strpos( $remainder, 'batch ' ) ? $remainder : 'Batch ' . $remainder );
		}
	}

	if ( $class_base && $class_base !== $class_key && 0 === strpos( $title_key, $class_base ) ) {
		$remainder = trim( substr( $title_key, strlen( $class_base ) ) );

		if ( '' !== $remainder ) {
			return cmp_import_title_case( 0 === strpos( $remainder, 'batch ' ) ? $remainder : 'Batch ' . $remainder );
		}
	}

	if ( preg_match( '/\bbatch\s*([a-z0-9 -]+)$/i', $clean_title, $matches ) ) {
		return cmp_import_title_case( 'Batch ' . trim( $matches[1] ) );
	}

	return cmp_import_title_case( $clean_title );
}

/**
 * Builds smart class and batch names from Razorpay naming.
 *
 * @param string $title Source title.
 * @param array  $notes Optional notes array.
 * @return array
 */
function cmp_guess_class_batch_names( $title, $notes = array() ) {
	$note_class = trim( sanitize_text_field( isset( $notes['class_name'] ) ? $notes['class_name'] : ( isset( $notes['course_name'] ) ? $notes['course_name'] : '' ) ) );
	$note_batch = trim( sanitize_text_field( isset( $notes['batch_name'] ) ? $notes['batch_name'] : ( isset( $notes['form_name'] ) ? $notes['form_name'] : '' ) ) );

	if ( '' !== $note_class || '' !== $note_batch ) {
		$class_name = cmp_clean_title_text( '' !== $note_class ? $note_class : cmp_guess_import_class_name( $note_batch ) );

		return array(
			'class_name' => $class_name,
			'batch_name' => cmp_clean_title_text( '' !== $note_batch ? $note_batch : cmp_guess_import_batch_name( $note_class, $class_name ) ),
		);
	}

	$title      = cmp_clean_title_text( $title );
	$class_name = cmp_guess_import_class_name( $title );

	return array(
		'class_name' => $class_name,
		'batch_name' => cmp_guess_import_batch_name( $title, $class_name ),
	);
}

/**
 * Generates a unique public token for a batch.
 *
 * @return string
 */
function cmp_generate_batch_public_token() {
	global $wpdb;

	do {
		$token  = wp_generate_password( 24, false, false );
		$exists = (int) $wpdb->get_var(
			$wpdb->prepare(
				'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) . ' WHERE public_token = %s',
				$token
			)
		);
	} while ( $exists );

	return $token;
}

/**
 * Fetches all classes.
 *
 * @return array
 */
function cmp_get_classes() {
	global $wpdb;

	return $wpdb->get_results( 'SELECT id, name, description, total_fee, next_course_id, created_at FROM ' . cmp_table( 'classes' ) . ' ORDER BY name ASC' );
}

/**
 * Fetches a single class.
 *
 * @param int $id Class ID.
 * @return object|null
 */
function cmp_get_class( $id ) {
	global $wpdb;

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT id, name, description, total_fee, next_course_id, created_at FROM ' . cmp_table( 'classes' ) . ' WHERE id = %d',
			absint( $id )
		)
	);
}

/**
 * Creates a class.
 *
 * @param array $data Class data.
 * @return int|WP_Error
 */
function cmp_insert_class( $data ) {
	global $wpdb;

	$name = sanitize_text_field( cmp_field( $data, 'name' ) );

	if ( '' === $name ) {
		return new WP_Error( 'cmp_class_name_required', __( 'Class name is required.', 'class-manager-pro' ) );
	}

	$result = $wpdb->insert(
		cmp_table( 'classes' ),
		array(
			'name'           => $name,
			'description'    => sanitize_textarea_field( cmp_field( $data, 'description' ) ),
			'total_fee'      => cmp_money_value( cmp_field( $data, 'total_fee', 0 ) ),
			'next_course_id' => absint( cmp_field( $data, 'next_course_id', 0 ) ),
			'created_at'     => cmp_current_datetime(),
		),
		array( '%s', '%s', '%f', '%d', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not save class.', 'class-manager-pro' ) );
	}

	$class_id = (int) $wpdb->insert_id;

	cmp_log_admin_action(
		'add_class',
		'class',
		$class_id,
		sprintf(
			/* translators: %s: class name */
			__( 'Class "%s" added.', 'class-manager-pro' ),
			$name
		)
	);

	do_action(
		'cmp_smartcertify_class_saved',
		array(
			'source_plugin' => 'class-manager-pro',
			'event'         => 'class_saved',
			'action'        => 'insert',
			'class_id'      => $class_id,
			'class_name'    => $name,
			'class'         => cmp_get_class( $class_id ),
			'timestamp'     => cmp_current_datetime(),
			'plugin_version'=> defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	return $class_id;
}

/**
 * Updates a class.
 *
 * @param int   $id Class ID.
 * @param array $data Class data.
 * @return true|WP_Error
 */
function cmp_update_class( $id, $data ) {
	global $wpdb;

	$id   = absint( $id );
	$name = sanitize_text_field( cmp_field( $data, 'name' ) );

	if ( ! $id || '' === $name ) {
		return new WP_Error( 'cmp_invalid_class', __( 'Valid class details are required.', 'class-manager-pro' ) );
	}

	$result = $wpdb->update(
		cmp_table( 'classes' ),
		array(
			'name'           => $name,
			'description'    => sanitize_textarea_field( cmp_field( $data, 'description' ) ),
			'total_fee'      => cmp_money_value( cmp_field( $data, 'total_fee', 0 ) ),
			'next_course_id' => absint( cmp_field( $data, 'next_course_id', 0 ) ),
		),
		array( 'id' => $id ),
		array( '%s', '%s', '%f', '%d' ),
		array( '%d' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not update class.', 'class-manager-pro' ) );
	}

	cmp_log_admin_action(
		'edit_class',
		'class',
		$id,
		sprintf(
			/* translators: %s: class name */
			__( 'Class "%s" updated.', 'class-manager-pro' ),
			$name
		)
	);

	do_action(
		'cmp_smartcertify_class_saved',
		array(
			'source_plugin' => 'class-manager-pro',
			'event'         => 'class_saved',
			'action'        => 'update',
			'class_id'      => $id,
			'class_name'    => $name,
			'class'         => cmp_get_class( $id ),
			'timestamp'     => cmp_current_datetime(),
			'plugin_version'=> defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	return true;
}

/**
 * Returns whether a database table exists.
 *
 * @param string $table_name Table name.
 * @return bool
 */
function cmp_table_exists( $table_name ) {
	global $wpdb;
	static $exists_cache = array();

	$table_name = sanitize_text_field( $table_name );

	if ( '' === $table_name ) {
		return false;
	}

	if ( isset( $exists_cache[ $table_name ] ) ) {
		return $exists_cache[ $table_name ];
	}

	$found                       = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );
	$exists_cache[ $table_name ] = is_string( $found ) && $found === $table_name;

	return $exists_cache[ $table_name ];
}

/**
 * Deletes all records connected to a student.
 *
 * @param int $student_id Student ID.
 * @return true|WP_Error
 */
function cmp_delete_student_records( $student_id ) {
	global $wpdb;

	$student_id = absint( $student_id );

	if ( ! $student_id ) {
		return new WP_Error( 'cmp_invalid_student', __( 'Invalid student.', 'class-manager-pro' ) );
	}

	$wpdb->delete( cmp_table( 'activity_logs' ), array( 'student_id' => $student_id ), array( '%d' ) );

	$payment_ids = $wpdb->get_col(
		$wpdb->prepare(
			'SELECT id FROM ' . cmp_table( 'payments' ) . ' WHERE student_id = %d',
			$student_id
		)
	);

	foreach ( $payment_ids as $payment_id ) {
		$result = cmp_force_delete_payment( (int) $payment_id, false );

		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	$wpdb->delete( cmp_table( 'attendance' ), array( 'student_id' => $student_id ), array( '%d' ) );
	$wpdb->delete( cmp_table( 'reminders' ), array( 'student_id' => $student_id ), array( '%d' ) );

	if ( cmp_table_exists( cmp_table( 'teacher_logs' ) ) ) {
		$wpdb->delete( cmp_table( 'teacher_logs' ), array( 'student_id' => $student_id ), array( '%d' ) );
	}

	$deleted = $wpdb->delete( cmp_table( 'students' ), array( 'id' => $student_id ), array( '%d' ) );

	if ( false === $deleted ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not delete student.', 'class-manager-pro' ) );
	}

	cmp_flush_dashboard_cache();

	return true;
}

/**
 * Deletes all records connected to a batch, including linked students.
 *
 * @param int $batch_id Batch ID.
 * @return true|WP_Error
 */
function cmp_delete_batch_records( $batch_id ) {
	global $wpdb;

	$batch_id = absint( $batch_id );

	if ( ! $batch_id ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Invalid batch.', 'class-manager-pro' ) );
	}

	$student_ids = $wpdb->get_col(
		$wpdb->prepare(
			'SELECT id FROM ' . cmp_table( 'students' ) . ' WHERE batch_id = %d',
			$batch_id
		)
	);

	foreach ( $student_ids as $student_id ) {
		$result = cmp_delete_student_records( $student_id );

		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	$wpdb->delete( cmp_table( 'attendance' ), array( 'batch_id' => $batch_id ), array( '%d' ) );
	$wpdb->delete( cmp_table( 'reminders' ), array( 'batch_id' => $batch_id ), array( '%d' ) );
	$wpdb->delete( cmp_table( 'expenses' ), array( 'batch_id' => $batch_id ), array( '%d' ) );
	$wpdb->delete( cmp_table( 'activity_logs' ), array( 'batch_id' => $batch_id ), array( '%d' ) );

	if ( cmp_table_exists( cmp_table( 'teacher_logs' ) ) ) {
		$wpdb->delete( cmp_table( 'teacher_logs' ), array( 'batch_id' => $batch_id ), array( '%d' ) );
	}

	$deleted = $wpdb->delete( cmp_table( 'batches' ), array( 'id' => $batch_id ), array( '%d' ) );

	if ( false === $deleted ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not delete batch.', 'class-manager-pro' ) );
	}

	return true;
}

/**
 * Deletes a class and all related batches, students, and linked records.
 *
 * @param int $id Class ID.
 * @return true|WP_Error
 */
function cmp_delete_class( $id ) {
	global $wpdb;

	$id    = absint( $id );
	$class = cmp_get_class( $id );

	if ( ! $id ) {
		return new WP_Error( 'cmp_invalid_class', __( 'Invalid class.', 'class-manager-pro' ) );
	}

	$batch_ids = $wpdb->get_col(
		$wpdb->prepare(
			'SELECT id FROM ' . cmp_table( 'batches' ) . ' WHERE class_id = %d',
			$id
		)
	);

	foreach ( $batch_ids as $batch_id ) {
		$result = cmp_delete_batch_records( $batch_id );

		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	$orphan_student_ids = $wpdb->get_col(
		$wpdb->prepare(
			'SELECT id FROM ' . cmp_table( 'students' ) . ' WHERE class_id = %d',
			$id
		)
	);

	foreach ( $orphan_student_ids as $student_id ) {
		$result = cmp_delete_student_records( $student_id );

		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	$wpdb->delete( cmp_table( 'expenses' ), array( 'class_id' => $id ), array( '%d' ) );
	$wpdb->delete( cmp_table( 'activity_logs' ), array( 'class_id' => $id ), array( '%d' ) );
	$deleted = $wpdb->delete( cmp_table( 'classes' ), array( 'id' => $id ), array( '%d' ) );

	if ( false === $deleted ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not delete class.', 'class-manager-pro' ) );
	}

	cmp_log_admin_action(
		'delete_class',
		'class',
		$id,
		sprintf(
			/* translators: %s: class name */
			__( 'Class "%s" deleted.', 'class-manager-pro' ),
			$class && ! empty( $class->name ) ? $class->name : __( 'Unknown', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Fetches all batches, optionally by class.
 *
 * @param int $class_id Optional class ID.
 * @return array
 */
function cmp_get_batches( $class_id = 0 ) {
	global $wpdb;

	$sql    = 'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee FROM ' . cmp_table( 'batches' ) . ' b LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id';
	$params = array();

	if ( $class_id ) {
		$sql     .= ' WHERE b.class_id = %d';
		$params[] = absint( $class_id );
	}

	$sql .= ' ORDER BY b.created_at DESC';

	return $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
}

/**
 * Fetches a single batch.
 *
 * @param int $id Batch ID.
 * @return object|null
 */
function cmp_get_batch( $id ) {
	global $wpdb;

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee FROM ' . cmp_table( 'batches' ) . ' b LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id WHERE b.id = %d',
			absint( $id )
		)
	);
}

/**
 * Fetches a batch by public token.
 *
 * @param string $token Public batch token.
 * @return object|null
 */
function cmp_get_batch_by_token( $token ) {
	global $wpdb;

	$token = sanitize_text_field( $token );

	if ( '' === $token ) {
		return null;
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee FROM ' . cmp_table( 'batches' ) . ' b LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id WHERE b.public_token = %s',
			$token
		)
	);
}

/**
 * Builds the public student form URL for a batch.
 *
 * @param object|int $batch Batch row or ID.
 * @return string
 */
function cmp_get_batch_public_form_url( $batch ) {
	$batch = is_object( $batch ) ? $batch : cmp_get_batch( (int) $batch );

	if ( ! $batch || empty( $batch->public_token ) || empty( $batch->is_free ) || empty( $batch->permanent_registration_enabled ) ) {
		return '';
	}

	return add_query_arg(
		array(
			'cmp_batch_form' => $batch->public_token,
		),
		home_url( '/' )
	);
}

/**
 * Builds the public student form URL for a free batch with a permanent link enabled.
 *
 * @param object|int $batch Batch row or ID.
 * @return string
 */
function cmp_get_batch_permanent_registration_url( $batch ) {
	return cmp_get_batch_public_form_url( $batch );
}

/**
 * Builds comparable tokens from a Razorpay URL or payment-link identifier.
 *
 * @param mixed $value Razorpay URL, short URL, or identifier.
 * @return array
 */
function cmp_razorpay_reference_candidates( $value ) {
	if ( ! is_scalar( $value ) ) {
		return array();
	}

	$raw = trim( (string) $value );

	if ( '' === $raw ) {
		return array();
	}

	$values     = array( $raw );
	$decoded    = html_entity_decode( $raw, ENT_QUOTES, get_bloginfo( 'charset' ) );
	$candidates = array();

	if ( $decoded !== $raw ) {
		$values[] = $decoded;
	}

	foreach ( $values as $candidate ) {
		$candidate = trim( (string) $candidate );

		if ( '' === $candidate ) {
			continue;
		}

		$candidates[] = $candidate;

		$without_query = preg_replace( '/[?#].*$/', '', $candidate );

		if ( '' !== $without_query ) {
			$candidates[] = untrailingslashit( $without_query );
		}

		$parts = wp_parse_url( $candidate );
		$path  = is_array( $parts ) && isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';

		if ( is_array( $parts ) && ! empty( $parts['host'] ) && '' !== $path ) {
			$candidates[] = strtolower( $parts['host'] ) . '/' . $path;
		}

		if ( '' !== $path ) {
			$candidates[] = $path;
			$segments     = explode( '/', $path );
			$last_segment = end( $segments );

			if ( is_string( $last_segment ) && strlen( $last_segment ) >= 4 ) {
				$candidates[] = $last_segment;
			}
		}

		if ( preg_match_all( '/(?:plink|pl|pay|order|page|ppage)_[A-Za-z0-9_]+/i', $candidate, $matches ) ) {
			foreach ( $matches[0] as $match ) {
				$candidates[] = $match;
			}
		}
	}

	$candidates = array_map( 'strtolower', array_filter( array_map( 'trim', $candidates ) ) );

	return array_values( array_unique( $candidates ) );
}

/**
 * Finds a batch by a saved Razorpay payment page/link reference.
 *
 * @param array|string $references Razorpay references from webhook payload.
 * @return object|null
 */
function cmp_get_batch_by_razorpay_reference( $references ) {
	global $wpdb;

	$references = is_array( $references ) ? $references : array( $references );
	$needles    = array();

	foreach ( $references as $reference ) {
		$needles = array_merge( $needles, cmp_razorpay_reference_candidates( $reference ) );
	}

	$needles = array_values( array_unique( $needles ) );

	if ( empty( $needles ) ) {
		return null;
	}

	$batches = $wpdb->get_results(
		'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
		WHERE ( b.razorpay_link IS NOT NULL AND b.razorpay_link <> "" ) OR ( b.razorpay_page_id IS NOT NULL AND b.razorpay_page_id <> "" )
		ORDER BY b.created_at DESC, b.id DESC'
	);

	foreach ( $batches as $batch ) {
		$haystack = array_merge(
			cmp_razorpay_reference_candidates( $batch->razorpay_link ),
			cmp_razorpay_reference_candidates( $batch->razorpay_page_id )
		);

		if ( array_intersect( $needles, $haystack ) ) {
			return $batch;
		}
	}

	return null;
}

/**
 * Batch summary metrics for list and detail views.
 *
 * @return array
 */
function cmp_get_batch_overview_metrics() {
	return cmp_get_cached_report_payload(
		'cmp_batch_overview_metrics',
		static function () {
			global $wpdb;

			$payment_revenue = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'payments' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' payments WHERE is_deleted = 0' );
			$manual_income   = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(manual_income), 0) FROM ' . cmp_table( 'batches' ) );
			$total_expense   = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(amount), 0) FROM ' . cmp_table( 'expenses' ) );

			return array(
				'total_batches'  => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) ),
				'active_batches' => (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) . ' WHERE status = %s', 'active' ) ),
				'total_students' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) ),
				'total_revenue'  => $payment_revenue + $manual_income,
				'total_expense'  => $total_expense,
				'net_income'     => $payment_revenue + $manual_income - $total_expense,
			);
		},
		300
	);
}

/**
 * Returns batches with linked student and revenue metrics.
 *
 * @return array
 */
function cmp_get_batches_with_metrics() {
	return cmp_get_cached_report_payload(
		'cmp_batches_with_metrics',
		static function () {
			global $wpdb;

			// Run fee-cap repair at most once every 30 minutes instead of locking the students table on every page load
			if ( false === get_transient( 'cmp_fee_repair_batches_lock' ) ) {
				set_transient( 'cmp_fee_repair_batches_lock', 1, 30 * MINUTE_IN_SECONDS );
				$wpdb->query(
					'UPDATE ' . cmp_table( 'students' ) . ' s
					INNER JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
					SET s.total_fee = b.batch_fee
					WHERE b.batch_fee > 0 AND s.total_fee > b.batch_fee AND s.paid_fee <= b.batch_fee'
				);
			}

			return $wpdb->get_results(
				'SELECT
					b.*,
					c.name AS class_name,
					c.total_fee AS class_total_fee,
					COALESCE(st.student_count, 0) AS student_count,
					COALESCE(st.pending_fee, 0) AS pending_fee,
					COALESCE(st.total_fee, 0) AS total_fee,
					COALESCE(st.paid_fee, 0) AS paid_fee,
					(COALESCE(st.paid_fee, 0) + COALESCE(b.manual_income, 0)) AS revenue,
					COALESCE(exp.total_expense, 0) AS total_expense,
					COALESCE(exp.teacher_payment, 0) AS teacher_payment,
					COALESCE(exp.ads_spend, 0) AS ads_spend,
					CASE
						WHEN COALESCE(st.total_fee, 0) > 0 THEN ROUND((COALESCE(st.paid_fee, 0) / st.total_fee) * 100, 2)
						ELSE 0
					END AS completion_percentage,
					((COALESCE(st.paid_fee, 0) + COALESCE(b.manual_income, 0)) - COALESCE(exp.total_expense, 0)) AS net_income
				FROM ' . cmp_table( 'batches' ) . ' b
				LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
				LEFT JOIN (
					SELECT batch_id,
						COUNT(*) AS student_count,
						SUM(total_fee) AS total_fee,
						SUM(paid_fee) AS paid_fee,
						SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_fee
					FROM ' . cmp_table( 'students' ) . '
					GROUP BY batch_id
				) st ON st.batch_id = b.id
				LEFT JOIN (
					SELECT batch_id,
						SUM(amount) AS total_expense,
						SUM(CASE WHEN category = \'teacher_payment\' THEN amount ELSE 0 END) AS teacher_payment,
						SUM(CASE WHEN category IN (\'meta_ads\', \'ad_material\') THEN amount ELSE 0 END) AS ads_spend
					FROM ' . cmp_table( 'expenses' ) . '
					GROUP BY batch_id
				) exp ON exp.batch_id = b.id
				ORDER BY b.created_at DESC, b.id DESC'
			);
		},
		300
	);
}

/**
 * Returns batch-specific metrics.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_batch_metrics( $batch_id ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	$batch    = cmp_get_batch( $batch_id );

	if ( $batch && false === get_transient( 'cmp_fee_repair_batch_' . $batch_id ) ) {
		set_transient( 'cmp_fee_repair_batch_' . $batch_id, 1, 30 * MINUTE_IN_SECONDS );
		$batch_fee = cmp_get_batch_effective_fee( $batch );
		if ( $batch_fee > 0 ) {
			// Auto-repair any student whose total_fee was inflated beyond the batch fee
			$wpdb->query(
				$wpdb->prepare(
					'UPDATE ' . cmp_table( 'students' ) . '
					SET total_fee = %f
					WHERE batch_id = %d AND total_fee > %f AND paid_fee <= %f',
					$batch_fee,
					$batch_id,
					$batch_fee,
					$batch_fee
				)
			);
		}
	}

	$stats = $wpdb->get_row(
		$wpdb->prepare(
			'SELECT
				COUNT(*) AS student_count,
				COALESCE(SUM(total_fee), 0) AS total_fee,
				COALESCE(SUM(paid_fee), 0) AS paid_fee,
				COALESCE(SUM(GREATEST(total_fee - paid_fee, 0)), 0) AS pending_fee
			FROM ' . cmp_table( 'students' ) . '
			WHERE batch_id = %d',
			$batch_id
		)
	);
	$total_fee     = $stats ? (float) $stats->total_fee : 0.0;
	$paid_fee      = $stats ? (float) $stats->paid_fee : 0.0;
	$pending_fee   = $stats ? (float) $stats->pending_fee : 0.0;
	$student_count = $stats ? (int) $stats->student_count : 0;
	$revenue       = $paid_fee + ( $batch ? (float) $batch->manual_income : 0.0 );
	$expenses      = cmp_get_batch_expense_totals( $batch_id );

	return array(
		'student_count'          => $student_count,
		'revenue'                => $revenue,
		'pending_fee'            => $pending_fee,
		'total_fee'              => $total_fee,
		'paid_fee'               => $paid_fee,
		'completion_percentage'  => $total_fee > 0 ? round( ( $paid_fee / $total_fee ) * 100, 2 ) : 0,
		'expense'                => (float) $expenses['total_expense'],
		'teacher_pay'            => (float) $expenses['teacher_payment'],
		'ads_spend'              => (float) $expenses['ads_spend'],
		'net_income'             => $revenue - (float) $expenses['total_expense'],
	);
}

/**
 * Checks whether a batch name already exists inside a class.
 *
 * @param string $batch_name Batch name.
 * @param int    $class_id Class ID.
 * @param int    $exclude_id Optional batch ID to exclude.
 * @return true|WP_Error
 */
function cmp_validate_unique_batch_name( $batch_name, $class_id, $exclude_id = 0 ) {
	global $wpdb;

	$batch_name = sanitize_text_field( $batch_name );
	$class_id   = absint( $class_id );
	$exclude_id = absint( $exclude_id );

	if ( '' === $batch_name || ! $class_id ) {
		return true;
	}

	$sql    = 'SELECT id FROM ' . cmp_table( 'batches' ) . ' WHERE batch_name = %s AND class_id = %d';
	$params = array( $batch_name, $class_id );

	if ( $exclude_id ) {
		$sql     .= ' AND id != %d';
		$params[] = $exclude_id;
	}

	$duplicate_id = (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) );

	if ( $duplicate_id ) {
		return new WP_Error( 'cmp_duplicate_batch_name', __( 'Batch with this name already exists in this class', 'class-manager-pro' ) );
	}

	return true;
}

/**
 * Creates a batch.
 *
 * @param array $data Batch data.
 * @return int|WP_Error
 */
function cmp_insert_batch( $data ) {
	global $wpdb;

	$class_id         = absint( cmp_field( $data, 'class_id', 0 ) );
	$batch_name       = sanitize_text_field( cmp_field( $data, 'batch_name' ) );
	$course_id        = absint( cmp_field( $data, 'course_id', 0 ) );
	$start_date       = sanitize_text_field( cmp_field( $data, 'start_date' ) );
	$fee_due_date     = sanitize_text_field( cmp_field( $data, 'fee_due_date' ) );
	$start_date       = '' === $start_date ? null : $start_date;
	$fee_due_date     = '' === $fee_due_date ? null : $fee_due_date;
	$razorpay_link    = esc_url_raw( cmp_field( $data, 'razorpay_link' ) );
	$razorpay_page_id = sanitize_text_field( cmp_field( $data, 'razorpay_page_id' ) );
	$is_free          = ! empty( $data['is_free'] ) ? 1 : 0;
	$batch_fee        = $is_free ? 0 : cmp_money_value( cmp_field( $data, 'batch_fee', 0 ) );
	$teacher_user_id  = absint( cmp_field( $data, 'teacher_user_id', 0 ) );
	$intake_limit     = absint( cmp_field( $data, 'intake_limit', 0 ) );
	$class_days       = sanitize_text_field( cmp_field( $data, 'class_days' ) );
	$manual_income    = cmp_money_value( cmp_field( $data, 'manual_income', 0 ) );
	$permanent_registration_enabled = ! empty( $data['permanent_registration_enabled'] ) && $is_free ? 1 : 0;

	if ( ! $class_id || ! cmp_get_class( $class_id ) || '' === $batch_name ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Valid class and batch name are required.', 'class-manager-pro' ) );
	}

	$duplicate_check = cmp_validate_unique_batch_name( $batch_name, $class_id );

	if ( is_wp_error( $duplicate_check ) ) {
		return $duplicate_check;
	}

	$result = $wpdb->insert(
		cmp_table( 'batches' ),
		array(
			'class_id'         => $class_id,
			'batch_name'       => $batch_name,
			'course_id'        => $course_id,
			'start_date'       => $start_date,
			'fee_due_date'     => $fee_due_date,
			'status'           => cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_batch_statuses(), 'active' ),
			'public_token'     => cmp_generate_batch_public_token(),
			'razorpay_link'    => $razorpay_link,
			'batch_fee'        => $batch_fee,
			'is_free'          => $is_free,
			'teacher_user_id'  => $teacher_user_id,
			'intake_limit'     => $intake_limit,
			'class_days'       => $class_days,
			'manual_income'    => $manual_income,
			'permanent_registration_enabled' => $permanent_registration_enabled,
			'razorpay_page_id' => $razorpay_page_id,
			'created_at'       => cmp_current_datetime(),
		),
		array( '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%d', '%s', '%f', '%d', '%s', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not save batch.', 'class-manager-pro' ) );
	}

	$batch_id = (int) $wpdb->insert_id;
	$class_row = cmp_get_class( $class_id );
	$status    = cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_batch_statuses(), 'active' );

	cmp_log_activity(
		array(
			'batch_id' => $batch_id,
			'class_id' => $class_id,
			'action'   => 'batch_created',
			'message'  => sprintf(
				/* translators: %s: batch name */
				__( 'Batch "%s" created.', 'class-manager-pro' ),
				$batch_name
			),
			'context'  => array(
				'course_id' => $course_id,
			),
		)
	);

	cmp_log_admin_action(
		'add_batch',
		'batch',
		$batch_id,
		sprintf(
			/* translators: %s: batch name */
			__( 'Batch "%s" added.', 'class-manager-pro' ),
			$batch_name
		)
	);

	do_action(
		'cmp_smartcertify_batch_saved',
		array(
			'source_plugin' => 'class-manager-pro',
			'event'         => 'batch_saved',
			'action'        => 'insert',
			'batch_id'      => $batch_id,
			'class_id'      => $class_id,
			'batch_name'    => $batch_name,
			'class_name'    => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
			'status'        => $status,
			'batch'         => cmp_get_batch( $batch_id ),
			'timestamp'     => cmp_current_datetime(),
			'plugin_version'=> defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	if ( 'completed' === $status ) {
		if ( function_exists( 'cmp_auto_generate_batch_certificates' ) ) {
			cmp_auto_generate_batch_certificates( $batch_id, false, true );
		}
		do_action(
			'cmp_smartcertify_batch_completed',
			array(
				'source_plugin'  => 'class-manager-pro',
				'event'          => 'batch_completed',
				'batch_id'       => $batch_id,
				'class_id'       => $class_id,
				'batch_name'     => $batch_name,
				'class_name'     => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
				'previous_status'=> 'active',
				'status'         => 'completed',
				'mode'           => 'on_demand',
				'auto_generate'  => false,
				'batch'          => cmp_get_batch( $batch_id ),
				'completion_date'=> current_time( 'Y-m-d' ),
				'timestamp'      => cmp_current_datetime(),
				'plugin_version' => defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
			)
		);
	}

	return $batch_id;
}

/**
 * Updates a batch.
 *
 * @param int   $id Batch ID.
 * @param array $data Batch data.
 * @return true|WP_Error
 */
function cmp_update_batch( $id, $data ) {
	global $wpdb;

	$id               = absint( $id );
	$batch            = cmp_get_batch( $id );
	$class_id         = absint( cmp_field( $data, 'class_id', 0 ) );
	$batch_name       = sanitize_text_field( cmp_field( $data, 'batch_name' ) );
	$course_id        = absint( cmp_field( $data, 'course_id', $batch && isset( $batch->course_id ) ? $batch->course_id : 0 ) );
	$start_date       = sanitize_text_field( cmp_field( $data, 'start_date' ) );
	$fee_due_date     = sanitize_text_field( cmp_field( $data, 'fee_due_date' ) );
	$start_date       = '' === $start_date ? null : $start_date;
	$fee_due_date     = '' === $fee_due_date ? null : $fee_due_date;
	$token            = $batch && ! empty( $batch->public_token ) ? $batch->public_token : cmp_generate_batch_public_token();
	$razorpay_link    = esc_url_raw( cmp_field( $data, 'razorpay_link' ) );
	$razorpay_page_id = sanitize_text_field( cmp_field( $data, 'razorpay_page_id' ) );
	$is_free          = ! empty( $data['is_free'] ) ? 1 : 0;
	$batch_fee        = $is_free ? 0 : cmp_money_value( cmp_field( $data, 'batch_fee', 0 ) );
	$teacher_user_id  = absint( cmp_field( $data, 'teacher_user_id', 0 ) );
	$intake_limit     = absint( cmp_field( $data, 'intake_limit', 0 ) );
	$class_days       = sanitize_text_field( cmp_field( $data, 'class_days' ) );
	$manual_income    = cmp_money_value( cmp_field( $data, 'manual_income', 0 ) );
	$permanent_registration_enabled = ! empty( cmp_field( $data, 'permanent_registration_enabled', $batch && isset( $batch->permanent_registration_enabled ) ? (int) $batch->permanent_registration_enabled : 0 ) ) && $is_free ? 1 : 0;

	if ( ! $id || ! $class_id || ! cmp_get_class( $class_id ) || '' === $batch_name ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Valid batch details are required.', 'class-manager-pro' ) );
	}

	$duplicate_check = cmp_validate_unique_batch_name( $batch_name, $class_id, $id );

	if ( is_wp_error( $duplicate_check ) ) {
		return $duplicate_check;
	}

	$result = $wpdb->update(
		cmp_table( 'batches' ),
		array(
			'class_id'         => $class_id,
			'batch_name'       => $batch_name,
			'course_id'        => $course_id,
			'start_date'       => $start_date,
			'fee_due_date'     => $fee_due_date,
			'status'           => cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_batch_statuses(), 'active' ),
			'public_token'     => $token,
			'razorpay_link'    => $razorpay_link,
			'batch_fee'        => $batch_fee,
			'is_free'          => $is_free,
			'teacher_user_id'  => $teacher_user_id,
			'intake_limit'     => $intake_limit,
			'class_days'       => $class_days,
			'manual_income'    => $manual_income,
			'permanent_registration_enabled' => $permanent_registration_enabled,
			'razorpay_page_id' => $razorpay_page_id,
		),
		array( 'id' => $id ),
		array( '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%d', '%s', '%f', '%d', '%s' ),
		array( '%d' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not update batch.', 'class-manager-pro' ) );
	}

	$previous_status = isset( $batch->status ) ? sanitize_key( $batch->status ) : 'active';
	$new_status      = cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_batch_statuses(), 'active' );
	$class_row       = cmp_get_class( $class_id );

	cmp_log_activity(
		array(
			'batch_id' => $id,
			'class_id' => $class_id,
			'action'   => 'batch_updated',
			'message'  => sprintf(
				/* translators: %s: batch name */
				__( 'Batch "%s" updated.', 'class-manager-pro' ),
				$batch_name
			),
			'context'  => array(
				'course_id' => $course_id,
			),
		)
	);

	cmp_log_admin_action(
		'edit_batch',
		'batch',
		$id,
		sprintf(
			/* translators: %s: batch name */
			__( 'Batch "%s" updated.', 'class-manager-pro' ),
			$batch_name
		)
	);

	do_action(
		'cmp_smartcertify_batch_saved',
		array(
			'source_plugin'  => 'class-manager-pro',
			'event'          => 'batch_saved',
			'action'         => 'update',
			'batch_id'       => $id,
			'class_id'       => $class_id,
			'batch_name'     => $batch_name,
			'class_name'     => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
			'previous_status'=> $previous_status,
			'status'         => $new_status,
			'batch'          => cmp_get_batch( $id ),
			'timestamp'      => cmp_current_datetime(),
			'plugin_version' => defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	do_action(
		'cmp_smartcertify_batch_status_changed',
		array(
			'source_plugin'  => 'class-manager-pro',
			'event'          => 'batch_status_changed',
			'batch_id'       => $id,
			'class_id'       => $class_id,
			'batch_name'     => $batch_name,
			'class_name'     => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
			'previous_status'=> $previous_status,
			'status'         => $new_status,
			'batch'          => cmp_get_batch( $id ),
			'timestamp'      => cmp_current_datetime(),
			'plugin_version' => defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	if ( 'completed' === $new_status && 'completed' !== $previous_status ) {
		if ( function_exists( 'cmp_auto_generate_batch_certificates' ) ) {
			cmp_auto_generate_batch_certificates( $id, false, true );
		}
		do_action(
			'cmp_smartcertify_batch_completed',
			array(
				'source_plugin'  => 'class-manager-pro',
				'event'          => 'batch_completed',
				'batch_id'       => $id,
				'class_id'       => $class_id,
				'batch_name'     => $batch_name,
				'class_name'     => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
				'previous_status'=> $previous_status,
				'status'         => 'completed',
				'mode'           => 'on_demand',
				'auto_generate'  => false,
				'batch'          => cmp_get_batch( $id ),
				'completion_date'=> current_time( 'Y-m-d' ),
				'timestamp'      => cmp_current_datetime(),
				'plugin_version' => defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
			)
		);
	}

	return true;
}

/**
 * Deletes a batch and its related student data.
 *
 * @param int $id Batch ID.
 * @return true|WP_Error
 */
function cmp_delete_batch( $id ) {
	$id    = absint( $id );
	$batch = cmp_get_batch( $id );

	if ( ! $id ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Invalid batch.', 'class-manager-pro' ) );
	}

	$result = cmp_delete_batch_records( $id );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	cmp_log_admin_action(
		'delete_batch',
		'batch',
		$id,
		sprintf(
			/* translators: %s: batch name */
			__( 'Batch "%s" deleted.', 'class-manager-pro' ),
			$batch && ! empty( $batch->batch_name ) ? $batch->batch_name : __( 'Unknown', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Generates a unique student ID like STU001.
 *
 * @return string
 */
function cmp_generate_student_unique_id() {
	global $wpdb;

	$students = cmp_table( 'students' );
	$next_id  = (int) $wpdb->get_var( "SELECT MAX(id) FROM {$students}" ) + 1;

	do {
		$unique_id = 'STU' . str_pad( (string) $next_id, 3, '0', STR_PAD_LEFT );
		$exists    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$students} WHERE unique_id = %s", $unique_id ) );
		++$next_id;
	} while ( $exists );

	return $unique_id;
}

/**
 * Returns normalized phone keys used for short-lived intake matching.
 *
 * @param string $phone Phone number.
 * @return array
 */
function cmp_phone_match_keys( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );

	if ( '' === $digits ) {
		return array();
	}

	$keys = array( $digits );

	if ( strlen( $digits ) > 10 ) {
		$keys[] = substr( $digits, -10 );
	}

	if ( 10 === strlen( $digits ) ) {
		$keys[] = '91' . $digits;
	}

	return array_values( array_unique( $keys ) );
}

/**
 * Returns common phone formats for database contact matching.
 *
 * @param string $phone Phone number.
 * @return array
 */
function cmp_phone_match_values( $phone ) {
	$raw    = sanitize_text_field( $phone );
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	$values = array();

	if ( '' !== $raw ) {
		$values[] = $raw;
	}

	if ( '' !== $digits ) {
		$values[] = $digits;

		if ( strlen( $digits ) > 10 ) {
			$values[] = substr( $digits, -10 );
		}

		if ( 10 === strlen( $digits ) ) {
			$values[] = '91' . $digits;
			$values[] = '+91' . $digits;
		}

		if ( 12 === strlen( $digits ) && 0 === strpos( $digits, '91' ) ) {
			$values[] = '+' . $digits;
		}
	}

	return array_values( array_unique( array_filter( $values ) ) );
}

/**
 * Finds a student by phone or email.
 *
 * @param string $phone Phone.
 * @param string $email Email.
 * @return object|null
 */
function cmp_find_student_by_contact( $phone = '', $email = '' ) {
	global $wpdb;

	$where  = array();
	$params = array();

	$phone_values = cmp_phone_match_values( $phone );

	if ( $phone_values ) {
		$where[] = 'phone IN (' . implode( ', ', array_fill( 0, count( $phone_values ), '%s' ) ) . ')';
		$params = array_merge( $params, $phone_values );
	}

	if ( '' !== $email ) {
		$where[]  = 'email = %s';
		$params[] = sanitize_email( $email );
	}

	if ( empty( $where ) ) {
		return null;
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'students' ) . ' WHERE ' . implode( ' OR ', $where ) . ' ORDER BY id DESC LIMIT 1',
			$params
		)
	);
}

/**
 * Finds a student by phone or email within a specific batch.
 *
 * @param int    $batch_id Batch ID.
 * @param string $phone Phone number.
 * @param string $email Email address.
 * @return object|null
 */
function cmp_find_student_in_batch_by_contact( $batch_id, $phone = '', $email = '' ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	$where    = array();
	$params   = array( $batch_id );

	$phone_values = cmp_phone_match_values( $phone );

	if ( $phone_values ) {
		$where[] = 'phone IN (' . implode( ', ', array_fill( 0, count( $phone_values ), '%s' ) ) . ')';
		$params = array_merge( $params, $phone_values );
	}

	if ( '' !== $email ) {
		$where[]  = 'email = %s';
		$params[] = sanitize_email( $email );
	}

	if ( ! $batch_id || empty( $where ) ) {
		return null;
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'students' ) . ' WHERE batch_id = %d AND (' . implode( ' OR ', $where ) . ') ORDER BY id DESC LIMIT 1',
			$params
		)
	);
}

/**
 * Finds a student in a batch by phone, email, or exact normalized name.
 *
 * @param int    $batch_id Batch ID.
 * @param string $name Student name.
 * @param string $email Email.
 * @param string $phone Phone.
 * @return object|null
 */
function cmp_find_student_in_batch_by_identity( $batch_id, $name = '', $email = '', $phone = '' ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	$where    = array();
	$params   = array( $batch_id );

	if ( '' !== trim( (string) $name ) ) {
		$where[]  = 'LOWER(name) = %s';
		$params[] = strtolower( sanitize_text_field( $name ) );
	}

	if ( '' !== trim( (string) $email ) ) {
		$where[]  = 'email = %s';
		$params[] = sanitize_email( $email );
	}

	$phone_values = cmp_phone_match_values( $phone );

	if ( $phone_values ) {
		$where[] = 'phone IN (' . implode( ', ', array_fill( 0, count( $phone_values ), '%s' ) ) . ')';
		$params = array_merge( $params, $phone_values );
	}

	if ( ! $batch_id || empty( $where ) ) {
		return null;
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'students' ) . ' WHERE batch_id = %d AND (' . implode( ' OR ', $where ) . ') ORDER BY id DESC LIMIT 1',
			$params
		)
	);
}

/**
 * Prevents duplicate student records inside the same batch.
 *
 * @param int    $batch_id Batch ID.
 * @param string $name Student name.
 * @param string $email Student email.
 * @param string $phone Student phone.
 * @param int    $exclude_student_id Optional student ID to ignore.
 * @return true|WP_Error
 */
function cmp_validate_unique_student_in_batch( $batch_id, $name = '', $email = '', $phone = '', $exclude_student_id = 0 ) {
	$existing = cmp_find_student_in_batch_by_identity( $batch_id, $name, $email, $phone );

	if ( ! $existing ) {
		return true;
	}

	if ( $exclude_student_id && (int) $existing->id === absint( $exclude_student_id ) ) {
		return true;
	}

	return new WP_Error( 'cmp_duplicate_student_batch', __( 'This student is already enrolled in the selected batch.', 'class-manager-pro' ) );
}

/**
 * Finds an unassigned student by class and contact details.
 *
 * @param int    $class_id Class ID.
 * @param string $phone Phone number.
 * @param string $email Email address.
 * @return object|null
 */
function cmp_find_unassigned_student_by_contact( $class_id, $phone = '', $email = '' ) {
	global $wpdb;

	$class_id = absint( $class_id );
	$where    = array();
	$params   = array( $class_id );

	$phone_values = cmp_phone_match_values( $phone );

	if ( $phone_values ) {
		$where[] = 'phone IN (' . implode( ', ', array_fill( 0, count( $phone_values ), '%s' ) ) . ')';
		$params  = array_merge( $params, $phone_values );
	}

	if ( '' !== trim( (string) $email ) ) {
		$where[]  = 'email = %s';
		$params[] = sanitize_email( $email );
	}

	if ( ! $class_id || empty( $where ) ) {
		return null;
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'students' ) . ' WHERE class_id = %d AND batch_id = 0 AND (' . implode( ' OR ', $where ) . ') ORDER BY id DESC LIMIT 1',
			$params
		)
	);
}

/**
 * Returns a reusable student match for imports without merging records across classes.
 *
 * @param object|null $batch Batch context.
 * @param string      $name Student name.
 * @param string      $email Student email.
 * @param string      $phone Student phone.
 * @param int         $class_id Class ID.
 * @return object|null
 */
function cmp_find_reusable_import_student( $batch, $name = '', $email = '', $phone = '', $class_id = 0 ) {
	$batch    = $batch ? cmp_get_batch( (int) $batch->id ) : null;
	$class_id = $class_id ? absint( $class_id ) : ( $batch ? (int) $batch->class_id : 0 );

	if ( $batch ) {
		$student = cmp_find_student_in_batch_by_identity( (int) $batch->id, $name, $email, $phone );

		if ( $student ) {
			return $student;
		}
	}

	if ( $class_id ) {
		return cmp_find_unassigned_student_by_contact( $class_id, $phone, $email );
	}

	return null;
}

/**
 * Returns the mergeable student for a batch registration flow.
 *
 * Existing students may be reassigned within the same class, but registrations do
 * not merge across classes so older enrollments stay intact.
 *
 * @param object $batch Batch row.
 * @param string $phone Student phone.
 * @param string $email Student email.
 * @return object|null
 */
function cmp_find_mergeable_student_for_batch( $batch, $phone = '', $email = '' ) {
	$batch = $batch ? cmp_get_batch( (int) $batch->id ) : null;

	if ( ! $batch ) {
		return null;
	}

	$existing = cmp_find_student_in_batch_by_contact( (int) $batch->id, $phone, $email );

	if ( $existing ) {
		return $existing;
	}

	$existing = cmp_find_student_by_contact( $phone, $email );

	if ( ! $existing || (int) $existing->class_id !== (int) $batch->class_id ) {
		return null;
	}

	return $existing;
}

/**
 * Maps a registration method key to a human label.
 *
 * @param string $method Registration method.
 * @return string
 */
function cmp_get_registration_method_label( $method ) {
	$method = sanitize_key( $method );

	$labels = array(
		'temporary_link' => __( 'Temporary Link', 'class-manager-pro' ),
		'permanent_link' => __( 'Permanent Link', 'class-manager-pro' ),
		'admin_added'    => __( 'Admin Added', 'class-manager-pro' ),
		'admin_override'  => __( 'Admin Override', 'class-manager-pro' ),
		'csv_import'     => __( 'CSV Import', 'class-manager-pro' ),
		'razorpay_import'=> __( 'Razorpay Import', 'class-manager-pro' ),
		'manual'         => __( 'Manual Entry', 'class-manager-pro' ),
	);

	return isset( $labels[ $method ] ) ? $labels[ $method ] : ucwords( str_replace( array( '_', '-' ), ' ', $method ) );
}

/**
 * Maps a registration source key to a human label.
 *
 * @param string $source Registration source.
 * @return string
 */
function cmp_get_registration_source_label( $source ) {
	$source = sanitize_key( $source );

	$labels = array(
		'public_form'    => __( 'Public Form', 'class-manager-pro' ),
		'admin_form'     => __( 'Admin Form', 'class-manager-pro' ),
		'csv_import'     => __( 'CSV Import', 'class-manager-pro' ),
		'razorpay_import'=> __( 'Razorpay Import', 'class-manager-pro' ),
		'bulk_action'    => __( 'Bulk Action', 'class-manager-pro' ),
		'manual'         => __( 'Manual', 'class-manager-pro' ),
	);

	return isset( $labels[ $source ] ) ? $labels[ $source ] : ucwords( str_replace( array( '_', '-' ), ' ', $source ) );
}

/**
 * Returns whether a registration email is valid.
 *
 * @param string $email Email address.
 * @return bool
 */
function cmp_registration_email_is_valid( $email ) {
	$email = sanitize_email( (string) $email );

	return '' !== $email && is_email( $email );
}

/**
 * Returns the canonical lead-source labels.
 *
 * @return array
 */
function cmp_get_lead_source_labels() {
	return array(
		'Facebook' => __( 'Facebook', 'class-manager-pro' ),
		'Instagram' => __( 'Instagram', 'class-manager-pro' ),
		'WhatsApp' => __( 'WhatsApp', 'class-manager-pro' ),
		'Referral' => __( 'Referral', 'class-manager-pro' ),
		'Google' => __( 'Google', 'class-manager-pro' ),
		'Offline' => __( 'Offline', 'class-manager-pro' ),
		'YouTube' => __( 'YouTube', 'class-manager-pro' ),
		'Direct' => __( 'Direct', 'class-manager-pro' ),
		'Other' => __( 'Other', 'class-manager-pro' ),
	);
}

/**
 * Converts a lead source alias into a canonical label.
 *
 * @param string $source Lead source.
 * @return string
 */
function cmp_normalize_lead_source_name( $source ) {
	$source = trim( sanitize_text_field( (string) $source ) );

	if ( '' === $source ) {
		return '';
	}

	$map = array(
		'facebook'     => 'Facebook',
		'fb'           => 'Facebook',
		'meta'         => 'Facebook',
		'instagram'    => 'Instagram',
		'ig'           => 'Instagram',
		'whatsapp'     => 'WhatsApp',
		'whats app'    => 'WhatsApp',
		'wa'           => 'WhatsApp',
		'referral'     => 'Referral',
		'refer'        => 'Referral',
		'google'       => 'Google',
		'search'       => 'Google',
		'yt'           => 'YouTube',
		'youtube'      => 'YouTube',
		'offline'      => 'Offline',
		'walk in'      => 'Offline',
		'walk-in'      => 'Offline',
		'direct'       => 'Direct',
		'website'      => 'Direct',
		'other'        => 'Other',
	);

	$aliases = array( $source, strtolower( $source ) );

	if ( function_exists( 'remove_accents' ) ) {
		$aliases[] = remove_accents( $source );
	}

	if ( function_exists( 'iconv' ) ) {
		$aliases[] = @iconv( 'UTF-8', 'ASCII//TRANSLIT//IGNORE', $source ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	foreach ( $aliases as $alias ) {
		$key = strtolower( preg_replace( '/[^a-z0-9]+/', ' ', (string) $alias ) );
		$key = trim( preg_replace( '/\s+/', ' ', $key ) );

		if ( isset( $map[ $key ] ) ) {
			return $map[ $key ];
		}
	}

	return isset( $map[ strtolower( $source ) ] ) ? $map[ strtolower( $source ) ] : 'Other';
}

/**
 * Converts a city alias into a canonical display label without losing the original text.
 *
 * @param string $city City name.
 * @return array
 */
function cmp_normalize_city_name( $city ) {
	$original = trim( sanitize_text_field( (string) $city ) );

	if ( '' === $original || is_numeric( $original ) || preg_match( '/^0+(\.0+)?$/', $original ) || is_numeric( str_replace( array( ',', '₹', '$', ' ' ), '', $original ) ) ) {
		return array(
			'original'   => '',
			'normalized' => '',
		);
	}

	$aliases = array(
		'pandharpur'  => 'Pandharpur',
		'pandarpur'   => 'Pandharpur',
		'pandarapur'  => 'Pandharpur',
		'pandharpoor' => 'Pandharpur',
		'pandharpurr' => 'Pandharpur',
		'pandharpoor' => 'Pandharpur',
		'pandarpur'   => 'Pandharpur',
		'पंढरपूर'      => 'Pandharpur',
		'पंढरपुर'      => 'Pandharpur',
	);

	$variants = array(
		$original,
		strtolower( $original ),
	);

	if ( function_exists( 'remove_accents' ) ) {
		$variants[] = remove_accents( $original );
	}

	if ( function_exists( 'iconv' ) ) {
		$variants[] = @iconv( 'UTF-8', 'ASCII//TRANSLIT//IGNORE', $original ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$variants[] = cmp_transliterate_import_name( $original );
	$variants[] = str_replace( array( '-', '_', ' ' ), '', $original );

	/**
	 * Allow site owners to inject more city aliases without changing the plugin.
	 *
	 * @param array  $aliases   Canonical map of normalized keys to display names.
	 * @param string $original  Original city text.
	 */
	$aliases = apply_filters( 'cmp_city_aliases', $aliases, $original );

	foreach ( $variants as $variant ) {
		$key = strtolower( preg_replace( '/[^\p{L}\p{N}]+/u', '', (string) $variant ) );

		if ( isset( $aliases[ $key ] ) ) {
			return array(
				'original'   => $original,
				'normalized' => $aliases[ $key ],
			);
		}
	}

	return array(
		'original'   => $original,
		'normalized' => ucwords( strtolower( $original ) ),
	);
}

/**
 * Returns the payment collection rate for all current students.
 *
 * @return float
 */
function cmp_get_payment_collection_rate() {
	global $wpdb;

	$row = $wpdb->get_row(
		'SELECT
			COALESCE(SUM(total_fee), 0) AS total_fee,
			COALESCE(SUM(paid_fee), 0) AS paid_fee
		FROM ' . cmp_table( 'students' )
	);

	if ( ! $row || empty( $row->total_fee ) ) {
		return 0;
	}

	return round( ( (float) $row->paid_fee / (float) $row->total_fee ) * 100, 2 );
}

/**
 * Returns the overall attendance rate across all marked attendance rows.
 *
 * @return float
 */
function cmp_get_overall_attendance_rate() {
	global $wpdb;

	$row = $wpdb->get_row(
		'SELECT
			SUM(CASE WHEN status = \'present\' THEN 1 ELSE 0 END) AS present_count,
			COUNT(*) AS total_marked
		FROM ' . cmp_table( 'attendance' )
	);

	if ( ! $row || empty( $row->total_marked ) ) {
		return 0;
	}

	return round( ( (float) $row->present_count / (float) $row->total_marked ) * 100, 2 );
}

/**
 * Returns the overall completion rate for students.
 *
 * @return float
 */
function cmp_get_student_completion_rate() {
	global $wpdb;

	$total = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) );

	if ( $total <= 0 ) {
		return 0;
	}

	$completed = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE status = %s', 'completed' ) );

	return round( ( $completed / $total ) * 100, 2 );
}

/**
 * Returns the average number of students per batch.
 *
 * @return float
 */
function cmp_get_average_batch_size() {
	global $wpdb;

	$row = $wpdb->get_row(
		'SELECT COUNT(*) AS student_count, COUNT(DISTINCT batch_id) AS batch_count FROM ' . cmp_table( 'students' ) . ' WHERE batch_id > 0'
	);

	if ( ! $row || empty( $row->batch_count ) ) {
		return 0;
	}

	return round( (float) $row->student_count / (float) $row->batch_count, 2 );
}

/**
 * Returns the average revenue generated per batch.
 *
 * @return float
 */
function cmp_get_average_revenue_per_batch() {
	global $wpdb;

	$batch_count = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) );

	if ( $batch_count <= 0 ) {
		return 0;
	}

	$revenue = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' p WHERE p.is_deleted = 0' );
	$revenue += (float) $wpdb->get_var( 'SELECT COALESCE(SUM(manual_income), 0) FROM ' . cmp_table( 'batches' ) );

	return round( $revenue / $batch_count, 2 );
}

/**
 * Returns month-over-month admissions and revenue comparison.
 *
 * @return array
 */
function cmp_get_monthly_comparison_summary() {
	$current_month = current_time( 'Y-m-01 00:00:00' );
	$previous_month = gmdate( 'Y-m-01 00:00:00', strtotime( '-1 month', current_time( 'timestamp' ) ) );
	$comparison = array(
		'current'  => array( 'admissions' => 0, 'revenue' => 0, 'label' => wp_date( 'F Y' ) ),
		'previous' => array( 'admissions' => 0, 'revenue' => 0, 'label' => wp_date( 'F Y', strtotime( '-1 month', current_time( 'timestamp' ) ) ) ),
	);

	global $wpdb;

	$comparison['current']['admissions'] = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE created_at >= %s',
			$current_month
		)
	);
	$comparison['previous']['admissions'] = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE created_at >= %s AND created_at < %s',
			$previous_month,
			$current_month
		)
	);
	$comparison['current']['revenue'] = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' p WHERE p.is_deleted = 0 AND p.payment_date >= %s',
			$current_month
		)
	);
	$comparison['previous']['revenue'] = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' p WHERE p.is_deleted = 0 AND p.payment_date >= %s AND p.payment_date < %s',
			$previous_month,
			$current_month
		)
	);

	return $comparison;
}

/**
 * Returns year-over-year admissions and revenue comparison.
 *
 * @return array
 */
function cmp_get_yearly_comparison_summary() {
	$current_year = (int) wp_date( 'Y' );
	$previous_year = $current_year - 1;
	global $wpdb;

	$summary = array(
		'current'  => array( 'admissions' => 0, 'revenue' => 0, 'label' => (string) $current_year ),
		'previous' => array( 'admissions' => 0, 'revenue' => 0, 'label' => (string) $previous_year ),
	);

	$summary['current']['admissions'] = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE YEAR(created_at) = %d',
			$current_year
		)
	);
	$summary['previous']['admissions'] = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE YEAR(created_at) = %d',
			$previous_year
		)
	);
	$summary['current']['revenue'] = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' p WHERE p.is_deleted = 0 AND YEAR(p.payment_date) = %d',
			$current_year
		)
	);
	$summary['previous']['revenue'] = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' p WHERE p.is_deleted = 0 AND YEAR(p.payment_date) = %d',
			$previous_year
		)
	);

	return $summary;
}

/**
 * Returns top performing courses based on students, revenue, and completion.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_top_course_rows( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				c.id,
				c.name AS class_name,
				COALESCE(st.student_count, 0) AS student_count,
				COALESCE(st.completed_students, 0) AS completed_students,
				COALESCE(st.pending_amount, 0) AS pending_amount,
				COALESCE(bx.batch_count, 0) AS batch_count,
				COALESCE(pay.revenue, 0) AS revenue,
				CASE
					WHEN COALESCE(st.student_count, 0) > 0 THEN ROUND((COALESCE(st.completed_students, 0) / COALESCE(st.student_count, 0)) * 100, 2)
					ELSE 0
				END AS completion_rate
			FROM ' . cmp_table( 'classes' ) . ' c
			LEFT JOIN (
				SELECT class_id, COUNT(*) AS student_count, SUM(CASE WHEN status = %s THEN 1 ELSE 0 END) AS completed_students, SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_amount
				FROM ' . cmp_table( 'students' ) . '
				GROUP BY class_id
			) st ON st.class_id = c.id
			LEFT JOIN (
				SELECT class_id, COUNT(*) AS batch_count
				FROM ' . cmp_table( 'batches' ) . '
				GROUP BY class_id
			) bx ON bx.class_id = c.id
			LEFT JOIN (
				SELECT ' . cmp_payment_class_sql( 'p', 's' ) . ' AS class_id, SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS revenue
				FROM ' . cmp_table( 'payments' ) . ' p
				INNER JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
				WHERE p.is_deleted = 0
				GROUP BY class_id
			) pay ON pay.class_id = c.id
			WHERE COALESCE(st.student_count, 0) > 0 OR COALESCE(bx.batch_count, 0) > 0 OR COALESCE(pay.revenue, 0) > 0
			ORDER BY revenue DESC, student_count DESC, c.name ASC
			LIMIT %d',
			'completed',
			$limit
		)
	);
}

/**
 * Returns the most active teachers using batch ownership and student volume.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_most_active_teacher_rows( $limit = 10 ) {
	$limit = max( 1, absint( $limit ) );

	return cmp_get_teacher_report_rows( $limit );
}

/**
 * Returns a repeat-student breakdown by number of joined classes.
 *
 * @param array $rows Repeat student report rows.
 * @return array
 */
function cmp_get_repeat_student_level_breakdown( $rows ) {
	$breakdown = array(
		'2' => 0,
		'3' => 0,
		'4+' => 0,
	);

	foreach ( (array) $rows as $row ) {
		$level = isset( $row->enrollment_count ) ? (int) $row->enrollment_count : 0;

		if ( 2 === $level ) {
			++$breakdown['2'];
		} elseif ( 3 === $level ) {
			++$breakdown['3'];
		} elseif ( $level >= 4 ) {
			++$breakdown['4+'];
		}
	}

	return $breakdown;
}

/**
 * Builds a cached analytics payload used by the Reports screen.
 *
 * @return array
 */
function cmp_get_analytics_report_payload() {
	return cmp_get_cached_report_payload(
		'cmp_analytics_report_v33',
		static function () {
			$student_overview = cmp_get_student_overview_metrics();
			$lead_rows         = cmp_get_lead_source_report_rows();
			$repeat_report     = cmp_get_repeat_student_report( 12 );
			$repeat_breakdown  = isset( $repeat_report['summary']['repeat_level_breakdown'] ) ? $repeat_report['summary']['repeat_level_breakdown'] : array();
			$teacher_rows      = cmp_get_teacher_report_rows( 10 );
			$top_course_rows   = cmp_get_top_course_rows( 10 );
			$top_city_rows     = cmp_get_top_city_rows( 10 );
			$batch_occupancy   = cmp_get_batch_occupancy_rows( 10 );
			$monthly_comp      = cmp_get_monthly_comparison_summary();
			$yearly_comp       = cmp_get_yearly_comparison_summary();
			$data_quality      = cmp_get_data_quality_summary();

			return array(
				'metrics' => array(
					'total_students'            => (int) $student_overview['total_students'],
					'active_students'           => (int) $student_overview['active_students'],
					'completed_students'        => (int) $student_overview['completed_students'],
					'pending_fee'               => (float) $student_overview['pending_fee'],
					'payment_collection_rate'   => cmp_get_payment_collection_rate(),
					'overall_attendance_rate'   => cmp_get_overall_attendance_rate(),
					'student_completion_rate'   => cmp_get_student_completion_rate(),
					'average_batch_size'        => cmp_get_average_batch_size(),
					'average_revenue_per_batch' => cmp_get_average_revenue_per_batch(),
					'repeat_rate'               => isset( $repeat_report['summary']['repeat_rate'] ) ? (float) $repeat_report['summary']['repeat_rate'] : 0,
					'monthly_comparison'        => $monthly_comp,
					'yearly_comparison'         => $yearly_comp,
				),
				'charts' => array(
					'monthlyRevenue'      => cmp_get_monthly_revenue( 12 ),
					'monthlyAdmissions'   => cmp_get_monthly_admissions( 12 ),
					'studentGrowth'       => cmp_get_student_growth( 12 ),
					'registrationTrends'  => cmp_get_registration_trends( 12 ),
					'paymentTrends'       => cmp_get_monthly_payment_trends( 12 ),
					'leadSource'          => array(
						'labels' => array_values( array_map( static function ( $row ) { return $row['lead_source']; }, $lead_rows ) ),
						'values' => array_values( array_map( static function ( $row ) { return (int) $row['student_count']; }, $lead_rows ) ),
					),
					'repeatStudents'      => array(
						'labels' => array( '2nd Class', '3rd Class', '4th+' ),
						'values' => array(
							isset( $repeat_breakdown['2'] ) ? (int) $repeat_breakdown['2'] : 0,
							isset( $repeat_breakdown['3'] ) ? (int) $repeat_breakdown['3'] : 0,
							isset( $repeat_breakdown['4+'] ) ? (int) $repeat_breakdown['4+'] : 0,
						),
					),
				),
				'tables' => array(
					'batch_occupancy'   => $batch_occupancy,
					'top_courses'       => $top_course_rows,
					'top_cities'        => $top_city_rows,
					'lead_sources'      => $lead_rows,
					'repeat_students'   => $repeat_report['rows'],
					'teacher_performance' => $teacher_rows,
					'data_quality'      => $data_quality,
				),
			);
		},
		300
	);
}

/**
 * Returns a cached report payload or regenerates it.
 *
 * @param string   $cache_key Cache key.
 * @param callable $generator Generator callback.
 * @param int      $ttl Cache TTL.
 * @return mixed
 */
function cmp_get_cached_report_payload( $cache_key, $generator, $ttl = 300 ) {
	$cache_key = sanitize_key( $cache_key );
	$cached    = wp_cache_get( $cache_key, 'class-manager-pro' );

	if ( false !== $cached ) {
		return $cached;
	}

	$transient = get_transient( $cache_key );
	if ( false !== $transient ) {
		wp_cache_set( $cache_key, $transient, 'class-manager-pro', max( 30, absint( $ttl ) ) );
		return $transient;
	}

	$value = is_callable( $generator ) ? call_user_func( $generator ) : null;
	wp_cache_set( $cache_key, $value, 'class-manager-pro', max( 30, absint( $ttl ) ) );
	set_transient( $cache_key, $value, max( 30, absint( $ttl ) ) );

	return $value;
}

/**
 * Flushes transient and memory caches for dashboard and reports.
 */
function cmp_flush_dashboard_cache() {
	foreach ( array( 'today', 'week', 'month' ) as $range ) {
		delete_transient( 'cmp_dash_snapshot_' . $range );
		wp_cache_delete( 'cmp_dash_snapshot_' . $range, 'class-manager-pro' );
	}
	foreach ( array(
		'cmp_analytics_report_v33',
		'cmp_analytics_extra_v1',
		'cmp_student_overview_metrics',
		'cmp_batches_with_metrics',
		'cmp_batch_overview_metrics',
		'cmp_dash_extra_v1',
		'cmp_crm_summary_counts',
		'cmp_tutor_instructors_v1',
	) as $cache_key ) {
		delete_transient( $cache_key );
		wp_cache_delete( $cache_key, 'class-manager-pro' );
	}
	update_option( 'cmp_cache_epoch', (string) time(), true );
}

/**
 * Returns admissions grouped by month.
 *
 * @param int $months Months to include.
 * @return array
 */
function cmp_get_monthly_admissions( $months = 12 ) {
	global $wpdb;

	$months = max( 1, absint( $months ) );
	$now    = current_time( 'timestamp' );
	$start  = gmdate( 'Y-m-01 00:00:00', strtotime( '-' . ( $months - 1 ) . ' months', $now ) );
	$rows   = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT DATE_FORMAT(created_at, '%%Y-%%m') AS month_key, COUNT(*) AS total
			FROM " . cmp_table( 'students' ) . ' WHERE created_at >= %s GROUP BY month_key',
			$start
		),
		OBJECT_K
	);

	$labels = array();
	$values = array();

	for ( $i = $months - 1; $i >= 0; --$i ) {
		$timestamp = strtotime( '-' . $i . ' months', $now );
		$key       = gmdate( 'Y-m', $timestamp );
		$labels[]  = gmdate( 'M Y', $timestamp );
		$values[]  = isset( $rows[ $key ] ) ? (int) $rows[ $key ]->total : 0;
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Returns payment trend data grouped by month.
 *
 * @param int $months Months to include.
 * @return array
 */
function cmp_get_monthly_payment_trends( $months = 12 ) {
	return cmp_get_monthly_revenue( $months );
}

/**
 * Stores a registration event in the activity log.
 *
 * @param object|int $student Student row or student ID.
 * @param object|int $batch Batch row or batch ID.
 * @param string     $method Registration method.
 * @param string     $source Registration source.
 * @param string     $status Registration status.
 * @param array      $context Additional context.
 * @return int|WP_Error|null
 */
function cmp_record_registration_history( $student, $batch, $method, $source = '', $status = 'successful', $context = array() ) {
	$student = is_object( $student ) ? $student : cmp_get_student( absint( $student ) );
	$batch   = is_object( $batch ) ? $batch : cmp_get_batch( absint( $batch ) );

	if ( ! $student || ! $batch ) {
		return null;
	}

	$method_label = cmp_get_registration_method_label( $method );
	$source_label = '' !== trim( (string) $source ) ? cmp_get_registration_source_label( $source ) : '';
	$message      = sprintf(
		/* translators: 1: student name 2: method label 3: batch name */
		__( 'Student "%1$s" registered via %2$s for batch "%3$s".', 'class-manager-pro' ),
		sanitize_text_field( $student->name ),
		$method_label,
		sanitize_text_field( $batch->batch_name )
	);

	$history_context = array_merge(
		array(
			'registration_method' => sanitize_key( $method ),
			'registration_source' => sanitize_key( $source ),
			'registration_status' => sanitize_key( $status ),
			'method_label'        => $method_label,
			'source_label'        => $source_label,
			'lead_source'         => isset( $student->lead_source ) ? cmp_normalize_lead_source_name( $student->lead_source ) : '',
			'city_original'       => isset( $student->city_original ) ? sanitize_text_field( $student->city_original ) : '',
			'city_normalized'     => isset( $student->city_normalized ) ? sanitize_text_field( $student->city_normalized ) : '',
		),
		is_array( $context ) ? $context : array()
	);

	return cmp_log_activity(
		array(
			'student_id' => (int) $student->id,
			'batch_id'   => (int) $batch->id,
			'class_id'   => (int) $batch->class_id,
			'action'     => 'registration_recorded',
			'message'    => $message,
			'context'    => $history_context,
		)
	);
}

/**
 * Builds a registration email body for one student.
 *
 * @param object $student Student row.
 * @param object $batch Batch row.
 * @param array  $context Extra context.
 * @return string
 */
function cmp_build_registration_student_message( $student, $batch, $context = array() ) {
	$defaults = cmp_get_default_message_templates();
	$student  = cmp_get_student( (int) $student->id );

	if ( ! $student ) {
		return '';
	}

	$student->class_name = $batch && ! empty( $batch->class_name ) ? $batch->class_name : $student->class_name;
	$student->batch_name = $batch && ! empty( $batch->batch_name ) ? $batch->batch_name : $student->batch_name;
	$student->fee_due_date = $batch && ! empty( $batch->fee_due_date ) ? $batch->fee_due_date : $student->fee_due_date;
	$student->razorpay_link = $batch && ! empty( $batch->razorpay_link ) ? $batch->razorpay_link : $student->razorpay_link;

	$welcome_template = (string) get_option( 'cmp_message_template_welcome', $defaults['welcome_message'] );
	$course_template  = (string) get_option( 'cmp_message_template_course_info', $defaults['course_info'] );
	$teacher_label    = $batch && ! empty( $batch->teacher_user_id ) ? cmp_get_teacher_label( (int) $batch->teacher_user_id ) : '';
	$support_email    = sanitize_email( (string) get_option( 'admin_email', get_bloginfo( 'admin_email' ) ) );
	$method_label     = cmp_get_registration_method_label( cmp_field( $context, 'registration_method', 'manual' ) );

	$parts = array(
		cmp_render_student_template( $welcome_template, $student ),
		cmp_render_student_template( $course_template, $student ),
		sprintf(
			/* translators: %s: registration method label */
			__( 'Registration Method: %s', 'class-manager-pro' ),
			$method_label
		),
		sprintf(
			/* translators: %s: teacher label */
			__( 'Teacher: %s', 'class-manager-pro' ),
			$teacher_label ? $teacher_label : __( 'Not assigned yet', 'class-manager-pro' )
		),
		sprintf(
			/* translators: %s: support email */
			__( 'Support Contact: %s', 'class-manager-pro' ),
			$support_email ? $support_email : get_bloginfo( 'name' )
		),
		__( 'Next steps: keep this message for your records, and follow the instructions shared by the admin team.', 'class-manager-pro' ),
	);

	return trim( implode( "\n\n", array_filter( array_map( 'trim', $parts ) ) ) );
}

/**
 * Sends registration notifications to student, admin, and teacher.
 *
 * @param object $student Student row.
 * @param object $batch Batch row.
 * @param array  $context Extra context.
 * @return array
 */
function cmp_send_registration_notifications( $student, $batch, $context = array() ) {
	$student = is_object( $student ) ? cmp_get_student( (int) $student->id ) : cmp_get_student( absint( $student ) );
	$batch   = is_object( $batch ) ? cmp_get_batch( (int) $batch->id ) : cmp_get_batch( absint( $batch ) );

	$summary = array(
		'student' => false,
		'admin'   => false,
		'teacher' => false,
	);

	if ( ! $student || ! $batch ) {
		return $summary;
	}

	$student_body = cmp_build_registration_student_message( $student, $batch, $context );
	$student_subject = sprintf(
		/* translators: 1: batch name 2: class name */
		__( 'Welcome to %1$s - %2$s', 'class-manager-pro' ),
		$batch->batch_name,
		$batch->class_name
	);

	if ( ! empty( $student->email ) && '' !== trim( $student_body ) ) {
		$result = cmp_send_generic_notification_message(
			$student,
			'email',
			$student_subject,
			$student_body,
			array(
				'email_format' => 'html',
				'action'       => 'registration_student_notification',
			)
		);

		$summary['student'] = ! empty( $result['success'] );
	}

	$notify_admin = (bool) get_option( 'cmp_notify_admin_on_admission', 0 );
	$admin_email  = sanitize_email( (string) get_option( 'cmp_digest_recipient_email', get_option( 'admin_email', get_bloginfo( 'admin_email' ) ) ) );

	// Always record in-app activity so the site provides full info on the dashboard without inbox spam
	cmp_log_admin_activity(
		'student_admission',
		sprintf( __( 'New admission: %1$s in %2$s (%3$s)', 'class-manager-pro' ), $student->name, $batch->batch_name, $batch->class_name ),
		array(
			'student_id' => (int) $student->id,
			'batch_id'   => (int) $batch->id,
			'class_id'   => (int) $batch->class_id,
		)
	);

	// Direct WhatsApp Welcome message via API if configured
	if ( function_exists( 'cmp_maybe_send_direct_whatsapp_welcome' ) ) {
		cmp_maybe_send_direct_whatsapp_welcome( $student, $batch );
	}

	if ( $notify_admin && '' !== $admin_email ) {
		$admin_recipient = (object) array(
			'email'      => $admin_email,
			'name'       => get_bloginfo( 'name' ),
			'phone'      => '',
			'class_name' => $batch->class_name,
			'batch_name' => $batch->batch_name,
		);
		$admin_body = sprintf(
			"%s\n\n%s\n%s\n%s\n%s",
			sprintf( __( 'New admission received for %1$s.', 'class-manager-pro' ), $batch->batch_name ),
			sprintf( __( 'Student: %1$s', 'class-manager-pro' ), $student->name ),
			sprintf( __( 'Contact: %1$s %2$s', 'class-manager-pro' ), $student->phone, $student->email ? '(' . $student->email . ')' : '' ),
			sprintf( __( 'Method: %1$s', 'class-manager-pro' ), cmp_get_registration_method_label( cmp_field( $context, 'registration_method', 'manual' ) ) ),
			sprintf( __( 'Teacher: %1$s', 'class-manager-pro' ), cmp_get_teacher_label( (int) $batch->teacher_user_id ) )
		);
		$result = cmp_send_generic_notification_message(
			$admin_recipient,
			'email',
			sprintf(
				/* translators: %s: student name */
				__( 'New Admission: %s', 'class-manager-pro' ),
				$student->name
			),
			$admin_body,
			array( 'email_format' => 'html', 'action' => 'registration_admin_notification' )
		);

		$summary['admin'] = ! empty( $result['success'] );
	}

	$notify_teacher = (bool) get_option( 'cmp_notify_teacher_on_admission', 0 );

	if ( $notify_teacher && ! empty( $batch->teacher_user_id ) ) {
		$teacher = get_user_by( 'id', (int) $batch->teacher_user_id );

		if ( $teacher && ! empty( $teacher->user_email ) ) {
			$teacher_recipient = (object) array(
				'email'      => $teacher->user_email,
				'name'       => $teacher->display_name,
				'phone'      => '',
				'class_name' => $batch->class_name,
				'batch_name' => $batch->batch_name,
			);
			$teacher_body = sprintf(
				"%s\n\n%s\n%s\n%s",
				sprintf( __( 'A new student joined %1$s.', 'class-manager-pro' ), $batch->batch_name ),
				sprintf( __( 'Student: %1$s', 'class-manager-pro' ), $student->name ),
				sprintf( __( 'Contact: %1$s %2$s', 'class-manager-pro' ), $student->phone, $student->email ? '(' . $student->email . ')' : '' ),
				sprintf( __( 'Registration method: %1$s', 'class-manager-pro' ), cmp_get_registration_method_label( cmp_field( $context, 'registration_method', 'manual' ) ) )
			);
			$result = cmp_send_generic_notification_message(
				$teacher_recipient,
				'email',
				sprintf(
					/* translators: %s: batch name */
					__( 'New Student Joined: %s', 'class-manager-pro' ),
					$batch->batch_name
				),
				$teacher_body,
				array( 'email_format' => 'html', 'action' => 'registration_teacher_notification' )
			);

			$summary['teacher'] = ! empty( $result['success'] );
		}
	}

	return $summary;
}

/**
 * Checks whether two person names refer to the same individual or distinctly different people.
 *
 * @param string $name1 First name.
 * @param string $name2 Second name.
 * @return bool
 */
function cmp_is_same_person_name( $name1, $name2 ) {
	$n1 = trim( strtolower( (string) $name1 ) );
	$n2 = trim( strtolower( (string) $name2 ) );

	if ( '' === $n1 || '' === $n2 ) {
		return true;
	}

	if ( $n1 === $n2 ) {
		return true;
	}

	// Substring match: e.g. "Shruti Omble" vs "Shruti Vijay Omble"
	if ( false !== strpos( $n1, $n2 ) || false !== strpos( $n2, $n1 ) ) {
		return true;
	}

	$words1 = array_values( array_filter( preg_split( '/[\s\-_,\/]+/', $n1 ) ) );
	$words2 = array_values( array_filter( preg_split( '/[\s\-_,\/]+/', $n2 ) ) );

	if ( empty( $words1 ) || empty( $words2 ) ) {
		return true;
	}

	$last1 = end( $words1 );
	$last2 = end( $words2 );

	if ( strlen( $last1 ) >= 3 && strlen( $last2 ) >= 3 && $last1 !== $last2 ) {
		return false;
	}

	$first1 = reset( $words1 );
	$first2 = reset( $words2 );

	if ( strlen( $first1 ) >= 3 && strlen( $first2 ) >= 3 && $first1 !== $first2 ) {
		return false;
	}

	return true;
}

/**
 * Centralizes student registration into a batch.
 *
 * @param object $batch Batch row.
 * @param array  $data Submission data.
 * @param array  $options Extra options.
 * @return int|WP_Error
 */
function cmp_process_batch_registration( $batch, $data, $options = array() ) {
	$batch = $batch ? cmp_get_batch( (int) $batch->id ) : null;

	if ( ! $batch ) {
		return new WP_Error( 'cmp_invalid_batch', __( 'Batch not found.', 'class-manager-pro' ) );
	}

	$defaults = array(
		'registration_method'   => 'manual',
		'registration_source'   => 'manual',
		'allow_capacity_override'=> false,
		'send_notifications'    => true,
		'status'                => 'active',
		'total_fee'             => null,
		'paid_fee'              => 0,
		'notes_prefix'          => '',
		'lead_source'           => '',
	);
	$options = wp_parse_args( is_array( $options ) ? $options : array(), $defaults );

	$name  = sanitize_text_field( cmp_field( $data, 'name' ) );
	$phone = sanitize_text_field( cmp_field( $data, 'phone' ) );
	$email = sanitize_email( cmp_field( $data, 'email' ) );
	$city_raw = sanitize_text_field( cmp_field( $data, 'city_original', cmp_field( $data, 'city', '' ) ) );
	$city_data = cmp_normalize_city_name( $city_raw );
	$notes = sanitize_textarea_field( cmp_field( $data, 'notes' ) );
	$utr_number = sanitize_text_field( cmp_field( $data, 'utr_number', cmp_field( $data, 'utr', '' ) ) );
	if ( '' !== $utr_number ) {
		$submit_time = current_time( 'mysql' );
		$notes = cmp_append_note( $notes, '[TEMP_LINK_UTR:' . $utr_number . '] [SUBMIT_TIME:' . $submit_time . '] Payment UTR: ' . $utr_number );
	}
	$source_fallbacks = array(
		'public_form'    => 'Direct',
		'admin_form'     => 'Offline',
		'csv_import'     => 'Other',
		'razorpay_import'=> 'Other',
		'razorpay_webhook'=> 'Other',
		'manual'         => 'Offline',
		'bulk_action'    => 'Offline',
	);
	$lead_source = cmp_normalize_lead_source_name(
		cmp_field( $data, 'lead_source', cmp_field( $options, 'lead_source', cmp_field( $source_fallbacks, cmp_field( $options, 'registration_source', 'manual' ), 'Other' ) ) )
	);
	if ( '' === $lead_source ) {
		$lead_source = cmp_normalize_lead_source_name( cmp_field( $source_fallbacks, cmp_field( $options, 'registration_source', 'manual' ), 'Other' ) );
	}

	if ( ! cmp_registration_email_is_valid( $email ) ) {
		return new WP_Error( 'cmp_registration_email_required', __( 'A valid email address is required for registration.', 'class-manager-pro' ) );
	}

	if ( '' === $name || '' === $phone ) {
		return new WP_Error( 'cmp_public_student_invalid', __( 'Name and phone are required.', 'class-manager-pro' ) );
	}

	$existing = cmp_find_mergeable_student_for_batch( $batch, $phone, $email );
	if ( $existing && ! empty( $existing->name ) && '' !== $name && ! cmp_is_same_person_name( $existing->name, $name ) ) {
		// Distinct person using the same contact details (e.g. relatives/friends):
		// Do NOT merge or combine names! Create a distinct individual student record for each student.
		$existing = null;
	}

	// Never steal/overwrite an already-enrolled student from a different active batch when registering into a new batch.
	if ( $existing && (int) $existing->batch_id > 0 && (int) $existing->batch_id !== (int) $batch->id ) {
		$existing = null;
	}

	// In import mode (Razorpay or CSV), if the existing student in this batch already has a payment recorded:
	if ( $existing && in_array( cmp_field( $options, 'registration_method' ), array( 'razorpay_import', 'csv_import' ), true ) ) {
		global $wpdb;
		$has_prior_pmt = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM " . cmp_table( 'payments' ) . " WHERE student_id = %d AND batch_id = %d AND is_deleted = 0",
				(int) $existing->id,
				(int) $batch->id
			)
		);
		if ( $has_prior_pmt > 0 ) {
			// This payment represents another distinct seat/admission: create a distinct student row!
			$existing = null;
		}
	}
	$existing_id = $existing ? (int) $existing->id : 0;
	$capacity_exclude_id = $existing && (int) $existing->batch_id === (int) $batch->id ? $existing_id : 0;

	if ( empty( $options['allow_capacity_override'] ) ) {
		$capacity = cmp_validate_batch_capacity( (int) $batch->id, $capacity_exclude_id );

		if ( is_wp_error( $capacity ) ) {
			return $capacity;
		}
	}

	$notes = cmp_append_note( $notes, sanitize_text_field( cmp_field( $options, 'notes_prefix', '' ) ) );

	if ( $existing ) {
		$update_result = cmp_update_student(
			$existing_id,
			array(
				'name'      => $name,
				'phone'     => $phone,
				'email'     => $email,
				'class_id'  => (int) $batch->class_id,
				'batch_id'  => (int) $batch->id,
				'total_fee' => null !== $options['total_fee'] ? max( (float) cmp_money_value( $options['total_fee'] ), (float) $existing->total_fee ) : ( (float) $existing->total_fee > 0 ? (float) $existing->total_fee : cmp_get_batch_effective_fee( $batch ) ),
				'paid_fee'  => null !== $options['paid_fee'] ? cmp_money_value( $options['paid_fee'] ) : ( $existing ? (float) $existing->paid_fee : 0 ),
				'status'    => cmp_clean_enum( cmp_field( $options, 'status', 'active' ), cmp_student_statuses(), 'active' ),
				'notes'     => cmp_append_note( $existing->notes, $notes ),
				'capacity_override' => ! empty( $options['allow_capacity_override'] ) ? 1 : 0,
				'lead_source' => '' !== $lead_source ? $lead_source : ( $existing && isset( $existing->lead_source ) ? $existing->lead_source : '' ),
				'city_original' => '' !== $city_data['original'] ? $city_data['original'] : ( $existing && isset( $existing->city_original ) ? $existing->city_original : '' ),
				'city_normalized' => '' !== $city_data['normalized'] ? $city_data['normalized'] : ( $existing && isset( $existing->city_normalized ) ? $existing->city_normalized : '' ),
			)
		);

		if ( is_wp_error( $update_result ) ) {
			return $update_result;
		}

		$student = cmp_get_student( $existing_id );
	} else {
		$student_id = cmp_insert_student(
			array(
				'name'      => $name,
				'phone'     => $phone,
				'email'     => $email,
				'class_id'  => (int) $batch->class_id,
				'batch_id'  => (int) $batch->id,
				'total_fee' => null !== $options['total_fee'] ? cmp_money_value( $options['total_fee'] ) : cmp_get_batch_effective_fee( $batch ),
				'paid_fee'  => null !== $options['paid_fee'] ? cmp_money_value( $options['paid_fee'] ) : 0,
				'status'    => cmp_clean_enum( cmp_field( $options, 'status', 'active' ), cmp_student_statuses(), 'active' ),
				'notes'     => $notes,
				'capacity_override' => ! empty( $options['allow_capacity_override'] ) ? 1 : 0,
				'lead_source' => '' !== $lead_source ? $lead_source : '',
				'city_original' => $city_data['original'],
				'city_normalized' => $city_data['normalized'],
			)
		);

		if ( is_wp_error( $student_id ) ) {
			return $student_id;
		}

		$student = cmp_get_student( (int) $student_id );
	}

	if ( ! $student ) {
		return new WP_Error( 'cmp_invalid_student', __( 'The student record could not be loaded.', 'class-manager-pro' ) );
	}

	cmp_record_registration_history(
		$student,
		$batch,
		cmp_field( $options, 'registration_method', 'manual' ),
		cmp_field( $options, 'registration_source', 'manual' ),
		'successful',
		array(
			'allow_capacity_override' => ! empty( $options['allow_capacity_override'] ),
			'existing_student_id'     => $existing_id,
			'student_email'           => $student->email,
			'student_phone'           => $student->phone,
		)
	);

	if ( ! empty( $options['send_notifications'] ) ) {
		cmp_send_registration_notifications(
			$student,
			$batch,
			array(
				'registration_method' => cmp_field( $options, 'registration_method', 'manual' ),
				'registration_source' => cmp_field( $options, 'registration_source', 'manual' ),
			)
		);
	}

	do_action(
		'cmp_student_registered',
		$student,
		$batch,
		$options,
		$data
	);

	if ( ! empty( $batch->intake_limit ) && cmp_get_batch_student_count( (int) $batch->id ) >= (int) $batch->intake_limit ) {
		cmp_close_batch_registration_link( (int) $batch->id );
	}

	return (int) $student->id;
}

/**
 * Appends a line of note text to existing notes.
 *
 * @param string $existing Existing notes.
 * @param string $line Line to append.
 * @return string
 */
function cmp_append_note( $existing, $line ) {
	$existing = trim( (string) $existing );
	$line     = trim( (string) $line );

	if ( '' === $line ) {
		return $existing;
	}

	return '' === $existing ? $line : $existing . "\n" . $line;
}

/**
 * Stores a short-lived intake map for webhook matching after public submissions.
 *
 * @param string $phone Phone number.
 * @param string $email Email address.
 * @param int    $student_id Student ID.
 * @param int    $batch_id Batch ID.
 */
function cmp_store_recent_intake_match( $phone, $email, $student_id, $batch_id ) {
	$data = array(
		'student_id' => (int) $student_id,
		'batch_id'   => (int) $batch_id,
	);

	$email = strtolower( trim( (string) $email ) );

	foreach ( cmp_phone_match_keys( $phone ) as $phone_key ) {
		set_transient( 'cmp_intake_phone_' . md5( $phone_key ), $data, DAY_IN_SECONDS * 2 );
	}

	if ( '' !== $email ) {
		set_transient( 'cmp_intake_email_' . md5( $email ), $data, DAY_IN_SECONDS * 2 );
	}
}

/**
 * Returns the most recent temporary intake mapping for a contact.
 *
 * @param string $phone Phone number.
 * @param string $email Email address.
 * @return array|null
 */
function cmp_get_recent_intake_match( $phone, $email ) {
	$email = strtolower( trim( (string) $email ) );

	foreach ( cmp_phone_match_keys( $phone ) as $phone_key ) {
		$data = get_transient( 'cmp_intake_phone_' . md5( $phone_key ) );

		if ( is_array( $data ) ) {
			return $data;
		}
	}

	if ( '' !== $email ) {
		$data = get_transient( 'cmp_intake_email_' . md5( $email ) );

		if ( is_array( $data ) ) {
			return $data;
		}
	}

	return null;
}

/**
 * Creates or updates a student inside a batch from the public intake form.
 *
 * @param object $batch Batch row.
 * @param array  $data Form data.
 * @return int|WP_Error
 */
function cmp_register_public_student_for_batch( $batch, $data ) {
	$notice_token = sanitize_text_field( cmp_field( $data, 'notice_token', ! empty( $batch->public_token ) ? $batch->public_token : '' ) );
	$access_type  = sanitize_key( cmp_field( $data, 'access_type', 'permanent' ) );
	$result       = cmp_process_batch_registration(
		$batch,
		$data,
		array(
			'registration_method' => 'temp' === $access_type ? 'temporary_link' : 'permanent_link',
			'registration_source' => 'public_form',
			'send_notifications'  => true,
			'notes_prefix'        => 'temp' === $access_type
				? __( 'Submitted through a temporary batch registration link.', 'class-manager-pro' )
				: __( 'Submitted through batch student form.', 'class-manager-pro' ),
		)
	);

	if ( ! is_wp_error( $result ) ) {
		$student = cmp_get_student( (int) $result );

		if ( function_exists( 'cmp_store_public_duplicate_warning' ) && '' !== $notice_token && $student ) {
			cmp_store_public_duplicate_warning( $notice_token, __( 'Student already exists. Existing record was updated.', 'class-manager-pro' ) );
		}

		if ( $student ) {
			cmp_store_recent_intake_match( $student->phone, $student->email, (int) $student->id, (int) $batch->id );
		}
	}

	return $result;
}

/**
 * Checks if a student has a pending UTR awaiting admin verification.
 *
 * @param object $student Student record.
 * @return array|null Returns array with 'utr' and 'submitted_at', or null.
 */
function cmp_get_student_pending_utr( $student ) {
	if ( ! $student || empty( $student->notes ) ) {
		return null;
	}

	// If already approved and no remaining pending UTR tag:
	if ( false !== strpos( (string) $student->notes, '[APPROVED_UTR:' ) && false === strpos( (string) $student->notes, '[TEMP_LINK_UTR:' ) ) {
		return null;
	}

	// If fully paid with positive payment:
	if ( (float) $student->paid_fee > 0 && (float) $student->paid_fee >= (float) $student->total_fee ) {
		return null;
	}

	if ( preg_match( '/\[TEMP_LINK_UTR:\s*([^\]]+)\]/', $student->notes, $matches ) ) {
		$utr = trim( $matches[1] );
		$submitted_at = '';
		if ( preg_match( '/\[SUBMIT_TIME:\s*([^\]]+)\]/', $student->notes, $t_matches ) ) {
			$submitted_at = trim( $t_matches[1] );
		}
		if ( '' === $submitted_at ) {
			$submitted_at = ! empty( $student->created_at ) ? $student->created_at : current_time( 'mysql' );
		}
		return array(
			'utr'          => $utr,
			'submitted_at' => $submitted_at,
		);
	}

	if ( false === strpos( (string) $student->notes, '[APPROVED_UTR:' ) && preg_match( '/(?:Payment UTR|UTR|Transaction No)[:\s]+([A-Za-z0-9_-]{4,})/i', $student->notes, $matches ) ) {
		return array(
			'utr'          => trim( $matches[1] ),
			'submitted_at' => ! empty( $student->created_at ) ? $student->created_at : current_time( 'mysql' ),
		);
	}

	return null;
}

/**
 * Handles admin action to approve a student's temporary link UTR admission.
 */
function cmp_handle_approve_temp_admission_utr() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	$batch_id   = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	check_admin_referer( 'cmp_approve_utr_' . $student_id );

	$return_url  = ! empty( $_POST['return_url'] ) ? esc_url_raw( wp_unslash( $_POST['return_url'] ) ) : '';
	$return_page = sanitize_key( cmp_field( $_POST, 'return_page', $batch_id ? 'cmp-batches' : 'cmp-students' ) );

	$student = cmp_get_student( $student_id );
	if ( ! $student ) {
		if ( ! empty( $return_url ) && wp_validate_redirect( $return_url ) ) {
			wp_safe_redirect( add_query_arg( array( 'cmp_notice' => rawurlencode( __( 'Student record not found.', 'class-manager-pro' ) ), 'cmp_notice_type' => 'error' ), $return_url ) );
			exit;
		}
		cmp_redirect( $return_page, __( 'Student record not found.', 'class-manager-pro' ), 'error', $batch_id ? array( 'action' => 'view', 'id' => $batch_id ) : array() );
	}

	global $wpdb;

	// Ensure student has valid batch and class context
	if ( ! $student->batch_id && $batch_id ) {
		$target_batch = cmp_get_batch( $batch_id );
		if ( $target_batch ) {
			$wpdb->update(
				cmp_table( 'students' ),
				array(
					'batch_id' => $batch_id,
					'class_id' => (int) $target_batch->class_id,
				),
				array( 'id' => $student_id ),
				array( '%d', '%d' ),
				array( '%d' )
			);
			$student = cmp_get_student( $student_id );
		}
	}

	$batch              = cmp_get_batch( (int) $student->batch_id ? (int) $student->batch_id : $batch_id );
	$effective_batch_id = $batch ? (int) $batch->id : (int) $student->batch_id;
	$effective_class_id = $batch ? (int) $batch->class_id : (int) $student->class_id;

	$pending_utr  = cmp_get_student_pending_utr( $student );
	$utr          = $pending_utr ? trim( $pending_utr['utr'] ) : trim( sanitize_text_field( cmp_field( $_POST, 'utr_number', '' ) ) );

	// If UTR is completely empty, generate a fallback transaction reference so payment can record cleanly
	if ( '' === $utr ) {
		$utr = 'UTR_' . strtoupper( substr( md5( $student_id . '_' . time() ), 0, 10 ) );
	}

	$payment_date = $pending_utr && ! empty( $pending_utr['submitted_at'] ) ? $pending_utr['submitted_at'] : ( ! empty( $student->created_at ) ? $student->created_at : current_time( 'mysql' ) );

	// Compute amount
	$amount = max( 0.0, (float) $student->total_fee - (float) $student->paid_fee );
	if ( $amount <= 0 ) {
		$amount = (float) $student->total_fee;
	}
	if ( $amount <= 0 && $batch ) {
		$amount = (float) cmp_get_batch_effective_fee( $batch );
	}
	if ( $amount <= 0 ) {
		$amount = 100.0;
	}

	// Update student total_fee if it was 0
	if ( (float) $student->total_fee <= 0 ) {
		$wpdb->update(
			cmp_table( 'students' ),
			array( 'total_fee' => $amount ),
			array( 'id' => $student_id ),
			array( '%f' ),
			array( '%d' )
		);
		$student->total_fee = $amount;
	}

	// Check if a payment with this transaction_id already exists for this student
	$existing_payment = $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'payments' ) . ' WHERE student_id = %d AND ( transaction_id = %s OR transaction_id = %s ) LIMIT 1',
			$student_id,
			$utr,
			$pending_utr ? $pending_utr['utr'] : $utr
		)
	);

	if ( ! $existing_payment ) {
		// Insert completed payment record via UPI with transaction_id = UTR
		$payment_result = cmp_insert_payment(
			array(
				'student_id'        => (int) $student->id,
				'class_id'          => $effective_class_id,
				'batch_id'          => $effective_batch_id,
				'amount'            => $amount,
				'payment_mode'      => 'upi',
				'transaction_id'    => $utr,
				'payment_date'      => $payment_date,
				'allow_overpayment' => 1,
				'status'            => 'completed',
				'notes'             => sprintf( __( 'Approved admission from temporary link. UTR: %s', 'class-manager-pro' ), $utr ),
			)
		);

		if ( is_wp_error( $payment_result ) ) {
			// If duplicate payment error, check if another transaction exists and append a suffix
			if ( 'cmp_duplicate_payment' === $payment_result->get_error_code() ) {
				$unique_utr     = $utr . '_' . $student_id;
				$payment_result = cmp_insert_payment(
					array(
						'student_id'        => (int) $student->id,
						'class_id'          => $effective_class_id,
						'batch_id'          => $effective_batch_id,
						'amount'            => $amount,
						'payment_mode'      => 'upi',
						'transaction_id'    => $unique_utr,
						'payment_date'      => $payment_date,
						'allow_overpayment' => 1,
						'status'            => 'completed',
						'notes'             => sprintf( __( 'Approved admission from temporary link. UTR: %s', 'class-manager-pro' ), $utr ),
					)
				);
			}
		}

		if ( is_wp_error( $payment_result ) ) {
			// Direct DB insert fallback to guarantee payment record is never dropped
			$wpdb->insert(
				cmp_table( 'payments' ),
				array(
					'student_id'      => (int) $student->id,
					'class_id'        => $effective_class_id,
					'batch_id'        => $effective_batch_id,
					'amount'          => $amount,
					'original_amount' => $amount,
					'charge_amount'   => 0,
					'final_amount'    => $amount,
					'payment_mode'    => 'upi',
					'transaction_id'  => $utr . '_' . time(),
					'payment_date'    => $payment_date,
					'is_deleted'      => 0,
					'created_at'      => cmp_current_datetime(),
				),
				array( '%d', '%d', '%d', '%f', '%f', '%f', '%f', '%s', '%s', '%s', '%d', '%s' )
			);
		}
	}

	// ALWAYS update student notes and mark as APPROVED directly in DB:
	$raw_notes = (string) $student->notes;
	$new_notes = str_replace( '[TEMP_LINK_UTR:' . $utr . ']', '[APPROVED_UTR:' . $utr . ']', $raw_notes );
	if ( $pending_utr && ! empty( $pending_utr['utr'] ) ) {
		$new_notes = str_replace( '[TEMP_LINK_UTR:' . $pending_utr['utr'] . ']', '[APPROVED_UTR:' . $pending_utr['utr'] . ']', $new_notes );
	}
	$new_notes = str_replace( '[TEMP_LINK_UTR:', '[APPROVED_UTR:', $new_notes );
	$new_notes .= "\n" . sprintf( __( 'UTR %s approved by admin via UPI on %s.', 'class-manager-pro' ), $utr, current_time( 'mysql' ) );

	$target_paid_fee = max( (float) $student->total_fee, (float) $amount );

	$wpdb->update(
		cmp_table( 'students' ),
		array(
			'paid_fee' => $target_paid_fee,
			'notes'    => $new_notes,
		),
		array( 'id' => $student_id ),
		array( '%f', '%s' ),
		array( '%d' )
	);

	// Sync LMS and paid_fee
	cmp_recalculate_student_paid_fee( $student_id );
	cmp_sync_student_tutor_enrollment( $student_id );
	cmp_flush_dashboard_cache();

	$success_msg = sprintf(
		/* translators: 1: amount 2: UTR */
		__( 'Student admission approved! Payment of %1$s recorded via UPI with Transaction ID (UTR): %2$s.', 'class-manager-pro' ),
		cmp_format_money( $amount ),
		$utr
	);

	if ( ! empty( $return_url ) && wp_validate_redirect( $return_url ) ) {
		wp_safe_redirect( add_query_arg( array( 'cmp_notice' => rawurlencode( $success_msg ), 'cmp_notice_type' => 'success' ), $return_url ) );
		exit;
	}

	cmp_redirect(
		$return_page,
		$success_msg,
		'success',
		$effective_batch_id ? array( 'action' => 'view', 'id' => $effective_batch_id, 'tab' => 'students' ) : array()
	);
}
add_action( 'admin_post_cmp_approve_temp_admission_utr', 'cmp_handle_approve_temp_admission_utr' );

/**
 * Action handler to toggle batch status (active <-> completed) directly from batch page.
 */
function cmp_handle_toggle_batch_status() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$batch_id   = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$new_status = sanitize_key( cmp_field( $_POST, 'new_status', 'completed' ) );
	if ( ! in_array( $new_status, array( 'active', 'completed' ), true ) ) {
		$new_status = 'completed';
	}

	check_admin_referer( 'cmp_toggle_batch_status_' . $batch_id );

	$batch = cmp_get_batch( $batch_id );
	if ( ! $batch ) {
		cmp_redirect( 'cmp-batches', __( 'Batch not found.', 'class-manager-pro' ), 'error' );
	}

	global $wpdb;
	$wpdb->update(
		cmp_table( 'batches' ),
		array( 'status' => $new_status ),
		array( 'id' => $batch_id ),
		array( '%s' ),
		array( '%d' )
	);

	cmp_flush_dashboard_cache();

	cmp_log_admin_action(
		'update_batch_status',
		'batch',
		$batch_id,
		sprintf( __( 'Batch "%1$s" marked as %2$s.', 'class-manager-pro' ), $batch->batch_name, $new_status )
	);

	$cert_sync_result = null;

	if ( 'completed' === $new_status ) {
		try {
			if ( function_exists( 'cmp_auto_generate_batch_certificates' ) ) {
				// Assign certificate codes for on-demand generation (no PDF files stored on disk until requested)
				$cert_sync_result = cmp_auto_generate_batch_certificates( $batch_id, false, true );
			}
			do_action(
				'cmp_smartcertify_batch_completed',
				array(
					'source_plugin' => 'class-manager-pro',
					'batch_id'      => $batch_id,
					'class_id'      => (int) $batch->class_id,
					'batch_name'    => $batch->batch_name,
					'class_name'    => $batch->class_name,
					'status'        => 'completed',
					'mode'          => 'on_demand',
					'auto_generate' => false,
					'timestamp'     => current_time( 'mysql' ),
				)
			);
		} catch ( Throwable $e ) {
			$cert_sync_result = array(
				'success' => false,
				'message' => $e->getMessage(),
			);
		}
	}

	$notice_type = 'success';
	if ( 'completed' === $new_status ) {
		if ( is_array( $cert_sync_result ) && empty( $cert_sync_result['success'] ) && ! empty( $cert_sync_result['message'] ) ) {
			$message     = sprintf( __( 'Batch "%1$s" marked as completed, but certificate code sync failed: %2$s', 'class-manager-pro' ), $batch->batch_name, $cert_sync_result['message'] );
			$notice_type = 'error';
		} else {
			$message = sprintf( __( 'Batch "%s" marked as completed. Certificate codes assigned for on-demand generation!', 'class-manager-pro' ), $batch->batch_name );
		}
	} else {
		$message = sprintf( __( 'Batch "%s" reopened as active successfully.', 'class-manager-pro' ), $batch->batch_name );
	}

	cmp_redirect(
		'cmp-batches',
		$message,
		$notice_type,
		array(
			'action' => 'view',
			'id'     => $batch_id,
			'tab'    => 'completed' === $new_status ? 'certificates' : 'students',
		)
	);
}
add_action( 'admin_post_cmp_toggle_batch_status', 'cmp_handle_toggle_batch_status' );

/**
 * Duplicates / clones an existing batch with 1 click to speed up work.
 */
function cmp_handle_clone_batch() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$batch_id = absint( cmp_field( $_GET, 'id', 0 ) );
	check_admin_referer( 'cmp_clone_batch_' . $batch_id );

	$batch = cmp_get_batch( $batch_id );
	if ( ! $batch ) {
		cmp_redirect( 'cmp-batches', __( 'Batch not found.', 'class-manager-pro' ), 'error' );
	}

	// Smart clone name generation: e.g. "Basic Aari Work Batch 1" -> "Basic Aari Work Batch 2"
	$base_name = $batch->batch_name;
	$new_name  = '';
	if ( preg_match( '/^(.*?)(?:Batch|बॅच)\s*(\d+)$/ui', $base_name, $m ) ) {
		$next_num = ( (int) $m[2] ) + 1;
		$new_name = trim( $m[1] ) . ( $m[1] ? ' ' : '' ) . 'Batch ' . $next_num;
	} else {
		$new_name = $base_name . ' (Copy)';
	}

	// Make sure name is unique in this class
	$dup = cmp_validate_unique_batch_name( $new_name, (int) $batch->class_id );
	if ( is_wp_error( $dup ) ) {
		$new_name = $base_name . ' (' . current_time( 'd M' ) . ')';
	}

	$clone_data = array(
		'class_id'         => (int) $batch->class_id,
		'batch_name'       => $new_name,
		'course_id'        => (int) $batch->course_id,
		'start_date'       => null,
		'fee_due_date'     => null,
		'razorpay_link'    => $batch->razorpay_link,
		'razorpay_page_id' => $batch->razorpay_page_id,
		'is_free'          => ! empty( $batch->is_free ) ? 1 : 0,
		'batch_fee'        => (float) $batch->batch_fee,
		'teacher_user_id'  => (int) $batch->teacher_user_id,
		'intake_limit'     => (int) $batch->intake_limit,
		'class_days'       => $batch->class_days,
		'status'           => 'upcoming',
		'manual_income'    => 0,
	);

	$new_id = cmp_insert_batch( $clone_data );
	if ( is_wp_error( $new_id ) ) {
		cmp_redirect( 'cmp-batches', $new_id->get_error_message(), 'error' );
	}

	cmp_log_admin_action(
		'clone_batch',
		'batch',
		$new_id,
		sprintf( __( 'Cloned batch "%1$s" into new batch "%2$s" (#%3$d).', 'class-manager-pro' ), $batch->batch_name, $new_name, $new_id )
	);

	cmp_redirect(
		'cmp-batches',
		sprintf( __( 'Batch cloned successfully as "%s"! You can now set its start date or update settings.', 'class-manager-pro' ), $new_name ),
		'success',
		array(
			'action' => 'edit',
			'id'     => $new_id,
		)
	);
}
add_action( 'admin_post_cmp_clone_batch', 'cmp_handle_clone_batch' );

/**
 * Action handler to remove/delete a student from a batch directly.
 */
function cmp_handle_remove_student_from_batch() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	$batch_id   = absint( cmp_field( $_POST, 'batch_id', 0 ) );

	check_admin_referer( 'cmp_remove_student_from_batch_' . $student_id );

	$student = cmp_get_student( $student_id );
	if ( ! $student ) {
		cmp_redirect( 'cmp-batches', __( 'Student not found.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $batch_id ) );
	}

	global $wpdb;

	// Remove student record and linked attendance for this batch
	$wpdb->delete( cmp_table( 'attendance' ), array( 'student_id' => $student_id, 'batch_id' => $batch_id ), array( '%d', '%d' ) );
	$wpdb->delete( cmp_table( 'students' ), array( 'id' => $student_id ), array( '%d' ) );
	cmp_flush_dashboard_cache();

	cmp_log_admin_action(
		'remove_student_from_batch',
		'batch',
		$batch_id,
		sprintf( __( 'Student "%1$s" (#%2$d) was removed from batch #%3$d.', 'class-manager-pro' ), $student->name, $student_id, $batch_id )
	);

	cmp_redirect(
		'cmp-batches',
		sprintf( __( 'Student "%s" has been removed from this batch successfully.', 'class-manager-pro' ), $student->name ),
		'success',
		array(
			'action' => 'view',
			'id'     => $batch_id,
			'tab'    => 'students',
		)
	);
}
add_action( 'admin_post_cmp_remove_student_from_batch', 'cmp_handle_remove_student_from_batch' );

/**
 * Unbundles any students that were previously merged (e.g. with "/" in their name)
 * so that every collected payment has an enrolled student in the batch.
 */
function cmp_unbundle_merged_students_from_payments() {
	if ( get_option( 'cmp_unbundled_merged_v2' ) ) {
		return;
	}
	update_option( 'cmp_unbundled_merged_v2', 1 );

	global $wpdb;

	// Only find students whose name contains " / " (the ones concatenated by old merge logic)
	$merged_students = $wpdb->get_results(
		"SELECT * FROM " . cmp_table( 'students' ) . " WHERE name LIKE '% / %' AND batch_id > 0"
	);

	if ( empty( $merged_students ) ) {
		return;
	}

	foreach ( $merged_students as $m_student ) {
		$names = array_values( array_filter( array_map( 'trim', explode( ' / ', $m_student->name ) ) ) );
		if ( count( $names ) < 2 ) {
			continue;
		}

		// Get all payments linked to this student in this batch
		$student_payments = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM " . cmp_table( 'payments' ) . " WHERE student_id = %d AND batch_id = %d AND is_deleted = 0 ORDER BY id ASC",
				(int) $m_student->id,
				(int) $m_student->batch_id
			)
		);

		// Rename first student to the first name
		$wpdb->update(
			cmp_table( 'students' ),
			array( 'name' => $names[0] ),
			array( 'id' => (int) $m_student->id ),
			array( '%s' ),
			array( '%d' )
		);

		for ( $i = 1; $i < count( $names ); $i++ ) {
			$new_name     = $names[ $i ];
			$pmt_for_this = isset( $student_payments[ $i ] ) ? $student_payments[ $i ] : null;
			$paid_fee     = $pmt_for_this ? (float) $pmt_for_this->amount : (float) $m_student->total_fee;

			$new_student_id = cmp_insert_student( array(
				'name'            => $new_name,
				'phone'           => $m_student->phone,
				'email'           => 'student_' . $i . '_' . ( $m_student->email ? $m_student->email : wp_generate_password( 6, false ) . '@noemail.local' ),
				'class_id'        => (int) $m_student->class_id,
				'batch_id'        => (int) $m_student->batch_id,
				'total_fee'       => $paid_fee > 0 ? $paid_fee : (float) $m_student->total_fee,
				'paid_fee'        => $paid_fee,
				'status'          => 'active',
				'city_original'   => $m_student->city_original,
				'city_normalized' => $m_student->city_normalized,
				'lead_source'     => $m_student->lead_source,
				'notes'           => 'Admission unbundled from merged payment.',
			) );

			if ( ! is_wp_error( $new_student_id ) && $pmt_for_this ) {
				$wpdb->update(
					cmp_table( 'payments' ),
					array( 'student_id' => (int) $new_student_id ),
					array( 'id' => (int) $pmt_for_this->id ),
					array( '%d' ),
					array( '%d' )
				);
			}
		}

		cmp_update_student_paid_fee( (int) $m_student->id );
	}
}

/**
 * Fetches a single student.
 *
 * @param int $id Student ID.
 * @return object|null
 */
function cmp_get_student( $id ) {
	global $wpdb;

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT s.*, c.name AS class_name, c.next_course_id AS class_next_course_id, b.batch_name, b.batch_fee, b.fee_due_date, b.razorpay_link, b.course_id, b.teacher_user_id
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE s.id = %d',
			absint( $id )
		)
	);
}

/**
 * Returns enrollments linked to the same student contact details across classes.
 *
 * @param int $student_id Student ID.
 * @return array
 */
function cmp_get_related_student_enrollments( $student_id ) {
	global $wpdb;

	$student = cmp_get_student( $student_id );

	if ( ! $student ) {
		return array();
	}

	$where  = array();
	$params = array();

	$phone_values = cmp_phone_match_values( $student->phone );

	if ( $phone_values ) {
		$where[] = 's.phone IN (' . implode( ', ', array_fill( 0, count( $phone_values ), '%s' ) ) . ')';
		$params  = array_merge( $params, $phone_values );
	}

	if ( ! empty( $student->email ) ) {
		$where[]  = 's.email = %s';
		$params[] = sanitize_email( $student->email );
	}

	if ( empty( $where ) ) {
		return array( $student );
	}

	$sql = 'SELECT s.*, c.name AS class_name, b.batch_name, b.batch_fee, b.fee_due_date
		FROM ' . cmp_table( 'students' ) . ' s
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
		WHERE ' . implode( ' OR ', $where ) . '
		ORDER BY s.created_at DESC, s.id DESC';

	return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
}

/**
 * Returns comprehensive lifetime summary for a student across all enrolled classes and batches.
 *
 * @param int $student_id Student ID.
 * @return array|null
 */
function cmp_get_student_lifetime_summary( $student_id ) {
	global $wpdb;

	$student = cmp_get_student( $student_id );

	if ( ! $student ) {
		return null;
	}

	$related_enrollments = cmp_get_related_student_enrollments( $student_id );

	if ( empty( $related_enrollments ) ) {
		$related_enrollments = array( $student );
	}

	// Ensure the currently viewed student record is in enrollments.
	$has_current = false;
	foreach ( $related_enrollments as $enr ) {
		if ( (int) $enr->id === (int) $student->id ) {
			$has_current = true;
			break;
		}
	}

	if ( ! $has_current ) {
		array_unshift( $related_enrollments, $student );
	}

	$student_ids = array_unique( array_map( 'absint', wp_list_pluck( $related_enrollments, 'id' ) ) );
	$class_ids   = array_unique( array_filter( array_map( 'absint', wp_list_pluck( $related_enrollments, 'class_id' ) ) ) );

	// Fetch all payments across all student records belonging to this person.
	$payments = array();
	if ( ! empty( $student_ids ) ) {
		$in_ids = implode( ', ', $student_ids );
		$payments = $wpdb->get_results(
			"SELECT p.*, c.name AS class_name, b.batch_name, s.name AS student_name, s.unique_id AS student_unique_id
			FROM " . cmp_table( 'payments' ) . " p
			LEFT JOIN " . cmp_table( 'classes' ) . " c ON c.id = " . cmp_payment_class_sql( 'p', 's' ) . "
			LEFT JOIN " . cmp_table( 'batches' ) . " b ON b.id = " . cmp_payment_batch_sql( 'p', 's' ) . "
			LEFT JOIN " . cmp_table( 'students' ) . " s ON s.id = p.student_id
			WHERE p.student_id IN ($in_ids) AND p.is_deleted = 0
			ORDER BY p.payment_date DESC, p.id DESC"
		);
	}

	// Financial Totals across all enrollments.
	$lifetime_total_fee = 0.0;
	$lifetime_paid_fee  = 0.0;

	foreach ( $related_enrollments as $enr ) {
		$lifetime_total_fee += (float) $enr->total_fee;
		$lifetime_paid_fee  += (float) $enr->paid_fee;
	}

	$payments_sum = 0.0;
	if ( ! empty( $payments ) ) {
		foreach ( $payments as $p ) {
			$payments_sum += (float) $p->amount;
		}
	}

	if ( $payments_sum > $lifetime_paid_fee ) {
		$lifetime_paid_fee = $payments_sum;
	}

	$lifetime_pending_fee = max( 0.0, $lifetime_total_fee - $lifetime_paid_fee );

	// Attendance aggregation across all enrollments.
	$attendance = array(
		'total'   => 0,
		'present' => 0,
		'absent'  => 0,
		'leave'   => 0,
		'rate'    => null,
		'recent'  => array(),
	);

	if ( ! empty( $student_ids ) ) {
		$in_ids = implode( ', ', $student_ids );
		$status_counts = $wpdb->get_results(
			"SELECT status, COUNT(*) as cnt FROM " . cmp_table( 'attendance' ) . " WHERE student_id IN ($in_ids) GROUP BY status"
		);

		if ( ! empty( $status_counts ) ) {
			foreach ( $status_counts as $row ) {
				if ( 'present' === $row->status ) {
					$attendance['present'] = (int) $row->cnt;
				} elseif ( 'absent' === $row->status ) {
					$attendance['absent'] = (int) $row->cnt;
				} elseif ( 'leave' === $row->status ) {
					$attendance['leave'] = (int) $row->cnt;
				}
			}
		}

		$attendance['total'] = $attendance['present'] + $attendance['absent'] + $attendance['leave'];
		if ( $attendance['total'] > 0 ) {
			$attendance['rate'] = round( ( $attendance['present'] / $attendance['total'] ) * 100, 1 );
		}

		$attendance['recent'] = $wpdb->get_results(
			"SELECT a.*, b.batch_name, c.name AS class_name
			FROM " . cmp_table( 'attendance' ) . " a
			LEFT JOIN " . cmp_table( 'batches' ) . " b ON b.id = a.batch_id
			LEFT JOIN " . cmp_table( 'classes' ) . " c ON c.id = b.class_id
			WHERE a.student_id IN ($in_ids)
			ORDER BY a.attendance_date DESC, a.id DESC
			LIMIT 15"
		);
	}

	return array(
		'student'              => $student,
		'enrollments'          => $related_enrollments,
		'total_enrollments'    => count( $related_enrollments ),
		'unique_classes_count' => count( $class_ids ),
		'lifetime_total_fee'   => $lifetime_total_fee,
		'lifetime_paid_fee'    => $lifetime_paid_fee,
		'lifetime_pending_fee' => $lifetime_pending_fee,
		'payments'             => $payments,
		'total_payments_count' => count( $payments ),
		'attendance'           => $attendance,
	);
}

/**
 * Builds the shared student query conditions.
 *
 * @param array $args Filters.
 * @return array
 */
function cmp_get_student_query_parts( $args = array() ) {
	global $wpdb;

	$args = wp_parse_args(
		$args,
		array(
			'search'   => '',
			'class_id' => 0,
			'batch_id' => 0,
			'status'   => '',
			'fee_status' => '',
		)
	);

	$where  = array();
	$params = array();

	$where[] = cmp_get_failed_payment_placeholder_student_where_sql( 's' );

	if ( '' !== $args['search'] ) {
		$like     = '%' . $wpdb->esc_like( $args['search'] ) . '%';
		$where[]  = '(s.name LIKE %s OR s.phone LIKE %s OR s.email LIKE %s OR s.unique_id LIKE %s)';
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
	}

	if ( ! empty( $args['class_id'] ) ) {
		$where[]  = 's.class_id = %d';
		$params[] = absint( $args['class_id'] );
	}

	if ( ! empty( $args['batch_id'] ) ) {
		$where[]  = 's.batch_id = %d';
		$params[] = absint( $args['batch_id'] );
	}

	if ( '' !== $args['status'] ) {
		$where[]  = 's.status = %s';
		$params[] = cmp_clean_enum( $args['status'], cmp_student_statuses(), 'active' );
	}

	if ( 'pending' === $args['fee_status'] ) {
		$where[] = 'GREATEST(s.total_fee - s.paid_fee, 0) > 0';
	} elseif ( 'paid' === $args['fee_status'] ) {
		$where[] = 'GREATEST(s.total_fee - s.paid_fee, 0) <= 0';
	}

	return array(
		'where'  => $where,
		'params' => $params,
	);
}

/**
 * Returns a student count for list pagination.
 *
 * @param array $args Filters.
 * @return int
 */
function cmp_get_students_count( $args = array() ) {
	global $wpdb;

	$query_parts = cmp_get_student_query_parts( $args );
	$sql         = 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' s';

	if ( ! empty( $query_parts['where'] ) ) {
		$sql .= ' WHERE ' . implode( ' AND ', $query_parts['where'] );
	}

	return (int) ( ! empty( $query_parts['params'] ) ? $wpdb->get_var( $wpdb->prepare( $sql, $query_parts['params'] ) ) : $wpdb->get_var( $sql ) );
}

/**
 * Builds and runs the student list query.
 *
 * @param array $args Filters.
 * @return array
 */
function cmp_get_students( $args = array() ) {
	global $wpdb;

	$args = wp_parse_args(
		$args,
		array(
			'search'   => '',
			'class_id' => 0,
			'batch_id' => 0,
			'status'   => '',
			'fee_status' => '',
			'limit'    => 0,
			'offset'   => 0,
		)
	);

	$query_parts = cmp_get_student_query_parts( $args );
	$where       = $query_parts['where'];
	$params      = $query_parts['params'];

	$sql = 'SELECT s.*, c.name AS class_name, c.next_course_id AS class_next_course_id, b.batch_name, b.batch_fee, b.fee_due_date, b.razorpay_link, (s.total_fee - s.paid_fee) AS remaining_fee
		FROM ' . cmp_table( 'students' ) . ' s
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id';

	if ( $where ) {
		$sql .= ' WHERE ' . implode( ' AND ', $where );
	}

	$sql .= ' ORDER BY s.created_at DESC, s.id DESC';

	if ( $args['limit'] ) {
		$sql .= ' LIMIT ' . absint( $args['limit'] );

		if ( ! empty( $args['offset'] ) ) {
			$sql .= ' OFFSET ' . absint( $args['offset'] );
		}
	}

	return $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
}

/**
 * Fetches lightweight student options for payment dropdowns without loading full student records.
 *
 * @param int $selected_student_id Optional selected student ID to always include.
 * @param int $limit Maximum rows to load.
 * @return array
 */
function cmp_get_students_for_payment_select( $selected_student_id = 0, $limit = 1000 ) {
	global $wpdb;

	$selected_student_id = absint( $selected_student_id );
	$limit               = max( 50, absint( $limit ) );
	$students_table      = cmp_table( 'students' );
	$classes_table       = cmp_table( 'classes' );
	$batches_table       = cmp_table( 'batches' );

	$sql = $wpdb->prepare(
		"SELECT s.id, s.unique_id, s.name, s.class_id, s.batch_id, s.status, s.total_fee, s.paid_fee, c.name AS class_name, b.batch_name
		FROM {$students_table} s
		LEFT JOIN {$classes_table} c ON c.id = s.class_id
		LEFT JOIN {$batches_table} b ON b.id = s.batch_id
		ORDER BY (CASE WHEN s.total_fee > s.paid_fee THEN 0 ELSE 1 END) ASC, s.id DESC
		LIMIT %d",
		$limit
	);

	$rows = $wpdb->get_results( $sql );
	if ( ! is_array( $rows ) ) {
		$rows = array();
	}

	if ( $selected_student_id > 0 ) {
		$found = false;
		foreach ( $rows as $row ) {
			if ( (int) $row->id === $selected_student_id ) {
				$found = true;
				break;
			}
		}

		if ( ! $found ) {
			$selected_row = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT s.id, s.unique_id, s.name, s.class_id, s.batch_id, s.status, s.total_fee, s.paid_fee, c.name AS class_name, b.batch_name
					FROM {$students_table} s
					LEFT JOIN {$classes_table} c ON c.id = s.class_id
					LEFT JOIN {$batches_table} b ON b.id = s.batch_id
					WHERE s.id = %d
					LIMIT 1",
					$selected_student_id
				)
			);
			if ( $selected_row ) {
				array_unshift( $rows, $selected_row );
			}
		}
	}

	return $rows;
}

/**
 * Creates a student and records an optional initial payment.
 *
 * @param array $data Student data.
 * @return int|WP_Error
 */
function cmp_insert_student( $data ) {
	global $wpdb;

	$name     = sanitize_text_field( cmp_field( $data, 'name' ) );
	$phone    = sanitize_text_field( cmp_field( $data, 'phone' ) );
	$email    = sanitize_email( cmp_field( $data, 'email' ) );
	$city_raw = sanitize_text_field( cmp_field( $data, 'city_original', cmp_field( $data, 'city', '' ) ) );
	$city_data = cmp_normalize_city_name( $city_raw );
	$lead_source = cmp_normalize_lead_source_name( cmp_field( $data, 'lead_source', 'Offline' ) );
	$class_id = absint( cmp_field( $data, 'class_id', 0 ) );
	$batch_id = absint( cmp_field( $data, 'batch_id', 0 ) );
	$batch    = cmp_get_batch( $batch_id );

	if ( '' === $name || '' === $phone || ! cmp_registration_email_is_valid( $email ) || ! cmp_get_class( $class_id ) || ! $batch || (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_invalid_student', __( 'Valid student, class, and batch details are required.', 'class-manager-pro' ) );
	}

	$duplicate_check = cmp_validate_unique_student_in_batch( $batch_id, $name, $email, $phone );

	if ( is_wp_error( $duplicate_check ) ) {
		return $duplicate_check;
	}

	if ( empty( cmp_field( $data, 'capacity_override', 0 ) ) ) {
		$capacity = cmp_validate_batch_capacity( $batch_id );

		if ( is_wp_error( $capacity ) ) {
			return $capacity;
		}
	}

	$total_fee_raw = cmp_field( $data, 'total_fee', '' );
	$total_fee     = '' !== (string) $total_fee_raw ? cmp_money_value( $total_fee_raw ) : cmp_get_batch_effective_fee( $batch );
	$initial_paid  = cmp_money_value( cmp_field( $data, 'paid_fee', 0 ) );
	$student_status = cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_student_statuses(), 'active' );

	$result = $wpdb->insert(
		cmp_table( 'students' ),
		array(
			'unique_id'  => cmp_generate_student_unique_id(),
			'name'       => $name,
			'phone'      => $phone,
			'email'      => $email,
			'lead_source'=> '' !== $lead_source ? $lead_source : 'Offline',
			'city_original' => $city_data['original'],
			'city_normalized' => $city_data['normalized'],
			'class_id'   => $class_id,
			'batch_id'   => $batch_id,
			'total_fee'  => $total_fee,
			'paid_fee'   => 0,
			'status'     => $student_status,
			'notes'      => sanitize_textarea_field( cmp_field( $data, 'notes' ) ),
			'created_at' => cmp_current_datetime(),
		),
		array( '%s', '%s', '%s', '%s', '%d', '%d', '%f', '%f', '%s', '%s', '%s' )
	);

	if ( false === $result ) {
		cmp_log_event( 'error', 'Student insert failed.', array( 'class_id' => $class_id, 'batch_id' => $batch_id, 'phone' => $phone, 'email' => $email ) );
		return new WP_Error( 'cmp_db_error', __( 'Could not save student.', 'class-manager-pro' ) );
	}

	$student_id = (int) $wpdb->insert_id;
	$class_row  = cmp_get_class( $class_id );

	cmp_log_activity(
		array(
			'student_id' => $student_id,
			'batch_id'   => $batch_id,
			'class_id'   => $class_id,
			'action'     => 'student_created',
			'message'    => sprintf(
				/* translators: %s: student name */
				__( 'Student "%s" created.', 'class-manager-pro' ),
				$name
			),
		)
	);
	cmp_log_activity(
		array(
			'student_id' => $student_id,
			'batch_id'   => $batch_id,
			'class_id'   => $class_id,
			'action'     => 'batch_assigned',
			'message'    => sprintf(
				/* translators: 1: student name 2: batch name */
				__( '%1$s assigned to batch "%2$s".', 'class-manager-pro' ),
				$name,
				$batch->batch_name
			),
		)
	);
	cmp_log_admin_action(
		'add_student',
		'student',
		$student_id,
		sprintf(
			/* translators: %s: student name */
			__( 'Student "%s" added.', 'class-manager-pro' ),
			$name
		)
	);
	cmp_sync_student_tutor_enrollment( $student_id );

	do_action(
		'cmp_smartcertify_student_saved',
		array(
			'source_plugin' => 'class-manager-pro',
			'event'         => 'student_saved',
			'action'        => 'insert',
			'student_id'    => $student_id,
			'student_name'  => $name,
			'email'         => $email,
			'phone'         => $phone,
			'class_id'      => $class_id,
			'batch_id'      => $batch_id,
			'class_name'    => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
			'batch_name'    => $batch->batch_name,
			'timestamp'     => cmp_current_datetime(),
			'plugin_version'=> defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	if ( $initial_paid > 0 ) {
		cmp_insert_payment(
			array(
				'student_id'     => $student_id,
				'class_id'       => $class_id,
				'batch_id'       => $batch_id,
				'amount'         => $initial_paid,
				'payment_mode'   => 'manual',
				'transaction_id' => '',
				'payment_date'   => cmp_current_datetime(),
			)
		);
	}

	return $student_id;
}

/**
 * Updates a student profile. Payment history is not rewritten here.
 *
 * @param int   $id Student ID.
 * @param array $data Student data.
 * @return true|WP_Error
 */
function cmp_update_student( $id, $data ) {
	global $wpdb;

	$id       = absint( $id );
	$student  = cmp_get_student( $id );
	$name     = sanitize_text_field( cmp_field( $data, 'name' ) );
	$phone    = sanitize_text_field( cmp_field( $data, 'phone' ) );
	$email    = sanitize_email( cmp_field( $data, 'email' ) );
	$city_raw = sanitize_text_field( cmp_field( $data, 'city_original', cmp_field( $data, 'city', $student ? $student->city_original : '' ) ) );
	$city_data = cmp_normalize_city_name( $city_raw );
	$lead_source = cmp_normalize_lead_source_name( cmp_field( $data, 'lead_source', $student && ! empty( $student->lead_source ) ? $student->lead_source : '' ) );
	$class_id = absint( cmp_field( $data, 'class_id', 0 ) );
	$batch_id = absint( cmp_field( $data, 'batch_id', 0 ) );
	$batch    = cmp_get_batch( $batch_id );
	$class_row = cmp_get_class( $class_id );

	if ( ! $id || '' === $name || '' === $phone || ! cmp_registration_email_is_valid( $email ) || ! cmp_get_class( $class_id ) || ! $batch || (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_invalid_student', __( 'A valid email address is required for student registration.', 'class-manager-pro' ) );
	}

	$duplicate_check = cmp_validate_unique_student_in_batch( $batch_id, $name, $email, $phone, $id );

	if ( is_wp_error( $duplicate_check ) ) {
		return $duplicate_check;
	}

	if ( empty( cmp_field( $data, 'capacity_override', 0 ) ) ) {
		$capacity = cmp_validate_batch_capacity( $batch_id, $id );

		if ( is_wp_error( $capacity ) ) {
			return $capacity;
		}
	}

	$result = $wpdb->update(
		cmp_table( 'students' ),
		array(
			'name'      => $name,
			'phone'     => $phone,
			'email'     => $email,
			'lead_source' => '' !== $lead_source ? $lead_source : ( $student && isset( $student->lead_source ) ? $student->lead_source : '' ),
			'city_original' => '' !== $city_data['original'] ? $city_data['original'] : ( $student && isset( $student->city_original ) ? $student->city_original : '' ),
			'city_normalized' => '' !== $city_data['normalized'] ? $city_data['normalized'] : ( $student && isset( $student->city_normalized ) ? $student->city_normalized : '' ),
			'class_id'  => $class_id,
			'batch_id'  => $batch_id,
			'total_fee' => '' !== (string) cmp_field( $data, 'total_fee', '' ) ? cmp_money_value( cmp_field( $data, 'total_fee', 0 ) ) : ( ( $student && (float) $student->total_fee > 0 ) ? (float) $student->total_fee : cmp_get_batch_effective_fee( $batch ) ),
			'paid_fee'  => '' !== (string) cmp_field( $data, 'paid_fee', '' ) ? cmp_money_value( cmp_field( $data, 'paid_fee', 0 ) ) : ( $student ? (float) $student->paid_fee : 0 ),
			'status'    => cmp_clean_enum( cmp_field( $data, 'status', 'active' ), cmp_student_statuses(), 'active' ),
			'notes'     => sanitize_textarea_field( '' !== (string) cmp_field( $data, 'notes', '' ) ? cmp_field( $data, 'notes' ) : ( $student ? $student->notes : '' ) ),
		),
		array( 'id' => $id ),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%f', '%f', '%s', '%s' ),
		array( '%d' )
	);

	if ( false === $result ) {
		cmp_log_event( 'error', 'Student update failed.', array( 'student_id' => $id, 'class_id' => $class_id, 'batch_id' => $batch_id ) );
		return new WP_Error( 'cmp_db_error', __( 'Could not update student.', 'class-manager-pro' ) );
	}

	if ( $student && ( (int) $student->batch_id !== $batch_id || (int) $student->class_id !== $class_id ) ) {
		cmp_log_activity(
			array(
				'student_id' => $id,
				'batch_id'   => $batch_id,
				'class_id'   => $class_id,
				'action'     => 'batch_assigned',
				'message'    => sprintf(
					/* translators: 1: student name 2: batch name */
					__( '%1$s assigned to batch "%2$s".', 'class-manager-pro' ),
					$name,
					$batch->batch_name
				),
				'context'    => array(
					'previous_batch_id' => (int) $student->batch_id,
					'previous_class_id' => (int) $student->class_id,
				),
			)
		);
	}

	cmp_log_activity(
		array(
			'student_id' => $id,
			'batch_id'   => $batch_id,
			'class_id'   => $class_id,
			'action'     => 'student_updated',
			'message'    => sprintf(
				/* translators: %s: student name */
				__( 'Student "%s" updated.', 'class-manager-pro' ),
				$name
			),
		)
	);
	cmp_log_admin_action(
		'edit_student',
		'student',
		$id,
		sprintf(
			/* translators: %s: student name */
			__( 'Student "%s" updated.', 'class-manager-pro' ),
			$name
		)
	);

	if ( $student && ( (int) $student->batch_id !== $batch_id || (int) $student->class_id !== $class_id ) ) {
		cmp_recalculate_student_paid_fee( $id );
	}

	cmp_sync_student_tutor_enrollment( $id );

	do_action(
		'cmp_smartcertify_student_saved',
		array(
			'source_plugin' => 'class-manager-pro',
			'event'         => 'student_saved',
			'action'        => 'update',
			'student_id'    => $id,
			'student_name'  => $name,
			'email'         => $email,
			'phone'         => $phone,
			'class_id'      => $class_id,
			'batch_id'      => $batch_id,
			'class_name'    => $class_row ? sanitize_text_field( $class_row->name ?? '' ) : '',
			'batch_name'    => $batch->batch_name,
			'timestamp'     => cmp_current_datetime(),
			'plugin_version'=> defined( 'CMP_VERSION' ) ? CMP_VERSION : '',
		)
	);

	return true;
}

/**
 * Deletes a student and their linked records.
 *
 * @param int $id Student ID.
 * @return true|WP_Error
 */
function cmp_delete_student( $id ) {
	$id      = absint( $id );
	$student = cmp_get_student( $id );

	if ( ! $id ) {
		return new WP_Error( 'cmp_invalid_student', __( 'Invalid student.', 'class-manager-pro' ) );
	}

	cmp_log_admin_action(
		'delete_student',
		'student',
		$id,
		sprintf(
			/* translators: %s: student name */
			__( 'Student "%s" deleted.', 'class-manager-pro' ),
			$student && ! empty( $student->name ) ? $student->name : __( 'Unknown', 'class-manager-pro' )
		)
	);

	return cmp_delete_student_records( $id );
}

/**
 * Returns whether a student has any saved payments.
 *
 * @param int $student_id Student ID.
 * @return bool
 */
function cmp_student_has_payments( $student_id ) {
	return cmp_get_student_context_payment_total( $student_id, 0, 0, 0, 'active', true ) > 0;
}

/**
 * Returns the total payments for a student's current class and batch context.
 *
 * @param int $student_id Student ID.
 * @param int $class_id Class ID.
 * @param int $batch_id Batch ID.
 * @param int $exclude_payment_id Payment ID to exclude.
 * @param string $deleted_status Payment deleted status.
 * @param bool   $ignore_context Whether to ignore class and batch filters.
 * @return float
 */
function cmp_get_student_context_payment_total( $student_id, $class_id, $batch_id, $exclude_payment_id = 0, $deleted_status = 'active', $ignore_context = false ) {
	global $wpdb;

	$where  = array( 'student_id = %d' );
	$params = array( absint( $student_id ) );

	if ( ! $ignore_context ) {
		$where[]  = 'class_id = %d';
		$where[]  = 'batch_id = %d';
		$params[] = absint( $class_id );
		$params[] = absint( $batch_id );
	}

	if ( $exclude_payment_id > 0 ) {
		$where[]  = 'id <> %d';
		$params[] = absint( $exclude_payment_id );
	}

	if ( 'trash' === $deleted_status ) {
		$where[] = 'is_deleted = 1';
	} elseif ( 'all' !== $deleted_status ) {
		$where[] = 'is_deleted = 0';
	}

	$sql = 'SELECT COALESCE(SUM(amount), 0) FROM ' . cmp_table( 'payments' ) . ' WHERE ' . implode( ' AND ', $where );

	return (float) $wpdb->get_var( $wpdb->prepare( $sql, $params ) );
}

/**
 * Normalizes a payment date input.
 *
 * @param mixed $raw_date Raw date value.
 * @return string
 */
function cmp_normalize_payment_datetime( $raw_date ) {
	$raw_date = is_scalar( $raw_date ) ? trim( (string) $raw_date ) : '';

	if ( '' === $raw_date ) {
		return cmp_current_datetime();
	}

	$raw_date = str_replace( 'T', ' ', sanitize_text_field( $raw_date ) );
	$timezone = wp_timezone();
	$formats  = array( 'Y-m-d H:i:s', 'Y-m-d H:i' );

	foreach ( $formats as $format ) {
		$date = DateTimeImmutable::createFromFormat( $format, $raw_date, $timezone );

		if ( false === $date ) {
			continue;
		}

		$errors = DateTimeImmutable::getLastErrors();

		if ( ! empty( $errors['warning_count'] ) || ! empty( $errors['error_count'] ) ) {
			continue;
		}

		return $date->format( 'Y-m-d H:i:s' );
	}

	return '';
}

/**
 * Returns the maximum fee allowed for a payment context.
 *
 * @param object|null $student Student row.
 * @param int         $class_id Class ID.
 * @param int         $batch_id Batch ID.
 * @return float
 */
function cmp_get_payment_context_total_fee( $student, $class_id, $batch_id ) {
	$student = is_object( $student ) ? $student : null;
	$batch   = $batch_id ? cmp_get_batch( $batch_id ) : null;
	$batch_fee = cmp_get_batch_effective_fee( $batch );

	if ( $student && (int) $student->class_id === absint( $class_id ) && (int) $student->batch_id === absint( $batch_id ) && (float) $student->total_fee > 0 ) {
		return (float) $student->total_fee;
	}

	if ( $batch_fee > 0 ) {
		return $batch_fee;
	}

	return $student ? (float) $student->total_fee : 0;
}

/**
 * Returns the remaining allowed amount for a payment context.
 *
 * @param int $student_id Student ID.
 * @param int $class_id Class ID.
 * @param int $batch_id Batch ID.
 * @param int $exclude_payment_id Payment ID to exclude.
 * @return float
 */
function cmp_get_payment_remaining_allowed_amount( $student_id, $class_id, $batch_id, $exclude_payment_id = 0 ) {
	$student    = cmp_get_student( $student_id );
	$total_fee  = cmp_get_payment_context_total_fee( $student, $class_id, $batch_id );
	$paid_total = cmp_get_student_context_payment_total( $student_id, $class_id, $batch_id, $exclude_payment_id );

	return max( 0, round( $total_fee - $paid_total, 2 ) );
}

/**
 * Finds an exact duplicate payment entry.
 *
 * @param array $data Payment data.
 * @param int   $exclude_payment_id Payment ID to exclude.
 * @return object|null
 */
function cmp_find_duplicate_payment_entry( $data, $exclude_payment_id = 0 ) {
	global $wpdb;

	$student_id     = absint( cmp_field( $data, 'student_id', 0 ) );
	$class_id       = absint( cmp_field( $data, 'class_id', 0 ) );
	$batch_id       = absint( cmp_field( $data, 'batch_id', 0 ) );
	$amount         = round( (float) cmp_money_value( cmp_field( $data, 'amount', 0 ) ), 2 );
	$payment_mode   = cmp_clean_enum( cmp_field( $data, 'payment_mode', 'manual' ), cmp_payment_modes(), 'manual' );
	$transaction_id = sanitize_text_field( cmp_field( $data, 'transaction_id' ) );
	$payment_date   = cmp_normalize_payment_datetime( cmp_field( $data, 'payment_date', '' ) );
	$where          = array();
	$params         = array();

	if ( ! $student_id || $amount <= 0 || '' === $payment_date ) {
		return null;
	}

	if ( '' !== $transaction_id ) {
		return cmp_get_payment_by_transaction_id( $transaction_id, $exclude_payment_id );
	}

	$where[]  = 'student_id = %d';
	$where[]  = 'class_id = %d';
	$where[]  = 'batch_id = %d';
	$where[]  = 'amount = %f';
	$where[]  = 'payment_mode = %s';
	$where[]  = 'payment_date = %s';
	$params[] = $student_id;
	$params[] = $class_id;
	$params[] = $batch_id;
	$params[] = $amount;
	$params[] = $payment_mode;
	$params[] = $payment_date;

	if ( $exclude_payment_id > 0 ) {
		$where[]  = 'id <> %d';
		$params[] = absint( $exclude_payment_id );
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT id, student_id, is_deleted
			FROM ' . cmp_table( 'payments' ) . '
			WHERE ' . implode( ' AND ', $where ) . '
			ORDER BY id DESC
			LIMIT 1',
			$params
		)
	);
}

/**
 * Recalculates a student's paid_fee from payment rows for the current context.
 *
 * @param int $student_id Student ID.
 * @return true|WP_Error
 */
function cmp_recalculate_student_paid_fee( $student_id ) {
	global $wpdb;

	$student_id = absint( $student_id );
	$student    = cmp_get_student( $student_id );

	if ( ! $student ) {
		return new WP_Error( 'cmp_invalid_student', __( 'Student not found.', 'class-manager-pro' ) );
	}

	$paid_fee = cmp_get_student_context_payment_total( $student_id, (int) $student->class_id, (int) $student->batch_id );
	$update_fields = array(
		'paid_fee' => $paid_fee,
	);
	$update_formats = array( '%f' );

	if ( (float) $paid_fee > (float) $student->total_fee ) {
		$update_fields['total_fee'] = $paid_fee;
		$update_formats[]           = '%f';
	}

	if ( (float) $paid_fee >= (float) $student->total_fee && strpos( (string) $student->notes, '[TEMP_LINK_UTR:' ) !== false ) {
		$update_fields['notes'] = str_replace( '[TEMP_LINK_UTR:', '[APPROVED_UTR:', (string) $student->notes );
		$update_formats[]       = '%s';
	}

	$updated = $wpdb->update(
		cmp_table( 'students' ),
		$update_fields,
		array(
			'id' => $student_id,
		),
		$update_formats,
		array( '%d' )
	);

	if ( false === $updated ) {
		return new WP_Error( 'cmp_student_paid_fee_sync_failed', __( 'Could not refresh student payment totals.', 'class-manager-pro' ) );
	}

	cmp_flush_dashboard_cache();

	return true;
}

/**
 * Returns a single payment row with student and context labels.
 *
 * @param int $id Payment ID.
 * @param string $deleted_status Payment deleted status.
 * @return object|null
 */
function cmp_get_payment( $id, $deleted_status = 'all' ) {
	global $wpdb;

	$class_context_sql = cmp_payment_class_sql( 'p', 's' );
	$batch_context_sql = cmp_payment_batch_sql( 'p', 's' );
	$where             = array( 'p.id = %d' );
	$params            = array( absint( $id ) );

	if ( 'trash' === $deleted_status ) {
		$where[] = 'p.is_deleted = 1';
	} elseif ( 'active' === $deleted_status ) {
		$where[] = 'p.is_deleted = 0';
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT
				p.*,
				s.name AS student_name,
				s.phone AS student_phone,
				s.unique_id AS student_unique_id,
				s.email AS student_email,
				s.class_id AS student_class_id,
				s.batch_id AS student_batch_id,
				c.name AS class_name,
				b.batch_name
			FROM ' . cmp_table( 'payments' ) . ' p
			LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = ' . $class_context_sql . '
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = ' . $batch_context_sql . '
			WHERE ' . implode( ' AND ', $where ),
			$params
		)
	);
}

/**
 * Builds a delete URL for a payment row.
 *
 * @param int    $payment_id Payment ID.
 * @param string $return_page Page to return to after deletion.
 * @param array  $args Extra query args.
 * @return string
 */
function cmp_get_payment_delete_url( $payment_id, $return_page = 'cmp-payments', $args = array() ) {
	$payment_id = absint( $payment_id );
	$return_page = cmp_clean_return_page( $return_page, 'cmp-payments' );
	$args        = is_array( $args ) ? $args : array();

	$url = add_query_arg(
		array_merge(
			$args,
			array(
				'action'      => 'cmp_delete_payment',
				'id'          => $payment_id,
				'return_page' => $return_page,
			)
		),
		admin_url( 'admin-post.php' )
	);

	return wp_nonce_url( $url, 'cmp_delete_payment_' . $payment_id );
}

/**
 * Builds a restore URL for a payment row.
 *
 * @param int    $payment_id Payment ID.
 * @param string $return_page Page to return to.
 * @param array  $args Extra query args.
 * @return string
 */
function cmp_get_payment_restore_url( $payment_id, $return_page = 'cmp-payments-trash', $args = array() ) {
	$payment_id  = absint( $payment_id );
	$return_page = cmp_clean_return_page( $return_page, 'cmp-payments-trash' );
	$args        = is_array( $args ) ? $args : array();

	$url = add_query_arg(
		array_merge(
			$args,
			array(
				'action'      => 'cmp_restore_payment',
				'id'          => $payment_id,
				'return_page' => $return_page,
			)
		),
		admin_url( 'admin-post.php' )
	);

	return wp_nonce_url( $url, 'cmp_restore_payment_' . $payment_id );
}

/**
 * Builds a permanent delete URL for a payment row.
 *
 * @param int    $payment_id Payment ID.
 * @param string $return_page Page to return to.
 * @param array  $args Extra query args.
 * @return string
 */
function cmp_get_payment_force_delete_url( $payment_id, $return_page = 'cmp-payments-trash', $args = array() ) {
	$payment_id  = absint( $payment_id );
	$return_page = cmp_clean_return_page( $return_page, 'cmp-payments-trash' );
	$args        = is_array( $args ) ? $args : array();

	$url = add_query_arg(
		array_merge(
			$args,
			array(
				'action'      => 'cmp_force_delete_payment',
				'id'          => $payment_id,
				'return_page' => $return_page,
			)
		),
		admin_url( 'admin-post.php' )
	);

	return wp_nonce_url( $url, 'cmp_force_delete_payment_' . $payment_id );
}

/**
 * Builds a view URL for a payment row.
 *
 * @param int    $payment_id Payment ID.
 * @param string $page Page slug.
 * @return string
 */
function cmp_get_payment_view_url( $payment_id, $page = 'cmp-payments' ) {
	return cmp_admin_url(
		cmp_clean_return_page( $page, 'cmp-payments' ),
		array(
			'action' => 'view',
			'id'     => absint( $payment_id ),
		)
	);
}

/**
 * Builds an edit URL for a payment row.
 *
 * @param int    $payment_id Payment ID.
 * @param string $page Page slug.
 * @return string
 */
function cmp_get_payment_edit_url( $payment_id, $page = 'cmp-payments' ) {
	return cmp_admin_url(
		cmp_clean_return_page( $page, 'cmp-payments' ),
		array(
			'action' => 'edit',
			'id'     => absint( $payment_id ),
		)
	);
}

/**
 * Returns whether a payment belongs to a student's current enrollment context.
 *
 * @param object $payment Payment row.
 * @param object $student Student row.
 * @return bool
 */
function cmp_payment_matches_student_context( $payment, $student ) {
	if ( ! $payment || ! $student ) {
		return false;
	}

	return (int) $payment->class_id === (int) $student->class_id && (int) $payment->batch_id === (int) $student->batch_id;
}

/**
 * Returns a payment by transaction ID.
 *
 * @param string $transaction_id Transaction ID.
 * @param int    $exclude_payment_id Payment ID to exclude.
 * @return object|null
 */
function cmp_get_payment_by_transaction_id( $transaction_id, $exclude_payment_id = 0 ) {
	global $wpdb;

	$transaction_id = sanitize_text_field( $transaction_id );

	if ( '' === $transaction_id ) {
		return null;
	}

	$where  = array( 'transaction_id = %s' );
	$params = array( $transaction_id );

	if ( $exclude_payment_id > 0 ) {
		$where[]  = 'id <> %d';
		$params[] = absint( $exclude_payment_id );
	}

	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT *
			FROM ' . cmp_table( 'payments' ) . '
			WHERE ' . implode( ' AND ', $where ) . '
			ORDER BY id DESC
			LIMIT 1',
			$params
		)
	);
}

/**
 * Checks whether a payment transaction already exists.
 *
 * @param string $transaction_id Transaction ID.
 * @param int    $exclude_payment_id Payment ID to exclude.
 * @return bool
 */
function cmp_payment_exists( $transaction_id, $exclude_payment_id = 0 ) {
	return (bool) cmp_get_payment_by_transaction_id( $transaction_id, $exclude_payment_id );
}

/**
 * Validates and normalizes payment payload data.
 *
 * @param array       $data Payment data.
 * @param object|null $existing_payment Existing payment row.
 * @return array|WP_Error
 */
function cmp_prepare_payment_payload( $data, $existing_payment = null ) {
	$existing_payment = is_object( $existing_payment ) ? $existing_payment : null;
	$exclude_id       = $existing_payment ? (int) $existing_payment->id : 0;
	$student_id       = $existing_payment ? (int) $existing_payment->student_id : absint( cmp_field( $data, 'student_id', 0 ) );
	$student          = cmp_get_student( $student_id );
	$class_id         = $existing_payment ? (int) $existing_payment->class_id : absint( cmp_field( $data, 'class_id', $student ? (int) $student->class_id : 0 ) );
	$batch_id         = $existing_payment ? (int) $existing_payment->batch_id : absint( cmp_field( $data, 'batch_id', $student ? (int) $student->batch_id : 0 ) );
	$batch            = $batch_id ? cmp_get_batch( $batch_id ) : null;
	$amount           = cmp_money_value( cmp_field( $data, 'amount', $existing_payment ? (float) $existing_payment->amount : 0 ) );
	$payment_mode     = cmp_clean_enum( cmp_field( $data, 'payment_mode', $existing_payment ? $existing_payment->payment_mode : 'manual' ), cmp_payment_modes(), 'manual' );
	$transaction_id   = sanitize_text_field( cmp_field( $data, 'transaction_id', $existing_payment ? $existing_payment->transaction_id : '' ) );
	$payment_date     = cmp_normalize_payment_datetime( cmp_field( $data, 'payment_date', $existing_payment ? $existing_payment->payment_date : '' ) );
	$apply_gateway_charge = ! empty(
		cmp_field(
			$data,
			'apply_gateway_charge',
			$existing_payment && isset( $existing_payment->charge_amount ) && (float) $existing_payment->charge_amount > 0 ? 1 : 0
		)
	);

	if ( ! $student_id || ! $student || $amount <= 0 ) {
		cmp_log_event( 'error', 'Payment validation failed.', array( 'student_id' => $student_id, 'amount' => $amount ) );
		return new WP_Error( 'cmp_invalid_payment', __( 'Valid student and payment amount are required.', 'class-manager-pro' ) );
	}

	if ( '' === trim( $transaction_id ) ) {
		return new WP_Error( 'cmp_missing_transaction_id', __( 'Transaction ID / UTR number is compulsory for every payment.', 'class-manager-pro' ) );
	}

	if ( '' === $payment_date ) {
		return new WP_Error( 'cmp_invalid_payment_date', __( 'Enter a valid payment date.', 'class-manager-pro' ) );
	}

	if ( ! $class_id || ! $batch_id || ! $batch || (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_invalid_payment_context', __( 'Payment class and batch do not match.', 'class-manager-pro' ) );
	}

	if ( ! $existing_payment && ( (int) $student->class_id !== $class_id || (int) $student->batch_id !== $batch_id ) ) {
		return new WP_Error( 'cmp_invalid_payment_context', __( 'Manual payments must use the student\'s current class and batch.', 'class-manager-pro' ) );
	}

	if ( '' !== $transaction_id && cmp_payment_exists( $transaction_id, $exclude_id ) ) {
		return new WP_Error( 'cmp_duplicate_payment', __( 'This transaction has already been recorded.', 'class-manager-pro' ) );
	}

	$duplicate = cmp_find_duplicate_payment_entry(
		array(
			'student_id'     => $student_id,
			'class_id'       => $class_id,
			'batch_id'       => $batch_id,
			'amount'         => $amount,
			'payment_mode'   => $payment_mode,
			'transaction_id' => $transaction_id,
			'payment_date'   => $payment_date,
		),
		$exclude_id
	);

	if ( $duplicate ) {
		return new WP_Error( 'cmp_duplicate_payment', __( 'An identical payment has already been recorded for this student today.', 'class-manager-pro' ) );
	}

	$allowed_amount    = cmp_get_payment_remaining_allowed_amount( $student_id, $class_id, $batch_id, $exclude_id );
	$is_gateway_import = in_array( $payment_mode, array( 'razorpay', 'upi' ), true ) || ! empty( $data['allow_overpayment'] );

	if ( $allowed_amount <= 0 ) {
		if ( $is_gateway_import ) {
			// Real gateway transaction: allow payment to record; paid_fee will update upon insert
			$allowed_amount = $amount;
		} else {
			return new WP_Error( 'cmp_payment_not_allowed', __( 'This student has no remaining fee balance for the selected batch.', 'class-manager-pro' ) );
		}
	} elseif ( $amount > $allowed_amount ) {
		if ( $is_gateway_import ) {
			$allowed_amount = $amount;
		} else {
			$amount = $allowed_amount;
			cmp_set_payment_operation_notice( __( 'Entered amount exceeds allowed fee. Adjusted automatically.', 'class-manager-pro' ), 'warning' );
		}
	}

	if ( $duplicate ) {
		return new WP_Error(
			'cmp_duplicate_payment',
			! empty( $duplicate->is_deleted )
				? __( 'A matching payment already exists in Trash. Restore it instead of creating a duplicate.', 'class-manager-pro' )
				: __( 'This payment entry already exists.', 'class-manager-pro' )
		);
	}

	$financials = cmp_get_payment_financial_breakdown( $amount, $apply_gateway_charge );

	return array(
		'student'        => $student,
		'student_id'     => $student_id,
		'class_id'       => $class_id,
		'batch_id'       => $batch_id,
		'amount'         => round( (float) $amount, 2 ),
		'original_amount' => (float) $financials['original_amount'],
		'charge_amount'  => (float) $financials['charge_amount'],
		'final_amount'   => (float) $financials['final_amount'],
		'apply_gateway_charge' => (bool) $apply_gateway_charge,
		'payment_mode'   => $payment_mode,
		'transaction_id' => $transaction_id,
		'payment_date'   => $payment_date,
	);
}

/**
 * Moves a payment row to trash.
 *
 * @param int $id Payment ID.
 * @return true|WP_Error
 */
function cmp_delete_payment( $id ) {
	global $wpdb;

	$id      = absint( $id );
	$payment = cmp_get_payment( $id, 'active' );

	if ( ! $id || ! $payment ) {
		return new WP_Error( 'cmp_invalid_payment', __( 'Payment not found.', 'class-manager-pro' ) );
	}

	$deleted = $wpdb->update(
		cmp_table( 'payments' ),
		array(
			'is_deleted' => 1,
		),
		array(
			'id' => $id,
		),
		array( '%d' ),
		array( '%d' )
	);

	if ( false === $deleted ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not move payment to Trash.', 'class-manager-pro' ) );
	}

	$updated_payment = cmp_get_payment( $id, 'trash' );
	cmp_recalculate_student_paid_fee( (int) $payment->student_id );
	cmp_log_payment_audit( $id, (int) $payment->student_id, 'delete', $payment, $updated_payment ? $updated_payment : $payment );

	cmp_log_activity(
		array(
			'student_id' => (int) $payment->student_id,
			'batch_id'   => (int) $payment->batch_id,
			'class_id'   => (int) $payment->class_id,
			'action'     => 'payment_deleted',
			'message'    => sprintf(
				/* translators: 1: amount 2: student name */
				__( 'Payment of %1$s moved to Trash for %2$s.', 'class-manager-pro' ),
				cmp_format_money( $payment->amount ),
				$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
			),
			'context'    => array(
				'payment_id'     => $id,
				'transaction_id' => $payment->transaction_id,
			),
		)
	);
	cmp_log_admin_action(
		'delete_payment',
		'payment',
		$id,
		sprintf(
			/* translators: 1: amount 2: student name */
			__( 'Payment of %1$s moved to Trash for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $payment->amount ),
			$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Restores a payment from trash.
 *
 * @param int $id Payment ID.
 * @return true|WP_Error
 */
function cmp_restore_payment( $id ) {
	global $wpdb;

	$id      = absint( $id );
	$payment = cmp_get_payment( $id, 'trash' );

	if ( ! $id || ! $payment ) {
		return new WP_Error( 'cmp_invalid_payment', __( 'Payment not found in Trash.', 'class-manager-pro' ) );
	}

	$payload = cmp_prepare_payment_payload(
		array(
			'student_id'     => (int) $payment->student_id,
			'class_id'       => (int) $payment->class_id,
			'batch_id'       => (int) $payment->batch_id,
			'amount'         => (float) $payment->amount,
			'apply_gateway_charge' => ! empty( $payment->charge_amount ) ? 1 : 0,
			'payment_mode'   => $payment->payment_mode,
			'transaction_id' => $payment->transaction_id,
			'payment_date'   => $payment->payment_date,
		),
		(object) array(
			'id'             => (int) $payment->id,
			'student_id'     => (int) $payment->student_id,
			'class_id'       => (int) $payment->class_id,
			'batch_id'       => (int) $payment->batch_id,
			'amount'         => 0,
			'charge_amount'  => isset( $payment->charge_amount ) ? (float) $payment->charge_amount : 0,
			'payment_mode'   => $payment->payment_mode,
			'transaction_id' => $payment->transaction_id,
			'payment_date'   => $payment->payment_date,
		)
	);

	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$restored = $wpdb->update(
		cmp_table( 'payments' ),
		array(
			'amount'          => (float) $payload['amount'],
			'original_amount' => (float) $payload['original_amount'],
			'charge_amount'   => (float) $payload['charge_amount'],
			'final_amount'    => (float) $payload['final_amount'],
			'payment_mode'    => $payload['payment_mode'],
			'payment_date'    => $payload['payment_date'],
			'is_deleted'      => 0,
		),
		array(
			'id' => $id,
		),
		array( '%f', '%f', '%f', '%f', '%s', '%s', '%d' ),
		array( '%d' )
	);

	if ( false === $restored ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not restore payment.', 'class-manager-pro' ) );
	}

	$updated_payment = cmp_get_payment( $id, 'active' );
	cmp_recalculate_student_paid_fee( (int) $payment->student_id );
	cmp_log_payment_audit( $id, (int) $payment->student_id, 'restore', $payment, $updated_payment ? $updated_payment : $payment );
	cmp_log_activity(
		array(
			'student_id' => (int) $payment->student_id,
			'batch_id'   => (int) $payment->batch_id,
			'class_id'   => (int) $payment->class_id,
			'payment_id' => $id,
			'action'     => 'payment_restored',
			'message'    => sprintf(
				/* translators: 1: amount 2: student name */
				__( 'Payment of %1$s restored for %2$s.', 'class-manager-pro' ),
				cmp_format_money( $payload['amount'] ),
				$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
			),
			'context'    => array(
				'transaction_id' => $payment->transaction_id,
			),
		)
	);
	cmp_log_admin_action(
		'restore_payment',
		'payment',
		$id,
		sprintf(
			/* translators: 1: amount 2: student name */
			__( 'Payment of %1$s restored for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $payload['amount'] ),
			$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Permanently deletes a payment row.
 *
 * @param int $id Payment ID.
 * @return true|WP_Error
 */
function cmp_force_delete_payment( $id, $refresh_student = true ) {
	global $wpdb;

	$id      = absint( $id );
	$payment = cmp_get_payment( $id, 'all' );

	if ( ! $id || ! $payment ) {
		return new WP_Error( 'cmp_invalid_payment', __( 'Payment not found.', 'class-manager-pro' ) );
	}

	$deleted = $wpdb->delete( cmp_table( 'payments' ), array( 'id' => $id ), array( '%d' ) );

	if ( false === $deleted ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not permanently delete payment.', 'class-manager-pro' ) );
	}

	if ( $refresh_student && empty( $payment->is_deleted ) ) {
		cmp_recalculate_student_paid_fee( (int) $payment->student_id );
	}

	cmp_log_payment_audit( $id, (int) $payment->student_id, 'force_delete', $payment, null );
	cmp_log_activity(
		array(
			'student_id' => (int) $payment->student_id,
			'batch_id'   => (int) $payment->batch_id,
			'class_id'   => (int) $payment->class_id,
			'payment_id' => $id,
			'action'     => 'payment_permanently_deleted',
			'message'    => sprintf(
				/* translators: 1: amount 2: student name */
				__( 'Payment of %1$s permanently deleted for %2$s.', 'class-manager-pro' ),
				cmp_format_money( $payment->amount ),
				$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
			),
			'context'    => array(
				'transaction_id' => $payment->transaction_id,
			),
		)
	);
	cmp_log_admin_action(
		'force_delete_payment',
		'payment',
		$id,
		sprintf(
			/* translators: 1: amount 2: student name */
			__( 'Payment of %1$s permanently deleted for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $payment->amount ),
			$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Creates a payment and refreshes student paid_fee.
 *
 * @param array $data Payment data.
 * @return int|WP_Error
 */
function cmp_insert_payment( $data ) {
	global $wpdb;

	$payload = cmp_prepare_payment_payload( $data );

	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$result = $wpdb->insert(
		cmp_table( 'payments' ),
		array(
			'student_id'     => (int) $payload['student_id'],
			'class_id'       => (int) $payload['class_id'],
			'batch_id'       => (int) $payload['batch_id'],
			'amount'         => (float) $payload['amount'],
			'original_amount' => (float) $payload['original_amount'],
			'charge_amount'  => (float) $payload['charge_amount'],
			'final_amount'   => (float) $payload['final_amount'],
			'payment_mode'   => $payload['payment_mode'],
			'transaction_id' => $payload['transaction_id'],
			'payment_date'   => $payload['payment_date'],
			'is_deleted'     => 0,
			'created_at'     => cmp_current_datetime(),
		),
		array( '%d', '%d', '%d', '%f', '%f', '%f', '%f', '%s', '%s', '%s', '%d', '%s' )
	);

	if ( false === $result ) {
		cmp_log_event( 'error', 'Payment insert failed.', array( 'student_id' => $payload['student_id'], 'amount' => $payload['amount'], 'transaction_id' => $payload['transaction_id'] ) );
		return new WP_Error( 'cmp_db_error', __( 'Could not save payment.', 'class-manager-pro' ) );
	}

	$payment_id = (int) $wpdb->insert_id;
	$payment    = cmp_get_payment( $payment_id, 'active' );

	cmp_recalculate_student_paid_fee( (int) $payload['student_id'] );
	cmp_remove_interested_students_for_student( $payload['student'], (int) $payload['batch_id'], (int) $payload['class_id'] );
	cmp_log_payment_audit( $payment_id, (int) $payload['student_id'], 'add', null, $payment );
	do_action(
		'cmp_payment_recorded',
		$payment,
		$payload
	);

	cmp_log_activity(
		array(
			'student_id' => (int) $payload['student_id'],
			'batch_id'   => (int) $payload['batch_id'],
			'class_id'   => (int) $payload['class_id'],
			'payment_id' => $payment_id,
			'action'     => 'payment_added',
			'message'    => sprintf(
				/* translators: 1: amount 2: payment mode */
				__( 'Payment of %1$s added via %2$s.', 'class-manager-pro' ),
				cmp_format_money( $payload['amount'] ),
				ucfirst( $payload['payment_mode'] )
			),
			'context'    => array(
				'transaction_id' => $payload['transaction_id'],
			),
		)
	);
	cmp_log_admin_action(
		'add_payment',
		'payment',
		$payment_id,
		sprintf(
			/* translators: 1: amount 2: student name */
			__( 'Payment of %1$s added for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $payload['amount'] ),
			$payload['student']->name
		)
	);

	return $payment_id;
}

/**
 * Updates an existing payment.
 *
 * @param int   $id Payment ID.
 * @param array $data Payment data.
 * @return true|WP_Error
 */
function cmp_update_payment( $id, $data ) {
	global $wpdb;

	$id      = absint( $id );
	$payment = cmp_get_payment( $id, 'active' );

	if ( ! $id || ! $payment ) {
		return new WP_Error( 'cmp_invalid_payment', __( 'Payment not found.', 'class-manager-pro' ) );
	}

	$payload = cmp_prepare_payment_payload( $data, $payment );

	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$updated = $wpdb->update(
		cmp_table( 'payments' ),
		array(
			'amount'          => (float) $payload['amount'],
			'original_amount' => (float) $payload['original_amount'],
			'charge_amount'   => (float) $payload['charge_amount'],
			'final_amount'    => (float) $payload['final_amount'],
			'payment_mode'    => $payload['payment_mode'],
			'transaction_id'  => $payload['transaction_id'],
			'payment_date'    => $payload['payment_date'],
		),
		array(
			'id' => $id,
		),
		array( '%f', '%f', '%f', '%f', '%s', '%s', '%s' ),
		array( '%d' )
	);

	if ( false === $updated ) {
		return new WP_Error( 'cmp_db_error', __( 'Could not update payment.', 'class-manager-pro' ) );
	}

	$updated_payment = cmp_get_payment( $id, 'active' );
	cmp_recalculate_student_paid_fee( (int) $payment->student_id );
	cmp_remove_interested_students_for_student( $payload['student'], (int) $payload['batch_id'], (int) $payload['class_id'] );
	cmp_log_payment_audit( $id, (int) $payment->student_id, 'edit', $payment, $updated_payment ? $updated_payment : $payment );
	cmp_log_activity(
		array(
			'student_id' => (int) $payment->student_id,
			'batch_id'   => (int) $payment->batch_id,
			'class_id'   => (int) $payment->class_id,
			'payment_id' => $id,
			'action'     => 'payment_updated',
			'message'    => sprintf(
				/* translators: 1: amount 2: payment mode */
				__( 'Payment updated to %1$s via %2$s.', 'class-manager-pro' ),
				cmp_format_money( $payload['amount'] ),
				ucfirst( $payload['payment_mode'] )
			),
			'context'    => array(
				'transaction_id' => $payload['transaction_id'],
			),
		)
	);
	cmp_log_admin_action(
		'edit_payment',
		'payment',
		$id,
		sprintf(
			/* translators: 1: amount 2: student name */
			__( 'Payment of %1$s updated for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $payload['amount'] ),
			$payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' )
		)
	);

	return true;
}

/**
 * Builds payment query conditions.
 *
 * @param array $args Filters.
 * @return array
 */
function cmp_get_payment_query_parts( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'search'         => '',
			'payment_mode'   => '',
			'student_id'     => 0,
			'batch_id'       => 0,
			'balance_status' => '',
			'assignment_status' => '',
			'deleted_status' => 'active',
		)
	);

	$where  = array();
	$params = array();

	if ( 'trash' === $args['deleted_status'] ) {
		$where[] = 'p.is_deleted = 1';
	} elseif ( 'all' !== $args['deleted_status'] ) {
		$where[] = 'p.is_deleted = 0';
	}

	if ( '' !== $args['search'] ) {
		global $wpdb;

		$like = '%' . $wpdb->esc_like( $args['search'] ) . '%';

		$where[] = '(CAST(p.id AS CHAR) LIKE %s OR p.transaction_id LIKE %s OR s.name LIKE %s OR s.unique_id LIKE %s OR s.phone LIKE %s OR s.email LIKE %s OR c.name LIKE %s OR b.batch_name LIKE %s)';
		$params  = array_merge( $params, array( $like, $like, $like, $like, $like, $like, $like, $like ) );
	}

	if ( '' !== $args['payment_mode'] ) {
		$where[]  = 'p.payment_mode = %s';
		$params[] = cmp_clean_enum( $args['payment_mode'], cmp_payment_modes(), 'manual' );
	}

	if ( ! empty( $args['student_id'] ) ) {
		$where[]  = 'p.student_id = %d';
		$params[] = absint( $args['student_id'] );
	}

	if ( ! empty( $args['batch_id'] ) ) {
		$where[]  = cmp_payment_batch_sql( 'p', 's' ) . ' = %d';
		$params[] = absint( $args['batch_id'] );
	}

	if ( 'unassigned' === $args['assignment_status'] ) {
		$where[] = cmp_payment_batch_sql( 'p', 's' ) . ' = 0';
	} elseif ( 'assigned' === $args['assignment_status'] ) {
		$where[] = cmp_payment_batch_sql( 'p', 's' ) . ' > 0';
	}

	if ( 'pending' === $args['balance_status'] ) {
		$where[] = 'GREATEST(s.total_fee - s.paid_fee, 0) > 0';
	} elseif ( 'paid' === $args['balance_status'] ) {
		$where[] = 'GREATEST(s.total_fee - s.paid_fee, 0) <= 0';
	}

	return array(
		'where'  => $where,
		'params' => $params,
	);
}

/**
 * Returns a payment count for list pagination.
 *
 * @param array $args Filters.
 * @return int
 */
function cmp_get_payments_count( $args = array() ) {
	global $wpdb;

	$query_parts = cmp_get_payment_query_parts( $args );
	$class_context_sql = cmp_payment_class_sql( 'p', 's' );
	$batch_context_sql = cmp_payment_batch_sql( 'p', 's' );
	$sql         = 'SELECT COUNT(*) FROM ' . cmp_table( 'payments' ) . ' p
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = ' . $class_context_sql . '
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = ' . $batch_context_sql;

	if ( ! empty( $query_parts['where'] ) ) {
		$sql .= ' WHERE ' . implode( ' AND ', $query_parts['where'] );
	}

	return (int) ( ! empty( $query_parts['params'] ) ? $wpdb->get_var( $wpdb->prepare( $sql, $query_parts['params'] ) ) : $wpdb->get_var( $sql ) );
}

/**
 * Fetches payment rows.
 *
 * @param array $args Filters.
 * @return array
 */
function cmp_get_payments( $args = array() ) {
	global $wpdb;

	$args = wp_parse_args(
		$args,
		array(
			'search'         => '',
			'payment_mode'   => '',
			'student_id'     => 0,
			'batch_id'       => 0,
			'balance_status' => '',
			'assignment_status' => '',
			'deleted_status' => 'active',
			'limit'          => 0,
			'offset'         => 0,
		)
	);

	$query_parts = cmp_get_payment_query_parts( $args );
	$where       = $query_parts['where'];
	$params      = $query_parts['params'];
	$class_context_sql = cmp_payment_class_sql( 'p', 's' );
	$batch_context_sql = cmp_payment_batch_sql( 'p', 's' );

	$sql = 'SELECT
			p.*,
			s.name AS student_name,
			s.phone AS student_phone,
			s.unique_id AS student_unique_id,
			s.email AS student_email,
			s.total_fee AS student_total_fee,
			s.paid_fee AS student_paid_fee,
			c.name AS class_name,
			b.batch_name
		FROM ' . cmp_table( 'payments' ) . ' p
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = ' . $class_context_sql . '
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = ' . $batch_context_sql;

	if ( $where ) {
		$sql .= ' WHERE ' . implode( ' AND ', $where );
	}

	$sql .= ' ORDER BY p.payment_date DESC, p.id DESC';

	if ( $args['limit'] ) {
		$sql .= ' LIMIT ' . absint( $args['limit'] );

		if ( ! empty( $args['offset'] ) ) {
			$sql .= ' OFFSET ' . absint( $args['offset'] );
		}
	}

	return $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );
}

/**
 * Inserts a batch expense.
 *
 * @param array $data Expense data.
 * @return int|WP_Error
 */
function cmp_insert_expense( $data ) {
	global $wpdb;

	$batch_id = absint( cmp_field( $data, 'batch_id', 0 ) );
	$batch    = cmp_get_batch( $batch_id );
	$amount   = cmp_money_value( cmp_field( $data, 'amount', 0 ) );

	if ( ! $batch || $amount <= 0 ) {
		return new WP_Error( 'cmp_invalid_expense', __( 'Valid batch and expense amount are required.', 'class-manager-pro' ) );
	}

	$expense_date = sanitize_text_field( cmp_field( $data, 'expense_date', current_time( 'Y-m-d' ) ) );

	if ( '' === $expense_date ) {
		$expense_date = current_time( 'Y-m-d' );
	}

	$result = $wpdb->insert(
		cmp_table( 'expenses' ),
		array(
			'class_id'     => (int) $batch->class_id,
			'batch_id'     => $batch_id,
			'category'     => cmp_clean_enum( cmp_field( $data, 'category', 'other' ), cmp_expense_categories(), 'other' ),
			'amount'       => $amount,
			'expense_date' => $expense_date,
			'notes'        => sanitize_textarea_field( cmp_field( $data, 'notes' ) ),
			'created_at'   => cmp_current_datetime(),
		),
		array( '%d', '%d', '%s', '%f', '%s', '%s', '%s' )
	);

	if ( false === $result ) {
		cmp_log_event( 'error', 'Expense insert failed.', array( 'batch_id' => $batch_id, 'category' => cmp_field( $data, 'category', 'other' ), 'amount' => $amount ) );
		return new WP_Error( 'cmp_db_error', __( 'Could not save expense.', 'class-manager-pro' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Deletes a batch expense.
 *
 * @param int $expense_id Expense ID.
 * @return true|WP_Error
 */
function cmp_delete_expense( $expense_id ) {
	global $wpdb;

	$expense_id = absint( $expense_id );

	if ( ! $expense_id ) {
		return new WP_Error( 'cmp_invalid_expense', __( 'Invalid expense.', 'class-manager-pro' ) );
	}

	$wpdb->delete( cmp_table( 'expenses' ), array( 'id' => $expense_id ), array( '%d' ) );

	return true;
}

/**
 * Returns expenses for a batch.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_batch_expenses( $batch_id ) {
	global $wpdb;

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'expenses' ) . ' WHERE batch_id = %d ORDER BY expense_date DESC, id DESC',
			absint( $batch_id )
		)
	);
}

/**
 * Calculates live Razorpay gateway fee deductions for a batch.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_batch_razorpay_charges( $batch_id ) {
	global $wpdb;
	$batch_id = absint( $batch_id );
	if ( ! $batch_id ) {
		return array(
			'count'         => 0,
			'gross_amount'  => 0,
			'charge_amount' => 0,
			'net_amount'    => 0,
			'fee_percent'   => 2.36,
		);
	}

	$default_fee_percent = (float) get_option( 'cmp_razorpay_fee_percent', 2.36 );
	if ( $default_fee_percent <= 0 ) {
		$default_fee_percent = 2.36;
	}

	$payments_table = cmp_table( 'payments' );
	$students_table = cmp_table( 'students' );

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT p.id, p.amount, p.charge_amount, p.payment_mode, p.transaction_id, p.payment_date, s.name as student_name
			FROM {$payments_table} p
			LEFT JOIN {$students_table} s ON s.id = p.student_id
			WHERE p.is_deleted = 0
			  AND " . cmp_payment_batch_sql( 'p', 's' ) . " = %d
			  AND (p.payment_mode = 'razorpay' OR p.transaction_id LIKE 'pay_%%' OR p.charge_amount > 0)",
			$batch_id
		)
	);

	$count         = 0;
	$gross_amount  = 0;
	$charge_amount = 0;

	foreach ( (array) $rows as $row ) {
		$amt = (float) $row->amount;
		if ( $amt <= 0 ) {
			continue;
		}
		$count++;
		$gross_amount += $amt;

		if ( isset( $row->charge_amount ) && (float) $row->charge_amount > 0 ) {
			$charge_amount += (float) $row->charge_amount;
		} else {
			$charge_amount += round( $amt * ( $default_fee_percent / 100 ), 2 );
		}
	}

	$charge_amount = round( $charge_amount, 2 );
	$gross_amount  = round( $gross_amount, 2 );
	$net_amount    = round( max( 0, $gross_amount - $charge_amount ), 2 );

	return array(
		'count'         => $count,
		'gross_amount'  => $gross_amount,
		'charge_amount' => $charge_amount,
		'net_amount'    => $net_amount,
		'fee_percent'   => $default_fee_percent,
	);
}

/**
 * Returns expense totals for a batch.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_batch_expense_totals( $batch_id ) {
	global $wpdb;

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT category, COALESCE(SUM(amount), 0) AS total FROM ' . cmp_table( 'expenses' ) . ' WHERE batch_id = %d GROUP BY category',
			absint( $batch_id )
		),
		OBJECT_K
	);

	$teacher_payment = isset( $rows['teacher_payment'] ) ? (float) $rows['teacher_payment']->total : 0;
	$meta_ads        = isset( $rows['meta_ads'] ) ? (float) $rows['meta_ads']->total : 0;
	$ad_material     = isset( $rows['ad_material'] ) ? (float) $rows['ad_material']->total : 0;
	$other           = isset( $rows['other'] ) ? (float) $rows['other']->total : 0;

	$rzp_charges     = cmp_get_batch_razorpay_charges( $batch_id );
	$razorpay_fee    = (float) $rzp_charges['charge_amount'];

	return array(
		'teacher_payment' => $teacher_payment,
		'meta_ads'        => $meta_ads,
		'ad_material'     => $ad_material,
		'ads_spend'       => $meta_ads + $ad_material,
		'other'           => $other,
		'razorpay_fee'    => $razorpay_fee,
		'total_expense'   => $teacher_payment + $meta_ads + $ad_material + $other + $razorpay_fee,
	);
}

/**
 * Returns overall finance totals.
 *
 * @return array
 */
function cmp_get_finance_summary() {
	global $wpdb;

	$payment_income = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'payments' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' payments WHERE is_deleted = 0' );
	$manual_income  = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(manual_income), 0) FROM ' . cmp_table( 'batches' ) );
	$expense_rows   = $wpdb->get_results( 'SELECT category, COALESCE(SUM(amount), 0) AS total FROM ' . cmp_table( 'expenses' ) . ' GROUP BY category', OBJECT_K );

	$teacher_payment = isset( $expense_rows['teacher_payment'] ) ? (float) $expense_rows['teacher_payment']->total : 0;
	$meta_ads        = isset( $expense_rows['meta_ads'] ) ? (float) $expense_rows['meta_ads']->total : 0;
	$ad_material     = isset( $expense_rows['ad_material'] ) ? (float) $expense_rows['ad_material']->total : 0;
	$other           = isset( $expense_rows['other'] ) ? (float) $expense_rows['other']->total : 0;
	$total_income    = $payment_income + $manual_income;
	$total_expense   = $teacher_payment + $meta_ads + $ad_material + $other;

	return array(
		'payment_income'  => $payment_income,
		'manual_income'   => $manual_income,
		'total_income'    => $total_income,
		'teacher_payment' => $teacher_payment,
		'meta_ads'        => $meta_ads,
		'ad_material'     => $ad_material,
		'ads_spend'       => $meta_ads + $ad_material,
		'other_expense'   => $other,
		'total_expense'   => $total_expense,
		'net_income'      => $total_income - $total_expense,
	);
}

/**
 * Returns dashboard metric values.
 *
 * @param string $range Optional date range.
 * @return array
 */
function cmp_get_dashboard_metrics( $range = 'month' ) {
	global $wpdb;

	$finance = cmp_get_finance_summary();
	$range   = cmp_get_dashboard_range( $range );
	$bounds  = cmp_get_date_range_bounds( $range );
	$label   = 'today' === $range ? __( 'Today', 'class-manager-pro' ) : ( 'week' === $range ? __( 'This Week', 'class-manager-pro' ) : __( 'This Month', 'class-manager-pro' ) );
	$student_count = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE created_at BETWEEN %s AND %s',
			$bounds['start'],
			$bounds['end']
		)
	);
	$revenue = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'payments' ) . '), 0) FROM ' . cmp_table( 'payments' ) . ' payments WHERE is_deleted = 0 AND payment_date BETWEEN %s AND %s',
			$bounds['start'],
			$bounds['end']
		)
	);
	$payment_count = (int) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'payments' ) . ' WHERE is_deleted = 0 AND payment_date BETWEEN %s AND %s',
			$bounds['start'],
			$bounds['end']
		)
	);
	// Auto-repair any unassigned student records at most once every 30 minutes instead of table-locking on cold snapshot builds.
	if ( false === get_transient( 'cmp_fee_repair_unassigned_lock' ) ) {
		set_transient( 'cmp_fee_repair_unassigned_lock', 1, 30 * MINUTE_IN_SECONDS );
		$wpdb->query(
			'UPDATE ' . cmp_table( 'students' ) . '
			SET total_fee = paid_fee
			WHERE (batch_id = 0 OR batch_id IS NULL) AND total_fee > paid_fee'
		);
	}

	$student_aggregates = $wpdb->get_row(
		'SELECT 
			COUNT(*) AS total_students,
			COALESCE(SUM(paid_fee), 0) AS total_paid_fee,
			COALESCE(SUM(CASE WHEN batch_id > 0 THEN total_fee ELSE paid_fee END), 0) AS total_fee,
			COALESCE(SUM(CASE WHEN batch_id > 0 THEN GREATEST(total_fee - paid_fee, 0) ELSE 0 END), 0) AS pending_fees,
			COALESCE(SUM(CASE WHEN batch_id > 0 AND GREATEST(total_fee - paid_fee, 0) > 0 THEN 1 ELSE 0 END), 0) AS pending_students,
			COALESCE(SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END), 0) AS completed_students,
			COALESCE(SUM(CASE WHEN status = \'active\' THEN 1 ELSE 0 END), 0) AS active_students
		FROM ' . cmp_table( 'students' )
	);

	$total_students     = $student_aggregates ? (int) $student_aggregates->total_students : 0;
	$total_paid_fee     = $student_aggregates ? (float) $student_aggregates->total_paid_fee : 0.0;
	$total_fee          = $student_aggregates ? (float) $student_aggregates->total_fee : 0.0;
	$pending_fees       = $student_aggregates ? (float) $student_aggregates->pending_fees : 0.0;
	$pending_students   = $student_aggregates ? (int) $student_aggregates->pending_students : 0;
	$completed_students = $student_aggregates ? (int) $student_aggregates->completed_students : 0;
	$active_students    = $student_aggregates ? (int) $student_aggregates->active_students : 0;
	$total_teachers     = (int) $wpdb->get_var( 'SELECT COUNT(DISTINCT teacher_user_id) FROM ' . cmp_table( 'batches' ) . ' WHERE teacher_user_id > 0' );
	$collection_rate    = $total_fee > 0 ? round( ( $total_paid_fee / $total_fee ) * 100, 2 ) : 0;

	return array(
		'total_classes'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'classes' ) ),
		'total_batches'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) ),
		'total_students'  => $total_students,
		'filtered_students' => $student_count,
		'active_students' => $active_students,
		'completed_students' => $completed_students,
		'total_teachers'  => $total_teachers,
		'total_revenue'   => (float) $finance['total_income'],
		'filtered_revenue' => $revenue,
		'filtered_payments' => $payment_count,
		'pending_fees'    => $pending_fees,
		'pending_students' => $pending_students,
		'collection_rate' => $collection_rate,
		'total_expense'   => (float) $finance['total_expense'],
		'net_income'      => (float) $finance['net_income'],
		'range'           => $range,
		'range_label'     => $label,
	);
}

/**
 * Returns students with outstanding or pending-payment balances.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_dashboard_pending_students( $limit = 8 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );
	$where = array(
		'GREATEST(s.total_fee - s.paid_fee, 0) > 0',
		cmp_get_failed_payment_placeholder_student_where_sql( 's' ),
	);

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.*, c.name AS class_name, b.batch_name, GREATEST(s.total_fee - s.paid_fee, 0) AS pending_fee
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE ' . implode( ' AND ', $where ) . '
			ORDER BY pending_fee DESC, s.created_at DESC, s.id DESC
			LIMIT %d',
			$limit
		)
	);
}

/**
 * Returns the most recently created students.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_recent_students( $limit = 8 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );
	$where = cmp_get_failed_payment_placeholder_student_where_sql( 's' );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.*, c.name AS class_name, b.batch_name
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE ' . $where . '
			ORDER BY s.created_at DESC, s.id DESC
			LIMIT %d',
			$limit
		)
	);
}

/**
 * Returns course completion insights grouped by class.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_dashboard_course_completion_rows( $limit = 8 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				c.id,
				c.name AS class_name,
				COUNT(s.id) AS total_students,
				SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) AS completed_students,
				SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) AS active_students,
				SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) AS dropped_students,
				CASE
					WHEN COUNT(s.id) > 0 THEN ROUND((SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) / COUNT(s.id)) * 100, 2)
					ELSE 0
				END AS completion_rate
			FROM ' . cmp_table( 'classes' ) . ' c
			LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.class_id = c.id
			GROUP BY c.id, c.name
			HAVING COUNT(s.id) > 0
			ORDER BY completion_rate DESC, total_students DESC, c.name ASC
			LIMIT %d',
			'completed',
			'active',
			'dropped',
			'completed',
			$limit
		)
	);
}

/**
 * Returns batch-wise performance rows for overview screens.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_dashboard_batch_performance_rows( $limit = 8 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				b.id,
				b.batch_name,
				b.status,
				c.name AS class_name,
				COALESCE(st.student_count, 0) AS student_count,
				COALESCE(st.pending_students, 0) AS pending_students,
				COALESCE(st.pending_amount, 0) AS pending_amount,
				COALESCE(st.payment_completion, 0) AS payment_completion,
				(COALESCE(pay.revenue, 0) + COALESCE(b.manual_income, 0)) AS revenue
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			LEFT JOIN (
				SELECT
					batch_id,
					COUNT(*) AS student_count,
					SUM(CASE WHEN GREATEST(total_fee - paid_fee, 0) > 0 THEN 1 ELSE 0 END) AS pending_students,
					SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_amount,
					CASE
						WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN total_fee <= 0 OR paid_fee >= total_fee THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2)
						ELSE 0
					END AS payment_completion
				FROM ' . cmp_table( 'students' ) . '
				GROUP BY batch_id
			) st ON st.batch_id = b.id
			LEFT JOIN (
				SELECT ' . cmp_payment_batch_sql( 'p', 's' ) . ' AS batch_id, SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS revenue
				FROM ' . cmp_table( 'payments' ) . ' p
				INNER JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
				WHERE p.is_deleted = 0
				GROUP BY batch_id
			) pay ON pay.batch_id = b.id
			ORDER BY revenue DESC, pending_amount DESC, student_count DESC, b.created_at DESC
			LIMIT %d',
			$limit
		)
	);
}

/**
 * Returns class revenue overview rows.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_dashboard_class_revenue_rows( $limit = 6 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				c.id,
				c.name AS class_name,
				COALESCE(st.student_count, 0) AS student_count,
				COALESCE(st.pending_amount, 0) AS pending_amount,
				COALESCE(pay.revenue, 0) AS revenue
			FROM ' . cmp_table( 'classes' ) . ' c
			LEFT JOIN (
				SELECT class_id, COUNT(*) AS student_count, SUM(GREATEST(total_fee - paid_fee, 0)) AS pending_amount
				FROM ' . cmp_table( 'students' ) . '
				GROUP BY class_id
			) st ON st.class_id = c.id
			LEFT JOIN (
				SELECT ' . cmp_payment_class_sql( 'p', 's' ) . ' AS class_id, SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS revenue
				FROM ' . cmp_table( 'payments' ) . ' p
				INNER JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
				WHERE p.is_deleted = 0
				GROUP BY class_id
			) pay ON pay.class_id = c.id
			WHERE COALESCE(st.student_count, 0) > 0 OR COALESCE(pay.revenue, 0) > 0
			ORDER BY revenue DESC, student_count DESC, c.name ASC
			LIMIT %d',
			$limit
		)
	);
}

/**
 * Returns teacher overview rows for dashboard or analytics.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_dashboard_teacher_rows( $limit = 6 ) {
	$rows = cmp_get_teacher_overview_rows( array(), 3, true );

	if ( $limit > 0 ) {
		$rows = array_slice( $rows, 0, absint( $limit ) );
	}

	return $rows;
}

/**
 * Builds the data required by the dashboard page.
 *
 * @param string $range Optional date range.
 * @return array
 */
function cmp_get_dashboard_snapshot( $range = 'month' ) {
	$range     = cmp_get_dashboard_range( $range );
	$cache_key = 'cmp_dash_snapshot_' . $range;

	return cmp_get_cached_report_payload(
		$cache_key,
		static function () use ( $range ) {
			return array(
				'metrics'                  => cmp_get_dashboard_metrics( $range ),
				'pending_students'         => cmp_get_dashboard_pending_students( 8 ),
				'recent_students'          => cmp_get_recent_students( 8 ),
				'course_completion_rows'   => cmp_get_dashboard_course_completion_rows( 8 ),
				'batch_performance_rows'   => cmp_get_dashboard_batch_performance_rows( 8 ),
				'class_revenue_rows'       => cmp_get_dashboard_class_revenue_rows( 6 ),
				'teacher_rows'             => cmp_get_dashboard_teacher_rows( 6 ),
				'chart_data'               => array(
					'dashboardRevenue' => cmp_get_monthly_revenue( 6 ),
					'studentStatus'    => cmp_get_student_status_counts(),
				),
			);
		},
		600
	);
}

/**
 * Student list overview metrics.
 *
 * @return array
 */
function cmp_get_student_overview_metrics() {
	$cached = get_transient( 'cmp_student_overview_metrics' );
	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	global $wpdb;

	// Repair unassigned student total_fee at most once every 30 minutes instead of locking the students table on every read
	if ( false === get_transient( 'cmp_fee_repair_unassigned_lock' ) ) {
		set_transient( 'cmp_fee_repair_unassigned_lock', 1, 30 * MINUTE_IN_SECONDS );
		$wpdb->query(
			'UPDATE ' . cmp_table( 'students' ) . '
			SET total_fee = paid_fee
			WHERE (batch_id = 0 OR batch_id IS NULL) AND total_fee > paid_fee'
		);
	}

	$row = $wpdb->get_row(
		'SELECT 
			COUNT(*) AS total_students,
			COALESCE(SUM(CASE WHEN status = \'active\' THEN 1 ELSE 0 END), 0) AS active_students,
			COALESCE(SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END), 0) AS completed_students,
			COALESCE(SUM(CASE WHEN batch_id > 0 THEN GREATEST(total_fee - paid_fee, 0) ELSE 0 END), 0) AS pending_fee
		FROM ' . cmp_table( 'students' )
	);

	$metrics = array(
		'total_students'     => $row ? (int) $row->total_students : 0,
		'active_students'    => $row ? (int) $row->active_students : 0,
		'completed_students' => $row ? (int) $row->completed_students : 0,
		'pending_fee'        => $row ? (float) $row->pending_fee : 0.0,
	);

	set_transient( 'cmp_student_overview_metrics', $metrics, 5 * MINUTE_IN_SECONDS );

	return $metrics;
}

/**
 * Monthly revenue series.
 *
 * @param int $months Number of months.
 * @return array
 */
function cmp_get_monthly_revenue( $months = 6 ) {
	global $wpdb;

	$months = max( 1, absint( $months ) );
	$now    = current_time( 'timestamp' );
	$start  = gmdate( 'Y-m-01 00:00:00', strtotime( '-' . ( $months - 1 ) . ' months', $now ) );
	$rows   = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT DATE_FORMAT(payment_date, '%%Y-%%m') AS month_key, SUM(" . cmp_payment_reporting_amount_sql( 'payments' ) . ') AS total FROM ' . cmp_table( 'payments' ) . ' payments WHERE is_deleted = 0 AND payment_date >= %s GROUP BY month_key',
			$start
		),
		OBJECT_K
	);

	$labels = array();
	$values = array();

	for ( $i = $months - 1; $i >= 0; --$i ) {
		$timestamp = strtotime( '-' . $i . ' months', $now );
		$key       = gmdate( 'Y-m', $timestamp );
		$labels[]  = gmdate( 'M Y', $timestamp );
		$values[]  = isset( $rows[ $key ] ) ? round( (float) $rows[ $key ]->total, 2 ) : 0;
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Student growth series.
 *
 * @param int $months Number of months.
 * @return array
 */
function cmp_get_student_growth( $months = 6 ) {
	global $wpdb;

	$months = max( 1, absint( $months ) );
	$now    = current_time( 'timestamp' );
	$start  = gmdate( 'Y-m-01 00:00:00', strtotime( '-' . ( $months - 1 ) . ' months', $now ) );
	$rows   = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT DATE_FORMAT(created_at, '%%Y-%%m') AS month_key, COUNT(*) AS total FROM " . cmp_table( 'students' ) . ' WHERE created_at >= %s GROUP BY month_key',
			$start
		),
		OBJECT_K
	);

	$labels = array();
	$values = array();

	for ( $i = $months - 1; $i >= 0; --$i ) {
		$timestamp = strtotime( '-' . $i . ' months', $now );
		$key       = gmdate( 'Y-m', $timestamp );
		$labels[]  = gmdate( 'M Y', $timestamp );
		$values[]  = isset( $rows[ $key ] ) ? (int) $rows[ $key ]->total : 0;
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Returns batch occupancy insights.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_batch_occupancy_rows( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				b.id,
				b.batch_name,
				b.status,
				b.intake_limit,
				c.name AS class_name,
				COUNT(s.id) AS student_count,
				SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) AS completed_students,
				SUM(GREATEST(s.total_fee - s.paid_fee, 0)) AS pending_amount,
				CASE
					WHEN b.intake_limit > 0 THEN ROUND((COUNT(s.id) / b.intake_limit) * 100, 2)
					ELSE 0
				END AS occupancy_rate
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.batch_id = b.id
			GROUP BY b.id, b.batch_name, b.status, b.intake_limit, c.name
			HAVING COUNT(s.id) > 0 OR b.intake_limit > 0
			ORDER BY occupancy_rate DESC, student_count DESC, b.created_at DESC
			LIMIT %d',
			'completed',
			$limit
		)
	);
}

/**
 * Returns the top cities using normalized city names.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_top_city_rows( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				COALESCE(NULLIF(s.city_normalized, \'\'), NULLIF(s.city_original, \'\'), %s) AS city_name,
				COUNT(*) AS student_count,
				SUM(CASE WHEN s.status = %s THEN 1 ELSE 0 END) AS completed_students,
				SUM(GREATEST(s.total_fee - s.paid_fee, 0)) AS pending_amount,
				SUM(s.paid_fee) AS collected_amount
			FROM ' . cmp_table( 'students' ) . ' s
			WHERE COALESCE(NULLIF(s.city_normalized, \'\'), NULLIF(s.city_original, \'\')) IS NOT NULL
			GROUP BY city_name
			ORDER BY student_count DESC, collected_amount DESC, city_name ASC
			LIMIT %d',
			__( 'Unknown', 'class-manager-pro' ),
			'completed',
			$limit
		)
	);
}

/**
 * Returns a lead-source performance report.
 *
 * @return array
 */
function cmp_get_lead_source_report_rows() {
	global $wpdb;

	$student_rows = $wpdb->get_results(
		'SELECT
			COALESCE(NULLIF(lead_source, \'\'), \'Other\') AS lead_source,
			COUNT(*) AS student_count,
			SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END) AS converted_students,
			SUM(paid_fee) AS collected_amount,
			SUM(total_fee) AS total_fee
		FROM ' . cmp_table( 'students' ) . '
		GROUP BY lead_source'
	);
	$lead_rows = $wpdb->get_results(
		'SELECT
			COALESCE(NULLIF(lead_source, \'\'), \'Other\') AS lead_source,
			COUNT(*) AS lead_count,
			SUM(CASE WHEN follow_up_status = \'not_interested\' THEN 1 ELSE 0 END) AS not_interested_count,
			SUM(CASE WHEN follow_up_status IN (\'interested\', \'ready_to_take_admission\') THEN 1 ELSE 0 END) AS contacted_count
		FROM ' . cmp_table( 'interested_students' ) . '
		GROUP BY lead_source'
	);

	$map = array();

	foreach ( array_merge( is_array( $lead_rows ) ? $lead_rows : array(), is_array( $student_rows ) ? $student_rows : array() ) as $row ) {
		$key = cmp_normalize_lead_source_name( $row->lead_source );

		if ( ! isset( $map[ $key ] ) ) {
			$map[ $key ] = array(
				'lead_source'          => $key,
				'lead_count'           => 0,
				'student_count'        => 0,
				'converted_students'    => 0,
				'not_interested_count'  => 0,
				'contacted_count'      => 0,
				'collected_amount'     => 0,
				'total_fee'            => 0,
			);
		}

		if ( isset( $row->lead_count ) ) {
			$map[ $key ]['lead_count'] += (int) $row->lead_count;
			$map[ $key ]['not_interested_count'] += (int) $row->not_interested_count;
			$map[ $key ]['contacted_count'] += (int) $row->contacted_count;
		}

		if ( isset( $row->student_count ) ) {
			$map[ $key ]['student_count'] += (int) $row->student_count;
			$map[ $key ]['converted_students'] += (int) $row->converted_students;
			$map[ $key ]['collected_amount'] += (float) $row->collected_amount;
			$map[ $key ]['total_fee'] += (float) $row->total_fee;
		}
	}

	$rows = array_values( $map );

	usort(
		$rows,
		static function ( $left, $right ) {
			if ( (int) $left['student_count'] !== (int) $right['student_count'] ) {
				return (int) $right['student_count'] <=> (int) $left['student_count'];
			}

			return strcmp( strtolower( (string) $left['lead_source'] ), strtolower( (string) $right['lead_source'] ) );
		}
	);

	foreach ( $rows as &$row ) {
		$row['conversion_rate'] = (int) $row['lead_count'] > 0 ? round( ( (int) $row['student_count'] / (int) $row['lead_count'] ) * 100, 2 ) : 0;
		$row['revenue']         = (float) $row['collected_amount'];
	}
	unset( $row );

	return $rows;
}

/**
 * Returns repeat student analytics.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_repeat_student_report( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT
				COALESCE(NULLIF(s.email, \'\'), s.phone) AS contact_key,
				MAX(s.name) AS student_name,
				MAX(s.phone) AS phone,
				MAX(s.email) AS email,
				COUNT(*) AS enrollment_count,
				SUM(s.paid_fee) AS total_revenue,
				SUM(GREATEST(s.total_fee - s.paid_fee, 0)) AS total_pending,
				MIN(s.created_at) AS first_joined_at,
				MAX(s.created_at) AS last_joined_at,
				GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR \', \') AS class_names,
				GROUP_CONCAT(DISTINCT b.batch_name ORDER BY b.created_at DESC SEPARATOR \' | \') AS batch_names
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE COALESCE(NULLIF(s.email, \'\'), s.phone) <> \'\'
			GROUP BY contact_key
			HAVING COUNT(*) > 1
			ORDER BY enrollment_count DESC, total_revenue DESC, last_joined_at DESC
			LIMIT %d',
			$limit
		)
	);

	$total_enrollments = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) );
	$returning_enrollments = 0;
	$returning_revenue     = 0;

	foreach ( $rows as $row ) {
		$returning_enrollments += max( 0, (int) $row->enrollment_count - 1 );
		$returning_revenue     += (float) $row->total_revenue;
		$row->repeat_level      = max( 1, (int) $row->enrollment_count - 1 );
		$row->repeat_label      = sprintf(
			/* translators: %d: repeat level */
			__( '%d+ classes', 'class-manager-pro' ),
			$row->enrollment_count
		);
	}

	return array(
		'summary' => array(
			'total_enrollments'       => $total_enrollments,
			'repeat_contacts'         => count( $rows ),
			'returning_enrollments'   => $returning_enrollments,
			'repeat_rate'             => $total_enrollments > 0 ? round( ( $returning_enrollments / $total_enrollments ) * 100, 2 ) : 0,
			'revenue_from_returning_students' => $returning_revenue,
			'repeat_level_breakdown'   => cmp_get_repeat_student_level_breakdown( $rows ),
		),
		'rows'    => $rows,
	);
}

/**
 * Returns a data-quality summary.
 *
 * @return array
 */
function cmp_get_data_quality_summary() {
	global $wpdb;

	$missing_email_students = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . " WHERE email IS NULL OR email = ''" );
	$missing_email_leads    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'interested_students' ) . " WHERE email IS NULL OR email = ''" );
	$invalid_mobile_students = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . " WHERE phone IS NULL OR phone = '' OR phone NOT REGEXP '^[0-9+()\\-\\s]{10,}$'" );
	$invalid_mobile_leads    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'interested_students' ) . " WHERE phone IS NULL OR phone = '' OR phone NOT REGEXP '^[0-9+()\\-\\s]{10,}$'" );
	$duplicate_email_students = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM (SELECT email FROM ' . cmp_table( 'students' ) . " WHERE email IS NOT NULL AND email <> '' GROUP BY email HAVING COUNT(*) > 1) dup" );
	$duplicate_phone_students = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM (SELECT phone FROM ' . cmp_table( 'students' ) . " WHERE phone IS NOT NULL AND phone <> '' GROUP BY phone HAVING COUNT(*) > 1) dup" );
	$duplicate_email_leads    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM (SELECT email FROM ' . cmp_table( 'interested_students' ) . " WHERE email IS NOT NULL AND email <> '' GROUP BY email HAVING COUNT(*) > 1) dup" );
	$duplicate_phone_leads    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM (SELECT phone FROM ' . cmp_table( 'interested_students' ) . " WHERE phone IS NOT NULL AND phone <> '' GROUP BY phone HAVING COUNT(*) > 1) dup" );
	$invalid_city_students    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . " WHERE city_original IS NOT NULL AND city_original <> '' AND (city_normalized IS NULL OR city_normalized = '')" );
	$invalid_city_leads       = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'interested_students' ) . " WHERE city_original IS NOT NULL AND city_original <> '' AND (city_normalized IS NULL OR city_normalized = '')" );
	$missing_payment_students = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE total_fee > 0 AND paid_fee <= 0' );
	$missing_payment_leads    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . cmp_table( 'interested_students' ) . " WHERE (payment_status = '' OR payment_status IS NULL) AND (attempt_amount <= 0 OR attempt_amount IS NULL)" );

	return array(
		'missing_email_students'  => $missing_email_students,
		'missing_email_leads'     => $missing_email_leads,
		'invalid_mobile_students' => $invalid_mobile_students,
		'invalid_mobile_leads'    => $invalid_mobile_leads,
		'duplicate_email_students'=> $duplicate_email_students,
		'duplicate_phone_students'=> $duplicate_phone_students,
		'duplicate_email_leads'   => $duplicate_email_leads,
		'duplicate_phone_leads'   => $duplicate_phone_leads,
		'invalid_city_students'   => $invalid_city_students,
		'invalid_city_leads'      => $invalid_city_leads,
		'missing_payment_students'=> $missing_payment_students,
		'missing_payment_leads'   => $missing_payment_leads,
		'total_warnings'          => $missing_email_students + $missing_email_leads + $invalid_mobile_students + $invalid_mobile_leads + $duplicate_email_students + $duplicate_phone_students + $duplicate_email_leads + $duplicate_phone_leads + $invalid_city_students + $invalid_city_leads + $missing_payment_students + $missing_payment_leads,
	);
}

/**
 * Returns a teacher-focused report payload.
 *
 * @param int $limit Maximum rows.
 * @return array
 */
function cmp_get_teacher_report_rows( $limit = 10 ) {
	global $wpdb;

	$limit = max( 1, absint( $limit ) );
	$rows  = cmp_get_teacher_overview_rows( array(), $limit, true );

	foreach ( $rows as &$row ) {
		$teacher_id = (int) $row->ID;
		$batch_rows  = cmp_get_teacher_batch_performance( $teacher_id );
		$completed   = 0;
		$batch_total = count( $batch_rows );
		$students    = 0;

		foreach ( $batch_rows as $batch_row ) {
			$students += (int) $batch_row->student_count;

			if ( 'completed' === (string) $batch_row->status ) {
				++$completed;
			}
		}

		$row->completed_batches    = $completed;
		$row->average_batch_size   = $batch_total > 0 ? round( $students / $batch_total, 2 ) : 0;
		$row->student_completion   = $batch_total > 0 ? round( ( $completed / $batch_total ) * 100, 2 ) : 0;
		$row->attendance_rate      = cmp_get_teacher_attendance_rate( $teacher_id );
		$row->teacher_payment_total = isset( $row->teacher_payment_total ) ? (float) $row->teacher_payment_total : 0;
		$row->average_revenue_per_batch = $batch_total > 0 ? round( (float) $row->total_revenue / $batch_total, 2 ) : 0;
		$row->student_satisfaction = 0;
	}
	unset( $row );

	return $rows;
}

/**
 * Returns a teacher attendance rate.
 *
 * @param int $teacher_user_id Teacher user ID.
 * @return float
 */
function cmp_get_teacher_attendance_rate( $teacher_user_id ) {
	global $wpdb;

	$teacher_user_id = absint( $teacher_user_id );

	if ( ! $teacher_user_id ) {
		return 0;
	}

	$row = $wpdb->get_row(
		$wpdb->prepare(
			'SELECT
				SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_count,
				COUNT(a.id) AS total_marked
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.batch_id = b.id
			LEFT JOIN ' . cmp_table( 'attendance' ) . ' a ON a.batch_id = b.id AND a.student_id = s.id
			WHERE b.teacher_user_id = %d',
			$teacher_user_id
		)
	);

	if ( ! $row || empty( $row->total_marked ) ) {
		return 0;
	}

	return round( ( (float) $row->present_count / (float) $row->total_marked ) * 100, 2 );
}

/**
 * Returns registration trend data.
 *
 * @param int $months Number of months.
 * @return array
 */
function cmp_get_registration_trends( $months = 12 ) {
	global $wpdb;

	$months = max( 1, absint( $months ) );
	$now    = current_time( 'timestamp' );
	$start  = gmdate( 'Y-m-01 00:00:00', strtotime( '-' . ( $months - 1 ) . ' months', $now ) );
	$rows   = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT DATE_FORMAT(created_at, '%%Y-%%m') AS month_key, COUNT(*) AS total
			FROM " . cmp_table( 'activity_logs' ) . " WHERE action = %s AND created_at >= %s GROUP BY month_key",
			'registration_recorded',
			$start
		),
		OBJECT_K
	);

	$labels = array();
	$values = array();

	for ( $i = $months - 1; $i >= 0; --$i ) {
		$timestamp = strtotime( '-' . $i . ' months', $now );
		$key       = gmdate( 'Y-m', $timestamp );
		$labels[]  = gmdate( 'M Y', $timestamp );
		$values[]  = isset( $rows[ $key ] ) ? (int) $rows[ $key ]->total : 0;
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Class-wise revenue.
 *
 * @return array
 */
function cmp_get_class_revenue() {
	global $wpdb;

	$rows = $wpdb->get_results(
		'SELECT COALESCE(c.name, \'Unassigned\') AS class_name, SUM(' . cmp_payment_reporting_amount_sql( 'p' ) . ') AS total
		FROM ' . cmp_table( 'payments' ) . ' p
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.id = p.student_id
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = ' . cmp_payment_class_sql( 'p', 's' ) . '
		WHERE p.is_deleted = 0
		GROUP BY c.id, c.name
		ORDER BY total DESC'
	);

	$labels = array();
	$values = array();

	foreach ( $rows as $row ) {
		$labels[] = $row->class_name;
		$values[] = round( (float) $row->total, 2 );
	}

	return array(
		'labels' => $labels,
		'values' => $values,
	);
}

/**
 * Student status counts.
 *
 * @return array
 */
function cmp_get_student_status_counts() {
	global $wpdb;

	$rows = $wpdb->get_results( 'SELECT status, COUNT(*) AS total FROM ' . cmp_table( 'students' ) . ' GROUP BY status', OBJECT_K );

	$labels = array( 'active', 'completed', 'dropped' );
	$values = array();

	foreach ( $labels as $label ) {
		$values[] = isset( $rows[ $label ] ) ? (int) $rows[ $label ]->total : 0;
	}

	return array(
		'labels' => array_map( 'ucfirst', $labels ),
		'values' => $values,
	);
}

/**
 * Reads common student filters from a request-like array.
 *
 * @param array|null $source Source data.
 * @return array
 */
function cmp_read_student_filters( $source = null ) {
	$source = null === $source ? $_REQUEST : $source;

	return array(
		'search'   => sanitize_text_field( cmp_field( $source, 'search' ) ),
		'class_id' => absint( cmp_field( $source, 'class_id', 0 ) ),
		'batch_id' => absint( cmp_field( $source, 'batch_id', 0 ) ),
		'status'   => sanitize_key( cmp_field( $source, 'status' ) ),
		'fee_status' => sanitize_key( cmp_field( $source, 'fee_status' ) ),
	);
}

/**
 * Fetches students by a list of IDs.
 *
 * @param array $student_ids Student IDs.
 * @return array
 */
function cmp_get_students_by_ids( $student_ids ) {
	global $wpdb;

	$student_ids = cmp_clean_absint_array( $student_ids );

	if ( empty( $student_ids ) ) {
		return array();
	}

	$placeholders = implode( ', ', array_fill( 0, count( $student_ids ), '%d' ) );
	$sql          = 'SELECT s.id, s.unique_id, s.name, s.phone, s.email, s.class_id, s.batch_id, s.total_fee, s.paid_fee, s.status, s.notes, s.created_at,
		c.name AS class_name, c.next_course_id AS class_next_course_id, b.batch_name, b.batch_fee, b.fee_due_date, b.razorpay_link
		FROM ' . cmp_table( 'students' ) . ' s
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
		WHERE s.id IN (' . $placeholders . ')
		ORDER BY s.name ASC';

	return $wpdb->get_results( $wpdb->prepare( $sql, $student_ids ) );
}

/**
 * Builds CSV content for a selected student list.
 *
 * @param array $student_ids Student IDs.
 * @return string
 */
function cmp_build_students_csv_content( $student_ids ) {
	$students = cmp_get_students_by_ids( $student_ids );
	$output   = fopen( 'php://temp', 'r+' );

	if ( ! $output ) {
		return '';
	}

	fputcsv( $output, array( 'Student ID', 'Student Name', 'Phone', 'Email', 'Class', 'Batch', 'Total Fee', 'Paid Fee', 'Remaining Fee', 'Status' ) );

	foreach ( $students as $student ) {
		fputcsv(
			$output,
			array(
				$student->unique_id,
				$student->name,
				$student->phone,
				$student->email,
				$student->class_name,
				$student->batch_name,
				$student->total_fee,
				$student->paid_fee,
				max( 0, (float) $student->total_fee - (float) $student->paid_fee ),
				$student->status,
			)
		);
	}

	rewind( $output );
	$csv = stream_get_contents( $output );
	fclose( $output );

	return is_string( $csv ) ? $csv : '';
}

/**
 * Fetches classes by a list of IDs.
 *
 * @param array $class_ids Class IDs.
 * @return array
 */
function cmp_get_classes_by_ids( $class_ids ) {
	global $wpdb;

	$class_ids = cmp_clean_absint_array( $class_ids );

	if ( empty( $class_ids ) ) {
		return array();
	}

	$placeholders = implode( ', ', array_fill( 0, count( $class_ids ), '%d' ) );
	$sql          = 'SELECT id, name, description, total_fee, next_course_id, created_at
		FROM ' . cmp_table( 'classes' ) . '
		WHERE id IN (' . $placeholders . ')
		ORDER BY name ASC';

	return $wpdb->get_results( $wpdb->prepare( $sql, $class_ids ) );
}

/**
 * Builds CSV content for a selected class list.
 *
 * @param array $class_ids Class IDs.
 * @return string
 */
function cmp_build_classes_csv_content( $class_ids ) {
	$classes = cmp_get_classes_by_ids( $class_ids );
	$output  = fopen( 'php://temp', 'r+' );

	if ( ! $output ) {
		return '';
	}

	fputcsv( $output, array( 'Class Name', 'Description', 'Default Fee', 'Next Course', 'Created' ) );

	foreach ( $classes as $class ) {
		fputcsv(
			$output,
			array(
				$class->name,
				$class->description,
				$class->total_fee,
				! empty( $class->next_course_id ) ? cmp_get_tutor_course_title( (int) $class->next_course_id ) : '',
				$class->created_at,
			)
		);
	}

	rewind( $output );
	$csv = stream_get_contents( $output );
	fclose( $output );

	return is_string( $csv ) ? $csv : '';
}

/**
 * Fetches batches by a list of IDs.
 *
 * @param array $batch_ids Batch IDs.
 * @return array
 */
function cmp_get_batches_by_ids( $batch_ids ) {
	global $wpdb;

	$batch_ids = cmp_clean_absint_array( $batch_ids );

	if ( empty( $batch_ids ) ) {
		return array();
	}

	$placeholders = implode( ', ', array_fill( 0, count( $batch_ids ), '%d' ) );
	$sql          = 'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee,
		COALESCE(st.student_count, 0) AS student_count
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
		LEFT JOIN (
			SELECT batch_id, COUNT(*) AS student_count
			FROM ' . cmp_table( 'students' ) . '
			GROUP BY batch_id
		) st ON st.batch_id = b.id
		WHERE b.id IN (' . $placeholders . ')
		ORDER BY b.created_at DESC, b.id DESC';

	return $wpdb->get_results( $wpdb->prepare( $sql, $batch_ids ) );
}

/**
 * Builds CSV content for a selected batch list.
 *
 * @param array $batch_ids Batch IDs.
 * @return string
 */
function cmp_build_batches_csv_content( $batch_ids ) {
	$batches = cmp_get_batches_by_ids( $batch_ids );
	$output  = fopen( 'php://temp', 'r+' );

	if ( ! $output ) {
		return '';
	}

	fputcsv( $output, array( 'Batch Name', 'Class', 'Tutor Course', 'Teacher', 'Start Date', 'Status', 'Batch Fee', 'Fee Due Date', 'Students', 'Created' ) );

	foreach ( $batches as $batch ) {
		fputcsv(
			$output,
			array(
				$batch->batch_name,
				$batch->class_name,
				! empty( $batch->course_id ) ? cmp_get_tutor_course_title( (int) $batch->course_id ) : '',
				cmp_get_teacher_label( (int) $batch->teacher_user_id ),
				$batch->start_date,
				$batch->status,
				cmp_get_batch_effective_fee( $batch ),
				$batch->fee_due_date,
				(int) $batch->student_count,
				$batch->created_at,
			)
		);
	}

	rewind( $output );
	$csv = stream_get_contents( $output );
	fclose( $output );

	return is_string( $csv ) ? $csv : '';
}

/**
 * Builds CSV content for admin activity logs.
 *
 * @return string
 */
function cmp_build_admin_logs_csv_content() {
	$logs   = cmp_get_admin_logs( 0 );
	$output = fopen( 'php://temp', 'r+' );

	if ( ! $output ) {
		return '';
	}

	fputcsv( $output, array( 'Timestamp', 'Admin', 'Action', 'Details' ) );

	foreach ( $logs as $log ) {
		fputcsv(
			$output,
			array(
				$log->created_at,
				$log->admin_name ? $log->admin_name : __( 'System', 'class-manager-pro' ),
				cmp_get_admin_log_action_label( $log->action ),
				$log->message ? $log->message : sprintf( __( '%1$s #%2$d', 'class-manager-pro' ), ucfirst( $log->object_type ), (int) $log->object_id ),
			)
		);
	}

	rewind( $output );
	$csv = stream_get_contents( $output );
	fclose( $output );

	return is_string( $csv ) ? $csv : '';
}

/**
 * Builds CSV content for teacher activity logs.
 *
 * @param int $teacher_user_id Teacher user ID.
 * @return string
 */
function cmp_build_teacher_logs_csv_content( $teacher_user_id ) {
	$logs   = cmp_get_teacher_logs( $teacher_user_id, 0 );
	$output = fopen( 'php://temp', 'r+' );

	if ( ! $output ) {
		return '';
	}

	fputcsv( $output, array( 'Timestamp', 'Teacher', 'Action', 'Batch', 'Student', 'Details' ) );

	foreach ( $logs as $log ) {
		fputcsv(
			$output,
			array(
				$log->created_at,
				$log->teacher_name ? $log->teacher_name : __( 'Unknown Teacher', 'class-manager-pro' ),
				cmp_get_teacher_log_action_label( $log->action ),
				$log->batch_name,
				$log->student_name ? $log->student_name . ( $log->student_unique_id ? ' (' . $log->student_unique_id . ')' : '' ) : '',
				$log->message,
			)
		);
	}

	rewind( $output );
	$csv = stream_get_contents( $output );
	fclose( $output );

	return is_string( $csv ) ? $csv : '';
}

/**
 * Renders all-data table rows.
 *
 * @param array $filters Filters.
 * @return string
 */
function cmp_render_all_data_rows( $filters = array() ) {
	$students = cmp_get_students( $filters );

	ob_start();

	if ( empty( $students ) ) {
		echo '<tr><td colspan="8">' . esc_html__( 'No records found.', 'class-manager-pro' ) . '</td></tr>';
		return ob_get_clean();
	}

	foreach ( $students as $student ) {
		$remaining = max( 0, (float) $student->total_fee - (float) $student->paid_fee );
		echo '<tr data-cmp-row-id="student-' . esc_attr( (int) $student->id ) . '">';
		echo '<td>' . esc_html( $student->name ) . '<br><span class="cmp-muted">' . esc_html( $student->unique_id ) . '</span></td>';
		echo '<td>' . esc_html( $student->phone ) . '</td>';
		echo '<td>' . esc_html( $student->email ) . '</td>';
		echo '<td>' . esc_html( $student->class_name ) . '</td>';
		echo '<td>' . esc_html( $student->batch_name ) . '</td>';
		echo '<td>' . esc_html( cmp_format_money( $student->total_fee ) ) . '</td>';
		echo '<td>' . esc_html( cmp_format_money( $student->paid_fee ) ) . '</td>';
		echo '<td>' . esc_html( cmp_format_money( $remaining ) ) . '</td>';
		echo '</tr>';
	}

	return ob_get_clean();
}

/**
 * Renders student table rows.
 *
 * @param array $filters Filters.
 * @return string
 */
function cmp_render_student_rows( $students_or_filters = array() ) {
	if ( is_array( $students_or_filters ) && ! empty( $students_or_filters ) && is_object( reset( $students_or_filters ) ) ) {
		$students = $students_or_filters;
	} else {
		$students = cmp_get_students( (array) $students_or_filters );
	}

	ob_start();

	if ( empty( $students ) ) {
		echo '<tr><td colspan="7">' . esc_html__( 'No students found.', 'class-manager-pro' ) . '</td></tr>';
		return ob_get_clean();
	}

	// Pre-fetch enrollment counts across all batches for these students
	global $wpdb;
	$phone_counts = array();
	$phones       = array_filter( array_unique( wp_list_pluck( $students, 'phone' ) ) );

	if ( ! empty( $phones ) ) {
		$placeholders = implode( ', ', array_fill( 0, count( $phones ), '%s' ) );
		$count_rows   = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT phone, COUNT(*) as cnt, SUM(total_fee) as sum_total, SUM(paid_fee) as sum_paid FROM " . cmp_table( 'students' ) . " WHERE phone IN ($placeholders) GROUP BY phone",
				$phones
			)
		);

		foreach ( (array) $count_rows as $c_row ) {
			$phone_counts[ $c_row->phone ] = array(
				'count'     => (int) $c_row->cnt,
				'sum_total' => (float) $c_row->sum_total,
				'sum_paid'  => (float) $c_row->sum_paid,
			);
		}
	}

	foreach ( $students as $student ) {
		$remaining      = ( ! empty( $student->batch_id ) && (int) $student->batch_id > 0 ) ? max( 0, (float) $student->total_fee - (float) $student->paid_fee ) : 0;
		$payment_status = cmp_get_student_payment_status( $student );
		$batch_label    = cmp_get_student_batch_label( $student );
		$view_url       = cmp_admin_url( 'cmp-students', array( 'action' => 'view', 'id' => (int) $student->id ) );
		$delete_url     = wp_nonce_url(
			admin_url( 'admin-post.php?action=cmp_delete_student&id=' . (int) $student->id ),
			'cmp_delete_student_' . (int) $student->id
		);

		$first_letter = strtoupper( mb_substr( trim( $student->name ), 0, 1 ) );
		$avatar_url   = ! empty( $student->user_id ) ? get_avatar_url( (int) $student->user_id, array( 'size' => 64, 'default' => '404' ) ) : '';

		$batch_count = isset( $phone_counts[ $student->phone ] ) ? (int) $phone_counts[ $student->phone ]['count'] : 1;
		$city_label  = ! empty( $student->city_normalized ) ? $student->city_normalized : ( ! empty( $student->city_original ) ? $student->city_original : '' );

		echo '<tr data-cmp-row-id="student-' . esc_attr( (int) $student->id ) . '">';
		echo '<td><input type="checkbox" class="cmp-student-select" value="' . esc_attr( (int) $student->id ) . '"></td>';

		// Column 1: Student Identity (Avatar/Initial + Name + Unique ID)
		echo '<td>';
		echo '<div class="cmp-student-row-info">';
		echo '<div class="cmp-student-row-avatar" aria-hidden="true">';
		if ( $avatar_url ) {
			echo '<img src="' . esc_url( $avatar_url ) . '" alt="" class="cmp-student-avatar-img" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">';
			echo '<span class="cmp-student-avatar-letter" style="display:none;">' . esc_html( $first_letter ) . '</span>';
		} else {
			echo '<span class="cmp-student-avatar-letter">' . esc_html( $first_letter ) . '</span>';
		}
		echo '</div>';
		echo '<div class="cmp-student-row-meta">';
		echo '<a href="' . esc_url( $view_url ) . '" class="cmp-student-row-name"><strong>' . esc_html( $student->name ) . '</strong></a>';
		echo '<br><span class="cmp-pill cmp-pill-id">' . esc_html( $student->unique_id ) . '</span>';
		echo '</div>';
		echo '</div>';
		echo '</td>';

		// Column 2: Contact & City
		echo '<td>';
		echo '<strong>' . esc_html( $student->phone ) . '</strong>';
		if ( $student->email ) {
			echo '<br><span class="cmp-muted" style="font-size:12px;">' . esc_html( $student->email ) . '</span>';
		}
		if ( $city_label ) {
			echo '<br><span class="cmp-pill" style="background:#f1f5f9; color:#475569; margin-top:2px;">📍 ' . esc_html( $city_label ) . '</span>';
		}
		echo '</td>';

		// Column 3: Enrolled Classes & Batches
		echo '<td>';
		echo '<strong>' . esc_html( $student->class_name ? $student->class_name : __( 'Unassigned', 'class-manager-pro' ) ) . '</strong>';
		echo '<br><span class="cmp-muted">' . esc_html( $batch_label ? $batch_label : __( 'No batch', 'class-manager-pro' ) ) . '</span>';
		if ( $batch_count > 1 ) {
			echo '<br><a href="' . esc_url( $view_url ) . '#classes" class="cmp-pill cmp-pill-multi-batch" title="' . esc_attr( sprintf( __( 'Enrolled in %d batches across the institute', 'class-manager-pro' ), $batch_count ) ) . '">📚 ' . esc_html( sprintf( __( '%d Batches Joined', 'class-manager-pro' ), $batch_count ) ) . '</a>';
		}
		echo '</td>';

		// Column 4: Fee & Balance
		echo '<td>';
		echo '<strong class="cmp-text-success" style="font-size: 13.5px;">' . esc_html( cmp_format_money( $student->paid_fee ) ) . '</strong>';
		if ( $remaining > 0 ) {
			echo '<br><span class="cmp-text-warning" style="font-size: 12px; font-weight:600;">' . esc_html( sprintf( __( 'Due: %s', 'class-manager-pro' ), cmp_format_money( $remaining ) ) ) . '</span>';
		} else {
			echo '<br><span class="cmp-muted" style="font-size: 12px;">' . esc_html__( 'Cleared', 'class-manager-pro' ) . '</span>';
		}
		echo '<br><span class="cmp-status cmp-status-' . esc_attr( $payment_status['key'] ) . '" style="margin-top:2px; display:inline-block;">' . esc_html( $payment_status['label'] ) . '</span>';
		$pending_utr = cmp_get_student_pending_utr( $student );
		if ( $pending_utr ) {
			echo '<br><span class="cmp-pill" style="background:#fef3c7; color:#92400e; font-size:11px; font-weight:600; margin-top:2px; display:inline-block;" title="' . esc_attr__( 'Submitted via Temporary Admission Link', 'class-manager-pro' ) . '">UTR: ' . esc_html( $pending_utr['utr'] ) . '</span>';
		}
		echo '</td>';

		// Column 5: Admission Date & Source
		echo '<td>';
		echo '<span>' . esc_html( ! empty( $student->created_at ) ? date_i18n( get_option( 'date_format' ), strtotime( $student->created_at ) ) : '—' ) . '</span>';
		if ( ! empty( $student->lead_source ) ) {
			echo '<br><span class="cmp-muted" style="font-size:12px;">' . esc_html( ucfirst( $student->lead_source ) ) . '</span>';
		}
		echo '</td>';

		// Column 7: Actions (Essential buttons only - WhatsApp/Email removed)
		echo '<td class="cmp-actions cmp-row-actions-clean">';
		if ( $pending_utr ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block; margin-right:4px;">';
			wp_nonce_field( 'cmp_approve_utr_' . (int) $student->id );
			echo '<input type="hidden" name="action" value="cmp_approve_temp_admission_utr">';
			echo '<input type="hidden" name="student_id" value="' . esc_attr( (int) $student->id ) . '">';
			echo '<input type="hidden" name="batch_id" value="' . esc_attr( (int) $student->batch_id ) . '">';
			echo '<input type="hidden" name="utr_number" value="' . esc_attr( $pending_utr['utr'] ) . '">';
			echo '<input type="hidden" name="return_url" value="' . esc_attr( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) ) ) . '">';
			echo '<input type="hidden" name="return_page" value="cmp-students">';
			echo '<button type="submit" class="button button-small" style="background:#16a34a; border-color:#15803d; color:#fff; font-weight:600;" onclick="return confirm(\'' . esc_js( sprintf( __( 'Approve UTR %s and mark payment complete for %s?', 'class-manager-pro' ), $pending_utr['utr'], $student->name ) ) . '\');">✓ ' . esc_html__( 'Approve UTR', 'class-manager-pro' ) . '</button>';
			echo '</form> ';
		}
		echo '<a class="button button-small button-primary" href="' . esc_url( $view_url ) . '">' . esc_html__( 'View Profile', 'class-manager-pro' ) . '</a> ';
		if ( $remaining > 0 && ! $pending_utr ) {
			echo '<a class="button button-small" href="' . esc_url( $view_url ) . '&profile_tab=overview#cmp-drawer-collect-payment">+ ' . esc_html__( 'Payment', 'class-manager-pro' ) . '</a> ';
		}
		echo '<a class="button button-small" href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit', 'class-manager-pro' ) . '</a> ';
		echo '<a class="button button-small cmp-delete-link" href="' . esc_url( $delete_url ) . '" data-id="' . esc_attr( (int) $student->id ) . '" data-type="student" data-cmp-ajax-delete="1" data-cmp-entity-type="student" data-cmp-entity-id="' . esc_attr( (int) $student->id ) . '" data-cmp-confirm="' . esc_attr__( 'Delete this student?', 'class-manager-pro' ) . '" data-cmp-feedback="#cmp-student-bulk-feedback">' . esc_html__( 'Delete', 'class-manager-pro' ) . '</a>';
		echo '</td>';

		echo '</tr>';
	}

	return ob_get_clean();
}

/**
 * Renders class table rows.
 *
 * @param array $classes Class rows.
 * @return string
 */
function cmp_render_class_rows( $classes = array() ) {
	ob_start();

	if ( empty( $classes ) ) {
		echo '<tr><td colspan="7">' . esc_html__( 'No classes found.', 'class-manager-pro' ) . '</td></tr>';
		return ob_get_clean();
	}

	foreach ( $classes as $row ) {
		$edit_url   = cmp_admin_url( 'cmp-classes', array( 'action' => 'edit', 'id' => (int) $row->id ) );
		$delete_url = wp_nonce_url( admin_url( 'admin-post.php?action=cmp_delete_class&id=' . (int) $row->id ), 'cmp_delete_class_' . (int) $row->id );

		echo '<tr data-cmp-row-id="class-' . esc_attr( (int) $row->id ) . '">';
		echo '<td><input type="checkbox" class="cmp-class-select" value="' . esc_attr( (int) $row->id ) . '"></td>';
		echo '<td>' . esc_html( $row->name ) . '</td>';
		echo '<td>' . esc_html( wp_trim_words( $row->description, 16 ) ) . '</td>';
		echo '<td>' . esc_html( cmp_format_money( $row->total_fee ) ) . '</td>';
		echo '<td>' . esc_html( ! empty( $row->next_course_id ) ? cmp_get_tutor_course_title( (int) $row->next_course_id ) : __( 'Not configured', 'class-manager-pro' ) ) . '</td>';
		echo '<td>' . esc_html( $row->created_at ) . '</td>';
		echo '<td class="cmp-actions">';
		echo '<a href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit', 'class-manager-pro' ) . '</a> ';
		echo '<a class="cmp-delete-link" href="' . esc_url( $delete_url ) . '" data-id="' . esc_attr( (int) $row->id ) . '" data-type="class" data-cmp-ajax-delete="1" data-cmp-entity-type="class" data-cmp-entity-id="' . esc_attr( (int) $row->id ) . '" data-cmp-confirm="' . esc_attr__( 'Delete this class?', 'class-manager-pro' ) . '" data-cmp-feedback="#cmp-class-bulk-feedback">' . esc_html__( 'Delete', 'class-manager-pro' ) . '</a>';
		echo '</td>';
		echo '</tr>';
	}

	return ob_get_clean();
}

/**
 * Renders batch table rows.
 *
 * @param array $batches Batch rows.
 * @return string
 */
function cmp_render_batch_rows( $batches = array() ) {
	ob_start();

	if ( empty( $batches ) ) {
		echo '<tr><td colspan="10">' . esc_html__( 'No batches found.', 'class-manager-pro' ) . '</td></tr>';
		return ob_get_clean();
	}

	foreach ( $batches as $row ) {
		$view_url       = cmp_admin_url( 'cmp-batches', array( 'action' => 'view', 'id' => (int) $row->id ) );
		$edit_url       = cmp_admin_url( 'cmp-batches', array( 'action' => 'edit', 'id' => (int) $row->id ) );
		$import_row_url = cmp_admin_url( 'cmp-razorpay-import', array( 'class_id' => (int) $row->class_id, 'batch_id' => (int) $row->id, 'razorpay_page_id' => $row->razorpay_page_id ) );
		$delete_url     = wp_nonce_url( admin_url( 'admin-post.php?action=cmp_delete_batch&id=' . (int) $row->id ), 'cmp_delete_batch_' . (int) $row->id );
		$course_title   = ! empty( $row->course_id ) ? cmp_get_tutor_course_title( (int) $row->course_id ) : __( 'Not linked', 'class-manager-pro' );

		echo '<tr data-cmp-row-id="batch-' . esc_attr( (int) $row->id ) . '">';
		echo '<td><input type="checkbox" class="cmp-batch-select" value="' . esc_attr( (int) $row->id ) . '"></td>';
		echo '<td>' . esc_html( $row->batch_name ) . '</td>';
		echo '<td>' . esc_html( $row->class_name ) . '</td>';
		echo '<td>' . esc_html( cmp_get_teacher_label( (int) $row->teacher_user_id ) ) . '</td>';
		echo '<td>' . esc_html( $course_title ) . '</td>';
		echo '<td>' . esc_html( $row->razorpay_page_id ? $row->razorpay_page_id : __( 'Not set', 'class-manager-pro' ) ) . '</td>';
		echo '<td>' . esc_html( number_format_i18n( $row->student_count ) ) . '</td>';
		echo '<td>' . esc_html( $row->start_date ? $row->start_date : __( 'Not set', 'class-manager-pro' ) ) . '</td>';
		echo '<td><span class="cmp-status cmp-status-' . esc_attr( $row->status ) . '" data-cmp-status-badge="batch-' . esc_attr( (int) $row->id ) . '">' . esc_html( ucfirst( $row->status ) ) . '</span></td>';
		echo '<td class="cmp-actions">';
		echo '<a href="' . esc_url( $view_url ) . '">' . esc_html__( 'View Batch', 'class-manager-pro' ) . '</a> ';
		echo '<a href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit', 'class-manager-pro' ) . '</a> ';
		echo '<a href="' . esc_url( $import_row_url ) . '">' . esc_html__( 'Import', 'class-manager-pro' ) . '</a> ';
		echo '<a class="cmp-delete-link" href="' . esc_url( $delete_url ) . '" data-id="' . esc_attr( (int) $row->id ) . '" data-type="batch" data-cmp-ajax-delete="1" data-cmp-entity-type="batch" data-cmp-entity-id="' . esc_attr( (int) $row->id ) . '" data-cmp-confirm="' . esc_attr__( 'Delete this batch?', 'class-manager-pro' ) . '" data-cmp-feedback="#cmp-batch-bulk-feedback">' . esc_html__( 'Delete', 'class-manager-pro' ) . '</a>';
		echo '</td>';
		echo '</tr>';
	}

	return ob_get_clean();
}

/**
 * Renders payment table rows.
 *
 * @param array  $payments Payment rows.
 * @param string $page_slug Page slug.
 * @return string
 */
function cmp_render_payment_rows( $payments = array(), $page_slug = 'cmp-payments' ) {
	$is_trash      = 'cmp-payments-trash' === $page_slug;
	$empty_message = $is_trash ? __( 'Trash is empty.', 'class-manager-pro' ) : __( 'No payments found.', 'class-manager-pro' );

	ob_start();

	if ( empty( $payments ) ) {
		echo '<tr><td colspan="' . esc_attr( $is_trash ? 8 : 9 ) . '">' . esc_html( $empty_message ) . '</td></tr>';
		return ob_get_clean();
	}

	foreach ( $payments as $payment ) {
		$view_url         = cmp_get_payment_view_url( (int) $payment->id, $page_slug );
		$edit_url         = cmp_get_payment_edit_url( (int) $payment->id, 'cmp-payments' );
		$delete_url       = cmp_get_payment_delete_url( (int) $payment->id, 'cmp-payments' );
		$restore_url      = cmp_get_payment_restore_url( (int) $payment->id, 'cmp-payments' );
		$force_delete_url = cmp_get_payment_force_delete_url( (int) $payment->id, 'cmp-payments-trash' );

		echo '<tr data-cmp-row-id="payment-' . esc_attr( (int) $payment->id ) . '">';

		if ( ! $is_trash ) {
			echo '<td><input type="checkbox" class="cmp-payment-select" value="' . esc_attr( (int) $payment->id ) . '"></td>';
		}

		echo '<td>#' . esc_html( (int) $payment->id ) . '</td>';
		echo '<td>' . esc_html( $payment->student_name ? $payment->student_name : __( 'Unknown student', 'class-manager-pro' ) ) . '<br><span class="cmp-muted">' . esc_html( $payment->student_unique_id ) . '</span></td>';
		echo '<td>' . esc_html( $payment->class_name ? $payment->class_name : __( 'Unassigned', 'class-manager-pro' ) ) . '<br><span class="cmp-muted">' . esc_html( $payment->batch_name ? $payment->batch_name : __( 'Not assigned', 'class-manager-pro' ) ) . '</span></td>';
		echo '<td>' . esc_html( cmp_format_money( $payment->amount ) );

		if ( cmp_payment_has_gateway_charge( $payment ) ) {
			echo '<br><span class="cmp-muted">' . esc_html( sprintf( __( 'Net %s', 'class-manager-pro' ), cmp_format_money( cmp_get_payment_display_total( $payment ) ) ) ) . '</span>';
		}

		echo '</td>';
		echo '<td>' . esc_html( ucfirst( $payment->payment_mode ) ) . '</td>';
		echo '<td>' . esc_html( $payment->transaction_id ? $payment->transaction_id : __( 'Not set', 'class-manager-pro' ) ) . '</td>';
		echo '<td>' . esc_html( $payment->payment_date ) . '</td>';
		echo '<td class="cmp-actions">';
		echo '<a href="' . esc_url( $view_url ) . '">' . esc_html__( 'View', 'class-manager-pro' ) . '</a> ';

		if ( ! $is_trash ) {
			echo '<a href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit', 'class-manager-pro' ) . '</a> ';
			echo '<a class="cmp-delete-link" href="' . esc_url( $delete_url ) . '" data-id="' . esc_attr( (int) $payment->id ) . '" data-type="payment" data-cmp-ajax-delete="1" data-cmp-entity-type="payment" data-cmp-entity-id="' . esc_attr( (int) $payment->id ) . '" data-cmp-confirm="' . esc_attr__( 'Move this payment to Trash?', 'class-manager-pro' ) . '" data-cmp-feedback="#cmp-payment-bulk-feedback">' . esc_html__( 'Move to Trash', 'class-manager-pro' ) . '</a>';
		} else {
			echo '<form method="post" action="' . esc_url( $restore_url ) . '" class="cmp-inline-form" data-cmp-confirm="' . esc_attr__( 'Restore this payment?', 'class-manager-pro' ) . '"><button type="submit" class="button button-primary">' . esc_html__( 'Restore', 'class-manager-pro' ) . '</button></form> ';
			echo '<form method="post" action="' . esc_url( $force_delete_url ) . '" class="cmp-inline-form" data-cmp-confirm="' . esc_attr__( 'Permanently delete this payment? This cannot be undone.', 'class-manager-pro' ) . '"><button type="submit" class="button">' . esc_html__( 'Delete Permanently', 'class-manager-pro' ) . '</button></form>';
		}

		echo '</td>';
		echo '</tr>';
	}

	return ob_get_clean();
}

/**
 * Indicates whether the current request is an AJAX request.
 *
 * @return bool
 */
function cmp_is_ajax_request() {
	return wp_doing_ajax() || ( ! empty( $_REQUEST['cmp_ajax'] ) && '1' === (string) $_REQUEST['cmp_ajax'] );
}

/**
 * AJAX handler for All Data filtering.
 */
function cmp_ajax_filter_all_data() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	wp_send_json_success(
		array(
			'html' => cmp_render_all_data_rows( cmp_read_student_filters() ),
		)
	);
}

/**
 * AJAX handler for Students filtering.
 */
function cmp_ajax_filter_students() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	$filters  = cmp_read_student_filters( $_POST );
	$paged    = max( 1, absint( cmp_field( $_POST, 'paged', 1 ) ) );
	$per_page = cmp_get_default_per_page();
	$total    = cmp_get_students_count( $filters );
	$pagination = cmp_get_pagination_data( $total, $paged, $per_page );
	$rows     = cmp_get_students(
		array_merge(
			$filters,
			array(
				'limit'  => $pagination['per_page'],
				'offset' => $pagination['offset'],
			)
		)
	);
	$page_slug = cmp_clean_return_page( cmp_field( $_POST, 'page', 'cmp-students' ), 'cmp-students' );
	$pagination_args = $filters;

	if ( ! empty( $_POST['tab'] ) ) {
		$pagination_args['tab'] = sanitize_key( cmp_field( $_POST, 'tab' ) );
	}

	$previous_page = isset( $_GET['page'] ) ? $_GET['page'] : null;
	$_GET['page']   = $page_slug;
	ob_start();
	?>
	<section class="cmp-panel">
		<div class="cmp-table-scroll">
			<table class="widefat striped">
				<thead>
					<tr>
						<th><input type="checkbox" id="cmp-student-select-all" data-cmp-select-all=".cmp-student-select"></th>
						<th><?php esc_html_e( 'Name', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Phone', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Email', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Class', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Batch', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Total Fee', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Paid Fee', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Pending Fee', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Payment Status', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Status', 'class-manager-pro' ); ?></th>
						<th><?php esc_html_e( 'Actions', 'class-manager-pro' ); ?></th>
					</tr>
				</thead>
				<tbody class="cmp-student-results">
					<?php echo cmp_render_student_rows( $rows ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</tbody>
			</table>
		</div>
		<?php cmp_render_pagination( $pagination, $pagination_args ); ?>
	</section>
	<?php
	$html = ob_get_clean();
	if ( null === $previous_page ) {
		unset( $_GET['page'] );
	} else {
		$_GET['page'] = $previous_page;
	}

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}

/**
 * AJAX handler for Classes filtering / refresh.
 */
function cmp_ajax_filter_classes() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	wp_send_json_success(
		array(
			'html' => cmp_render_class_rows( cmp_get_classes() ),
		)
	);
}

/**
 * AJAX handler for Batches filtering / refresh.
 */
function cmp_ajax_filter_batches() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	wp_send_json_success(
		array(
			'html' => cmp_render_batch_rows( cmp_get_batches_with_metrics() ),
		)
	);
}

/**
 * AJAX handler for Payments filtering / refresh.
 */
function cmp_ajax_filter_payments() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	$page_slug = sanitize_key( cmp_field( $_POST, 'page_slug', 'cmp-payments' ) );
	$filters   = array(
		'search'            => sanitize_text_field( cmp_field( $_POST, 'search' ) ),
		'payment_mode'      => sanitize_key( cmp_field( $_POST, 'payment_mode' ) ),
		'balance_status'    => sanitize_key( cmp_field( $_POST, 'balance_status' ) ),
		'assignment_status' => sanitize_key( cmp_field( $_POST, 'assignment_status' ) ),
		'deleted_status'    => 'cmp-payments-trash' === $page_slug ? 'trash' : 'active',
	);
	$paged    = max( 1, absint( cmp_field( $_POST, 'paged', 1 ) ) );
	$per_page = cmp_get_default_per_page();
	$pagination = cmp_get_pagination_data( cmp_get_payments_count( $filters ), $paged, $per_page );
	$payments = cmp_get_payments(
		array_merge(
			$filters,
			array(
				'limit'  => $pagination['per_page'],
				'offset' => $pagination['offset'],
			)
		)
	);
	ob_start();
	cmp_render_payment_list_section( $payments, $pagination, $filters, $page_slug );
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}

/**
 * AJAX handler for interested student table refreshes.
 */
function cmp_ajax_filter_interested_students() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	$filters = array(
		'search'           => sanitize_text_field( cmp_field( $_POST, 'search' ) ),
		'class_id'         => absint( cmp_field( $_POST, 'class_id', 0 ) ),
		'batch_id'         => absint( cmp_field( $_POST, 'batch_id', 0 ) ),
		'follow_up_status' => sanitize_key( cmp_field( $_POST, 'follow_up_status', '' ) ),
		'email_status'     => sanitize_key( cmp_field( $_POST, 'email_status', '' ) ),
		'whatsapp_status'  => sanitize_key( cmp_field( $_POST, 'whatsapp_status', '' ) ),
	);
	$paged    = max( 1, absint( cmp_field( $_POST, 'paged', 1 ) ) );
	$per_page = cmp_get_default_per_page();
	$total    = cmp_get_interested_students_count( $filters );
	$pagination = cmp_get_pagination_data( $total, $paged, $per_page );
	$rows     = cmp_get_interested_students(
		array_merge(
			$filters,
			array(
				'limit'  => $pagination['per_page'],
				'offset' => $pagination['offset'],
			)
		)
	);
	$page_slug = cmp_clean_return_page( cmp_field( $_POST, 'page', 'cmp-interested-students' ), 'cmp-interested-students' );
	$pagination_args = $filters;

	if ( 'interested' === sanitize_key( cmp_field( $_POST, 'tab', '' ) ) ) {
		$pagination_args['tab'] = 'interested';
	}

	$previous_page = isset( $_GET['page'] ) ? $_GET['page'] : null;
	$_GET['page']   = $page_slug;
	ob_start();
	?>
	<?php echo cmp_render_interested_students_table( $rows, __( 'No interested students match the current filters.', 'class-manager-pro' ), array( 'return_page' => 'cmp-interested-students', 'return_args' => array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php cmp_render_pagination( $pagination, $pagination_args ); ?>
	<?php
	$html = ob_get_clean();
	if ( null === $previous_page ) {
		unset( $_GET['page'] );
	} else {
		$_GET['page'] = $previous_page;
	}

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}

/**
 * Returns CSV content for an entity type.
 *
 * @param string $entity_type Entity type.
 * @param array  $ids Entity IDs.
 * @return string
 */
function cmp_get_admin_entity_csv_content( $entity_type, $ids ) {
	switch ( sanitize_key( $entity_type ) ) {
		case 'class':
			return cmp_build_classes_csv_content( $ids );

		case 'batch':
			return cmp_build_batches_csv_content( $ids );

		case 'student':
			return cmp_build_students_csv_content( $ids );
	}

	return '';
}

/**
 * Returns the CSV filename for an entity type.
 *
 * @param string $entity_type Entity type.
 * @return string
 */
function cmp_get_admin_entity_export_filename( $entity_type ) {
	switch ( sanitize_key( $entity_type ) ) {
		case 'class':
			return 'class-manager-pro-selected-classes-' . gmdate( 'Y-m-d' ) . '.csv';

		case 'batch':
			return 'class-manager-pro-selected-batches-' . gmdate( 'Y-m-d' ) . '.csv';

		case 'student':
			return 'class-manager-pro-selected-students-' . gmdate( 'Y-m-d' ) . '.csv';
	}

	return 'class-manager-pro-export-' . gmdate( 'Y-m-d' ) . '.csv';
}

/**
 * Returns a human message for deleted entities.
 *
 * @param string $entity_type Entity type.
 * @param int    $deleted_count Deleted count.
 * @return string
 */
function cmp_get_admin_entity_delete_message( $entity_type, $deleted_count ) {
	$deleted_count = absint( $deleted_count );

	switch ( sanitize_key( $entity_type ) ) {
		case 'class':
			return sprintf( _n( '%d class deleted.', '%d classes deleted.', $deleted_count, 'class-manager-pro' ), $deleted_count );

		case 'batch':
			return sprintf( _n( '%d batch deleted.', '%d batches deleted.', $deleted_count, 'class-manager-pro' ), $deleted_count );

		case 'student':
			return sprintf( _n( '%d student deleted.', '%d students deleted.', $deleted_count, 'class-manager-pro' ), $deleted_count );

		case 'payment':
			return sprintf( _n( '%d payment moved to Trash.', '%d payments moved to Trash.', $deleted_count, 'class-manager-pro' ), $deleted_count );
	}

	return sprintf( _n( '%d record deleted.', '%d records deleted.', $deleted_count, 'class-manager-pro' ), $deleted_count );
}

/**
 * Deletes an entity by type.
 *
 * @param string $entity_type Entity type.
 * @param int    $entity_id Entity ID.
 * @return true|WP_Error
 */
function cmp_delete_admin_entity( $entity_type, $entity_id ) {
	cmp_flush_dashboard_cache();

	switch ( sanitize_key( $entity_type ) ) {
		case 'class':
			return cmp_delete_class( $entity_id );

		case 'batch':
			return cmp_delete_batch( $entity_id );

		case 'student':
			return cmp_delete_student( $entity_id );

		case 'payment':
			return cmp_delete_payment( $entity_id );
	}

	return new WP_Error( 'cmp_invalid_entity_type', __( 'Invalid entity type.', 'class-manager-pro' ) );
}

/**
 * AJAX delete handler for classes, batches, students, and payments.
 *
 * @return void
 */
function cmp_delete_item() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_delete_nonce', 'nonce' );

	$entity_id   = absint( cmp_field( $_POST, 'id', 0 ) );
	$entity_type = sanitize_key( cmp_field( $_POST, 'type' ) );

	if ( ! $entity_id || ! in_array( $entity_type, array( 'student', 'batch', 'class', 'payment' ), true ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid delete request.', 'class-manager-pro' ),
			),
			400
		);
	}

	$result = cmp_delete_admin_entity( $entity_type, $entity_id );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message'     => cmp_get_admin_entity_delete_message( $entity_type, 1 ),
			'deleted_row' => $entity_type . '-' . $entity_id,
			'entity_type' => $entity_type,
		)
	);
}

/**
 * Sends follow-up emails to a list of students.
 *
 * @param array $student_ids Student IDs.
 * @return array
 */
function cmp_bulk_send_student_emails( $student_ids ) {
	$students = cmp_get_students_by_ids( $student_ids );
	$summary  = array(
		'sent'    => 0,
		'skipped' => 0,
		'failed'  => 0,
	);

	foreach ( $students as $student ) {
		if ( empty( $student->email ) ) {
			++$summary['skipped'];
			continue;
		}

		$result = cmp_send_fee_reminder( $student, 'email', cmp_build_fee_reminder_message( $student, 'email' ) );

		if ( ! empty( $result['success'] ) ) {
			cmp_log_reminder( $student, 'email', 'sent', $result['message'] );
			++$summary['sent'];
			continue;
		}

		cmp_log_reminder( $student, 'email', 'failed', isset( $result['message'] ) ? $result['message'] : '' );
		++$summary['failed'];
	}

	return $summary;
}

/**
 * Clears pending fee balances for a list of students by inserting manual payments.
 *
 * @param array $student_ids Student IDs.
 * @return array
 */
function cmp_bulk_clear_student_payments( $student_ids ) {
	$students = cmp_get_students_by_ids( $student_ids );
	$summary  = array(
		'cleared'      => 0,
		'already_paid' => 0,
		'failed'       => 0,
	);

	foreach ( $students as $student ) {
		$balance = max( 0, (float) $student->total_fee - (float) $student->paid_fee );

		if ( $balance <= 0 ) {
			++$summary['already_paid'];
			continue;
		}

		$result = cmp_insert_payment(
			array(
				'student_id'     => (int) $student->id,
				'class_id'       => (int) $student->class_id,
				'batch_id'       => (int) $student->batch_id,
				'amount'         => $balance,
				'payment_mode'   => 'manual',
				'transaction_id' => '',
				'payment_date'   => cmp_current_datetime(),
			)
		);

		if ( is_wp_error( $result ) ) {
			++$summary['failed'];
			continue;
		}

		++$summary['cleared'];
	}

	return $summary;
}

/**
 * Updates the status for a list of students.
 *
 * @param array  $student_ids Student IDs.
 * @param string $status Target status.
 * @return int
 */
function cmp_bulk_update_student_status( $student_ids, $status ) {
	global $wpdb;

	$students = cmp_get_students_by_ids( $student_ids );
	$updated  = 0;
	$status   = cmp_clean_enum( $status, cmp_student_statuses(), 'active' );

	foreach ( $students as $student ) {
		$result = $wpdb->update(
			cmp_table( 'students' ),
			array(
				'status' => $status,
			),
			array(
				'id' => (int) $student->id,
			),
			array( '%s' ),
			array( '%d' )
		);

		if ( false !== $result ) {
			cmp_log_activity(
				array(
					'student_id' => (int) $student->id,
					'batch_id'   => (int) $student->batch_id,
					'class_id'   => (int) $student->class_id,
					'action'     => 'student_updated',
					'message'    => sprintf(
						/* translators: 1: student name 2: status */
						__( 'Student "%1$s" status changed to %2$s.', 'class-manager-pro' ),
						$student->name,
						ucfirst( $status )
					),
				)
			);
			++$updated;
		}
	}

	return $updated;
}

/**
 * Updates the status for a list of batches.
 *
 * @param array  $batch_ids Batch IDs.
 * @param string $status Target status.
 * @return int
 */
function cmp_bulk_update_batch_status( $batch_ids, $status ) {
	$batches = cmp_get_batches_by_ids( $batch_ids );
	$updated = 0;

	foreach ( $batches as $batch ) {
		$result = cmp_update_batch(
			(int) $batch->id,
			array(
				'class_id'         => (int) $batch->class_id,
				'batch_name'       => $batch->batch_name,
				'course_id'        => (int) $batch->course_id,
				'start_date'       => $batch->start_date,
				'fee_due_date'     => $batch->fee_due_date,
				'status'           => $status,
				'razorpay_link'    => $batch->razorpay_link,
				'batch_fee'        => (float) $batch->batch_fee,
				'is_free'          => (int) $batch->is_free,
				'teacher_user_id'  => (int) $batch->teacher_user_id,
				'intake_limit'     => (int) $batch->intake_limit,
				'class_days'       => $batch->class_days,
				'manual_income'    => (float) $batch->manual_income,
				'razorpay_page_id' => $batch->razorpay_page_id,
			)
		);

		if ( ! is_wp_error( $result ) ) {
			++$updated;
		}
	}

	return $updated;
}

/**
 * Processes admin entity AJAX actions.
 *
 * @param string $forced_entity_type Optional forced entity type.
 * @return void
 */
function cmp_process_admin_entity_ajax_action( $forced_entity_type = '' ) {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	$entity_type = $forced_entity_type ? sanitize_key( $forced_entity_type ) : sanitize_key( cmp_field( $_POST, 'entity_type' ) );
	$task        = sanitize_key( cmp_field( $_POST, 'task', cmp_field( $_POST, 'bulk_action' ) ) );
	$ids_source  = isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : ( isset( $_POST['student_ids'] ) ? wp_unslash( $_POST['student_ids'] ) : array() );
	$entity_ids  = cmp_clean_absint_array( $ids_source );

	if ( empty( $entity_ids ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Please select at least one record.', 'class-manager-pro' ),
			),
			400
		);
	}

	if ( in_array( $task, array( 'change_batch', 'move_to_batch' ), true ) ) {
		if ( 'student' !== $entity_type ) {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is not supported for the selected entity.', 'class-manager-pro' ),
				),
				400
			);
		}

		$target_batch = cmp_get_sync_target_batch( absint( cmp_field( $_POST, 'target_class_id', 0 ) ), absint( cmp_field( $_POST, 'target_batch_id', 0 ) ) );

		if ( is_wp_error( $target_batch ) ) {
			wp_send_json_error(
				array(
					'message' => $target_batch->get_error_message(),
				),
				400
			);
		}

		$students = cmp_get_students_by_ids( $entity_ids );
		$updated  = 0;

		foreach ( $students as $student ) {
			$result = cmp_update_student(
				(int) $student->id,
				array(
					'name'      => $student->name,
					'phone'     => $student->phone,
					'email'     => $student->email,
					'class_id'  => (int) $target_batch->class_id,
					'batch_id'  => (int) $target_batch->id,
					'total_fee' => (float) $student->total_fee,
					'paid_fee'  => (float) $student->paid_fee,
					'status'    => $student->status,
					'notes'     => $student->notes,
				)
			);

			if ( ! is_wp_error( $result ) ) {
				++$updated;
			}
		}

		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: %d: updated students */
					_n( '%d student moved to the selected batch.', '%d students moved to the selected batch.', $updated, 'class-manager-pro' ),
					$updated
				),
				'entity_type' => 'student',
			)
		);
	}

	if ( 'send_mail' === $task ) {
		if ( 'student' !== $entity_type ) {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is not supported for the selected entity.', 'class-manager-pro' ),
				),
				400
			);
		}

		$summary = cmp_bulk_send_student_emails( $entity_ids );
		$message = sprintf(
			/* translators: %d: email recipients */
			__( 'Emails sent to %d users.', 'class-manager-pro' ),
			(int) $summary['sent']
		);

		if ( $summary['skipped'] > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: skipped students */
				_n( '%d student skipped because email is missing.', '%d students skipped because email is missing.', $summary['skipped'], 'class-manager-pro' ),
				(int) $summary['skipped']
			);
		}

		if ( $summary['failed'] > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: failed students */
				_n( '%d email failed.', '%d emails failed.', $summary['failed'], 'class-manager-pro' ),
				(int) $summary['failed']
			);
		}

		wp_send_json_success(
			array(
				'message'     => $message,
				'entity_type' => 'student',
			)
		);
	}

	if ( 'send_whatsapp' === $task ) {
		if ( 'student' !== $entity_type ) {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is only supported for students.', 'class-manager-pro' ),
				),
				400
			);
		}

		$students = cmp_get_students_by_ids( $entity_ids );
		$sent     = 0;
		$failed   = 0;
		$skipped  = 0;

		foreach ( $students as $student ) {
			if ( empty( $student->phone ) ) {
				++$skipped;
				continue;
			}

			$batch  = ! empty( $student->batch_id ) ? cmp_get_batch( (int) $student->batch_id ) : null;
			$result = function_exists( 'cmp_maybe_send_direct_whatsapp_welcome' ) ? cmp_maybe_send_direct_whatsapp_welcome( $student, $batch ) : false;

			if ( false === $result ) {
				wp_send_json_error(
					array(
						'message' => __( 'WhatsApp API delivery is disabled in Settings. Please enable it under Settings > WhatsApp API.', 'class-manager-pro' ),
					),
					400
				);
			}

			if ( ! empty( $result['success'] ) ) {
				++$sent;
			} else {
				++$failed;
			}
		}

		$message = sprintf(
			/* translators: %d: count */
			__( 'WhatsApp API messages sent to %d students.', 'class-manager-pro' ),
			$sent
		);

		if ( $skipped > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: count */
				_n( '%d skipped (missing phone).', '%d skipped (missing phone).', $skipped, 'class-manager-pro' ),
				$skipped
			);
		}

		if ( $failed > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: count */
				_n( '%d failed delivery.', '%d failed delivery.', $failed, 'class-manager-pro' ),
				$failed
			);
		}

		wp_send_json_success(
			array(
				'message'     => $message,
				'entity_type' => 'student',
			)
		);
	}

	if ( 'clear_payment' === $task ) {
		if ( 'student' !== $entity_type ) {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is not supported for the selected entity.', 'class-manager-pro' ),
				),
				400
			);
		}

		$summary = cmp_bulk_clear_student_payments( $entity_ids );
		$message = sprintf(
			/* translators: %d: cleared students */
			_n( 'Payment cleared for %d student.', 'Payments cleared for %d students.', $summary['cleared'], 'class-manager-pro' ),
			(int) $summary['cleared']
		);

		if ( $summary['already_paid'] > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: already paid students */
				_n( '%d student was already fully paid.', '%d students were already fully paid.', $summary['already_paid'], 'class-manager-pro' ),
				(int) $summary['already_paid']
			);
		}

		if ( $summary['failed'] > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: failed students */
				_n( '%d student could not be updated.', '%d students could not be updated.', $summary['failed'], 'class-manager-pro' ),
				(int) $summary['failed']
			);
		}

		wp_send_json_success(
			array(
				'message'     => $message,
				'entity_type' => 'student',
			)
		);
	}

	if ( 'send_whatsapp' === $task ) {
		if ( 'student' !== $entity_type ) {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is only supported for students.', 'class-manager-pro' ),
				),
				400
			);
		}

		$students = cmp_get_students_by_ids( $entity_ids );
		$sent     = 0;
		$failed   = 0;
		$skipped  = 0;

		foreach ( $students as $student ) {
			if ( empty( $student->phone ) ) {
				++$skipped;
				continue;
			}

			$batch  = ! empty( $student->batch_id ) ? cmp_get_batch( (int) $student->batch_id ) : null;
			$result = function_exists( 'cmp_maybe_send_direct_whatsapp_welcome' ) ? cmp_maybe_send_direct_whatsapp_welcome( $student, $batch ) : false;

			if ( false === $result ) {
				wp_send_json_error(
					array(
						'message' => __( 'WhatsApp API delivery is disabled in Settings. Please enable it under Settings > WhatsApp API.', 'class-manager-pro' ),
					),
					400
				);
			}

			if ( ! empty( $result['success'] ) ) {
				++$sent;
			} else {
				++$failed;
			}
		}

		$message = sprintf(
			/* translators: %d: count */
			__( 'WhatsApp API messages sent to %d students.', 'class-manager-pro' ),
			$sent
		);

		if ( $skipped > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: count */
				_n( '%d skipped (missing phone).', '%d skipped (missing phone).', $skipped, 'class-manager-pro' ),
				$skipped
			);
		}

		if ( $failed > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: count */
				_n( '%d failed delivery.', '%d failed delivery.', $failed, 'class-manager-pro' ),
				$failed
			);
		}

		wp_send_json_success(
			array(
				'message'     => $message,
				'entity_type' => 'student',
			)
		);
	}

	if ( 'change_status' === $task ) {
		$target_status = sanitize_key( cmp_field( $_POST, 'target_status' ) );

		if ( 'student' === $entity_type ) {
			if ( ! in_array( $target_status, cmp_student_statuses(), true ) ) {
				wp_send_json_error(
					array(
						'message' => __( 'Choose a valid student status.', 'class-manager-pro' ),
					),
					400
				);
			}

			$updated = cmp_bulk_update_student_status( $entity_ids, $target_status );
		} elseif ( 'batch' === $entity_type ) {
			if ( ! in_array( $target_status, cmp_batch_statuses(), true ) ) {
				wp_send_json_error(
					array(
						'message' => __( 'Choose a valid batch status.', 'class-manager-pro' ),
					),
					400
				);
			}

			$updated = cmp_bulk_update_batch_status( $entity_ids, $target_status );
		} else {
			wp_send_json_error(
				array(
					'message' => __( 'This bulk action is not supported for the selected entity.', 'class-manager-pro' ),
				),
				400
			);
		}

		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: %d: updated records */
					_n( '%d record updated.', '%d records updated.', $updated, 'class-manager-pro' ),
					$updated
				),
				'entity_type'          => $entity_type,
				'updated_rows'         => array_map(
					static function ( $entity_id ) use ( $entity_type ) {
						return sanitize_key( $entity_type ) . '-' . absint( $entity_id );
					},
					$entity_ids
				),
				'updated_status'       => $target_status,
				'updated_status_label' => ucfirst( $target_status ),
			)
		);
	}

	if ( 'export' === $task ) {
		$csv = cmp_get_admin_entity_csv_content( $entity_type, $entity_ids );

		if ( '' === $csv ) {
			wp_send_json_error(
				array(
					'message' => __( 'Could not export the selected records.', 'class-manager-pro' ),
				),
				500
			);
		}

		wp_send_json_success(
			array(
				'message'  => __( 'Export ready.', 'class-manager-pro' ),
				'filename' => cmp_get_admin_entity_export_filename( $entity_type ),
				'csv'      => $csv,
			)
		);
	}

	if ( 'delete' === $task ) {
		$deleted         = 0;
		$deleted_rows    = array();
		$failed_messages = array();

		foreach ( $entity_ids as $entity_id ) {
			$result = cmp_delete_admin_entity( $entity_type, $entity_id );

			if ( is_wp_error( $result ) ) {
				$failed_messages[] = $result->get_error_message();
				continue;
			}

			++$deleted;
			$deleted_rows[] = sanitize_key( $entity_type ) . '-' . absint( $entity_id );
		}

		if ( ! $deleted ) {
			wp_send_json_error(
				array(
					'message' => ! empty( $failed_messages ) ? $failed_messages[0] : __( 'Could not delete the selected records.', 'class-manager-pro' ),
				),
				400
			);
		}

		$message = cmp_get_admin_entity_delete_message( $entity_type, $deleted );

		if ( count( $failed_messages ) > 0 ) {
			$message .= ' ' . sprintf(
				/* translators: %d: skipped records */
				_n( '%d record skipped.', '%d records skipped.', count( $failed_messages ), 'class-manager-pro' ),
				count( $failed_messages )
			);
			$message .= ' ' . $failed_messages[0];
		}

		wp_send_json_success(
			array(
				'message'      => $message,
				'deleted_rows' => $deleted_rows,
				'entity_type'  => $entity_type,
			)
		);
	}

	wp_send_json_error(
		array(
			'message' => __( 'Invalid bulk action.', 'class-manager-pro' ),
		),
		400
	);
}

/**
 * AJAX handler for admin entity actions.
 */
function cmp_ajax_admin_entity_action() {
	cmp_process_admin_entity_ajax_action();
}

/**
 * AJAX handler for student bulk actions.
 */
function cmp_ajax_bulk_student_action() {
	cmp_process_admin_entity_ajax_action( 'student' );
}

/**
 * Exports students/all-data/payments as CSV.
 */
function cmp_handle_csv_export() {
	if ( ! isset( $_GET['cmp_export'] ) ) {
		return;
	}

	cmp_require_manage_options();

	$type = sanitize_key( cmp_field( $_GET, 'cmp_export' ) );

	if ( ! in_array( $type, array( 'all-data', 'students', 'payments', 'classes', 'admin-logs', 'teacher-logs' ), true ) ) {
		return;
	}

	check_admin_referer( 'cmp_export_' . $type );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=class-manager-pro-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );

	$output = fopen( 'php://output', 'w' );

	if ( 'admin-logs' === $type ) {
		fwrite( $output, cmp_build_admin_logs_csv_content() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		fclose( $output );
		exit;
	} elseif ( 'teacher-logs' === $type ) {
		fwrite( $output, cmp_build_teacher_logs_csv_content( absint( cmp_field( $_GET, 'teacher_user_id', 0 ) ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		fclose( $output );
		exit;
	} elseif ( 'classes' === $type ) {
		fputcsv( $output, array( 'Class Name', 'Description', 'Default Fee', 'Created' ) );
		$classes = cmp_get_classes();

		foreach ( $classes as $class ) {
			fputcsv(
				$output,
				array(
					$class->name,
					$class->description,
					$class->total_fee,
					$class->created_at,
				)
			);
		}
	} elseif ( 'payments' === $type ) {
		fputcsv( $output, array( 'Payment ID', 'Student Name', 'Student ID', 'Phone', 'Email', 'Class', 'Batch', 'Student Fee', 'Student Fee (Stored)', 'Razorpay Commission', 'Net Amount Received', 'Payment Mode', 'Transaction ID', 'Date' ) );
		$payments = cmp_get_payments(
			array(
				'search'           => sanitize_text_field( cmp_field( $_GET, 'search' ) ),
				'payment_mode'   => sanitize_key( cmp_field( $_GET, 'payment_mode' ) ),
				'balance_status' => sanitize_key( cmp_field( $_GET, 'balance_status' ) ),
				'assignment_status' => sanitize_key( cmp_field( $_GET, 'assignment_status' ) ),
			)
		);

		foreach ( $payments as $payment ) {
			fputcsv(
				$output,
				array(
					$payment->id,
					$payment->student_name,
					$payment->student_unique_id,
					$payment->student_phone,
					$payment->student_email,
					$payment->class_name,
					$payment->batch_name,
					$payment->amount,
					isset( $payment->original_amount ) ? $payment->original_amount : $payment->amount,
					isset( $payment->charge_amount ) ? $payment->charge_amount : 0,
					isset( $payment->final_amount ) ? $payment->final_amount : $payment->amount,
					$payment->payment_mode,
					$payment->transaction_id,
					$payment->payment_date,
				)
			);
		}
	} else {
		fputcsv( $output, array( 'Student ID', 'Student Name', 'Phone', 'Email', 'Class', 'Batch', 'Total Fee', 'Paid Fee', 'Remaining Fee', 'Status' ) );
		$students = cmp_get_students( cmp_read_student_filters( $_GET ) );

		foreach ( $students as $student ) {
			fputcsv(
				$output,
				array(
					$student->unique_id,
					$student->name,
					$student->phone,
					$student->email,
					$student->class_name,
					$student->batch_name,
					$student->total_fee,
					$student->paid_fee,
					max( 0, (float) $student->total_fee - (float) $student->paid_fee ),
					$student->status,
				)
			);
		}
	}

	fclose( $output );
	exit;
}

/**
 * Saves a class record and returns a structured result.
 *
 * @param array $data Form data.
 * @return array|WP_Error
 */
function cmp_save_class_record( $data ) {
	$id     = absint( cmp_field( $data, 'id', 0 ) );
	$result = $id ? cmp_update_class( $id, $data ) : cmp_insert_class( $data );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return array(
		'id'      => $id ? $id : (int) $result,
		'message' => __( 'Class saved successfully.', 'class-manager-pro' ),
		'is_new'  => ! $id,
	);
}

/**
 * Saves a batch record and returns a structured result.
 *
 * @param array $data Form data.
 * @return array|WP_Error
 */
function cmp_save_batch_record( $data ) {
	$id     = absint( cmp_field( $data, 'id', 0 ) );
	$result = $id ? cmp_update_batch( $id, $data ) : cmp_insert_batch( $data );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$batch_id = $id ? $id : (int) $result;

	cmp_sync_batch_students_tutor_enrollment( $batch_id );

	$page_ref = trim( sanitize_text_field( (string) cmp_field( $data, 'razorpay_page_id', cmp_field( $data, 'razorpay_link', '' ) ) ) );
	if ( '' !== $page_ref ) {
		delete_transient( 'cmp_auto_sync_debounce_lock' );
		delete_transient( 'cmp_batch_auto_sync_lock_' . $batch_id );
		delete_transient( 'cmp_rzp_pg_title_' . md5( $page_ref ) );
		delete_transient( 'cmp_rzp_pg_details_' . md5( $page_ref ) );
		$norm = cmp_normalize_razorpay_page_reference( $page_ref );
		if ( ! empty( $norm['payment_page_id'] ) ) {
			delete_transient( 'cmp_rzp_pg_details_' . md5( $norm['payment_page_id'] ) );
			delete_transient( 'cmp_rzp_pg_title_' . md5( $norm['payment_page_id'] ) );
		}
	}

	return array(
		'id'      => $batch_id,
		'message' => __( 'Batch saved successfully.', 'class-manager-pro' ),
		'is_new'  => ! $id,
	);
}

/**
 * Saves a student record and returns a structured result.
 *
 * @param array $data Form data.
 * @return array|WP_Error
 */
function cmp_save_student_record( $data ) {
	$id    = absint( cmp_field( $data, 'id', 0 ) );
	$batch = absint( cmp_field( $data, 'batch_id', 0 ) ) ? cmp_get_batch( absint( cmp_field( $data, 'batch_id', 0 ) ) ) : null;

	if ( $id ) {
		$result = cmp_update_student( $id, $data );
	} else {
		$result = cmp_process_batch_registration(
			$batch,
			$data,
			array(
				'registration_method'    => ! empty( $data['capacity_override'] ) ? 'admin_override' : 'admin_added',
				'registration_source'    => 'admin_form',
				'allow_capacity_override' => ! empty( $data['capacity_override'] ),
				'send_notifications'     => true,
				'notes_prefix'           => ! empty( $data['capacity_override'] )
					? __( 'Added by admin with capacity override.', 'class-manager-pro' )
					: __( 'Added by admin.', 'class-manager-pro' ),
			)
		);
	}

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return array(
		'id'      => $id ? $id : ( is_array( $result ) && ! empty( $result['student_id'] ) ? (int) $result['student_id'] : absint( $result ) ),
		'message' => __( 'Student saved successfully.', 'class-manager-pro' ),
		'is_new'  => ! $id,
		'duplicate_notice' => cmp_pop_duplicate_lead_notice(),
	);
}

/**
 * Saves a payment record and returns a structured result.
 *
 * @param array $data Form data.
 * @return array|WP_Error
 */
function cmp_save_payment_record( $data ) {
	$id     = absint( cmp_field( $data, 'id', 0 ) );
	$result = $id ? cmp_update_payment( $id, $data ) : cmp_insert_payment( $data );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$payment_id = $id ? $id : (int) $result;
	$notice     = cmp_pop_payment_operation_notice();

	return array(
		'id'      => $payment_id,
		'message' => $notice && ! empty( $notice['message'] )
			? trim( $notice['message'] . ' ' . ( $id ? __( 'Payment updated successfully.', 'class-manager-pro' ) : __( 'Payment saved successfully.', 'class-manager-pro' ) ) )
			: ( $id ? __( 'Payment updated successfully.', 'class-manager-pro' ) : __( 'Payment saved successfully.', 'class-manager-pro' ) ),
		'is_new'  => ! $id,
		'notice_type' => ! empty( $notice['type'] ) ? $notice['type'] : 'success',
	);
}

/**
 * Handles class form submission.
 */
function cmp_handle_save_class() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_class' );

	$page   = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-classes' ), 'cmp-classes' );
	$result = cmp_save_class_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		$id = absint( cmp_field( $_POST, 'id', 0 ) );
		cmp_redirect( $page, $result->get_error_message(), 'error', $id && 'cmp-classes' === $page ? array( 'action' => 'edit', 'id' => $id ) : array() );
	}

	cmp_redirect( $page, $result['message'] );
}

/**
 * AJAX saves a class record.
 */
function cmp_ajax_save_class() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_save_class', 'nonce' );

	$result = cmp_save_class_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message' => $result['message'],
			'id'      => $result['id'],
			'refresh'  => array(
				'action' => 'cmp_filter_classes',
				'target' => '#cmp-class-table-body',
			),
		)
	);
}

/**
 * Handles class deletion.
 */
function cmp_handle_delete_class() {
	cmp_require_manage_options();

	$id = absint( cmp_field( $_GET, 'id', 0 ) );
	check_admin_referer( 'cmp_delete_class_' . $id );

	$result = cmp_delete_class( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-classes', $result->get_error_message(), 'error' );
	}

	cmp_redirect( 'cmp-classes', __( 'Class deleted successfully.', 'class-manager-pro' ) );
}

/**
 * Handles batch form submission.
 */
function cmp_handle_save_batch() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_batch' );

	$page   = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-batches' ), 'cmp-batches' );
	$result = cmp_save_batch_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		$id = absint( cmp_field( $_POST, 'id', 0 ) );
		cmp_redirect( $page, $result->get_error_message(), 'error', $id && 'cmp-batches' === $page ? array( 'action' => 'edit', 'id' => $id ) : array() );
	}

	$batch_id = (int) $result['id'];
	$args     = 'cmp-batches' === $page ? array( 'action' => 'view', 'id' => $batch_id ) : array();

	cmp_redirect( $page, $result['message'], 'success', $args );
}

/**
 * AJAX saves a batch record.
 */
function cmp_ajax_save_batch() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_save_batch', 'nonce' );

	$result = cmp_save_batch_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message' => $result['message'],
			'id'      => $result['id'],
			'refresh'  => array(
				'action' => 'cmp_filter_batches',
				'target' => '#cmp-batch-table-body',
			),
		)
	);
}

/**
 * Requests SmartCertify to generate certificates again for a completed batch.
 */
function cmp_handle_generate_batch_certificates_again() {
	cmp_require_manage_options();

	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	check_admin_referer( 'cmp_generate_batch_certificates_again_' . $batch_id );

	$result = cmp_smartcertify_request_generate_again( $batch_id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-batches', $result->get_error_message(), 'error', array( 'action' => 'view', 'id' => $batch_id ) );
	}

	cmp_redirect( 'cmp-batches', __( 'Certificate generation has been queued again for this batch.', 'class-manager-pro' ), 'success', array( 'action' => 'view', 'id' => $batch_id ) );
}

/**
 * Handles batch deletion.
 */
function cmp_handle_delete_batch() {
	cmp_require_manage_options();

	$id = absint( cmp_field( $_GET, 'id', 0 ) );
	check_admin_referer( 'cmp_delete_batch_' . $id );

	$result = cmp_delete_batch( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-batches', $result->get_error_message(), 'error' );
	}

	cmp_redirect( 'cmp-batches', __( 'Batch deleted successfully.', 'class-manager-pro' ) );
}

/**
 * Sends a single student follow-up email and returns a structured result.
 *
 * @param int $student_id Student ID.
 * @return array
 */
function cmp_send_student_follow_up_email_by_id( $student_id ) {
	$student_id = absint( $student_id );

	if ( ! $student_id ) {
		return array(
			'success' => false,
			'message' => __( 'Student not found.', 'class-manager-pro' ),
		);
	}

	$student = cmp_get_student( $student_id );

	if ( ! $student ) {
		return array(
			'success' => false,
			'message' => __( 'Student not found.', 'class-manager-pro' ),
		);
	}

	if ( empty( $student->email ) ) {
		return array(
			'success' => false,
			'message' => __( 'Student email address is missing.', 'class-manager-pro' ),
		);
	}

	$result = cmp_send_fee_reminder( $student, 'email', cmp_build_fee_reminder_message( $student, 'email' ) );

	if ( ! empty( $result['success'] ) ) {
		cmp_log_reminder( $student, 'email', 'sent', $result['message'] );

		return array(
			'success'    => true,
			'message'    => __( 'Email sent successfully.', 'class-manager-pro' ),
			'student_id' => (int) $student_id,
		);
	}

	cmp_log_reminder( $student, 'email', 'failed', isset( $result['message'] ) ? $result['message'] : '' );

	return array(
		'success'    => false,
		'message'    => __( 'Email could not be sent.', 'class-manager-pro' ),
		'student_id' => (int) $student_id,
	);
}

/**
 * Handles student form submission.
 */
function cmp_handle_save_student() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_student' );

	$result        = cmp_save_student_record( wp_unslash( $_POST ) );
	$page          = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-students' ), 'cmp-students' );
	$return_action = sanitize_key( cmp_field( $_POST, 'return_action', '' ) );
	$return_id     = absint( cmp_field( $_POST, 'return_id', 0 ) );
	$redirect_args = array();

	if ( $return_action && $return_id ) {
		$redirect_args = array(
			'action' => $return_action,
			'id'     => $return_id,
		);
	}

	if ( is_wp_error( $result ) ) {
		$error_message = 'cmp_batch_full' === $result->get_error_code() ? __( 'Batch Full', 'class-manager-pro' ) : $result->get_error_message();
		$id            = absint( cmp_field( $_POST, 'id', 0 ) );
		cmp_redirect( $page, $error_message, 'error', $redirect_args ? $redirect_args : ( $id ? array( 'action' => 'edit', 'id' => $id ) : array() ) );
	}

	if ( ! empty( $result['duplicate_notice'] ) ) {
		cmp_redirect( $page, $result['duplicate_notice'], 'warning', $redirect_args );
	}

	cmp_redirect( $page, $result['message'], 'success', $redirect_args );
}

/**
 * AJAX saves a student record.
 */
function cmp_ajax_save_student() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_save_student', 'nonce' );

	$result = cmp_save_student_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message' => ! empty( $result['duplicate_notice'] ) ? $result['duplicate_notice'] : $result['message'],
			'id'      => $result['id'],
			'refresh'  => array(
				'action' => 'cmp_filter_students',
				'target' => '.cmp-student-results',
			),
		)
	);
}

/**
 * Enrolls a completed student into the configured next course.
 */
function cmp_handle_enroll_student_next_course() {
	cmp_require_manage_options();

	$student_id = absint( cmp_field( $_GET, 'id', 0 ) );
	$student    = cmp_get_student( $student_id );
	check_admin_referer( 'cmp_enroll_student_next_course_' . $student_id );

	if ( ! $student ) {
		cmp_redirect( 'cmp-students', __( 'Student not found.', 'class-manager-pro' ), 'error' );
	}

	if ( 'completed' !== $student->status ) {
		cmp_redirect( 'cmp-students', __( 'Only completed students can be enrolled in the next course.', 'class-manager-pro' ), 'warning', array( 'action' => 'view', 'id' => $student_id ) );
	}

	$next_course_id = ! empty( $student->class_next_course_id ) ? absint( $student->class_next_course_id ) : 0;

	if ( ! $next_course_id ) {
		cmp_redirect( 'cmp-students', __( 'No next course is configured for this class.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $student_id ) );
	}

	if ( cmp_enroll_student_in_specific_tutor_course( $student_id, $next_course_id ) ) {
		cmp_redirect( 'cmp-students', __( 'Student enrolled in the next course successfully.', 'class-manager-pro' ), 'success', array( 'action' => 'view', 'id' => $student_id ) );
	}

	cmp_redirect( 'cmp-students', __( 'Could not enroll the student in the next course.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $student_id ) );
}

/**
 * Handles student deletion.
 */
function cmp_handle_delete_student() {
	cmp_require_manage_options();

	$id = absint( cmp_field( $_GET, 'id', 0 ) );
	check_admin_referer( 'cmp_delete_student_' . $id );

	$result = cmp_delete_student( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-students', $result->get_error_message(), 'error' );
	}

	cmp_redirect( 'cmp-students', __( 'Student deleted successfully.', 'class-manager-pro' ) );
}

/**
 * Quick status changer from student admin profile.
 */
function cmp_handle_quick_student_status_change() {
	cmp_require_manage_options();
	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	check_admin_referer( 'cmp_quick_student_status_' . $student_id );

	$student = cmp_get_student( $student_id );
	if ( ! $student ) {
		cmp_redirect( 'cmp-students', __( 'Student not found.', 'class-manager-pro' ), 'error' );
	}

	$status = cmp_clean_enum( cmp_field( $_POST, 'status' ), cmp_student_statuses(), $student->status );

	global $wpdb;
	$wpdb->update(
		cmp_table( 'students' ),
		array( 'status' => $status ),
		array( 'id' => $student_id ),
		array( '%s' ),
		array( '%d' )
	);

	cmp_log_activity(
		array(
			'student_id' => $student_id,
			'batch_id'   => (int) $student->batch_id,
			'class_id'   => (int) $student->class_id,
			'action'     => 'status_changed',
			'message'    => sprintf(
				/* translators: 1: student name 2: old status 3: new status */
				__( 'Status for %1$s changed from %2$s to %3$s.', 'class-manager-pro' ),
				$student->name,
				ucfirst( $student->status ),
				ucfirst( $status )
			),
		)
	);

	cmp_redirect(
		'cmp-students',
		sprintf(
			/* translators: 1: student name 2: new status */
			__( 'Status for %1$s updated to %2$s.', 'class-manager-pro' ),
			$student->name,
			ucfirst( $status )
		),
		'success',
		array( 'action' => 'view', 'id' => $student_id )
	);
}

/**
 * Quick direct payment collection from student admin profile.
 */
function cmp_handle_quick_student_collect_payment() {
	cmp_require_manage_options();
	$view_student_id = absint( cmp_field( $_POST, 'view_student_id', 0 ) );
	$student_id      = absint( cmp_field( $_POST, 'student_id', $view_student_id ) );
	check_admin_referer( 'cmp_quick_student_collect_payment_' . $view_student_id );

	$student = cmp_get_student( $student_id );
	if ( ! $student ) {
		cmp_redirect( 'cmp-students', __( 'Student not found.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $view_student_id ) );
	}

	$amount = (float) cmp_field( $_POST, 'amount', 0 );
	if ( $amount <= 0 ) {
		cmp_redirect( 'cmp-students', __( 'Please enter a valid payment amount.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $view_student_id ) );
	}

	$payment_data = array(
		'student_id'     => $student_id,
		'class_id'       => (int) $student->class_id,
		'batch_id'       => (int) $student->batch_id,
		'amount'         => $amount,
		'payment_mode'   => cmp_clean_enum( cmp_field( $_POST, 'payment_mode' ), cmp_payment_modes(), 'cash' ),
		'transaction_id' => sanitize_text_field( cmp_field( $_POST, 'transaction_id' ) ),
		'payment_date'   => sanitize_text_field( cmp_field( $_POST, 'payment_date', current_time( 'Y-m-d' ) ) ),
		'notes'          => sanitize_textarea_field( cmp_field( $_POST, 'notes' ) ),
	);

	$result = cmp_insert_payment( $payment_data );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-students', $result->get_error_message(), 'error', array( 'action' => 'view', 'id' => $view_student_id ) );
	}

	cmp_redirect(
		'cmp-students',
		sprintf(
			/* translators: 1: formatted amount 2: student name */
			__( 'Payment of %1$s recorded successfully for %2$s.', 'class-manager-pro' ),
			cmp_format_money( $amount ),
			$student->name
		),
		'success',
		array( 'action' => 'view', 'id' => $view_student_id )
	);
}

/**
 * Enrolls an existing student into another class and batch directly from their profile.
 */
function cmp_handle_quick_student_enroll_another_class() {
	cmp_require_manage_options();
	$source_student_id = absint( cmp_field( $_POST, 'source_student_id', 0 ) );
	check_admin_referer( 'cmp_quick_enroll_another_class_' . $source_student_id );

	$source_student = cmp_get_student( $source_student_id );
	if ( ! $source_student ) {
		cmp_redirect( 'cmp-students', __( 'Original student not found.', 'class-manager-pro' ), 'error' );
	}

	$class_id = absint( cmp_field( $_POST, 'class_id', 0 ) );
	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$batch    = cmp_get_batch( $batch_id );
	$class    = cmp_get_class( $class_id );

	if ( ! $class || ! $batch || (int) $batch->class_id !== $class_id ) {
		cmp_redirect( 'cmp-students', __( 'Please select a valid class and batch.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $source_student_id ) );
	}

	$total_fee = '' !== (string) cmp_field( $_POST, 'total_fee', '' )
		? cmp_money_value( cmp_field( $_POST, 'total_fee', 0 ) )
		: ( (float) $batch->batch_fee > 0 ? (float) $batch->batch_fee : (float) $class->total_fee );

	$student_data = array(
		'name'              => $source_student->name,
		'phone'             => $source_student->phone,
		'email'             => $source_student->email,
		'city_original'     => $source_student->city_original,
		'city_normalized'   => $source_student->city_normalized,
		'lead_source'       => $source_student->lead_source,
		'class_id'          => $class_id,
		'batch_id'          => $batch_id,
		'total_fee'         => $total_fee,
		'paid_fee'          => 0,
		'status'            => 'active',
		'capacity_override' => ! empty( $_POST['capacity_override'] ) ? 1 : 0,
		'notes'             => sanitize_textarea_field( cmp_field( $_POST, 'notes', sprintf( __( 'Enrolled from profile of %s.', 'class-manager-pro' ), $source_student->unique_id ) ) ),
	);

	$result = cmp_save_student_record( $student_data );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-students', $result->get_error_message(), 'error', array( 'action' => 'view', 'id' => $source_student_id ) );
	}

	$new_student_id = ! empty( $result['id'] ) ? (int) $result['id'] : 0;

	// Process initial payment if provided.
	$initial_payment = (float) cmp_field( $_POST, 'initial_payment_amount', 0 );
	if ( $new_student_id && $initial_payment > 0 ) {
		cmp_insert_payment(
			array(
				'student_id'     => $new_student_id,
				'class_id'       => $class_id,
				'batch_id'       => $batch_id,
				'amount'         => $initial_payment,
				'payment_mode'   => cmp_clean_enum( cmp_field( $_POST, 'initial_payment_mode' ), cmp_payment_modes(), 'cash' ),
				'transaction_id' => sanitize_text_field( cmp_field( $_POST, 'initial_transaction_id' ) ),
				'payment_date'   => sanitize_text_field( cmp_field( $_POST, 'payment_date', current_time( 'Y-m-d' ) ) ),
				'notes'          => __( 'Initial payment at enrollment.', 'class-manager-pro' ),
			)
		);
	}

	cmp_redirect(
		'cmp-students',
		sprintf(
			/* translators: 1: student name 2: class name 3: batch name */
			__( '%1$s successfully enrolled in "%2$s - %3$s"!', 'class-manager-pro' ),
			$source_student->name,
			$class->name,
			$batch->batch_name
		),
		'success',
		array( 'action' => 'view', 'id' => $source_student_id )
	);
}

/**
 * Quick notes updater from student admin profile.
 */
function cmp_handle_quick_student_update_notes() {
	cmp_require_manage_options();
	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	check_admin_referer( 'cmp_quick_update_notes_' . $student_id );

	$student = cmp_get_student( $student_id );
	if ( ! $student ) {
		cmp_redirect( 'cmp-students', __( 'Student not found.', 'class-manager-pro' ), 'error' );
	}

	$notes = sanitize_textarea_field( cmp_field( $_POST, 'notes' ) );

	global $wpdb;
	$wpdb->update(
		cmp_table( 'students' ),
		array( 'notes' => $notes ),
		array( 'id' => $student_id ),
		array( '%s' ),
		array( '%d' )
	);

	cmp_redirect(
		'cmp-students',
		__( 'Student notes updated successfully.', 'class-manager-pro' ),
		'success',
		array( 'action' => 'view', 'id' => $student_id )
	);
}

/**
 * Handles payment form submission.
 */
function cmp_handle_save_payment() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_payment' );

	$return_page = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-payments' ), 'cmp-payments' );
	$return_args = array();
	$result      = cmp_save_payment_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		$id = absint( cmp_field( $_POST, 'id', 0 ) );
		if ( $id ) {
			$return_args = array(
				'action' => 'edit',
				'id'     => $id,
			);
		}

		cmp_redirect( $return_page, $result->get_error_message(), 'error', $return_args );
	}

	$payment_id      = (int) $result['id'];
	$success_message = $result['message'];

	if ( $payment_id ) {
		$return_args = array(
			'action' => 'view',
			'id'     => $payment_id,
		);
	}

	cmp_redirect( $return_page, $success_message, ! empty( $result['notice_type'] ) ? $result['notice_type'] : 'success', $return_args );
}

/**
 * AJAX saves a payment record.
 */
function cmp_ajax_save_payment() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_save_payment', 'nonce' );

	$result = cmp_save_payment_record( wp_unslash( $_POST ) );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message' => $result['message'],
			'id'      => $result['id'],
			'refresh'  => array(
				'action' => 'cmp_filter_payments',
				'target' => '#cmp-payment-list-section',
			),
		)
	);
}

/**
 * Handles payment deletion.
 */
function cmp_handle_delete_payment() {
	cmp_require_manage_options();

	$id          = absint( cmp_field( $_GET, 'id', 0 ) );
	$return_page = cmp_clean_return_page( cmp_field( $_GET, 'return_page', 'cmp-payments' ), 'cmp-payments' );
	$return_args = array();
	$student_id  = absint( cmp_field( $_GET, 'student_id', 0 ) );

	check_admin_referer( 'cmp_delete_payment_' . $id );

	if ( 'cmp-students' === $return_page && $student_id ) {
		$return_args = array(
			'action' => 'view',
			'id'     => $student_id,
		);
	}

	$result = cmp_delete_payment( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( $return_page, $result->get_error_message(), 'error', $return_args );
	}

	cmp_redirect( $return_page, __( 'Payment moved to Trash successfully.', 'class-manager-pro' ), 'success', $return_args );
}

/**
 * Handles payment restore.
 */
function cmp_handle_restore_payment() {
	cmp_require_manage_options();

	$id          = absint( cmp_field( $_GET, 'id', 0 ) );
	$return_page = cmp_clean_return_page( cmp_field( $_GET, 'return_page', 'cmp-payments-trash' ), 'cmp-payments-trash' );
	$return_args = array();

	check_admin_referer( 'cmp_restore_payment_' . $id );

	$result = cmp_restore_payment( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( $return_page, $result->get_error_message(), 'error', $return_args );
	}

	$notice = cmp_pop_payment_operation_notice();

	if ( 'cmp-payments' === $return_page ) {
		$return_args = array(
			'action' => 'view',
			'id'     => $id,
		);
	}

	if ( ! empty( $notice['message'] ) ) {
		cmp_redirect( $return_page, trim( $notice['message'] . ' ' . __( 'Payment restored successfully.', 'class-manager-pro' ) ), ! empty( $notice['type'] ) ? $notice['type'] : 'warning', $return_args );
	}

	cmp_redirect( $return_page, __( 'Payment restored successfully.', 'class-manager-pro' ), 'success', $return_args );
}

/**
 * Handles permanent payment deletion.
 */
function cmp_handle_force_delete_payment() {
	cmp_require_manage_options();

	$id          = absint( cmp_field( $_GET, 'id', 0 ) );
	$return_page = cmp_clean_return_page( cmp_field( $_GET, 'return_page', 'cmp-payments-trash' ), 'cmp-payments-trash' );

	check_admin_referer( 'cmp_force_delete_payment_' . $id );

	$result = cmp_force_delete_payment( $id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( $return_page, $result->get_error_message(), 'error' );
	}

	cmp_redirect( $return_page, __( 'Payment permanently deleted.', 'class-manager-pro' ), 'success' );
}

/**
 * Handles expense form submission.
 */
function cmp_handle_save_expense() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_expense' );

	$batch_id    = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$return_tab  = sanitize_key( cmp_field( $_POST, 'return_tab', 'expenses' ) );
	$return_args = $batch_id ? array( 'action' => 'view', 'id' => $batch_id ) : array();

	if ( in_array( $return_tab, array( 'students', 'attendance', 'expenses' ), true ) ) {
		$return_args['tab'] = $return_tab;
	}

	$result = cmp_insert_expense( $_POST );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-batches', $result->get_error_message(), 'error', $return_args );
	}

	cmp_redirect( 'cmp-batches', __( 'Expense saved successfully.', 'class-manager-pro' ), 'success', $return_args );
}

/**
 * Handles expense deletion.
 */
function cmp_handle_delete_expense() {
	cmp_require_manage_options();

	$expense_id   = absint( cmp_field( $_GET, 'id', 0 ) );
	$batch_id     = absint( cmp_field( $_GET, 'batch_id', 0 ) );
	$return_tab   = sanitize_key( cmp_field( $_GET, 'tab', 'expenses' ) );
	$return_args  = $batch_id ? array( 'action' => 'view', 'id' => $batch_id ) : array();

	if ( in_array( $return_tab, array( 'students', 'attendance', 'expenses' ), true ) ) {
		$return_args['tab'] = $return_tab;
	}

	check_admin_referer( 'cmp_delete_expense_' . $expense_id );

	$result = cmp_delete_expense( $expense_id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-batches', $result->get_error_message(), 'error', $return_args );
	}

	cmp_redirect( 'cmp-batches', __( 'Expense deleted successfully.', 'class-manager-pro' ), 'success', $return_args );
}

/**
 * Handles settings form submission.
 */
function cmp_handle_save_settings() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_settings' );

	update_option( 'cmp_razorpay_key_id', sanitize_text_field( cmp_field( $_POST, 'razorpay_key_id' ) ) );
	update_option( 'cmp_razorpay_secret', sanitize_text_field( cmp_field( $_POST, 'razorpay_secret' ) ) );
	update_option( 'cmp_razorpay_webhook_secret', sanitize_text_field( cmp_field( $_POST, 'razorpay_webhook_secret' ) ) );

	if ( isset( $_POST['razorpay_fee_percent'] ) ) {
		$fee_pct = (float) sanitize_text_field( cmp_field( $_POST, 'razorpay_fee_percent' ) );
		update_option( 'cmp_razorpay_fee_percent', $fee_pct > 0 ? $fee_pct : 2.36 );
	}
	if ( isset( $_POST['currency_symbol'] ) ) {
		update_option( 'cmp_currency_symbol', sanitize_text_field( cmp_field( $_POST, 'currency_symbol', '₹' ) ) );
	}
	update_option( 'cmp_auto_deduct_gateway_fee', ! empty( $_POST['auto_deduct_gateway_fee'] ) ? '1' : '0' );

	cmp_redirect( add_query_arg( array( 'tab' => 'razorpay' ), 'cmp-settings' ), __( 'Settings saved successfully.', 'class-manager-pro' ) );
}

/**
 * Handles SmartCertify integration settings.
 */
function cmp_handle_save_smartcertify_settings() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_smartcertify_settings' );

	update_option( 'cmp_smartcertify_integration_enabled', ! empty( $_POST['smartcertify_integration_enabled'] ) ? '1' : '0' );

	if ( '' === (string) get_option( 'cmp_smartcertify_last_sync_status', '' ) ) {
		update_option( 'cmp_smartcertify_last_sync_status', 'Not started' );
	}

	cmp_redirect( add_query_arg( array( 'tab' => 'integrations' ), 'cmp-settings' ), __( 'SmartCertify integration settings saved successfully.', 'class-manager-pro' ) );
}

/**
 * Returns allowed Razorpay automation schedules.
 *
 * @return array
 */
function cmp_automation_intervals() {
	return array(
		'hourly'     => __( 'Hourly', 'class-manager-pro' ),
		'twicedaily' => __( 'Twice Daily', 'class-manager-pro' ),
		'daily'      => __( 'Daily', 'class-manager-pro' ),
	);
}

/**
 * Clears all pending events for a hook.
 *
 * @param string $hook Cron hook.
 * @return void
 */
function cmp_clear_scheduled_hook( $hook ) {
	$timestamp = wp_next_scheduled( $hook );

	while ( $timestamp ) {
		wp_unschedule_event( $timestamp, $hook );
		$timestamp = wp_next_scheduled( $hook );
	}
}

/**
 * Schedules the daily reminder job.
 */
function cmp_schedule_daily_fee_reminders() {
	if ( ( ! is_admin() && ! wp_doing_cron() ) || get_transient( 'cmp_fee_reminder_cron_checked' ) ) {
		return;
	}

	if ( ! wp_next_scheduled( 'cmp_daily_fee_reminders' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'cmp_daily_fee_reminders' );
	}

	set_transient( 'cmp_fee_reminder_cron_checked', 1, HOUR_IN_SECONDS );
}

/**
 * Clears the daily reminder job.
 */
function cmp_clear_scheduled_fee_reminders() {
	cmp_clear_scheduled_hook( 'cmp_daily_fee_reminders' );
	cmp_clear_scheduled_hook( 'cmp_razorpay_payment_sync' );
}

/**
 * Disables the legacy Razorpay sync automation and clears pending cron jobs.
 *
 * @return void
 */
function cmp_disable_razorpay_payment_sync_automation() {
	static $disabled = false;

	if ( $disabled || ( ! is_admin() && ! wp_doing_cron() ) || get_transient( 'cmp_rzp_legacy_cron_disabled' ) ) {
		$disabled = true;
		return;
	}

	// Exit early if already disabled and no scheduled hook remains
	if ( '0' === get_option( 'cmp_automation_sync_enabled' ) && ! wp_next_scheduled( 'cmp_razorpay_payment_sync' ) ) {
		set_transient( 'cmp_rzp_legacy_cron_disabled', 1, 6 * HOUR_IN_SECONDS );
		$disabled = true;
		return;
	}

	$disabled = true;

	update_option( 'cmp_automation_sync_enabled', '0' );
	cmp_clear_scheduled_hook( 'cmp_razorpay_payment_sync' );
	set_transient( 'cmp_rzp_legacy_cron_disabled', 1, 6 * HOUR_IN_SECONDS );
}

/**
 * Clears scheduled background Razorpay polling so updates happen only via real-time webhook or explicit manual import.
 *
 * @return void
 */
function cmp_disable_auto_payment_pages_sync() {
	static $cleared = false;

	if ( $cleared || ( ! is_admin() && ! wp_doing_cron() ) || get_transient( 'cmp_rzp_pages_cron_disabled' ) ) {
		$cleared = true;
		return;
	}

	$cleared = true;

	if ( wp_next_scheduled( 'cmp_auto_sync_payment_pages_cron' ) ) {
		cmp_clear_scheduled_hook( 'cmp_auto_sync_payment_pages_cron' );
	}

	set_transient( 'cmp_rzp_pages_cron_disabled', 1, 6 * HOUR_IN_SECONDS );
}

/**
 * Clears any scheduled automatic payment page sync (webhook-only mode).
 */
function cmp_schedule_auto_payment_pages_sync() {
	cmp_disable_auto_payment_pages_sync();
}

/**
 * Kept for backwards compatibility if referenced directly; no automatic background polling is performed.
 */
function cmp_run_auto_sync_payment_pages_cron() {
	return;
}

/**
 * Kept for backwards compatibility; no automatic polling occurs on admin page load.
 */
function cmp_maybe_auto_sync_razorpay_on_admin_load() {
	return;
}

/**
 * Validates and returns a Razorpay sync target batch.
 *
 * @param int $class_id Class ID.
 * @param int $batch_id Batch ID.
 * @return object|WP_Error
 */
function cmp_get_sync_target_batch( $class_id, $batch_id ) {
	$class_id = absint( $class_id );
	$batch_id = absint( $batch_id );
	$batch    = cmp_get_batch( $batch_id );

	if ( ! $class_id || ! $batch_id || ! $batch ) {
		return new WP_Error( 'cmp_sync_target_missing', __( 'Please choose a valid class and batch for Razorpay sync.', 'class-manager-pro' ) );
	}

	if ( (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_sync_target_invalid', __( 'The selected batch does not belong to the selected class.', 'class-manager-pro' ) );
	}

	return $batch;
}

/**
 * Schedules or clears the Razorpay payment sync automation.
 */
function cmp_schedule_razorpay_payment_sync() {
	$enabled  = '1' === (string) get_option( 'cmp_automation_sync_enabled', '0' );
	$interval = sanitize_key( (string) get_option( 'cmp_automation_sync_interval', 'hourly' ) );
	$allowed  = cmp_automation_intervals();

	if ( ! isset( $allowed[ $interval ] ) ) {
		$interval = 'hourly';
	}

	$current = wp_get_schedule( 'cmp_razorpay_payment_sync' );

	if ( ! $enabled ) {
		cmp_clear_scheduled_hook( 'cmp_razorpay_payment_sync' );
		return;
	}

	if ( $current && $current !== $interval ) {
		cmp_clear_scheduled_hook( 'cmp_razorpay_payment_sync' );
	}

	if ( ! wp_next_scheduled( 'cmp_razorpay_payment_sync' ) ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS * 15, $interval, 'cmp_razorpay_payment_sync' );
	}
}

/**
 * Runs scheduled Razorpay payment sync.
 */
function cmp_run_scheduled_razorpay_payment_sync() {
	cmp_process_razorpay_payment_sync(
		array(
			'source'         => 'cron',
			'fixed_class_id' => absint( get_option( 'cmp_automation_sync_class_id', 0 ) ),
			'fixed_batch_id' => absint( get_option( 'cmp_automation_sync_batch_id', 0 ) ),
		)
	);
}

/**
 * Saves automation settings.
 */
function cmp_handle_save_automation_settings() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_automation_settings' );

	$interval      = sanitize_key( cmp_field( $_POST, 'automation_sync_interval', 'hourly' ) );
	$lookback_days = absint( cmp_field( $_POST, 'automation_sync_lookback_days', 7 ) );
	$class_id      = absint( cmp_field( $_POST, 'automation_sync_class_id', 0 ) );
	$batch_id      = absint( cmp_field( $_POST, 'automation_sync_batch_id', 0 ) );
	$enabled       = ! empty( $_POST['automation_sync_enabled'] );
	$allowed       = cmp_automation_intervals();

	if ( $enabled && ( ! $class_id || ! $batch_id ) ) {
		cmp_redirect( 'cmp-settings', __( 'Choose the automation sync class and batch before enabling auto sync.', 'class-manager-pro' ), 'error' );
	}

	if ( $class_id || $batch_id ) {
		$target_batch = cmp_get_sync_target_batch( $class_id, $batch_id );

		if ( is_wp_error( $target_batch ) ) {
			cmp_redirect( 'cmp-settings', $target_batch->get_error_message(), 'error' );
		}
	}

	update_option( 'cmp_automation_sync_enabled', $enabled ? '1' : '0' );
	update_option( 'cmp_automation_sync_interval', isset( $allowed[ $interval ] ) ? $interval : 'hourly' );
	update_option( 'cmp_automation_sync_lookback_days', in_array( $lookback_days, array( 1, 7, 30, 90 ), true ) ? $lookback_days : 7 );
	update_option( 'cmp_automation_sync_class_id', $class_id );
	update_option( 'cmp_automation_sync_batch_id', $batch_id );

	cmp_schedule_razorpay_payment_sync();

	cmp_redirect( 'cmp-settings', __( 'Automation settings saved successfully.', 'class-manager-pro' ) );
}

/**
 * Runs Razorpay payment sync from the admin UI.
 */
function cmp_handle_sync_razorpay_payments() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_sync_razorpay_payments' );

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$from_date = sanitize_text_field( cmp_field( $_POST, 'created_from' ) );
	$to_date   = sanitize_text_field( cmp_field( $_POST, 'created_to' ) );
	$search    = sanitize_text_field( cmp_field( $_POST, 'sync_search' ) );
	$page      = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-razorpay-import' ), 'cmp-razorpay-import' );
	$class_id  = absint( cmp_field( $_POST, 'sync_class_id', get_option( 'cmp_automation_sync_class_id', 0 ) ) );
	$batch_id  = absint( cmp_field( $_POST, 'sync_batch_id', get_option( 'cmp_automation_sync_batch_id', 0 ) ) );
	$result    = cmp_process_razorpay_payment_sync(
		array(
			'from'           => cmp_parse_sync_date_to_timestamp( $from_date, 'start' ),
			'to'             => cmp_parse_sync_date_to_timestamp( $to_date, 'end' ),
			'search'         => $search,
			'source'         => 'manual',
			'fixed_class_id' => $class_id,
			'fixed_batch_id' => $batch_id,
		)
	);
	$redirect_args = array(
		'created_from'  => $from_date,
		'created_to'    => $to_date,
		'sync_search'   => $search,
		'sync_class_id' => $class_id,
		'sync_batch_id' => $batch_id,
	);

	if ( is_wp_error( $result ) ) {
		cmp_redirect( $page, $result->get_error_message(), 'error', $redirect_args );
	}

	cmp_redirect(
		$page,
		sprintf(
			/* translators: 1: fetched count 2: imported count 3: duplicates 4: skipped 5: failed */
			__( 'Razorpay sync completed. %1$d fetched, %2$d imported, %3$d duplicates, %4$d skipped, %5$d failed.', 'class-manager-pro' ),
			(int) $result['fetched'],
			(int) $result['imported'],
			(int) $result['duplicate'],
			(int) $result['skipped'],
			(int) $result['failed']
		),
		'success',
		$redirect_args
	);
}

/**
 * Finds a class by normalized name.
 *
 * @param string $name Class name.
 * @return object|null
 */
function cmp_find_class_by_name( $name ) {
	$needle  = cmp_normalize_name_key( $name );
	$classes = cmp_get_classes();

	foreach ( $classes as $class ) {
		if ( $needle === cmp_normalize_name_key( $class->name ) ) {
			return $class;
		}
	}

	return null;
}

/**
 * Finds a batch by Razorpay page ID.
 *
 * @param string $page_id Razorpay payment-link ID.
 * @return object|null
 */
function cmp_get_batch_by_razorpay_page_id( $page_id ) {
	global $wpdb;

	$page_id = sanitize_text_field( $page_id );

	if ( '' === $page_id ) {
		return null;
	}

	$batch = $wpdb->get_row(
		$wpdb->prepare(
			'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee, COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
			FROM ' . cmp_table( 'batches' ) . ' b
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
			WHERE b.razorpay_page_id = %s
			LIMIT 1',
			$page_id
		)
	);

	if ( $batch ) {
		return $batch;
	}

	return cmp_get_batch_by_razorpay_reference( $page_id );
}

/**
 * Finds a batch by class and normalized batch name.
 *
 * @param int    $class_id Class ID.
 * @param string $batch_name Batch name.
 * @return object|null
 */
function cmp_find_batch_by_name( $class_id, $batch_name ) {
	$class_id = absint( $class_id );
	$needle   = cmp_normalize_name_key( $batch_name );
	$batches  = cmp_get_batches( $class_id );

	foreach ( $batches as $batch ) {
		if ( $needle === cmp_normalize_name_key( $batch->batch_name ) ) {
			return $batch;
		}
	}

	return null;
}

/**
 * Ensures an import class exists.
 *
 * @param string $name Class name.
 * @param string $description Optional description.
 * @return int|WP_Error
 */
function cmp_ensure_import_class( $name, $description = '' ) {
	$name     = cmp_clean_title_text( $name );
	$existing = cmp_find_class_by_name( $name );

	if ( $existing ) {
		return (int) $existing->id;
	}

	return cmp_insert_class(
		array(
			'name'        => $name,
			'description' => $description,
			'total_fee'   => 0,
		)
	);
}

/**
 * Ensures an import batch exists.
 *
 * @param int   $class_id Class ID.
 * @param array $data Batch data.
 * @return array|WP_Error
 */
function cmp_ensure_import_batch( $class_id, $data ) {
	$class_id         = absint( $class_id );
	$batch_name       = cmp_clean_title_text( cmp_field( $data, 'batch_name' ) );
	$razorpay_page_id = sanitize_text_field( cmp_field( $data, 'razorpay_page_id' ) );
	$existing         = $razorpay_page_id ? cmp_get_batch_by_razorpay_page_id( $razorpay_page_id ) : null;

	if ( ! $existing ) {
		$existing = cmp_find_batch_by_name( $class_id, $batch_name );
	}

	$payload = array(
		'class_id'         => $class_id,
		'batch_name'       => $batch_name,
		'course_id'        => absint( cmp_field( $data, 'course_id', 0 ) ),
		'start_date'       => cmp_field( $data, 'start_date' ),
		'fee_due_date'     => cmp_field( $data, 'fee_due_date' ),
		'status'           => cmp_field( $data, 'status', 'active' ),
		'razorpay_link'    => cmp_field( $data, 'razorpay_link' ),
		'batch_fee'        => cmp_field( $data, 'batch_fee', 0 ),
		'is_free'          => ! empty( $data['is_free'] ) ? 1 : 0,
		'teacher_user_id'  => absint( cmp_field( $data, 'teacher_user_id', 0 ) ),
		'intake_limit'     => absint( cmp_field( $data, 'intake_limit', 0 ) ),
		'class_days'       => cmp_field( $data, 'class_days' ),
		'manual_income'    => cmp_field( $data, 'manual_income', 0 ),
		'razorpay_page_id' => $razorpay_page_id,
	);

	if ( $existing ) {
		$payload['course_id']      = $payload['course_id'] ? $payload['course_id'] : (int) $existing->course_id;
		$payload['start_date']    = '' !== (string) $payload['start_date'] ? $payload['start_date'] : $existing->start_date;
		$payload['fee_due_date']  = '' !== (string) $payload['fee_due_date'] ? $payload['fee_due_date'] : $existing->fee_due_date;
		$payload['razorpay_link'] = '' !== (string) $payload['razorpay_link'] ? $payload['razorpay_link'] : $existing->razorpay_link;
		$payload['teacher_user_id'] = $payload['teacher_user_id'] ? $payload['teacher_user_id'] : (int) $existing->teacher_user_id;
		$payload['intake_limit'] = $payload['intake_limit'] ? $payload['intake_limit'] : (int) $existing->intake_limit;
		$payload['class_days'] = '' !== (string) $payload['class_days'] ? $payload['class_days'] : $existing->class_days;
		$payload['manual_income'] = cmp_money_value( $payload['manual_income'] );
		$payload['manual_income'] = $payload['manual_income'] > 0 ? $payload['manual_income'] : (float) $existing->manual_income;
		$payload['batch_fee']     = cmp_money_value( $payload['batch_fee'] );
		$payload['batch_fee']     = $payload['batch_fee'] > 0 ? $payload['batch_fee'] : (float) $existing->batch_fee;
		$result                   = cmp_update_batch( (int) $existing->id, $payload );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return array(
			'class_id' => $class_id,
			'batch_id' => (int) $existing->id,
			'batch'    => cmp_get_batch( (int) $existing->id ),
			'created'  => false,
		);
	}

	$result = cmp_insert_batch( $payload );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return array(
		'class_id' => $class_id,
		'batch_id' => (int) $result,
		'batch'    => cmp_get_batch( (int) $result ),
		'created'  => true,
	);
}

/**
 * Converts Razorpay minor units into a display amount.
 *
 * @param mixed $amount Minor-unit amount.
 * @return float
 */
function cmp_razorpay_minor_to_major( $amount ) {
	return is_numeric( $amount ) ? round( (float) $amount / 100, 2 ) : 0;
}

/**
 * Maps a Razorpay API error response to a friendly message.
 *
 * @param int        $code HTTP status code.
 * @param array|null  $body Decoded response body.
 * @param string      $path API path.
 * @param string|null $error_message Error message from a WP_Error response.
 * @return string
 */
function cmp_razorpay_api_error_message( $code, $body = null, $path = '', $error_message = null ) {
	$code = absint( $code );

	if ( is_string( $error_message ) && '' !== trim( $error_message ) ) {
		$message = sanitize_text_field( $error_message );
	} else {
		$message = __( 'Could not fetch data from Razorpay.', 'class-manager-pro' );
	}

	if ( 401 === $code || 403 === $code ) {
		$message = __( 'Razorpay authentication failed. Please verify the API key and secret.', 'class-manager-pro' );
	} elseif ( 404 === $code ) {
		$message = __( 'Razorpay could not find the requested payment page or payment ID.', 'class-manager-pro' );
	} elseif ( 408 === $code ) {
		$message = __( 'Razorpay request timed out. Please try again.', 'class-manager-pro' );
	} elseif ( 429 === $code ) {
		$message = __( 'Razorpay rate limit reached. Please wait a moment and try again.', 'class-manager-pro' );
	} elseif ( $code >= 500 && $code <= 599 ) {
		$message = __( 'Razorpay is temporarily unavailable. Please retry shortly.', 'class-manager-pro' );
	}

	if ( is_array( $body ) && ! empty( $body['error'] ) && is_array( $body['error'] ) ) {
		if ( ! empty( $body['error']['description'] ) ) {
			$message = sanitize_text_field( $body['error']['description'] );
		} elseif ( ! empty( $body['error']['reason'] ) ) {
			$message = sanitize_text_field( $body['error']['reason'] );
		} elseif ( ! empty( $body['error']['code'] ) ) {
			$message = sanitize_text_field( $body['error']['code'] );
		}
	}

	if ( '' !== $path && 0 === strpos( $message, 'Could not fetch data from Razorpay.' ) ) {
		$message = sprintf(
			/* translators: 1: path */
			__( 'Could not fetch %1$s from Razorpay.', 'class-manager-pro' ),
			sanitize_text_field( $path )
		);
	}

	return $message;
}

/**
 * Makes a GET request to Razorpay.
 *
 * @param string $path API path.
 * @param array  $query Query args.
 * @param array  $args HTTP args.
 * @return array|WP_Error
 */
function cmp_razorpay_api_get( $path, $query = array(), $args = array() ) {
	$credentials = cmp_get_razorpay_credentials();

	if ( empty( $credentials['key_id'] ) || empty( $credentials['secret'] ) ) {
		return new WP_Error( 'cmp_razorpay_credentials_missing', __( 'Razorpay API keys are not configured.', 'class-manager-pro' ) );
	}

	$url = 'https://api.razorpay.com/v1/' . ltrim( $path, '/' );

	if ( ! empty( $query ) ) {
		$url = add_query_arg( $query, $url );
	}

	$args = wp_parse_args(
		$args,
		array(
			'timeout'     => 30,
			'redirection' => 5,
			'headers'     => array(),
			'retries'     => 1,
		)
	);

	$headers = array_merge(
		array(
			'Authorization' => 'Basic ' . base64_encode( $credentials['key_id'] . ':' . $credentials['secret'] ),
			'Accept'        => 'application/json',
		),
		is_array( $args['headers'] ) ? $args['headers'] : array()
	);

	$timeout      = absint( $args['timeout'] ) > 0 ? absint( $args['timeout'] ) : 30;
	$max_attempts = 1 + min( 2, max( 0, absint( $args['retries'] ) ) );
	$response     = null;

	// Force IPv4 & 12s connect timeout on api.razorpay.com to prevent IPv6/socket cURL 28 stalls.
	$curl_ipv4_hook = static function ( $handle, $parsed_args = null, $request_url = '' ) use ( $timeout ) {
		if ( '' !== $request_url && false === strpos( (string) $request_url, 'api.razorpay.com' ) ) {
			return;
		}
		if ( defined( 'CURL_IPRESOLVE_V4' ) && function_exists( 'curl_setopt' ) ) {
			@curl_setopt( $handle, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		if ( defined( 'CURLOPT_CONNECTTIMEOUT' ) && function_exists( 'curl_setopt' ) ) {
			@curl_setopt( $handle, CURLOPT_CONNECTTIMEOUT, 12 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		if ( defined( 'CURLOPT_TIMEOUT' ) && function_exists( 'curl_setopt' ) ) {
			@curl_setopt( $handle, CURLOPT_TIMEOUT, $timeout ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
	};

	if ( function_exists( 'add_action' ) ) {
		add_action( 'http_api_curl', $curl_ipv4_hook, 10, 3 );
	}

	for ( $attempt = 1; $attempt <= $max_attempts; $attempt++ ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'     => $timeout,
				'redirection' => absint( $args['redirection'] ),
				'httpversion' => '1.1',
				'headers'     => $headers,
			)
		);

		if ( ! is_wp_error( $response ) ) {
			break;
		}

		if ( $attempt < $max_attempts ) {
			usleep( 300000 );
		}
	}

	if ( function_exists( 'remove_action' ) ) {
		remove_action( 'http_api_curl', $curl_ipv4_hook, 10 );
	}

	if ( is_wp_error( $response ) ) {
		cmp_log_event( 'error', 'Razorpay API request failed.', array( 'path' => $path, 'message' => $response->get_error_message() ) );
		return new WP_Error(
			$response->get_error_code(),
			sprintf(
				/* translators: 1: API path 2: raw error message */
				__( 'Razorpay API (%1$s): %2$s', 'class-manager-pro' ),
				$path,
				$response->get_error_message()
			),
			$response->get_error_data()
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( $code < 200 || $code >= 300 || ! is_array( $body ) ) {
		cmp_log_event( 'error', 'Razorpay API returned an error response.', array( 'path' => $path, 'status' => $code, 'body' => $body ) );
		$error_message = cmp_razorpay_api_error_message(
			$code,
			is_array( $body ) ? $body : null,
			$path,
			is_wp_error( $response ) ? $response->get_error_message() : ''
		);

		return new WP_Error(
			'cmp_razorpay_api_error',
			$error_message
		);
	}

	return $body;
}

/**
 * Fetches a paginated Razorpay collection.
 *
 * @param string $path API path.
 * @param string $items_key Response items key.
 * @return array|WP_Error
 */
function cmp_razorpay_fetch_collection( $path, $items_key ) {
	$items = array();
	$skip  = 0;
	$count = 100;

	do {
		$response = cmp_razorpay_api_get(
			$path,
			array(
				'count' => $count,
				'skip'  => $skip,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$page_items = array();

		if ( isset( $response[ $items_key ] ) && is_array( $response[ $items_key ] ) ) {
			$page_items = $response[ $items_key ];
		} elseif ( isset( $response['items'] ) && is_array( $response['items'] ) ) {
			$page_items = $response['items'];
		}

		$items = array_merge( $items, $page_items );
		$skip += count( $page_items );
	} while ( count( $page_items ) === $count );

	return $items;
}

/**
 * Returns merged Razorpay metadata from common payload keys.
 *
 * @param array $entity Razorpay entity.
 * @return array
 */
function cmp_razorpay_entity_meta( $entity ) {
	$meta = array();

	if ( ! is_array( $entity ) ) {
		return $meta;
	}

	foreach ( array( 'notes', 'metadata' ) as $key ) {
		if ( isset( $entity[ $key ] ) && is_array( $entity[ $key ] ) ) {
			$meta = array_merge( $meta, $entity[ $key ] );
		}
	}

	return $meta;
}

/**
 * Accurately extracts the customer's Full Name from Razorpay payment form and notes.
 * Prioritizes actual form fields (Full Name, Student Name, नाव, पूर्ण नाव, etc.) over usernames or emails.
 *
 * @param array $payment Razorpay payment entity.
 * @param array $payment_link Optional Razorpay payment link/page entity.
 * @return string
 */
function cmp_extract_razorpay_full_name( $payment = array(), $payment_link = array() ) {
	$candidates = array();

	$notes = array();
	if ( is_array( $payment ) ) {
		if ( ! empty( $payment['notes'] ) && is_array( $payment['notes'] ) ) {
			$notes = array_merge( $notes, $payment['notes'] );
		}
		if ( ! empty( $payment['metadata'] ) && is_array( $payment['metadata'] ) ) {
			$notes = array_merge( $notes, $payment['metadata'] );
		}
	}
	if ( is_array( $payment_link ) ) {
		if ( ! empty( $payment_link['notes'] ) && is_array( $payment_link['notes'] ) ) {
			$notes = array_merge( $notes, $payment_link['notes'] );
		}
		if ( ! empty( $payment_link['customer']['name'] ) && is_scalar( $payment_link['customer']['name'] ) ) {
			$candidates[] = (string) $payment_link['customer']['name'];
		}
	}

	// 1. Direct payment customer name attributes
	if ( ! empty( $payment['customer']['name'] ) && is_scalar( $payment['customer']['name'] ) ) {
		$candidates[] = (string) $payment['customer']['name'];
	}
	if ( ! empty( $payment['customer_name'] ) && is_scalar( $payment['customer_name'] ) ) {
		$candidates[] = (string) $payment['customer_name'];
	}
	if ( ! empty( $payment['name'] ) && is_scalar( $payment['name'] ) ) {
		$candidates[] = (string) $payment['name'];
	}

	// 2. High-priority standard Razorpay payment page field names
	$priority_keys = array(
		'full_name', 'Full Name', 'fullname', 'FullName', 'full name', 'Full name',
		'student_name', 'Student Name', 'student_full_name', 'Student Full Name', 'student name', 'Student name',
		'name', 'Name', 'NAME',
		'पूर्ण नाव', 'नाव', 'विद्यार्थ्याचे नाव', 'विद्यार्थिनीचे नाव', 'नाव / Name', 'नाव/Name', 'Name / नाव', 'Name/नाव',
		'customer_name', 'Customer Name', 'candidate_name', 'Candidate Name', 'your_name', 'Your Name',
	);

	foreach ( $priority_keys as $k ) {
		if ( isset( $notes[ $k ] ) && is_scalar( $notes[ $k ] ) ) {
			$val = trim( (string) $notes[ $k ] );
			if ( '' !== $val ) {
				$candidates[] = $val;
			}
		}
	}

	// 3. Scan all note keys dynamically for any field containing 'name' or 'नाव' or 'नाम'
	$exclude_keys = array( 'batch_name', 'class_name', 'form_name', 'page_name', 'course_name', 'page_title', 'title', 'source' );
	foreach ( $notes as $n_key => $n_val ) {
		if ( ! is_scalar( $n_val ) ) {
			continue;
		}
		$clean_k = strtolower( trim( (string) $n_key ) );
		if ( in_array( $clean_k, $exclude_keys, true ) ) {
			continue;
		}
		if ( false !== stripos( $clean_k, 'name' ) || false !== stripos( $clean_k, 'नाव' ) || false !== stripos( $clean_k, 'नाम' ) ) {
			$val = trim( (string) $n_val );
			if ( '' !== $val ) {
				$candidates[] = $val;
			}
		}
	}

	// 4. Custom fields in payment links / pages
	if ( ! empty( $payment_link['custom_fields'] ) && is_array( $payment_link['custom_fields'] ) ) {
		foreach ( $payment_link['custom_fields'] as $cf ) {
			if ( ! empty( $cf['value'] ) && is_scalar( $cf['value'] ) ) {
				$cf_name = isset( $cf['name'] ) ? strtolower( (string) $cf['name'] ) : '';
				if ( false !== stripos( $cf_name, 'name' ) || false !== stripos( $cf_name, 'नाव' ) ) {
					$candidates[] = trim( (string) $cf['value'] );
				}
			}
		}
	}

	// 5. Evaluate candidates to find the first genuine full name (ignoring pure emails, pure numbers, or IDs)
	foreach ( $candidates as $cand ) {
		$cand = trim( sanitize_text_field( $cand ) );
		if ( '' === $cand || mb_strlen( $cand ) < 2 ) {
			continue;
		}
		if ( false !== strpos( $cand, '@' ) ) {
			continue;
		}
		if ( preg_match( '/^[0-9+\s\-()]+$/', $cand ) ) {
			continue;
		}
		if ( preg_match( '/^(pay_|pl_|rfnd_)[A-Za-z0-9]+$/', $cand ) ) {
			continue;
		}

		return $cand;
	}

	return '';
}

/**
 * Replaces any existing student username records with their genuine Full Name
 * from linked WordPress users (first_name + last_name) or payment records.
 */
function cmp_backfill_replace_usernames_with_full_names() {
	global $wpdb;

	$students = $wpdb->get_results(
		"SELECT id, name, email, phone, user_id FROM " . cmp_table( 'students' ) . " WHERE name IS NOT NULL AND name <> ''"
	);

	if ( empty( $students ) ) {
		return;
	}

	foreach ( $students as $s ) {
		$current_name = trim( (string) $s->name );
		$is_suspicious_username = false;

		// Check if current name looks like a username (e.g. email prefix, contains @, or matches user_login)
		if ( false !== strpos( $current_name, '@' ) ) {
			$is_suspicious_username = true;
		} elseif ( ! empty( $s->email ) && strtolower( $current_name ) === strtolower( strstr( $s->email, '@', true ) ) ) {
			$is_suspicious_username = true;
		} elseif ( $s->user_id > 0 ) {
			$user = get_userdata( $s->user_id );
			if ( $user && strtolower( $current_name ) === strtolower( $user->user_login ) ) {
				$is_suspicious_username = true;
			}
		}

		// Also check if user has actual first_name / last_name stored in WP
		if ( $s->user_id > 0 ) {
			$user = get_userdata( $s->user_id );
			if ( $user ) {
				$first = trim( (string) $user->first_name );
				$last  = trim( (string) $user->last_name );
				$full  = trim( $first . ' ' . $last );
				if ( '' !== $full && $full !== $current_name && ( $is_suspicious_username || ! empty( $first ) ) ) {
					$wpdb->update(
						cmp_table( 'students' ),
						array( 'name' => $full ),
						array( 'id' => (int) $s->id ),
						array( '%s' ),
						array( '%d' )
					);
					continue;
				} elseif ( ! empty( $user->display_name ) && $user->display_name !== $user->user_login && false === strpos( $user->display_name, '@' ) && $is_suspicious_username ) {
					$wpdb->update(
						cmp_table( 'students' ),
						array( 'name' => $user->display_name ),
						array( 'id' => (int) $s->id ),
						array( '%s' ),
						array( '%d' )
					);
					continue;
				}
			}
		}

		// If current name is an email, try cleaning it into clean readable format
		if ( false !== strpos( $current_name, '@' ) && is_email( $current_name ) ) {
			$clean = ucwords( str_replace( array( '.', '_', '-' ), ' ', strstr( $current_name, '@', true ) ) );
			$wpdb->update(
				cmp_table( 'students' ),
				array( 'name' => $clean ),
				array( 'id' => (int) $s->id ),
				array( '%s' ),
				array( '%d' )
			);
		}
	}
}

/**
 * Returns whether a Razorpay payment matches a notes/metadata search.
 *
 * @param array  $payment Razorpay payment.
 * @param string $search Search text.
 * @return bool
 */
function cmp_razorpay_payment_matches_search( $payment, $search = '' ) {
	$search = trim( sanitize_text_field( $search ) );

	if ( '' === $search ) {
		return true;
	}

	$meta     = cmp_razorpay_entity_meta( $payment );
	$haystack = implode(
		' ',
		array_filter(
			array(
				isset( $payment['id'] ) ? (string) $payment['id'] : '',
				isset( $payment['description'] ) ? (string) $payment['description'] : '',
				isset( $payment['email'] ) ? (string) $payment['email'] : '',
				isset( $payment['contact'] ) ? (string) $payment['contact'] : '',
				wp_json_encode( $meta ),
			)
		)
	);

	return false !== stripos( $haystack, $search );
}

/**
 * Returns a useful import title from a Razorpay entity.
 *
 * @param array $entity Razorpay entity.
 * @return string
 */
function cmp_razorpay_entity_title( $entity ) {
	$notes = cmp_razorpay_entity_meta( $entity );

	foreach ( array( 'form_name', 'batch_name', 'class_name', 'course_name', 'description', 'reference_id', 'receipt', 'id' ) as $key ) {
		if ( isset( $notes[ $key ] ) && is_scalar( $notes[ $key ] ) && '' !== trim( (string) $notes[ $key ] ) ) {
			return cmp_clean_title_text( $notes[ $key ] );
		}

		if ( isset( $entity[ $key ] ) && is_scalar( $entity[ $key ] ) && '' !== trim( (string) $entity[ $key ] ) ) {
			return cmp_clean_title_text( $entity[ $key ] );
		}
	}

	return __( 'Razorpay Imports', 'class-manager-pro' );
}

/**
 * Returns a fallback batch for unmapped imports.
 *
 * @return object|null
 */
function cmp_get_or_create_fallback_batch() {
	$class_id = cmp_ensure_import_class( __( 'Razorpay Imports', 'class-manager-pro' ), __( 'Created automatically for imported Razorpay data that had no clear batch mapping.', 'class-manager-pro' ) );

	if ( is_wp_error( $class_id ) ) {
		return null;
	}

	$batch = cmp_find_batch_by_name( (int) $class_id, __( 'General Intake', 'class-manager-pro' ) );

	if ( $batch ) {
		return $batch;
	}

	$result = cmp_insert_batch(
		array(
			'class_id'     => (int) $class_id,
			'batch_name'   => __( 'General Intake', 'class-manager-pro' ),
			'status'       => 'active',
			'batch_fee'    => 0,
			'is_free'      => 0,
			'razorpay_link' => '',
		)
	);

	if ( is_wp_error( $result ) ) {
		return null;
	}

	return cmp_get_batch( (int) $result );
}

/**
 * Imports or updates a Razorpay payment link as a batch.
 *
 * @param array $payment_link Razorpay payment link.
 * @return array|WP_Error
 */
function cmp_import_razorpay_payment_link( $payment_link ) {
	$notes        = cmp_razorpay_entity_meta( $payment_link );
	$title        = cmp_razorpay_entity_title( $payment_link );
	$names        = cmp_guess_class_batch_names( $title, $notes );
	$class_id     = cmp_ensure_import_class( $names['class_name'], __( 'Created automatically from Razorpay import.', 'class-manager-pro' ) );
	$batch_fee    = cmp_money_value( isset( $notes['batch_fee'] ) ? $notes['batch_fee'] : 0 );
	$fee_due_date = sanitize_text_field( isset( $notes['fee_due_date'] ) ? $notes['fee_due_date'] : '' );
	$start_date   = sanitize_text_field( isset( $notes['start_date'] ) ? $notes['start_date'] : '' );

	if ( is_wp_error( $class_id ) ) {
		return $class_id;
	}

	if ( $batch_fee <= 0 && ! empty( $payment_link['amount'] ) ) {
		$batch_fee = cmp_razorpay_minor_to_major( $payment_link['amount'] );
	}

	$result = cmp_ensure_import_batch(
		(int) $class_id,
		array(
			'batch_name'       => $names['batch_name'],
			'start_date'       => $start_date,
			'fee_due_date'     => $fee_due_date,
			'status'           => 'active',
			'razorpay_link'    => isset( $payment_link['short_url'] ) ? esc_url_raw( $payment_link['short_url'] ) : '',
			'batch_fee'        => $batch_fee,
			'is_free'          => 0,
			'razorpay_page_id' => isset( $payment_link['id'] ) ? sanitize_text_field( $payment_link['id'] ) : '',
		)
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return $result;
}

/**
 * Imports all captured payments for a Razorpay Payment Page.
 *
 * @param string $page_id Razorpay Payment Page ID.
 * @param string $page_name Optional Payment Page name.
 * @return array|WP_Error
 */
function cmp_import_razorpay_payment_page( $page_id, $page_name = '' ) {
	$page_id   = sanitize_text_field( $page_id );
	$page_name = cmp_clean_title_text( $page_name );

	if ( '' === $page_id ) {
		return new WP_Error( 'cmp_import_page_invalid', __( 'Please enter a Razorpay Payment Page ID.', 'class-manager-pro' ) );
	}

	$payments = cmp_get_successful_razorpay_payments_for_link( $page_id, $page_name );

	if ( is_wp_error( $payments ) ) {
		return $payments;
	}

	if ( empty( $payments ) ) {
		return new WP_Error( 'cmp_import_page_empty', __( 'No payments found for this Payment Page ID', 'class-manager-pro' ) );
	}

	$summary = array(
		'fetched'   => count( $payments ),
		'imported'  => 0,
		'duplicate' => 0,
		'skipped'   => 0,
		'failed'    => 0,
	);

	foreach ( $payments as $payment ) {
		$result = cmp_import_razorpay_payment( $payment );
		$status = isset( $result['status'] ) ? $result['status'] : 'failed';

		if ( isset( $summary[ $status ] ) ) {
			++$summary[ $status ];
		} else {
			++$summary['failed'];
		}
	}

	return $summary;
}

/**
 * Determines whether a Razorpay payment is complete.
 *
 * @param array $payment Razorpay payment entity.
 * @return bool
 */
function cmp_is_successful_razorpay_payment( $payment ) {
	if ( ! is_array( $payment ) ) {
		return false;
	}

	$status = isset( $payment['status'] ) && is_scalar( $payment['status'] ) ? strtolower( trim( (string) $payment['status'] ) ) : '';

	// Explicit failure statuses
	if ( 'failed' === $status ) {
		return false;
	}

	// Recognized successful statuses in Razorpay across payments, orders, payment pages, and links
	$successful_statuses = array( 'captured', 'authorized', 'paid', 'success', 'completed' );

	$is_successful_status = in_array( $status, $successful_statuses, true );
	$is_captured          = isset( $payment['captured'] ) && true === filter_var( $payment['captured'], FILTER_VALIDATE_BOOLEAN );
	$amount               = isset( $payment['amount'] ) ? cmp_razorpay_minor_to_major( $payment['amount'] ) : 0;

	// If marked as captured, authorized, paid, or captured=true, with a positive amount
	if ( ( $is_successful_status || $is_captured ) && $amount > 0 ) {
		return true;
	}

	return false;
}

/**
 * Determines whether a Razorpay payment represents a failed attempt.
 *
 * @param array $payment Razorpay payment entity.
 * @return bool
 */
function cmp_is_failed_razorpay_payment( $payment ) {
	if ( ! is_array( $payment ) ) {
		return false;
	}

	// If already identified as a successful payment, it is definitely not failed
	if ( cmp_is_successful_razorpay_payment( $payment ) ) {
		return false;
	}

	$status = isset( $payment['status'] ) && is_scalar( $payment['status'] ) ? strtolower( trim( (string) $payment['status'] ) ) : '';

	if ( 'failed' === $status ) {
		return true;
	}

	$error_code = ! empty( $payment['error_code'] ) && is_scalar( $payment['error_code'] ) ? strtolower( trim( (string) $payment['error_code'] ) ) : '';
	$error_desc = ! empty( $payment['error_description'] ) && is_scalar( $payment['error_description'] ) ? strtolower( trim( (string) $payment['error_description'] ) ) : '';

	if ( ( '' !== $error_code && 'null' !== $error_code ) || ( '' !== $error_desc && 'null' !== $error_desc ) ) {
		return true;
	}

	return false;
}

/**
 * Extracts all candidate references from Razorpay payment, link, and webhook payload.
 *
 * @param array $payment Payment entity.
 * @param array $payment_link Payment Link entity.
 * @param array $payload Raw webhook payload.
 * @return array
 */
function cmp_extract_all_razorpay_references( $payment = array(), $payment_link = array(), $payload = array() ) {
	$payment      = is_array( $payment ) ? $payment : array();
	$payment_link = is_array( $payment_link ) ? $payment_link : array();
	$meta         = array_merge( cmp_razorpay_entity_meta( $payment_link ), cmp_razorpay_entity_meta( $payment ) );
	$references   = array();

	// Direct IDs from payment entity
	if ( ! empty( $payment['payment_link_id'] ) && is_scalar( $payment['payment_link_id'] ) ) {
		$references[] = (string) $payment['payment_link_id'];
	}
	if ( ! empty( $payment['id'] ) && is_scalar( $payment['id'] ) ) {
		$references[] = (string) $payment['id'];
	}
	if ( ! empty( $payment['order_id'] ) && is_scalar( $payment['order_id'] ) ) {
		$references[] = (string) $payment['order_id'];
	}
	if ( ! empty( $payment['invoice_id'] ) && is_scalar( $payment['invoice_id'] ) ) {
		$references[] = (string) $payment['invoice_id'];
	}
	if ( ! empty( $payment['description'] ) && is_scalar( $payment['description'] ) ) {
		$references[] = (string) $payment['description'];
	}
	if ( ! empty( $payment['payment_link_reference_id'] ) && is_scalar( $payment['payment_link_reference_id'] ) ) {
		$references[] = (string) $payment['payment_link_reference_id'];
	}

	// Direct IDs from payment_link entity
	if ( ! empty( $payment_link['id'] ) && is_scalar( $payment_link['id'] ) ) {
		$references[] = (string) $payment_link['id'];
	}
	if ( ! empty( $payment_link['short_url'] ) && is_scalar( $payment_link['short_url'] ) ) {
		$references[] = (string) $payment_link['short_url'];
	}
	if ( ! empty( $payment_link['url'] ) && is_scalar( $payment_link['url'] ) ) {
		$references[] = (string) $payment_link['url'];
	}
	if ( ! empty( $payment_link['reference_id'] ) && is_scalar( $payment_link['reference_id'] ) ) {
		$references[] = (string) $payment_link['reference_id'];
	}
	if ( ! empty( $payment_link['description'] ) && is_scalar( $payment_link['description'] ) ) {
		$references[] = (string) $payment_link['description'];
	}

	// Extract ALL scalar keys and values from notes & metadata
	foreach ( $meta as $k => $v ) {
		if ( is_scalar( $k ) && '' !== trim( (string) $k ) ) {
			$references[] = trim( (string) $k );
		}
		if ( is_scalar( $v ) && '' !== trim( (string) $v ) ) {
			$references[] = trim( (string) $v );
		}
	}

	// Check if any pl_ or plink_ or page_ IDs exist anywhere in the payment JSON
	$raw_json = wp_json_encode( array( $payment, $payment_link, $payload ) );
	if ( preg_match_all( '/\b((?:pl|plink|ppage|page)_[A-Za-z0-9_]+)\b/i', $raw_json, $matches ) ) {
		foreach ( $matches[1] as $match ) {
			$references[] = $match;
		}
	}

	return array_values( array_unique( array_filter( array_map( 'trim', $references ) ) ) );
}

/**
 * Fetches all Razorpay Payment Pages (paginated, static + short-lived cached).
 *
 * @param bool $force_refresh Bypass request/transient cache.
 * @return array
 */
function cmp_get_all_razorpay_payment_pages( $force_refresh = false ) {
	static $memory_cache = null;

	if ( ! $force_refresh && is_array( $memory_cache ) ) {
		return $memory_cache;
	}

	$cache_key = 'cmp_rzp_all_pages_v1';
	if ( ! $force_refresh ) {
		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			$memory_cache = $cached;
			return $cached;
		}
	}

	$all_pages = array();
	$skip      = 0;
	$page_num  = 0;

	do {
		$res = cmp_razorpay_api_get(
			'payment_pages',
			array(
				'count' => 50,
				'skip'  => $skip,
			),
			array(
				'timeout' => 15,
				'retries' => 0,
			)
		);

		if ( is_wp_error( $res ) || empty( $res['items'] ) || ! is_array( $res['items'] ) ) {
			break;
		}

		foreach ( $res['items'] as $item ) {
			if ( is_array( $item ) && ! empty( $item['id'] ) ) {
				$all_pages[ (string) $item['id'] ] = $item;
			}
		}

		if ( count( $res['items'] ) < 50 ) {
			break;
		}

		$skip += count( $res['items'] );
		++$page_num;
	} while ( $page_num < 10 );

	$result = array_values( $all_pages );
	if ( ! empty( $result ) ) {
		$memory_cache = $result;
		set_transient( $cache_key, $result, 900 );
	}

	return $result;
}

/**
 * Matches a URL, slug, ID, or title against Razorpay's Payment Pages collection.
 *
 * @param string $reference Raw reference (pl_..., custom slug, short_url, pages.razorpay.com URL, or title).
 * @param string $page_name Optional title hint.
 * @return array|null
 */
function cmp_find_razorpay_payment_page_in_collection( $reference, $page_name = '' ) {
	$reference = trim( sanitize_text_field( (string) $reference ) );
	$page_name = cmp_clean_title_text( $page_name );

	if ( '' === $reference && '' === $page_name ) {
		return null;
	}

	$norm       = cmp_normalize_razorpay_page_reference( $reference );
	$candidates = array_values(
		array_unique(
			array_filter(
				array(
					$norm['payment_page_id'],
					$norm['page_slug'],
					$norm['url'],
					$reference,
					$page_name,
				)
			)
		)
	);

	// Also extract path tail for URLs if different from segments[0]
	if ( '' !== $norm['url'] ) {
		$url_path = trim( (string) wp_parse_url( $norm['url'], PHP_URL_PATH ), '/' );
		if ( '' !== $url_path ) {
			$url_segs = array_values( array_filter( explode( '/', $url_path ), 'strlen' ) );
			if ( ! empty( $url_segs ) ) {
				$candidates[] = sanitize_text_field( $url_segs[0] );
				$tail         = sanitize_text_field( end( $url_segs ) );
				if ( 'view' !== strtolower( $tail ) ) {
					$candidates[] = $tail;
				}
			}
		}
		$candidates[] = rtrim( strtolower( $norm['url'] ), '/' );
	}
	$candidates = array_values( array_unique( array_filter( $candidates ) ) );

	$all_pages = cmp_get_all_razorpay_payment_pages();

	foreach ( $all_pages as $rp ) {
		$rp_id        = isset( $rp['id'] ) ? trim( (string) $rp['id'] ) : '';
		$rp_slug      = isset( $rp['slug'] ) ? trim( (string) $rp['slug'] ) : '';
		$rp_title     = isset( $rp['title'] ) ? trim( (string) $rp['title'] ) : '';
		$rp_short_url = isset( $rp['short_url'] ) ? rtrim( trim( (string) $rp['short_url'] ), '/' ) : '';
		$rp_short_seg = '';
		if ( '' !== $rp_short_url ) {
			$s_path = trim( (string) wp_parse_url( $rp_short_url, PHP_URL_PATH ), '/' );
			$s_segs = '' !== $s_path ? array_values( array_filter( explode( '/', $s_path ), 'strlen' ) ) : array();
			if ( ! empty( $s_segs ) ) {
				$rp_short_seg = 'view' === strtolower( (string) end( $s_segs ) ) ? (string) $s_segs[0] : (string) end( $s_segs );
			}
		}

		foreach ( $candidates as $cand ) {
			if (
				( '' !== $rp_id && 0 === strcasecmp( $cand, $rp_id ) ) ||
				( '' !== $rp_slug && 0 === strcasecmp( $cand, $rp_slug ) ) ||
				( '' !== $rp_short_url && 0 === strcasecmp( rtrim( $cand, '/' ), $rp_short_url ) ) ||
				( '' !== $rp_short_seg && 0 === strcasecmp( $cand, $rp_short_seg ) ) ||
				( '' !== $rp_title && 0 === strcasecmp( $cand, $rp_title ) )
			) {
				return $rp;
			}
		}
	}

	return null;
}

/**
 * Checks if a payment strictly belongs to a DIFFERENT Razorpay Payment Page based on explicit
 * structured identifiers (never via broad raw-JSON substring matching).
 *
 * @param array $payment Razorpay payment entity.
 * @param array $other_page Normalized descriptor of another Payment Page.
 * @param array $target_titles Titles belonging to the current target page.
 * @return bool
 */
function cmp_payment_strictly_belongs_to_other_page( $payment, $other_page, $target_titles = array() ) {
	if ( ! is_array( $payment ) || ! is_array( $other_page ) ) {
		return false;
	}

	$op_id        = isset( $other_page['id'] ) ? trim( (string) $other_page['id'] ) : '';
	$op_slug      = isset( $other_page['slug'] ) ? trim( (string) $other_page['slug'] ) : '';
	$op_short_url = isset( $other_page['short_url'] ) ? rtrim( trim( (string) $other_page['short_url'] ), '/' ) : '';
	$op_titles    = isset( $other_page['exact_titles'] ) && is_array( $other_page['exact_titles'] ) ? $other_page['exact_titles'] : array();
	$notes        = isset( $payment['notes'] ) && is_array( $payment['notes'] ) ? $payment['notes'] : array();

	if ( '' !== $op_id ) {
		foreach ( array( 'payment_page_id', 'page_id', 'razorpay_page_id', 'payment_link_id' ) as $ref_key ) {
			if ( ! empty( $notes[ $ref_key ] ) && is_scalar( $notes[ $ref_key ] ) && 0 === strcasecmp( trim( (string) $notes[ $ref_key ] ), $op_id ) ) {
				return true;
			}
		}
		if ( ! empty( $payment['payment_link_id'] ) && 0 === strcasecmp( trim( (string) $payment['payment_link_id'] ), $op_id ) ) {
			return true;
		}
	}

	if ( '' !== $op_slug && ! empty( $notes['page_slug'] ) && is_scalar( $notes['page_slug'] ) && 0 === strcasecmp( trim( (string) $notes['page_slug'] ), $op_slug ) ) {
		return true;
	}

	if ( '' !== $op_short_url ) {
		foreach ( array( 'payment_page_url', 'short_url' ) as $url_key ) {
			if ( ! empty( $notes[ $url_key ] ) && is_scalar( $notes[ $url_key ] ) && 0 === strcasecmp( rtrim( trim( (string) $notes[ $url_key ] ), '/' ), $op_short_url ) ) {
				return true;
			}
		}
	}

	// Only match title strictly on description or explicit page_name/form_name when it differs from target page's own titles
	$target_lower = array_map( 'strtolower', array_filter( array_map( 'trim', $target_titles ) ) );
	$cand_titles  = array();
	if ( ! empty( $payment['description'] ) && is_scalar( $payment['description'] ) ) {
		$cand_titles[] = trim( (string) $payment['description'] );
	}
	foreach ( array( 'form_name', 'page_name', 'payment_page_name' ) as $tkey ) {
		if ( ! empty( $notes[ $tkey ] ) && is_scalar( $notes[ $tkey ] ) ) {
			$cand_titles[] = trim( (string) $notes[ $tkey ] );
		}
	}

	foreach ( $cand_titles as $ct ) {
		if ( '' === $ct || in_array( strtolower( $ct ), $target_lower, true ) ) {
			continue;
		}
		foreach ( $op_titles as $ot ) {
			if ( strlen( $ot ) >= 4 && 0 === strcasecmp( $ct, $ot ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Retrieves and caches structured Razorpay Payment Page metadata for a given page ID, slug, or URL.
 *
 * @param string $page_id Razorpay Page ID, slug, or URL (e.g. 'pl_U4jCX48MEIqznM').
 * @param bool   $force_refresh Bypass transient cache to read fresh live counters.
 * @return array
 */
function cmp_get_cached_razorpay_page_details( $page_id, $force_refresh = false ) {
	$page_id = trim( sanitize_text_field( (string) $page_id ) );
	$empty   = array(
		'id'            => '',
		'title'         => '',
		'slug'          => '',
		'short_url'     => '',
		'status'        => '',
		'created_at'    => 0,
		'updated_at'    => 0,
		'unit_amount'   => 0,
		'quantity_sold' => 0,
		'item_titles'   => array(),
	);

	if ( '' === $page_id ) {
		return $empty;
	}

	$norm     = cmp_normalize_razorpay_page_reference( $page_id );
	$clean_id = ! empty( $norm['payment_page_id'] ) ? $norm['payment_page_id'] : ( ! empty( $norm['page_slug'] ) ? $norm['page_slug'] : $page_id );
	if ( preg_match( '/\b(pl_[A-Za-z0-9_]+)\b/i', $clean_id, $m ) ) {
		$clean_id = $m[1];
	}

	if ( 0 === stripos( $clean_id, 'plink_' ) || ! empty( $norm['payment_link_id'] ) ) {
		return $empty;
	}

	$cache_key = 'cmp_rzp_pg_details_' . md5( strtolower( $page_id . '|' . $clean_id ) );
	if ( ! $force_refresh ) {
		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) && isset( $cached['id'] ) ) {
			return $cached;
		}
	}

	$page_data = null;

	// Fetch directly by Payment Page ID so accounts with >100 pages always resolve immediately
	if ( 0 === stripos( $clean_id, 'pl_' ) ) {
		$res = cmp_razorpay_api_get( 'payment_pages/' . rawurlencode( $clean_id ), array(), array( 'timeout' => 15 ) );
		if ( ! is_wp_error( $res ) && is_array( $res ) && ! empty( $res['id'] ) ) {
			$page_data = $res;
		}
	}

	// Fallback 1: search full paginated payment_pages collection by slug, short_url, URL, or title
	if ( ! $page_data ) {
		$matched_rp = cmp_find_razorpay_payment_page_in_collection( $page_id );
		if ( is_array( $matched_rp ) && ! empty( $matched_rp['id'] ) ) {
			$page_data = $matched_rp;
		}
	}

	// Fallback 2: resolve custom slug / rzp.io short URL via public page metadata -> fetch pl_... API details
	if ( ! $page_data ) {
		$pub_meta = cmp_get_razorpay_public_page_metadata( $page_id );
		if ( ! empty( $pub_meta['payment_page_id'] ) && 0 === stripos( $pub_meta['payment_page_id'], 'pl_' ) ) {
			$res = cmp_razorpay_api_get( 'payment_pages/' . rawurlencode( $pub_meta['payment_page_id'] ), array(), array( 'timeout' => 15 ) );
			if ( ! is_wp_error( $res ) && is_array( $res ) && ! empty( $res['id'] ) ) {
				$page_data = $res;
			}
		}
	}

	if ( ! is_array( $page_data ) || empty( $page_data['id'] ) ) {
		if ( ! $force_refresh ) {
			set_transient( $cache_key, $empty, 120 );
		}
		return $empty;
	}

	$items_arr     = isset( $page_data['payment_page_items'] ) && is_array( $page_data['payment_page_items'] ) ? $page_data['payment_page_items'] : array();
	$unit_amount   = 0;
	$quantity_sold = 0;
	$item_titles   = array();

	foreach ( $items_arr as $idx => $p_item ) {
		if ( ! empty( $p_item['quantity_sold'] ) ) {
			$quantity_sold += (int) $p_item['quantity_sold'];
		}
		if ( ! empty( $p_item['item'] ) && is_array( $p_item['item'] ) ) {
			if ( 0 === $idx && ! empty( $p_item['item']['amount'] ) ) {
				$unit_amount = (int) $p_item['item']['amount'];
			} elseif ( 0 === $unit_amount && ! empty( $p_item['item']['amount'] ) ) {
				$unit_amount = (int) $p_item['item']['amount'];
			}
			if ( ! empty( $p_item['item']['name'] ) ) {
				$item_titles[] = sanitize_text_field( (string) $p_item['item']['name'] );
			}
			if ( ! empty( $p_item['item']['description'] ) ) {
				$item_titles[] = sanitize_text_field( (string) $p_item['item']['description'] );
			}
		}
	}

	$details = array(
		'id'            => sanitize_text_field( (string) $page_data['id'] ),
		'title'         => ! empty( $page_data['title'] ) ? sanitize_text_field( (string) $page_data['title'] ) : '',
		'slug'          => ! empty( $page_data['slug'] ) ? sanitize_text_field( (string) $page_data['slug'] ) : '',
		'short_url'     => ! empty( $page_data['short_url'] ) ? esc_url_raw( (string) $page_data['short_url'] ) : '',
		'status'        => ! empty( $page_data['status'] ) ? strtolower( sanitize_text_field( (string) $page_data['status'] ) ) : '',
		'created_at'    => ! empty( $page_data['created_at'] ) ? (int) $page_data['created_at'] : 0,
		'updated_at'    => ! empty( $page_data['updated_at'] ) ? (int) $page_data['updated_at'] : 0,
		'unit_amount'   => $unit_amount,
		'quantity_sold' => $quantity_sold,
		'item_titles'   => array_values( array_unique( array_filter( $item_titles ) ) ),
	);

	set_transient( $cache_key, $details, 900 );
	if ( '' !== $details['title'] ) {
		set_transient( 'cmp_rzp_pg_title_' . md5( $details['id'] ), $details['title'], 900 );
	}

	return $details;
}

/**
 * Retrieves and caches the title of a Razorpay Payment Page by its ID.
 *
 * @param string $page_id Razorpay Page ID (e.g. 'pl_U4jCX48MEIqznM').
 * @return string Page title or empty string.
 */
function cmp_get_cached_razorpay_page_title( $page_id ) {
	$details = cmp_get_cached_razorpay_page_details( $page_id );
	return ! empty( $details['title'] ) ? (string) $details['title'] : '';
}

/**
 * Determines whether a Razorpay payment belongs to a specific Payment Page ID, reference, or title.
 *
 * @param array        $payment Razorpay payment entity.
 * @param string       $target_reference Page ID, link ID, URL, or slug (e.g. 'pl_TtZ3AHnvOHwHw2').
 * @param array|string $target_title Optional page, class, or batch title(s).
 * @return bool
 */
function cmp_payment_matches_reference_or_title( $payment, $target_reference = '', $target_title = '' ) {
	if ( ! is_array( $payment ) ) {
		return false;
	}

	$target_reference = trim( (string) $target_reference );
	$target_titles    = array();

	if ( is_array( $target_title ) ) {
		foreach ( $target_title as $tt ) {
			if ( is_scalar( $tt ) && '' !== trim( (string) $tt ) ) {
				$target_titles[] = trim( (string) $tt );
			}
		}
	} elseif ( is_scalar( $target_title ) && '' !== trim( (string) $target_title ) ) {
		$target_titles[] = trim( (string) $target_title );
	}

	if ( '' === $target_reference && empty( $target_titles ) ) {
		return false;
	}

	// Extract clean page ID or slug properly via normalized parser (avoids "/view" token).
	$norm_target     = cmp_normalize_razorpay_page_reference( $target_reference );
	$clean_target_id = ! empty( $norm_target['payment_page_id'] )
		? $norm_target['payment_page_id']
		: ( ! empty( $norm_target['payment_link_id'] )
			? $norm_target['payment_link_id']
			: ( ! empty( $norm_target['page_slug'] ) ? $norm_target['page_slug'] : $target_reference ) );

	// Build target tokens
	$tokens = array();

	if ( '' !== $target_reference ) {
		$tokens[] = strtolower( $target_reference );
	}

	if ( '' !== $clean_target_id ) {
		$tokens[] = strtolower( $clean_target_id );
		if ( 0 === stripos( $clean_target_id, 'pl_' ) || 0 === stripos( $clean_target_id, 'plink_' ) ) {
			$prefix_len = 0 === stripos( $clean_target_id, 'plink_' ) ? 6 : 3;
			$tokens[]   = strtolower( substr( $clean_target_id, $prefix_len ) );
		}
	}

	if ( ! empty( $norm_target['page_slug'] ) && strlen( $norm_target['page_slug'] ) >= 4 ) {
		$tokens[] = strtolower( $norm_target['page_slug'] );
	}

	$tokens = array_values( array_unique( array_filter( $tokens ) ) );

	// Filter out short/numeric/schema words from title matching to prevent false-positive JSON matches
	$generic_skip  = array( 'fee', 'fees', 'tax', 'pay', 'paid', 'card', 'upi', 'bank', 'order', 'payment', 'captured', 'status', 'email', 'phone', 'name', 'city', 'class', 'batch', 'course', 'online', 'view', 'inr' );
	$clean_titles  = array();
	foreach ( $target_titles as $tt ) {
		$tt = trim( (string) $tt );
		if ( strlen( $tt ) < 4 || is_numeric( $tt ) || in_array( strtolower( $tt ), $generic_skip, true ) ) {
			continue;
		}
		$clean_titles[] = $tt;
	}

	// Strict guard: if payment carries an explicit page/link ID that conflicts with target, reject immediately
	$notes = isset( $payment['notes'] ) && is_array( $payment['notes'] ) ? $payment['notes'] : array();
	if ( '' !== $clean_target_id ) {
		foreach ( array( 'payment_page_id', 'page_id', 'razorpay_page_id', 'payment_link_id' ) as $strict_key ) {
			if ( ! empty( $notes[ $strict_key ] ) && is_scalar( $notes[ $strict_key ] ) ) {
				$explicit_val = strtolower( trim( (string) $notes[ $strict_key ] ) );
				if ( '' !== $explicit_val && ! in_array( $explicit_val, $tokens, true ) ) {
					return false;
				}
			}
		}
		if ( ! empty( $payment['payment_link_id'] ) && is_scalar( $payment['payment_link_id'] ) ) {
			$plink_val = strtolower( trim( (string) $payment['payment_link_id'] ) );
			if ( '' !== $plink_val && ! in_array( $plink_val, $tokens, true ) ) {
				return false;
			}
		}
	}

	// 1. Check notes object directly
	$title_note_keys = array( 'form_name', 'page_name', 'payment_page_name', 'page_title', 'class_name', 'batch_name', 'title', 'course', 'order_receipt', 'payment_page_url', 'page_slug', 'short_url' );

	foreach ( $notes as $note_key => $note_val ) {
		if ( is_scalar( $note_val ) ) {
			$val_str   = trim( (string) $note_val );
			$val_lower = strtolower( $val_str );

			foreach ( $tokens as $token ) {
				if ( '' !== $token && ( $val_lower === $token || ( strlen( $token ) >= 6 && false !== strpos( $val_lower, $token ) ) ) ) {
					return true;
				}
			}

			$is_title_key = in_array( strtolower( (string) $note_key ), $title_note_keys, true );
			if ( $is_title_key && '' !== $val_str ) {
				foreach ( $clean_titles as $tt ) {
					if ( 0 === strcasecmp( $val_str, $tt ) || ( strlen( $tt ) >= 6 && ( false !== stripos( $val_str, $tt ) || ( strlen( $val_str ) >= 6 && false !== stripos( $tt, $val_str ) ) ) ) ) {
						return true;
					}
				}
			}
		}

		if ( is_scalar( $note_key ) ) {
			$key_lower = strtolower( trim( (string) $note_key ) );
			foreach ( $tokens as $token ) {
				if ( strlen( $token ) >= 6 && false !== strpos( $key_lower, $token ) ) {
					return true;
				}
			}
		}
	}

	// 2. Check payment description (e.g. holds Payment Page Title like "Ready Rangoli Class")
	if ( ! empty( $payment['description'] ) && is_scalar( $payment['description'] ) ) {
		$desc       = trim( (string) $payment['description'] );
		$desc_lower = strtolower( $desc );

		foreach ( $tokens as $token ) {
			if ( strlen( $token ) >= 5 && false !== strpos( $desc_lower, $token ) ) {
				return true;
			}
		}

		foreach ( $clean_titles as $tt ) {
			if ( 0 === strcasecmp( $desc, $tt ) || ( strlen( $tt ) >= 6 && ( false !== stripos( $desc, $tt ) || ( strlen( $desc ) >= 6 && false !== stripos( $tt, $desc ) ) ) ) ) {
				return true;
			}
		}
	}

	// 3. Check payment_link_id on payment
	if ( ! empty( $payment['payment_link_id'] ) && is_scalar( $payment['payment_link_id'] ) ) {
		$plink = strtolower( trim( (string) $payment['payment_link_id'] ) );
		foreach ( $tokens as $token ) {
			if ( '' !== $token && $plink === $token ) {
				return true;
			}
		}
	}

	// 4. Raw JSON check ONLY for unique IDs / long slugs (never loose titles!)
	if ( '' !== $clean_target_id && ( 0 === stripos( $clean_target_id, 'pl_' ) || 0 === stripos( $clean_target_id, 'plink_' ) || strlen( $clean_target_id ) >= 6 ) ) {
		static $raw_json_cache = array();
		$cache_id              = isset( $payment['id'] ) && is_scalar( $payment['id'] ) ? (string) $payment['id'] : '';
		if ( '' !== $cache_id ) {
			$json_sig = $cache_id . '|' . count( $notes ) . '|' . ( isset( $notes['order_product_id'] ) ? (string) $notes['order_product_id'] : '' ) . '|' . ( isset( $notes['invoice_items'] ) ? (string) $notes['invoice_items'] : '' );
			if ( ! isset( $raw_json_cache[ $json_sig ] ) ) {
				if ( count( $raw_json_cache ) > 400 ) {
					$raw_json_cache = array();
				}
				$raw_json_cache[ $json_sig ] = (string) wp_json_encode( $payment );
			}
			$raw_json = $raw_json_cache[ $json_sig ];
		} else {
			$raw_json = (string) wp_json_encode( $payment );
		}
		if ( false !== stripos( $raw_json, $clean_target_id ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Reads the payment-link/page ID from a Razorpay payment entity.
 *
 * @param array $payment Razorpay payment entity.
 * @return string
 */
function cmp_razorpay_payment_link_id_from_payment( $payment ) {
	if ( ! is_array( $payment ) ) {
		return '';
	}

	$meta = cmp_razorpay_entity_meta( $payment );

	foreach ( array( $payment, $meta ) as $source ) {
		foreach ( array( 'payment_link_id', 'razorpay_page_id', 'payment_page_id', 'page_id' ) as $key ) {
			if ( isset( $source[ $key ] ) && is_scalar( $source[ $key ] ) && '' !== trim( (string) $source[ $key ] ) ) {
				return sanitize_text_field( $source[ $key ] );
			}
		}
	}

	return '';
}

/**
 * Keeps only captured, paid Razorpay payments, optionally for one page.
 *
 * @param array  $payments Razorpay payment rows.
 * @param string $page_id Optional payment-link/page ID.
 * @param string $search Optional notes/metadata search text.
 * @return array
 */
function cmp_filter_successful_razorpay_payments( $payments, $page_id = '', $search = '' ) {
	$page_id  = sanitize_text_field( $page_id );
	$filtered = array();
	$seen     = array();

	foreach ( $payments as $payment ) {
		if ( ! is_array( $payment ) || ! cmp_is_successful_razorpay_payment( $payment ) ) {
			continue;
		}

		if ( '' !== $page_id && $page_id !== cmp_razorpay_payment_link_id_from_payment( $payment ) ) {
			continue;
		}

		if ( ! cmp_razorpay_payment_matches_search( $payment, $search ) ) {
			continue;
		}

		$payment_id = isset( $payment['id'] ) && is_scalar( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

		if ( '' !== $payment_id ) {
			if ( isset( $seen[ $payment_id ] ) ) {
				continue;
			}

			$seen[ $payment_id ] = true;
		}

		$filtered[] = $payment;
	}

	return $filtered;
}

/**
 * Returns payment-link IDs that have at least one successful payment.
 *
 * @param array $payments Successful Razorpay payments.
 * @return array
 */
function cmp_successful_razorpay_payment_link_ids( $payments ) {
	$page_ids = array();

	foreach ( $payments as $payment ) {
		$page_id = cmp_razorpay_payment_link_id_from_payment( $payment );

		if ( '' !== $page_id ) {
			$page_ids[] = $page_id;
		}
	}

	return array_values( array_unique( $page_ids ) );
}

/**
 * Resolves a batch from Razorpay payment notes, metadata, or link references.
 *
 * @param array $payment Razorpay payment.
 * @param array $link_map Imported link map.
 * @return object|null
 */
function cmp_resolve_batch_from_razorpay_payment( $payment, $link_map = array() ) {
	$meta            = cmp_razorpay_entity_meta( $payment );
	$payment_link_id = cmp_razorpay_payment_link_id_from_payment( $payment );
	$batch_id        = isset( $meta['batch_id'] ) ? absint( $meta['batch_id'] ) : 0;

	if ( $batch_id ) {
		$batch = cmp_get_batch( $batch_id );

		if ( $batch ) {
			return $batch;
		}
	}

	$batch_token = cmp_first_scalar_value(
		array(
			$meta['batch_token'] ?? '',
			$meta['cmp_batch_token'] ?? '',
			$meta['public_token'] ?? '',
		)
	);

	if ( '' !== $batch_token ) {
		$batch = cmp_get_batch_by_token( $batch_token );

		if ( $batch ) {
			return $batch;
		}
	}

	if ( $payment_link_id && isset( $link_map[ $payment_link_id ]['batch'] ) ) {
		return $link_map[ $payment_link_id ]['batch'];
	}

	$references = array(
		$payment_link_id,
		$meta['payment_link'] ?? '',
		$meta['payment_link_id'] ?? '',
		$meta['payment_page_id'] ?? '',
		$meta['razorpay_page_id'] ?? '',
		$meta['page_id'] ?? '',
		$meta['razorpay_link'] ?? '',
		isset( $payment['description'] ) ? $payment['description'] : '',
		isset( $payment['payment_link_reference_id'] ) ? $payment['payment_link_reference_id'] : '',
	);

	$batch = cmp_get_batch_by_razorpay_reference( $references );

	if ( $batch ) {
		return $batch;
	}

	$class_id   = isset( $meta['class_id'] ) ? absint( $meta['class_id'] ) : 0;
	$batch_name = sanitize_text_field( cmp_first_scalar_value( array( $meta['batch_name'] ?? '', $meta['form_name'] ?? '' ) ) );

	if ( $class_id && '' !== $batch_name ) {
		return cmp_find_batch_by_name( $class_id, $batch_name );
	}

	global $wpdb;
	$configured_batches = $wpdb->get_results(
		'SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee,
		        COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
		WHERE ( b.razorpay_page_id IS NOT NULL AND b.razorpay_page_id <> "" )
		   OR ( b.razorpay_link IS NOT NULL AND b.razorpay_link <> "" )
		ORDER BY b.id DESC'
	);

	if ( ! empty( $configured_batches ) ) {
		$amount_major   = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );
		$possible_title = trim( (string) cmp_first_scalar_value( array( $payment['description'] ?? '', $meta['form_name'] ?? '', $meta['page_title'] ?? '', $meta['batch_name'] ?? '', $meta['title'] ?? '' ) ) );

		foreach ( $configured_batches as $cb ) {
			$cb_fee = (float) $cb->effective_fee;
			if ( $cb_fee > 0 && $amount_major > 0 && abs( $cb_fee - $amount_major ) >= 0.01 ) {
				continue;
			}

			$page_id      = ! empty( $cb->razorpay_page_id ) ? $cb->razorpay_page_id : $cb->razorpay_link;
			$batch_titles = array_filter( array( $cb->batch_name, $cb->class_name, trim( (string) $cb->class_name . ' ' . (string) $cb->batch_name ) ) );
			if ( function_exists( 'cmp_get_cached_razorpay_page_title' ) ) {
				$cached_title = cmp_get_cached_razorpay_page_title( $page_id );
				if ( ! empty( $cached_title ) ) {
					$batch_titles[] = $cached_title;
				}
			}

			if ( cmp_payment_matches_reference_or_title( $payment, $page_id, $batch_titles ) ) {
				return $cb;
			}

			if ( '' !== $possible_title ) {
				foreach ( $batch_titles as $bt ) {
					if ( strlen( $bt ) >= 3 && ( false !== stripos( $bt, $possible_title ) || false !== stripos( $possible_title, $bt ) ) ) {
						return $cb;
					}
				}
			}
		}
	}

	return null;
}

/**
 * Creates or updates a student from imported Razorpay payment context.
 *
 * @param array       $payment Razorpay payment entity.
 * @param object|null $batch Batch object.
 * @return int|WP_Error
 */
function cmp_upsert_import_student_from_payment( $payment, $batch = null ) {
	$notes     = cmp_razorpay_entity_meta( $payment );
	$name      = cmp_extract_razorpay_full_name( $payment );
	if ( '' === $name ) {
		$name = cmp_prepare_import_student_name( cmp_first_scalar_value( array( $notes['name'] ?? '', $notes['student_name'] ?? '', $notes['customer_name'] ?? '', $payment['name'] ?? '', $payment['customer_name'] ?? '' ) ) );
	}
	$email     = sanitize_email( cmp_first_scalar_value( array( $notes['email'] ?? '', $notes['student_email'] ?? '', $notes['customer_email'] ?? '', $payment['email'] ?? '', $payment['customer_email'] ?? '' ) ) );
	$phone     = cmp_clean_import_phone_number( cmp_first_scalar_value( array( $notes['phone'] ?? '', $notes['mobile'] ?? '', $notes['contact'] ?? '', $notes['student_phone'] ?? '', $notes['student_mobile'] ?? '', $payment['contact'] ?? '', $payment['phone'] ?? '', $payment['customer_contact'] ?? '' ) ) );
	$total_fee = cmp_money_value( isset( $notes['total_fee'] ) ? $notes['total_fee'] : 0 );
	$amount    = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );
	$city_raw  = '';
	$city_keys = array( 'city', 'student_city', 'city_original', 'town', 'district', 'location', 'address_city', 'गाव', 'शहर', 'गाव/शहर', 'गाव / शहर' );
	foreach ( (array) $notes as $n_key => $n_val ) {
		$clean_k = strtolower( trim( (string) $n_key ) );
		if ( in_array( $clean_k, $city_keys, true ) || false !== stripos( $clean_k, 'city' ) || false !== stripos( $clean_k, 'शहर' ) || false !== stripos( $clean_k, 'गाव' ) ) {
			if ( is_scalar( $n_val ) ) {
				$candidate = trim( (string) $n_val );
				if ( '' !== $candidate && ! is_numeric( $candidate ) && ! preg_match( '/^0+(\.0+)?$/', $candidate ) ) {
					$city_raw = sanitize_text_field( $candidate );
					break;
				}
			}
		}
	}
	if ( '' === $city_raw && ! empty( $payment['notes'] ) && is_array( $payment['notes'] ) ) {
		foreach ( $payment['notes'] as $n_key => $n_val ) {
			$clean_k = strtolower( trim( (string) $n_key ) );
			if ( in_array( $clean_k, $city_keys, true ) || false !== stripos( $clean_k, 'city' ) || false !== stripos( $clean_k, 'शहर' ) || false !== stripos( $clean_k, 'गाव' ) ) {
				if ( is_scalar( $n_val ) ) {
					$candidate = trim( (string) $n_val );
					if ( '' !== $candidate && ! is_numeric( $candidate ) && ! preg_match( '/^0+(\.0+)?$/', $candidate ) ) {
						$city_raw = sanitize_text_field( $candidate );
						break;
					}
				}
			}
		}
	}
	$city_data = cmp_normalize_city_name( $city_raw );
	$lead_source = cmp_normalize_lead_source_name( cmp_first_scalar_value( array( $notes['lead_source'] ?? '', $notes['source'] ?? '', $payment['notes']['lead_source'] ?? '' ) ) );

	if ( '' === $name ) {
		if ( '' !== $email ) {
			$email_parts = explode( '@', $email );
			$name        = sanitize_text_field( isset( $email_parts[0] ) ? $email_parts[0] : $email );
		} else {
			$name = $phone;
		}
	}

	if ( '' === $phone ) {
		$phone = '' !== $email ? $email : sanitize_text_field( isset( $payment['id'] ) ? $payment['id'] : '' );
	}

	if ( ! $batch ) {
		return new WP_Error( 'cmp_import_batch_missing', __( 'No matching batch found for this Razorpay payment.', 'class-manager-pro' ) );
	}

	if ( ! cmp_registration_email_is_valid( $email ) ) {
		$clean_phone = preg_replace( '/\D+/', '', (string) $phone );
		if ( '' !== $clean_phone ) {
			$email = $clean_phone . '@noemail.local';
		} else {
			$clean_pay_id = preg_replace( '/[^A-Za-z0-9_]/', '', isset( $payment['id'] ) ? (string) $payment['id'] : '' );
			$email        = 'student_' . ( '' !== $clean_pay_id ? $clean_pay_id : wp_generate_password( 8, false ) ) . '@noemail.local';
		}
	}

	$effective_batch_fee = $batch ? (float) cmp_get_batch_effective_fee( $batch ) : 0;
	if ( $effective_batch_fee > 0 ) {
		$total_fee = $effective_batch_fee;
	} elseif ( $total_fee <= 0 ) {
		$total_fee = $amount > 0 ? $amount : 0;
	}

	return cmp_process_batch_registration(
		$batch,
		array(
			'name'  => $name,
			'phone' => $phone,
			'email' => $email,
			'city_original' => $city_data['original'],
			'city'          => $city_data['normalized'],
			'lead_source'   => $lead_source,
		),
		array(
			'registration_method'     => 'razorpay_import',
			'registration_source'     => 'razorpay_import',
			'send_notifications'      => true,
			'allow_capacity_override' => true,
			'total_fee'               => $total_fee,
			'paid_fee'                => null,
			'status'                  => 'active',
			'notes_prefix'            => __( 'Created during Razorpay import.', 'class-manager-pro' ),
		)
	);
}

/**
 * Imports a captured Razorpay payment.
 *
 * @param array $payment Razorpay payment.
 * @param array $link_map Imported link map.
 * @return array
 */
function cmp_import_razorpay_payment( $payment, $link_map = array() ) {
	if ( ! cmp_is_successful_razorpay_payment( $payment ) ) {
		return array( 'status' => 'skipped' );
	}

	$amount = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );

	if ( $amount <= 0 ) {
		return array( 'status' => 'skipped' );
	}

	$payment_link_id = cmp_razorpay_payment_link_id_from_payment( $payment );
	$batch           = cmp_resolve_batch_from_razorpay_payment( $payment, $link_map );

	if ( ! $batch ) {
		return array(
			'status'  => 'skipped',
			'message' => __( 'Skipped: No batch matched for this Razorpay Page ID or reference.', 'class-manager-pro' ),
		);
	}

	$effective_batch_fee = (float) cmp_get_batch_effective_fee( $batch );
	if ( $effective_batch_fee > 0 && abs( $effective_batch_fee - (float) $amount ) >= 0.01 ) {
		return array(
			'status'  => 'skipped',
			'message' => sprintf( 'Payment amount (%.2f) does not match batch fee (%.2f).', $amount, $effective_batch_fee ),
		);
	}

	$batch_fee = (float) cmp_get_batch_effective_fee( $batch );
	if ( $batch_fee > 0 && abs( $batch_fee - (float) $amount ) >= 0.01 ) {
		return array(
			'status'  => 'skipped',
			'message' => sprintf( __( 'Skipped: Payment amount (%.2f) does not match batch fee (%.2f).', 'class-manager-pro' ), $amount, $batch_fee ),
		);
	}

	$student_id = cmp_upsert_import_student_from_payment( $payment, $batch );

	if ( is_wp_error( $student_id ) ) {
		return array(
			'status'  => 'error',
			'message' => $student_id->get_error_message(),
		);
	}

	$payment_date = isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] )
		? wp_date( 'Y-m-d H:i:s', (int) $payment['created_at'] )
		: cmp_current_datetime();
	$payment_student = cmp_get_student( (int) $student_id );
	$payment_class_id = $batch ? (int) $batch->class_id : ( $payment_student ? (int) $payment_student->class_id : 0 );
	$payment_batch_id = $batch ? (int) $batch->id : ( $payment_student ? (int) $payment_student->batch_id : 0 );

	$result = cmp_insert_payment(
		array(
			'student_id'           => (int) $student_id,
			'class_id'             => $payment_class_id,
			'batch_id'             => $payment_batch_id,
			'amount'               => $amount,
			'apply_gateway_charge' => 1,
			'payment_mode'         => 'razorpay',
			'transaction_id'       => $transaction_id,
			'payment_date'         => $payment_date,
			'allow_overpayment'    => 1,
		)
	);

	if ( is_wp_error( $result ) ) {
		return array(
			'status'  => 'error',
			'message' => $result->get_error_message(),
		);
	}

	return array(
		'status'     => 'imported',
		'student_id' => (int) $student_id,
		'payment_id' => (int) $result,
	);
}

/**
 * Realigns misplaced payments and purges foreign payments from a batch.
 *
 * Ensures that a batch only contains payments that legitimately belong to it.
 * Any payments belonging to another batch are reassigned to their rightful batch;
 * if no rightful batch is found, they are decoupled (batch_id = 0) so the batch
 * count remains completely accurate to Razorpay.
 *
 * @param int   $batch_id Batch ID.
 * @param array $valid_payment_ids List of valid Razorpay payment IDs (pay_...).
 * @return int Number of realigned payments.
 */
function cmp_clean_and_realign_batch_payments( $batch_id, $valid_payment_ids = array() ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	if ( $batch_id <= 0 || empty( $valid_payment_ids ) || ! is_array( $valid_payment_ids ) ) {
		return 0;
	}

	$valid_map = array_fill_keys( array_map( 'sanitize_text_field', $valid_payment_ids ), true );

	// Fetch all current payments for this batch
	$current_payments = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT id, student_id, transaction_id, payment_mode FROM ' . cmp_table( 'payments' ) . ' WHERE batch_id = %d AND is_deleted = 0',
			$batch_id
		)
	);

	if ( empty( $current_payments ) ) {
		return 0;
	}

	// Fetch other batches to locate rightful owners if foreign payments exist
	$all_batches = $wpdb->get_results(
		'SELECT b.id, b.class_id, b.batch_name, b.razorpay_page_id, b.razorpay_link,
		        c.name AS class_name,
		        COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id'
	);

	$foreign_payments = array();
	foreach ( $current_payments as $pmt ) {
		$tx_id = trim( (string) $pmt->transaction_id );
		if ( '' === $tx_id || 0 !== stripos( $tx_id, 'pay_' ) || isset( $valid_map[ $tx_id ] ) ) {
			continue;
		}
		$foreign_payments[] = $pmt;
	}

	if ( empty( $foreign_payments ) ) {
		return 0;
	}

	// Precompute candidate batch page details ONCE before inspecting foreign payments.
	$candidate_entries = array();
	foreach ( $all_batches as $candidate_batch ) {
		if ( (int) $candidate_batch->id === $batch_id || empty( $candidate_batch->razorpay_page_id ) ) {
			continue;
		}
		$cand_details = function_exists( 'cmp_get_cached_razorpay_page_details' )
			? cmp_get_cached_razorpay_page_details( $candidate_batch->razorpay_page_id )
			: array();
		$candidate_entries[] = array(
			'batch'         => $candidate_batch,
			'fee'           => (float) $candidate_batch->effective_fee,
			'created_at'    => ! empty( $cand_details['created_at'] ) ? (int) $cand_details['created_at'] : 0,
			'strict_titles' => array_values(
				array_filter(
					array(
						! empty( $cand_details['title'] ) ? $cand_details['title'] : '',
						! empty( $cand_details['slug'] ) ? $cand_details['slug'] : '',
					)
				)
			),
		);
	}

	if ( empty( $candidate_entries ) ) {
		return 0;
	}

	// Fetch foreign Razorpay payment details fast (individual if <= 5, otherwise 1-2 bulk pages instead of 150+ serial calls).
	$rzp_payments_by_id = array();
	if ( count( $foreign_payments ) <= 5 ) {
		foreach ( $foreign_payments as $fpmt ) {
			$ftx = trim( (string) $fpmt->transaction_id );
			$res = cmp_razorpay_api_get( 'payments/' . rawurlencode( $ftx ), array(), array( 'timeout' => 12, 'retries' => 0 ) );
			if ( ! is_wp_error( $res ) && is_array( $res ) && ! empty( $res['id'] ) ) {
				$rzp_payments_by_id[ sanitize_text_field( $res['id'] ) ] = $res;
			}
		}
	} else {
		for ( $bpage = 0; $bpage < 2; $bpage++ ) {
			$res = cmp_razorpay_api_get(
				'payments',
				array(
					'count' => 100,
					'skip'  => $bpage * 100,
				),
				array( 'timeout' => 20, 'retries' => 0 )
			);
			if ( is_wp_error( $res ) || empty( $res['items'] ) || ! is_array( $res['items'] ) ) {
				break;
			}
			foreach ( $res['items'] as $bitem ) {
				if ( is_array( $bitem ) && ! empty( $bitem['id'] ) ) {
					$rzp_payments_by_id[ sanitize_text_field( $bitem['id'] ) ] = $bitem;
				}
			}
			if ( count( $res['items'] ) < 100 ) {
				break;
			}
		}
	}

	$realigned_count = 0;

	foreach ( $foreign_payments as $pmt ) {
		$tx_id        = trim( (string) $pmt->transaction_id );
		$target_batch = null;
		$rzp_pmt      = isset( $rzp_payments_by_id[ $tx_id ] ) ? $rzp_payments_by_id[ $tx_id ] : null;

		if ( is_array( $rzp_pmt ) ) {
			$pmt_amount = cmp_razorpay_minor_to_major( isset( $rzp_pmt['amount'] ) ? $rzp_pmt['amount'] : 0 );
			$pmt_ts     = isset( $rzp_pmt['created_at'] ) && is_numeric( $rzp_pmt['created_at'] ) ? (int) $rzp_pmt['created_at'] : 0;

			foreach ( $candidate_entries as $cand ) {
				if ( $cand['fee'] > 0 && $pmt_amount > 0 && abs( $cand['fee'] - $pmt_amount ) >= 0.01 ) {
					continue;
				}
				if ( $cand['created_at'] > 0 && $pmt_ts > 0 && $pmt_ts < ( $cand['created_at'] - 120 ) ) {
					continue;
				}
				if ( cmp_payment_matches_reference_or_title( $rzp_pmt, $cand['batch']->razorpay_page_id, $cand['strict_titles'] ) ) {
					$target_batch = $cand['batch'];
					break;
				}
			}
		}

		if ( $target_batch ) {
			$wpdb->update(
				cmp_table( 'payments' ),
				array(
					'batch_id' => (int) $target_batch->id,
					'class_id' => (int) $target_batch->class_id,
				),
				array( 'id' => (int) $pmt->id ),
				array( '%d', '%d' ),
				array( '%d' )
			);

			if ( ! empty( $pmt->student_id ) ) {
				$wpdb->update(
					cmp_table( 'students' ),
					array(
						'batch_id' => (int) $target_batch->id,
						'class_id' => (int) $target_batch->class_id,
					),
					array( 'id' => (int) $pmt->student_id ),
					array( '%d', '%d' ),
					array( '%d' )
				);
				cmp_sync_student_tutor_enrollment( (int) $pmt->student_id );
			}
			++$realigned_count;
		}
	}

	if ( $realigned_count > 0 ) {
		cmp_flush_dashboard_cache();
	}

	return $realigned_count;
}

/**
 * Imports a captured Razorpay payment into a specific batch.
 *
 * @param array  $payment Razorpay payment.
 * @param object $batch Batch row.
 * @param bool   $allow_explicit_reclaim Allow reclaiming from another batch (e.g. from explicit per-page CSV upload).
 * @return array
 */
function cmp_import_razorpay_payment_into_batch( $payment, $batch, $allow_explicit_reclaim = false ) {
	if ( ! $batch || ! cmp_is_successful_razorpay_payment( $payment ) ) {
		return array( 'status' => 'skipped' );
	}

	$amount = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );

	if ( $amount <= 0 ) {
		return array( 'status' => 'skipped' );
	}

	$effective_batch_fee = (float) cmp_get_batch_effective_fee( $batch );
	if ( $effective_batch_fee > 0 && abs( $effective_batch_fee - (float) $amount ) >= 0.01 ) {
		return array(
			'status'  => 'skipped',
			'message' => sprintf( 'Payment amount (%.2f) does not match batch fee (%.2f).', $amount, $effective_batch_fee ),
		);
	}

	$transaction_id = isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

	if ( '' !== $transaction_id ) {
		$existing_payment = cmp_get_payment_by_transaction_id( $transaction_id );

		if ( $existing_payment ) {
			if ( ! empty( $existing_payment->is_deleted ) ) {
				return array( 'status' => 'duplicate' );
			}

			// If already in this batch, it is a duplicate
			if ( (int) $existing_payment->batch_id === (int) $batch->id ) {
				return array( 'status' => 'duplicate' );
			}

			// Protect existing valid batch ownership unless explicitly reclaiming (e.g. per-page CSV) or unambiguously mismatched
			$existing_batch = (int) $existing_payment->batch_id > 0 ? cmp_get_batch( (int) $existing_payment->batch_id ) : null;
			if ( $existing_batch && ! $allow_explicit_reclaim ) {
				$allow_realign       = false;
				$target_ref          = ! empty( $batch->razorpay_page_id ) ? trim( (string) $batch->razorpay_page_id ) : trim( (string) $batch->razorpay_link );
				$existing_ref        = ! empty( $existing_batch->razorpay_page_id ) ? trim( (string) $existing_batch->razorpay_page_id ) : trim( (string) $existing_batch->razorpay_link );
				$matches_existing_id = '' !== $existing_ref && cmp_payment_matches_reference_or_title( $payment, $existing_ref );

				if ( ! $matches_existing_id ) {
					$verified_page_id = ! empty( $payment['_cmp_verified_page_id'] ) ? trim( (string) $payment['_cmp_verified_page_id'] ) : '';
					$norm_target_ref  = cmp_normalize_razorpay_page_reference( $target_ref );
					$target_clean_id  = ! empty( $norm_target_ref['payment_page_id'] ) ? $norm_target_ref['payment_page_id'] : ( ! empty( $norm_target_ref['payment_link_id'] ) ? $norm_target_ref['payment_link_id'] : $target_ref );

					if ( '' !== $verified_page_id && '' !== $target_clean_id && 0 === strcasecmp( $verified_page_id, $target_clean_id ) ) {
						$allow_realign = true;
					} elseif ( '' !== $target_ref && cmp_payment_matches_reference_or_title( $payment, $target_ref ) ) {
						$allow_realign = true;
					} elseif ( '' !== $existing_ref && function_exists( 'cmp_get_cached_razorpay_page_details' ) ) {
						$pmt_ts          = isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] ) ? (int) $payment['created_at'] : 0;
						$existing_pg     = cmp_get_cached_razorpay_page_details( $existing_ref );
						$existing_pg_ts  = ! empty( $existing_pg['created_at'] ) ? (int) $existing_pg['created_at'] : 0;
						if ( $pmt_ts > 0 && $existing_pg_ts > 0 && $pmt_ts < ( $existing_pg_ts - 120 ) ) {
							// Payment occurred before the other batch's page even existed; restore to rightful batch
							$allow_realign = true;
						}
					}
				}

				if ( ! $allow_realign ) {
					return array( 'status' => 'duplicate' );
				}
			}

			// Misplaced in another batch or unassigned: reassign to this rightful batch!
			global $wpdb;

			$wpdb->update(
				cmp_table( 'payments' ),
				array(
					'batch_id' => (int) $batch->id,
					'class_id' => (int) $batch->class_id,
				),
				array( 'id' => (int) $existing_payment->id ),
				array( '%d', '%d' ),
				array( '%d' )
			);

			$student_id = (int) $existing_payment->student_id;
			if ( $student_id > 0 ) {
				$wpdb->update(
					cmp_table( 'students' ),
					array(
						'batch_id' => (int) $batch->id,
						'class_id' => (int) $batch->class_id,
					),
					array( 'id' => $student_id ),
					array( '%d', '%d' ),
					array( '%d' )
				);
				cmp_recalculate_student_paid_fee( $student_id );
				cmp_sync_student_tutor_enrollment( $student_id );
			}

			cmp_flush_dashboard_cache();

			return array(
				'status'     => 'imported',
				'student_id' => $student_id,
				'payment_id' => (int) $existing_payment->id,
				'realigned'  => true,
			);
		}
	}

	$student_id = cmp_upsert_import_student_from_payment( $payment, $batch );

	if ( is_wp_error( $student_id ) ) {
		return array(
			'status'  => 'error',
			'message' => $student_id->get_error_message(),
		);
	}

	$payment_date = isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] )
		? wp_date( 'Y-m-d H:i:s', (int) $payment['created_at'] )
		: cmp_current_datetime();

	$result = cmp_insert_payment(
		array(
			'student_id'           => (int) $student_id,
			'class_id'             => (int) $batch->class_id,
			'batch_id'             => (int) $batch->id,
			'amount'               => $amount,
			'apply_gateway_charge' => 1,
			'payment_mode'         => 'razorpay',
			'transaction_id'       => $transaction_id,
			'payment_date'         => $payment_date,
			'allow_overpayment'    => 1,
		)
	);

	if ( is_wp_error( $result ) ) {
		return array(
			'status'  => 'error',
			'message' => $result->get_error_message(),
		);
	}

	return array(
		'status'     => 'imported',
		'student_id' => (int) $student_id,
		'payment_id' => (int) $result,
	);
}

/**
 * Fetches a Razorpay collection and returns an empty array when that endpoint is unavailable.
 *
 * @param string $path API path.
 * @param string $items_key Response item key.
 * @return array
 */
function cmp_razorpay_fetch_optional_collection( $path, $items_key ) {
	$response = cmp_razorpay_fetch_collection( $path, $items_key );

	return is_wp_error( $response ) ? array() : $response;
}

/**
 * Gets a readable Payment Page title from a Razorpay payment.
 *
 * @param array $payment Razorpay payment row.
 * @return string
 */
function cmp_get_razorpay_payment_page_title_from_payment( $payment ) {
	$meta = cmp_razorpay_entity_meta( $payment );

	foreach ( array( $meta['payment_page_name'] ?? '', $meta['page_name'] ?? '', $meta['form_name'] ?? '', $meta['batch_name'] ?? '', $payment['description'] ?? '' ) as $candidate ) {
		$candidate = cmp_clean_title_text( $candidate );

		if ( '' !== $candidate ) {
			return $candidate;
		}
	}

	return '';
}

/**
 * Returns whether a captured payment belongs to the selected Payment Page.
 *
 * @param array  $payment Razorpay payment row.
 * @param string $page_id Payment Page ID.
 * @param string $page_name Payment Page name.
 * @return bool
 */
function cmp_razorpay_payment_matches_page( $payment, $page_id, $page_name = '' ) {
	if ( cmp_payment_matches_reference_or_title( $payment, $page_id, $page_name ) ) {
		return true;
	}

	$page_id        = sanitize_text_field( $page_id );
	$page_name      = cmp_clean_title_text( $page_name );
	$meta           = cmp_razorpay_entity_meta( $payment );
	$description    = isset( $payment['description'] ) && is_scalar( $payment['description'] ) ? sanitize_text_field( $payment['description'] ) : '';
	$reference      = cmp_normalize_razorpay_page_reference( $page_id );
	$search_tokens  = cmp_get_razorpay_page_reference_tokens( $page_id, $page_name );
	$search_fields  = array(
		isset( $payment['id'] ) ? $payment['id'] : '',
		cmp_razorpay_payment_link_id_from_payment( $payment ),
		$description,
		isset( $payment['payment_link_reference_id'] ) ? $payment['payment_link_reference_id'] : '',
		isset( $payment['reference_id'] ) ? $payment['reference_id'] : '',
		isset( $meta['payment_link_id'] ) ? $meta['payment_link_id'] : '',
		isset( $meta['razorpay_page_id'] ) ? $meta['razorpay_page_id'] : '',
		isset( $meta['payment_page_id'] ) ? $meta['payment_page_id'] : '',
		isset( $meta['page_id'] ) ? $meta['page_id'] : '',
		isset( $meta['page_slug'] ) ? $meta['page_slug'] : '',
		isset( $meta['payment_page_title'] ) ? $meta['payment_page_title'] : '',
		isset( $meta['page_title'] ) ? $meta['page_title'] : '',
		isset( $meta['payment_page_url'] ) ? $meta['payment_page_url'] : '',
		isset( $meta['payment_link'] ) ? $meta['payment_link'] : '',
		isset( $meta['short_url'] ) ? $meta['short_url'] : '',
		isset( $meta['form_name'] ) ? $meta['form_name'] : '',
		wp_json_encode( $meta ),
	);

	if ( '' !== $page_id && $page_id === cmp_razorpay_payment_link_id_from_payment( $payment ) ) {
		return true;
	}

	if ( ! empty( $reference['payment_link_id'] ) && $reference['payment_link_id'] === cmp_razorpay_payment_link_id_from_payment( $payment ) ) {
		return true;
	}

	foreach ( $search_fields as $field ) {
		foreach ( $search_tokens as $token ) {
			if ( cmp_razorpay_value_matches_token( $field, $token ) ) {
				return true;
			}
		}
	}

	return '' !== $page_name && '' !== $description && false !== stripos( $description, $page_name );
}

/**
 * Builds an index of Payment Pages discovered from successful payments.
 *
 * @param array|null $payments Optional payment collection.
 * @return array|WP_Error
 */
function cmp_get_razorpay_payment_page_index( $payments = null ) {
	if ( null === $payments ) {
		$payments = cmp_razorpay_fetch_collection( 'payments', 'items' );
	}

	if ( is_wp_error( $payments ) ) {
		return $payments;
	}

	$index = array();

	foreach ( cmp_filter_successful_razorpay_payments( $payments ) as $payment ) {
		$page_id = cmp_razorpay_payment_link_id_from_payment( $payment );

		if ( '' === $page_id || isset( $index[ $page_id ] ) ) {
			continue;
		}

		$page_name        = cmp_get_razorpay_payment_page_title_from_payment( $payment );
		$index[ $page_id ] = array(
			'id'          => $page_id,
			'description' => __( 'Razorpay Payment Page', 'class-manager-pro' ),
			'notes'       => array(
				'form_name' => '' !== $page_name ? $page_name : $page_id,
			),
		);
	}

	return $index;
}

/**
 * Gets Razorpay payment pages for selection screens.
 *
 * @return array|WP_Error
 */
function cmp_get_razorpay_payment_links_for_admin() {
	$index = cmp_get_razorpay_payment_page_index();

	if ( is_wp_error( $index ) ) {
		return $index;
	}

	return array_values( $index );
}

/**
 * Returns a Payment Page reference without requesting page editor content.
 *
 * @param string $page_id Payment Page ID.
 * @return array|WP_Error
 */
function cmp_get_razorpay_payment_link( $page_id ) {
	$page_id   = sanitize_text_field( $page_id );
	$reference = cmp_normalize_razorpay_page_reference( $page_id );

	if ( '' === $page_id ) {
		return new WP_Error( 'cmp_razorpay_page_missing', __( 'Please enter or choose a Razorpay page ID.', 'class-manager-pro' ) );
	}

	if ( ! empty( $reference['payment_link_id'] ) ) {
		$link = cmp_razorpay_api_get( 'payment_links/' . rawurlencode( $reference['payment_link_id'] ) );

		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}

	$links = cmp_razorpay_fetch_optional_collection( 'payment_links', 'items' );

	foreach ( $links as $link ) {
		if ( cmp_razorpay_payment_link_matches_reference( $link, $reference ) ) {
			$link_id = isset( $link['id'] ) ? sanitize_text_field( $link['id'] ) : '';

			if ( '' === $link_id ) {
				return $link;
			}

			$full_link = cmp_razorpay_api_get( 'payment_links/' . rawurlencode( $link_id ) );

			return is_wp_error( $full_link ) ? $link : $full_link;
		}
	}

	$public_page = cmp_get_razorpay_public_page_metadata( $page_id );

	return array(
		'id'          => ! empty( $reference['payment_link_id'] ) ? $reference['payment_link_id'] : $page_id,
		'description' => ! empty( $public_page['title'] ) ? $public_page['title'] : __( 'Razorpay Payment Page', 'class-manager-pro' ),
		'notes'       => array(
			'form_name'        => ! empty( $public_page['title'] ) ? $public_page['title'] : $page_id,
			'payment_page_id'  => ! empty( $public_page['payment_page_id'] ) ? $public_page['payment_page_id'] : $reference['payment_page_id'],
			'page_slug'        => ! empty( $public_page['page_slug'] ) ? $public_page['page_slug'] : $reference['page_slug'],
			'payment_page_url' => ! empty( $public_page['canonical_url'] ) ? $public_page['canonical_url'] : ( ! empty( $public_page['url'] ) ? $public_page['url'] : '' ),
		),
	);
}

/**
 * Normalizes a Razorpay Payment Link/Page reference from an ID, URL, or slug.
 *
 * @param string $reference Raw reference.
 * @return array
 */
function cmp_normalize_razorpay_page_reference( $reference ) {
	static $norm_cache = array();

	$raw_input = trim( (string) $reference );
	if ( '' !== $raw_input && isset( $norm_cache[ $raw_input ] ) ) {
		return $norm_cache[ $raw_input ];
	}

	$reference = trim( sanitize_text_field( (string) $reference ) );
	$details   = array(
		'raw'             => $reference,
		'url'             => '',
		'payment_link_id' => '',
		'payment_page_id' => '',
		'page_slug'       => '',
		'tokens'          => array(),
	);

	if ( '' === $reference ) {
		return $details;
	}

	if ( preg_match( '/\b(plink_[A-Za-z0-9]+)\b/i', $reference, $matches ) ) {
		$details['payment_link_id'] = sanitize_text_field( $matches[1] );
	}

	if ( preg_match( '/\b(pl_[A-Za-z0-9]+)\b/i', $reference, $matches ) ) {
		$details['payment_page_id'] = sanitize_text_field( $matches[1] );
	}

	$candidate_urls = array();

	if ( false !== strpos( $reference, 'http://' ) || false !== strpos( $reference, 'https://' ) ) {
		$candidate_urls[] = esc_url_raw( $reference );
	} elseif ( preg_match( '#^(pages\.razorpay\.com|rzp\.io)/#i', $reference ) ) {
		$candidate_urls[] = esc_url_raw( 'https://' . ltrim( $reference, '/' ) );
	}

	foreach ( $candidate_urls as $candidate_url ) {
		$parts = wp_parse_url( $candidate_url );

		if ( empty( $parts['host'] ) ) {
			continue;
		}

		$details['url'] = $candidate_url;
		$host           = strtolower( (string) $parts['host'] );
		$path           = isset( $parts['path'] ) ? trim( (string) $parts['path'], '/' ) : '';
		$segments       = '' !== $path ? array_values( array_filter( explode( '/', $path ), 'strlen' ) ) : array();

		if ( false !== strpos( $host, 'pages.razorpay.com' ) && ! empty( $segments ) ) {
			$first_segment = sanitize_text_field( $segments[0] );

			if ( 0 === stripos( $first_segment, 'pl_' ) && '' === $details['payment_page_id'] ) {
				$details['payment_page_id'] = $first_segment;
			} elseif ( '' === $details['page_slug'] ) {
				$details['page_slug'] = $first_segment;
			}
		}

		if ( false !== strpos( $host, 'rzp.io' ) && ! empty( $segments ) && '' === $details['page_slug'] ) {
			$details['page_slug'] = sanitize_text_field( end( $segments ) );
		}
	}

	if ( '' === $details['page_slug'] && '' === $details['payment_link_id'] && '' === $details['payment_page_id'] && preg_match( '/^[A-Za-z0-9][A-Za-z0-9_-]{2,}$/', $reference ) ) {
		$details['page_slug'] = $reference;
	}

	$tokens = array(
		$details['raw'],
		$details['url'],
		$details['payment_link_id'],
		$details['payment_page_id'],
		$details['page_slug'],
	);

	if ( '' !== $details['payment_page_id'] ) {
		$tokens[] = 'https://pages.razorpay.com/' . $details['payment_page_id'] . '/view';
		$tokens[] = $details['payment_page_id'] . '/view';
	}

	if ( '' !== $details['page_slug'] ) {
		$tokens[] = sanitize_title( $details['page_slug'] );
	}

	$details['tokens'] = array_values( array_unique( array_filter( array_map( 'strval', $tokens ) ) ) );

	if ( count( $norm_cache ) > 300 ) {
		$norm_cache = array();
	}
	$norm_cache[ $raw_input ] = $details;

	return $details;
}

/**
 * Fetches public metadata for a Razorpay Payment Page reference.
 *
 * @param string $reference Raw page reference.
 * @return array
 */
function cmp_get_razorpay_public_page_metadata( $reference ) {
	$normalized = cmp_normalize_razorpay_page_reference( $reference );
	$cache_key  = 'cmp_rzp_public_page_' . md5( wp_json_encode( $normalized ) );
	$cached     = get_transient( $cache_key );
	$urls       = array();

	if ( is_array( $cached ) ) {
		return $cached;
	}

	if ( ! empty( $normalized['url'] ) ) {
		$urls[] = $normalized['url'];
	}

	if ( ! empty( $normalized['payment_page_id'] ) ) {
		$urls[] = 'https://pages.razorpay.com/' . rawurlencode( $normalized['payment_page_id'] ) . '/view';
	}

	if ( ! empty( $normalized['page_slug'] ) ) {
		$urls[] = 'https://pages.razorpay.com/' . rawurlencode( $normalized['page_slug'] );
	}

	foreach ( array_unique( array_filter( $urls ) ) as $url ) {
		$response = wp_remote_get(
			esc_url_raw( $url ),
			array(
				'timeout'     => 20,
				'redirection' => 5,
				'headers'     => array(
					'Accept' => 'text/html,application/xhtml+xml',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			continue;
		}

		$body = (string) wp_remote_retrieve_body( $response );

		if ( '' === trim( $body ) ) {
			continue;
		}

		$canonical = '';
		$title     = '';

		if ( preg_match( '/<link[^>]+rel=[\'"]canonical[\'"][^>]+href=[\'"]([^\'"]+)[\'"]/i', $body, $matches ) ) {
			$canonical = esc_url_raw( $matches[1] );
		} elseif ( preg_match( '/<meta[^>]+property=[\'"]og:url[\'"][^>]+content=[\'"]([^\'"]+)[\'"]/i', $body, $matches ) ) {
			$canonical = esc_url_raw( $matches[1] );
		}

		if ( preg_match( '/<title>(.*?)<\/title>/is', $body, $matches ) ) {
			$title = cmp_clean_title_text( wp_strip_all_tags( html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' ) ) );
		}

		$resolved   = cmp_normalize_razorpay_page_reference( $canonical ? $canonical : $url );
		$body_pl_id = '';
		if ( empty( $resolved['payment_page_id'] ) ) {
			if ( preg_match( '/"(?:id|payment_page_id)"\s*:\s*"(pl_[A-Za-z0-9]+)"/i', $body, $pl_match ) ) {
				$body_pl_id = sanitize_text_field( $pl_match[1] );
			} elseif ( preg_match( '#pages\.razorpay\.com/(pl_[A-Za-z0-9]+)#i', $body, $pl_match ) ) {
				$body_pl_id = sanitize_text_field( $pl_match[1] );
			}
		}

		$result = array(
			'url'             => esc_url_raw( $url ),
			'canonical_url'   => $canonical,
			'payment_page_id' => ! empty( $resolved['payment_page_id'] ) ? $resolved['payment_page_id'] : ( '' !== $body_pl_id ? $body_pl_id : $normalized['payment_page_id'] ),
			'page_slug'       => ! empty( $resolved['page_slug'] ) ? $resolved['page_slug'] : $normalized['page_slug'],
			'title'           => $title,
		);

		set_transient( $cache_key, $result, 6 * HOUR_IN_SECONDS );

		return $result;
	}

	set_transient( $cache_key, array(), HOUR_IN_SECONDS );

	return array();
}

/**
 * Returns searchable tokens for a Razorpay Payment Link/Page reference.
 *
 * @param string $page_id Raw page reference.
 * @param string $page_name Optional page name.
 * @return array
 */
function cmp_get_razorpay_page_reference_tokens( $page_id, $page_name = '' ) {
	$reference = cmp_normalize_razorpay_page_reference( $page_id );
	$tokens    = isset( $reference['tokens'] ) && is_array( $reference['tokens'] ) ? $reference['tokens'] : array();
	$page_name = cmp_clean_title_text( $page_name );

	if ( '' !== $page_name ) {
		$tokens[] = $page_name;
		$tokens[] = sanitize_title( $page_name );
	}

	return array_values( array_unique( array_filter( array_map( 'strval', $tokens ) ) ) );
}

/**
 * Returns whether a searchable Razorpay value matches a reference token.
 *
 * @param string $value Searchable value.
 * @param string $token Reference token.
 * @return bool
 */
function cmp_razorpay_value_matches_token( $value, $token ) {
	$value = trim( strtolower( sanitize_text_field( (string) $value ) ) );
	$token = trim( strtolower( sanitize_text_field( (string) $token ) ) );

	if ( '' === $value || '' === $token ) {
		return false;
	}

	if ( $value === $token || false !== strpos( $value, $token ) ) {
		return true;
	}

	return sanitize_title( $value ) === sanitize_title( $token );
}

/**
 * Returns whether a Payment Link matches the supplied reference.
 *
 * @param array        $payment_link Payment Link entity.
 * @param array|string $reference Normalized or raw reference.
 * @param string       $page_name Optional page name.
 * @return bool
 */
function cmp_razorpay_payment_link_matches_reference( $payment_link, $reference, $page_name = '' ) {
	if ( ! is_array( $payment_link ) ) {
		return false;
	}

	$reference = is_array( $reference ) ? $reference : cmp_normalize_razorpay_page_reference( $reference );
	$tokens    = cmp_get_razorpay_page_reference_tokens( isset( $reference['raw'] ) ? $reference['raw'] : '', $page_name );
	$meta      = cmp_razorpay_entity_meta( $payment_link );
	$fields    = array(
		isset( $payment_link['id'] ) ? $payment_link['id'] : '',
		isset( $payment_link['short_url'] ) ? $payment_link['short_url'] : '',
		isset( $payment_link['reference_id'] ) ? $payment_link['reference_id'] : '',
		isset( $payment_link['description'] ) ? $payment_link['description'] : '',
		isset( $meta['form_name'] ) ? $meta['form_name'] : '',
		isset( $meta['page_slug'] ) ? $meta['page_slug'] : '',
		isset( $meta['payment_page_id'] ) ? $meta['payment_page_id'] : '',
		wp_json_encode( $meta ),
	);

	if ( ! empty( $reference['payment_link_id'] ) && isset( $payment_link['id'] ) && $reference['payment_link_id'] === sanitize_text_field( $payment_link['id'] ) ) {
		return true;
	}

	foreach ( $fields as $field ) {
		foreach ( $tokens as $token ) {
			if ( cmp_razorpay_value_matches_token( $field, $token ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Fetches captured payments directly attached to a Razorpay Payment Link.
 *
 * @param array $payment_link Payment Link entity.
 * @return array
 */
function cmp_get_captured_razorpay_payments_from_link_entity( $payment_link ) {
	$payments   = array();
	$seen       = array();
	$link_id    = isset( $payment_link['id'] ) ? sanitize_text_field( $payment_link['id'] ) : '';
	$link_notes = cmp_razorpay_entity_meta( $payment_link );
	$link_items = isset( $payment_link['payments'] ) && is_array( $payment_link['payments'] ) ? $payment_link['payments'] : array();

	foreach ( $link_items as $linked_payment ) {
		$payment_id = cmp_first_scalar_value(
			array(
				isset( $linked_payment['payment_id'] ) ? $linked_payment['payment_id'] : '',
				isset( $linked_payment['id'] ) ? $linked_payment['id'] : '',
			)
		);

		if ( '' === $payment_id || isset( $seen[ $payment_id ] ) ) {
			continue;
		}

		$payment = cmp_razorpay_api_get( 'payments/' . rawurlencode( $payment_id ) );

		if ( is_wp_error( $payment ) ) {
			$payment = array(
				'id'         => $payment_id,
				'status'     => isset( $linked_payment['status'] ) ? $linked_payment['status'] : '',
				'amount'     => isset( $linked_payment['amount'] ) ? $linked_payment['amount'] : 0,
				'created_at' => isset( $linked_payment['created_at'] ) ? $linked_payment['created_at'] : 0,
				'name'       => isset( $payment_link['customer']['name'] ) ? $payment_link['customer']['name'] : '',
				'email'      => isset( $payment_link['customer']['email'] ) ? $payment_link['customer']['email'] : '',
				'contact'    => isset( $payment_link['customer']['contact'] ) ? $payment_link['customer']['contact'] : '',
				'notes'      => $link_notes,
			);
		}

		if ( empty( $payment['payment_link_id'] ) && '' !== $link_id ) {
			$payment['payment_link_id'] = $link_id;
		}

		if ( empty( $payment['description'] ) && ! empty( $payment_link['description'] ) ) {
			$payment['description'] = sanitize_text_field( $payment_link['description'] );
		}

		if ( empty( $payment['notes'] ) || ! is_array( $payment['notes'] ) ) {
			$payment['notes'] = array();
		}

		foreach ( $link_notes as $note_key => $note_value ) {
			if ( ! isset( $payment['notes'][ $note_key ] ) || '' === trim( (string) $payment['notes'][ $note_key ] ) ) {
				$payment['notes'][ $note_key ] = $note_value;
			}
		}

		if ( ! cmp_is_successful_razorpay_payment( $payment ) ) {
			continue;
		}

		$seen[ $payment_id ] = true;
		$payments[]          = $payment;
	}

	return $payments;
}

/**
 * Finds Payment Link payments that match an entered ID, URL, or slug.
 *
 * @param string $page_id Raw page reference.
 * @param string $page_name Optional page name.
 * @return array
 */
function cmp_get_direct_razorpay_link_payments( $page_id, $page_name = '' ) {
	$reference = cmp_normalize_razorpay_page_reference( $page_id );
	$links     = array();
	$seen      = array();

	if ( ! empty( $reference['payment_link_id'] ) ) {
		$link = cmp_razorpay_api_get( 'payment_links/' . rawurlencode( $reference['payment_link_id'] ) );

		if ( ! is_wp_error( $link ) ) {
			$links[] = $link;
		}
	}

	if ( empty( $links ) ) {
		foreach ( cmp_razorpay_fetch_optional_collection( 'payment_links', 'items' ) as $payment_link ) {
			if ( ! cmp_razorpay_payment_link_matches_reference( $payment_link, $reference, $page_name ) ) {
				continue;
			}

			$link_id = isset( $payment_link['id'] ) ? sanitize_text_field( $payment_link['id'] ) : '';

			if ( '' !== $link_id ) {
				if ( isset( $seen[ $link_id ] ) ) {
					continue;
				}

				$seen[ $link_id ] = true;
				$full_link        = cmp_razorpay_api_get( 'payment_links/' . rawurlencode( $link_id ) );
				$links[]          = is_wp_error( $full_link ) ? $payment_link : $full_link;
				continue;
			}

			$links[] = $payment_link;
		}
	}

	$payments      = array();
	$seen_payments = array();

	foreach ( $links as $payment_link ) {
		foreach ( cmp_get_captured_razorpay_payments_from_link_entity( $payment_link ) as $payment ) {
			$payment_id = isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

			if ( '' !== $payment_id && isset( $seen_payments[ $payment_id ] ) ) {
				continue;
			}

			if ( '' !== $payment_id ) {
				$seen_payments[ $payment_id ] = true;
			}

			$payments[] = $payment;
		}
	}

	return $payments;
}

/**
 * Returns successful captured payments for a selected Payment Page.
 *
 * @param string $page_id Payment Page ID.
 * @param string $page_name Optional Payment Page name.
 * @return array|WP_Error
 */
function cmp_get_successful_razorpay_payments_for_link( $page_id, $page_name = '' ) {
	$page_id   = sanitize_text_field( $page_id );
	$page_name = cmp_clean_title_text( $page_name );
	$page_link = cmp_get_razorpay_payment_link( $page_id );

	if ( ! is_wp_error( $page_link ) ) {
		$page_meta = cmp_razorpay_entity_meta( $page_link );

		if ( '' === $page_name ) {
			$page_name = cmp_clean_title_text(
				cmp_first_scalar_value(
					array(
						$page_meta['form_name'] ?? '',
						$page_meta['payment_page_title'] ?? '',
						$page_meta['page_title'] ?? '',
						isset( $page_link['description'] ) ? $page_link['description'] : '',
					)
				)
			);
		}
	}

	$payments  = cmp_get_direct_razorpay_link_payments( $page_id, $page_name );

	if ( ! empty( $payments ) ) {
		cmp_log_event(
			'info',
			'Razorpay payments fetched directly from Payment Link.',
			array(
				'page_id'   => $page_id,
				'page_name' => $page_name,
				'count'     => count( $payments ),
			)
		);

		return $payments;
	}

	$payments = array();
	$seen     = array();
	$skip     = 0;
	$count    = 100;

	do {
		$response = cmp_razorpay_api_get(
			'payments',
			array(
				'count' => $count,
				'skip'  => $skip,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$page_items = isset( $response['items'] ) && is_array( $response['items'] ) ? $response['items'] : array();

		cmp_log_event(
			'info',
			'Razorpay payments API response.',
			array(
				'page_id'   => $page_id,
				'page_name' => $page_name,
				'skip'      => $skip,
				'response'  => $response,
			)
		);

		foreach ( $page_items as $payment ) {
			if ( ! cmp_is_successful_razorpay_payment( $payment ) ) {
				continue;
			}

			if ( ! cmp_razorpay_payment_matches_page( $payment, $page_id, $page_name ) ) {
				continue;
			}

			$payment_id = isset( $payment['id'] ) && is_scalar( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

			if ( '' !== $payment_id ) {
				if ( isset( $seen[ $payment_id ] ) ) {
					continue;
				}

				$seen[ $payment_id ] = true;
			}

			$payments[] = $payment;
		}

		$skip += count( $page_items );
	} while ( count( $page_items ) === $count );

	cmp_log_event(
		'info',
		'Razorpay payments filtered for Payment Page.',
		array(
			'page_id'        => $page_id,
			'page_name'      => $page_name,
			'filtered_count' => count( $payments ),
		)
	);

	return $payments;
}

/**
 * Returns compact Razorpay page metadata and captured payment IDs.
 *
 * This keeps page loading light while still exposing the data needed for
 * previews, import progress, and connection tests.
 *
 * @param string $page_id Payment page reference.
 * @param string $page_name Optional page name.
 * @return array|WP_Error
 */
function cmp_get_razorpay_page_payment_import_metadata( $page_id, $page_name = '', $args = array() ) {
	$page_id       = sanitize_text_field( $page_id );
	$page_name     = cmp_clean_title_text( $page_name );
	$preview_only  = is_array( $args ) && ! empty( $args['preview_only'] );
	$scan_deadline = $preview_only ? ( microtime( true ) + 10.0 ) : 0.0;

	if ( '' === $page_id ) {
		return new WP_Error( 'cmp_razorpay_page_missing', __( 'Please enter or choose a Razorpay page ID.', 'class-manager-pro' ) );
	}

	$payment_ids      = array();
	$preview_payments = array();
	$detected_name    = $page_name;

	// Clean page ID or custom slug from URL or prefix using normalized parser (handles /<slug>/view and rzp.io/...)
	$norm_ref = cmp_normalize_razorpay_page_reference( $page_id );
	$clean_id = $page_id;
	if ( ! empty( $norm_ref['payment_page_id'] ) ) {
		$clean_id = $norm_ref['payment_page_id'];
	} elseif ( ! empty( $norm_ref['payment_link_id'] ) ) {
		$clean_id = $norm_ref['payment_link_id'];
	} elseif ( ! empty( $norm_ref['page_slug'] ) ) {
		$clean_id = $norm_ref['page_slug'];
	} elseif ( preg_match( '/\b((?:pl|plink|ppage|page)_[A-Za-z0-9_]+)\b/i', $page_id, $matches ) ) {
		$clean_id = $matches[1];
	}

	// If clean_id is not already a pl_ or plink_ ID, resolve custom slug / URL / title across all pages & public page HTML
	$resolved_collection_page = null;
	if ( 0 !== stripos( $clean_id, 'pl_' ) && 0 !== stripos( $clean_id, 'plink_' ) ) {
		$matched_page = cmp_find_razorpay_payment_page_in_collection( $page_id, $page_name );
		if ( is_array( $matched_page ) && ! empty( $matched_page['id'] ) ) {
			$resolved_collection_page = $matched_page;
			$clean_id                 = sanitize_text_field( (string) $matched_page['id'] );
			if ( '' === $detected_name && ! empty( $matched_page['title'] ) ) {
				$detected_name = sanitize_text_field( (string) $matched_page['title'] );
			}
		} else {
			$public_meta = cmp_get_razorpay_public_page_metadata( $page_id );
			if ( ! empty( $public_meta['payment_page_id'] ) && 0 === stripos( $public_meta['payment_page_id'], 'pl_' ) ) {
				$clean_id = sanitize_text_field( (string) $public_meta['payment_page_id'] );
			}
			if ( '' === $detected_name && ! empty( $public_meta['title'] ) ) {
				$detected_name = sanitize_text_field( (string) $public_meta['title'] );
			}
		}
	}

	$count         = 100;
	$skip          = 0;
	$max_pages     = 5; // Search up to 500 payments
	$page_num      = 0;
	$failed_orders = array();
	$qty_sold      = 0;
	$strict_notice = '';

	// 1. Direct Payment Pages API support (pl_...)
	if ( 0 === stripos( $clean_id, 'pl_' ) ) {
		$page_data = is_array( $resolved_collection_page ) && ! empty( $resolved_collection_page['payment_page_items'] )
			? $resolved_collection_page
			: cmp_razorpay_api_get( 'payment_pages/' . rawurlencode( $clean_id ) );

		if ( ! is_wp_error( $page_data ) && is_array( $page_data ) && ! empty( $page_data['id'] ) ) {
			$page_title     = ! empty( $page_data['title'] ) ? sanitize_text_field( $page_data['title'] ) : '';
			$page_slug      = ! empty( $page_data['slug'] ) ? sanitize_text_field( $page_data['slug'] ) : '';
			$page_short_url = ! empty( $page_data['short_url'] ) ? trim( (string) $page_data['short_url'] ) : '';

			if ( '' !== $page_title && '' === $detected_name ) {
				$detected_name = $page_title;
			}

			$created_at   = ! empty( $page_data['created_at'] ) ? (int) $page_data['created_at'] : 0;
			$from_ts      = $created_at > 0 ? ( $created_at - 120 ) : 0;
			$items_arr    = isset( $page_data['payment_page_items'] ) && is_array( $page_data['payment_page_items'] ) ? $page_data['payment_page_items'] : array();
			$item_amounts = array();
			$item_titles  = array();
			$item_tokens  = array();

			foreach ( $items_arr as $pg_item ) {
				if ( ! is_array( $pg_item ) ) {
					continue;
				}
				if ( ! empty( $pg_item['id'] ) && is_scalar( $pg_item['id'] ) ) {
					$item_tokens[] = sanitize_text_field( (string) $pg_item['id'] );
				}
				if ( ! empty( $pg_item['item']['id'] ) && is_scalar( $pg_item['item']['id'] ) ) {
					$item_tokens[] = sanitize_text_field( (string) $pg_item['item']['id'] );
				}
				if ( ! empty( $pg_item['quantity_sold'] ) ) {
					$qty_sold += (int) $pg_item['quantity_sold'];
				}
				if ( ! empty( $pg_item['item']['amount'] ) ) {
					$amt = (int) $pg_item['item']['amount'];
					if ( $amt > 0 && ! in_array( $amt, $item_amounts, true ) ) {
						$item_amounts[] = $amt;
					}
				}
				if ( ! empty( $pg_item['item']['name'] ) ) {
					$item_titles[] = sanitize_text_field( $pg_item['item']['name'] );
				}
				if ( ! empty( $pg_item['item']['description'] ) ) {
					$item_titles[] = sanitize_text_field( $pg_item['item']['description'] );
				}
			}

			$unit_amount   = ! empty( $item_amounts[0] ) ? (int) $item_amounts[0] : 0;
			$target_titles = array_values( array_unique( array_filter( array_merge( array( $page_name, $page_title ), $item_titles ) ) ) );
			$item_tokens   = array_values( array_unique( array_filter( $item_tokens ) ) );

			// Discover other same-fee / competitor Payment Pages fast from local batches DB + cached catalog.
			$other_pages                 = array();
			$has_same_amount_other_pages = false;
			$seen_other_ids              = array();
			$next_same_fee_created_at    = 0;
			$earlier_active_same_fee     = false;
			$overlapping_newer_labels    = array();

			global $wpdb;
			if ( isset( $wpdb ) && is_object( $wpdb ) && method_exists( $wpdb, 'get_results' ) ) {
				$local_batches = $wpdb->get_results(
					"SELECT b.id, b.batch_name, b.status, b.razorpay_page_id, b.razorpay_link,
					        COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee,
					        c.name AS class_name
					FROM " . cmp_table( 'batches' ) . " b
					LEFT JOIN " . cmp_table( 'classes' ) . " c ON c.id = b.class_id
					WHERE ( b.razorpay_page_id IS NOT NULL AND b.razorpay_page_id <> '' )
					   OR ( b.razorpay_link IS NOT NULL AND b.razorpay_link <> '' )"
				);
				foreach ( (array) $local_batches as $lb ) {
					$lb_ref  = trim( ! empty( $lb->razorpay_page_id ) ? (string) $lb->razorpay_page_id : (string) $lb->razorpay_link );
					$lb_norm = cmp_normalize_razorpay_page_reference( $lb_ref );
					$lb_id   = ! empty( $lb_norm['payment_page_id'] ) ? (string) $lb_norm['payment_page_id'] : '';
					$lb_slug = ! empty( $lb_norm['page_slug'] ) ? (string) $lb_norm['page_slug'] : '';

					if ( ( '' !== $lb_id && 0 === strcasecmp( $lb_id, $clean_id ) ) || ( '' !== $page_slug && '' !== $lb_slug && 0 === strcasecmp( $lb_slug, $page_slug ) ) ) {
						continue;
					}

					$lb_minor = (int) round( (float) ( $lb->effective_fee ?? 0 ) * 100 );
					$lb_status = isset( $lb->status ) ? strtolower( trim( (string) $lb->status ) ) : 'active';
					if ( 'active' === $lb_status && $lb_minor > 0 && ! empty( $item_amounts ) && in_array( $lb_minor, $item_amounts, true ) ) {
						$has_same_amount_other_pages = true;
					}

					$op_titles = array_values( array_unique( array_filter( array( $lb->batch_name ?? '', $lb->class_name ?? '' ) ) ) );
					if ( '' !== $lb_id && ! isset( $seen_other_ids[ $lb_id ] ) ) {
						$seen_other_ids[ $lb_id ] = true;
						$other_pages[]            = array(
							'id'           => $lb_id,
							'slug'         => $lb_slug,
							'short_url'    => '',
							'exact_titles' => $op_titles,
						);
					}
				}
			}

			$cached_pages_list = get_transient( 'cmp_rzp_all_pages_v1' );
			if ( false === $cached_pages_list && function_exists( 'cmp_get_all_razorpay_payment_pages' ) ) {
				$cached_pages_list = cmp_get_all_razorpay_payment_pages();
			}
			$all_pages_by_id = array();
			if ( is_array( $cached_pages_list ) ) {
				foreach ( $cached_pages_list as $op ) {
					if ( ! is_array( $op ) || empty( $op['id'] ) ) {
						continue;
					}
					$raw_op_id        = sanitize_text_field( (string) $op['id'] );
					$op_created_ts    = ! empty( $op['created_at'] ) ? (int) $op['created_at'] : 0;
					$op_items_qty     = 0;
					if ( ! empty( $op['payment_page_items'] ) && is_array( $op['payment_page_items'] ) ) {
						foreach ( $op['payment_page_items'] as $q_item ) {
							if ( ! empty( $q_item['quantity_sold'] ) ) {
								$op_items_qty += (int) $q_item['quantity_sold'];
							}
						}
					}
					$all_pages_by_id[ $raw_op_id ] = array(
						'created_at'    => $op_created_ts,
						'quantity_sold' => $op_items_qty,
					);

					if ( 0 === strcasecmp( $raw_op_id, $clean_id ) ) {
						continue;
					}
					$op_titles = array();
					if ( ! empty( $op['title'] ) ) {
						$op_titles[] = sanitize_text_field( $op['title'] );
					}
					$op_qty_sold    = 0;
					$op_same_amount = false;
					if ( ! empty( $op['payment_page_items'] ) && is_array( $op['payment_page_items'] ) ) {
						foreach ( $op['payment_page_items'] as $op_item ) {
							if ( ! empty( $op_item['quantity_sold'] ) ) {
								$op_qty_sold += (int) $op_item['quantity_sold'];
							}
							if ( ! empty( $op_item['item']['amount'] ) && in_array( (int) $op_item['item']['amount'], $item_amounts, true ) ) {
								$op_same_amount = true;
							}
							if ( ! empty( $op_item['item']['name'] ) ) {
								$op_titles[] = sanitize_text_field( $op_item['item']['name'] );
							}
						}
					}
					$op_status          = isset( $op['status'] ) ? strtolower( trim( (string) $op['status'] ) ) : 'active';
					$op_created         = ! empty( $op['created_at'] ) ? (int) $op['created_at'] : 0;
					$op_updated         = ! empty( $op['updated_at'] ) ? (int) $op['updated_at'] : 0;
					$op_overlaps_window = ( 'active' === $op_status ) || ( $op_qty_sold > 0 && ( 0 === $from_ts || 0 === $op_updated || $op_updated >= $from_ts ) );
					if ( $op_same_amount && $op_overlaps_window ) {
						$has_same_amount_other_pages = true;
						if ( $created_at > 0 && $op_created > $created_at ) {
							if ( 0 === $next_same_fee_created_at || $op_created < $next_same_fee_created_at ) {
								$next_same_fee_created_at = $op_created;
							}
							if ( $op_qty_sold > 0 && count( $overlapping_newer_labels ) < 3 ) {
								$lbl = ! empty( $op['title'] ) ? sanitize_text_field( $op['title'] ) : sanitize_text_field( $op['id'] );
								$overlapping_newer_labels[] = sprintf( '%s (%d)', $lbl, $op_qty_sold );
							}
						} elseif ( $created_at > 0 && $op_created > 0 && $op_created < $created_at ) {
							$earlier_active_same_fee = true;
						}
					}
					$op_id = sanitize_text_field( $op['id'] );
					if ( ! isset( $seen_other_ids[ $op_id ] ) ) {
						$seen_other_ids[ $op_id ] = true;
						$other_pages[]            = array(
							'id'           => $op_id,
							'slug'         => ! empty( $op['slug'] ) ? sanitize_text_field( $op['slug'] ) : '',
							'short_url'    => ! empty( $op['short_url'] ) ? trim( (string) $op['short_url'] ) : '',
							'exact_titles' => array_values( array_unique( array_filter( $op_titles ) ) ),
						);
					}
				}
			}

			$verified_captured       = array();
			$unidentified_captured   = array();
			$matched_captured        = array();
			$matched_failed          = array();
			$skip                    = 0;
			$max_pages               = $preview_only ? 4 : 10;
			$page_num                = 0;
			$payments_scan_truncated = false;

			do {
				if ( $preview_only && $page_num > 0 && microtime( true ) >= $scan_deadline ) {
					$payments_scan_truncated = true;
					break;
				}
				$pay_params = array(
					'count' => 100,
					'skip'  => $skip,
				);
				if ( $from_ts > 0 ) {
					$pay_params['from'] = $from_ts;
				}

				$payments_res = cmp_razorpay_api_get( 'payments', $pay_params );

				if ( is_wp_error( $payments_res ) ) {
					if ( 0 === $page_num ) {
						return $payments_res;
					}
					break;
				}

				if ( ! isset( $payments_res['items'] ) || ! is_array( $payments_res['items'] ) ) {
					break;
				}

				$p_items = $payments_res['items'];
				if ( empty( $p_items ) ) {
					break;
				}

				foreach ( $p_items as $pay_item ) {
					if ( ! is_array( $pay_item ) || empty( $pay_item['id'] ) ) {
						continue;
					}

					$p_amount = isset( $pay_item['amount'] ) ? (int) $pay_item['amount'] : 0;
					$p_notes  = isset( $pay_item['notes'] ) && is_array( $pay_item['notes'] ) ? $pay_item['notes'] : array();
					$has_udf  = isset( $p_notes['full_name'] ) || isset( $p_notes['phone'] ) || isset( $p_notes['email'] ) || isset( $p_notes['city'] ) || isset( $p_notes['name'] ) || ! empty( $pay_item['contact'] ) || ! empty( $pay_item['email'] );

					if ( ! empty( $item_amounts ) ) {
						if ( ! in_array( $p_amount, $item_amounts, true ) ) {
							continue;
						}
					} elseif ( $unit_amount > 0 && $p_amount !== $unit_amount ) {
						continue;
					}

					if ( ! $has_udf ) {
						continue;
					}

					$p_page_ref = '';
					if ( ! empty( $p_notes['payment_page_id'] ) ) {
						$p_page_ref = sanitize_text_field( $p_notes['payment_page_id'] );
					} elseif ( ! empty( $p_notes['page_id'] ) ) {
						$p_page_ref = sanitize_text_field( $p_notes['page_id'] );
					}
					if ( '' !== $p_page_ref && 0 !== strcasecmp( $p_page_ref, $clean_id ) ) {
						continue;
					}

					$belongs_to_other_page = false;
					foreach ( $other_pages as $op ) {
						if ( cmp_payment_strictly_belongs_to_other_page( $pay_item, $op, $target_titles ) ) {
							$belongs_to_other_page = true;
							break;
						}
					}
					if ( $belongs_to_other_page ) {
						continue;
					}

					$is_explicit_match = ( '' !== $p_page_ref && 0 === strcasecmp( $p_page_ref, $clean_id ) ) ||
						cmp_payment_matches_reference_or_title( $pay_item, $clean_id, $target_titles ) ||
						( strlen( $page_slug ) >= 4 && cmp_payment_matches_reference_or_title( $pay_item, $page_slug ) ) ||
						( '' !== $page_short_url && cmp_payment_matches_reference_or_title( $pay_item, $page_short_url ) );

					if ( ! $is_explicit_match && ! empty( $item_tokens ) ) {
						foreach ( $item_tokens as $itok ) {
							if ( cmp_payment_matches_reference_or_title( $pay_item, $itok ) ) {
								$is_explicit_match = true;
								break;
							}
						}
					}

					$p_status = isset( $pay_item['status'] ) ? strtolower( trim( (string) $pay_item['status'] ) ) : '';

					if ( 'captured' === $p_status ) {
						if ( $is_explicit_match ) {
							$pay_item['_cmp_verified_page_id'] = $clean_id;
							if ( empty( $pay_item['notes']['payment_page_id'] ) ) {
								$pay_item['notes']['payment_page_id'] = $clean_id;
							}
							$verified_captured[] = $pay_item;
						} else {
							$unidentified_captured[] = $pay_item;
						}
					} elseif ( 'failed' === $p_status ) {
						if ( $is_explicit_match || ! $has_same_amount_other_pages ) {
							$matched_failed[] = $pay_item;
						}
					}
				}

				if ( count( $p_items ) < 100 ) {
					break;
				}

				$skip += count( $p_items );
				++$page_num;
				if ( $page_num >= $max_pages ) {
					$payments_scan_truncated = true;
				}
			} while ( $page_num < $max_pages );

			// Disambiguate unidentified payments via Orders API (individual lookup for <= 10 orders, bulk /orders pages when > 10).
			$needed_order_ids = array();
			foreach ( $unidentified_captured as $u_pay ) {
				if ( ! empty( $u_pay['order_id'] ) && is_scalar( $u_pay['order_id'] ) ) {
					$needed_order_ids[ (string) $u_pay['order_id'] ] = true;
				}
			}

			if ( ! empty( $needed_order_ids ) && ( ! $preview_only || microtime( true ) < $scan_deadline ) ) {
				$orders_by_id = array();

				if ( count( $needed_order_ids ) > 10 ) {
					$ord_skip     = 0;
					$ord_page_num = 0;
					do {
						$ord_query = array(
							'count' => 100,
							'skip'  => $ord_skip,
						);
						if ( $from_ts > 0 ) {
							$ord_query['from'] = $from_ts;
						}
						$ord_bulk = cmp_razorpay_api_get( 'orders', $ord_query, array( 'timeout' => 20, 'retries' => 0 ) );
						if ( is_wp_error( $ord_bulk ) || empty( $ord_bulk['items'] ) || ! is_array( $ord_bulk['items'] ) ) {
							break;
						}
						foreach ( $ord_bulk['items'] as $bulk_ord ) {
							if ( is_array( $bulk_ord ) && ! empty( $bulk_ord['id'] ) ) {
								$orders_by_id[ (string) $bulk_ord['id'] ] = $bulk_ord;
							}
						}
						if ( count( $ord_bulk['items'] ) < 100 ) {
							break;
						}
						$ord_skip += count( $ord_bulk['items'] );
						++$ord_page_num;
					} while ( $ord_page_num < 2 );
				} else {
					foreach ( array_keys( $needed_order_ids ) as $single_ord_id ) {
						$ord_res = cmp_razorpay_api_get( 'orders/' . rawurlencode( $single_ord_id ), array(), array( 'timeout' => 12, 'retries' => 0 ) );
						if ( ! is_wp_error( $ord_res ) && is_array( $ord_res ) && ! empty( $ord_res['id'] ) ) {
							$orders_by_id[ (string) $ord_res['id'] ] = $ord_res;
						}
					}
				}

				if ( ! empty( $orders_by_id ) ) {
					$still_unidentified = array();
					foreach ( $unidentified_captured as $u_pay ) {
						$ord_id = ! empty( $u_pay['order_id'] ) ? (string) $u_pay['order_id'] : '';
						if ( '' === $ord_id || ! isset( $orders_by_id[ $ord_id ] ) ) {
							$still_unidentified[] = $u_pay;
							continue;
						}
						$ord         = $orders_by_id[ $ord_id ];
						$order_notes = isset( $ord['notes'] ) && is_array( $ord['notes'] ) ? $ord['notes'] : array();
						if ( ! empty( $ord['receipt'] ) && is_scalar( $ord['receipt'] ) ) {
							$order_notes['order_receipt'] = sanitize_text_field( (string) $ord['receipt'] );
						}
						if ( ! empty( $ord['description'] ) && is_scalar( $ord['description'] ) ) {
							$order_notes['order_description'] = sanitize_text_field( (string) $ord['description'] );
						}
						if ( ! empty( $ord['product_id'] ) && is_scalar( $ord['product_id'] ) ) {
							$order_notes['order_product_id'] = sanitize_text_field( (string) $ord['product_id'] );
						}
						if ( ! empty( $ord['product']['id'] ) && is_scalar( $ord['product']['id'] ) ) {
							$order_notes['order_product_id'] = sanitize_text_field( (string) $ord['product']['id'] );
						}
						$aug_pay          = $u_pay;
						$raw_u_notes      = isset( $u_pay['notes'] ) && is_array( $u_pay['notes'] ) ? $u_pay['notes'] : array();
						$aug_pay['notes'] = array_merge( $order_notes, $raw_u_notes );

						$o_page_ref = '';
						foreach ( array( 'payment_page_id', 'page_id', 'razorpay_page_id', 'order_product_id' ) as $ref_k ) {
							if ( ! empty( $aug_pay['notes'][ $ref_k ] ) && is_scalar( $aug_pay['notes'][ $ref_k ] ) ) {
								$o_page_ref = sanitize_text_field( (string) $aug_pay['notes'][ $ref_k ] );
								break;
							}
						}
						if ( '' !== $o_page_ref && 0 === stripos( $o_page_ref, 'pl_' ) && 0 !== strcasecmp( $o_page_ref, $clean_id ) ) {
							continue;
						}

						$other_ord_match = false;
						foreach ( $other_pages as $op ) {
							if ( cmp_payment_strictly_belongs_to_other_page( $aug_pay, $op, $target_titles ) ) {
								$other_ord_match = true;
								break;
							}
						}
						if ( $other_ord_match ) {
							continue;
						}

						$explicit_ord_match = ( '' !== $o_page_ref && 0 === strcasecmp( $o_page_ref, $clean_id ) ) ||
							cmp_payment_matches_reference_or_title( $aug_pay, $clean_id, $target_titles ) ||
							( strlen( $page_slug ) >= 4 && cmp_payment_matches_reference_or_title( $aug_pay, $page_slug ) ) ||
							( '' !== $page_short_url && cmp_payment_matches_reference_or_title( $aug_pay, $page_short_url ) );

						if ( ! $explicit_ord_match && ! empty( $item_tokens ) ) {
							foreach ( $item_tokens as $itok ) {
								if ( cmp_payment_matches_reference_or_title( $aug_pay, $itok ) ) {
									$explicit_ord_match = true;
									break;
								}
							}
						}

						if ( $explicit_ord_match ) {
							$aug_pay['_cmp_verified_page_id'] = $clean_id;
							if ( empty( $aug_pay['notes']['payment_page_id'] ) ) {
								$aug_pay['notes']['payment_page_id'] = $clean_id;
							}
							$verified_captured[] = $aug_pay;
						} else {
							$still_unidentified[] = $u_pay;
						}
					}
					$unidentified_captured = $still_unidentified;
				}
			}

			// Fallback disambiguation via Invoices API when remaining unidentified payments carry invoice_id.
			$needed_invoice_ids = array();
			foreach ( $unidentified_captured as $u_pay ) {
				if ( ! empty( $u_pay['invoice_id'] ) && is_scalar( $u_pay['invoice_id'] ) ) {
					$needed_invoice_ids[ (string) $u_pay['invoice_id'] ] = true;
				}
			}
			if ( ! empty( $needed_invoice_ids ) && ( ! $preview_only || microtime( true ) < $scan_deadline ) ) {
				$invoices_by_id = array();
				if ( count( $needed_invoice_ids ) > 5 ) {
					$inv_query = array(
						'count' => 100,
						'skip'  => 0,
					);
					if ( $from_ts > 0 ) {
						$inv_query['from'] = $from_ts;
					}
					$inv_bulk = cmp_razorpay_api_get( 'invoices', $inv_query, array( 'timeout' => 18, 'retries' => 0 ) );
					if ( ! is_wp_error( $inv_bulk ) && ! empty( $inv_bulk['items'] ) && is_array( $inv_bulk['items'] ) ) {
						foreach ( $inv_bulk['items'] as $b_inv ) {
							if ( is_array( $b_inv ) && ! empty( $b_inv['id'] ) ) {
								$invoices_by_id[ (string) $b_inv['id'] ] = $b_inv;
							}
						}
					}
				} else {
					foreach ( array_keys( $needed_invoice_ids ) as $single_inv_id ) {
						$inv_res = cmp_razorpay_api_get( 'invoices/' . rawurlencode( $single_inv_id ), array(), array( 'timeout' => 12, 'retries' => 0 ) );
						if ( ! is_wp_error( $inv_res ) && is_array( $inv_res ) && ! empty( $inv_res['id'] ) ) {
							$invoices_by_id[ (string) $inv_res['id'] ] = $inv_res;
						}
					}
				}

				if ( ! empty( $invoices_by_id ) ) {
					$still_unidentified = array();
					foreach ( $unidentified_captured as $u_pay ) {
						$inv_id = ! empty( $u_pay['invoice_id'] ) ? (string) $u_pay['invoice_id'] : '';
						if ( '' === $inv_id || ! isset( $invoices_by_id[ $inv_id ] ) ) {
							$still_unidentified[] = $u_pay;
							continue;
						}
						$inv       = $invoices_by_id[ $inv_id ];
						$inv_notes = isset( $inv['notes'] ) && is_array( $inv['notes'] ) ? $inv['notes'] : array();
						if ( ! empty( $inv['short_url'] ) && is_scalar( $inv['short_url'] ) ) {
							$inv_notes['short_url'] = trim( (string) $inv['short_url'] );
						}
						if ( ! empty( $inv['description'] ) && is_scalar( $inv['description'] ) ) {
							$inv_notes['invoice_description'] = sanitize_text_field( (string) $inv['description'] );
						}
						if ( ! empty( $inv['line_items'] ) && is_array( $inv['line_items'] ) ) {
							$li_titles = array();
							foreach ( $inv['line_items'] as $li ) {
								if ( ! empty( $li['item_id'] ) ) {
									$li_titles[] = (string) $li['item_id'];
								}
								if ( ! empty( $li['name'] ) ) {
									$li_titles[] = (string) $li['name'];
								}
							}
							if ( ! empty( $li_titles ) ) {
								$inv_notes['invoice_items'] = implode( ' | ', $li_titles );
							}
						}
						$aug_pay          = $u_pay;
						$raw_u_notes      = isset( $u_pay['notes'] ) && is_array( $u_pay['notes'] ) ? $u_pay['notes'] : array();
						$aug_pay['notes'] = array_merge( $inv_notes, $raw_u_notes );

						$other_inv_match = false;
						foreach ( $other_pages as $op ) {
							if ( cmp_payment_strictly_belongs_to_other_page( $aug_pay, $op, $target_titles ) ) {
								$other_inv_match = true;
								break;
							}
						}
						if ( $other_inv_match ) {
							continue;
						}

						$explicit_inv_match = cmp_payment_matches_reference_or_title( $aug_pay, $clean_id, $target_titles ) ||
							( strlen( $page_slug ) >= 4 && cmp_payment_matches_reference_or_title( $aug_pay, $page_slug ) ) ||
							( '' !== $page_short_url && cmp_payment_matches_reference_or_title( $aug_pay, $page_short_url ) );

						if ( ! $explicit_inv_match && ! empty( $item_tokens ) ) {
							foreach ( $item_tokens as $itok ) {
								if ( cmp_payment_matches_reference_or_title( $aug_pay, $itok ) ) {
									$explicit_inv_match = true;
									break;
								}
							}
						}

						if ( $explicit_inv_match ) {
							$aug_pay['_cmp_verified_page_id'] = $clean_id;
							if ( empty( $aug_pay['notes']['payment_page_id'] ) ) {
								$aug_pay['notes']['payment_page_id'] = $clean_id;
							}
							$verified_captured[] = $aug_pay;
						} else {
							$still_unidentified[] = $u_pay;
						}
					}
					$unidentified_captured = $still_unidentified;
				}
			}

			// Exclude unlabelled payments already owned in WP by another configured batch that either started after this page OR is clean (not overflowing its own quantity_sold).
			if ( ! empty( $unidentified_captured ) && isset( $wpdb ) && is_object( $wpdb ) && method_exists( $wpdb, 'get_results' ) && method_exists( $wpdb, 'prepare' ) ) {
				$db_owned_rows = $wpdb->get_results(
					$wpdb->prepare(
						'SELECT p.transaction_id, p.batch_id, b.razorpay_page_id, b.razorpay_link
						FROM ' . cmp_table( 'payments' ) . ' p
						INNER JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = p.batch_id
						WHERE p.is_deleted = 0
						  AND p.transaction_id <> ""
						  AND ( ( b.razorpay_page_id IS NOT NULL AND b.razorpay_page_id <> "" ) OR ( b.razorpay_link IS NOT NULL AND b.razorpay_link <> "" ) )
						  AND ( b.razorpay_page_id IS NULL OR b.razorpay_page_id <> %s )',
						$clean_id
					)
				);
				$claimed_by_other = array();
				if ( ! empty( $db_owned_rows ) ) {
					$batch_row_counts = array();
					foreach ( $db_owned_rows as $db_row ) {
						if ( empty( $db_row->transaction_id ) || empty( $db_row->batch_id ) ) {
							continue;
						}
						$bid = (int) $db_row->batch_id;
						if ( ! isset( $batch_row_counts[ $bid ] ) ) {
							$batch_row_counts[ $bid ] = 0;
						}
						++$batch_row_counts[ $bid ];
					}

					$page_det_cache        = array();
					$batch_id_map          = array();
					$uncached_detail_calls = 0;
					$max_uncached_calls    = $preview_only ? 2 : 5;
					foreach ( $db_owned_rows as $db_row ) {
						if ( empty( $db_row->transaction_id ) ) {
							continue;
						}
						$bid = ! empty( $db_row->batch_id ) ? (int) $db_row->batch_id : 0;
						if ( $bid > 0 && array_key_exists( $bid, $batch_id_map ) ) {
							$other_id = $batch_id_map[ $bid ];
						} else {
							$other_ref = ! empty( $db_row->razorpay_page_id ) ? trim( (string) $db_row->razorpay_page_id ) : trim( (string) ( $db_row->razorpay_link ?? '' ) );
							if ( '' === $other_ref ) {
								if ( $bid > 0 ) {
									$batch_id_map[ $bid ] = '';
								}
								continue;
							}
							$other_norm = cmp_normalize_razorpay_page_reference( $other_ref );
							$other_id   = ! empty( $other_norm['payment_page_id'] ) ? $other_norm['payment_page_id'] : $other_ref;
							if ( $bid > 0 ) {
								$batch_id_map[ $bid ] = $other_id;
							}
						}
						if ( '' === $other_id || 0 === strcasecmp( $other_id, $clean_id ) ) {
							continue;
						}
						if ( ! isset( $page_det_cache[ $other_id ] ) ) {
							if ( isset( $all_pages_by_id[ $other_id ] ) ) {
								$page_det_cache[ $other_id ] = $all_pages_by_id[ $other_id ];
							} elseif ( $uncached_detail_calls < $max_uncached_calls ) {
								++$uncached_detail_calls;
								$o_det                       = cmp_get_cached_razorpay_page_details( $other_id );
								$page_det_cache[ $other_id ] = array(
									'created_at'    => ! empty( $o_det['created_at'] ) ? (int) $o_det['created_at'] : 0,
									'quantity_sold' => ! empty( $o_det['quantity_sold'] ) ? (int) $o_det['quantity_sold'] : 0,
								);
							} else {
								$page_det_cache[ $other_id ] = array(
									'created_at'    => 0,
									'quantity_sold' => 0,
								);
							}
						}

						$other_created = $page_det_cache[ $other_id ]['created_at'];
						$other_sold    = $page_det_cache[ $other_id ]['quantity_sold'];
						$bid_count     = ( $bid > 0 && isset( $batch_row_counts[ $bid ] ) ) ? (int) $batch_row_counts[ $bid ] : 0;

						$is_newer_page = ( $other_created > $created_at && $created_at > 0 );
						$is_clean_batch = ( $other_sold > 0 && $bid_count > 0 && $bid_count <= $other_sold );

						if ( $is_newer_page || $is_clean_batch ) {
							$claimed_by_other[ sanitize_text_field( (string) $db_row->transaction_id ) ] = $is_clean_batch ? 0 : $other_created;
						}
					}
				}
				if ( ! empty( $claimed_by_other ) ) {
					$unidentified_captured = array_values(
						array_filter(
							$unidentified_captured,
							static function ( $item ) use ( $claimed_by_other ) {
								$pid = isset( $item['id'] ) ? sanitize_text_field( (string) $item['id'] ) : '';
								if ( '' !== $pid && isset( $claimed_by_other[ $pid ] ) ) {
									$newer_ts = (int) $claimed_by_other[ $pid ];
									if ( 0 === $newer_ts ) {
										return false;
									}
									$item_ts = isset( $item['created_at'] ) ? (int) $item['created_at'] : 0;
									if ( 0 === $item_ts || $item_ts >= ( $newer_ts - 120 ) ) {
										return false;
									}
								}
								return true;
							}
						)
					);
				}
			}

			// Enforce strict Page ID ownership, while allowing exact window pigeonhole proof (full or pre-next-page window) when candidates fit quantity_sold.
			$total_candidate_count = count( $verified_captured ) + count( $unidentified_captured );
			$exact_window_proof    = ( ! $payments_scan_truncated && $qty_sold > 0 && $total_candidate_count > 0 && $total_candidate_count <= $qty_sold );

			// Check pre-overlap window [created_at, next_same_fee_created_at] if no active earlier page overlapped and all target sales happened before next same-fee page existed.
			$pre_overlap_proof = false;
			if ( ! $exact_window_proof && $has_same_amount_other_pages && ! $payments_scan_truncated && ! $earlier_active_same_fee && $qty_sold > 0 && $next_same_fee_created_at > $created_at && $created_at > 0 ) {
				$pre_ver   = array();
				$pre_unid  = array();
				foreach ( $verified_captured as $vc_item ) {
					$its = isset( $vc_item['created_at'] ) ? (int) $vc_item['created_at'] : 0;
					if ( $its > 0 && $its < ( $next_same_fee_created_at - 120 ) ) {
						$pre_ver[] = $vc_item;
					}
				}
				foreach ( $unidentified_captured as $uc_item ) {
					$its = isset( $uc_item['created_at'] ) ? (int) $uc_item['created_at'] : 0;
					if ( $its > 0 && $its < ( $next_same_fee_created_at - 120 ) ) {
						$pre_unid[] = $uc_item;
					}
				}
				$pre_total = count( $pre_ver ) + count( $pre_unid );
				if ( $pre_total > 0 && $pre_total <= $qty_sold ) {
					$pre_overlap_proof     = true;
					$verified_captured     = $pre_ver;
					$unidentified_captured = $pre_unid;
					$total_candidate_count = $pre_total;
				}
			}

			$window_proven = $exact_window_proof || $pre_overlap_proof;
			if ( ( $has_same_amount_other_pages && ! $window_proven ) || ( $qty_sold > 0 && $total_candidate_count > $qty_sold ) ) {
				$matched_captured = $verified_captured;
				if ( empty( $matched_captured ) && ! empty( $unidentified_captured ) ) {
					$overlap_hint = ! empty( $overlapping_newer_labels )
						? ' ' . sprintf(
							/* translators: %s: newer overlapping page titles */
							__( 'Overlapping newer same-fee pages: %s — import those newer batches first, or upload this Payment Page\'s CSV via "Import CSV / Excel" to import exact students.', 'class-manager-pro' ),
							implode( ', ', $overlapping_newer_labels )
						)
						: ' ' . __( 'Upload this Payment Page\'s CSV via "Import CSV / Excel" to import exact students.', 'class-manager-pro' );

					$strict_notice = sprintf(
						/* translators: 1: Payment Page ID, 2: unlabelled same-amount payment count, 3: page quantity_sold */
						__( 'Strict Page ID check skipped %2$d unlabelled same-fee payment(s) because Razorpay API did not attach Page ID %1$s and other Razorpay pages share the same fee (page reports %3$d registration(s)).', 'class-manager-pro' ),
						$clean_id,
						count( $unidentified_captured ),
						$qty_sold
					) . $overlap_hint;
				}
			} else {
				$matched_captured = array_merge( $verified_captured, $unidentified_captured );
				if ( $window_proven ) {
					foreach ( $matched_captured as &$mc_item ) {
						if ( empty( $mc_item['_cmp_verified_page_id'] ) ) {
							$mc_item['_cmp_verified_page_id'] = $clean_id;
						}
					}
					unset( $mc_item );
				}
			}

			foreach ( $matched_captured as $c_pay ) {
				$p_id = sanitize_text_field( $c_pay['id'] );
				if ( ! in_array( $p_id, $payment_ids, true ) ) {
					$payment_ids[]      = $p_id;
					$preview_payments[] = $c_pay;
				}
			}

			$failed_orders = $matched_failed;
		}
	}

	// 2. Generic payments scanning fallback if no direct payment page payments were resolved
	if ( empty( $payment_ids ) && '' === $strict_notice ) {
		$skip     = 0;
		$page_num = 0;
		do {
			$response = cmp_razorpay_api_get(
				'payments',
				array(
					'count' => $count,
					'skip'  => $skip,
				)
			);

			if ( is_wp_error( $response ) ) {
				if ( empty( $payment_ids ) ) {
					return $response;
				}
				break;
			}

			$page_items = isset( $response['items'] ) && is_array( $response['items'] ) ? $response['items'] : array();

			foreach ( $page_items as $payment ) {
				if ( ! is_array( $payment ) ) {
					continue;
				}

				if ( ! cmp_payment_matches_reference_or_title( $payment, $clean_id, $page_name ) ) {
					continue;
				}

				$pay_id = isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

				if ( '' === $pay_id || in_array( $pay_id, $payment_ids, true ) ) {
					continue;
				}

				if ( cmp_is_successful_razorpay_payment( $payment ) ) {
					$payment_ids[] = $pay_id;
					if ( count( $preview_payments ) < 25 ) {
						$preview_payments[] = $payment;
					}

					if ( '' === $detected_name ) {
						if ( ! empty( $payment['description'] ) && is_scalar( $payment['description'] ) ) {
							$detected_name = sanitize_text_field( $payment['description'] );
						} elseif ( ! empty( $payment['notes']['form_name'] ) && is_scalar( $payment['notes']['form_name'] ) ) {
							$detected_name = sanitize_text_field( $payment['notes']['form_name'] );
						}
					}
				}
			}

			$skip += count( $page_items );
			++$page_num;
		} while ( count( $page_items ) === $count && $page_num < $max_pages );
	}

	// Fallback for standard payment link IDs (plink_...) if nothing found in payments API
	if ( empty( $payment_ids ) && 0 === stripos( $clean_id, 'plink_' ) ) {
		$direct_link = cmp_razorpay_api_get( 'payment_links/' . rawurlencode( $clean_id ) );
		if ( ! is_wp_error( $direct_link ) && is_array( $direct_link ) ) {
			$linked_payments = isset( $direct_link['payments'] ) && is_array( $direct_link['payments'] ) ? $direct_link['payments'] : array();
			foreach ( $linked_payments as $lp ) {
				$l_id = cmp_first_scalar_value( array( $lp['payment_id'] ?? '', $lp['id'] ?? '' ) );
				if ( '' !== $l_id && ! in_array( $l_id, $payment_ids, true ) ) {
					$payment_ids[] = sanitize_text_field( $l_id );
				}
			}
		}
	}

	$final_name = '' !== $detected_name ? $detected_name : ( '' !== $page_name ? $page_name : $clean_id );

	return array(
		'page_link'        => array(
			'id'          => $clean_id,
			'description' => $final_name,
			'notes'       => array(
				'payment_page_id' => $clean_id,
				'form_name'       => $final_name,
			),
		),
		'page_id'          => $clean_id,
		'page_name'        => $final_name,
		'page_status'      => 'active',
		'source'           => 'payments_api',
		'payment_ids'      => array_values( array_unique( $payment_ids ) ),
		'total_payments'   => count( $payment_ids ),
		'preview_payments' => $preview_payments,
		'payments_data'    => $preview_payments,
		'failed_orders'    => $failed_orders,
		'quantity_sold'    => (int) $qty_sold,
		'strict_notice'    => $strict_notice,
		'page_meta'        => array(
			'form_name'       => $final_name,
			'payment_page_id' => $clean_id,
		),
	);
}

/**
 * Returns the transient cache key for a Razorpay Payment Page preview.
 *
 * @param string $page_id Payment page reference.
 * @param string $page_name Optional page name.
 * @return string
 */
function cmp_get_razorpay_preview_cache_key( $page_id, $page_name = '' ) {
	return 'cmp_rzp_prev_v1_' . md5( strtolower( trim( (string) $page_id ) . '|' . trim( (string) $page_name ) ) );
}

/**
 * Reads a cached Razorpay Payment Page preview without issuing any API requests.
 *
 * @param string $page_id Payment page reference.
 * @param string $page_name Optional page name.
 * @return array|false
 */
function cmp_get_cached_razorpay_page_payment_preview( $page_id, $page_name = '' ) {
	$cached = get_transient( cmp_get_razorpay_preview_cache_key( $page_id, $page_name ) );
	return is_array( $cached ) && isset( $cached['page_id'] ) ? $cached : false;
}

/**
 * Returns a limited preview of captured Razorpay page payments.
 *
 * @param string $page_id Payment page reference.
 * @param string $page_name Optional page name.
 * @param int    $limit Preview limit.
 * @param bool   $force_refresh Bypass short preview cache.
 * @return array|WP_Error
 */
function cmp_get_razorpay_page_payment_preview( $page_id, $page_name = '', $limit = 25, $force_refresh = false ) {
	$cache_key = cmp_get_razorpay_preview_cache_key( $page_id, $page_name );

	if ( ! $force_refresh ) {
		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) && isset( $cached['page_id'] ) ) {
			return $cached;
		}
	}

	$metadata = cmp_get_razorpay_page_payment_import_metadata(
		$page_id,
		$page_name,
		array(
			'preview_only'  => true,
			'force_refresh' => $force_refresh,
		)
	);

	if ( is_wp_error( $metadata ) ) {
		return $metadata;
	}

	if ( ! empty( $metadata['preview_payments'] ) ) {
		$limit                        = absint( $limit );
		$sliced                       = 0 === $limit ? $metadata['preview_payments'] : array_slice( $metadata['preview_payments'], 0, $limit );
		$metadata['preview_payments'] = $sliced;
		$metadata['payments_data']    = $sliced;
		$metadata['preview_count']    = count( $sliced );
		$metadata['has_more']         = count( $metadata['payment_ids'] ) > count( $sliced );
		set_transient( $cache_key, $metadata, 120 );
		return $metadata;
	}

	$limit    = absint( $limit );
	$payments = array();
	$seen     = array();
	$ids      = $metadata['payment_ids'];
	$ids      = 0 === $limit ? $ids : array_slice( $ids, 0, min( 12, $limit ) );

	foreach ( $ids as $payment_id ) {
		$payment = cmp_razorpay_api_get(
			'payments/' . rawurlencode( $payment_id ),
			array(),
			array(
				'timeout' => 10,
				'retries' => 0,
			)
		);

		if ( is_wp_error( $payment ) || ! is_array( $payment ) ) {
			continue;
		}

		if ( ! cmp_is_successful_razorpay_payment( $payment ) ) {
			continue;
		}

		$preview_id = isset( $payment['id'] ) && is_scalar( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

		if ( '' !== $preview_id ) {
			if ( isset( $seen[ $preview_id ] ) ) {
				continue;
			}

			$seen[ $preview_id ] = true;
		}

		$payments[] = $payment;
	}

	$metadata['preview_payments'] = $payments;
	$metadata['payments_data']    = $payments;
	$metadata['preview_count']    = count( $payments );
	$metadata['has_more']         = count( $metadata['payment_ids'] ) > count( $payments );
	set_transient( $cache_key, $metadata, 120 );

	return $metadata;
}

/**
 * Returns the storage key for a Razorpay page import session.
 *
 * @param string $session_id Session ID.
 * @return string
 */
function cmp_get_razorpay_page_import_session_key( $session_id ) {
	return 'cmp_razorpay_page_import_' . sanitize_key( $session_id );
}

/**
 * Computes import progress for a Razorpay session.
 *
 * @param array $session Session payload.
 * @return array
 */
function cmp_get_razorpay_page_import_progress( $session ) {
	$total     = isset( $session['total'] ) ? max( 0, absint( $session['total'] ) ) : 0;
	$processed = isset( $session['offset'] ) ? max( 0, absint( $session['offset'] ) ) : 0;
	$processed = $total > 0 ? min( $processed, $total ) : $processed;
	$percentage = $total > 0 ? min( 100, (int) round( ( $processed / $total ) * 100 ) ) : 0;

	return array(
		'processed'  => $processed,
		'total'      => $total,
		'percentage' => $percentage,
	);
}

/**
 * Builds a readable summary message for Razorpay page imports.
 *
 * @param array $summary Import summary.
 * @return string
 */
function cmp_get_razorpay_page_import_message( $summary ) {
	return sprintf(
		/* translators: 1: imported 2: skipped 3: duplicate 4: failed */
		__( 'Razorpay page import completed. Imported %1$d, skipped %2$d, duplicates %3$d, failed %4$d.', 'class-manager-pro' ),
		isset( $summary['imported'] ) ? (int) $summary['imported'] : 0,
		isset( $summary['skipped'] ) ? (int) $summary['skipped'] : 0,
		isset( $summary['duplicate'] ) ? (int) $summary['duplicate'] : 0,
		isset( $summary['failed'] ) ? (int) $summary['failed'] : 0
	);
}

/**
 * Stores a Razorpay import log in the admin audit trail and log file.
 *
 * @param array $payload Import payload.
 * @return void
 */
function cmp_log_razorpay_import( $payload ) {
	$payload = is_array( $payload ) ? $payload : array();
	$batch_id = absint( cmp_field( $payload, 'batch_id', 0 ) );
	$page_id  = sanitize_text_field( cmp_field( $payload, 'page_id' ) );
	$summary  = isset( $payload['summary'] ) && is_array( $payload['summary'] ) ? $payload['summary'] : array();

	$message = sprintf(
		/* translators: 1: page id 2: imported 3: duplicate 4: skipped 5: failed */
		__( 'Razorpay import for %1$s completed. Imported %2$d, duplicates %3$d, skipped %4$d, failed %5$d.', 'class-manager-pro' ),
		'' !== $page_id ? $page_id : __( 'unknown page', 'class-manager-pro' ),
		isset( $summary['imported'] ) ? (int) $summary['imported'] : 0,
		isset( $summary['duplicate'] ) ? (int) $summary['duplicate'] : 0,
		isset( $summary['skipped'] ) ? (int) $summary['skipped'] : 0,
		isset( $summary['failed'] ) ? (int) $summary['failed'] : 0
	);

	cmp_log_event(
		'info',
		'Razorpay import completed.',
		array_merge(
			array(
				'admin_user_id' => get_current_user_id(),
				'batch_id'      => $batch_id,
				'page_id'       => $page_id,
			),
			$payload
		)
	);

	cmp_log_admin_action( 'razorpay_import', 'batch', $batch_id, $message );
}

/**
 * Creates an import session for a Razorpay page.
 *
 * @param string     $page_id Payment page reference.
 * @param int        $batch_id Batch ID.
 * @param string     $page_name Optional page name.
 * @param array|null $prefetched_metadata Optional already-fetched metadata to avoid duplicate API calls.
 * @return array|WP_Error
 */
function cmp_prepare_razorpay_page_import_session( $page_id, $batch_id, $page_name = '', $prefetched_metadata = null ) {
	$page_id = sanitize_text_field( $page_id );
	$batch   = cmp_get_batch( absint( $batch_id ) );

	if ( '' === $page_id || ! $batch ) {
		return new WP_Error( 'cmp_import_page_invalid', __( 'Please choose a valid Razorpay page and batch.', 'class-manager-pro' ) );
	}

	$metadata = is_array( $prefetched_metadata ) ? $prefetched_metadata : cmp_get_razorpay_page_payment_import_metadata( $page_id, $page_name );

	if ( is_wp_error( $metadata ) ) {
		return $metadata;
	}

	if ( empty( $metadata['payment_ids'] ) ) {
		if ( ! empty( $metadata['strict_notice'] ) ) {
			return new WP_Error( 'cmp_import_page_strict_mismatch', (string) $metadata['strict_notice'] );
		}
		return new WP_Error( 'cmp_import_page_empty', __( 'No captured payments were found for this Razorpay Payment Page.', 'class-manager-pro' ) );
	}

	$payments_by_id = array();
	if ( ! empty( $metadata['payments_data'] ) && is_array( $metadata['payments_data'] ) ) {
		foreach ( $metadata['payments_data'] as $p_obj ) {
			if ( is_array( $p_obj ) && ! empty( $p_obj['id'] ) ) {
				$payments_by_id[ sanitize_text_field( $p_obj['id'] ) ] = $p_obj;
			}
		}
	}

	$session_id = wp_generate_uuid4();
	$session    = array(
		'session_id'      => $session_id,
		'page_id'         => $page_id,
		'page_name'       => $metadata['page_name'],
		'page_status'     => $metadata['page_status'],
		'batch_id'        => (int) $batch->id,
		'class_id'        => (int) $batch->class_id,
		'payment_ids'     => array_values( $metadata['payment_ids'] ),
		'payments_data'   => $payments_by_id,
		'total'           => count( $metadata['payment_ids'] ),
		'offset'          => 0,
		'summary'         => array(
			'imported'  => 0,
			'duplicate' => 0,
			'skipped'   => 0,
			'failed'    => 0,
		),
		'started_at'      => cmp_current_datetime(),
		'admin_user_id'   => get_current_user_id(),
		'source'          => $metadata['source'],
		'api_summary'     => array(
			'payment_page_status' => $metadata['page_status'],
			'payment_source'      => $metadata['source'],
			'captured_total'      => count( $metadata['payment_ids'] ),
		),
		'last_error'      => '',
	);

	set_transient( cmp_get_razorpay_page_import_session_key( $session_id ), $session, HOUR_IN_SECONDS * 4 );

	cmp_log_event(
		'info',
		'Razorpay import session created.',
		array(
			'admin_user_id' => get_current_user_id(),
			'batch_id'      => (int) $batch->id,
			'page_id'       => $page_id,
			'total'         => count( $metadata['payment_ids'] ),
			'source'        => $metadata['source'],
		)
	);

	return array(
		'session_id' => $session_id,
		'stage'      => 'processing',
		'message'    => sprintf(
			/* translators: 1: captured total 2: page status */
			__( 'Connecting to Razorpay... Authentication successful. Reading payment page. %1$d captured payments ready for import. Page status: %2$s.', 'class-manager-pro' ),
			count( $metadata['payment_ids'] ),
			'' !== $metadata['page_status'] ? strtoupper( $metadata['page_status'] ) : __( 'unknown', 'class-manager-pro' )
		),
		'progress'   => array(
			'processed'  => 0,
			'total'      => count( $metadata['payment_ids'] ),
			'percentage' => 0,
		),
		'summary'    => $session['summary'],
		'page_id'    => $page_id,
		'page_name'  => $metadata['page_name'],
		'batch_id'   => (int) $batch->id,
		'api_summary' => $session['api_summary'],
	);
}

/**
 * Processes one chunk from a Razorpay page import session.
 *
 * @param string $session_id Session ID.
 * @param int    $chunk_size Number of payments to process.
 * @return array|WP_Error
 */
function cmp_process_razorpay_page_import_session_chunk( $session_id, $chunk_size = 25 ) {
	$session_id = sanitize_key( $session_id );
	$session    = get_transient( cmp_get_razorpay_page_import_session_key( $session_id ) );
	$chunk_size = max( 1, absint( $chunk_size ) );

	if ( empty( $session ) || ! is_array( $session ) ) {
		return new WP_Error( 'cmp_import_session_missing', __( 'The Razorpay import session expired. Please start again.', 'class-manager-pro' ) );
	}

	cmp_apply_student_import_execution_limits();

	$batch = cmp_get_batch( absint( cmp_field( $session, 'batch_id', 0 ) ) );

	if ( ! $batch ) {
		return new WP_Error( 'cmp_import_batch_invalid', __( 'The selected batch is no longer available for import.', 'class-manager-pro' ) );
	}

	$payment_ids = isset( $session['payment_ids'] ) && is_array( $session['payment_ids'] ) ? array_values( array_filter( array_map( 'sanitize_text_field', $session['payment_ids'] ) ) ) : array();
	$total       = count( $payment_ids );
	$offset      = isset( $session['offset'] ) ? max( 0, absint( $session['offset'] ) ) : 0;
	$summary     = isset( $session['summary'] ) && is_array( $session['summary'] ) ? $session['summary'] : array(
		'imported'  => 0,
		'duplicate' => 0,
		'skipped'   => 0,
		'failed'    => 0,
	);
	$page_id     = cmp_field( $session, 'page_id' );
	$page_name   = cmp_field( $session, 'page_name' );

	if ( $total <= 0 ) {
		return new WP_Error( 'cmp_import_rows_missing', __( 'No captured payments were found for this Razorpay Payment Page.', 'class-manager-pro' ) );
	}

	for ( $processed = 0; $processed < $chunk_size && $offset < $total; ++$processed, ++$offset ) {
		$payment_id = isset( $payment_ids[ $offset ] ) ? sanitize_text_field( $payment_ids[ $offset ] ) : '';

		if ( '' === $payment_id ) {
			++$summary['skipped'];
			continue;
		}

		$payment = null;
		if ( ! empty( $session['payments_data'][ $payment_id ] ) && is_array( $session['payments_data'][ $payment_id ] ) ) {
			$payment = $session['payments_data'][ $payment_id ];
		} else {
			$payment = cmp_razorpay_api_get( 'payments/' . rawurlencode( $payment_id ), array(), array( 'timeout' => 30 ) );
		}

		if ( is_wp_error( $payment ) ) {
			cmp_log_event(
				'error',
				'Razorpay import chunk payment fetch failed.',
				array(
					'payment_id' => $payment_id,
					'page_id'    => $page_id,
					'message'    => $payment->get_error_message(),
				)
			);

			delete_transient( cmp_get_razorpay_page_import_session_key( $session_id ) );

			return new WP_Error(
				'cmp_razorpay_payment_fetch_failed',
				$payment->get_error_message()
			);
		}

		if ( ! cmp_is_successful_razorpay_payment( $payment ) ) {
			++$summary['skipped'];
			continue;
		}

		// Only check reference matching if page is not a direct pl_ payment page (since pl_ payment IDs were already resolved for this page)
		if ( 0 !== stripos( $page_id, 'pl_' ) && ! cmp_razorpay_payment_matches_page( $payment, $page_id, $page_name ) ) {
			++$summary['skipped'];
			continue;
		}

		$result = cmp_import_razorpay_payment_into_batch( $payment, $batch );
		$status = isset( $result['status'] ) ? $result['status'] : 'failed';

		if ( isset( $summary[ $status ] ) ) {
			++$summary[ $status ];
		} else {
			++$summary['failed'];
		}

		if ( 'imported' === $status || 'duplicate' === $status ) {
			global $wpdb;
			$p_phone = isset( $payment['contact'] ) ? $payment['contact'] : ( $payment['notes']['phone'] ?? '' );
			$p_email = isset( $payment['email'] ) ? $payment['email'] : ( $payment['notes']['email'] ?? '' );
			cmp_remove_interested_students_by_contact( $p_phone, $p_email, $batch->id, $batch->class_id );
			$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $payment_id ), array( '%s' ) );
		}

		if ( 'error' === $status && ! empty( $result['message'] ) ) {
			$session['last_error'] = sanitize_text_field( $result['message'] );
		}
	}

	$session['offset']  = $offset;
	$session['summary'] = $summary;
	$progress           = cmp_get_razorpay_page_import_progress( $session );

	if ( $offset >= $total ) {
		delete_transient( cmp_get_razorpay_page_import_session_key( $session_id ) );

		// Clean up and realign any foreign payments from this batch
		if ( ! empty( $payment_ids ) ) {
			cmp_clean_and_realign_batch_payments( (int) $batch->id, $payment_ids );
		}

		$message = cmp_get_razorpay_page_import_message( $summary );

		cmp_log_razorpay_import(
			array(
				'batch_id'     => (int) $batch->id,
				'page_id'      => $page_id,
				'page_name'    => $page_name,
				'started_at'   => cmp_field( $session, 'started_at', cmp_current_datetime() ),
				'admin_user_id'=> absint( cmp_field( $session, 'admin_user_id', get_current_user_id() ) ),
				'summary'      => $summary,
				'api_summary'  => isset( $session['api_summary'] ) && is_array( $session['api_summary'] ) ? $session['api_summary'] : array(),
				'total_time'   => human_time_diff( strtotime( cmp_field( $session, 'started_at', cmp_current_datetime() ) ), current_time( 'timestamp' ) ),
			)
		);

		return array(
			'stage'       => 'completed',
			'message'     => $message,
			'summary'     => $summary,
			'progress'    => $progress,
			'batch_id'    => (int) $batch->id,
			'page_id'     => $page_id,
			'page_name'   => $page_name,
			'api_summary' => isset( $session['api_summary'] ) && is_array( $session['api_summary'] ) ? $session['api_summary'] : array(),
		);
	}

	set_transient( cmp_get_razorpay_page_import_session_key( $session_id ), $session, HOUR_IN_SECONDS * 4 );

	return array(
		'stage'       => 'processing',
		'message'     => sprintf(
			/* translators: 1: processed 2: total */
			__( 'Importing Razorpay payments: %1$d of %2$d processed.', 'class-manager-pro' ),
			$progress['processed'],
			$progress['total']
		),
		'summary'     => $summary,
		'progress'    => $progress,
		'batch_id'    => (int) $batch->id,
		'page_id'     => $page_id,
		'page_name'   => $page_name,
		'api_summary' => isset( $session['api_summary'] ) && is_array( $session['api_summary'] ) ? $session['api_summary'] : array(),
		'session_id'  => $session_id,
	);
}

/**
 * Runs a Razorpay page import session to completion.
 *
 * @param string $session_id Session ID.
 * @param int    $chunk_size Chunk size.
 * @return array|WP_Error
 */
function cmp_run_razorpay_page_import_session( $session_id, $chunk_size = 25 ) {
	$result = null;

	do {
		$result = cmp_process_razorpay_page_import_session_chunk( $session_id, $chunk_size );

		if ( is_wp_error( $result ) ) {
			return $result;
		}
	} while ( isset( $result['stage'] ) && 'completed' !== $result['stage'] );

	return $result;
}

/**
 * Builds a Razorpay connection test result.
 *
 * @param string $page_id Optional page id.
 * @return array|WP_Error
 */
function cmp_get_razorpay_connection_test_result( $page_id = '' ) {
	$credentials = cmp_get_razorpay_credentials();
	$page_id     = sanitize_text_field( $page_id );

	if ( '' === $credentials['key_id'] || '' === $credentials['secret'] ) {
		return new WP_Error( 'cmp_razorpay_credentials_missing', __( 'Razorpay API keys are not configured.', 'class-manager-pro' ) );
	}

	$start = microtime( true );
	$probe = cmp_razorpay_api_get(
		'payments',
		array(
			'count' => 1,
			'skip'  => 0,
		),
		array(
			'timeout' => 15,
		)
	);

	if ( is_wp_error( $probe ) ) {
		return $probe;
	}

	$result = array(
		'message' => sprintf(
			/* translators: 1: source 2: duration */
			__( 'Razorpay credentials are valid and the API responded in %1$d ms.', 'class-manager-pro' ),
			(int) round( ( microtime( true ) - $start ) * 1000 )
		),
		'api_status' => 'ok',
		'page_id'    => '',
		'page_name'  => '',
		'payment_count' => isset( $probe['items'] ) && is_array( $probe['items'] ) ? count( $probe['items'] ) : 0,
		'duration_ms'   => (int) round( ( microtime( true ) - $start ) * 1000 ),
		'credentials_source' => $credentials['source'],
	);

	if ( '' !== $page_id ) {
		$metadata = cmp_get_razorpay_page_payment_import_metadata( $page_id );

		if ( is_wp_error( $metadata ) ) {
			return $metadata;
		}

		$result['page_id']      = $metadata['page_id'];
		$result['page_name']    = $metadata['page_name'];
		$result['page_status']  = $metadata['page_status'];
		$result['payment_count'] = (int) $metadata['total_payments'];
		$result['message'] = sprintf(
			/* translators: 1: duration 2: page id 3: count 4: page status */
			__( 'Razorpay credentials are valid. Page %2$s is reachable and exposes %3$d captured payments in %1$d ms. Page status: %4$s.', 'class-manager-pro' ),
			$result['duration_ms'],
			$page_id,
			$result['payment_count'],
			'' !== $metadata['page_status'] ? strtoupper( $metadata['page_status'] ) : __( 'unknown', 'class-manager-pro' )
		);
	}

	return $result;
}

/**
 * Parses a sync date field into a Unix timestamp.
 *
 * @param string $value Date value.
 * @param string $boundary start|end.
 * @return int
 */
function cmp_parse_sync_date_to_timestamp( $value, $boundary = 'start' ) {
	$value = sanitize_text_field( $value );

	if ( '' === $value ) {
		return 0;
	}

	$date = DateTimeImmutable::createFromFormat( 'Y-m-d', $value, wp_timezone() );

	if ( ! $date ) {
		return 0;
	}

	if ( 'end' === $boundary ) {
		$date = $date->setTime( 23, 59, 59 );
	} else {
		$date = $date->setTime( 0, 0, 0 );
	}

	return (int) $date->getTimestamp();
}

/**
 * Fetches captured Razorpay payments with created_at and notes/metadata filters.
 *
 * @param array $args Sync filters.
 * @return array|WP_Error
 */
function cmp_get_razorpay_payments_for_sync( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'from'   => 0,
			'to'     => 0,
			'search' => '',
		)
	);

	$items = array();
	$skip  = 0;
	$count = 100;

	do {
		$query = array(
			'count' => $count,
			'skip'  => $skip,
		);

		if ( ! empty( $args['from'] ) ) {
			$query['from'] = absint( $args['from'] );
		}

		if ( ! empty( $args['to'] ) ) {
			$query['to'] = absint( $args['to'] );
		}

		$response = cmp_razorpay_api_get( 'payments', $query );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$page_items = isset( $response['items'] ) && is_array( $response['items'] ) ? $response['items'] : array();

		$items = array_merge( $items, cmp_filter_successful_razorpay_payments( $page_items, '', $args['search'] ) );
		$skip += count( $page_items );
	} while ( count( $page_items ) === $count );

	return $items;
}

/**
 * Imports captured Razorpay payments from the payments API.
 *
 * @param array $args Sync filters.
 * @return array|WP_Error
 */
function cmp_process_razorpay_payment_sync( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'from'          => 0,
			'to'            => 0,
			'search'        => '',
			'lookback_days' => absint( get_option( 'cmp_automation_sync_lookback_days', 7 ) ),
			'source'        => 'manual',
			'fixed_class_id' => 0,
			'fixed_batch_id' => 0,
		)
	);

	$target_batch = cmp_get_sync_target_batch( $args['fixed_class_id'], $args['fixed_batch_id'] );

	if ( is_wp_error( $target_batch ) ) {
		cmp_log_event(
			'error',
			'Razorpay sync failed because a target batch was not configured.',
			array(
				'message' => $target_batch->get_error_message(),
				'source'  => $args['source'],
			)
		);

		return $target_batch;
	}

	if ( empty( $args['from'] ) ) {
		$last_sync = sanitize_text_field( (string) get_option( 'cmp_last_razorpay_sync_at', '' ) );

		if ( '' !== $last_sync ) {
			$args['from'] = max( 0, strtotime( '-1 hour', strtotime( $last_sync ) ) );
		}
	}

	if ( empty( $args['from'] ) ) {
		$args['from'] = strtotime( '-' . max( 1, absint( $args['lookback_days'] ) ) . ' days', current_time( 'timestamp' ) );
	}

	if ( empty( $args['to'] ) ) {
		$args['to'] = current_time( 'timestamp' );
	}

	$payments = cmp_get_razorpay_payments_for_sync( $args );

	if ( is_wp_error( $payments ) ) {
		cmp_log_event(
			'error',
			'Razorpay sync failed while fetching payments.',
			array(
				'message' => $payments->get_error_message(),
				'source'  => $args['source'],
			)
		);

		return $payments;
	}

	$summary = array(
		'fetched'   => count( $payments ),
		'imported'  => 0,
		'duplicate' => 0,
		'skipped'   => 0,
		'failed'    => 0,
	);

	foreach ( $payments as $payment ) {
		$result = cmp_import_razorpay_payment_into_batch( $payment, $target_batch );
		$status = isset( $result['status'] ) ? $result['status'] : 'failed';

		if ( isset( $summary[ $status ] ) ) {
			++$summary[ $status ];
		} else {
			++$summary['failed'];
		}

		if ( 'error' === $status && ! empty( $result['message'] ) ) {
			cmp_log_event(
				'error',
				'Razorpay payment import failed during sync.',
				array(
					'message'    => $result['message'],
					'payment_id' => isset( $payment['id'] ) ? $payment['id'] : '',
					'source'     => $args['source'],
				)
			);
		}
	}

	if ( $captured_count > 0 ) {
		cmp_flush_dashboard_cache();
	}

	update_option( 'cmp_last_razorpay_sync_at', cmp_current_datetime() );
	update_option( 'cmp_last_razorpay_sync_summary', $summary );

	return $summary;
}

/**
 * Synchronizes all configured Razorpay Payment Pages with their respective batches.
 *
 * For each payment found:
 * - If captured: automatically enrols student and records payment into the matching batch.
 * - If failed: records the payment attempt into the Interested Students / Leads list.
 *
 * @param array $args Optional filters.
 * @return array|WP_Error
 */
function cmp_sync_all_razorpay_payment_pages( $args = array() ) {
	$credentials = cmp_get_razorpay_credentials();

	if ( empty( $credentials['key_id'] ) || empty( $credentials['secret'] ) ) {
		return new WP_Error(
			'cmp_razorpay_missing_credentials',
			__( 'Razorpay API credentials (Key ID and Secret) are missing or invalid.', 'class-manager-pro' )
		);
	}

	global $wpdb;

	$target_page_id  = ! empty( $args['target_page_id'] ) ? trim( sanitize_text_field( $args['target_page_id'] ) ) : '';
	$target_batch_id = ! empty( $args['batch_id'] ) ? absint( $args['batch_id'] ) : 0;
	$is_auto         = ! empty( $args['auto'] );

	if ( '' !== $target_page_id ) {
		$norm_target = cmp_normalize_razorpay_page_reference( $target_page_id );
		if ( ! empty( $norm_target['payment_page_id'] ) ) {
			$target_page_id = $norm_target['payment_page_id'];
		} elseif ( ! empty( $norm_target['payment_link_id'] ) ) {
			$target_page_id = $norm_target['payment_link_id'];
		}
	}

	// Prioritize active and newly created batches first so new batches are never starved behind old batches
	$all_batches = $wpdb->get_results(
		"SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee,
		        COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
		FROM " . cmp_table( 'batches' ) . " b
		LEFT JOIN " . cmp_table( 'classes' ) . " c ON c.id = b.class_id
		ORDER BY CASE WHEN b.status = 'active' THEN 0 ELSE 1 END ASC, b.id DESC"
	);

	if ( empty( $all_batches ) ) {
		return array(
			'success'            => true,
			'batches_checked'    => 0,
			'payments_inspected' => 0,
			'captured_count'     => 0,
			'failed_leads_count' => 0,
			'duplicates_count'   => 0,
			'batch_stats'        => array(),
			'message'            => __( 'No batches found in the system. Please create a class and batch first.', 'class-manager-pro' ),
		);
	}

	// Index batches by all their reference candidates and page reference tokens
	$batch_map     = array();
	$page_to_batch = array();

	foreach ( $all_batches as $batch ) {
		$refs = array();

		if ( ! empty( $batch->razorpay_page_id ) ) {
			$refs[] = $batch->razorpay_page_id;
			$norm   = cmp_normalize_razorpay_page_reference( $batch->razorpay_page_id );

			if ( ! empty( $norm['tokens'] ) ) {
				$refs = array_merge( $refs, $norm['tokens'] );
			}
		}

		if ( ! empty( $batch->razorpay_link ) ) {
			$refs[] = $batch->razorpay_link;
			$norm   = cmp_normalize_razorpay_page_reference( $batch->razorpay_link );

			if ( ! empty( $norm['tokens'] ) ) {
				$refs = array_merge( $refs, $norm['tokens'] );
			}
		}

		$all_candidates = array();

		foreach ( $refs as $ref ) {
			$all_candidates = array_merge( $all_candidates, cmp_razorpay_reference_candidates( $ref ) );
		}

		$all_candidates = array_values( array_unique( array_filter( $all_candidates ) ) );

		foreach ( $all_candidates as $candidate ) {
			if ( ! isset( $batch_map[ $candidate ] ) ) {
				$batch_map[ $candidate ] = $batch;
			}
		}

		$page_to_batch[ (int) $batch->id ] = array(
			'batch_id'   => (int) $batch->id,
			'batch_name' => $batch->batch_name,
			'page_id'    => ! empty( $batch->razorpay_page_id ) ? $batch->razorpay_page_id : ( ! empty( $batch->razorpay_link ) ? $batch->razorpay_link : '' ),
			'captured'   => 0,
			'failed'     => 0,
			'duplicates' => 0,
		);
	}

	$captured_count        = 0;
	$failed_leads_count    = 0;
	$duplicates_count      = 0;
	$processed_payment_ids = array();
	$cutoff_30d            = gmdate( 'Y-m-d H:i:s', time() - ( 30 * DAY_IN_SECONDS ) );

	// Helper to extract pl_ ID from stored batch field (supports plain IDs, whitespace, or full URLs)
	$extract_pl_id = static function( $raw ) {
		$raw = trim( (string) $raw );
		if ( '' === $raw ) {
			return '';
		}
		$norm = cmp_normalize_razorpay_page_reference( $raw );
		if ( ! empty( $norm['payment_page_id'] ) ) {
			return $norm['payment_page_id'];
		}
		if ( 0 === stripos( $raw, 'pl_' ) ) {
			return $raw;
		}
		return '';
	};

	// 1. Direct Payment Pages processing (pl_...)
	$pages_to_sync = array();
	if ( '' !== $target_page_id && 0 === stripos( $target_page_id, 'pl_' ) ) {
		$pages_to_sync[] = $target_page_id;
	} else {
		foreach ( $all_batches as $b ) {
			if ( $target_batch_id > 0 && (int) $b->id !== $target_batch_id ) {
				continue;
			}
			// In background auto mode, focus on active or recently created batches so cron/admin loads stay fast
			if ( $is_auto && ! $target_batch_id && 'active' !== $b->status && ( empty( $b->created_at ) || $b->created_at < $cutoff_30d ) ) {
				continue;
			}
			$b_pl_id = $extract_pl_id( ! empty( $b->razorpay_page_id ) ? $b->razorpay_page_id : $b->razorpay_link );
			if ( '' !== $b_pl_id ) {
				$pages_to_sync[] = $b_pl_id;
			}
		}

		if ( empty( $pages_to_sync ) && ! $target_batch_id ) {
			$rzp_pages = cmp_razorpay_api_get( 'payment_pages', array( 'count' => 10 ) );
			if ( ! is_wp_error( $rzp_pages ) && isset( $rzp_pages['items'] ) && is_array( $rzp_pages['items'] ) ) {
				foreach ( $rzp_pages['items'] as $rp ) {
					if ( ! empty( $rp['id'] ) && ! empty( $rp['title'] ) ) {
						foreach ( $all_batches as $b ) {
							if ( $is_auto && 'active' !== $b->status ) {
								continue;
							}
							if ( false !== stripos( $b->batch_name, $rp['title'] ) || false !== stripos( $rp['title'], $b->batch_name ) ) {
								$pages_to_sync[] = $rp['id'];
								break;
							}
						}
					}
				}
			}
		}
	}
	$pages_to_sync = array_values( array_unique( array_filter( $pages_to_sync ) ) );

	foreach ( $pages_to_sync as $pp_id ) {
		$matched_batch = null;
		if ( $target_batch_id > 0 ) {
			foreach ( $all_batches as $b ) {
				if ( (int) $b->id === $target_batch_id ) {
					$matched_batch = $b;
					break;
				}
			}
		}
		if ( ! $matched_batch ) {
			foreach ( $all_batches as $b ) {
				$b_pl_id = $extract_pl_id( ! empty( $b->razorpay_page_id ) ? $b->razorpay_page_id : $b->razorpay_link );
				if ( '' !== $b_pl_id && 0 === strcasecmp( $b_pl_id, trim( $pp_id ) ) ) {
					$matched_batch = $b;
					break;
				}
			}
		}

		$sync_page_title = '';
		if ( $matched_batch ) {
			$sync_page_title = ! empty( $matched_batch->class_name ) ? $matched_batch->class_name : $matched_batch->batch_name;
		}

		$pp_meta = cmp_get_razorpay_page_payment_import_metadata( $pp_id, $sync_page_title );
		if ( is_wp_error( $pp_meta ) ) {
			continue;
		}

		if ( ! $matched_batch && ! empty( $pp_meta['page_name'] ) ) {
			foreach ( $all_batches as $b ) {
				if ( 0 === strcasecmp( trim( (string) $b->batch_name ), trim( (string) $pp_meta['page_name'] ) ) || ( ! empty( $b->class_name ) && 0 === strcasecmp( trim( (string) $b->class_name ), trim( (string) $pp_meta['page_name'] ) ) ) ) {
					$matched_batch = $b;
					break;
				}
			}
		}

		if ( ! $matched_batch ) {
			continue;
		}

		if ( empty( $matched_batch->razorpay_page_id ) ) {
			$wpdb->update(
				cmp_table( 'batches' ),
				array( 'razorpay_page_id' => $pp_id ),
				array( 'id' => (int) $matched_batch->id ),
				array( '%s' ),
				array( '%d' )
			);
			$matched_batch->razorpay_page_id = $pp_id;
		}

		$batch_key = (int) $matched_batch->id;

		if ( ! empty( $pp_meta['preview_payments'] ) ) {
			foreach ( $pp_meta['preview_payments'] as $payment ) {
				$p_id = isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';
				if ( '' === $p_id ) {
					continue;
				}

				$processed_payment_ids[ $p_id ] = true;

				$import_result = cmp_import_razorpay_payment_into_batch( $payment, $matched_batch );

				if ( ! empty( $import_result['status'] ) && 'imported' === $import_result['status'] ) {
					++$captured_count;
					if ( isset( $page_to_batch[ $batch_key ] ) ) {
						++$page_to_batch[ $batch_key ]['captured'];
					}

					$p_phone = isset( $payment['contact'] ) ? $payment['contact'] : ( $payment['notes']['phone'] ?? '' );
					$p_email = isset( $payment['email'] ) ? $payment['email'] : ( $payment['notes']['email'] ?? '' );
					cmp_remove_interested_students_by_contact( $p_phone, $p_email, $matched_batch->id, $matched_batch->class_id );
					$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $p_id ), array( '%s' ) );

					if ( ! empty( $import_result['student_id'] ) ) {
						cmp_sync_student_tutor_enrollment( (int) $import_result['student_id'] );
					}
				} elseif ( ! empty( $import_result['status'] ) && 'duplicate' === $import_result['status'] ) {
					++$duplicates_count;
					if ( isset( $page_to_batch[ $batch_key ] ) ) {
						++$page_to_batch[ $batch_key ]['duplicates'];
					}
					$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $p_id ), array( '%s' ) );
				}
			}

			// Clean up and realign any foreign payments from this batch
			if ( ! empty( $pp_meta['payment_ids'] ) ) {
				cmp_clean_and_realign_batch_payments( (int) $matched_batch->id, $pp_meta['payment_ids'] );
			}
			cmp_unbundle_merged_students_from_payments();
		}

		if ( ! empty( $pp_meta['failed_orders'] ) ) {
			foreach ( $pp_meta['failed_orders'] as $ford ) {
				$fnotes = isset( $ford['notes'] ) && is_array( $ford['notes'] ) ? $ford['notes'] : array();
				$fname  = cmp_first_scalar_value( array( $fnotes['full_name'] ?? '', $fnotes['name'] ?? '' ) );
				$femail = sanitize_email( cmp_first_scalar_value( array( $fnotes['email'] ?? '' ) ) );
				$fphone = sanitize_text_field( cmp_first_scalar_value( array( $fnotes['phone'] ?? '', $fnotes['contact'] ?? '' ) ) );
				$famount = cmp_razorpay_minor_to_major( isset( $ford['amount'] ) ? $ford['amount'] : 0 );
				$ford_id = isset( $ford['id'] ) ? sanitize_text_field( $ford['id'] ) : '';

				if ( '' === $fname ) {
					$fname = '' !== $femail ? $femail : ( '' !== $fphone ? $fphone : $ford_id );
				}

				if ( '' === $fphone && '' === $femail ) {
					continue;
				}

				if ( cmp_find_student_in_batch_by_contact( $matched_batch->id, $fphone, $femail ) ) {
					continue;
				}

				$lead_res = cmp_record_failed_payment_interest(
					array(
						'name'           => $fname,
						'phone'          => $fphone,
						'email'          => $femail,
						'class_id'       => (int) $matched_batch->class_id,
						'batch_id'       => (int) $matched_batch->id,
						'payment_status' => ! empty( $ford['status'] ) ? $ford['status'] : 'attempted',
						'payment_source' => 'razorpay_sync',
						'attempt_amount' => $famount,
						'transaction_id' => $ford_id,
						'notes'          => __( 'Payment page checkout attempted but not completed.', 'class-manager-pro' ),
						'payment_meta'   => $ford,
					)
				);

				if ( ! is_wp_error( $lead_res ) ) {
					++$failed_leads_count;
					if ( isset( $page_to_batch[ $batch_key ] ) ) {
						++$page_to_batch[ $batch_key ]['failed'];
					}
				}
			}
		}
	}

	// 2. Fetch payments from Razorpay API for any non-page links
	$all_payments = array();
	$skip         = 0;
	$count        = 100;
	$max_pages    = $is_auto ? 2 : 5; // Auto-sync inspects newest 200 payments; manual sync up to 500
	$page_num     = 0;
	$skip_generic = ( $is_auto && $target_batch_id > 0 && ! empty( $pages_to_sync ) );

	$api_params = array(
		'count' => $count,
	);
	if ( ! empty( $args['from'] ) ) {
		$api_params['from'] = absint( $args['from'] );
	}
	if ( ! empty( $args['to'] ) ) {
		$api_params['to'] = absint( $args['to'] );
	}

	if ( ! $skip_generic ) {
		do {
			$api_params['skip'] = $skip;
			$response = cmp_razorpay_api_get(
				'payments',
				$api_params
			);

			if ( is_wp_error( $response ) ) {
				if ( empty( $all_payments ) && empty( $pages_to_sync ) ) {
					return $response;
				}
				break;
			}

			$items = isset( $response['items'] ) && is_array( $response['items'] ) ? $response['items'] : array();

			foreach ( $items as $item ) {
				if ( is_array( $item ) && ! empty( $item['id'] ) ) {
					$item_id = sanitize_text_field( $item['id'] );
					if ( ! isset( $processed_payment_ids[ $item_id ] ) ) {
						$all_payments[]                    = $item;
						$processed_payment_ids[ $item_id ] = true;
					}
				}
			}

			$skip += count( $items );
			++$page_num;
		} while ( count( $items ) === $count && $page_num < $max_pages );
	}

	// Also check direct payment links for batches whose payment page ID is a standard plink_ link
	$link_resolve_cache = array();

	if ( ! $skip_generic ) {
		foreach ( $all_batches as $batch ) {
			if ( $target_batch_id > 0 && (int) $batch->id !== $target_batch_id ) {
				continue;
			}
			if ( $is_auto && ! $target_batch_id && 'active' !== $batch->status ) {
				continue;
			}
			if ( empty( $batch->razorpay_page_id ) || 0 !== stripos( $batch->razorpay_page_id, 'plink_' ) ) {
				continue;
			}

			$direct_payments = cmp_get_direct_razorpay_link_payments( $batch->razorpay_page_id );

			foreach ( $direct_payments as $d_payment ) {
				if ( is_array( $d_payment ) && ! empty( $d_payment['id'] ) ) {
					$d_id = sanitize_text_field( $d_payment['id'] );
					if ( ! isset( $processed_payment_ids[ $d_id ] ) ) {
						$all_payments[]                 = $d_payment;
						$processed_payment_ids[ $d_id ] = true;
					}
				}
			}
		}
	}

	// 3. Process any remaining payments fetched from API for non-pl_ references

	foreach ( $all_payments as $payment ) {
		if ( ! is_array( $payment ) ) {
			continue;
		}

		$payment_id = isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '';

		// Resolve which batch this payment belongs to
		$matched_batch = null;

		// If a target batch was requested, verify match first
		if ( $target_batch_id > 0 ) {
			foreach ( $all_batches as $b ) {
				if ( (int) $b->id === $target_batch_id ) {
					if ( cmp_payment_matches_reference_or_title( $payment, $b->razorpay_page_id, $b->batch_name ) || ( '' !== $target_page_id && cmp_payment_matches_reference_or_title( $payment, $target_page_id ) ) ) {
						$matched_batch = $b;
					}
					break;
				}
			}
		}

		// 1. Direct candidate matching
		if ( ! $matched_batch ) {
			$payment_refs = cmp_extract_all_razorpay_references( $payment );

			foreach ( $payment_refs as $ref ) {
				$norm_tokens = cmp_razorpay_reference_candidates( $ref );
				foreach ( $norm_tokens as $token ) {
					if ( isset( $batch_map[ $token ] ) ) {
						$matched_batch = $batch_map[ $token ];
						break 2;
					}
				}
			}

			if ( ! $matched_batch ) {
				$matched_batch = cmp_get_batch_by_razorpay_reference( $payment_refs );
			}
		}

		// 2. Target page ID matching if provided
		if ( ! $matched_batch && '' !== $target_page_id ) {
			if ( cmp_payment_matches_reference_or_title( $payment, $target_page_id ) ) {
				foreach ( $all_batches as $b ) {
					if ( cmp_payment_matches_reference_or_title( $payment, $b->razorpay_page_id, $b->batch_name ) ) {
						$matched_batch = $b;
						break;
					}
				}
			}
		}

		// 3. Fallback matching across all batches using reference and title matching (e.g. "Ready Rangoli Class")
		if ( ! $matched_batch ) {
			$pmt_amount = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );
			foreach ( $all_batches as $b ) {
				$b_fee = (float) $b->effective_fee;
				if ( $b_fee > 0 && $pmt_amount > 0 && abs( $b_fee - $pmt_amount ) >= 0.01 ) {
					continue;
				}
				$batch_titles = array_filter( array( $b->batch_name, $b->class_name, trim( (string) $b->class_name . ' ' . (string) $b->batch_name ) ) );
				if ( cmp_payment_matches_reference_or_title( $payment, $b->razorpay_page_id, $batch_titles ) ) {
					$matched_batch = $b;
					break;
				}
			}
		}

		// 4. If still not matched, check if payment has payment_link_id and resolve it
		if ( ! $matched_batch && ! empty( $payment['payment_link_id'] ) ) {
			$plink_id = sanitize_text_field( $payment['payment_link_id'] );

			if ( ! isset( $link_resolve_cache[ $plink_id ] ) ) {
				$link_resolve_cache[ $plink_id ] = cmp_get_razorpay_payment_link( $plink_id );
			}

			$resolved_link = $link_resolve_cache[ $plink_id ];

			if ( ! is_wp_error( $resolved_link ) && is_array( $resolved_link ) ) {
				$link_refs = cmp_extract_all_razorpay_references( array(), $resolved_link );

				foreach ( $link_refs as $lref ) {
					$norm_tokens = cmp_razorpay_reference_candidates( $lref );
					foreach ( $norm_tokens as $token ) {
						if ( isset( $batch_map[ $token ] ) ) {
							$matched_batch = $batch_map[ $token ];
							break 2;
						}
					}
				}

				if ( ! $matched_batch ) {
					$matched_batch = cmp_get_batch_by_razorpay_reference( $link_refs );
				}
			}
		}

		if ( ! $matched_batch ) {
			continue; // Payment does not belong to any configured batch
		}

		// Auto-populate batch razorpay_page_id if it was empty and we identified a pl_ ID
		if ( empty( $matched_batch->razorpay_page_id ) ) {
			$detected_pl_id = '';
			if ( '' !== $target_page_id && 0 === stripos( $target_page_id, 'pl_' ) ) {
				$detected_pl_id = $target_page_id;
			} elseif ( preg_match( '/\b(pl_[A-Za-z0-9_]+)\b/i', wp_json_encode( $payment ), $pl_matches ) ) {
				$detected_pl_id = $pl_matches[1];
			}

			if ( '' !== $detected_pl_id ) {
				$wpdb->update(
					cmp_table( 'batches' ),
					array( 'razorpay_page_id' => $detected_pl_id ),
					array( 'id' => (int) $matched_batch->id ),
					array( '%s' ),
					array( '%d' )
				);
				$matched_batch->razorpay_page_id                      = $detected_pl_id;
				$page_to_batch[ (int) $matched_batch->id ]['page_id'] = $detected_pl_id;
				$batch_map[ strtolower( $detected_pl_id ) ]           = $matched_batch;
			}
		}

		$batch_key = (int) $matched_batch->id;

		// 1. Successful / captured payment
		if ( cmp_is_successful_razorpay_payment( $payment ) ) {
			$import_result = cmp_import_razorpay_payment_into_batch( $payment, $matched_batch );

			if ( ! empty( $import_result['status'] ) && 'imported' === $import_result['status'] ) {
				++$captured_count;

				if ( isset( $page_to_batch[ $batch_key ] ) ) {
					++$page_to_batch[ $batch_key ]['captured'];
				}

				$p_phone = isset( $payment['contact'] ) ? $payment['contact'] : '';
				$p_email = isset( $payment['email'] ) ? $payment['email'] : '';
				cmp_remove_interested_students_by_contact( $p_phone, $p_email, $matched_batch->id, $matched_batch->class_id );
				$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $payment_id ), array( '%s' ) );

				if ( ! empty( $import_result['student_id'] ) ) {
					cmp_sync_student_tutor_enrollment( (int) $import_result['student_id'] );
				}
			} elseif ( ! empty( $import_result['status'] ) && 'duplicate' === $import_result['status'] ) {
				++$duplicates_count;
				if ( isset( $page_to_batch[ $batch_key ] ) ) {
					++$page_to_batch[ $batch_key ]['duplicates'];
				}
				if ( '' !== $payment_id ) {
					$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $payment_id ), array( '%s' ) );
				}
			} elseif ( ! empty( $import_result['status'] ) && 'error' === $import_result['status'] ) {
				cmp_log_event(
					'error',
					'Failed to import Razorpay payment into batch',
					array(
						'payment_id' => $payment_id,
						'batch_id'   => $matched_batch->id,
						'error'      => $import_result['message'] ?? '',
					)
				);
			}
		}
		// 2. Failed payment attempt -> route to Leads (Interested Students)
		elseif ( cmp_is_failed_razorpay_payment( $payment ) ) {
			$meta      = cmp_razorpay_entity_meta( $payment );
			$name      = cmp_extract_razorpay_full_name( $payment );
			if ( '' === $name ) {
				$name  = cmp_first_scalar_value( array( $meta['name'] ?? '', $meta['student_name'] ?? '', $payment['name'] ?? '', $payment['customer_name'] ?? '' ) );
			}
			$email     = sanitize_email( cmp_first_scalar_value( array( $meta['email'] ?? '', $meta['student_email'] ?? '', $payment['email'] ?? '' ) ) );
			$phone     = sanitize_text_field( cmp_first_scalar_value( array( $meta['phone'] ?? '', $meta['mobile'] ?? '', $meta['contact'] ?? '', $payment['contact'] ?? '', $payment['phone'] ?? '' ) ) );
			$amount    = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );
			$note_desc = ! empty( $payment['error_description'] ) ? $payment['error_description'] : ( ! empty( $payment['error_code'] ) ? $payment['error_code'] : __( 'Captured from Razorpay failed payment sync.', 'class-manager-pro' ) );

			if ( '' === $name ) {
				$name = '' !== $email ? $email : ( '' !== $phone ? $phone : $payment_id );
			}

			if ( '' === $phone && '' === $email ) {
				continue;
			}

			// Don't add as a lead if the student is already actively enrolled in this batch
			$already_enrolled = cmp_find_student_in_batch_by_contact( $matched_batch->id, $phone, $email );

			if ( $already_enrolled ) {
				continue;
			}

			$lead_result = cmp_record_failed_payment_interest(
				array(
					'name'           => $name,
					'phone'          => $phone,
					'email'          => $email,
					'class_id'       => (int) $matched_batch->class_id,
					'batch_id'       => (int) $matched_batch->id,
					'payment_status' => ! empty( $payment['status'] ) ? $payment['status'] : 'failed',
					'payment_source' => 'razorpay_sync',
					'attempt_amount' => $amount,
					'transaction_id' => $payment_id,
					'notes'          => sanitize_text_field( $note_desc ),
					'payment_meta'   => $payment,
				)
			);

			if ( ! is_wp_error( $lead_result ) ) {
				++$failed_leads_count;

				if ( isset( $page_to_batch[ $batch_key ] ) ) {
					++$page_to_batch[ $batch_key ]['failed'];
				}
			}
		}
	}

	$active_stats = array_values(
		array_filter(
			$page_to_batch,
			function( $stat ) {
				return $stat['captured'] > 0 || $stat['failed'] > 0 || $stat['duplicates'] > 0;
			}
		)
	);

	$summary = array(
		'batches_checked'    => count( $all_batches ),
		'payments_inspected' => count( $all_payments ),
		'captured_count'     => $captured_count,
		'failed_leads_count' => $failed_leads_count,
		'duplicates_count'   => $duplicates_count,
		'batch_stats'        => ! empty( $active_stats ) ? $active_stats : array_values( $page_to_batch ),
	);

	if ( $captured_count > 0 ) {
		cmp_flush_dashboard_cache();
	}

	update_option( 'cmp_last_razorpay_sync_at', cmp_current_datetime() );
	update_option( 'cmp_last_razorpay_sync_summary', $summary );

	$message = sprintf(
		__( 'Sync complete! %1$d successful payment(s) enrolled into batches, %2$d failed payment(s) added to leads, and %3$d existing payment(s) skipped across %4$d inspected batch(es).', 'class-manager-pro' ),
		$captured_count,
		$failed_leads_count,
		$duplicates_count,
		count( $all_batches )
	);

	$summary['success'] = true;
	$summary['message'] = $message;

	return $summary;
}

/**
 * Admin-post fallback handler for syncing all Razorpay payment pages.
 */
function cmp_handle_sync_all_payment_pages() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_sync_all_payment_pages' );

	try {
		$args = array();
		if ( ! empty( $_POST['razorpay_page_id'] ) ) {
			$args['target_page_id'] = sanitize_text_field( wp_unslash( $_POST['razorpay_page_id'] ) );
		}
		if ( ! empty( $_POST['batch_id'] ) ) {
			$args['batch_id'] = absint( $_POST['batch_id'] );
		}

		$result = cmp_sync_all_razorpay_payment_pages( $args );

		if ( is_wp_error( $result ) ) {
			cmp_set_notice( $result->get_error_message(), 'error' );
		} else {
			cmp_set_notice( ! empty( $result['message'] ) ? $result['message'] : __( 'Sync completed.', 'class-manager-pro' ), 'success' );
		}
	} catch ( Throwable $e ) {
		cmp_log_event( 'error', 'Exception in cmp_handle_sync_all_payment_pages: ' . $e->getMessage(), array( 'trace' => $e->getTraceAsString() ) );
		cmp_set_notice( __( 'Sync error: ', 'class-manager-pro' ) . $e->getMessage(), 'error' );
	}

	wp_safe_redirect( cmp_admin_url( 'cmp-settings' ) );
	exit;
}

/**
 * AJAX handler for syncing all Razorpay payment pages.
 */
function cmp_ajax_sync_all_payment_pages() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_sync_all_payment_pages' );

	try {
		$args = array();
		if ( ! empty( $_POST['razorpay_page_id'] ) ) {
			$args['target_page_id'] = sanitize_text_field( wp_unslash( $_POST['razorpay_page_id'] ) );
		}
		if ( ! empty( $_POST['batch_id'] ) ) {
			$args['batch_id'] = absint( $_POST['batch_id'] );
		}
		if ( ! empty( $_POST['from'] ) ) {
			$args['from'] = absint( $_POST['from'] );
		}

		$result = cmp_sync_all_razorpay_payment_pages( $args );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error(
				array(
					'message' => $result->get_error_message(),
				),
				400
			);
		}

		wp_send_json_success( $result );
	} catch ( Throwable $e ) {
		cmp_log_event( 'error', 'Exception in cmp_ajax_sync_all_payment_pages: ' . $e->getMessage(), array( 'trace' => $e->getTraceAsString() ) );
		wp_send_json_error(
			array(
				'message' => __( 'Sync error: ', 'class-manager-pro' ) . $e->getMessage(),
			),
			400
		);
	}
}

/**
 * Extracts displayable student data from a Razorpay payment.
 *
 * @param array $payment Razorpay payment.
 * @return array
 */
function cmp_payment_student_preview( $payment ) {
	$notes = cmp_razorpay_entity_meta( $payment );
	$name  = cmp_extract_razorpay_full_name( $payment );
	if ( '' === $name ) {
		$name = cmp_first_scalar_value( array( $notes['name'] ?? '', $notes['student_name'] ?? '', $notes['customer_name'] ?? '', $payment['name'] ?? '', $payment['customer_name'] ?? '' ) );
	}
	$email = cmp_first_scalar_value( array( $notes['email'] ?? '', $notes['student_email'] ?? '', $notes['customer_email'] ?? '', $payment['email'] ?? '', $payment['customer_email'] ?? '' ) );
	$phone = cmp_first_scalar_value( array( $notes['phone'] ?? '', $notes['mobile'] ?? '', $notes['contact'] ?? '', $notes['student_phone'] ?? '', $notes['student_mobile'] ?? '', $payment['contact'] ?? '', $payment['phone'] ?? '', $payment['customer_contact'] ?? '' ) );
	$amount = cmp_razorpay_minor_to_major( isset( $payment['amount'] ) ? $payment['amount'] : 0 );
	$financials = cmp_get_payment_financial_breakdown( $amount, true );

	if ( '' === trim( (string) $name ) ) {
		$name = '' !== trim( (string) $email ) ? $email : $phone;
	}

	return array(
		'name'   => sanitize_text_field( $name ),
		'email'  => sanitize_email( $email ),
		'phone'  => sanitize_text_field( $phone ),
		'amount' => $amount,
		'original_amount' => (float) $financials['original_amount'],
		'charge_amount' => (float) $financials['charge_amount'],
		'final_amount' => (float) $financials['final_amount'],
		'id'     => isset( $payment['id'] ) ? sanitize_text_field( $payment['id'] ) : '',
		'date'   => isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] ) ? wp_date( 'Y-m-d H:i:s', (int) $payment['created_at'] ) : '',
	);
}

/**
 * Counts unique students represented by a list of Razorpay payments.
 *
 * @param array $payments Razorpay payments.
 * @return int
 */
function cmp_count_unique_razorpay_students( $payments ) {
	$seen          = array();
	$active_groups = array();
	$next_group_id = 0;

	foreach ( $payments as $payment ) {
		$preview = cmp_payment_student_preview( $payment );
		$keys    = array();

		if ( '' !== $preview['email'] ) {
			$keys[] = 'email:' . strtolower( $preview['email'] );
		}

		if ( '' !== $preview['name'] ) {
			$keys[] = 'name:' . cmp_normalize_name_key( $preview['name'] );
		}

		if ( '' !== $preview['phone'] ) {
			$phone_keys = cmp_phone_match_keys( $preview['phone'] );

			if ( $phone_keys ) {
				$keys[] = 'phone:' . $phone_keys[0];
			}
		}

		if ( empty( $keys ) && '' !== $preview['id'] ) {
			$keys[] = 'payment:' . $preview['id'];
		}

		$matched_groups = array();

		foreach ( $keys as $key ) {
			if ( isset( $seen[ $key ] ) ) {
				$matched_groups[] = (int) $seen[ $key ];
			}
		}

		$matched_groups = array_values( array_unique( array_filter( $matched_groups ) ) );

		if ( $matched_groups ) {
			$group = min( $matched_groups );

			if ( count( $matched_groups ) > 1 ) {
				foreach ( $seen as $seen_key => $seen_group ) {
					if ( in_array( (int) $seen_group, $matched_groups, true ) ) {
						$seen[ $seen_key ] = $group;
					}
				}

				foreach ( $matched_groups as $matched_group ) {
					unset( $active_groups[ $matched_group ] );
				}
			}
		} else {
			++$next_group_id;
			$group = $next_group_id;
		}

		$active_groups[ $group ] = true;

		foreach ( $keys as $key ) {
			$seen[ $key ] = $group;
		}
	}

	return count( $active_groups );
}

/**
 * Imports all successful payments from a Razorpay page into a selected batch.
 *
 * @param string $page_id Razorpay payment link ID.
 * @param int    $batch_id Batch ID.
 * @return array|WP_Error
 */
function cmp_import_razorpay_page_to_batch( $page_id, $batch_id ) {
	if ( function_exists( 'cmp_apply_student_import_execution_limits' ) ) {
		cmp_apply_student_import_execution_limits();
	}

	$page_id = sanitize_text_field( $page_id );
	$batch   = cmp_get_batch( absint( $batch_id ) );

	if ( '' === $page_id || ! $batch ) {
		return new WP_Error( 'cmp_import_page_invalid', __( 'Please choose a valid Razorpay page and batch.', 'class-manager-pro' ) );
	}

	$page_name = cmp_clean_title_text( $batch->batch_name );
	$metadata  = cmp_get_razorpay_page_payment_import_metadata( $page_id, $page_name );

	if ( is_wp_error( $metadata ) ) {
		return $metadata;
	}

	$batch_update = cmp_update_batch(
		(int) $batch->id,
		array(
			'class_id'         => (int) $batch->class_id,
			'batch_name'       => $batch->batch_name,
			'course_id'        => (int) $batch->course_id,
			'start_date'       => $batch->start_date,
			'fee_due_date'     => $batch->fee_due_date,
			'status'           => $batch->status,
			'razorpay_link'    => $batch->razorpay_link,
			'batch_fee'        => (float) $batch->batch_fee,
			'is_free'          => (int) $batch->is_free,
			'teacher_user_id'  => (int) $batch->teacher_user_id,
			'intake_limit'     => (int) $batch->intake_limit,
			'class_days'       => $batch->class_days,
			'manual_income'    => (float) $batch->manual_income,
			'razorpay_page_id' => $page_id,
		)
	);

	if ( is_wp_error( $batch_update ) ) {
		return $batch_update;
	}

	$batch = cmp_get_batch( (int) $batch->id );

	if ( empty( $metadata['payment_ids'] ) ) {
		if ( ! empty( $metadata['strict_notice'] ) ) {
			return new WP_Error( 'cmp_import_page_strict_mismatch', (string) $metadata['strict_notice'] );
		}
		return new WP_Error( 'cmp_import_page_empty', __( 'No captured payments were found for this Razorpay Payment Link/Page.', 'class-manager-pro' ) );
	}

	$session = cmp_prepare_razorpay_page_import_session( $page_id, (int) $batch->id, $page_name, $metadata );

	if ( is_wp_error( $session ) ) {
		return $session;
	}

	$is_ajax_import = function_exists( 'wp_doing_ajax' ) && wp_doing_ajax();
	if ( ( $is_ajax_import && count( $metadata['payment_ids'] ) > 15 ) || count( $metadata['payment_ids'] ) > 100 ) {
		return $session;
	}

	$result = cmp_run_razorpay_page_import_session( $session['session_id'] );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return array(
		'summary'     => $result['summary'],
		'message'     => $result['message'],
		'stage'       => $result['stage'],
		'progress'    => $result['progress'],
		'page_id'     => $page_id,
		'page_name'   => $page_name,
		'batch_id'    => (int) $batch->id,
		'api_summary' => isset( $result['api_summary'] ) ? $result['api_summary'] : array(),
	);
}

/**
 * Processes a Razorpay page import request and returns summary data.
 *
 * @param string $page_id Razorpay page ID.
 * @param int    $batch_id Target batch ID.
 * @return array|WP_Error
 */
function cmp_process_razorpay_page_import_request( $page_id, $batch_id ) {
	$result = cmp_import_razorpay_page_to_batch( $page_id, $batch_id );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	if ( ! empty( $result['session_id'] ) ) {
		return array(
			'session_id'  => $result['session_id'],
			'stage'       => $result['stage'],
			'message'     => $result['message'],
			'progress'    => $result['progress'],
			'summary'     => $result['summary'],
			'page_id'     => $result['page_id'],
			'page_name'   => $result['page_name'],
			'batch_id'    => $result['batch_id'],
			'api_summary' => isset( $result['api_summary'] ) ? $result['api_summary'] : array(),
		);
	}

	return array(
		'summary'     => $result['summary'],
		'message'     => $result['message'],
		'stage'       => $result['stage'],
		'progress'    => $result['progress'],
		'page_id'     => $result['page_id'],
		'page_name'   => $result['page_name'],
		'batch_id'    => $result['batch_id'],
		'api_summary' => isset( $result['api_summary'] ) ? $result['api_summary'] : array(),
	);
}

/**
 * Normalizes a student import header to an internal key.
 *
 * @param string $header Header text.
 * @return string
 */
function cmp_student_import_header_key( $header ) {
	$key = strtolower( sanitize_text_field( ltrim( (string) $header, "\xEF\xBB\xBF" ) ) );
	$key = preg_replace( '/[^a-z0-9]+/', '_', $key );
	$key = trim( preg_replace( '/_+/', '_', $key ), '_' );

	$map = array(
		'name'                 => 'name',
		'full_name'            => 'name',
		'student_name'         => 'name',
		'customer_name'        => 'name',
		'contact_name'         => 'name',
		'enter_your_name'      => 'name',
		'enter_name'           => 'name',
		'payer_name'           => 'name',
		'email'                => 'email',
		'email_id'             => 'email',
		'student_email'        => 'email',
		'customer_email'       => 'email',
		'enter_email'          => 'email',
		'contact'              => 'phone',
		'phone'                => 'phone',
		'phone_no'             => 'phone',
		'phone_number'         => 'phone',
		'mobile'               => 'phone',
		'mobile_no'            => 'phone',
		'mobile_number'        => 'phone',
		'student_phone'        => 'phone',
		'student_mobile'       => 'phone',
		'student_contact'      => 'phone',
		'customer_contact'     => 'phone',
		'contact_number'       => 'phone',
		'whatsapp_number'      => 'phone',
		'whatsapp_no'          => 'phone',
		'amount'               => 'amount',
		'amount_paid'          => 'amount',
		'paid_amount'          => 'amount',
		'total_payment_amount' => 'amount',
		'item_payment_amount'  => 'amount',
		'item_amount'          => 'amount',
		'payment_amount'       => 'amount',
		'total_amount'         => 'amount',
		'payment_id'           => 'payment_id',
		'paymentid'            => 'payment_id',
		'transaction_id'       => 'payment_id',
		'id'                   => 'payment_id',
		'payment_status'       => 'status',
		'status'               => 'status',
		'payment_state'        => 'status',
		'state'                => 'status',
		'transaction_status'   => 'status',
		'order_status'         => 'status',
		'attempt_status'       => 'status',
		'payment_result'       => 'status',
		'invoice_status'       => 'status',
		'payment_date'         => 'payment_date',
		'date'                 => 'payment_date',
		'created_at'           => 'payment_date',
		'payment_page_id'      => 'payment_page_id',
		'page_id'              => 'payment_page_id',
		'payment_page_title'   => 'payment_page_title',
		'page_title'           => 'payment_page_title',
		'payment_page_name'    => 'payment_page_title',
		'page_name'            => 'payment_page_title',
		'form_title'           => 'payment_page_title',
		'form_name'            => 'payment_page_title',
		'error_code'           => 'error_code',
		'error_description'    => 'error_description',
		'error_reason'         => 'error_reason',
		'error_source'         => 'error_source',
		'error_step'           => 'error_step',
		'failure_reason'       => 'error_description',
		'failure_description'  => 'error_description',
		'failure_code'         => 'error_code',
		'course'               => 'course',
		'batch'                => 'batch',
		'class'                => 'class',
	);

	return isset( $map[ $key ] ) ? $map[ $key ] : $key;
}

/**
 * Returns the known column keys for student import files.
 *
 * @return array
 */
function cmp_student_import_known_headers() {
	return array(
		'name',
		'email',
		'phone',
		'amount',
		'total_amount',
		'payment_id',
		'status',
		'payment_status',
		'payment_date',
		'payment_page_id',
		'payment_page_title',
		'error_code',
		'error_description',
		'course',
		'batch',
		'class',
	);
}

/**
 * Returns the default positional column order for student import files.
 *
 * @return array
 */
function cmp_student_import_default_headers() {
	return array( 'name', 'email', 'phone', 'amount', 'payment_id', 'status', 'payment_date', 'payment_page_id', 'payment_page_title' );
}

/**
 * Normalizes raw matrix row values from CSV or spreadsheet readers.
 *
 * @param array $values Raw values.
 * @return array
 */
function cmp_normalize_student_import_matrix_row( $values ) {
	$normalized = array();

	foreach ( (array) $values as $index => $value ) {
		$normalized[ (int) $index ] = is_scalar( $value ) ? trim( (string) $value ) : '';
	}

	ksort( $normalized );

	return array_values( $normalized );
}

/**
 * Determines whether the first row of an import looks like a header row.
 *
 * @param array $values Raw row values.
 * @return bool
 */
function cmp_student_import_looks_like_header_row( $values ) {
	$recognized = 0;
	$known      = cmp_student_import_known_headers();

	foreach ( (array) $values as $value ) {
		$key = cmp_student_import_header_key( $value );

		if ( in_array( $key, $known, true ) ) {
			++$recognized;
		}
	}

	return $recognized >= 2;
}

/**
 * Maps one matrix row into a row structure with numeric and named keys.
 *
 * @param array $values Row values.
 * @param array $headers Active headers.
 * @return array
 */
function cmp_map_student_import_matrix_row( $values, $headers ) {
	$row = array();

	foreach ( (array) $values as $index => $value ) {
		$row[ (int) $index ] = $value;
	}

	foreach ( (array) $headers as $index => $header_key ) {
		if ( '' === $header_key ) {
			continue;
		}

		$row[ $header_key ] = isset( $values[ $index ] ) ? $values[ $index ] : '';
	}

	return $row;
}

/**
 * Builds import rows from CSV/spreadsheet matrix data.
 *
 * @param array  $matrix Matrix data.
 * @param string $source Source type.
 * @return array
 */
function cmp_build_student_import_rows_from_matrix( $matrix, $source = 'csv' ) {
	$headers = array();
	$rows    = array();

	foreach ( (array) $matrix as $matrix_row ) {
		$values = cmp_normalize_student_import_matrix_row( $matrix_row );

		if ( ! isset( $values[0] ) ) {
			continue;
		}

		if ( empty( array_filter( $values, 'strlen' ) ) ) {
			continue;
		}

		if ( empty( $headers ) ) {
			if ( cmp_student_import_looks_like_header_row( $values ) ) {
				$headers = array_map( 'cmp_student_import_header_key', $values );
				continue;
			}

			$headers = cmp_student_import_default_headers();
		}

		$row = cmp_map_student_import_matrix_row( $values, $headers );

		if ( ! empty( $row ) ) {
			$rows[] = $row;
		}
	}

	return $rows;
}

/**
 * Loads PhpSpreadsheet autoloading when available.
 *
 * @return bool
 */
function cmp_maybe_load_phpspreadsheet_autoload() {
	if ( class_exists( '\PhpOffice\PhpSpreadsheet\IOFactory' ) ) {
		return true;
	}

	$candidates = array(
		CMP_PLUGIN_DIR . 'vendor/autoload.php',
		dirname( rtrim( CMP_PLUGIN_DIR, '/\\' ) ) . '/vendor/autoload.php',
		trailingslashit( WP_CONTENT_DIR ) . 'vendor/autoload.php',
		trailingslashit( ABSPATH ) . 'vendor/autoload.php',
	);

	foreach ( array_unique( $candidates ) as $candidate ) {
		if ( ! is_string( $candidate ) || '' === $candidate || ! file_exists( $candidate ) ) { // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_file_exists
			continue;
		}

		require_once $candidate;

		if ( class_exists( '\PhpOffice\PhpSpreadsheet\IOFactory' ) ) {
			return true;
		}
	}

	return class_exists( '\PhpOffice\PhpSpreadsheet\IOFactory' );
}

/**
 * Parses spreadsheet rows with PhpSpreadsheet when available.
 *
 * @param string $file_path Temporary file path.
 * @param string $file_type Spreadsheet type.
 * @return array|WP_Error
 */
function cmp_parse_student_import_spreadsheet( $file_path, $file_type ) {
	$file_type = strtolower( sanitize_key( $file_type ) );

	if ( ! cmp_maybe_load_phpspreadsheet_autoload() ) {
		return new WP_Error(
			'cmp_import_' . $file_type . '_unsupported',
			__( 'Spreadsheet import is not supported on this server right now. Please upload CSV instead.', 'class-manager-pro' )
		);
	}

	try {
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load( $file_path );
		$sheet_rows  = $spreadsheet->getSheet( 0 )->toArray( '', false, false, false );
	} catch ( Exception $exception ) {
		error_log( 'Student spreadsheet import failed: ' . $exception->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return new WP_Error(
			'cmp_import_' . $file_type . '_failed',
			sprintf(
				/* translators: %s: file type */
				__( 'The uploaded %s file could not be read.', 'class-manager-pro' ),
				strtoupper( $file_type )
			)
		);
	}

	return cmp_build_student_import_rows_from_matrix( $sheet_rows, $file_type );
}

/**
 * Converts an Excel column reference to a zero-based index.
 *
 * @param string $column_ref Excel column reference.
 * @return int
 */
function cmp_excel_column_reference_to_index( $column_ref ) {
	$column_ref = strtoupper( preg_replace( '/[^A-Z]/', '', (string) $column_ref ) );
	$length     = strlen( $column_ref );
	$index      = 0;

	for ( $i = 0; $i < $length; ++$i ) {
		$index = ( $index * 26 ) + ( ord( $column_ref[ $i ] ) - 64 );
	}

	return max( 0, $index - 1 );
}

/**
 * Parses CSV rows from an uploaded student import file.
 *
 * @param string $file_path Temporary file path.
 * @return array|WP_Error
 */
function cmp_parse_student_import_csv( $file_path ) {
	$handle = fopen( $file_path, 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen

	if ( ! $handle ) {
		return new WP_Error( 'cmp_import_file_open_failed', __( 'The uploaded file could not be opened.', 'class-manager-pro' ) );
	}

	$matrix = array();

	while ( false !== ( $values = fgetcsv( $handle ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fgetcsv
		if ( false !== $values ) {
			$matrix[] = $values;
		}
	}

	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

	return cmp_build_student_import_rows_from_matrix( $matrix, 'csv' );
}

/**
 * Parses XLSX rows from an uploaded student import file.
 *
 * @param string $file_path Temporary file path.
 * @return array|WP_Error
 */
function cmp_parse_student_import_xlsx( $file_path ) {
	return cmp_parse_student_import_spreadsheet( $file_path, 'xlsx' );
}

/**
 * Parses XLS rows from an uploaded student import file when a spreadsheet library is available.
 *
 * @param string $file_path Temporary file path.
 * @return array|WP_Error
 */
function cmp_parse_student_import_xls( $file_path ) {
	return cmp_parse_student_import_spreadsheet( $file_path, 'xls' );
}

/**
 * Reads rows from an uploaded student import file.
 *
 * @param array $file Uploaded file array.
 * @return array|WP_Error
 */
function cmp_read_student_import_rows( $file ) {
	$file_name = isset( $file['name'] ) ? sanitize_file_name( wp_unslash( $file['name'] ) ) : '';
	$tmp_name  = isset( $file['tmp_name'] ) ? (string) $file['tmp_name'] : '';
	$error     = isset( $file['error'] ) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
	$extension = strtolower( pathinfo( $file_name, PATHINFO_EXTENSION ) );

	if ( UPLOAD_ERR_OK !== $error || '' === $tmp_name || ! is_uploaded_file( $tmp_name ) ) {
		return new WP_Error( 'cmp_import_file_missing', __( 'Please upload a valid CSV, XLS, or XLSX file.', 'class-manager-pro' ) );
	}

	if ( ! in_array( $extension, array( 'csv', 'xls', 'xlsx' ), true ) ) {
		return new WP_Error( 'cmp_import_file_type', __( 'Only CSV, XLS, and XLSX files are allowed.', 'class-manager-pro' ) );
	}

	if ( 'csv' === $extension ) {
		return cmp_parse_student_import_csv( $tmp_name );
	}

	if ( 'xlsx' === $extension ) {
		return cmp_parse_student_import_xlsx( $tmp_name );
	}

	return cmp_parse_student_import_xls( $tmp_name );
}

/**
 * Cleans imported phone numbers into a predictable 10-digit format when possible.
 *
 * @param string $phone Raw phone number.
 * @return string
 */
function cmp_clean_import_phone_number( $phone ) {
	$digits = preg_replace( '/\D+/', '', sanitize_text_field( (string) $phone ) );

	if ( '' === $digits ) {
		return '';
	}

	if ( strlen( $digits ) > 10 ) {
		$digits = substr( $digits, -10 );
	}

	return $digits;
}

/**
 * Performs a simple Devanagari-to-Latin transliteration for imported names.
 *
 * @param string $text Raw text.
 * @return string
 */
function cmp_transliterate_import_name( $text ) {
	$text = trim( (string) $text );

	if ( '' === $text ) {
		return '';
	}

	if ( ! preg_match( '/[\x{0900}-\x{097F}]/u', $text ) ) {
		$ascii = function_exists( 'iconv' ) ? @iconv( 'UTF-8', 'ASCII//TRANSLIT//IGNORE', $text ) : ''; // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return '' !== trim( (string) $ascii ) ? trim( (string) $ascii ) : $text;
	}

	$independent_vowels = array(
		'अ' => 'a',
		'आ' => 'aa',
		'इ' => 'i',
		'ई' => 'ee',
		'उ' => 'u',
		'ऊ' => 'oo',
		'ए' => 'e',
		'ऐ' => 'ai',
		'ओ' => 'o',
		'औ' => 'au',
		'ऑ' => 'o',
		'ऍ' => 'e',
		'ऋ' => 'ri',
	);
	$consonants         = array(
		'क' => 'k',
		'ख' => 'kh',
		'ग' => 'g',
		'घ' => 'gh',
		'ङ' => 'ng',
		'च' => 'ch',
		'छ' => 'chh',
		'ज' => 'j',
		'झ' => 'jh',
		'ञ' => 'ny',
		'ट' => 't',
		'ठ' => 'th',
		'ड' => 'd',
		'ढ' => 'dh',
		'ण' => 'n',
		'त' => 't',
		'थ' => 'th',
		'द' => 'd',
		'ध' => 'dh',
		'न' => 'n',
		'प' => 'p',
		'फ' => 'ph',
		'ब' => 'b',
		'भ' => 'bh',
		'म' => 'm',
		'य' => 'y',
		'र' => 'r',
		'ल' => 'l',
		'व' => 'v',
		'श' => 'sh',
		'ष' => 'sh',
		'स' => 's',
		'ह' => 'h',
		'ळ' => 'l',
		'क्ष' => 'ksh',
		'ज्ञ' => 'gya',
	);
	$matras             = array(
		'ा' => 'a',
		'ि' => 'i',
		'ी' => 'i',
		'ु' => 'u',
		'ू' => 'u',
		'े' => 'e',
		'ै' => 'ai',
		'ो' => 'o',
		'ौ' => 'au',
		'ृ' => 'ri',
		'ॅ' => 'e',
		'ॉ' => 'o',
	);
	$marks              = array(
		'ं' => 'm',
		'ँ' => 'n',
		'ः' => 'h',
	);
	$chars              = preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY );
	$output             = '';

	foreach ( $chars as $char ) {
		if ( isset( $independent_vowels[ $char ] ) ) {
			$output .= $independent_vowels[ $char ];
			continue;
		}

		if ( isset( $consonants[ $char ] ) ) {
			$output .= $consonants[ $char ] . 'a';
			continue;
		}

		if ( isset( $matras[ $char ] ) ) {
			if ( 'a' === substr( $output, -1 ) ) {
				$output = substr( $output, 0, -1 );
			}

			$output .= $matras[ $char ];
			continue;
		}

		if ( '्' === $char ) {
			if ( 'a' === substr( $output, -1 ) ) {
				$output = substr( $output, 0, -1 );
			}
			continue;
		}

		if ( isset( $marks[ $char ] ) ) {
			$output .= $marks[ $char ];
			continue;
		}

		if ( preg_match( '/\s/u', $char ) ) {
			$output = rtrim( $output, 'a' ) . ' ';
			continue;
		}

		$output .= $char;
	}

	$output = preg_replace( '/\ba\b/i', '', $output );
	$output = preg_replace( '/\s+/', ' ', trim( (string) $output ) );
	$output = preg_replace( '/([aeiou])\1+/', '$1', $output );

	return '' !== $output ? ucwords( strtolower( $output ) ) : sanitize_text_field( $text );
}

/**
 * Normalizes an imported student name.
 *
 * @param string $name Raw name.
 * @return string
 */
function cmp_prepare_import_student_name( $name ) {
	$name = trim( sanitize_text_field( (string) $name ) );

	if ( '' === $name ) {
		return '';
	}

	$transliterated = cmp_transliterate_import_name( $name );

	return '' !== $transliterated ? $transliterated : $name;
}

/**
 * Parses an imported payment date into a Unix timestamp.
 *
 * @param string $value Raw date value.
 * @return int
 */
function cmp_parse_import_payment_timestamp( $value ) {
	$value = trim( sanitize_text_field( (string) $value ) );

	if ( '' === $value ) {
		return 0;
	}

	if ( is_numeric( $value ) ) {
		$timestamp = (int) $value;

		return $timestamp > 1000000000 ? $timestamp : 0;
	}

	$date = DateTime::createFromFormat( 'd/m/Y H:i:s', $value, wp_timezone() );

	if ( $date instanceof DateTime ) {
		return (int) $date->getTimestamp();
	}

	$timestamp = strtotime( $value );

	return $timestamp ? (int) $timestamp : 0;
}

/**
 * Returns the first populated import row value from named keys or fallback indexes.
 *
 * @param array $row Row data.
 * @param array $keys Named keys.
 * @param array $indexes Numeric fallback indexes.
 * @return string
 */
function cmp_get_student_import_row_value( $row, $keys, $indexes = array() ) {
	foreach ( (array) $keys as $key ) {
		if ( isset( $row[ $key ] ) && is_scalar( $row[ $key ] ) && '' !== trim( (string) $row[ $key ] ) ) {
			return trim( (string) $row[ $key ] );
		}
	}

	foreach ( (array) $indexes as $index ) {
		if ( isset( $row[ $index ] ) && is_scalar( $row[ $index ] ) && '' !== trim( (string) $row[ $index ] ) ) {
			return trim( (string) $row[ $index ] );
		}
	}

	return '';
}

/**
 * Normalizes an imported row status for student and payment handling.
 *
 * @param string $status Raw status.
 * @param string $payment_id Payment ID.
 * @param float  $amount Amount.
 * @return string
 */
function cmp_normalize_student_import_status( $status, $payment_id = '', $amount = 0, $error_code = '', $error_desc = '' ) {
	$status             = strtolower( trim( sanitize_text_field( (string) $status ) ) );
	$error_code         = strtolower( trim( sanitize_text_field( (string) $error_code ) ) );
	$error_desc         = strtolower( trim( sanitize_text_field( (string) $error_desc ) ) );

	// Definite failed/abandoned statuses from Razorpay, gateways, and reports
	$failed_statuses    = array(
		'failed', 'fail', 'error', 'cancelled', 'canceled', 'declined', 'refunded', 'refund',
		'created', 'attempted', 'user_dropped', 'bounced', 'expired', 'rejected', 'failure',
		'unsuccessful', 'unpaid', 'incomplete', 'timeout', 'void', 'tx_failed', 'bad_request',
		'aborted', 'not_paid'
	);

	// Definite captured / successful payment statuses
	$captured_statuses  = array( 'captured', 'paid', 'success', 'successful', 'completed', 'complete' );

	$has_payment_record = '' !== trim( (string) $payment_id ) || (float) $amount > 0;

	// 1. If error code/description exists and is not null/empty, payment definitely failed!
	if ( ( '' !== $error_code && 'null' !== $error_code ) || ( '' !== $error_desc && 'null' !== $error_desc ) ) {
		return 'failed';
	}

	// 2. Check failed statuses
	if ( in_array( $status, $failed_statuses, true ) ) {
		return 'failed';
	}

	// 3. Check captured statuses
	if ( in_array( $status, $captured_statuses, true ) ) {
		return 'captured';
	}

	// 4. If no payment identifier or amount, treat as pure student row
	if ( ! $has_payment_record ) {
		return 'student';
	}

	// 5. If it has a payment ID or amount:
	// If status was completely empty in the file (no status column), fallback to captured
	if ( '' === $status ) {
		return 'captured';
	}

	// If status was present and NOT captured (e.g. pending, unconfirmed, unknown), treat as failed/unpaid lead
	return 'failed';
}

/**
 * Maps one imported row into the fields needed by student/payment import.
 *
 * @param array $row Raw row values.
 * @return array
 */
function cmp_map_student_import_row( $row ) {
	$name       = cmp_prepare_import_student_name( cmp_get_student_import_row_value( $row, array( 'name', 'student_name', 'customer_name', 'contact_name', 'payer_name' ), array( 0 ) ) );
	$email      = sanitize_email( cmp_get_student_import_row_value( $row, array( 'email', 'student_email', 'customer_email', 'email_id' ), array( 1 ) ) );
	$phone      = cmp_clean_import_phone_number( cmp_get_student_import_row_value( $row, array( 'phone', 'contact', 'mobile', 'student_phone', 'student_mobile', 'contact_number' ), array( 2 ) ) );
	$amount     = cmp_money_value( cmp_get_student_import_row_value( $row, array( 'amount', 'total_payment_amount', 'item_payment_amount', 'item_amount', 'amount_paid' ), array( 3 ) ) );
	$payment_id = sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'payment_id', 'transaction_id', 'id' ), array( 4 ) ) );
	$error_code = sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'error_code', 'error_reason', 'failure_code' ), array() ) );
	$error_desc = sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'error_description', 'failure_reason', 'error_step', 'error_source' ), array() ) );
	$status_raw = cmp_get_student_import_row_value( $row, array( 'status', 'payment_status', 'payment_state', 'transaction_status', 'state', 'order_status' ), array( 5 ) );
	$status     = cmp_normalize_student_import_status(
		$status_raw,
		$payment_id,
		$amount,
		$error_code,
		$error_desc
	);
	$city_raw   = sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'city', 'student_city', 'address_city', 'town', 'district', 'location', 'शहर', 'गाव', 'गाव/शहर', 'गाव / शहर' ), array() ) );
	$city       = ( is_numeric( $city_raw ) || preg_match( '/^0+(\.0+)?$/', $city_raw ) ) ? '' : $city_raw;
	$lead_source = sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'lead_source', 'source', 'referral_source', 'lead' ), array( 10 ) ) );

	if ( '' === $name ) {
		if ( '' !== $email ) {
			$email_parts = explode( '@', $email );
			$name        = sanitize_text_field( isset( $email_parts[0] ) ? $email_parts[0] : $email );
		} else {
			$name = $phone;
		}
	}

	return array(
		'name'               => $name,
		'email'              => $email,
		'phone'              => $phone,
		'amount'             => $amount,
		'payment_id'         => $payment_id,
		'status'             => $status,
		'error_code'         => $error_code,
		'error_description'  => $error_desc,
		'payment_timestamp'  => cmp_parse_import_payment_timestamp( cmp_get_student_import_row_value( $row, array( 'payment_date', 'date', 'created_at' ), array( 6 ) ) ),
		'payment_page_id'    => sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'payment_page_id', 'page_id' ), array( 7 ) ) ),
		'payment_page_title' => sanitize_text_field( cmp_get_student_import_row_value( $row, array( 'payment_page_title', 'page_title', 'payment_page_name', 'page_name', 'form_title', 'form_name' ), array( 8 ) ) ),
		'city'               => $city,
		'city_original'      => $city,
		'lead_source'        => $lead_source,
	);
}

/**
 * Builds a payment-like entity array from an imported row.
 *
 * @param array  $mapped_row Clean mapped row.
 * @param object $batch Batch row.
 * @return array
 */
function cmp_build_student_import_payment_entity( $mapped_row, $batch ) {
	$amount     = (float) $mapped_row['amount'];
	$payment_id = '' !== trim( (string) $mapped_row['payment_id'] )
		? sanitize_text_field( $mapped_row['payment_id'] )
		: 'cmpimp_' . substr(
			md5(
				wp_json_encode(
					array(
						'batch_id'    => (int) $batch->id,
						'name'        => $mapped_row['name'],
						'email'       => $mapped_row['email'],
						'phone'       => $mapped_row['phone'],
						'amount'      => $mapped_row['amount'],
						'date'        => $mapped_row['payment_timestamp'],
						'payment_ref' => $mapped_row['payment_page_id'],
						'page_title'  => $mapped_row['payment_page_title'],
					)
				)
			),
			0,
			24
		);

	if ( $amount <= 0 ) {
		$amount = cmp_get_batch_effective_fee( $batch );
	}

	return array(
		'id'         => $payment_id,
		'status'     => 'captured',
		'amount'     => (int) round( $amount * 100 ),
		'created_at' => ! empty( $mapped_row['payment_timestamp'] ) ? (int) $mapped_row['payment_timestamp'] : time(),
		'name'       => $mapped_row['name'],
		'email'      => $mapped_row['email'],
		'contact'    => $mapped_row['phone'],
		'description'=> ! empty( $mapped_row['payment_page_title'] ) ? $mapped_row['payment_page_title'] : ( ! empty( $mapped_row['payment_page_id'] ) ? $mapped_row['payment_page_id'] : $batch->batch_name ),
		'notes'      => array(
			'name'               => $mapped_row['name'],
			'email'              => $mapped_row['email'],
			'phone'              => $mapped_row['phone'],
			'total_fee'          => $amount,
			'payment_page_id'    => $mapped_row['payment_page_id'],
			'payment_page_title' => $mapped_row['payment_page_title'],
			'batch_name'         => $batch->batch_name,
			'class_id'           => (int) $batch->class_id,
		),
	);
}

/**
 * Creates or updates a student record inside the selected batch.
 *
 * @param array  $student_data Student data.
 * @param object $batch Batch context.
 * @return int|WP_Error
 */
function cmp_upsert_import_student_to_batch( $student_data, $batch ) {
	$batch = $batch ? cmp_get_batch( (int) $batch->id ) : null;
	$class = $batch ? cmp_get_class( (int) $batch->class_id ) : null;
	$name  = cmp_prepare_import_student_name( cmp_field( $student_data, 'name' ) );
	$email = sanitize_email( cmp_field( $student_data, 'email' ) );
	$phone = cmp_clean_import_phone_number( cmp_field( $student_data, 'phone' ) );
	$notes = sanitize_textarea_field( cmp_field( $student_data, 'notes' ) );
	$city_raw = sanitize_text_field( cmp_field( $student_data, 'city_original', cmp_field( $student_data, 'city', '' ) ) );
	$city_data = cmp_normalize_city_name( $city_raw );
	$lead_source = cmp_normalize_lead_source_name( cmp_field( $student_data, 'lead_source', 'Other' ) );

	if ( ! $batch || ! $class ) {
		return new WP_Error( 'cmp_import_batch_invalid', __( 'A valid batch is required for student import.', 'class-manager-pro' ) );
	}

	if ( ! cmp_registration_email_is_valid( $email ) ) {
		return new WP_Error( 'cmp_import_student_email_required', __( 'A valid email address is required for each imported registration.', 'class-manager-pro' ) );
	}

	if ( '' === $name ) {
		$email_parts = explode( '@', $email );
		$name        = sanitize_text_field( isset( $email_parts[0] ) && '' !== $email_parts[0] ? $email_parts[0] : ( $phone ? $phone : $email ) );
	}

	$default_fee = cmp_money_value( cmp_field( $student_data, 'total_fee', 0 ) );

	if ( $default_fee <= 0 ) {
		$default_fee = cmp_get_batch_effective_fee( $batch );
	}

	if ( $default_fee <= 0 ) {
		$default_fee = $class ? (float) $class->total_fee : 0;
	}

	$student_id = cmp_process_batch_registration(
		$batch,
		array(
			'name'  => $name,
			'phone' => $phone,
			'email' => $email,
			'city_original' => $city_data['original'],
			'city'          => $city_data['normalized'],
			'lead_source'   => $lead_source,
			'notes' => cmp_append_note( $notes, __( 'Imported from student file.', 'class-manager-pro' ) ),
		),
		array(
			'registration_method' => 'csv_import',
			'registration_source' => 'csv_import',
			'total_fee'           => $default_fee,
			'send_notifications'  => true,
			'notes_prefix'        => __( 'Imported from student file.', 'class-manager-pro' ),
		)
	);

	if ( ! is_wp_error( $student_id ) ) {
		cmp_store_recent_intake_match( $phone, $email, (int) $student_id, (int) $batch->id );
	}

	return $student_id;
}

/**
 * Creates or updates a student record without forcing batch assignment.
 *
 * @param array       $student_data Student data.
 * @param object|null $batch Optional batch context.
 * @param bool        $sync_wordpress_user Whether to sync the linked WordPress user.
 * @return int|WP_Error
 */
function cmp_upsert_unassigned_import_student( $student_data, $batch = null, $sync_wordpress_user = true ) {
	global $wpdb;

	$name     = cmp_prepare_import_student_name( cmp_field( $student_data, 'name' ) );
	$email    = sanitize_email( cmp_field( $student_data, 'email' ) );
	$phone    = cmp_clean_import_phone_number( cmp_field( $student_data, 'phone' ) );
	$class_id = absint( cmp_field( $student_data, 'class_id', 0 ) );
	$status   = cmp_clean_enum( cmp_field( $student_data, 'status', 'active' ), cmp_student_statuses(), 'active' );
	$notes    = sanitize_textarea_field( cmp_field( $student_data, 'notes' ) );

	if ( '' === $name ) {
		$email_parts = explode( '@', $email );
		$name        = sanitize_text_field( isset( $email_parts[0] ) && '' !== $email_parts[0] ? $email_parts[0] : ( $phone ? $phone : $email ) );
	}

	if ( '' === $name || ( '' === $phone && '' === $email ) || ! cmp_get_class( $class_id ) ) {
		return new WP_Error( 'cmp_import_student_invalid', __( 'Each imported student needs a valid name, class, and at least one contact detail.', 'class-manager-pro' ) );
	}

	$default_fee = cmp_money_value( cmp_field( $student_data, 'total_fee', 0 ) );

	if ( $default_fee <= 0 ) {
		$default_fee = $batch ? cmp_get_batch_effective_fee( $batch ) : 0;
	}

	if ( $default_fee <= 0 ) {
		$class = cmp_get_class( $class_id );
		$default_fee = $class ? (float) $class->total_fee : 0;
	}

	$existing = cmp_find_unassigned_student_by_contact( $class_id, $phone, $email );

	if ( $existing ) {
		$result = $wpdb->update(
			cmp_table( 'students' ),
			array(
				'name'      => $name,
				'phone'     => $phone,
				'email'     => $email,
				'class_id'  => (int) $existing->class_id ? (int) $existing->class_id : $class_id,
				'batch_id'  => (int) $existing->batch_id,
				'total_fee' => (float) $existing->total_fee > 0 ? (float) $existing->total_fee : $default_fee,
				'status'    => $existing->status ? $existing->status : $status,
				'notes'     => cmp_append_note( $existing->notes, $notes ),
			),
			array( 'id' => (int) $existing->id ),
			array( '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s' ),
			array( '%d' )
		);

		if ( false === $result ) {
			return new WP_Error( 'cmp_import_student_update_failed', __( 'An imported student could not be updated.', 'class-manager-pro' ) );
		}

		if ( $sync_wordpress_user ) {
			cmp_sync_student_wordpress_user( (int) $existing->id );
		}

		return (int) $existing->id;
	}

	$result = $wpdb->insert(
		cmp_table( 'students' ),
		array(
			'unique_id'  => cmp_generate_student_unique_id(),
			'name'       => $name,
			'phone'      => $phone,
			'email'      => $email,
			'class_id'   => $class_id,
			'batch_id'   => 0,
			'total_fee'  => 0,
			'paid_fee'   => 0,
			'status'     => $status,
			'notes'      => $notes,
			'created_at' => cmp_current_datetime(),
		),
		array( '%s', '%s', '%s', '%s', '%d', '%d', '%f', '%f', '%s', '%s', '%s' )
	);

	if ( false === $result ) {
		return new WP_Error( 'cmp_import_student_insert_failed', __( 'An imported student could not be saved.', 'class-manager-pro' ) );
	}

	$student_id = (int) $wpdb->insert_id;

	cmp_log_activity(
		array(
			'student_id' => $student_id,
			'class_id'   => $class_id,
			'action'     => 'student_created',
			'message'    => sprintf(
				/* translators: %s: student name */
				__( 'Student "%s" imported without batch assignment.', 'class-manager-pro' ),
				$name
			),
		)
	);
	cmp_log_admin_action(
		'add_student',
		'student',
		$student_id,
		sprintf(
			/* translators: %s: student name */
			__( 'Student "%s" imported without batch assignment.', 'class-manager-pro' ),
			$name
		)
	);
	if ( $sync_wordpress_user ) {
		cmp_sync_student_wordpress_user( $student_id );
	}

	return $student_id;
}

/**
 * Imports one student/payment row from an uploaded file.
 *
 * @param array  $row Raw row.
 * @param int    $class_id Selected class ID.
 * @param int    $batch_id Selected batch ID.
 * @param object $batch Selected batch row.
 * @return array
 */
function cmp_import_student_file_row( $row, $class_id, $batch_id, $batch ) {
	$class_id   = absint( $class_id );
	$batch_id   = absint( $batch_id );
	$mapped_row = cmp_map_student_import_row( $row );

	if ( '' === $mapped_row['name'] && '' === $mapped_row['email'] && '' === $mapped_row['phone'] && '' === $mapped_row['payment_id'] ) {
		return array( 'status' => 'skipped' );
	}

	// 1. Mandatory Page ID match: If batch has a configured Razorpay Page ID and row specifies one, they must match!
	$batch_page_id = ! empty( $batch->razorpay_page_id ) ? trim( (string) $batch->razorpay_page_id ) : ( ! empty( $batch->razorpay_link ) ? trim( (string) $batch->razorpay_link ) : '' );
	if ( '' !== $batch_page_id && ! empty( $mapped_row['payment_page_id'] ) ) {
		$row_page_id = trim( (string) $mapped_row['payment_page_id'] );
		if ( strcasecmp( $batch_page_id, $row_page_id ) !== 0 && false === stripos( $row_page_id, $batch_page_id ) && false === stripos( $batch_page_id, $row_page_id ) ) {
			return array(
				'status'  => 'skipped',
				'message' => sprintf( __( 'Payment page ID (%1$s) does not match batch Razorpay Page ID (%2$s).', 'class-manager-pro' ), $row_page_id, $batch_page_id ),
			);
		}
	}

	// 2. Mandatory Fee match: If batch fee is configured, payment amount must match
	$effective_batch_fee = (float) cmp_get_batch_effective_fee( $batch );
	if ( $effective_batch_fee > 0 && (float) $mapped_row['amount'] > 0 && abs( $effective_batch_fee - (float) $mapped_row['amount'] ) >= 0.01 ) {
		return array(
			'status'  => 'skipped',
			'message' => sprintf( __( 'Payment amount (%.2f) does not match batch fee (%.2f).', 'class-manager-pro' ), (float) $mapped_row['amount'], $effective_batch_fee ),
		);
	}

	if ( 'captured' !== $mapped_row['status'] && ! cmp_registration_email_is_valid( $mapped_row['email'] ) && '' === $mapped_row['phone'] ) {
		return array(
			'status'  => 'skipped',
			'message' => __( 'Row skipped because valid contact details are missing.', 'class-manager-pro' ),
		);
	}

	// 3. CAPTURED payments: Import into batch and record payment (explicit per-batch CSV can reclaim misplaced payments).
	if ( 'captured' === $mapped_row['status'] ) {
		$result = cmp_import_razorpay_payment_into_batch( cmp_build_student_import_payment_entity( $mapped_row, $batch ), $batch, true );

		if ( isset( $result['status'] ) && 'error' === $result['status'] && ! empty( $result['message'] ) && false !== stripos( $result['message'], 'intake limit' ) ) {
			return array(
				'status'  => 'skipped',
				'message' => $result['message'],
			);
		}

		if ( isset( $result['status'] ) && 'error' === $result['status'] ) {
			return array(
				'status'  => 'failed',
				'message' => isset( $result['message'] ) ? $result['message'] : __( 'Import failed for one row.', 'class-manager-pro' ),
			);
		}

		return $result;
	}

	// 4. FAILED payments: Capture to Interested Students as leads, NEVER into batch
	if ( 'failed' === $mapped_row['status'] ) {
		$failure_note = ! empty( $mapped_row['error_description'] ) ? $mapped_row['error_description'] : ( ! empty( $mapped_row['error_code'] ) ? $mapped_row['error_code'] : __( 'Failed payment imported from CSV captured as interested student.', 'class-manager-pro' ) );
		$lead_id = cmp_record_failed_payment_interest(
			array(
				'name'           => $mapped_row['name'],
				'phone'          => $mapped_row['phone'],
				'email'          => $mapped_row['email'],
				'city_original'  => $mapped_row['city_original'],
				'city'           => $mapped_row['city'],
				'lead_source'    => cmp_normalize_lead_source_name( $mapped_row['lead_source'] ),
				'class_id'       => $class_id,
				'batch_id'       => $batch_id,
				'payment_status' => 'failed',
				'payment_source' => 'razorpay_csv',
				'attempt_amount' => $mapped_row['amount'],
				'transaction_id' => $mapped_row['payment_id'],
				'notes'          => $failure_note,
				'payment_meta'   => $mapped_row,
			)
		);

		if ( is_wp_error( $lead_id ) ) {
			return array(
				'status'  => 'failed',
				'message' => $lead_id->get_error_message(),
			);
		}

		return array(
			'status'                => 'interested',
			'interested_student_id' => (int) $lead_id,
		);
	}

	// 5. If this row has a payment ID or amount but was NOT captured, NEVER enroll into batch:
	// Route to interested leads so admin can follow up!
	if ( '' !== $mapped_row['payment_id'] || (float) $mapped_row['amount'] > 0 ) {
		$lead_id = cmp_record_failed_payment_interest(
			array(
				'name'           => $mapped_row['name'],
				'phone'          => $mapped_row['phone'],
				'email'          => $mapped_row['email'],
				'city_original'  => $mapped_row['city_original'],
				'city'           => $mapped_row['city'],
				'lead_source'    => cmp_normalize_lead_source_name( $mapped_row['lead_source'] ),
				'class_id'       => $class_id,
				'batch_id'       => $batch_id,
				'payment_status' => 'unpaid',
				'payment_source' => 'razorpay_csv',
				'attempt_amount' => $mapped_row['amount'],
				'transaction_id' => $mapped_row['payment_id'],
				'notes'          => __( 'Unconfirmed / unpaid payment import captured as interested student.', 'class-manager-pro' ),
				'payment_meta'   => $mapped_row,
			)
		);

		return array(
			'status'                => 'interested',
			'interested_student_id' => is_wp_error( $lead_id ) ? 0 : (int) $lead_id,
		);
	}

	// 6. Only pure student roster rows (no payment_id or payment data) can be imported directly:
	$notes = __( 'Imported from student file and assigned to the selected batch.', 'class-manager-pro' );

	$student_id = cmp_upsert_import_student_to_batch(
		array(
			'name'      => $mapped_row['name'],
			'phone'     => $mapped_row['phone'],
			'email'     => $mapped_row['email'],
			'city_original' => $mapped_row['city_original'],
			'city'      => $mapped_row['city'],
			'lead_source' => $mapped_row['lead_source'],
			'class_id'  => $class_id,
			'batch_id'  => $batch_id,
			'total_fee' => cmp_get_batch_effective_fee( $batch ),
			'status'    => 'active',
			'notes'     => $notes,
		),
		$batch
	);

	if ( is_wp_error( $student_id ) ) {
		return array(
			'status'  => 'failed',
			'message' => $student_id->get_error_message(),
		);
	}

	return array(
		'status'     => 'imported',
		'student_id' => (int) $student_id,
	);
}

/**
 * Applies safer execution limits for student import processing.
 *
 * @return void
 */
function cmp_apply_student_import_execution_limits() {
	if ( function_exists( 'ignore_user_abort' ) ) {
		ignore_user_abort( true );
	}

	if ( function_exists( 'wp_raise_memory_limit' ) ) {
		wp_raise_memory_limit( 'admin' );
	}

	if ( function_exists( 'ini_set' ) ) {
		@ini_set( 'memory_limit', '256M' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}
}

/**
 * Builds the final student import summary message.
 *
 * @param array  $summary Import summary.
 * @param string $first_error First error message.
 * @return string
 */
function cmp_get_student_import_summary_message( $summary, $first_error = '' ) {
	$message = sprintf(
		/* translators: 1: imported count 2: skipped count */
		__( 'Imported: %1$d students. Skipped: %2$d students.', 'class-manager-pro' ),
		isset( $summary['imported'] ) ? (int) $summary['imported'] : 0,
		isset( $summary['skipped'] ) ? (int) $summary['skipped'] : 0
	);

	if ( ! empty( $summary['duplicate'] ) ) {
		$message .= ' ' . sprintf(
			/* translators: %d: duplicate count */
			__( 'Duplicate payments skipped: %d.', 'class-manager-pro' ),
			(int) $summary['duplicate']
		);
	}

	if ( ! empty( $summary['interested'] ) ) {
		$message .= ' ' . sprintf(
			/* translators: %d: interested student count */
			__( 'Interested students captured from failed payments: %d.', 'class-manager-pro' ),
			(int) $summary['interested']
		);
	}

	if ( ! empty( $summary['failed'] ) ) {
		$message .= ' ' . sprintf(
			/* translators: %d: failed count */
			__( 'Failed: %d students.', 'class-manager-pro' ),
			(int) $summary['failed']
		);
	}

	if ( '' !== $first_error && ! empty( $summary['failed'] ) ) {
		$message .= ' ' . sanitize_text_field( $first_error );
	}

	return $message;
}

/**
 * Returns the student import chunk size.
 *
 * @return int
 */
function cmp_get_student_import_chunk_size() {
	return max( 1, absint( apply_filters( 'cmp_student_import_chunk_size', 100 ) ) );
}

/**
 * Builds the transient key for a student import session.
 *
 * @param string $session_id Session ID.
 * @return string
 */
function cmp_get_student_import_session_key( $session_id ) {
	return 'cmp_student_import_' . sanitize_key( $session_id );
}

/**
 * Returns the upload directory used for student import session files.
 *
 * @return string
 */
function cmp_get_student_import_session_dir() {
	$upload_dir = wp_upload_dir();

	if ( empty( $upload_dir['basedir'] ) ) {
		return '';
	}

	$directory = trailingslashit( $upload_dir['basedir'] ) . 'cmp-import-sessions';

	if ( ! is_dir( $directory ) ) {
		wp_mkdir_p( $directory );
	}

	return is_dir( $directory ) ? $directory : '';
}

/**
 * Returns the JSON storage file for one student import session.
 *
 * @param string $session_id Session ID.
 * @return string
 */
function cmp_get_student_import_session_rows_file( $session_id ) {
	$session_id = sanitize_key( $session_id );
	$directory  = cmp_get_student_import_session_dir();

	if ( '' === $session_id || '' === $directory ) {
		return '';
	}

	return trailingslashit( $directory ) . $session_id . '.json';
}

/**
 * Stores parsed import rows for one session outside the transient payload.
 *
 * @param string $session_id Session ID.
 * @param array  $rows Parsed rows.
 * @return string|WP_Error
 */
function cmp_store_student_import_session_rows( $session_id, $rows ) {
	$file_path = cmp_get_student_import_session_rows_file( $session_id );
	$json      = wp_json_encode( array_values( is_array( $rows ) ? $rows : array() ) );

	if ( '' === $file_path || false === $json ) {
		return new WP_Error( 'cmp_import_session_storage_unavailable', __( 'The import session could not be prepared.', 'class-manager-pro' ) );
	}

	$result = file_put_contents( $file_path, $json, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

	if ( false === $result ) {
		return new WP_Error( 'cmp_import_session_storage_unavailable', __( 'The import session could not be stored.', 'class-manager-pro' ) );
	}

	return $file_path;
}

/**
 * Loads parsed import rows for a session from file storage when available.
 *
 * @param array $session Session payload.
 * @return array
 */
function cmp_get_student_import_session_rows( $session ) {
	$file_path = isset( $session['rows_file'] ) ? (string) $session['rows_file'] : '';

	if ( '' !== $file_path && is_readable( $file_path ) ) {
		$contents = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$rows     = json_decode( (string) $contents, true );

		if ( is_array( $rows ) ) {
			return array_values( $rows );
		}
	}

	return isset( $session['rows'] ) && is_array( $session['rows'] ) ? array_values( $session['rows'] ) : array();
}

/**
 * Deletes stored session files for one import session.
 *
 * @param array $session Session payload.
 * @return void
 */
function cmp_delete_student_import_session_rows( $session ) {
	$file_path = isset( $session['rows_file'] ) ? (string) $session['rows_file'] : '';

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return;
	}

	unlink( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
}

/**
 * Clears one import session and its stored row file.
 *
 * @param string $session_id Session ID.
 * @param array  $session Session payload.
 * @return void
 */
function cmp_clear_student_import_session( $session_id, $session = array() ) {
	delete_transient( cmp_get_student_import_session_key( $session_id ) );
	cmp_delete_student_import_session_rows( $session );
}

/**
 * Creates a resumable student import session.
 *
 * @param array $rows Parsed rows.
 * @param int   $class_id Class ID.
 * @param int   $batch_id Batch ID.
 * @return array|WP_Error
 */
function cmp_create_student_import_session( $rows, $class_id, $batch_id ) {
	$class_id = absint( $class_id );
	$batch_id = absint( $batch_id );
	$class    = cmp_get_class( $class_id );
	$batch    = cmp_get_batch( $batch_id );

	if ( ! $class || ! $batch || (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_import_batch_invalid', __( 'Choose a valid class and batch before importing students.', 'class-manager-pro' ) );
	}

	$rows = is_array( $rows ) ? array_values( $rows ) : array();

	if ( empty( $rows ) ) {
		return new WP_Error( 'cmp_import_rows_missing', __( 'No student rows were found in the uploaded file.', 'class-manager-pro' ) );
	}

	$session_id = sanitize_key( wp_generate_password( 20, false, false ) );
	$session    = array(
		'class_id'    => $class_id,
		'batch_id'    => $batch_id,
		'rows'        => array(),
		'rows_file'   => '',
		'offset'      => 0,
		'total_rows'  => count( $rows ),
		'first_error' => '',
		'summary'     => array(
			'imported'  => 0,
			'duplicate' => 0,
			'skipped'   => 0,
			'interested' => 0,
			'failed'    => 0,
		),
		'started_at'  => time(),
	);

	$rows_file = cmp_store_student_import_session_rows( $session_id, $rows );

	if ( is_wp_error( $rows_file ) ) {
		$session['rows'] = $rows;
	} else {
		$session['rows_file'] = $rows_file;
	}

	set_transient( cmp_get_student_import_session_key( $session_id ), $session, HOUR_IN_SECONDS * 4 );

	return array(
		'session_id' => $session_id,
		'session'    => $session,
	);
}

/**
 * Returns normalized progress information for a student import session.
 *
 * @param array $session Session payload.
 * @return array
 */
function cmp_get_student_import_progress( $session ) {
	$processed  = isset( $session['offset'] ) ? (int) $session['offset'] : 0;
	$total      = isset( $session['total_rows'] ) ? (int) $session['total_rows'] : 0;
	$percentage = $total > 0 ? min( 100, (int) round( ( $processed / $total ) * 100 ) ) : 100;

	return array(
		'processed'  => $processed,
		'total'      => $total,
		'percentage' => $percentage,
	);
}

/**
 * Processes the next chunk of a resumable student import session.
 *
 * @param string $session_id Session ID.
 * @param int    $chunk_size Chunk size.
 * @return array|WP_Error
 */
function cmp_process_student_import_session_chunk( $session_id, $chunk_size = 0 ) {
	$session_id = sanitize_key( $session_id );
	$session    = get_transient( cmp_get_student_import_session_key( $session_id ) );
	$chunk_size = $chunk_size ? absint( $chunk_size ) : cmp_get_student_import_chunk_size();

	if ( empty( $session ) || ! is_array( $session ) ) {
		return new WP_Error( 'cmp_import_session_missing', __( 'The import session expired. Please upload the file again.', 'class-manager-pro' ) );
	}

	cmp_apply_student_import_execution_limits();

	$class_id = isset( $session['class_id'] ) ? absint( $session['class_id'] ) : 0;
	$batch_id = isset( $session['batch_id'] ) ? absint( $session['batch_id'] ) : 0;
	$batch    = cmp_get_batch( $batch_id );
	$total    = isset( $session['total_rows'] ) ? (int) $session['total_rows'] : 0;
	$rows     = cmp_get_student_import_session_rows( $session );

	if ( ! $class_id || ! $batch || (int) $batch->class_id !== $class_id ) {
		cmp_clear_student_import_session( $session_id, $session );
		return new WP_Error( 'cmp_import_batch_invalid', __( 'The selected class or batch is no longer available for import.', 'class-manager-pro' ) );
	}

	if ( $total <= 0 || empty( $rows ) ) {
		cmp_clear_student_import_session( $session_id, $session );
		return new WP_Error( 'cmp_import_rows_missing', __( 'No student rows were found in the import session.', 'class-manager-pro' ) );
	}

	$offset  = isset( $session['offset'] ) ? max( 0, absint( $session['offset'] ) ) : 0;
	$summary = isset( $session['summary'] ) && is_array( $session['summary'] ) ? $session['summary'] : array(
		'imported'  => 0,
		'duplicate' => 0,
		'skipped'   => 0,
		'interested' => 0,
		'failed'    => 0,
	);

	for ( $processed = 0; $processed < $chunk_size && $offset < $total; ++$processed, ++$offset ) {
		$result = cmp_import_student_file_row( $rows[ $offset ], $class_id, $batch_id, $batch );
		$status = isset( $result['status'] ) ? $result['status'] : 'failed';

		if ( isset( $summary[ $status ] ) ) {
			++$summary[ $status ];
		} else {
			++$summary['failed'];
		}

		if ( 'failed' === $status && empty( $session['first_error'] ) && ! empty( $result['message'] ) ) {
			$session['first_error'] = sanitize_text_field( $result['message'] );
		}
	}

	$session['offset']  = $offset;
	$session['summary'] = $summary;
	$progress           = cmp_get_student_import_progress( $session );

	if ( $offset >= $total ) {
		$message = cmp_get_student_import_summary_message(
			$summary,
			isset( $session['first_error'] ) ? $session['first_error'] : ''
		);

		cmp_clear_student_import_session( $session_id, $session );

		return array(
			'stage'    => 'completed',
			'message'  => $message,
			'summary'  => $summary,
			'class_id' => $class_id,
			'batch_id' => $batch_id,
			'progress' => $progress,
		);
	}

	set_transient( cmp_get_student_import_session_key( $session_id ), $session, HOUR_IN_SECONDS * 4 );

	return array(
		'stage'    => 'processing',
		'message'  => sprintf(
			/* translators: 1: processed rows 2: total rows */
			__( 'Processing students: %1$d of %2$d rows completed.', 'class-manager-pro' ),
			$progress['processed'],
			$progress['total']
		),
		'summary'  => $summary,
		'class_id' => $class_id,
		'batch_id' => $batch_id,
		'progress' => $progress,
	);
}

/**
 * Processes a student file import request.
 *
 * @param array $uploaded_file Uploaded file array.
 * @param int   $class_id Selected class ID.
 * @param int   $batch_id Selected batch ID.
 * @return array|WP_Error
 */
function cmp_process_student_file_import_request( $uploaded_file, $class_id, $batch_id ) {
	cmp_apply_student_import_execution_limits();

	if ( empty( $uploaded_file ) || ! is_array( $uploaded_file ) ) {
		return new WP_Error( 'cmp_import_file_missing', __( 'File upload failed.', 'class-manager-pro' ) );
	}

	if ( ! isset( $uploaded_file['error'] ) || 0 !== (int) $uploaded_file['error'] ) {
		return new WP_Error( 'cmp_import_file_error', __( 'File upload failed.', 'class-manager-pro' ) );
	}

	$class_id = absint( $class_id );
	$batch_id = absint( $batch_id );
	$class    = cmp_get_class( $class_id );
	$batch    = cmp_get_batch( $batch_id );

	if ( ! $class || ! $batch || (int) $batch->class_id !== $class_id ) {
		return new WP_Error( 'cmp_import_batch_invalid', __( 'Choose a valid class and batch before importing students.', 'class-manager-pro' ) );
	}

	$rows = cmp_read_student_import_rows( $uploaded_file );

	if ( is_wp_error( $rows ) ) {
		return $rows;
	}

	if ( empty( $rows ) ) {
		return new WP_Error( 'cmp_import_rows_missing', __( 'No student rows were found in the uploaded file.', 'class-manager-pro' ) );
	}

	$summary      = array(
		'imported'  => 0,
		'duplicate' => 0,
		'skipped'   => 0,
		'interested' => 0,
		'failed'    => 0,
	);
	$first_error  = '';
	$chunked_rows = array_chunk( $rows, 100 );

	foreach ( $chunked_rows as $chunk ) {
		foreach ( $chunk as $row ) {
			$result = cmp_import_student_file_row( $row, $class_id, $batch_id, $batch );
			$status = isset( $result['status'] ) ? $result['status'] : 'failed';

			if ( isset( $summary[ $status ] ) ) {
				++$summary[ $status ];
			} else {
				++$summary['failed'];
			}

			if ( 'failed' === $status && '' === $first_error && ! empty( $result['message'] ) ) {
				$first_error = sanitize_text_field( $result['message'] );
			}
		}
	}

	return array(
		'summary'  => $summary,
		'message'  => cmp_get_student_import_summary_message( $summary, $first_error ),
		'class_id' => $class_id,
		'batch_id' => $batch_id,
	);
}

/**
 * Imports students from an uploaded CSV or spreadsheet.
 *
 * @return void
 */
function cmp_handle_import_students_file() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_import_students_file' );

	$uploaded_file = isset( $_FILES['import_file'] ) && is_array( $_FILES['import_file'] )
		? $_FILES['import_file']
		: ( isset( $_FILES['student_import_file'] ) && is_array( $_FILES['student_import_file'] ) ? $_FILES['student_import_file'] : array() );

	$result = cmp_process_student_file_import_request(
		$uploaded_file,
		absint( cmp_field( $_POST, 'class_id', 0 ) ),
		absint( cmp_field( $_POST, 'batch_id', 0 ) )
	);

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-razorpay-import', $result->get_error_message(), 'error' );
	}

	cmp_redirect(
		'cmp-razorpay-import',
		$result['message'],
		0 === (int) $result['summary']['failed'] && 0 === (int) $result['summary']['interested'] ? 'success' : 'warning',
		array(
			'class_id' => (int) $result['class_id'],
			'batch_id' => (int) $result['batch_id'],
		)
	);
}

/**
 * Imports students from an uploaded file via AJAX.
 */
function cmp_ajax_import_students_file() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_import_students_file' );

	$uploaded_file = isset( $_FILES['import_file'] ) && is_array( $_FILES['import_file'] )
		? $_FILES['import_file']
		: ( isset( $_FILES['student_import_file'] ) && is_array( $_FILES['student_import_file'] ) ? $_FILES['student_import_file'] : array() );

	$class_id = absint( cmp_field( $_POST, 'class_id', 0 ) );
	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$rows     = cmp_read_student_import_rows( $uploaded_file );

	if ( is_wp_error( $rows ) ) {
		wp_send_json_error(
			array(
				'message' => $rows->get_error_message(),
			),
			400
		);
	}

	$result = cmp_create_student_import_session( $rows, $class_id, $batch_id );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	$initial_result = cmp_process_student_import_session_chunk( $result['session_id'] );

	if ( is_wp_error( $initial_result ) ) {
		wp_send_json_error(
			array(
				'message' => $initial_result->get_error_message(),
			),
			400
		);
	}

	if ( 'completed' !== $initial_result['stage'] ) {
		$initial_result['session_id'] = $result['session_id'];
	}

	wp_send_json_success( $initial_result );
}

/**
 * Processes the next chunk of a queued student import session.
 */
function cmp_ajax_process_student_import_chunk() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_import_students_file' );

	$result = cmp_process_student_import_session_chunk(
		sanitize_key( cmp_field( $_POST, 'session_id' ) ),
		absint( cmp_field( $_POST, 'chunk_size', 0 ) )
	);

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success( $result );
}

/**
 * Normalizes a batch-sheet import header to an internal key.
 *
 * @param string $header Header text.
 * @return string
 */
function cmp_batch_sheet_header_key( $header ) {
	$key = strtolower( sanitize_text_field( ltrim( (string) $header, "\xEF\xBB\xBF" ) ) );
	$key = preg_replace( '/[^a-z0-9]+/', '_', $key );
	$key = trim( preg_replace( '/_+/', '_', $key ), '_' );

	$map = array(
		'batch_no'         => 'batch_no',
		'batch_number'     => 'batch_no',
		'batch'            => 'batch_no',
		'batch_date'       => 'batch_date',
		'date'             => 'batch_date',
		'batch_addmition'  => 'batch_admission',
		'batch_admission'  => 'batch_admission',
		'admission'        => 'batch_admission',
		'intake'           => 'batch_admission',
		'class_fee'        => 'class_fee',
		'fee'              => 'class_fee',
		'total_fee'        => 'total_fee',
		'total_income'     => 'total_fee',
		'ad_expainse'      => 'ad_expense',
		'ad_expense'       => 'ad_expense',
		'meta_ads'         => 'ad_expense',
		'teacher_payment'  => 'teacher_payment',
		'net_profit'       => 'net_profit',
	);

	return isset( $map[ $key ] ) ? $map[ $key ] : $key;
}

/**
 * Parses a batch-sheet date value.
 *
 * @param string $value Raw date text.
 * @return string|null
 */
function cmp_parse_batch_sheet_date( $value ) {
	$value = trim( sanitize_text_field( (string) $value ) );

	if ( '' === $value || '-' === $value ) {
		return null;
	}

	$timestamp = strtotime( $value );

	if ( ! $timestamp && preg_match( '/^\d{1,2}\s+[A-Za-z]+$/', $value ) ) {
		$timestamp = strtotime( $value . ' ' . current_time( 'Y' ) );
	}

	if ( ! $timestamp ) {
		return null;
	}

	return date( 'Y-m-d', $timestamp );
}

/**
 * Parses uploaded/pasted batch-sheet data into rows.
 *
 * @param array $lines Raw CSV/TSV lines.
 * @return array
 */
function cmp_parse_batch_sheet_lines( $lines ) {
	$rows    = array();
	$headers = array();

	foreach ( $lines as $index => $line ) {
		$line = is_scalar( $line ) ? trim( (string) $line ) : '';

		if ( '' === $line ) {
			continue;
		}

		$delimiter = false !== strpos( $line, "\t" ) ? "\t" : ',';
		$values    = str_getcsv( $line, $delimiter );
		$values    = array_map(
			static function ( $value ) {
				return is_scalar( $value ) ? trim( (string) $value ) : '';
			},
			(array) $values
		);

		if ( empty( $headers ) ) {
			$headers = array_map( 'cmp_batch_sheet_header_key', $values );
			continue;
		}

		$row = array();

		foreach ( $headers as $column_index => $header_key ) {
			if ( '' === $header_key ) {
				continue;
			}

			$row[ $header_key ] = isset( $values[ $column_index ] ) ? $values[ $column_index ] : '';
		}

		if ( ! empty( $row ) ) {
			$rows[] = $row;
		}
	}

	return $rows;
}

/**
 * Imports one batch summary row from a sheet.
 *
 * @param int   $class_id Class ID.
 * @param array $row Parsed row data.
 * @return array|WP_Error
 */
function cmp_import_batch_sheet_row( $class_id, $row ) {
	global $wpdb;

	$class_id        = absint( $class_id );
	$batch_number    = sanitize_text_field( isset( $row['batch_no'] ) ? $row['batch_no'] : '' );
	$batch_name      = '' !== $batch_number ? ( is_numeric( $batch_number ) ? 'Batch ' . absint( $batch_number ) : cmp_clean_title_text( $batch_number ) ) : '';
	$start_date      = cmp_parse_batch_sheet_date( isset( $row['batch_date'] ) ? $row['batch_date'] : '' );
	$intake_limit    = absint( isset( $row['batch_admission'] ) ? $row['batch_admission'] : 0 );
	$batch_fee       = cmp_money_value( isset( $row['class_fee'] ) ? $row['class_fee'] : 0 );
	$manual_income   = cmp_money_value( isset( $row['total_fee'] ) ? $row['total_fee'] : 0 );
	$ad_expense      = cmp_money_value( isset( $row['ad_expense'] ) ? $row['ad_expense'] : 0 );
	$teacher_payment = cmp_money_value( isset( $row['teacher_payment'] ) ? $row['teacher_payment'] : 0 );

	if ( '' === $batch_name || ! $class_id ) {
		return new WP_Error( 'cmp_batch_sheet_invalid_row', __( 'Batch number and class are required for sheet import.', 'class-manager-pro' ) );
	}

	if ( $manual_income <= 0 && $batch_fee > 0 && $intake_limit > 0 ) {
		$manual_income = round( $batch_fee * $intake_limit, 2 );
	}

	$class = cmp_get_class( $class_id );

	if ( $class && $batch_fee > 0 && (float) $class->total_fee <= 0 ) {
		cmp_update_class(
			$class_id,
			array(
				'name'        => $class->name,
				'description' => $class->description,
				'total_fee'   => $batch_fee,
			)
		);
	}

	$batch_result = cmp_ensure_import_batch(
		$class_id,
		array(
			'batch_name'     => $batch_name,
			'start_date'     => $start_date,
			'status'         => 'active',
			'batch_fee'      => $batch_fee,
			'intake_limit'   => $intake_limit,
			'manual_income'  => $manual_income,
		)
	);

	if ( is_wp_error( $batch_result ) ) {
		return $batch_result;
	}

	$batch    = cmp_get_batch( (int) $batch_result['batch_id'] );
	$note_tag = __( 'Imported from batch sheet.', 'class-manager-pro' );

	foreach ( array( 'meta_ads' => $ad_expense, 'teacher_payment' => $teacher_payment ) as $category => $amount ) {
		$wpdb->delete(
			cmp_table( 'expenses' ),
			array(
				'batch_id'     => (int) $batch->id,
				'category'     => $category,
				'expense_date' => $start_date ? $start_date : current_time( 'Y-m-d' ),
				'notes'        => $note_tag,
			),
			array( '%d', '%s', '%s', '%s' )
		);

		if ( $amount > 0 ) {
			$expense_result = cmp_insert_expense(
				array(
					'batch_id'     => (int) $batch->id,
					'category'     => $category,
					'amount'       => $amount,
					'expense_date' => $start_date ? $start_date : current_time( 'Y-m-d' ),
					'notes'        => $note_tag,
				)
			);

			if ( is_wp_error( $expense_result ) ) {
				cmp_log_event( 'error', 'Batch sheet expense import failed.', array( 'batch_id' => (int) $batch->id, 'category' => $category ) );
			}
		}
	}

	return array(
		'batch_id'   => (int) $batch->id,
		'batch_name' => $batch_name,
		'created'    => ! empty( $batch_result['created'] ),
	);
}

/**
 * Downloads a CSV template for batch-sheet import.
 */
function cmp_handle_download_batch_import_template() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_download_batch_import_template' );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=cmp-batch-import-template.csv' );

	$output = fopen( 'php://output', 'w' );
	fputcsv( $output, array( 'Batch No.', 'Batch Date', 'Batch Addmition', 'Class Fee', 'Total Fee', 'Ad Expainse', 'Teacher Payment', 'Net Profit' ) );
	fputcsv( $output, array( '3', '15 March', '8', '1000', '8000', '500', '', '7500' ) );
	fputcsv( $output, array( '4', '4 April', '24', '1000', '24000', '1000', '', '23000' ) );
	fclose( $output );
	exit;
}

/**
 * Imports old batch summary data from CSV or pasted sheet rows.
 */
function cmp_handle_import_batch_sheet_data() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_import_batch_sheet_data' );

	$class_id       = absint( cmp_field( $_POST, 'import_class_id', 0 ) );
	$new_class_name = sanitize_text_field( cmp_field( $_POST, 'import_new_class_name' ) );
	$pasted_rows    = trim( (string) cmp_field( $_POST, 'sheet_rows_text' ) );

	if ( ! $class_id && '' === $new_class_name ) {
		cmp_redirect( 'cmp-batches', __( 'Choose an existing class or enter a new class name before importing.', 'class-manager-pro' ), 'error' );
	}

	if ( ! $class_id ) {
		$class_id = cmp_ensure_import_class( $new_class_name, __( 'Created from batch summary sheet import.', 'class-manager-pro' ) );

		if ( is_wp_error( $class_id ) ) {
			cmp_redirect( 'cmp-batches', $class_id->get_error_message(), 'error' );
		}
	}

	$lines = array();

	if ( '' !== $pasted_rows ) {
		$lines = preg_split( '/\r\n|\r|\n/', $pasted_rows );
	} elseif ( ! empty( $_FILES['sheet_file']['tmp_name'] ) && is_uploaded_file( $_FILES['sheet_file']['tmp_name'] ) ) {
		$lines = file( $_FILES['sheet_file']['tmp_name'], FILE_IGNORE_NEW_LINES ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file
	}

	if ( empty( $lines ) ) {
		cmp_redirect( 'cmp-batches', __( 'Upload a CSV file or paste sheet rows to import old batch data.', 'class-manager-pro' ), 'error' );
	}

	$rows = cmp_parse_batch_sheet_lines( $lines );

	if ( empty( $rows ) ) {
		cmp_redirect( 'cmp-batches', __( 'No valid rows were found in the uploaded sheet.', 'class-manager-pro' ), 'error' );
	}

	$summary = array(
		'imported' => 0,
		'failed'   => 0,
	);

	foreach ( $rows as $row ) {
		$result = cmp_import_batch_sheet_row( $class_id, $row );

		if ( is_wp_error( $result ) ) {
			++$summary['failed'];
			cmp_log_event( 'error', 'Batch sheet row import failed.', array( 'message' => $result->get_error_message(), 'row' => $row ) );
		} else {
			++$summary['imported'];
		}
	}

	cmp_redirect(
		'cmp-batches',
		sprintf(
			/* translators: 1: imported count 2: failed count */
			__( 'Batch sheet import completed. %1$d rows imported, %2$d failed.', 'class-manager-pro' ),
			(int) $summary['imported'],
			(int) $summary['failed']
		),
		0 === (int) $summary['failed'] ? 'success' : 'error'
	);
}

/**
 * Saves detected Razorpay keys into plugin settings.
 */
function cmp_handle_import_detected_razorpay_keys() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_import_detected_razorpay_keys' );

	if ( ! function_exists( 'cmp_detect_wordpress_razorpay' ) ) {
		cmp_redirect( 'cmp-settings', __( 'No WordPress Razorpay integration could be detected.', 'class-manager-pro' ), 'error' );
	}

	$detected = cmp_detect_wordpress_razorpay();

	if ( empty( $detected ) ) {
		cmp_redirect( 'cmp-settings', __( 'No WordPress Razorpay integration could be detected.', 'class-manager-pro' ), 'error' );
	}

	foreach ( $detected as $source => $keys ) {
		update_option( 'cmp_razorpay_key_id', sanitize_text_field( $keys['key_id'] ) );
		update_option( 'cmp_razorpay_secret', sanitize_text_field( $keys['secret'] ) );
		cmp_redirect( 'cmp-settings', sprintf( __( 'Razorpay keys imported from %s.', 'class-manager-pro' ), $source ) );
	}
}

/**
 * Imports a single Razorpay entity manually.
 */
function cmp_handle_manual_import_razorpay() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_manual_import_razorpay' );

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$import_type = sanitize_key( cmp_field( $_POST, 'import_type' ) );
	$razorpay_id = sanitize_text_field( cmp_field( $_POST, 'razorpay_id' ) );

	if ( '' === $razorpay_id ) {
		cmp_redirect( 'cmp-settings', __( 'Please enter a Razorpay ID to import.', 'class-manager-pro' ), 'error' );
	}

	if ( 'payment_link' === $import_type || 'payment_page' === $import_type ) {
		$result = cmp_import_razorpay_payment_page( $razorpay_id );
	} elseif ( 'payment' === $import_type ) {
		$response = cmp_razorpay_api_get( 'payments/' . rawurlencode( $razorpay_id ) );
		$result   = is_wp_error( $response ) ? $response : cmp_import_razorpay_payment( $response );
	} else {
		$result = new WP_Error( 'cmp_invalid_manual_import', __( 'Unsupported manual import type.', 'class-manager-pro' ) );
	}

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-settings', $result->get_error_message(), 'error' );
	}

	if ( 'payment_link' === $import_type || 'payment_page' === $import_type ) {
		cmp_redirect( 'cmp-settings', cmp_get_razorpay_page_import_message( $result ), 'success' );
	}

	cmp_redirect( 'cmp-settings', __( 'Razorpay item imported successfully.', 'class-manager-pro' ) );
}

/**
 * Imports the selected Razorpay page into an admin-selected batch.
 */
function cmp_handle_import_razorpay_page_to_batch() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_import_razorpay_page_to_batch' );

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$page_id  = sanitize_text_field( cmp_field( $_POST, 'razorpay_page_id' ) );
	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$page     = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-razorpay-import' ), 'cmp-razorpay-import' );
	$args     = array();

	if ( 'cmp-batches' === $page && $batch_id ) {
		$args = array(
			'action' => sanitize_key( cmp_field( $_POST, 'return_action', 'view' ) ),
			'id'     => $batch_id,
		);
	} elseif ( 'cmp-razorpay-import' === $page ) {
		$args = array(
			'razorpay_page_id' => $page_id,
			'batch_id'         => $batch_id,
		);
	}

	$result = cmp_process_razorpay_page_import_request( $page_id, $batch_id );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( $page, $result->get_error_message(), 'error', $args );
	}

	if ( ! empty( $result['session_id'] ) ) {
		$session_result = cmp_run_razorpay_page_import_session( $result['session_id'] );

		if ( is_wp_error( $session_result ) ) {
			cmp_redirect( $page, $session_result->get_error_message(), 'error', $args );
		}

		$result = $session_result;
	}

	cmp_redirect( $page, $result['message'], 'success', $args );
}

/**
 * Imports a Razorpay page into a batch via AJAX.
 */
function cmp_ajax_import_razorpay_page_to_batch() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_import_razorpay_page_to_batch' );

	$result = cmp_process_razorpay_page_import_request(
		sanitize_text_field( cmp_field( $_POST, 'razorpay_page_id' ) ),
		absint( cmp_field( $_POST, 'batch_id', 0 ) )
	);

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success( $result );
}

/**
 * Processes the next chunk of a Razorpay page import session.
 */
function cmp_ajax_process_razorpay_page_import_chunk() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_import_razorpay_page_to_batch' );

	$result = cmp_process_razorpay_page_import_session_chunk(
		sanitize_key( cmp_field( $_POST, 'session_id' ) ),
		absint( cmp_field( $_POST, 'chunk_size', 0 ) )
	);

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success( $result );
}

/**
 * Tests Razorpay credentials and optional payment page access.
 */
function cmp_handle_test_razorpay_connection() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_test_razorpay_connection' );

	$result = cmp_get_razorpay_connection_test_result( sanitize_text_field( cmp_field( $_POST, 'razorpay_page_id' ) ) );

	if ( is_wp_error( $result ) ) {
		cmp_redirect( 'cmp-settings', $result->get_error_message(), 'error' );
	}

	cmp_redirect( 'cmp-settings', $result['message'], 'success' );
}

/**
 * Tests Razorpay credentials and optional payment page access via AJAX.
 */
function cmp_ajax_test_razorpay_connection() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_test_razorpay_connection' );

	$result = cmp_get_razorpay_connection_test_result( sanitize_text_field( cmp_field( $_POST, 'razorpay_page_id' ) ) );

	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
			),
			400
		);
	}

	wp_send_json_success( $result );
}

/**
 * Fetches Razorpay Payment Page preview HTML asynchronously without blocking page load.
 */
function cmp_ajax_fetch_razorpay_preview() {
	cmp_require_manage_options_ajax();
	check_ajax_referer( 'cmp_admin_nonce', 'nonce' );

	$page_id       = sanitize_text_field( cmp_field( $_POST, 'razorpay_page_id' ) );
	$batch_id      = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$force_refresh = ! empty( $_POST['force_refresh'] );
	$batch         = $batch_id ? cmp_get_batch( $batch_id ) : null;
	$page_name     = $batch ? cmp_clean_title_text( $batch->batch_name ) : '';

	if ( '' === $page_id ) {
		wp_send_json_error(
			array(
				'message' => __( 'No Razorpay Payment Page ID specified.', 'class-manager-pro' ),
			),
			400
		);
	}

	$preview = cmp_get_razorpay_page_payment_preview( $page_id, $page_name, 25, $force_refresh );

	if ( ! function_exists( 'cmp_render_razorpay_preview_markup' ) && file_exists( CMP_PLUGIN_DIR . 'admin/razorpay-import.php' ) ) {
		require_once CMP_PLUGIN_DIR . 'admin/razorpay-import.php';
	}

	ob_start();
	if ( function_exists( 'cmp_render_razorpay_preview_markup' ) ) {
		cmp_render_razorpay_preview_markup( $page_id, $preview );
	}
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'         => $html,
			'has_payments' => ! is_wp_error( $preview ) && ! empty( $preview['preview_payments'] ),
		)
	);
}

/**
 * Saves reminder settings.
 */
function cmp_handle_save_sms_settings() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_sms_settings' );

	$days           = absint( cmp_field( $_POST, 'reminder_days', 7 ) );
	$email_template = isset( $_POST['email_template'] ) && is_scalar( $_POST['email_template'] ) ? wp_kses_post( wp_unslash( (string) $_POST['email_template'] ) ) : '';

	update_option( 'cmp_notifications_enabled', ! empty( $_POST['sms_enabled'] ) ? '1' : '0' );
	update_option( 'cmp_sms_enabled', ! empty( $_POST['sms_enabled'] ) ? '1' : '0' );
	update_option( 'cmp_notification_provider', 'log_only' );
	update_option( 'cmp_notification_webhook_url', '' );
	update_option( 'cmp_notification_auth_token', '' );
	update_option( 'cmp_notification_sender', '' );
	update_option( 'cmp_notification_channels', 'email' );
	update_option( 'cmp_reminder_days', in_array( $days, array( 1, 3, 7, 14 ), true ) ? $days : 7 );
	update_option( 'cmp_whatsapp_template', sanitize_textarea_field( cmp_field( $_POST, 'whatsapp_template' ) ) );
	update_option( 'cmp_sms_template', '' );
	update_option( 'cmp_email_subject', sanitize_text_field( cmp_field( $_POST, 'email_subject' ) ) );
	update_option( 'cmp_email_template', $email_template );
	update_option( 'cmp_message_template_payment_reminder', sanitize_textarea_field( cmp_field( $_POST, 'message_template_payment_reminder' ) ) );
	update_option( 'cmp_message_template_welcome', sanitize_textarea_field( cmp_field( $_POST, 'message_template_welcome' ) ) );
	update_option( 'cmp_message_template_course_info', sanitize_textarea_field( cmp_field( $_POST, 'message_template_course_info' ) ) );
	update_option( 'cmp_notify_admin_on_admission', ! empty( $_POST['notify_admin_on_admission'] ) ? '1' : '0' );
	update_option( 'cmp_notify_teacher_on_admission', ! empty( $_POST['notify_teacher_on_admission'] ) ? '1' : '0' );
	update_option( 'cmp_enable_daily_admission_digest', ! empty( $_POST['enable_daily_admission_digest'] ) ? '1' : '0' );
	update_option( 'cmp_digest_recipient_email', sanitize_email( cmp_field( $_POST, 'digest_recipient_email' ) ) );

	cmp_redirect( add_query_arg( array( 'tab' => 'messages' ), 'cmp-settings' ), __( 'Reminder settings saved successfully.', 'class-manager-pro' ) );
}

/**
 * Saves attendance settings.
 */
function cmp_handle_save_attendance_settings() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_save_attendance_settings' );

	update_option( 'cmp_attendance_enabled', ! empty( $_POST['attendance_enabled'] ) ? '1' : '0' );
	update_option( 'cmp_default_attendance_status', 'present' );

	cmp_redirect( add_query_arg( array( 'tab' => 'integrations' ), 'cmp-settings' ), __( 'Attendance settings saved successfully.', 'class-manager-pro' ) );
}

/**
 * Returns whether attendance is enabled.
 *
 * @return bool
 */
function cmp_is_attendance_enabled() {
	return '1' === (string) get_option( 'cmp_attendance_enabled', '1' );
}

/**
 * Gets attendance for a batch and date keyed by student ID.
 *
 * @param int    $batch_id Batch ID.
 * @param string $date Attendance date.
 * @return array
 */
function cmp_get_batch_attendance( $batch_id, $date ) {
	global $wpdb;

	$rows   = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT * FROM ' . cmp_table( 'attendance' ) . ' WHERE batch_id = %d AND attendance_date = %s',
			absint( $batch_id ),
			sanitize_text_field( $date )
		)
	);
	$result = array();

	foreach ( $rows as $row ) {
		$result[ (int) $row->student_id ] = $row;
	}

	return $result;
}

/**
 * Gets attendance counts for a batch and date.
 *
 * @param int    $batch_id Batch ID.
 * @param string $date Attendance date.
 * @return array
 */
function cmp_get_batch_attendance_summary( $batch_id, $date ) {
	global $wpdb;

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT status, COUNT(*) AS total FROM ' . cmp_table( 'attendance' ) . ' WHERE batch_id = %d AND attendance_date = %s GROUP BY status',
			absint( $batch_id ),
			sanitize_text_field( $date )
		),
		OBJECT_K
	);

	return array(
		'present' => isset( $rows['present'] ) ? (int) $rows['present']->total : 0,
		'absent'  => isset( $rows['absent'] ) ? (int) $rows['absent']->total : 0,
		'leave'   => isset( $rows['leave'] ) ? (int) $rows['leave']->total : 0,
	);
}

/**
 * Gets attendance marker data keyed by date for one batch.
 *
 * @param int    $batch_id Batch ID.
 * @param string $start_date Optional start date.
 * @param string $end_date Optional end date.
 * @return array
 */
function cmp_get_batch_attendance_date_markers( $batch_id, $start_date = '', $end_date = '' ) {
	global $wpdb;

	$batch_id   = absint( $batch_id );
	$start_date = sanitize_text_field( $start_date );
	$end_date   = sanitize_text_field( $end_date );

	if ( ! $batch_id ) {
		return array();
	}

	$sql      = 'SELECT attendance_date,
			COUNT(*) AS total,
			SUM(CASE WHEN status = \'present\' THEN 1 ELSE 0 END) AS present_count,
			SUM(CASE WHEN status = \'absent\' THEN 1 ELSE 0 END) AS absent_count,
			SUM(CASE WHEN status = \'leave\' THEN 1 ELSE 0 END) AS leave_count
		FROM ' . cmp_table( 'attendance' ) . '
		WHERE batch_id = %d';
	$params   = array( $batch_id );

	if ( '' !== $start_date ) {
		$sql      .= ' AND attendance_date >= %s';
		$params[] = $start_date;
	}

	if ( '' !== $end_date ) {
		$sql      .= ' AND attendance_date <= %s';
		$params[] = $end_date;
	}

	$sql  .= ' GROUP BY attendance_date ORDER BY attendance_date DESC';
	$rows  = $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
	$dates = array();

	foreach ( $rows as $row ) {
		$dates[ sanitize_text_field( $row->attendance_date ) ] = array(
			'total'   => (int) $row->total,
			'present' => (int) $row->present_count,
			'absent'  => (int) $row->absent_count,
			'leave'   => (int) $row->leave_count,
		);
	}

	return $dates;
}

/**
 * Builds a recent attendance date strip for one batch.
 *
 * @param int    $batch_id Batch ID.
 * @param string $selected_date Currently selected date.
 * @param int    $days Number of dates to show.
 * @return array
 */
function cmp_get_batch_attendance_date_strip( $batch_id, $selected_date, $days = 14 ) {
	$days               = max( 7, absint( $days ) );
	$selected_date      = sanitize_text_field( $selected_date );
	$selected_timestamp = strtotime( $selected_date );

	if ( ! $selected_timestamp ) {
		$selected_date      = current_time( 'Y-m-d' );
		$selected_timestamp = strtotime( $selected_date );
	}

	$start_date = wp_date( 'Y-m-d', strtotime( '-' . ( $days - 1 ) . ' days', $selected_timestamp ) );
	$end_date   = wp_date( 'Y-m-d', $selected_timestamp );
	$markers    = cmp_get_batch_attendance_date_markers( $batch_id, $start_date, $end_date );
	$strip      = array();

	for ( $index = $days - 1; $index >= 0; --$index ) {
		$timestamp = strtotime( '-' . $index . ' days', $selected_timestamp );
		$date      = wp_date( 'Y-m-d', $timestamp );
		$strip[]   = array(
			'date'        => $date,
			'day_label'   => wp_date( 'D', $timestamp ),
			'date_label'  => wp_date( 'd M', $timestamp ),
			'is_selected' => $date === $selected_date,
			'has_records' => isset( $markers[ $date ] ),
			'summary'     => isset( $markers[ $date ] ) ? $markers[ $date ] : array(
				'total'   => 0,
				'present' => 0,
				'absent'  => 0,
				'leave'   => 0,
			),
		);
	}

	return $strip;
}

/**
 * Gets all-time attendance totals for a batch.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_batch_attendance_totals( $batch_id ) {
	global $wpdb;

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT status, COUNT(*) AS total FROM ' . cmp_table( 'attendance' ) . ' WHERE batch_id = %d GROUP BY status',
			absint( $batch_id )
		),
		OBJECT_K
	);

	$present = isset( $rows['present'] ) ? (int) $rows['present']->total : 0;
	$absent  = isset( $rows['absent'] ) ? (int) $rows['absent']->total : 0;
	$leave   = isset( $rows['leave'] ) ? (int) $rows['leave']->total : 0;
	$total   = $present + $absent + $leave;

	return array(
		'present' => $present,
		'absent'  => $absent,
		'leave'   => $leave,
		'total'   => $total,
		'rate'    => $total > 0 ? round( ( $present / $total ) * 100, 2 ) : 0,
	);
}

/**
 * Gets student attendance totals for a batch.
 *
 * @param int $batch_id Batch ID.
 * @return array
 */
function cmp_get_student_attendance_totals_for_batch( $batch_id ) {
	global $wpdb;

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.id, s.unique_id, s.name, s.phone,
				SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_count,
				SUM(CASE WHEN a.status = \'absent\' THEN 1 ELSE 0 END) AS absent_count,
				SUM(CASE WHEN a.status = \'leave\' THEN 1 ELSE 0 END) AS leave_count,
				COUNT(a.id) AS total_marked
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'attendance' ) . ' a ON a.student_id = s.id AND a.batch_id = s.batch_id
			WHERE s.batch_id = %d
			GROUP BY s.id, s.unique_id, s.name, s.phone
			ORDER BY s.name ASC',
			absint( $batch_id )
		)
	);
}

/**
 * Gets attendance analytics grouped by batch.
 *
 * @return array
 */
function cmp_get_attendance_batch_report() {
	global $wpdb;

	return $wpdb->get_results(
		'SELECT b.id, b.batch_name, c.name AS class_name,
			COUNT(DISTINCT s.id) AS student_count,
			SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_count,
			SUM(CASE WHEN a.status = \'absent\' THEN 1 ELSE 0 END) AS absent_count,
			SUM(CASE WHEN a.status = \'leave\' THEN 1 ELSE 0 END) AS leave_count,
			COUNT(a.id) AS total_marked
		FROM ' . cmp_table( 'batches' ) . ' b
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = b.class_id
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.batch_id = b.id
		LEFT JOIN ' . cmp_table( 'attendance' ) . ' a ON a.batch_id = b.id AND a.student_id = s.id
		GROUP BY b.id, b.batch_name, c.name
		ORDER BY b.created_at DESC, b.id DESC'
	);
}

/**
 * Gets attendance analytics grouped by class.
 *
 * @return array
 */
function cmp_get_attendance_class_report() {
	global $wpdb;

	return $wpdb->get_results(
		'SELECT c.id, c.name AS class_name,
			COUNT(DISTINCT b.id) AS batch_count,
			COUNT(DISTINCT s.id) AS student_count,
			SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_count,
			SUM(CASE WHEN a.status = \'absent\' THEN 1 ELSE 0 END) AS absent_count,
			SUM(CASE WHEN a.status = \'leave\' THEN 1 ELSE 0 END) AS leave_count,
			COUNT(a.id) AS total_marked
		FROM ' . cmp_table( 'classes' ) . ' c
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.class_id = c.id
		LEFT JOIN ' . cmp_table( 'students' ) . ' s ON s.batch_id = b.id
		LEFT JOIN ' . cmp_table( 'attendance' ) . ' a ON a.batch_id = b.id AND a.student_id = s.id
		GROUP BY c.id, c.name
		ORDER BY c.name ASC'
	);
}

/**
 * Gets attendance analytics grouped by student.
 *
 * @return array
 */
function cmp_get_attendance_student_report() {
	global $wpdb;

	return $wpdb->get_results(
		'SELECT s.id, s.unique_id, s.name, s.phone, c.name AS class_name, b.batch_name,
			SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_count,
			SUM(CASE WHEN a.status = \'absent\' THEN 1 ELSE 0 END) AS absent_count,
			SUM(CASE WHEN a.status = \'leave\' THEN 1 ELSE 0 END) AS leave_count,
			COUNT(a.id) AS total_marked
		FROM ' . cmp_table( 'students' ) . ' s
		LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
		LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
		LEFT JOIN ' . cmp_table( 'attendance' ) . ' a ON a.batch_id = s.batch_id AND a.student_id = s.id
		GROUP BY s.id, s.unique_id, s.name, s.phone, c.name, b.batch_name
		ORDER BY s.name ASC'
	);
}

/**
 * Saves attendance entries for a batch.
 *
 * @param int    $batch_id Batch ID.
 * @param string $date Date.
 * @param array  $entries Attendance entries.
 * @return void
 */
function cmp_save_batch_attendance( $batch_id, $date, $entries ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	$date     = sanitize_text_field( $date );

	foreach ( $entries as $student_id => $entry ) {
		$student_id = absint( $student_id );
		$status     = cmp_clean_enum( isset( $entry['status'] ) ? $entry['status'] : '', cmp_attendance_statuses(), 'present' );

		if ( ! $student_id ) {
			continue;
		}

		$wpdb->replace(
			cmp_table( 'attendance' ),
			array(
				'batch_id'         => $batch_id,
				'student_id'       => $student_id,
				'attendance_date'  => $date,
				'status'           => $status,
				'notes'            => '',
				'created_at'       => cmp_current_datetime(),
			),
			array( '%d', '%d', '%s', '%s', '%s', '%s' )
		);
	}
}

/**
 * Saves batch attendance from the admin form.
 */
function cmp_handle_save_attendance() {
	check_admin_referer( 'cmp_save_attendance' );

	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$date     = sanitize_text_field( cmp_field( $_POST, 'attendance_date', current_time( 'Y-m-d' ) ) );
	$entries  = isset( $_POST['attendance'] ) && is_array( $_POST['attendance'] ) ? wp_unslash( $_POST['attendance'] ) : array();
	$page     = cmp_clean_return_page( cmp_field( $_POST, 'return_page', 'cmp-batches' ), 'cmp-batches' );
	$args     = array(
		'action'          => 'view',
		'id'              => $batch_id,
		'attendance_date' => $date,
	);

	if ( ! $batch_id || ! cmp_current_user_can_manage_batch_attendance( $batch_id ) ) {
		wp_die( esc_html__( 'You do not have permission to save attendance for this batch.', 'class-manager-pro' ) );
	}

	cmp_save_batch_attendance( $batch_id, $date, $entries );

	if ( 'cmp-teacher-console' === $page ) {
		$args = array(
			'id'              => $batch_id,
			'attendance_date' => $date,
			'teacher_view'    => sanitize_key( cmp_field( $_POST, 'teacher_view', 'attendance' ) ),
		);

		$teacher_user_id = absint( cmp_field( $_POST, 'teacher_user_id', 0 ) );

		if ( $teacher_user_id ) {
			$args['teacher_user_id'] = $teacher_user_id;
		}
	} else {
		$args['tab'] = 'attendance';
	}

	cmp_redirect(
		$page,
		__( 'Attendance saved successfully.', 'class-manager-pro' ),
		'success',
		$args
	);
}

/**
 * Saves batch attendance via AJAX for the batch quick view.
 *
 * @return void
 */
function cmp_ajax_save_attendance_quick() {
	check_ajax_referer( 'cmp_save_attendance', 'nonce' );

	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	$date     = sanitize_text_field( cmp_field( $_POST, 'attendance_date', current_time( 'Y-m-d' ) ) );
	$entries  = isset( $_POST['attendance'] ) && is_array( $_POST['attendance'] ) ? wp_unslash( $_POST['attendance'] ) : array();

	if ( ! $batch_id || ! cmp_current_user_can_manage_batch_attendance( $batch_id ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'You do not have permission to save attendance for this batch.', 'class-manager-pro' ),
			),
			403
		);
	}

	cmp_save_batch_attendance( $batch_id, $date, $entries );

	wp_send_json_success(
		array(
			'message' => __( 'Attendance saved successfully.', 'class-manager-pro' ),
			'summary' => cmp_get_batch_attendance_summary( $batch_id, $date ),
			'date'    => $date,
		)
	);
}

/**
 * Gets students who should receive fee reminders.
 *
 * @param int $days Reminder lead time.
 * @return array
 */
function cmp_get_fee_reminder_targets( $days ) {
	global $wpdb;

	$days = max( 0, absint( $days ) );

	return $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.*, c.name AS class_name, b.batch_name, b.razorpay_link, b.fee_due_date
			FROM ' . cmp_table( 'students' ) . ' s
			INNER JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			WHERE s.status = %s
				AND GREATEST(s.total_fee - s.paid_fee, 0) > 0
				AND b.fee_due_date IS NOT NULL
				AND b.fee_due_date <= DATE_ADD(CURDATE(), INTERVAL %d DAY)
			ORDER BY b.fee_due_date ASC, s.id ASC',
			'active',
			$days
		)
	);
}

/**
 * Returns the default styled message templates.
 *
 * @return array
 */
function cmp_get_default_message_templates() {
	return array(
		'payment_reminder' => __( "Hello {{name}},\n\nClass: {{course}}\nBatch: {{batch}}\nPending Fee: Rs {{amount}}\nDue Date: {{due_date}}\nPayment Link: {{payment_link}}\n\nPlease complete your payment before the due date.", 'class-manager-pro' ),
		'welcome_message'  => __( "Hello {{name}},\n\nWelcome to {{course}}.\nBatch: {{batch}}\nWe are glad to have you with us.", 'class-manager-pro' ),
		'course_info'      => __( "Hello {{name}},\n\nClass: {{course}}\nBatch: {{batch}}\nCurrent payable amount: Rs {{amount}}", 'class-manager-pro' ),
		'email_template'   => '<p>' . esc_html__( 'Hello {{name}},', 'class-manager-pro' ) . '</p><p>' . esc_html__( 'This is a reminder that Rs {{amount}} is pending for {{course}} in batch {{batch}}.', 'class-manager-pro' ) . '</p><p>' . esc_html__( 'Please contact the admin if you need any help.', 'class-manager-pro' ) . '</p>',
	);
}

/**
 * Builds template replacements for a student-facing reminder.
 *
 * @param object $student Student row.
 * @return array
 */
function cmp_get_student_template_replacements( $student ) {
	$amount = cmp_format_money( max( 0, (float) $student->total_fee - (float) $student->paid_fee ) );
	$course = ! empty( $student->class_name ) ? $student->class_name : '';
	$batch  = ! empty( $student->batch_name ) ? $student->batch_name : '';
	$due    = ! empty( $student->fee_due_date ) ? $student->fee_due_date : __( 'Not set', 'class-manager-pro' );
	$link   = ! empty( $student->razorpay_link ) ? $student->razorpay_link : __( 'Please contact the admin.', 'class-manager-pro' );

	return array(
		'{{name}}'         => $student->name,
		'{{amount}}'       => $amount,
		'{{course}}'       => $course,
		'{{batch}}'        => $batch,
		'{{due_date}}'     => $due,
		'{{payment_link}}' => $link,
		'{student_name}'   => $student->name,
		'{class_name}'     => $course,
		'{batch_name}'     => $batch,
		'{pending_fee}'    => $amount,
		'{due_date}'       => $due,
		'{payment_link}'   => $link,
	);
}

/**
 * Renders a reminder template using student details.
 *
 * @param string $template Template text.
 * @param object $student Student row.
 * @return string
 */
function cmp_render_student_template( $template, $student ) {
	return strtr( (string) $template, cmp_get_student_template_replacements( $student ) );
}

/**
 * Prepares an email body for HTML delivery.
 *
 * @param string $message Email message.
 * @return string
 */
function cmp_prepare_email_body( $message ) {
	$message   = (string) $message;
	$has_html  = $message !== wp_strip_all_tags( $message );

	if ( $has_html ) {
		return wpautop( wp_kses_post( $message ) );
	}

	return nl2br( esc_html( $message ) );
}

/**
 * Builds a fee reminder message.
 *
 * @param object $student Student row.
 * @param string $channel sms|whatsapp|email.
 * @return string
 */
function cmp_build_fee_reminder_message( $student, $channel ) {
	$defaults = cmp_get_default_message_templates();
	$legacy_whatsapp_template = 'Hello {{name}}, your pending fee for {{course}} - {{batch}} is Rs {{amount}}. Please complete the payment before the due date.';

	if ( 'whatsapp' === $channel ) {
		$template = (string) get_option( 'cmp_whatsapp_template', '' );
	} elseif ( 'email' === $channel ) {
		$template = (string) get_option( 'cmp_email_template', '' );
	} else {
		$template = (string) get_option( 'cmp_sms_template', '' );
	}

	if ( '' === trim( $template ) ) {
		$template = 'email' === $channel ? $defaults['email_template'] : (string) get_option( 'cmp_message_template_payment_reminder', $defaults['payment_reminder'] );
	}

	if ( 'whatsapp' === $channel && trim( wp_strip_all_tags( $template ) ) === $legacy_whatsapp_template ) {
		$template = $defaults['payment_reminder'];
	}

	return cmp_render_student_template( $template, $student );
}

/**
 * Builds an email subject for fee reminders.
 *
 * @param object $student Student row.
 * @return string
 */
function cmp_build_fee_reminder_subject( $student ) {
	$template = (string) get_option( 'cmp_email_subject', '' );

	if ( '' === trim( $template ) ) {
		$template = __( 'Fee reminder for {{course}} - {{batch}}', 'class-manager-pro' );
	}

	return wp_strip_all_tags( cmp_render_student_template( $template, $student ) );
}

/**
 * Expands a reminder channel setting into channel slugs.
 *
 * @param string $setting Saved channel setting.
 * @return array
 */
function cmp_notification_channels_from_setting( $setting ) {
	switch ( sanitize_key( $setting ) ) {
		case 'sms':
			return array( 'sms' );
		case 'whatsapp':
			return array( 'whatsapp' );
		case 'email':
			return array( 'email' );
		case 'sms_email':
			return array( 'sms', 'email' );
		case 'all':
			return array( 'sms', 'whatsapp', 'email' );
		case 'both':
		default:
			return array( 'sms', 'whatsapp' );
	}
}

/**
 * Returns a direct follow-up email URL for a student.
 *
 * @param object $student Student row.
 * @param string $return_page Return page slug.
 * @param array  $return_args Return query arguments.
 * @return string
 */
function cmp_get_email_reminder_url( $student, $return_page = '', $return_args = array() ) {
	if ( empty( $student->email ) || empty( $student->id ) ) {
		return '';
	}

	$student_id = (int) $student->id;

	if ( '' === $return_page ) {
		$return_page = cmp_clean_return_page( cmp_field( $_GET, 'page', 'cmp-students' ), 'cmp-students' );
	}

	if ( empty( $return_args ) && 'cmp-students' === $return_page ) {
		$return_args = array(
			'action' => 'view',
			'id'     => $student_id,
		);
	}

	$redirect_args = array();

	foreach ( $return_args as $key => $value ) {
		if ( is_scalar( $value ) ) {
			$redirect_args[ 'return_' . sanitize_key( $key ) ] = wp_unslash( (string) $value );
		}
	}

	$url = add_query_arg(
		array_merge(
			array(
				'action'      => 'cmp_send_student_follow_up_email',
				'id'          => $student_id,
				'return_page' => $return_page,
			),
			$redirect_args
		),
		admin_url( 'admin-post.php' )
	);

	return wp_nonce_url( $url, 'cmp_send_student_follow_up_email_' . $student_id );
}

/**
 * Returns a WhatsApp reminder URL for a student.
 *
 * @param object $student Student row.
 * @return string
 */
function cmp_get_whatsapp_reminder_url( $student ) {
	$phone_keys = isset( $student->phone ) ? cmp_phone_match_keys( $student->phone ) : array();

	if ( empty( $phone_keys ) ) {
		return '';
	}

	return 'https://wa.me/' . rawurlencode( $phone_keys[0] ) . '?text=' . rawurlencode( cmp_build_fee_reminder_message( $student, 'whatsapp' ) );
}

/**
 * Sends one follow-up email directly through WordPress.
 */
function cmp_handle_send_student_follow_up_email() {
	cmp_require_manage_options();

	$student_id = absint( cmp_field( $_REQUEST, 'id', 0 ) );
	$page       = cmp_clean_return_page( cmp_field( $_REQUEST, 'return_page', 'cmp-students' ), 'cmp-students' );
	$args       = array();

	foreach ( $_REQUEST as $key => $value ) {
		if ( ! is_scalar( $value ) || 'return_page' === $key || 0 !== strpos( (string) $key, 'return_' ) ) {
			continue;
		}

		$args[ substr( (string) $key, 7 ) ] = wp_unslash( (string) $value );
	}

	if ( empty( $args ) && 'cmp-students' === $page ) {
		$args = array(
			'action' => 'view',
			'id'     => $student_id,
		);
	}

	check_admin_referer( 'cmp_send_student_follow_up_email_' . $student_id );
	$result = cmp_send_student_follow_up_email_by_id( $student_id );

	cmp_redirect( $page, $result['message'], ! empty( $result['success'] ) ? 'success' : 'error', $args );
}

/**
 * Sends a single follow-up email via AJAX.
 */
function cmp_ajax_send_student_follow_up_email() {
	if ( ! current_user_can( 'manage_options' ) ) {
		$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );

		if ( ! cmp_current_user_can_manage_student_follow_up( $student_id ) ) {
			cmp_require_manage_options_ajax();
		}
	}

	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	check_ajax_referer( 'cmp_send_student_follow_up_email_' . $student_id, 'nonce' );
	$result = cmp_send_student_follow_up_email_by_id( $student_id );

	if ( ! empty( $result['success'] ) ) {
		wp_send_json_success( $result );
	}

	wp_send_json_error( $result, 400 );
}

/**
 * Checks whether a reminder was already logged for today.
 *
 * @param int    $student_id Student ID.
 * @param int    $batch_id Batch ID.
 * @param string $channel Channel.
 * @return bool
 */
function cmp_reminder_already_logged( $student_id, $batch_id, $channel ) {
	global $wpdb;

	return (bool) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . cmp_table( 'reminders' ) . ' WHERE student_id = %d AND batch_id = %d AND reminder_date = %s AND channel = %s AND status = %s',
			absint( $student_id ),
			absint( $batch_id ),
			current_time( 'Y-m-d' ),
			sanitize_key( $channel ),
			'sent'
		)
	);
}

/**
 * Logs a reminder attempt.
 *
 * @param object $student Student row.
 * @param string $channel Channel.
 * @param string $status Result status.
 * @param string $response_message Provider response.
 * @return void
 */
function cmp_log_reminder( $student, $channel, $status, $response_message = '' ) {
	global $wpdb;

	$wpdb->replace(
		cmp_table( 'reminders' ),
		array(
			'student_id'        => (int) $student->id,
			'batch_id'          => (int) $student->batch_id,
			'reminder_date'     => current_time( 'Y-m-d' ),
			'due_date'          => $student->fee_due_date,
			'channel'           => sanitize_key( $channel ),
			'status'            => sanitize_key( $status ),
			'provider'          => sanitize_key( (string) get_option( 'cmp_notification_provider', 'log_only' ) ),
			'response_message'  => sanitize_textarea_field( $response_message ),
			'created_at'        => cmp_current_datetime(),
		),
		array( '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	do_action(
		'cmp_fee_reminder_logged',
		$student,
		$channel,
		$status,
		$response_message
	);
}

/**
 * Sends a reminder to the configured provider.
 *
 * @param object $student Student row.
 * @param string $channel Channel.
 * @param string $message Message text.
 * @return array
 */
function cmp_send_fee_reminder( $student, $channel, $message ) {
	$provider = sanitize_key( (string) get_option( 'cmp_notification_provider', 'log_only' ) );

	if ( 'email' === $channel ) {
		if ( '' === trim( (string) $student->email ) ) {
			return array(
				'success' => false,
				'message' => __( 'Student email address is missing.', 'class-manager-pro' ),
			);
		}

		$sent = wp_mail(
			sanitize_email( $student->email ),
			cmp_build_fee_reminder_subject( $student ),
			cmp_prepare_email_body( $message ),
			array( 'Content-Type: text/html; charset=UTF-8' )
		);

		return array(
			'success' => (bool) $sent,
			'message' => $sent ? __( 'Email reminder sent.', 'class-manager-pro' ) : __( 'Email reminder could not be sent.', 'class-manager-pro' ),
		);
	}

	if ( '' === trim( (string) $student->phone ) ) {
		return array(
			'success' => false,
			'message' => __( 'Student phone number is missing.', 'class-manager-pro' ),
		);
	}

	if ( 'custom_webhook' !== $provider ) {
		return array(
			'success' => true,
			'message' => __( 'Reminder logged without external delivery.', 'class-manager-pro' ),
		);
	}

	$webhook_url = (string) get_option( 'cmp_notification_webhook_url', '' );

	if ( '' === $webhook_url ) {
		return array(
			'success' => false,
			'message' => __( 'Notification webhook URL is missing.', 'class-manager-pro' ),
		);
	}

	$response = wp_remote_post(
		$webhook_url,
		array(
			'timeout' => 20,
			'headers' => array(
				'Content-Type' => 'application/json',
				'X-CMP-Token'  => (string) get_option( 'cmp_notification_auth_token', '' ),
			),
			'body'    => wp_json_encode(
				array(
					'channel'      => $channel,
					'sender'       => (string) get_option( 'cmp_notification_sender', '' ),
					'student_name' => $student->name,
					'phone'        => $student->phone,
					'email'        => $student->email,
					'class_name'   => $student->class_name,
					'batch_name'   => $student->batch_name,
					'due_date'     => $student->fee_due_date,
					'pending_fee'  => max( 0, (float) $student->total_fee - (float) $student->paid_fee ),
					'payment_link' => $student->razorpay_link,
					'message'      => $message,
				)
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'success' => false,
			'message' => $response->get_error_message(),
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );

	return array(
		'success' => $code >= 200 && $code < 300,
		'message' => wp_remote_retrieve_body( $response ),
	);
}

/**
 * Processes reminder delivery for due and overdue students.
 *
 * @return array
 */
function cmp_process_fee_reminders() {
	$enabled = '1' === (string) get_option( 'cmp_notifications_enabled', get_option( 'cmp_sms_enabled', '0' ) );
	$days    = absint( get_option( 'cmp_reminder_days', 7 ) );
	$targets = $enabled ? cmp_get_fee_reminder_targets( $days ) : array();
	$counts  = array(
		'sent'    => 0,
		'failed'  => 0,
		'skipped' => 0,
	);

	if ( ! $enabled ) {
		return $counts;
	}

	$channels = array( 'email' );

	foreach ( $targets as $student ) {
		foreach ( $channels as $channel ) {
			if ( cmp_reminder_already_logged( (int) $student->id, (int) $student->batch_id, $channel ) ) {
				++$counts['skipped'];
				continue;
			}

			$message = cmp_build_fee_reminder_message( $student, $channel );
			$result  = cmp_send_fee_reminder( $student, $channel, $message );

			if ( ! empty( $result['success'] ) ) {
				cmp_log_reminder( $student, $channel, 'sent', $result['message'] );
				++$counts['sent'];
			} else {
				cmp_log_reminder( $student, $channel, 'failed', $result['message'] );
				++$counts['failed'];
			}
		}
	}

	return $counts;
}

/**
 * Runs scheduled reminder processing.
 */
function cmp_run_scheduled_fee_reminders() {
	cmp_process_fee_reminders();
}

/**
 * Sends reminders immediately from the settings page.
 */
function cmp_handle_send_fee_reminders() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_send_fee_reminders' );

	$counts = cmp_process_fee_reminders();

	cmp_redirect(
		'cmp-settings',
		sprintf(
			/* translators: 1: sent count 2: failed count 3: skipped count */
			__( 'Email reminder run completed. %1$d sent, %2$d failed, %3$d skipped.', 'class-manager-pro' ),
			(int) $counts['sent'],
			(int) $counts['failed'],
			(int) $counts['skipped']
		)
	);
}

/**
 * Schedules the daily institute admission digest report.
 */
function cmp_schedule_daily_institute_digest() {
	if ( ( ! is_admin() && ! wp_doing_cron() ) || get_transient( 'cmp_digest_cron_checked' ) ) {
		return;
	}

	if ( ! wp_next_scheduled( 'cmp_daily_institute_digest_cron' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS * 2, 'daily', 'cmp_daily_institute_digest_cron' );
	}

	set_transient( 'cmp_digest_cron_checked', 1, HOUR_IN_SECONDS );
}

/**
 * Runs the daily institute digest on cron trigger.
 */
function cmp_run_scheduled_daily_digest() {
	cmp_send_daily_institute_digest();
}

/**
 * Handles manual trigger to send the daily digest report immediately.
 */
function cmp_handle_send_daily_digest_now() {
	cmp_require_manage_options();
	check_admin_referer( 'cmp_send_daily_digest_now' );

	$sent = cmp_send_daily_institute_digest( true );

	if ( $sent ) {
		cmp_redirect( 'cmp-settings', __( 'Daily Institute Summary & Admission Report sent successfully.', 'class-manager-pro' ) );
	} else {
		cmp_redirect( 'cmp-settings', __( 'Could not send Daily Digest report. Please verify recipient email in settings.', 'class-manager-pro' ), 'error' );
	}
}

/**
 * Compiles and sends the Daily Institute Summary & Admission Report.
 * Replaces spamming individual emails on every admission with a clean, unified report.
 *
 * @param bool $force Force send regardless of digest toggle.
 * @return bool
 */
function cmp_send_daily_institute_digest( $force = false ) {
	$enabled = (bool) get_option( 'cmp_enable_daily_admission_digest', 1 );
	if ( ! $enabled && ! $force ) {
		return false;
	}

	$recipient = sanitize_email( (string) get_option( 'cmp_digest_recipient_email', get_option( 'admin_email', get_bloginfo( 'admin_email' ) ) ) );
	if ( empty( $recipient ) ) {
		return false;
	}

	global $wpdb;
	$since = gmdate( 'Y-m-d H:i:s', strtotime( '-24 hours' ) );

	$new_students = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT s.*, c.name AS class_name, b.batch_name, (s.total_fee - s.paid_fee) AS remaining_fee
			FROM ' . cmp_table( 'students' ) . ' s
			LEFT JOIN ' . cmp_table( 'classes' ) . ' c ON c.id = s.class_id
			LEFT JOIN ' . cmp_table( 'batches' ) . ' b ON b.id = s.batch_id
			WHERE s.created_at >= %s
			ORDER BY s.id DESC',
			$since
		)
	);

	$today_start = current_time( 'Y-m-d 00:00:00' );
	$today_revenue = (float) $wpdb->get_var(
		$wpdb->prepare(
			'SELECT COALESCE(SUM(' . cmp_payment_reporting_amount_sql( 'payments' ) . '), 0)
			FROM ' . cmp_table( 'payments' ) . ' payments
			WHERE is_deleted = 0 AND payment_date >= %s',
			$today_start
		)
	);

	$total_active = (int) $wpdb->get_var(
		$wpdb->prepare( 'SELECT COUNT(*) FROM ' . cmp_table( 'students' ) . ' WHERE status = %s', 'active' )
	);

	$total_batches = (int) $wpdb->get_var(
		$wpdb->prepare( 'SELECT COUNT(*) FROM ' . cmp_table( 'batches' ) . ' WHERE status = %s', 'active' )
	);

	$site_name = get_bloginfo( 'name' );
	$date_label = current_time( 'M j, Y' );
	$subject = sprintf( __( '[%1$s] Daily Institute Summary & Admission Report - %2$s', 'class-manager-pro' ), $site_name, $date_label );

	ob_start();
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<meta charset="UTF-8">
		<title><?php echo esc_html( $subject ); ?></title>
		<style>
			body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: #f0f4f8; margin: 0; padding: 24px; color: #1e293b; }
			.cmp-digest-container { max-width: 680px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
			.cmp-digest-header { background: linear-gradient(135deg, #1e3a8a, #0284c7); padding: 28px; color: #ffffff; }
			.cmp-digest-header h1 { margin: 0 0 6px; font-size: 22px; font-weight: 700; }
			.cmp-digest-header p { margin: 0; opacity: 0.9; font-size: 14px; }
			.cmp-digest-body { padding: 24px 28px; }
			.cmp-stat-grid { display: flex; gap: 12px; margin-bottom: 24px; }
			.cmp-stat-box { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; text-align: center; }
			.cmp-stat-val { font-size: 22px; font-weight: 700; color: #0f172a; display: block; }
			.cmp-stat-lbl { font-size: 12px; color: #64748b; text-transform: uppercase; font-weight: 600; margin-top: 4px; display: block; }
			.cmp-section-title { font-size: 16px; font-weight: 700; margin: 24px 0 12px; color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px; }
			table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 16px; }
			th { background: #f1f5f9; text-align: left; padding: 10px; font-weight: 600; color: #475569; }
			td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
			.cmp-badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600; }
			.cmp-badge-paid { background: #dcfce7; color: #166534; }
			.cmp-badge-pending { background: #fef3c7; color: #92400e; }
			.cmp-digest-footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 18px 28px; font-size: 12px; color: #64748b; text-align: center; }
		</style>
	</head>
	<body>
		<div class="cmp-digest-container">
			<div class="cmp-digest-header">
				<h1><?php echo esc_html( $site_name ); ?> &bull; Daily Institute Report</h1>
				<p><?php echo esc_html( sprintf( __( 'Summary for %s', 'class-manager-pro' ), $date_label ) ); ?></p>
			</div>
			<div class="cmp-digest-body">
				<div class="cmp-stat-grid">
					<div class="cmp-stat-box">
						<span class="cmp-stat-val"><?php echo esc_html( count( $new_students ) ); ?></span>
						<span class="cmp-stat-lbl"><?php esc_html_e( 'New Admissions', 'class-manager-pro' ); ?></span>
					</div>
					<div class="cmp-stat-box">
						<span class="cmp-stat-val"><?php echo esc_html( cmp_format_money( $today_revenue ) ); ?></span>
						<span class="cmp-stat-lbl"><?php esc_html_e( 'Today Revenue', 'class-manager-pro' ); ?></span>
					</div>
					<div class="cmp-stat-box">
						<span class="cmp-stat-val"><?php echo esc_html( $total_active ); ?></span>
						<span class="cmp-stat-lbl"><?php esc_html_e( 'Active Students', 'class-manager-pro' ); ?></span>
					</div>
					<div class="cmp-stat-box">
						<span class="cmp-stat-val"><?php echo esc_html( $total_batches ); ?></span>
						<span class="cmp-stat-lbl"><?php esc_html_e( 'Active Batches', 'class-manager-pro' ); ?></span>
					</div>
				</div>

				<div class="cmp-section-title"><?php esc_html_e( 'New Admissions (Past 24 Hours)', 'class-manager-pro' ); ?></div>
				<?php if ( ! empty( $new_students ) ) : ?>
					<table>
						<thead>
							<tr>
								<th><?php esc_html_e( 'Student Name', 'class-manager-pro' ); ?></th>
								<th><?php esc_html_e( 'Class / Batch', 'class-manager-pro' ); ?></th>
								<th><?php esc_html_e( 'Fee Status', 'class-manager-pro' ); ?></th>
								<th><?php esc_html_e( 'Phone', 'class-manager-pro' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $new_students as $student ) : ?>
								<tr>
									<td><strong><?php echo esc_html( $student->name ); ?></strong></td>
									<td><?php echo esc_html( $student->class_name ); ?><br><small><?php echo esc_html( $student->batch_name ); ?></small></td>
									<td>
										<?php if ( (float) $student->remaining_fee <= 0 ) : ?>
											<span class="cmp-badge cmp-badge-paid"><?php esc_html_e( 'Paid', 'class-manager-pro' ); ?></span>
										<?php else : ?>
											<span class="cmp-badge cmp-badge-pending"><?php echo esc_html( sprintf( __( 'Due %s', 'class-manager-pro' ), cmp_format_money( $student->remaining_fee ) ) ); ?></span>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( $student->phone ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p style="color: #64748b; font-size: 13px;"><?php esc_html_e( 'No new admissions recorded in the past 24 hours.', 'class-manager-pro' ); ?></p>
				<?php endif; ?>

				<div style="text-align: center; margin-top: 24px;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=cmp-dashboard' ) ); ?>" style="display: inline-block; background: #0284c7; color: #ffffff; text-decoration: none; font-weight: 600; padding: 10px 20px; border-radius: 6px; font-size: 13px;">
						<?php esc_html_e( 'Open Class Manager Dashboard', 'class-manager-pro' ); ?> &rarr;
					</a>
				</div>
			</div>
			<div class="cmp-digest-footer">
				<p><?php esc_html_e( 'This daily summary consolidates admissions and institute metrics to keep your inbox clean without missing updates.', 'class-manager-pro' ); ?></p>
				<p><?php esc_html_e( 'You can manage email notifications anytime in Class Manager Pro > Settings.', 'class-manager-pro' ); ?></p>
			</div>
		</div>
	</body>
	</html>
	<?php
	$body = ob_get_clean();

	$sent = wp_mail(
		$recipient,
		$subject,
		$body,
		array( 'Content-Type: text/html; charset=UTF-8' )
	);

	// Also send digest to teachers for their specific assigned batches
	$teachers = get_users( array( 'role__in' => array( 'administrator', 'editor', 'author' ) ) );
	foreach ( $teachers as $teacher ) {
		$teacher_batches = cmp_get_teacher_batches( (int) $teacher->ID );
		if ( empty( $teacher_batches ) ) {
			continue;
		}

		$batch_ids = wp_list_pluck( $teacher_batches, 'id' );
		$teacher_new_students = array_filter(
			$new_students,
			static function ( $st ) use ( $batch_ids ) {
				return in_array( (int) $st->batch_id, $batch_ids, true );
			}
		);

		if ( empty( $teacher_new_students ) ) {
			continue;
		}

		$teacher_subject = sprintf( __( '[%1$s] Your Batch Admission Summary - %2$s', 'class-manager-pro' ), $site_name, $date_label );
		ob_start();
		?>
		<!DOCTYPE html>
		<html>
		<body style="font-family: -apple-system, BlinkMacSystemFont, sans-serif; background: #f8fafc; padding: 20px; color: #1e293b;">
			<div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 24px; border: 1px solid #e2e8f0;">
				<h2 style="margin-top: 0; color: #0f172a;"><?php echo esc_html( sprintf( __( 'Hello %s,', 'class-manager-pro' ), $teacher->display_name ) ); ?></h2>
				<p><?php echo esc_html( sprintf( __( 'Here is your batch admission summary for %s:', 'class-manager-pro' ), $date_label ) ); ?></p>
				<table style="width: 100%; border-collapse: collapse; margin-top: 14px;">
					<thead>
						<tr style="background: #f1f5f9; text-align: left;">
							<th style="padding: 8px;"><?php esc_html_e( 'Student', 'class-manager-pro' ); ?></th>
							<th style="padding: 8px;"><?php esc_html_e( 'Batch', 'class-manager-pro' ); ?></th>
							<th style="padding: 8px;"><?php esc_html_e( 'Phone', 'class-manager-pro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $teacher_new_students as $st ) : ?>
							<tr>
								<td style="padding: 8px; border-bottom: 1px solid #f1f5f9; font-weight: 600;"><?php echo esc_html( $st->name ); ?></td>
								<td style="padding: 8px; border-bottom: 1px solid #f1f5f9;"><?php echo esc_html( $st->batch_name ); ?></td>
								<td style="padding: 8px; border-bottom: 1px solid #f1f5f9;"><?php echo esc_html( $st->phone ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p style="margin-top: 20px; font-size: 12px; color: #64748b;"><?php esc_html_e( 'View your batches and mark attendance anytime in My Classes on the site.', 'class-manager-pro' ); ?></p>
			</div>
		</body>
		</html>
		<?php
		$teacher_body = ob_get_clean();
		wp_mail( $teacher->user_email, $teacher_subject, $teacher_body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}

	return (bool) $sent;
}
