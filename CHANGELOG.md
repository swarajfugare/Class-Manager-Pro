# Changelog

## 4.4.4 - SmartCertify Sync Self-Healing, Legacy Index Cleanup & Exact Validation Match

- **Hardened SmartCertify Code Sync (`includes/smartcertify-integration.php`, `includes/functions.php`, `admin/batches.php`)**:
  - Added automatic detection and cleanup of legacy single-column `UNIQUE` indexes on `wp_smartcertify_codes.code` so multi-batch 6-digit phone codes never fail silently with duplicate key errors.
  - Added dynamic `SHOW COLUMNS` schema mapping + explicit `$wpdb->insert` / `$wpdb->update` error checking so failures are surfaced directly on the Batch → Certificates tab instead of hidden.
  - Synced exact `wp_smartcertify_classes.class_name` and `class_id` across all matching active `wp_smartcertify_batches` rows, matched existing rows strictly by student name before empty-name phone matches, upgraded un-downloaded mismatched codes to last 6 mobile digits, and added automatic self-healing when opening a completed batch's Certificates tab.

## 4.4.3 - Certificate Codes Fixed: Last 6 Mobile Digits & SmartCertify Sync Repair

- **Fixed SmartCertify Code Rejection & Sync Failures (`includes/smartcertify-integration.php`, `includes/functions.php`)**:
  - Switched student certificate codes from broken hyphenated `CMP-B...-S...` strings to the **last 6 digits of the customer's mobile number** (e.g. `543210`), matching SmartCertify's `SmartCert_Helpers::sanitize_code()` alphanumeric check so customers never hit "Invalid code or class" on the download page.
  - Fixed strict MySQL/MariaDB `INSERT INTO wp_smartcertify_codes` failures caused by passing `'last_generated_at' => null` as a `'%s'` empty string during on-demand code assignment on batch completion.
  - Scoped code existence lookups strictly to `batch_id` (removing the cross-batch `OR code = %s` bug) so repeat students enrolling across multiple batches get valid active codes in every batch, and automatically upgraded legacy `CMP-B...` codes to 6-digit phone codes.
  - Synced `is_active = 1`, `teacher_name`, `teacher_signature_id`, and `teacher_signature_url` into `wp_smartcertify_batches`, flushed dashboard/batch caches when marking a batch complete, and automatically synced late student additions in already-completed batches.

## 4.4.2 - Non-Blocking Batch Import Payment Workspace & Razorpay CPU Optimization

- **Instant Batch Import Payment Screen Opening (`admin/batches.php`, `admin/razorpay-import.php`, `assets/js/admin.js`)**:
  - Separated the batch page's **Import CSV / Excel** link from the `razorpay_page_id` query parameter so opening CSV/Excel import from any batch loads instantaneously with zero Razorpay API requests.
  - Made Razorpay payment preview loading non-blocking via `wp_ajax_cmp_fetch_razorpay_preview` + 120-second `cmp_rzp_prev_v1_*` transient caching so opening **Preview Payments** renders immediately without stalling PHP workers or triggering 503 timeouts.
- **Eliminated PHP CPU & Blocking HTTP Loops During Razorpay Scanning (`includes/functions.php`)**:
  - Added static memoization to `cmp_normalize_razorpay_page_reference()` and bounded per-payment JSON caching in `cmp_payment_matches_reference_or_title()` so `wp_json_encode()` never runs multiple times per payment inside loops.
  - Indexed `cmp_get_all_razorpay_payment_pages()` results (`count=100`, 15-minute transient cache) and memoized batch IDs inside `$db_owned_rows` reconciliation so existing batches never trigger sequential per-batch Razorpay HTTP lookups.
  - Added a 10-second wall-clock scan budget and 4-page cap for UI preview mode while preserving full-page matching accuracy during actual batch imports.

## 4.4.1 - Admin CPU / Memory / 503 Exhaustion Fix & Admin Speed Release

