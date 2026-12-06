<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cmp_smartcertify_is_available() {
	return defined( 'SMARTCERTIFY_VERSION' ) || function_exists( 'smartcertify_enqueue_assets' ) || function_exists( 'smartcertify_cmp_is_available' );
}

function cmp_smartcertify_get_version() {
	return defined( 'SMARTCERTIFY_VERSION' ) ? SMARTCERTIFY_VERSION : '';
}

function cmp_smartcertify_is_enabled() {
	return '1' === (string) get_option( 'cmp_smartcertify_integration_enabled', '0' );
}

function cmp_smartcertify_get_last_sync_status() {
	$status = sanitize_text_field( (string) get_option( 'cmp_smartcertify_last_sync_status', '' ) );
	return '' !== $status ? $status : __( 'Not started', 'class-manager-pro' );
}

function cmp_smartcertify_get_connection_status() {
	if ( ! cmp_smartcertify_is_available() ) {
		return array(
			'state' => 'missing',
			'label' => __( 'SmartCertify not detected', 'class-manager-pro' ),
		);
	}

	if ( ! cmp_smartcertify_is_enabled() ) {
		return array(
			'state' => 'disabled',
			'label' => __( 'Integration disabled', 'class-manager-pro' ),
		);
	}

	return array(
		'state' => 'connected',
		'label' => __( 'Ready to sync', 'class-manager-pro' ),
	);
}

function cmp_smartcertify_get_status_summary() {
	$connection = cmp_smartcertify_get_connection_status();

	return array(
		'enabled'          => cmp_smartcertify_is_enabled(),
		'connection_state' => $connection['state'],
		'connection_label' => $connection['label'],
		'plugin_version'   => cmp_smartcertify_get_version() ? cmp_smartcertify_get_version() : __( 'Not detected', 'class-manager-pro' ),
		'last_sync_status' => cmp_smartcertify_get_last_sync_status(),
	);
}

function cmp_smartcertify_get_class_mapping_by_class_id( $class_id ) {
	global $wpdb;

	$class_id = absint( $class_id );
	if ( ! $class_id ) {
		return null;
	}

	$table = $wpdb->prefix . 'smartcertify_integration_mappings';

	return $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM $table WHERE source_system = %s AND source_type = %s AND source_id = %d LIMIT 1",
			'class-manager-pro',
			'class',
			$class_id
		)
	);
}

/**
 * Backward-compatible alias for SmartCertify-side integration code.
 *
 * @param int $class_id Source class ID.
 * @return object|null
 */
function smartcertify_cmp_get_class_mapping_by_class_id( $class_id ) {
	return cmp_smartcertify_get_class_mapping_by_class_id( $class_id );
}

function cmp_smartcertify_get_batch_auto_summary( $batch_id ) {
	global $wpdb;

	$batch_id = absint( $batch_id );
	if ( ! $batch_id || ! cmp_smartcertify_is_available() ) {
		return array(
			'generated_count' => 0,
			'queue_status'    => __( 'Not connected', 'class-manager-pro' ),
			'pending_count'   => 0,
			'processing_count'=> 0,
			'failed_count'    => 0,
		);
	}

	$auto_table = $wpdb->prefix . 'smartcertify_auto_certificates';
	$queue_table = $wpdb->prefix . 'smartcertify_auto_certificate_queue';

	$generated_count = 0;
	$pending_count   = 0;
	$processing_count = 0;
	$failed_count    = 0;
	$queue_status    = __( 'Not queued', 'class-manager-pro' );

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $auto_table ) ) ) === $auto_table ) {
		$generated_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM $auto_table WHERE source_system = %s AND source_batch_id = %d",
				'class-manager-pro',
				$batch_id
			)
		);
	}

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $queue_table ) ) ) === $queue_table ) {
		$pending_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM $queue_table WHERE source_system = %s AND source_batch_id = %d AND status = %s",
				'class-manager-pro',
				$batch_id,
				'pending'
			)
		);
		$processing_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM $queue_table WHERE source_system = %s AND source_batch_id = %d AND status = %s",
				'class-manager-pro',
				$batch_id,
				'processing'
			)
		);
		$failed_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM $queue_table WHERE source_system = %s AND source_batch_id = %d AND status = %s",
				'class-manager-pro',
				$batch_id,
				'failed'
			)
		);

		$queue_row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $queue_table WHERE source_system = %s AND source_batch_id = %d ORDER BY id DESC LIMIT 1",
				'class-manager-pro',
				$batch_id
			)
		);

		if ( $queue_row ) {
			$queue_status = ucfirst( sanitize_text_field( $queue_row->status ) );
		}
	}

	return array(
		'generated_count'  => $generated_count,
		'queue_status'     => $queue_status,
		'pending_count'    => $pending_count,
		'processing_count' => $processing_count,
		'failed_count'     => $failed_count,
	);
}

function cmp_smartcertify_request_generate_again( $batch_id ) {
	$batch_id = absint( $batch_id );
	$batch = cmp_get_batch( $batch_id );

	if ( ! $batch ) {
		return new WP_Error( 'cmp_batch_missing', __( 'Batch not found.', 'class-manager-pro' ) );
	}

	if ( 'completed' !== (string) $batch->status ) {
		return new WP_Error( 'cmp_batch_not_completed', __( 'Certificates can only be generated again for completed batches.', 'class-manager-pro' ) );
	}

	if ( ! cmp_smartcertify_is_available() ) {
		return new WP_Error( 'cmp_smartcertify_missing', __( 'SmartCertify is not available on this site.', 'class-manager-pro' ) );
	}

	if ( function_exists( 'smartcertify_cmp_auto_request_regenerate_batch' ) ) {
		$result = smartcertify_cmp_auto_request_regenerate_batch( $batch_id );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return true;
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
			'manual_retry'  => true,
			'force'         => true,
			'timestamp'     => current_time( 'mysql' ),
		)
	);

	return true;
}

/**
 * Helper to get all students of a batch safely.
 *
 * @param int $batch_id Batch ID.
 * @return array Array of student objects.
 */
function cmp_get_batch_students( $batch_id ) {
	if ( function_exists( 'cmp_get_students' ) ) {
		return cmp_get_students( array( 'batch_id' => absint( $batch_id ) ) );
	}
	global $wpdb;
	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM " . cmp_table( 'students' ) . " WHERE batch_id = %d ORDER BY name ASC",
			absint( $batch_id )
		)
	);
}

/**
 * Generates the student certificate code from the last 6 digits of their mobile number.
 * Falls back to an alphanumeric code without hyphens only if phone has fewer than 6 digits
 * or collides with another student in the same batch.
 *
 * @param object $student    Student row.
 * @param int    $batch_id   Batch ID.
 * @param array  $used_codes Optional map of upper-cased codes already used in this batch.
 * @return string
 */
function cmp_generate_student_certificate_code( $student, $batch_id = 0, $used_codes = array() ) {
	$batch_id   = absint( $batch_id );
	$student_id = isset( $student->id ) ? absint( $student->id ) : 0;
	$digits     = preg_replace( '/\D+/', '', isset( $student->phone ) ? (string) $student->phone : '' );
	$fallback   = 'CMPB' . $batch_id . 'S' . $student_id;
	$candidates = array();

	if ( strlen( $digits ) >= 6 ) {
		$candidates[] = substr( $digits, -6 );
		if ( strlen( $digits ) >= 8 ) {
			$candidates[] = substr( $digits, -8 );
		}
		if ( strlen( $digits ) > 8 ) {
			$candidates[] = $digits;
		}
		$candidates[] = substr( $digits, -6 ) . $student_id;
	}

	$candidates[] = $fallback;

	foreach ( $candidates as $candidate ) {
		$clean = preg_replace( '/[^0-9A-Za-z]/', '', (string) $candidate );
		if ( '' === $clean ) {
			continue;
		}
		$key = strtoupper( $clean );
		if ( empty( $used_codes ) || ! isset( $used_codes[ $key ] ) ) {
			return $clean;
		}
	}

	return $fallback . substr( md5( $batch_id . ':' . $student_id ), 0, 4 );
}

