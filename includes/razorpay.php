<?php
/**
 * Razorpay webhook integration.
 *
 * @package ClassManagerPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for Razorpay webhooks.
 */
class CMP_Razorpay_Webhook {
	/**
	 * Registers REST routes.
	 */
	public static function register_routes() {
		register_rest_route(
			'cmp/v1',
			'/razorpay-webhook',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'handle_webhook' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Handles a Razorpay webhook request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function handle_webhook( WP_REST_Request $request ) {
		$secret = trim( (string) get_option( 'cmp_razorpay_webhook_secret', '' ) );
		$body   = $request->get_body();

		if ( '' === $secret ) {
			cmp_log_event( 'error', 'Razorpay webhook rejected because the secret is missing.' );
			return new WP_Error( 'cmp_webhook_secret_missing', __( 'Webhook secret is not configured.', 'class-manager-pro' ), array( 'status' => 403 ) );
		}

		$signature = $request->get_header( 'x-razorpay-signature' );
		if ( ! $signature && isset( $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ) ) {
			$signature = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ) );
		}
		$expected = hash_hmac( 'sha256', $body, $secret );

		if ( ! $signature || ! hash_equals( $expected, (string) $signature ) ) {
			cmp_log_event( 'error', 'Razorpay webhook signature verification failed.' );
			return new WP_Error( 'cmp_webhook_invalid_signature', __( 'Invalid webhook signature.', 'class-manager-pro' ), array( 'status' => 403 ) );
		}

		$payload = json_decode( $body, true );

		if ( ! is_array( $payload ) ) {
			cmp_log_event( 'error', 'Razorpay webhook payload could not be decoded.' );
			return new WP_Error( 'cmp_webhook_invalid_payload', __( 'Invalid webhook payload.', 'class-manager-pro' ), array( 'status' => 400 ) );
		}

		$payment      = self::extract_payment_entity( $payload );
		$payment_link = self::extract_payment_link_entity( $payload );
		$order        = self::extract_order_entity( $payload );

		if ( empty( $payment ) && empty( $payment_link ) ) {
			cmp_log_event( 'error', 'Razorpay webhook did not include payment data.' );
			return new WP_Error( 'cmp_webhook_payment_missing', __( 'Payment data was not found in webhook payload.', 'class-manager-pro' ), array( 'status' => 400 ) );
		}

		if ( ! self::is_successful_payment_payload( $payload, $payment, $payment_link ) ) {
			self::capture_failed_payment_interest( $payload, $payment, $payment_link, $order );
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => 'Webhook received: non-captured event processed (leads checked).',
				)
			);
		}

		$transaction_id = sanitize_text_field(
			self::first_non_empty(
				array(
					$payment['id'] ?? '',
					$payment_link['payment_id'] ?? '',
					$payment_link['id'] ?? '',
				)
			)
		);

		$existing_payment = '' !== $transaction_id ? cmp_get_payment_by_transaction_id( $transaction_id ) : null;
		if ( $existing_payment && ( ! empty( $existing_payment->is_deleted ) || (int) $existing_payment->batch_id > 0 ) ) {
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => 'Duplicate webhook ignored.',
				)
			);
		}

		$payment_meta          = cmp_razorpay_entity_meta( $payment );
		$payment_customer      = isset( $payment['customer'] ) && is_array( $payment['customer'] ) ? $payment['customer'] : array();
		$payment_link_meta     = cmp_razorpay_entity_meta( $payment_link );
		$payment_link_customer = isset( $payment_link['customer'] ) && is_array( $payment_link['customer'] ) ? $payment_link['customer'] : array();
		$order_meta            = ! empty( $order ) ? cmp_razorpay_entity_meta( $order ) : array();
		$meta                  = array_merge( $order_meta, $payment_link_meta, $payment_meta );

		$name = function_exists( 'cmp_extract_razorpay_full_name' )
			? cmp_extract_razorpay_full_name( $payment, $payment_link )
			: '';
		if ( '' === $name ) {
			$name = self::first_non_empty( array( $meta['full_name'] ?? '', $meta['name'] ?? '', $meta['student_name'] ?? '', $meta['customer_name'] ?? '', $payment['name'] ?? '', $payment['customer_name'] ?? '', $payment_customer['name'] ?? '', $payment_link['customer_name'] ?? '', $payment_link_customer['name'] ?? '' ) );
			if ( '' !== $name && function_exists( 'cmp_prepare_import_student_name' ) ) {
				$name = cmp_prepare_import_student_name( $name );
			}
		}

		$email = sanitize_email( self::first_non_empty( array( $meta['email'] ?? '', $meta['student_email'] ?? '', $meta['customer_email'] ?? '', $payment['email'] ?? '', $payment['customer_email'] ?? '', $payment_customer['email'] ?? '', $payment_link['email'] ?? '', $payment_link['customer_email'] ?? '', $payment_link_customer['email'] ?? '' ) ) );
		$phone = sanitize_text_field( self::first_non_empty( array( $meta['phone'] ?? '', $meta['mobile'] ?? '', $meta['contact'] ?? '', $meta['student_phone'] ?? '', $meta['student_mobile'] ?? '', $payment['contact'] ?? '', $payment['phone'] ?? '', $payment['customer_contact'] ?? '', $payment_customer['contact'] ?? '', $payment_link['contact'] ?? '', $payment_link['customer_contact'] ?? '', $payment_link_customer['contact'] ?? '' ) ) );
		if ( '' !== $phone && function_exists( 'cmp_clean_import_phone_number' ) ) {
			$phone = cmp_clean_import_phone_number( $phone );
		}

		$amount_minor = self::first_non_empty( array( $payment['amount'] ?? '', $payment_link['amount_paid'] ?? '', $payment_link['amount'] ?? '' ) );
		$amount       = self::amount_from_minor_units( $amount_minor );

		if ( $amount <= 0 ) {
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => 'Webhook ignored because no successful paid amount was found.',
				)
			);
		}

		$resolved = self::resolve_batch_for_webhook( $payload, $payment, $payment_link, $order, $meta, $amount, $amount_minor );
		$batch    = $resolved['batch'];
		$batch_id = $resolved['batch_id'];
		$class_id = $resolved['class_id'];

		if ( $batch_id && ! $batch ) {
			$batch = cmp_get_batch( $batch_id );
		}

		// Only accept payment if Razorpay payment page / link ID matches a configured batch
		if ( ! $batch_id || ! $batch ) {
			cmp_log_event(
				'warning',
				'Razorpay webhook payment ignored: no matching batch found.',
				array(
					'transaction_id' => $transaction_id,
					'amount'         => $amount,
					'order_id'       => $payment['order_id'] ?? '',
					'description'    => $payment['description'] ?? '',
					'event'          => $payload['event'] ?? '',
				)
			);
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => 'Payment ignored: No batch found matching this Razorpay Page ID or reference.',
				)
			);
		}

		if ( $batch && ! $class_id ) {
			$class_id = (int) $batch->class_id;
		}

		// Validate batch fee matches payment amount
		$effective_batch_fee = (float) cmp_get_batch_effective_fee( $batch );
		if ( $effective_batch_fee > 0 && abs( $effective_batch_fee - (float) $amount ) >= 0.01 ) {
			cmp_log_event(
				'warning',
				'Razorpay webhook payment ignored due to fee mismatch.',
				array(
					'transaction_id' => $transaction_id,
					'batch_id'       => $batch_id,
					'amount'         => $amount,
					'expected_fee'   => $effective_batch_fee,
				)
			);
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => sprintf( 'Payment ignored: Payment amount (%.2f) does not match batch fee (%.2f).', $amount, $effective_batch_fee ),
				)
			);
		}

		// Reassign orphaned payment (batch_id = 0) to the resolved batch cleanly
		if ( $existing_payment && empty( $existing_payment->is_deleted ) && 0 === (int) $existing_payment->batch_id ) {
			global $wpdb;
			$wpdb->update(
				cmp_table( 'payments' ),
				array(
					'batch_id' => $batch_id,
					'class_id' => $class_id,
				),
				array( 'id' => (int) $existing_payment->id ),
				array( '%d', '%d' ),
				array( '%d' )
			);

			$existing_student_id = (int) $existing_payment->student_id;
			if ( $existing_student_id > 0 ) {
				$wpdb->update(
					cmp_table( 'students' ),
					array(
						'batch_id' => $batch_id,
						'class_id' => $class_id,
					),
					array( 'id' => $existing_student_id, 'batch_id' => 0 ),
					array( '%d', '%d' ),
					array( '%d', '%d' )
				);
				cmp_sync_student_tutor_enrollment( $existing_student_id );
			}

			cmp_flush_dashboard_cache();

			return rest_ensure_response(
				array(
					'success'    => true,
					'student_id' => $existing_student_id,
					'payment_id' => (int) $existing_payment->id,
					'realigned'  => true,
				)
			);
		}

		if ( '' === $name && '' !== $email ) {
			$email_parts = explode( '@', $email );
			$name        = sanitize_text_field( isset( $email_parts[0] ) ? $email_parts[0] : $email );
		}

		if ( '' === $name && '' !== $phone ) {
			$name = $phone;
		}

		if ( '' === $phone ) {
			$phone = '' !== $email ? $email : $transaction_id;
		}

		if ( '' === $name && '' !== $phone ) {
			$name = $phone;
		}

		if ( function_exists( 'cmp_registration_email_is_valid' ) && ! cmp_registration_email_is_valid( $email ) ) {
			$clean_phone = preg_replace( '/\D+/', '', (string) $phone );
			if ( '' !== $clean_phone ) {
				$email = $clean_phone . '@noemail.local';
			} else {
				$clean_pay_id = preg_replace( '/[^A-Za-z0-9_]/', '', (string) $transaction_id );
				$email        = 'student_' . ( '' !== $clean_pay_id ? $clean_pay_id : wp_generate_password( 8, false ) ) . '@noemail.local';
			}
		}

		// Extract city & lead_source cleanly if available in Razorpay form notes
		$city_raw  = '';
		$city_keys = array( 'city', 'student_city', 'city_original', 'town', 'district', 'location', 'address_city', 'गाव', 'शहर', 'गाव/शहर', 'गाव / शहर' );
		foreach ( (array) $meta as $n_key => $n_val ) {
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
		$city_data   = function_exists( 'cmp_normalize_city_name' ) ? cmp_normalize_city_name( $city_raw ) : array( 'original' => $city_raw, 'normalized' => $city_raw );
		$lead_source = function_exists( 'cmp_normalize_lead_source_name' )
			? cmp_normalize_lead_source_name( self::first_non_empty( array( $meta['lead_source'] ?? '', $meta['source'] ?? '' ) ) )
			: '';

		$student_id           = 0;
		$registration_batch   = $batch ? $batch : ( $batch_id ? cmp_get_batch( $batch_id ) : null );
		$registration_payload = array(
			'name'          => $name,
			'phone'         => $phone,
			'email'         => $email,
			'city_original' => $city_data['original'],
			'city'          => $city_data['normalized'],
			'lead_source'   => $lead_source,
		);

		if ( $registration_batch ) {
			$reg_batch_fee = (float) cmp_get_batch_effective_fee( $registration_batch );
			$student_fee   = $reg_batch_fee > 0 ? $reg_batch_fee : ( isset( $meta['total_fee'] ) ? cmp_money_value( $meta['total_fee'] ) : $amount );

			$registration_result = cmp_process_batch_registration(
				$registration_batch,
				$registration_payload,
				array(
					'registration_method'     => 'razorpay_import',
					'registration_source'     => 'razorpay_webhook',
					'allow_capacity_override' => true,
					'send_notifications'      => true,
					'total_fee'               => $student_fee,
					'paid_fee'                => null,
					'status'                  => 'active',
					'notes_prefix'            => __( 'Created by Razorpay webhook.', 'class-manager-pro' ),
				)
			);

			if ( is_wp_error( $registration_result ) ) {
				cmp_log_event( 'error', 'Razorpay webhook student creation failed.', array( 'message' => $registration_result->get_error_message(), 'transaction_id' => $transaction_id ) );
				return new WP_Error( $registration_result->get_error_code(), $registration_result->get_error_message(), array( 'status' => 400 ) );
			}

			$student_id = (int) $registration_result;
		} else {
			$student = $batch_id ? cmp_find_student_in_batch_by_contact( $batch_id, $phone, $email ) : null;

			if ( ! $student ) {
				$student = cmp_find_reusable_import_student( $batch, $name, $email, $phone, $class_id );
			}

			if ( ! $student ) {
				$class = $class_id ? cmp_get_class( $class_id ) : null;
				$fee   = $batch ? cmp_get_batch_effective_fee( $batch ) : ( $class ? (float) $class->total_fee : 0 );

				$student_id = cmp_insert_student(
					array(
						'name'      => $name,
						'phone'     => $phone,
						'email'     => $email,
						'class_id'  => $class_id,
						'batch_id'  => $batch_id,
						'total_fee' => isset( $meta['total_fee'] ) ? cmp_money_value( $meta['total_fee'] ) : $fee,
						'paid_fee'  => 0,
						'status'    => 'active',
						'notes'     => __( 'Created by Razorpay webhook.', 'class-manager-pro' ),
					)
				);

				if ( is_wp_error( $student_id ) ) {
					cmp_log_event( 'error', 'Razorpay webhook student creation failed.', array( 'message' => $student_id->get_error_message(), 'transaction_id' => $transaction_id ) );
					return new WP_Error( $student_id->get_error_code(), $student_id->get_error_message(), array( 'status' => 400 ) );
				}
			} else {
				$student_id = (int) $student->id;
				self::maybe_update_student_assignment( $student, $class_id, $batch_id );
			}
		}

		$payment_date = isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] )
			? wp_date( 'Y-m-d H:i:s', (int) $payment['created_at'] )
			: cmp_current_datetime();

		$result = cmp_insert_payment(
			array(
				'student_id'           => $student_id,
				'class_id'             => $class_id,
				'batch_id'             => $batch_id,
				'amount'               => $amount,
				'apply_gateway_charge' => 1,
				'payment_mode'         => 'razorpay',
				'transaction_id'       => $transaction_id,
				'payment_date'         => $payment_date,
				'allow_overpayment'    => 1,
			)
		);

		if ( is_wp_error( $result ) ) {
			cmp_log_event( 'error', 'Razorpay webhook payment insert failed.', array( 'message' => $result->get_error_message(), 'transaction_id' => $transaction_id ) );
			return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 400 ) );
		}

		cmp_sync_student_tutor_enrollment( $student_id );

		if ( $student_id && $batch_id ) {
			global $wpdb;
			cmp_remove_interested_students_by_contact( $phone, $email, $batch_id, $class_id );
			if ( '' !== $transaction_id ) {
				$wpdb->delete( cmp_table( 'interested_students' ), array( 'transaction_id' => $transaction_id ), array( '%s' ) );
			}
		}

		cmp_flush_dashboard_cache();

		cmp_log_event(
			'info',
			'Razorpay webhook payment imported into batch.',
			array(
				'batch_id'       => $batch_id,
				'student_id'     => $student_id,
				'payment_id'     => (int) $result,
				'transaction_id' => $transaction_id,
				'amount'         => $amount,
			)
		);

		return rest_ensure_response(
			array(
				'success'    => true,
				'student_id' => $student_id,
				'batch_id'   => $batch_id,
				'payment_id' => (int) $result,
			)
		);
	}

	/**
	 * Extracts the order entity from common Razorpay webhook payload shapes.
	 *
	 * @param array $payload Payload.
	 * @return array
	 */
	private static function extract_order_entity( $payload ) {
		if ( isset( $payload['payload']['order']['entity'] ) && is_array( $payload['payload']['order']['entity'] ) ) {
			return $payload['payload']['order']['entity'];
		}

		if ( isset( $payload['order']['entity'] ) && is_array( $payload['order']['entity'] ) ) {
			return $payload['order']['entity'];
		}

		if ( isset( $payload['order'] ) && is_array( $payload['order'] ) ) {
			return $payload['order'];
		}

		return array();
	}

	/**
	 * Resolves the batch matching a Razorpay webhook payment (strictly enforcing page/reference/fee security).
	 *
	 * @param array $payload Full webhook payload.
	 * @param array $payment Payment entity.
	 * @param array $payment_link Payment link entity.
	 * @param array $order Order entity.
	 * @param array $meta Merged metadata notes.
	 * @param float $amount Payment amount in major units.
	 * @param mixed $amount_minor Payment amount in minor units (paise).
	 * @return array{batch: object|null, batch_id: int, class_id: int}
	 */
	private static function resolve_batch_for_webhook( $payload, $payment, $payment_link, $order, $meta, $amount, $amount_minor = 0 ) {
		$batch    = null;
		$batch_id = isset( $meta['batch_id'] ) ? absint( $meta['batch_id'] ) : 0;
		$class_id = isset( $meta['class_id'] ) ? absint( $meta['class_id'] ) : 0;

		if ( ! $batch_id ) {
			$batch_token = self::first_non_empty( array( $meta['batch_token'] ?? '', $meta['cmp_batch_token'] ?? '', $meta['public_token'] ?? '' ) );
			$batch       = $batch_token ? cmp_get_batch_by_token( $batch_token ) : null;
			$batch_id    = $batch ? (int) $batch->id : 0;
		}

		if ( ! $batch_id ) {
			$context_payload = ! empty( $order ) ? array_merge( $payload, array( 'order' => $order ) ) : $payload;
			$all_references  = cmp_extract_all_razorpay_references( $payment, $payment_link, $context_payload );
			$batch           = cmp_get_batch_by_razorpay_reference( $all_references );
			$batch_id        = $batch ? (int) $batch->id : 0;
		}

		if ( ! $batch_id && ! empty( $payment['payment_link_id'] ) ) {
			$resolved_link = cmp_get_razorpay_payment_link( $payment['payment_link_id'] );
			if ( ! is_wp_error( $resolved_link ) ) {
				$more_refs = cmp_extract_all_razorpay_references( array(), $resolved_link );
				$batch     = cmp_get_batch_by_razorpay_reference( $more_refs );
				$batch_id  = $batch ? (int) $batch->id : 0;
			}
		}

		if ( ! $batch_id && ! empty( $payment['order_id'] ) ) {
			$order_data = ! empty( $order ) && isset( $order['id'] ) && $order['id'] === $payment['order_id']
				? $order
				: cmp_razorpay_api_get( 'orders/' . $payment['order_id'] );
			if ( ! is_wp_error( $order_data ) && is_array( $order_data ) ) {
				$order_refs = cmp_extract_all_razorpay_references( array(), array(), $order_data );
				$batch      = cmp_get_batch_by_razorpay_reference( $order_refs );
				$batch_id   = $batch ? (int) $batch->id : 0;
			}
		}

		if ( ! $batch_id && ! empty( $payment['invoice_id'] ) ) {
			$inv_data = cmp_razorpay_api_get( 'invoices/' . $payment['invoice_id'] );
			if ( ! is_wp_error( $inv_data ) && is_array( $inv_data ) ) {
				$inv_refs = cmp_extract_all_razorpay_references( array(), array(), $inv_data );
				$batch    = cmp_get_batch_by_razorpay_reference( $inv_refs );
				$batch_id = $batch ? (int) $batch->id : 0;
			}
		}

		if ( ! $batch_id ) {
			global $wpdb;
			$configured_batches = $wpdb->get_results(
				"SELECT b.*, c.name AS class_name, c.total_fee AS class_total_fee,
				        COALESCE(NULLIF(b.batch_fee, 0), c.total_fee, 0) AS effective_fee
				FROM " . cmp_table( 'batches' ) . " b
				LEFT JOIN " . cmp_table( 'classes' ) . " c ON c.id = b.class_id
				WHERE ( b.razorpay_page_id IS NOT NULL AND b.razorpay_page_id <> '' )
				   OR ( b.razorpay_link IS NOT NULL AND b.razorpay_link <> '' )
				ORDER BY CASE WHEN b.status = 'active' THEN 0 ELSE 1 END ASC, b.id DESC"
			);

			if ( ! empty( $configured_batches ) ) {
				$possible_title = self::first_non_empty( array( $payment['description'] ?? '', $meta['form_name'] ?? '', $meta['page_title'] ?? '', $meta['page_name'] ?? '', $meta['batch_name'] ?? '', $meta['title'] ?? '' ) );
				$payment_minor  = is_numeric( $amount_minor ) ? (int) $amount_minor : (int) round( (float) $amount * 100 );
				$payment_ts     = isset( $payment['created_at'] ) && is_numeric( $payment['created_at'] ) ? (int) $payment['created_at'] : 0;

				// Check if explicit page ID is present in notes (security guard against cross-page match)
				$p_page_ref = sanitize_text_field(
					self::first_non_empty(
						array(
							$meta['payment_page_id'] ?? '',
							$meta['razorpay_page_id'] ?? '',
							$meta['page_id'] ?? '',
						)
					)
				);

				$active_pl_candidates = array();

				foreach ( $configured_batches as $cb ) {
					$cb_fee = (float) $cb->effective_fee;

					// Mandatory fee match: if batch fee is configured, payment amount must match
					if ( $cb_fee > 0 && (float) $amount > 0 && abs( $cb_fee - (float) $amount ) >= 0.01 ) {
						continue;
					}

					$page_id      = trim( ! empty( $cb->razorpay_page_id ) ? (string) $cb->razorpay_page_id : (string) $cb->razorpay_link );
					$batch_titles = array_filter( array( $cb->batch_name, $cb->class_name, trim( (string) $cb->class_name . ' ' . (string) $cb->batch_name ) ) );

					$page_details = null;
					if ( function_exists( 'cmp_get_cached_razorpay_page_details' ) ) {
						$page_details = cmp_get_cached_razorpay_page_details( $page_id );
						if ( ! empty( $page_details['title'] ) ) {
							$batch_titles[] = $page_details['title'];
						}
						if ( ! empty( $page_details['slug'] ) ) {
							$batch_titles[] = $page_details['slug'];
						}
						if ( ! empty( $page_details['item_titles'] ) && is_array( $page_details['item_titles'] ) ) {
							$batch_titles = array_merge( $batch_titles, $page_details['item_titles'] );
						}
					} elseif ( function_exists( 'cmp_get_cached_razorpay_page_title' ) ) {
						$cached_title = cmp_get_cached_razorpay_page_title( $page_id );
						if ( ! empty( $cached_title ) ) {
							$batch_titles[] = $cached_title;
						}
					}

					$batch_titles = array_values( array_unique( array_filter( $batch_titles ) ) );

					// Priority A: Reference or title matches payment (or order) payload
					if ( cmp_payment_matches_reference_or_title( $payment, $page_id, $batch_titles ) || ( ! empty( $order ) && cmp_payment_matches_reference_or_title( $order, $page_id, $batch_titles ) ) ) {
						$batch    = $cb;
						$batch_id = (int) $cb->id;
						$class_id = (int) $cb->class_id;
						break;
					}

					if ( '' !== $possible_title ) {
						foreach ( $batch_titles as $bt ) {
							if ( strlen( $bt ) >= 3 && ( false !== stripos( $bt, $possible_title ) || false !== stripos( $possible_title, $bt ) ) ) {
								$batch    = $cb;
								$batch_id = (int) $cb->id;
								$class_id = (int) $cb->class_id;
								break 2;
							}
						}
					}

					// Collect active Payment Page candidates for strict live Payment Page verification
					// (when Razorpay omits pl_ ID & title from payment.captured webhook payload)
					if ( 'active' === $cb->status && is_array( $page_details ) && ! empty( $page_details['id'] ) && 0 === stripos( $page_details['id'], 'pl_' ) ) {
						if ( '' !== $p_page_ref && 0 !== strcasecmp( $p_page_ref, $page_details['id'] ) ) {
							continue;
						}
						if ( '' !== $page_details['status'] && 'active' !== $page_details['status'] ) {
							continue;
						}
						if ( ! empty( $page_details['unit_amount'] ) && $payment_minor > 0 && (int) $page_details['unit_amount'] !== $payment_minor ) {
							continue;
						}
						if ( ! empty( $page_details['created_at'] ) && $payment_ts > 0 && $payment_ts < ( (int) $page_details['created_at'] - 120 ) ) {
							continue;
						}
						$active_pl_candidates[] = array(
							'batch'   => $cb,
							'page_id' => $page_details['id'],
						);
					}
				}

				// Priority B: Strict Payment Page verification for webhooks missing page title/ID
				if ( ! $batch_id && ! empty( $active_pl_candidates ) ) {
					$has_udf = isset( $meta['full_name'] ) || isset( $meta['phone'] ) || isset( $meta['email'] ) || isset( $meta['city'] ) || isset( $meta['name'] ) || ! empty( $payment['contact'] ) || ! empty( $payment['email'] );

					if ( $has_udf ) {
						if ( 1 === count( $active_pl_candidates ) ) {
							$matched_cb = $active_pl_candidates[0]['batch'];
							$batch      = $matched_cb;
							$batch_id   = (int) $matched_cb->id;
							$class_id   = (int) $matched_cb->class_id;
						} elseif ( function_exists( 'cmp_get_cached_razorpay_page_details' ) ) {
							// Disambiguate multiple active batches with same fee using live Razorpay quantity_sold vs DB count
							$delta_matches = array();
							foreach ( $active_pl_candidates as $cand ) {
								$live_details = cmp_get_cached_razorpay_page_details( $cand['page_id'], true );
								$qty_sold     = isset( $live_details['quantity_sold'] ) ? (int) $live_details['quantity_sold'] : 0;
								if ( $qty_sold <= 0 ) {
									continue;
								}
								$db_count = (int) $wpdb->get_var(
									$wpdb->prepare(
										"SELECT COUNT(id) FROM " . cmp_table( 'payments' ) . " WHERE batch_id = %d AND payment_mode = 'razorpay' AND is_deleted = 0",
										(int) $cand['batch']->id
									)
								);
								if ( $qty_sold > $db_count ) {
									$delta_matches[] = $cand['batch'];
								}
							}
							if ( 1 === count( $delta_matches ) ) {
								$batch    = $delta_matches[0];
								$batch_id = (int) $batch->id;
								$class_id = (int) $batch->class_id;
							}
						}
					}
				}
			}
		}

		if ( $batch && ! $class_id ) {
			$class_id = (int) $batch->class_id;
		}

		return array(
			'batch'    => $batch,
			'batch_id' => $batch_id,
			'class_id' => $class_id,
		);
	}

	/**
	 * Extracts the payment entity from common Razorpay payload shapes.
	 *
	 * @param array $payload Payload.
	 * @return array
	 */
	private static function extract_payment_entity( $payload ) {
		if ( isset( $payload['payload']['payment']['entity'] ) && is_array( $payload['payload']['payment']['entity'] ) ) {
			return $payload['payload']['payment']['entity'];
		}

		if ( isset( $payload['payment']['entity'] ) && is_array( $payload['payment']['entity'] ) ) {
			return $payload['payment']['entity'];
		}

		if ( isset( $payload['payment'] ) && is_array( $payload['payment'] ) ) {
			return $payload['payment'];
		}

		return isset( $payload['id'], $payload['amount'] ) ? $payload : array();
	}

	/**
	 * Extracts the payment link entity from common Razorpay payload shapes.
	 *
	 * @param array $payload Payload.
	 * @return array
	 */
	private static function extract_payment_link_entity( $payload ) {
		if ( isset( $payload['payload']['payment_link']['entity'] ) && is_array( $payload['payload']['payment_link']['entity'] ) ) {
			return $payload['payload']['payment_link']['entity'];
		}

		if ( isset( $payload['payment_link']['entity'] ) && is_array( $payload['payment_link']['entity'] ) ) {
			return $payload['payment_link']['entity'];
		}

		if ( isset( $payload['payment_link'] ) && is_array( $payload['payment_link'] ) ) {
			return $payload['payment_link'];
		}

		if ( isset( $payload['id'] ) && is_scalar( $payload['id'] ) && 0 === strpos( (string) $payload['id'], 'plink_' ) ) {
			return $payload;
		}

		return array();
	}

	/**
	 * Confirms that the webhook represents a completed payment.
	 *
	 * @param array $payload Payload.
	 * @param array $payment Payment entity.
	 * @param array $payment_link Payment link entity.
	 * @return bool
	 */
	private static function is_successful_payment_payload( $payload, $payment, $payment_link ) {
		$event          = isset( $payload['event'] ) && is_scalar( $payload['event'] ) ? strtolower( (string) $payload['event'] ) : '';
		$payment_status = isset( $payment['status'] ) && is_scalar( $payment['status'] ) ? strtolower( (string) $payment['status'] ) : '';
		$link_status    = isset( $payment_link['status'] ) && is_scalar( $payment_link['status'] ) ? strtolower( (string) $payment_link['status'] ) : '';
		$amount_paid    = isset( $payment_link['amount_paid'] ) && is_numeric( $payment_link['amount_paid'] ) ? (float) $payment_link['amount_paid'] : 0;
		$captured       = ! isset( $payment['captured'] ) || true === filter_var( $payment['captured'], FILTER_VALIDATE_BOOLEAN );

		if ( false !== strpos( $event, 'failed' ) || false !== strpos( $event, 'cancelled' ) || false !== strpos( $event, 'expired' ) ) {
			return false;
		}

		if ( in_array( $payment_status, array( 'failed', 'created', 'refunded', 'refund_pending' ), true ) ) {
			return false;
		}

		if ( in_array( $link_status, array( 'created', 'issued', 'cancelled', 'expired' ), true ) ) {
			return false;
		}

		if ( ! empty( $payment ) ) {
			$is_success_state = in_array( $payment_status, array( 'captured', 'paid', 'authorized' ), true ) || $captured;
			if ( ! $is_success_state ) {
				return false;
			}

			return in_array( $event, array( 'payment.captured', 'payment_link.paid', 'order.paid' ), true ) || $is_success_state;
		}

		if ( ! empty( $payment_link ) ) {
			return ( 'payment_link.paid' === $event || 'paid' === $link_status ) && $amount_paid > 0;
		}

		return false;
	}

	/**
	 * Stores failed Razorpay webhook attempts in the interested student list.
	 *
	 * @param array $payload Webhook payload.
	 * @param array $payment Payment entity.
	 * @param array $payment_link Payment Link entity.
	 * @param array $order Order entity.
	 * @return void
	 */
	private static function capture_failed_payment_interest( $payload, $payment, $payment_link, $order = array() ) {
		$event          = isset( $payload['event'] ) && is_scalar( $payload['event'] ) ? strtolower( (string) $payload['event'] ) : '';
		$payment_status = isset( $payment['status'] ) && is_scalar( $payment['status'] ) ? strtolower( (string) $payment['status'] ) : '';
		$link_status    = isset( $payment_link['status'] ) && is_scalar( $payment_link['status'] ) ? strtolower( (string) $payment_link['status'] ) : '';
		$captured       = isset( $payment['captured'] ) && true === filter_var( $payment['captured'], FILTER_VALIDATE_BOOLEAN );

		// If this is a captured or paid transaction, it must not be routed to failed leads
		if ( in_array( $payment_status, array( 'captured', 'paid', 'authorized' ), true ) || $captured || 'paid' === $link_status ) {
			return;
		}

		$is_failed = false !== strpos( $event, 'failed' ) || false !== strpos( $event, 'cancelled' ) || false !== strpos( $event, 'expired' ) || 'failed' === $payment_status || in_array( $link_status, array( 'cancelled', 'expired' ), true );

		if ( ! $is_failed ) {
			return;
		}

		$payment_meta          = cmp_razorpay_entity_meta( $payment );
		$payment_customer      = isset( $payment['customer'] ) && is_array( $payment['customer'] ) ? $payment['customer'] : array();
		$payment_link_meta     = cmp_razorpay_entity_meta( $payment_link );
		$payment_link_customer = isset( $payment_link['customer'] ) && is_array( $payment_link['customer'] ) ? $payment_link['customer'] : array();
		$order_meta            = ! empty( $order ) ? cmp_razorpay_entity_meta( $order ) : array();
		$meta                  = array_merge( $order_meta, $payment_link_meta, $payment_meta );

		$name = function_exists( 'cmp_extract_razorpay_full_name' )
			? cmp_extract_razorpay_full_name( $payment, $payment_link )
			: '';
		if ( '' === $name ) {
			$name = self::first_non_empty( array( $meta['full_name'] ?? '', $meta['name'] ?? '', $meta['student_name'] ?? '', $payment['name'] ?? '', $payment['customer_name'] ?? '', $payment_customer['name'] ?? '', $payment_link['customer_name'] ?? '', $payment_link_customer['name'] ?? '' ) );
		}
		$email                 = sanitize_email( self::first_non_empty( array( $meta['email'] ?? '', $meta['student_email'] ?? '', $payment['email'] ?? '', $payment_customer['email'] ?? '', $payment_link['email'] ?? '', $payment_link['customer_email'] ?? '', $payment_link_customer['email'] ?? '' ) ) );
		$phone                 = sanitize_text_field( self::first_non_empty( array( $meta['phone'] ?? '', $meta['mobile'] ?? '', $meta['contact'] ?? '', $payment['contact'] ?? '', $payment['phone'] ?? '', $payment_customer['contact'] ?? '', $payment_link['contact'] ?? '', $payment_link['customer_contact'] ?? '', $payment_link_customer['contact'] ?? '' ) ) );
		$transaction_id        = sanitize_text_field( self::first_non_empty( array( $payment['id'] ?? '', $payment_link['payment_id'] ?? '', $payment_link['id'] ?? '' ) ) );
		$amount_minor          = self::first_non_empty( array( $payment['amount'] ?? '', $payment_link['amount_paid'] ?? '', $payment_link['amount'] ?? '' ) );
		$amount                = self::amount_from_minor_units( $amount_minor );
		$payment_status_label  = self::first_non_empty( array( $payment_status, $link_status, $event, 'failed' ) );
		$failure_note          = self::first_non_empty( array( $payment['error_description'] ?? '', $payment['error_code'] ?? '', $payload['event'] ?? '', __( 'Captured from a failed Razorpay webhook attempt.', 'class-manager-pro' ) ) );

		$resolved = self::resolve_batch_for_webhook( $payload, $payment, $payment_link, $order, $meta, $amount, $amount_minor );
		$batch    = $resolved['batch'];
		$batch_id = $resolved['batch_id'];
		$class_id = $resolved['class_id'];

		if ( $batch_id && ! $batch ) {
			$batch = cmp_get_batch( $batch_id );
		}

		if ( $batch && ! $class_id ) {
			$class_id = (int) $batch->class_id;
		}

		if ( '' === $name ) {
			$name = '' !== $email ? $email : ( '' !== $phone ? $phone : $transaction_id );
		}

		if ( '' === $phone && '' === $email ) {
			return;
		}

		if ( $batch_id && ( '' !== $phone || '' !== $email ) ) {
			$enrolled_student = cmp_find_student_in_batch_by_contact( $batch_id, $phone, $email );
			if ( $enrolled_student ) {
				return;
			}
		}

		cmp_record_failed_payment_interest(
			array(
				'name'           => $name,
				'phone'          => $phone,
				'email'          => $email,
				'class_id'       => $class_id,
				'batch_id'       => $batch_id,
				'payment_status' => $payment_status_label,
				'payment_source' => 'razorpay_webhook',
				'attempt_amount' => $amount,
				'transaction_id' => $transaction_id,
				'notes'          => sanitize_text_field( $failure_note ),
				'payment_meta'   => array(
					'event'   => $event,
					'payment' => $payment,
					'link'    => $payment_link,
				),
			)
		);
	}

	/**
	 * Converts Razorpay minor units (paise) to a money value.
	 *
	 * @param mixed $amount Amount in minor units.
	 * @return float
	 */
	private static function amount_from_minor_units( $amount ) {
		if ( ! is_numeric( $amount ) ) {
			return 0;
		}

		return round( (float) $amount / 100, 2 );
	}

	/**
	 * Returns the first non-empty scalar value.
	 *
	 * @param array $values Values.
	 * @return string
	 */
	private static function first_non_empty( $values ) {
		foreach ( $values as $value ) {
			if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				return trim( (string) $value );
			}
		}

		return '';
	}

	/**
	 * Assigns class/batch to an existing student when the webhook provides useful data.
	 *
	 * @param object $student Student row.
	 * @param int    $class_id Class ID.
	 * @param int    $batch_id Batch ID.
	 */
	private static function maybe_update_student_assignment( $student, $class_id, $batch_id ) {
		global $wpdb;

		$updates = array();
		$formats = array();
		$batch   = $batch_id ? cmp_get_batch( $batch_id ) : null;

		if ( $batch && ! $class_id ) {
			$class_id = (int) $batch->class_id;
		}

		if ( empty( $student->class_id ) && $class_id && cmp_get_class( $class_id ) ) {
			$updates['class_id'] = $class_id;
			$formats[]           = '%d';
		}

		$target_class_id = isset( $updates['class_id'] ) ? (int) $updates['class_id'] : (int) $student->class_id;

		if ( $batch && empty( $student->batch_id ) && (int) $batch->class_id === $target_class_id ) {
			$updates['batch_id'] = $batch_id;
			$formats[]           = '%d';
		}

		if ( empty( $student->total_fee ) && $batch ) {
			$updates['total_fee'] = cmp_get_batch_effective_fee( $batch );
			$formats[]            = '%f';
		}

		if ( $updates ) {
			$wpdb->update( cmp_table( 'students' ), $updates, array( 'id' => (int) $student->id ), $formats, array( '%d' ) );
		}
	}
}