- **Eliminated WordPress User Table OOM / 100% CPU Bomb (`includes/tutor.php`)**:
  - Removed the unbounded role-less `get_users()` fallback in `cmp_get_tutor_instructors()` that loaded every student/subscriber WordPress account into RAM with `get_userdata()` + capability checks on admin screens.
  - Replaced with a staff-role-scoped query (`role__in => ['tutor_instructor','administrator','editor','author']`, capped at 200), `cache_users()` preloading, static per-request caching, and a 5-minute `cmp_tutor_instructors_v1` transient cache.
- **Cached Uncached Heavy Admin Aggregates & Preloaded Batch Lookups (`includes/functions.php`, `admin/`)**:
  - Wired `cmp_get_batch_overview_metrics()` and `cmp_get_batches_with_metrics()` through `cmp_get_cached_report_payload()` (invalidated automatically by `cmp_flush_dashboard_cache()` on all saves/imports).
  - Rate-limited the unassigned student `UPDATE` in `cmp_get_dashboard_metrics()` via the 30-minute `cmp_fee_repair_unassigned_lock` transient, and cached extra dashboard card counters (`cmp_dash_extra_v1`), CRM status counters (`cmp_crm_summary_counts` single grouped SQL), and preloaded batch table teacher/course caches.
  - Scoped `admin/settings.php` tab queries (`razorpay`, `integrations`, `logs`) so opening Settings no longer loads teacher lists, admin logs, or SmartCertify checks unnecessarily.
- **Scoped Integration Modules, Zero-dbDelta Patch Upgrades & Deferred Select DOM (`class-manager-pro.php`, `includes/db.php`, `assets/js/admin.js`)**:
  - Added `CMP_SCHEMA_VERSION` so code-only patch updates skip running `13 x dbDelta()` schema diffs on plugin pages and never run upgrades during AJAX.
  - Scoped `razorpay.php`, `smartcertify-integration.php`, and `whatsapp.php` loading strictly to admin screens, CRON, webhooks, or actions that use them.
  - Deferred `.cmp-enhanced-select-options` `<button>` DOM allocation in `assets/js/admin.js` until a searchable dropdown is actually opened.

## 4.4.0 - Production Launch Release: True Lazy-Loading, Strict Razorpay Routing & Zero-Timeout Imports

- **Site-Wide Lightweight Architecture**:
  - Added full on-demand module loading (`cmp_should_load_core_files`, `cmp_load_scoped_admin_files`, `cmp_is_cmp_rest_request`, `cmp_is_public_batch_request`) so frontend pages, Tutor LMS courses, shop pages, Gutenberg REST requests, Heartbeat AJAX, and unrelated wp-admin screens bypass parsing unused core/admin PHP modules (~920 KB core + ~380 KB admin).
  - Moved `cmp_maybe_upgrade()` into bootstrap with a 120s mutex lock and one-time historical backfill flag so `includes/db.php` never loads on routine requests and updates never trigger concurrent 503 stampedes.
  - Optimized admin lists (`admin/batches.php`, `admin/payments.php`, `admin/analytics.php`), table checks (`cmp_table_exists`), teacher menu detection (`cmp_fast_teacher_has_batches`), and `init` cron throttles.
- **Razorpay Real-Time Webhooks & Strict Batch Routing**:
  - Webhook-only real-time sync (`payment.captured`, `order.paid`, `payment_page.paid`, failed attempts to Leads) with automatic transient retry and IPv4 connection tuning.
  - Strictly enforces Payment Page ID matching across pages sharing the same fee (including custom slugs, bulk `/orders` & `/invoices` lookup, non-overflowing DB batch subtraction, pre-overlap registration windows, and automated reclaim across batches without stealing from newer batches).
  - Chunked AJAX Razorpay import (`> 15` payments in 12-payment steps) and bulk realignment eliminating server timeout / `Request failed.` errors.

## 3.6.2 - Deep Server Load Reduction, Anti-Spam Elimination & Direct WhatsApp Student Dispatch