/**
 * Checks whether an existing certificate code uses the legacy broken hyphenated CMP format.
 *
 * @param string $code Stored certificate code.
 * @return bool
 */
function cmp_smartcertify_is_legacy_broken_code( $code ) {
	$code = trim( (string) $code );
	return '' === $code || false !== strpos( $code, '-' ) || 1 === preg_match( '/^CMP-?B\d+-?S\d+$/i', $code );
}

function cmp_smartcertify_normalize_label( $value ) {
	$decoded = wp_specialchars_decode( (string) $value, ENT_QUOTES );
	$decoded = preg_replace( '/\s+/', ' ', trim( $decoded ) );
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $decoded ) : strtolower( $decoded );
}

/**
 * Looks up existing SmartCertify class and batch IDs matching a CMP batch without creating rows.
 *
 * @param object $batch CMP batch object.
 * @return array{sc_class_id:int,sc_batch_id:int,sc_batch_ids:array,sc_class_name:string}
 */
function cmp_smartcertify_resolve_batch_ids( $batch ) {
	global $wpdb;

	$sc_class_id   = 0;
	$sc_batch_id   = 0;
	$sc_batch_ids  = array();
	$sc_class_name = (string) $batch->class_name;
	$classes_table = $wpdb->prefix . 'smartcertify_classes';
	$batches_table = $wpdb->prefix . 'smartcertify_batches';

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $classes_table ) ) ) !== $classes_table ) {
		return array( 'sc_class_id' => 0, 'sc_batch_id' => 0, 'sc_batch_ids' => array(), 'sc_class_name' => $sc_class_name );
	}

	$target_class_norm = cmp_smartcertify_normalize_label( $batch->class_name );
	$class_row         = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, class_name FROM $classes_table WHERE LOWER(TRIM(class_name)) = LOWER(TRIM(%s)) ORDER BY id ASC LIMIT 1",
			(string) $batch->class_name
		)
	);
	if ( ! $class_row && '' !== $target_class_norm ) {
		foreach ( (array) $wpdb->get_results( "SELECT id, class_name FROM $classes_table ORDER BY id ASC" ) as $c_cand ) {
			if ( cmp_smartcertify_normalize_label( $c_cand->class_name ) === $target_class_norm ) {
				$class_row = $c_cand;
				break;
			}
		}
	}

	if ( $class_row ) {
		$sc_class_id   = (int) $class_row->id;
		$sc_class_name = (string) $class_row->class_name;
	}

	if ( $sc_class_id > 0 && $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $batches_table ) ) ) === $batches_table ) {
		$target_batch_norm = cmp_smartcertify_normalize_label( $batch->batch_name );
		$batch_rows        = (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, batch_name FROM $batches_table WHERE class_id = %d ORDER BY id ASC",
				$sc_class_id
			)
		);
		foreach ( $batch_rows as $b_cand ) {
			if ( cmp_smartcertify_normalize_label( $b_cand->batch_name ) === $target_batch_norm ) {
				$sc_batch_ids[] = (int) $b_cand->id;
			}
		}
		if ( ! empty( $sc_batch_ids ) ) {
			$sc_batch_id = (int) $sc_batch_ids[0];
		}
	}

	return array(
		'sc_class_id'   => $sc_class_id,
		'sc_batch_id'   => $sc_batch_id,
		'sc_batch_ids'  => $sc_batch_ids,
		'sc_class_name' => $sc_class_name,
	);
}

/**
 * Drops any legacy single-column UNIQUE index on `code` alone so multiple batches can share 6-digit codes,
 * and returns the existing columns of wp_smartcertify_codes.
 *
 * @return array<string,bool>
 */
function cmp_smartcertify_ensure_codes_schema_ready() {
	static $columns_cache = null;
	if ( is_array( $columns_cache ) ) {
		return $columns_cache;
	}

	global $wpdb;
	$codes_table = $wpdb->prefix . 'smartcertify_codes';

	$indexes = $wpdb->get_results( "SHOW INDEX FROM $codes_table" );
	if ( is_array( $indexes ) && ! empty( $indexes ) ) {
		$by_key = array();
		foreach ( $indexes as $idx ) {
			if ( empty( $idx->Key_name ) || 'PRIMARY' === $idx->Key_name ) {
				continue;
			}
			$kname = (string) $idx->Key_name;
			if ( ! isset( $by_key[ $kname ] ) ) {
				$by_key[ $kname ] = array(
					'non_unique' => isset( $idx->Non_unique ) ? (int) $idx->Non_unique : 1,
					'cols'       => array(),
				);
			}
			$by_key[ $kname ]['cols'][] = strtolower( (string) ( $idx->Column_name ?? '' ) );
		}
		foreach ( $by_key as $kname => $meta ) {
			if ( 0 === $meta['non_unique'] && array( 'code' ) === $meta['cols'] ) {
				$safe_key = preg_replace( '/[^A-Za-z0-9_]/', '', $kname );
				if ( '' !== $safe_key ) {
					$wpdb->query( "ALTER TABLE $codes_table DROP INDEX `$safe_key`" );
				}
			}
		}
	}

	$cols_map = array();
	$col_rows = $wpdb->get_results( "SHOW COLUMNS FROM $codes_table" );
	if ( is_array( $col_rows ) && ! empty( $col_rows ) ) {
		foreach ( $col_rows as $col_row ) {
			if ( ! empty( $col_row->Field ) ) {
				$cols_map[ strtolower( (string) $col_row->Field ) ] = true;
			}
		}
	}

	$columns_cache = $cols_map;
	return $cols_map;
}

/**
 * Ensures the SmartCertify class and active batch(es) exist (with teacher name & signature synced).
 *
 * @param object $batch     CMP batch object.
 * @param string $now_mysql Current MySQL datetime string.
 * @return array{sc_class_id:int,sc_class_name:string,sc_batch_id:int,sc_batch_ids:array,teacher_name:string,teacher_signature_id:int,teacher_signature_url:string,error:string}
 */
function cmp_smartcertify_ensure_class_and_batch( $batch, $now_mysql = '' ) {
	global $wpdb;

	if ( '' === $now_mysql ) {
		$now_mysql = current_time( 'mysql' );
	}

	$classes_table = $wpdb->prefix . 'smartcertify_classes';
	$batches_table = $wpdb->prefix . 'smartcertify_batches';
	$teacher_uid   = isset( $batch->teacher_user_id ) ? absint( $batch->teacher_user_id ) : 0;
	$sig_data      = function_exists( 'cmp_get_teacher_signature_data' ) ? cmp_get_teacher_signature_data( $teacher_uid ) : array();
	$teacher_name  = ! empty( $sig_data['teacher_name'] ) ? (string) $sig_data['teacher_name'] : ( function_exists( 'cmp_get_teacher_label' ) ? cmp_get_teacher_label( $teacher_uid ) : '' );
	$sig_id        = ! empty( $sig_data['teacher_signature_id'] ) ? absint( $sig_data['teacher_signature_id'] ) : 0;
	$sig_url       = ! empty( $sig_data['teacher_signature_url'] ) ? esc_url_raw( $sig_data['teacher_signature_url'] ) : '';
	$last_error    = '';

	$resolved      = cmp_smartcertify_resolve_batch_ids( $batch );
	$sc_class_id   = (int) $resolved['sc_class_id'];
	$sc_class_name = (string) $resolved['sc_class_name'];

	if ( 0 === $sc_class_id ) {
		$sc_class_name = wp_specialchars_decode( trim( (string) $batch->class_name ), ENT_QUOTES );
		$ins_class     = $wpdb->insert(
			$classes_table,
			array(
				'class_name' => $sc_class_name,
				'created_at' => $now_mysql,
			),
			array( '%s', '%s' )
		);
		if ( false === $ins_class ) {
			$last_error = (string) ( $wpdb->last_error ?? '' );
		} else {
			$sc_class_id = (int) $wpdb->insert_id;
		}
	}

	$sc_batch_id  = 0;
	$sc_batch_ids = array();

	if ( $sc_class_id > 0 ) {
		$target_batch_norm = cmp_smartcertify_normalize_label( $batch->batch_name );
		$matching_batches  = array();
		$exact_batches     = (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $batches_table WHERE class_id = %d ORDER BY id ASC",
				$sc_class_id
			)
		);
		foreach ( $exact_batches as $b_cand ) {
			if ( cmp_smartcertify_normalize_label( $b_cand->batch_name ) === $target_batch_norm ) {
				$matching_batches[] = $b_cand;
			}
		}

		if ( ! empty( $matching_batches ) ) {
			foreach ( $matching_batches as $existing_sc_batch ) {
				$bid_item       = (int) $existing_sc_batch->id;
				$sc_batch_ids[] = $bid_item;
				$batch_updates  = array();
				$batch_formats  = array();

				if ( empty( $existing_sc_batch->is_active ) ) {
					$batch_updates['is_active'] = 1;
					$batch_formats[]            = '%d';
				}
				if ( '' !== $teacher_name && empty( $existing_sc_batch->teacher_name ) ) {
					$batch_updates['teacher_name'] = $teacher_name;
					$batch_formats[]               = '%s';
				}
				if ( $sig_id > 0 && empty( $existing_sc_batch->teacher_signature_id ) ) {
					$batch_updates['teacher_signature_id'] = $sig_id;
					$batch_formats[]                       = '%d';
				}
				if ( '' !== $sig_url && empty( $existing_sc_batch->teacher_signature_url ) ) {
					$batch_updates['teacher_signature_url'] = $sig_url;
					$batch_formats[]                        = '%s';
				}

				if ( ! empty( $batch_updates ) ) {
					$wpdb->update(
						$batches_table,
						$batch_updates,
						array( 'id' => $bid_item ),
						$batch_formats,
						array( '%d' )
					);
				}
			}
			$sc_batch_id = (int) $sc_batch_ids[0];
		} else {
			$clean_batch_name = wp_specialchars_decode( trim( (string) $batch->batch_name ), ENT_QUOTES );
			$ins_batch        = $wpdb->insert(
				$batches_table,
				array(
					'class_id'              => $sc_class_id,
					'batch_name'            => $clean_batch_name,
					'teacher_name'          => $teacher_name,
					'teacher_signature_url' => $sig_url,
					'teacher_signature_id'  => $sig_id,
					'is_active'             => 1,
					'created_at'            => $now_mysql,
				),
				array( '%d', '%s', '%s', '%s', '%d', '%d', '%s' )
			);
			if ( false === $ins_batch ) {
				$last_error = (string) ( $wpdb->last_error ?? '' );
			} else {
				$sc_batch_id  = (int) $wpdb->insert_id;
				$sc_batch_ids = array( $sc_batch_id );
			}
		}
	}

	return array(
		'sc_class_id'           => $sc_class_id,
		'sc_class_name'         => $sc_class_name,
		'sc_batch_id'           => $sc_batch_id,
		'sc_batch_ids'          => $sc_batch_ids,
		'teacher_name'          => $teacher_name,
		'teacher_signature_id'  => $sig_id,
		'teacher_signature_url' => $sig_url,
		'error'                 => $last_error,
	);
}

/**
 * Inserts or refreshes a student certificate code row in wp_smartcertify_codes strictly scoped to the batch.
 * Omits NULL datetime values cleanly so strict MySQL/MariaDB never rejects the INSERT.
 *
 * @param int    $sc_class_id        SmartCertify class ID.
 * @param int    $sc_batch_id        SmartCertify batch ID.
 * @param object $batch              CMP batch object.
 * @param object $student            CMP student object.
 * @param string $code               Target certificate code (last 6 mobile digits).
 * @param string $now_mysql          Current MySQL datetime.
 * @param bool   $touch_generated_at Whether to set last_generated_at to $now_mysql.
 * @param string $sc_class_name      Exact SmartCertify class_name matching smartcertify_classes.
 * @return string|WP_Error Effective code saved in wp_smartcertify_codes, or WP_Error on DB write failure.
 */
function cmp_smartcertify_upsert_student_code( $sc_class_id, $sc_batch_id, $batch, $student, $code, $now_mysql, $touch_generated_at = false, $sc_class_name = '' ) {
	global $wpdb;

	$codes_table    = $wpdb->prefix . 'smartcertify_codes';
	$cols_map       = cmp_smartcertify_ensure_codes_schema_ready();
	$target_cname   = '' !== trim( (string) $sc_class_name ) ? (string) $sc_class_name : (string) $batch->class_name;
	$clean_phone    = preg_replace( '/\D+/', '', (string) ( $student->phone ?? '' ) );
	$phone_tail     = strlen( $clean_phone ) >= 6 ? substr( $clean_phone, -10 ) : '';
	$download_limit = max( 1, (int) get_option( 'smartcertify_default_download_limit', 5 ) );

	// 1. Match by student name strictly inside this batch first (never steal a sibling's shared-phone row).
	$existing_code = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, class_id, class_name, code, student_name, download_count, status FROM $codes_table
			 WHERE batch_id = %d
			   AND LOWER(TRIM(student_name)) = LOWER(TRIM(%s))
			 ORDER BY id ASC
			 LIMIT 1",
			$sc_batch_id,
			(string) $student->name
		)
	);

	// 2. Fallback: match by phone only if that row belongs to an unnamed/matching record.
	if ( ! $existing_code && '' !== $phone_tail ) {
		$phone_row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT id, class_id, class_name, code, student_name, download_count, status FROM $codes_table
				 WHERE batch_id = %d AND student_phone LIKE %s
				 ORDER BY id ASC
				 LIMIT 1",
				$sc_batch_id,
				'%' . $wpdb->esc_like( $phone_tail ) . '%'
			)
		);
		if ( $phone_row && '' === trim( (string) $phone_row->student_name ) ) {
			$existing_code = $phone_row;
		}
	}

	if ( ! $existing_code ) {
		// Check unique key collision inside this same batch+class before inserting.
		$collision_id = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM $codes_table WHERE batch_id = %d AND class_name = %s AND code = %s LIMIT 1",
				$sc_batch_id,
				$target_cname,
				$code
			)
		);
		if ( $collision_id > 0 ) {
			$code = cmp_generate_student_certificate_code(
				$student,
				(int) $batch->id,
				array( strtoupper( $code ) => true )
			);
		}

		$candidate_data = array(
			'class_id'       => array( $sc_class_id, '%d' ),
			'batch_id'       => array( $sc_batch_id, '%d' ),
			'class_name'     => array( $target_cname, '%s' ),
			'code'           => array( $code, '%s' ),
			'student_name'   => array( (string) $student->name, '%s' ),
			'student_email'  => array( ! empty( $student->email ) ? (string) $student->email : '', '%s' ),
			'student_phone'  => array( ! empty( $student->phone ) ? (string) $student->phone : '', '%s' ),
			'status'         => array( 'active', '%s' ),
			'download_count' => array( 0, '%d' ),
			'download_limit' => array( $download_limit, '%d' ),
			'created_at'     => array( $now_mysql, '%s' ),
		);
		if ( $touch_generated_at ) {
			$candidate_data['last_generated_at'] = array( $now_mysql, '%s' );
		}

		$insert_data = array();
		$insert_fmt  = array();
		foreach ( $candidate_data as $col_name => $pair ) {
			if ( empty( $cols_map ) || isset( $cols_map[ $col_name ] ) ) {
				$insert_data[ $col_name ] = $pair[0];
				$insert_fmt[]             = $pair[1];
			}
		}

		$ok = $wpdb->insert( $codes_table, $insert_data, $insert_fmt );
		if ( false === $ok ) {
			$db_err = ! empty( $wpdb->last_error ) ? (string) $wpdb->last_error : __( 'Database insert into smartcertify_codes failed.', 'class-manager-pro' );
			return new WP_Error( 'cmp_smartcertify_insert_failed', $db_err );
		}

		return $code;
	}

	$updates    = array();
	$formats    = array();
	$saved_code = (string) $existing_code->code;

	// Upgrade legacy broken hyphenated codes OR any un-downloaded mismatched code to current 6-digit phone code.
	$should_upgrade_code = cmp_smartcertify_is_legacy_broken_code( $saved_code )
		|| ( 0 === (int) $existing_code->download_count && 0 !== strcasecmp( $saved_code, $code ) );

	if ( $should_upgrade_code ) {
		$conflict_id = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM $codes_table WHERE batch_id = %d AND class_name = %s AND code = %s AND id != %d LIMIT 1",
				$sc_batch_id,
				$target_cname,
				$code,
				(int) $existing_code->id
			)
		);
		if ( 0 === $conflict_id ) {
			$updates['code'] = $code;
			$formats[]       = '%s';
			$saved_code      = $code;
		}
	}

	if ( (int) ( $existing_code->class_id ?? 0 ) !== $sc_class_id && ( empty( $cols_map ) || isset( $cols_map['class_id'] ) ) ) {
		$updates['class_id'] = $sc_class_id;
		$formats[]           = '%d';
	}
	if ( '' !== $target_cname && (string) ( $existing_code->class_name ?? '' ) !== $target_cname ) {
		$updates['class_name'] = $target_cname;
		$formats[]             = '%s';
	}
	if ( '' === trim( (string) ( $existing_code->student_name ?? '' ) ) ) {
		$updates['student_name'] = (string) $student->name;
		$formats[]               = '%s';
	}
	if ( 'active' !== strtolower( (string) $existing_code->status ) ) {
		$updates['status'] = 'active';
		$formats[]         = '%s';
	}
	if ( ! empty( $student->phone ) ) {
		$updates['student_phone'] = (string) $student->phone;
		$formats[]                = '%s';
	}
	if ( ! empty( $student->email ) ) {
		$updates['student_email'] = (string) $student->email;
		$formats[]                = '%s';
	}
	if ( $touch_generated_at ) {
		$updates['last_generated_at'] = $now_mysql;
		$formats[]                    = '%s';
	}

	if ( ! empty( $updates ) ) {
		$ok = $wpdb->update(
			$codes_table,
			$updates,
			array( 'id' => (int) $existing_code->id ),
			$formats,
			array( '%d' )
		);
		if ( false === $ok ) {
			$db_err = ! empty( $wpdb->last_error ) ? (string) $wpdb->last_error : __( 'Database update on smartcertify_codes failed.', 'class-manager-pro' );
			return new WP_Error( 'cmp_smartcertify_update_failed', $db_err );
		}
	}

	return $saved_code;
}