- **Server Load & Database Write Reductions**:
  - Gated teacher console view logging (`batch_viewed`, `student_viewed`) behind 30-minute session transients to eliminate thousands of redundant database writes on page refreshes.
  - Cached schema checks and database table queries, preventing repeated `SHOW TABLES` and `SHOW COLUMNS` lookups across requests.
  - Aggregated multi-card dashboard metrics into unified SQL queries, cutting dashboard database hits by over 70%.
- **Email Anti-Spam Overhaul**:
  - Fixed WordPress core `wp_new_user_notification` to respect `cmp_notify_admin_on_admission` instead of hardcoding `'both'`, stopping automated WordPress registration spam to the admin on every student intake.
  - Added suppression filters for Tutor LMS native instructor and admin notification emails during batch enrollment, preventing teacher email inboxes from flooding with enrollment alerts.
  - Switched individual admission alerts to a consolidated, beautiful Daily Institute Digest Report with real-time in-app dashboard notification logs.
- **Direct Student WhatsApp API & Webhooks**:
  - Added individual one-click "WA API" direct dispatch button in student table rows with instant AJAX feedback.
  - Added "Send WhatsApp (Direct API)" option to student bulk actions for instant mass student notification.
  - Built direct WhatsApp message delivery supporting Meta WhatsApp Cloud API and custom webhook gateways (AiSensy, Wati, UltraMsg, WA-Sender).
- **UI/UX & Frontend Polish**:
  - Fixed `.cmp-action-grid` on Dashboard from rigid 5 columns to responsive auto-fit grid (`minmax(200px, 1fr)`), preventing cramped cards and overflowing text.
  - Balanced public student intake form hero header and summary cards on desktop and mobile.
  - Polished action buttons in table rows with WhatsApp API badge styling.

## 3.6.1 - Server Load Optimization, WhatsApp API & Webhook Suite, Email Anti-Spam & UI/UX Optimization

- **Server Load Optimization**:
  - Gated continuous 1000ms countdown timers so they only execute when countdown elements actually exist in DOM and pause when tab is inactive.
  - Implemented 500ms debouncing and minimum query length checks on live search filters to prevent excessive `admin-ajax.php` requests.
  - Added transient caching with memory layers for heavy database queries (batch overview metrics, student overview metrics, dashboard revenue summaries) with automatic invalidation on updates.
  - Prevented redundant `SHOW COLUMNS` schema inspection queries during public requests, REST requests, and AJAX operations.
- **Email Spam Prevention & Daily Digest**:
  - Replaced per-admission instant email spam with an automated consolidated Daily Institute Digest Report for admin and teachers.
  - Added configurable anti-spam toggles in Settings to keep teacher and admin inboxes clean while maintaining a real-time live audit trail in the dashboard.
- **Direct WhatsApp API & Webhook Suite**:
  - Added `includes/whatsapp.php` supporting Meta WhatsApp Cloud API (Graph API) and Custom WhatsApp Gateway Webhooks (AiSensy, Wati, UltraMsg, WA-Sender).
  - Added incoming Webhook endpoint (`/wp-json/cmp/v1/whatsapp-webhook`) with verification handshake support (hub.challenge) and receipt logging.
  - Automated direct WhatsApp welcome messaging to students upon admission with customizable dynamic tags.
  - Added a live "Send Test Message" diagnostic utility in Settings.
- **UI/UX & Frontend Touch-Up**:
  - Eliminated mobile table breaking and row-collapse overlaps by providing clean, horizontal responsive scrolling with sticky headers.
  - Fixed action buttons in table rows into compact, modern pills to prevent column width explosions.
  - Redesigned public student intake form progress indicator into a sleek, responsive step bar that never wraps jaggedly or overlaps.
  - Prevented toolbar and filter form controls from stretching vertically into infinite columns on smaller screens.