/**
 * Returns comprehensive certificate tracking records and logs for all students in a batch.
 * Integrates with SmartCertify tables if present and CMP certificate logs.
 *
 * @param int $batch_id Batch ID.
 * @return array Array with records and metrics.
 */
function cmp_get_batch_certificate_records( $batch_id ) {
	global $wpdb;

	try {
		$batch_id = absint( $batch_id );
		$batch    = cmp_get_batch( $batch_id );
		if ( ! $batch ) {
			return array(
				'records'          => array(),
				'total_students'   => 0,
				'generated_count'  => 0,
				'downloaded_count' => 0,
				'pending_count'    => 0,
			);
		}

		$students = cmp_get_batch_students( $batch_id );
		if ( empty( $students ) ) {
			return array(
				'records'          => array(),
				'total_students'   => 0,
				'generated_count'  => 0,
				'downloaded_count' => 0,
				'pending_count'    => 0,
			);
		}

	// SmartCertify table names
	$codes_table = $wpdb->prefix . 'smartcertify_codes';
	$certs_table = $wpdb->prefix . 'smartcertify_certificates';
	$logs_table  = $wpdb->prefix . 'smartcertify_logs';

	$has_codes_table = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $codes_table ) ) ) === $codes_table;
	$has_certs_table = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $certs_table ) ) ) === $certs_table;
	$has_logs_table  = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $logs_table ) ) ) === $logs_table;

	$sc_batch_ids_meta = cmp_smartcertify_resolve_batch_ids( $batch );
	$sc_batch_id       = (int) $sc_batch_ids_meta['sc_batch_id'];
	$sc_batch_ids      = ! empty( $sc_batch_ids_meta['sc_batch_ids'] ) ? array_map( 'intval', (array) $sc_batch_ids_meta['sc_batch_ids'] ) : array();

	$load_sc_codes = static function ( $target_batch_ids, $fallback_batch_id ) use ( $wpdb, $codes_table ) {
		$map  = array();
		$rows = array();
		if ( ! empty( $target_batch_ids ) ) {
			$placeholders = implode( ',', array_fill( 0, count( $target_batch_ids ), '%d' ) );
			$rows         = (array) $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $codes_table WHERE batch_id IN ($placeholders)", $target_batch_ids ) );
		} else {
			$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $codes_table WHERE batch_id = %d", $fallback_batch_id ) );
		}
		foreach ( $rows as $cr ) {
			$clean_name  = strtolower( trim( (string) $cr->student_name ) );
			$clean_phone = preg_replace( '/\D+/', '', (string) $cr->student_phone );
			if ( ! empty( $cr->code ) ) {
				$map[ 'code_' . strtoupper( trim( (string) $cr->code ) ) ] = $cr;
			}
			if ( $clean_name ) {
				$map[ 'name_' . $clean_name ] = $cr;
			}
			if ( $clean_phone ) {
				$map[ 'phone_' . $clean_phone ] = $cr;
				if ( strlen( $clean_phone ) >= 6 ) {
					$map[ 'phone6_' . substr( $clean_phone, -6 ) ] = $cr;
				}
			}
		}
		return array( $map, $rows );
	};

	$sc_codes  = array();
	$code_rows = array();
	$sc_certs  = array();
	$sc_logs   = array();

	if ( $has_codes_table ) {
		list( $sc_codes, $code_rows ) = $load_sc_codes( $sc_batch_ids, $batch_id );

		// Self-heal once every 15s if batch is completed and SmartCertify is missing codes or has broken CMP-B codes.
		if ( 'completed' === (string) $batch->status && false === get_transient( 'cmp_sc_autosync_' . $batch_id ) ) {
			$needs_sync = empty( $code_rows ) || count( $code_rows ) < count( $students );
			if ( ! $needs_sync ) {
				foreach ( $code_rows as $cr_check ) {
					if ( cmp_smartcertify_is_legacy_broken_code( (string) ( $cr_check->code ?? '' ) ) ) {
						$needs_sync = true;
						break;
					}
				}
			}
			if ( $needs_sync ) {
				set_transient( 'cmp_sc_autosync_' . $batch_id, 1, 15 );
				cmp_auto_generate_batch_certificates( $batch_id, false, true );
				$sc_batch_ids_meta = cmp_smartcertify_resolve_batch_ids( $batch );
				$sc_batch_id       = (int) $sc_batch_ids_meta['sc_batch_id'];
				$sc_batch_ids      = ! empty( $sc_batch_ids_meta['sc_batch_ids'] ) ? array_map( 'intval', (array) $sc_batch_ids_meta['sc_batch_ids'] ) : array();
				list( $sc_codes, $code_rows ) = $load_sc_codes( $sc_batch_ids, $batch_id );
			}
		}
	}

	if ( $has_certs_table ) {
		$cert_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $certs_table WHERE batch_id = %d OR (LOWER(TRIM(class_name)) = LOWER(TRIM(%s)) AND LOWER(TRIM(batch_name)) = LOWER(TRIM(%s))) ORDER BY id DESC",
				$sc_batch_id > 0 ? $sc_batch_id : $batch_id,
				$batch->class_name,
				$batch->batch_name
			)
		);
		foreach ( $cert_rows as $cert ) {
			$clean_name  = strtolower( trim( (string) $cert->student_name ) );
			$clean_phone = preg_replace( '/\D+/', '', (string) $cert->student_phone );
			if ( $clean_name && ! isset( $sc_certs[ 'name_' . $clean_name ] ) ) {
				$sc_certs[ 'name_' . $clean_name ] = $cert;
			}
			if ( $clean_phone && ! isset( $sc_certs[ 'phone_' . $clean_phone ] ) ) {
				$sc_certs[ 'phone_' . $clean_phone ] = $cert;
			}
		}
	}

	if ( $has_logs_table ) {
		$log_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $logs_table WHERE batch_id = %d OR (LOWER(TRIM(class_name)) = LOWER(TRIM(%s)) AND LOWER(TRIM(batch_name)) = LOWER(TRIM(%s))) ORDER BY id DESC",
				$sc_batch_id > 0 ? $sc_batch_id : $batch_id,
				$batch->class_name,
				$batch->batch_name
			)
		);
		foreach ( $log_rows as $lr ) {
			$clean_name = strtolower( trim( (string) $lr->student_name ) );
			if ( $clean_name ) {
				if ( ! isset( $sc_logs[ $clean_name ] ) ) {
					$sc_logs[ $clean_name ] = array();
				}
				$sc_logs[ $clean_name ][] = $lr;
			}
		}
	}

	// CMP internal certificate cache/option
	$cmp_stored_certs = get_option( 'cmp_batch_certs_' . $batch_id, array() );

	$records          = array();
	$code_ready_count = 0;
	$generated_count  = 0;
	$downloaded_count = 0;
	$pending_count    = 0;
	$used_codes       = array();

	foreach ( $students as $st ) {
		$clean_name    = strtolower( trim( (string) $st->name ) );
		$clean_phone   = preg_replace( '/\D+/', '', (string) $st->phone );
		$expected_code = cmp_generate_student_certificate_code( $st, $batch_id, $used_codes );
		$used_codes[ strtoupper( $expected_code ) ] = true;

		// Check SmartCertify matches
		$sc_code = isset( $sc_codes[ 'code_' . strtoupper( $expected_code ) ] )
			? $sc_codes[ 'code_' . strtoupper( $expected_code ) ]
			: ( isset( $sc_codes[ 'phone_' . $clean_phone ] )
				? $sc_codes[ 'phone_' . $clean_phone ]
				: ( isset( $sc_codes[ 'name_' . $clean_name ] )
					? $sc_codes[ 'name_' . $clean_name ]
					: ( strlen( $clean_phone ) >= 6 && isset( $sc_codes[ 'phone6_' . substr( $clean_phone, -6 ) ] ) ? $sc_codes[ 'phone6_' . substr( $clean_phone, -6 ) ] : null ) ) );
		$sc_cert = isset( $sc_certs[ 'phone_' . $clean_phone ] ) ? $sc_certs[ 'phone_' . $clean_phone ] : ( isset( $sc_certs[ 'name_' . $clean_name ] ) ? $sc_certs[ 'name_' . $clean_name ] : null );
		$st_logs = isset( $sc_logs[ $clean_name ] ) ? $sc_logs[ $clean_name ] : array();

		// Check CMP internal fallback
		$cmp_cert = isset( $cmp_stored_certs[ $st->id ] ) ? $cmp_stored_certs[ $st->id ] : null;

		$code             = '';
		$serial           = '';
		$generated_at     = '';
		$download_count   = 0;
		$last_download_at = '';
		$pdf_url          = '';
		$verification_url = '';

		if ( $sc_cert ) {
			$code             = $sc_cert->code;
			$serial           = $sc_cert->serial;
			$generated_at     = $sc_cert->generated_at;
			$verification_url = $sc_cert->verification_url;
			if ( ! empty( $sc_cert->file_path ) ) {
				$upload_dir = wp_upload_dir();
				$pdf_url    = str_replace( $upload_dir['basedir'], $upload_dir['baseurl'], $sc_cert->file_path );
			}
		} elseif ( $sc_code ) {
			$code             = $sc_code->code;
			$download_count   = (int) $sc_code->download_count;
			$generated_at     = $sc_code->last_generated_at ? $sc_code->last_generated_at : $sc_code->created_at;
		}

		if ( $sc_code ) {
			$download_count = max( $download_count, (int) $sc_code->download_count );
		}

		// Count downloads from logs
		if ( ! empty( $st_logs ) ) {
			foreach ( $st_logs as $lg ) {
				if ( in_array( strtolower( (string) $lg->action ), array( 'downloaded', 'download' ), true ) ) {
					$download_count++;
					if ( empty( $last_download_at ) || strtotime( (string) $lg->timestamp ) > strtotime( (string) $last_download_at ) ) {
						$last_download_at = $lg->timestamp;
					}
				}
				if ( empty( $serial ) && ! empty( $lg->serial ) ) {
					$serial = $lg->serial;
				}
				if ( empty( $code ) && ! empty( $lg->code ) ) {
					$code = $lg->code;
				}
			}
		}

		// Apply CMP fallback if present (ignore broken legacy hyphenated CMP-B codes if clean mobile code applies).
		if ( $cmp_cert ) {
			if ( empty( $code ) && ! empty( $cmp_cert['code'] ) && ! cmp_smartcertify_is_legacy_broken_code( $cmp_cert['code'] ) ) {
				$code = $cmp_cert['code'];
			}
			if ( empty( $serial ) && ! empty( $cmp_cert['serial'] ) ) {
				$serial = $cmp_cert['serial'];
			}
			if ( empty( $generated_at ) && ! empty( $cmp_cert['generated_at'] ) ) {
				$generated_at = $cmp_cert['generated_at'];
			}
			if ( empty( $pdf_url ) && ! empty( $cmp_cert['pdf_url'] ) ) {
				$pdf_url = $cmp_cert['pdf_url'];
			}
			if ( ! empty( $cmp_cert['download_count'] ) ) {
				$download_count = max( $download_count, (int) $cmp_cert['download_count'] );
			}
		}

		// Fallback code only when SmartCertify isn't installed or already synced
		if ( ( empty( $code ) || ( cmp_smartcertify_is_legacy_broken_code( $code ) && empty( $pdf_url ) ) ) && ( ! $has_codes_table && ( 'completed' === (string) $batch->status || $cmp_cert ) || $sc_cert || $sc_code ) ) {
			$code = $expected_code;
		}

		// Determine status honestly against wp_smartcertify_codes when SmartCertify is installed
		if ( $download_count > 0 ) {
			$status_key   = 'downloaded';
			$status_label = __( 'Downloaded', 'class-manager-pro' );
			$downloaded_count++;
			$generated_count++;
		} elseif ( ! empty( $pdf_url ) || ( ! empty( $sc_cert ) && ! empty( $sc_cert->serial ) ) || ( ! empty( $cmp_cert['status'] ) && 'generated' === $cmp_cert['status'] && ! empty( $pdf_url ) ) ) {
			$status_key   = 'generated';
			$status_label = __( 'PDF Generated', 'class-manager-pro' );
			$generated_count++;
		} elseif ( $has_codes_table && empty( $sc_code ) && empty( $sc_cert ) ) {
			$status_key   = 'not_generated';
			$status_label = 'completed' === (string) $batch->status
				? __( 'Not Synced to SmartCertify', 'class-manager-pro' )
				: __( 'No Code Assigned', 'class-manager-pro' );
			if ( '' === $code ) {
				$code = $expected_code;
			}
			$pending_count++;
		} elseif ( ! empty( $code ) || ! empty( $sc_code ) || ! empty( $cmp_cert ) || 'completed' === (string) $batch->status ) {
			$status_key   = 'code_ready';
			$status_label = __( 'Code Assigned (On-Demand)', 'class-manager-pro' );
			$code_ready_count++;
		} else {
			$status_key   = 'not_generated';
			$status_label = __( 'No Code Assigned', 'class-manager-pro' );
			$pending_count++;
		}

		// WhatsApp pre-filled share link
		$wa_link = '';
		if ( ! empty( $clean_phone ) ) {
			$phone_full = strlen( $clean_phone ) === 10 ? '91' . $clean_phone : $clean_phone;
			$share_msg  = sprintf(
				/* translators: 1: student name 2: batch name 3: code */
				__( 'Hello %1$s, your certificate for %2$s is ready! Your Certificate Code is: %3$s. You can generate and download your official certificate on demand by entering your mobile number or code on our certificate page.', 'class-manager-pro' ),
				$st->name,
				$batch->batch_name,
				$code ? $code : '-'
			);
			if ( ! empty( $pdf_url ) ) {
				$share_msg .= "\n" . __( 'Download PDF:', 'class-manager-pro' ) . ' ' . $pdf_url;
			}
			$wa_link = 'https://wa.me/' . $phone_full . '?text=' . rawurlencode( $share_msg );
		}

		$records[] = array(
			'student_id'       => (int) $st->id,
			'student_name'     => $st->name,
			'phone'            => $st->phone,
			'email'            => $st->email,
			'status'           => $status_key,
			'status_label'     => $status_label,
			'code'             => $code,
			'serial'           => $serial,
			'generated_at'     => $generated_at,
			'download_count'   => $download_count,
			'last_download_at' => $last_download_at,
			'pdf_url'          => $pdf_url,
			'verification_url' => $verification_url,
			'wa_link'          => $wa_link,
		);
	}

		return array(
			'records'          => $records,
			'total_students'   => count( $students ),
			'code_ready_count' => $code_ready_count,
			'generated_count'  => $generated_count,
			'downloaded_count' => $downloaded_count,
			'pending_count'    => $pending_count,
			'storage_saved'    => max( 0, count( $students ) - $generated_count ),
		);
	} catch ( Throwable $e ) {
		return array(
			'records'          => array(),
			'total_students'   => 0,
			'code_ready_count' => 0,
			'generated_count'  => 0,
			'downloaded_count' => 0,
			'pending_count'    => 0,
			'storage_saved'    => 0,
		);
	}
}

/**
 * Registers certificate codes for all students in a batch for on-demand generation.
 * Generates PDF files only if $force is explicitly true; otherwise only registers codes
 * so no storage is wasted until requested by the customer.
 *
 * @param int  $batch_id       Batch ID.
 * @param bool $force          Force immediate PDF generation in storage.
 * @param bool $on_demand_only Only register codes, do not create PDF files in storage.
 * @return array Result summary.
 */
function cmp_auto_generate_batch_certificates( $batch_id, $force = false, $on_demand_only = true ) {
	global $wpdb;

	try {
		$batch_id = absint( $batch_id );
		$batch    = cmp_get_batch( $batch_id );
		if ( ! $batch ) {
			return array( 'success' => false, 'message' => __( 'Batch not found.', 'class-manager-pro' ), 'generated' => 0 );
		}

		$students = cmp_get_batch_students( $batch_id );
		if ( empty( $students ) ) {
			return array( 'success' => true, 'message' => __( 'No students in this batch.', 'class-manager-pro' ), 'generated' => 0 );
		}

	$now_mysql = current_time( 'mysql' );
	$cmp_stored = get_option( 'cmp_batch_certs_' . $batch_id, array() );
	if ( ! is_array( $cmp_stored ) ) {
		$cmp_stored = array();
	}

	// SmartCertify database tables
	$classes_table = $wpdb->prefix . 'smartcertify_classes';
	$codes_table   = $wpdb->prefix . 'smartcertify_codes';

	$has_sc      = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $codes_table ) ) ) === $codes_table
		&& $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $classes_table ) ) ) === $classes_table;
	$sc_class_id   = 0;
	$sc_class_name = (string) $batch->class_name;
	$sc_batch_id   = 0;
	$sc_batch_ids  = array();
	$sc_sync       = array(
		'teacher_name'          => '',
		'teacher_signature_id'  => 0,
		'teacher_signature_url' => '',
		'error'                 => '',
	);

	if ( $has_sc ) {
		$sc_sync       = cmp_smartcertify_ensure_class_and_batch( $batch, $now_mysql );
		$sc_class_id   = (int) $sc_sync['sc_class_id'];
		$sc_class_name = (string) ( $sc_sync['sc_class_name'] ?? $batch->class_name );
		$sc_batch_id   = (int) $sc_sync['sc_batch_id'];
		$sc_batch_ids  = ! empty( $sc_sync['sc_batch_ids'] ) ? array_map( 'intval', (array) $sc_sync['sc_batch_ids'] ) : ( $sc_batch_id ? array( $sc_batch_id ) : array() );
	}

	$registered_count = 0;
	$generated_count  = 0;
	$failed_count     = 0;
	$first_error      = ! empty( $sc_sync['error'] ) ? (string) $sc_sync['error'] : '';
	$used_codes       = array();

	foreach ( $students as $st ) {
		$student_id = (int) $st->id;
		$code       = cmp_generate_student_certificate_code( $st, $batch_id, $used_codes );
		$serial     = 'SC-' . strtoupper( substr( md5( $batch_id . '-' . $student_id . '-' . $st->name ), 0, 8 ) );
		$pdf_url    = isset( $cmp_stored[ $student_id ]['pdf_url'] ) ? $cmp_stored[ $student_id ]['pdf_url'] : '';
		$student_synced = ! $has_sc;

		// If SmartCertify is present, insert/ensure 6-digit phone code in wp_smartcertify_codes across matching active batch rows.
		if ( $has_sc && $sc_class_id && ! empty( $sc_batch_ids ) ) {
			foreach ( $sc_batch_ids as $target_sc_bid ) {
				$upsert_res = cmp_smartcertify_upsert_student_code(
					$sc_class_id,
					$target_sc_bid,
					$batch,
					$st,
					$code,
					$now_mysql,
					$force && ! $on_demand_only,
					$sc_class_name
				);
				if ( is_wp_error( $upsert_res ) ) {
					$failed_count++;
					if ( '' === $first_error ) {
						$first_error = $upsert_res->get_error_message();
					}
				} else {
					$code           = (string) $upsert_res;
					$student_synced = true;
				}
			}

			// Only generate PDF in storage if explicit bulk PDF generation requested ($force = true and not on_demand_only)
			if ( $student_synced && $force && ! $on_demand_only && class_exists( 'SmartCert_Service' ) ) {
				$issue_res = SmartCert_Service::issue_certificate( array(
					'class_id'              => $sc_class_id,
					'batch_id'              => $sc_batch_id,
					'student_name'          => $st->name,
					'student_email'         => $st->email,
					'student_phone'         => $st->phone,
					'teacher_name'          => $sc_sync['teacher_name'],
					'teacher_signature_id'  => $sc_sync['teacher_signature_id'],
					'teacher_signature_url' => $sc_sync['teacher_signature_url'],
					'code'                  => $code,
					'serial'                => $serial,
					'generated_at'          => $now_mysql,
				) );
				if ( ! is_wp_error( $issue_res ) && is_array( $issue_res ) ) {
					if ( ! empty( $issue_res['serial'] ) ) {
						$serial = $issue_res['serial'];
					}
					if ( ! empty( $issue_res['pdf_url'] ) ) {
						$pdf_url = $issue_res['pdf_url'];
					} elseif ( ! empty( $issue_res['file_path'] ) ) {
						$upload_dir = wp_upload_dir();
						$pdf_url    = str_replace( $upload_dir['basedir'], $upload_dir['baseurl'], $issue_res['file_path'] );
					}
					$generated_count++;
				}
			}
		} elseif ( $has_sc && '' === $first_error ) {
			$failed_count++;
			$first_error = __( 'Could not resolve SmartCertify class or batch ID.', 'class-manager-pro' );
		}

		$used_codes[ strtoupper( $code ) ] = true;

		$current_status = ! empty( $pdf_url )
			? 'generated'
			: ( ! $student_synced
				? 'not_generated'
				: ( isset( $cmp_stored[ $student_id ]['status'] ) && 'downloaded' === $cmp_stored[ $student_id ]['status'] ? 'downloaded' : 'code_ready' ) );

		// Update CMP internal tracking
		$cmp_stored[ $student_id ] = array(
			'student_id'   => $student_id,
			'student_name' => $st->name,
			'code'         => $code,
			'serial'       => $serial,
			'assigned_at'  => $now_mysql,
			'pdf_url'      => $pdf_url,
			'status'       => $current_status,
		);

		if ( $student_synced ) {
			$registered_count++;
		}
	}

	update_option( 'cmp_batch_certs_' . $batch_id, $cmp_stored );

	if ( $failed_count > 0 || '' !== $first_error ) {
		update_option( 'cmp_smartcertify_last_sync_status', 'Error: ' . $first_error );
		update_option( 'cmp_smartcertify_last_sync_error_' . $batch_id, $first_error );
	} else {
		update_option( 'cmp_smartcertify_last_sync_status', sprintf( 'Synced %d code(s) for batch "%s" at %s', $registered_count, $batch->batch_name, $now_mysql ) );
		delete_option( 'cmp_smartcertify_last_sync_error_' . $batch_id );
	}

	// Trigger SmartCertify batch completed hook with on_demand mode so it does NOT generate bulk PDFs
	do_action(
		'cmp_smartcertify_batch_completed',
		array(
			'source_plugin' => 'class-manager-pro',
			'batch_id'      => $batch_id,
			'class_id'      => (int) $batch->class_id,
			'batch_name'    => $batch->batch_name,
			'class_name'    => $batch->class_name,
			'status'        => 'completed',
			'mode'          => $on_demand_only ? 'on_demand' : 'bulk',
			'auto_generate' => ! $on_demand_only,
			'timestamp'     => $now_mysql,
		)
	);

		if ( $failed_count > 0 && 0 === $registered_count ) {
			return array(
				'success'   => false,
				'message'   => sprintf( __( 'Could not sync certificate codes to SmartCertify for batch "%1$s": %2$s', 'class-manager-pro' ), $batch->batch_name, $first_error ),
				'generated' => $generated_count,
				'assigned'  => $registered_count,
			);
		}

		$message = $force && ! $on_demand_only
			? sprintf( __( 'Certificates successfully generated for %d students in batch "%s".', 'class-manager-pro' ), $generated_count, $batch->batch_name )
			: ( $failed_count > 0
				? sprintf( __( 'Assigned %1$d certificate code(s) for batch "%2$s", but %3$d failed (%4$s).', 'class-manager-pro' ), $registered_count, $batch->batch_name, $failed_count, $first_error )
				: sprintf( __( 'Certificate codes assigned for %d students in batch "%s". Ready for on-demand generation.', 'class-manager-pro' ), $registered_count, $batch->batch_name ) );

		return array(
			'success'   => 0 === $failed_count,
			'message'   => $message,
			'generated' => $generated_count,
			'assigned'  => $registered_count,
			'failed'    => $failed_count,
		);
	} catch ( Throwable $e ) {
		return array(
			'success'   => false,
			'message'   => $e->getMessage(),
			'generated' => 0,
			'assigned'  => 0,
		);
	}
}