- Added a new Communication Center with Email Center, WhatsApp Center, Campaign Manager, Templates, Automation, History, Statistics, and Settings pages.
- Added reusable communication tables for templates, campaigns, messages, and automation rules without removing any existing features or data tables.
- Added dispatch hooks for student registration, payment recording, fee reminders, batch announcements, and batch completion workflows.
- Added scheduled campaign handling, message history logging, template archiving, and admin/AJAX actions for enterprise communication workflows.
- Fixed a load-time fatal from a duplicated Communication Center page callback and restored the missing template archive handler.
- Kept all admissions, operations, CRM, analytics, Tutor LMS, and Razorpay workflows backward compatible.

## 3.5.0 - Operations Center & Smart Planning System

- Added a new Operations Center module with dashboard, calendar, monthly planner, batch schedule, teacher schedule, marketing planner, business planner, document center, holiday manager, goals, and settings pages.
- Added FullCalendar-backed scheduling with AJAX refreshes, filterable views, event editing, drag-and-drop rescheduling, and ICS export support.
- Added operations data tables for events, documents, and goals so planning records are stored cleanly without changing existing workflows.
- Added reminder processing, notification hooks, and scope-aware teacher/admin access for the new operations screens.
- Preserved existing pages, tables, and business logic while extending the admin experience for production use.

## 3.4.0 - Production Release

- Redesigned the admin experience around workflow-first navigation with clearer Admissions, Academics, Finance, Reports, Teachers, and Settings groupings.
- Added inline AJAX saves and live section refreshes for student, class, batch, payment, attendance, CRM follow-up, and follow-up email actions to reduce full page reloads.
- Improved the dashboard with stronger action-oriented entry points, quick links, and attention-focused admin cues.
- Tightened responsive behavior and admin layout spacing so the plugin feels more usable on smaller screens and in the teacher console.
- Kept all existing pages, features, integrations, and business logic intact while improving stability and interaction speed.

## 3.3.0 - CRM, Reports & Business Intelligence

- Upgraded Interested Students into a mini CRM with follow-up status, next follow-up date, contact attempts, email and WhatsApp status, notes, assigned teacher tracking, and a visible activity timeline.
- Added advanced CRM exports for all records, filtered records, selected rows, and status-based subsets with CSV and Excel output support.
- Improved analytics into a business intelligence dashboard with growth, revenue, admissions, payment, lead-source, repeat-student, and comparison widgets.
- Added lead-source analytics, repeat-student reporting, teacher performance insights, top cities, top courses, batch occupancy, and data-quality warning summaries.
- Standardized city normalization while preserving the original city value for reporting and auditing.
- Made email mandatory for student registration across admin admission and public registration flows, while preserving existing duplicate-handling and batch-assignment behavior.

## 3.2.0 - Admission & Registration System Upgrade

- Redesigned the registration workflow so public submissions, admin admissions, imports, and Razorpay-driven enrollments all flow through one shared admission pipeline.
- Improved temporary registration links with creation time, countdown-style remaining validity, manual close handling, and clearer active, expired, closed, and used status labels.
- Expanded permanent registration support for free batches with copy actions, QR code preview, registration totals, last registration timestamps, and link status reporting.
- Added duplicate-safe student matching across email and mobile so existing students are reused and assigned to the selected batch instead of creating duplicates.
- Added batch capacity enforcement with optional admin override support for manual admissions and clearer batch-full feedback.
- Added a batch admissions dashboard with registration overview cards, link summaries, and searchable registration history.
- Upgraded the public registration form with a clearer progress indicator and a more professional success screen.
- Expanded admission notifications so student, admin, and teacher emails reuse the existing notification stack after successful registration.

## 3.1.0 - Critical Stability & Razorpay Update

- Fixed Razorpay payment accounting so the stored values now represent student fee, Razorpay commission, and net amount received separately.
- Updated dashboard, analytics, teacher reporting, payment views, CSV export, and Razorpay import previews to use net revenue calculations.
- Added a permanent registration link option for free batches and kept paid batches on temporary secure links.
- Reworked the public registration flow so successful submissions always land on a professional confirmation page.
- Improved Razorpay import error handling and summary messaging for imported, skipped, duplicate, and failed records.
- Refined public registration and admin workspace presentation for clearer workflows.