/**
 * POST action handler to manually assign codes or regenerate certificates for all students in a batch.
 */
function cmp_handle_generate_batch_certificates() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$batch_id = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	check_admin_referer( 'cmp_generate_batch_certificates_' . $batch_id );

	$mode      = isset( $_POST['generate_mode'] ) ? sanitize_key( $_POST['generate_mode'] ) : 'codes_only';
	$force_pdf = 'bulk_pdf' === $mode;

	$res = cmp_auto_generate_batch_certificates( $batch_id, $force_pdf, ! $force_pdf );

	cmp_redirect(
		'cmp-batches',
		$res['message'],
		$res['success'] ? 'success' : 'error',
		array(
			'action' => 'view',
			'id'     => $batch_id,
			'tab'    => 'certificates',
		)
	);
}
add_action( 'admin_post_cmp_generate_batch_certificates', 'cmp_handle_generate_batch_certificates' );

/**
 * POST action handler to generate certificate on demand for a single student.
 */
function cmp_handle_generate_single_student_certificate() {
	if ( function_exists( 'cmp_require_manage_options' ) ) {
		cmp_require_manage_options();
	} elseif ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user.', 'class-manager-pro' ) );
	}

	$student_id = absint( cmp_field( $_POST, 'student_id', 0 ) );
	$batch_id   = absint( cmp_field( $_POST, 'batch_id', 0 ) );
	check_admin_referer( 'cmp_generate_single_cert_' . $student_id );

	$student = cmp_get_student( $student_id );
	$batch   = cmp_get_batch( $batch_id );

	if ( ! $student || ! $batch ) {
		cmp_redirect( 'cmp-batches', __( 'Student or batch not found.', 'class-manager-pro' ), 'error', array( 'action' => 'view', 'id' => $batch_id, 'tab' => 'certificates' ) );
	}

	$now_mysql = current_time( 'mysql' );
	$code      = cmp_generate_student_certificate_code( $student, $batch_id );
	$serial    = 'SC-' . strtoupper( substr( md5( $batch_id . '-' . $student_id . '-' . $student->name ), 0, 8 ) );
	$pdf_url   = '';

	global $wpdb;
	$classes_table = $wpdb->prefix . 'smartcertify_classes';
	$codes_table   = $wpdb->prefix . 'smartcertify_codes';
	$has_sc        = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $codes_table ) ) ) === $codes_table
		&& $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $classes_table ) ) ) === $classes_table;

	if ( $has_sc ) {
		$sc_sync       = cmp_smartcertify_ensure_class_and_batch( $batch, $now_mysql );
		$sc_class_id   = (int) $sc_sync['sc_class_id'];
		$sc_class_name = (string) ( $sc_sync['sc_class_name'] ?? $batch->class_name );
		$sc_batch_id   = (int) $sc_sync['sc_batch_id'];
		$sc_batch_ids  = ! empty( $sc_sync['sc_batch_ids'] ) ? array_map( 'intval', (array) $sc_sync['sc_batch_ids'] ) : ( $sc_batch_id ? array( $sc_batch_id ) : array() );

		if ( $sc_class_id && ! empty( $sc_batch_ids ) ) {
			foreach ( $sc_batch_ids as $target_sc_bid ) {
				$upsert_res = cmp_smartcertify_upsert_student_code( $sc_class_id, $target_sc_bid, $batch, $student, $code, $now_mysql, true, $sc_class_name );
				if ( ! is_wp_error( $upsert_res ) ) {
					$code = (string) $upsert_res;
				}
			}
		}

		// Generate the single certificate on demand
		if ( class_exists( 'SmartCert_Service' ) && $sc_class_id && $sc_batch_id ) {
			$issue_res = SmartCert_Service::issue_certificate( array(
				'class_id'              => $sc_class_id,
				'batch_id'              => $sc_batch_id,
				'student_name'          => $student->name,
				'student_email'         => $student->email,
				'student_phone'         => $student->phone,
				'teacher_name'          => $sc_sync['teacher_name'],
				'teacher_signature_id'  => $sc_sync['teacher_signature_id'],
				'teacher_signature_url' => $sc_sync['teacher_signature_url'],
				'code'                  => $code,
				'serial'                => $serial,
				'generated_at'          => $now_mysql,
			) );
			if ( ! is_wp_error( $issue_res ) && is_array( $issue_res ) ) {
				if ( ! empty( $issue_res['serial'] ) ) {
					$serial = $issue_res['serial'];
				}
				if ( ! empty( $issue_res['pdf_url'] ) ) {
					$pdf_url = $issue_res['pdf_url'];
				} elseif ( ! empty( $issue_res['file_path'] ) ) {
					$upload_dir = wp_upload_dir();
					$pdf_url    = str_replace( $upload_dir['basedir'], $upload_dir['baseurl'], $issue_res['file_path'] );
				}
			}
		}
	}

	$cmp_stored = get_option( 'cmp_batch_certs_' . $batch_id, array() );
	if ( ! is_array( $cmp_stored ) ) {
		$cmp_stored = array();
	}

	$cmp_stored[ $student_id ] = array(
		'student_id'   => $student_id,
		'student_name' => $student->name,
		'code'         => $code,
		'serial'       => $serial,
		'generated_at' => $now_mysql,
		'pdf_url'      => $pdf_url,
		'status'       => ! empty( $pdf_url ) ? 'generated' : 'code_ready',
	);

	update_option( 'cmp_batch_certs_' . $batch_id, $cmp_stored );

	cmp_redirect(
		'cmp-batches',
		sprintf( __( 'Certificate generated on demand for "%s" (Code: %s).', 'class-manager-pro' ), $student->name, $code ),
		'success',
		array(
			'action' => 'view',
			'id'     => $batch_id,
			'tab'    => 'certificates',
		)
	);
}
add_action( 'admin_post_cmp_generate_single_student_certificate', 'cmp_handle_generate_single_student_certificate' );

/**
 * Public handler for on-demand student certificate generation and delivery.
 * When a customer enters their phone number, email, or certificate code,
 * this generates the certificate PDF on-the-fly and returns the download link.
 */
function cmp_handle_public_on_demand_certificate() {
	$identifier = sanitize_text_field( cmp_field( $_POST, 'identifier', cmp_field( $_GET, 'identifier', cmp_field( $_POST, 'search', cmp_field( $_POST, 'phone', cmp_field( $_POST, 'code', '' ) ) ) ) ) );

	if ( '' === $identifier ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your mobile number, email, or certificate code.', 'class-manager-pro' ) ) );
	}

	global $wpdb;
	$clean_phone = preg_replace( '/\D+/', '', $identifier );
	$codes_table = $wpdb->prefix . 'smartcertify_codes';
	$has_sc      = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $codes_table ) ) ) === $codes_table;

	$matched_code = null;

	if ( $has_sc ) {
		$clean_code = preg_replace( '/[^0-9A-Za-z]/', '', (string) $identifier );
		$sql        = "SELECT * FROM $codes_table WHERE status = 'active' AND (code = %s OR code = %s OR LOWER(TRIM(student_name)) = LOWER(TRIM(%s)) OR LOWER(TRIM(student_email)) = LOWER(TRIM(%s))";
		$params     = array( $identifier, $clean_code, $identifier, strtolower( $identifier ) );
		if ( strlen( $clean_phone ) >= 6 ) {
			$sql      .= " OR student_phone LIKE %s";
			$params[] = '%' . $wpdb->esc_like( substr( $clean_phone, -10 ) ) . '%';
		}
		$sql .= ") ORDER BY id DESC LIMIT 1";

		$matched_code = $wpdb->get_row( $wpdb->prepare( $sql, $params ) );
	}

	if ( ! $matched_code ) {
		wp_send_json_error( array( 'message' => __( 'No active certificate found for the entered details. Please check your details or contact support.', 'class-manager-pro' ) ) );
	}

	$now_mysql = current_time( 'mysql' );
	$pdf_url   = '';
	$serial    = 'SC-' . strtoupper( substr( md5( $matched_code->batch_id . '-' . $matched_code->id . '-' . $matched_code->student_name ), 0, 8 ) );

	// Generate certificate on demand via SmartCert_Service
	if ( class_exists( 'SmartCert_Service' ) ) {
		$issue_res = SmartCert_Service::issue_certificate( array(
			'class_id'      => (int) $matched_code->class_id,
			'batch_id'      => (int) $matched_code->batch_id,
			'student_name'  => $matched_code->student_name,
			'student_email' => $matched_code->student_email,
			'student_phone' => $matched_code->student_phone,
			'code'          => $matched_code->code,
			'serial'        => $serial,
			'generated_at'  => $now_mysql,
		) );
		if ( ! is_wp_error( $issue_res ) && is_array( $issue_res ) ) {
			if ( ! empty( $issue_res['pdf_url'] ) ) {
				$pdf_url = $issue_res['pdf_url'];
			} elseif ( ! empty( $issue_res['file_path'] ) ) {
				$upload_dir = wp_upload_dir();
				$pdf_url    = str_replace( $upload_dir['basedir'], $upload_dir['baseurl'], $issue_res['file_path'] );
			}
			if ( ! empty( $issue_res['serial'] ) ) {
				$serial = $issue_res['serial'];
			}
		}
	}

	// Increment download count and update timestamp
	if ( $has_sc ) {
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE $codes_table SET download_count = download_count + 1, last_generated_at = %s WHERE id = %d",
				$now_mysql,
				(int) $matched_code->id
			)
		);

		// Record in logs table if present
		$logs_table = $wpdb->prefix . 'smartcertify_logs';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $logs_table ) ) ) === $logs_table ) {
			$wpdb->insert(
				$logs_table,
				array(
					'batch_id'     => (int) $matched_code->batch_id,
					'class_name'   => $matched_code->class_name,
					'student_name' => $matched_code->student_name,
					'code'         => $matched_code->code,
					'serial'       => $serial,
					'action'       => 'downloaded',
					'timestamp'    => $now_mysql,
				),
				array( '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
			);
		}
	}

	wp_send_json_success(
		array(
			'message'      => __( 'Certificate generated successfully!', 'class-manager-pro' ),
			'student_name' => $matched_code->student_name,
			'class_name'   => $matched_code->class_name,
			'code'         => $matched_code->code,
			'serial'       => $serial,
			'pdf_url'      => $pdf_url,
		)
	);
}
add_action( 'wp_ajax_nopriv_cmp_get_on_demand_certificate', 'cmp_handle_public_on_demand_certificate' );
add_action( 'wp_ajax_cmp_get_on_demand_certificate', 'cmp_handle_public_on_demand_certificate' );
add_action( 'admin_post_nopriv_cmp_get_on_demand_certificate', 'cmp_handle_public_on_demand_certificate' );
add_action( 'admin_post_cmp_get_on_demand_certificate', 'cmp_handle_public_on_demand_certificate' );

/**
 * Automatically ensures a student added/updated inside a completed batch gets their 6-digit code in SmartCertify.
 *
 * @param array $payload Hook payload from cmp_insert_student / cmp_update_student.
 * @return void
 */
function cmp_smartcertify_sync_student_if_batch_completed( $payload ) {
	if ( ! is_array( $payload ) || empty( $payload['batch_id'] ) || empty( $payload['student_id'] ) ) {
		return;
	}

	global $wpdb;
	$batch_id   = absint( $payload['batch_id'] );
	$student_id = absint( $payload['student_id'] );
	$batch      = cmp_get_batch( $batch_id );
	$student    = cmp_get_student( $student_id );

	if ( ! $batch || ! $student || 'completed' !== (string) $batch->status ) {
		return;
	}

	$now_mysql     = current_time( 'mysql' );
	$code          = cmp_generate_student_certificate_code( $student, $batch_id );
	$classes_table = $wpdb->prefix . 'smartcertify_classes';
	$codes_table   = $wpdb->prefix . 'smartcertify_codes';
	$has_sc        = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $codes_table ) ) ) === $codes_table
		&& $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $classes_table ) ) ) === $classes_table;

	if ( $has_sc ) {
		$sc_sync       = cmp_smartcertify_ensure_class_and_batch( $batch, $now_mysql );
		$sc_class_id   = (int) $sc_sync['sc_class_id'];
		$sc_class_name = (string) ( $sc_sync['sc_class_name'] ?? $batch->class_name );
		$sc_batch_ids  = ! empty( $sc_sync['sc_batch_ids'] ) ? array_map( 'intval', (array) $sc_sync['sc_batch_ids'] ) : ( ! empty( $sc_sync['sc_batch_id'] ) ? array( (int) $sc_sync['sc_batch_id'] ) : array() );
		if ( $sc_class_id && ! empty( $sc_batch_ids ) ) {
			foreach ( $sc_batch_ids as $target_sc_bid ) {
				$upsert_res = cmp_smartcertify_upsert_student_code( $sc_class_id, $target_sc_bid, $batch, $student, $code, $now_mysql, false, $sc_class_name );
				if ( ! is_wp_error( $upsert_res ) ) {
					$code = (string) $upsert_res;
				}
			}
		}
	}

	$cmp_stored = get_option( 'cmp_batch_certs_' . $batch_id, array() );
	if ( ! is_array( $cmp_stored ) ) {
		$cmp_stored = array();
	}
	$cmp_stored[ $student_id ] = array(
		'student_id'   => $student_id,
		'student_name' => $student->name,
		'code'         => $code,
		'serial'       => isset( $cmp_stored[ $student_id ]['serial'] ) ? $cmp_stored[ $student_id ]['serial'] : 'SC-' . strtoupper( substr( md5( $batch_id . '-' . $student_id . '-' . $student->name ), 0, 8 ) ),
		'assigned_at'  => $now_mysql,
		'pdf_url'      => isset( $cmp_stored[ $student_id ]['pdf_url'] ) ? $cmp_stored[ $student_id ]['pdf_url'] : '',
		'status'       => ! empty( $cmp_stored[ $student_id ]['pdf_url'] ) ? 'generated' : 'code_ready',
	);
	update_option( 'cmp_batch_certs_' . $batch_id, $cmp_stored );
}
add_action( 'cmp_smartcertify_student_saved', 'cmp_smartcertify_sync_student_if_batch_completed' );
