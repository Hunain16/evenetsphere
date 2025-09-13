-- EventSphere Database Export
-- Generated on: 2025-09-13 02:07:17
-- Database: SQLite

PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;

-- Table structure for migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

-- Data for table migrations
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2025_09_09_182538_create_permission_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2025_09_09_182930_add_fields_to_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2025_09_09_183024_create_events_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2025_09_09_183025_create_registrations_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2025_09_09_183026_create_attendance_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2025_09_09_183027_create_certificates_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2025_09_09_183028_create_feedback_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2025_09_09_183045_create_media_gallery_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2025_09_09_183046_create_waitlist_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2025_09_09_183048_create_announcements_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2025_09_09_184527_create_user_saved_media_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2025_09_09_184530_create_event_shares_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2025_09_09_194928_create_notifications_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2025_09_09_200658_add_registration_date_to_registrations_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2024_01_01_000000_create_wishlists_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('19', '2025_09_11_000001_add_verification_code_to_registrations_table', '3');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('20', '2025_09_12_095747_create_event_edit_histories_table', '4');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('21', '2025_09_12_100455_add_moderation_fields_to_media_gallery_table', '5');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('22', '2025_09_12_101524_create_download_histories_table', '6');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('23', '2025_09_12_102322_create_role_change_logs_table', '7');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('24', '2025_09_12_102853_create_settings_table', '7');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('25', '2025_09_12_102901_create_setting_change_logs_table', '7');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('26', '2025_09_12_105303_create_payment_records_table', '8');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('27', '2025_09_12_105609_add_two_factor_fields_to_users_table', '8');

-- Table structure for password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

-- Table structure for sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

-- Data for table sessions
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('xd8NaN6cJ6q6tWNIqkuodXTaSZdtQDrDlnvWJ4o1', '2', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMVNRRVRFaUhqVkNuY2t6cVdsYUtiUjg3YlBlNnFwTFo2SVhuTk9WRCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', '1757728229');
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('ZF6Rj62jlWQewaWf3kf5ZIB6A6pYBfe4heYIYLY7', '2', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMVJDRGxFTzlLZ0ZHZXltRVBwc1RQejNmS2IyVVJLSmF0TDJJT0FKQiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9vcmdhbml6ZXIvZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', '1757729236');
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('uSdSiCYzWrwbU8VYI0v1gtoqgfqXAVW0mKI27x0R', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS2diQ2l4MExsd28xeG1lek16UlBiYk9JT283WFJ2SWpHR3kyY0JaQSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL29yZ2FuaXplci9kYXNoYm9hcmQiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', '1757729222');

-- Table structure for cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

-- Table structure for cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

-- Table structure for jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

-- Table structure for job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

-- Table structure for failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

-- Table structure for permissions
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE "permissions" ("id" integer primary key autoincrement not null, "name" varchar not null, "guard_name" varchar not null, "created_at" datetime, "updated_at" datetime);

-- Data for table permissions
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('1', 'create-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('2', 'edit-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('3', 'delete-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('4', 'view-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('5', 'publish-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('6', 'register-for-events', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('7', 'cancel-registration', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('8', 'view-registrations', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('9', 'manage-registrations', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('10', 'manage-users', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('11', 'view-users', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('12', 'edit-profile', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('13', 'upload-media', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('14', 'manage-media', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('15', 'view-media', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('16', 'issue-certificates', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('17', 'download-certificates', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('18', 'submit-feedback', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('19', 'view-feedback', 'web', '2025-09-09 20:13:04', '2025-09-09 20:13:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('20', 'moderate-feedback', 'web', '2025-09-09 20:13:04', '2025-09-09 20:13:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('21', 'access-admin-panel', 'web', '2025-09-09 20:13:04', '2025-09-09 20:13:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('22', 'view-analytics', 'web', '2025-09-09 20:13:04', '2025-09-09 20:13:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('23', 'manage-announcements', 'web', '2025-09-09 20:13:04', '2025-09-09 20:13:04');

-- Table structure for roles
DROP TABLE IF EXISTS `roles`;
CREATE TABLE "roles" ("id" integer primary key autoincrement not null, "name" varchar not null, "guard_name" varchar not null, "created_at" datetime, "updated_at" datetime);

-- Data for table roles
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('1', 'admin', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('2', 'organizer', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('3', 'participant', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('4', 'visitor', 'web', '2025-09-09 20:13:03', '2025-09-09 20:13:03');

-- Table structure for model_has_permissions
DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE "model_has_permissions" ("permission_id" integer not null, "model_type" varchar not null, "model_id" integer not null, foreign key("permission_id") references "permissions"("id") on delete cascade, primary key ("permission_id", "model_id", "model_type"));

-- Table structure for model_has_roles
DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE "model_has_roles" ("role_id" integer not null, "model_type" varchar not null, "model_id" integer not null, foreign key("role_id") references "roles"("id") on delete cascade, primary key ("role_id", "model_id", "model_type"));

-- Data for table model_has_roles
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('1', 'App\Models\User', '1');
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('2', 'App\Models\User', '2');
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('3', 'App\Models\User', '3');

-- Table structure for role_has_permissions
DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE "role_has_permissions" ("permission_id" integer not null, "role_id" integer not null, foreign key("permission_id") references "permissions"("id") on delete cascade, foreign key("role_id") references "roles"("id") on delete cascade, primary key ("permission_id", "role_id"));

-- Data for table role_has_permissions
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('1', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('2', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('3', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('4', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('5', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('6', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('8', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('9', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('10', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('11', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('13', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('14', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('15', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('16', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('17', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('18', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('19', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('20', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('21', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('22', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('23', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('1', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('2', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('4', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('5', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('8', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('9', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('13', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('14', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('15', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('16', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('19', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('4', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('6', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('15', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('17', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('18', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('4', '4');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('15', '4');

-- Table structure for events
DROP TABLE IF EXISTS `events`;
CREATE TABLE "events" ("id" integer primary key autoincrement not null, "title" varchar not null, "description" text not null, "event_date" date not null, "start_time" time not null, "end_time" time, "venue" varchar not null, "category" varchar check ("category" in ('cultural', 'technical', 'sports', 'workshop', 'seminar', 'other')) not null, "organizer_id" integer not null, "max_participants" integer not null default '0', "registered_count" integer not null default '0', "registration_fee" numeric not null default '0', "requirements" text, "banner_image" varchar, "status" varchar check ("status" in ('draft', 'published', 'cancelled', 'completed')) not null default 'draft', "is_featured" tinyint(1) not null default '0', "registration_deadline" datetime, "tags" text, "created_at" datetime, "updated_at" datetime, foreign key("organizer_id") references "users"("id") on delete cascade);

-- Data for table events
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `category`, `organizer_id`, `max_participants`, `registered_count`, `registration_fee`, `requirements`, `banner_image`, `status`, `is_featured`, `registration_deadline`, `tags`, `created_at`, `updated_at`) VALUES ('2', 'Cultural Night - Diwali Celebration', 'Celebrate the festival of lights with traditional performances, food stalls, and cultural activities.', '2025-09-16 20:13:05', '18:00', '22:00', 'College Ground', 'cultural', '1', '1000', '0', '0', 'Traditional dress encouraged', NULL, 'published', '1', '2025-09-14 20:13:05', '["cultural","festival","traditional","celebration"]', '2025-09-09 20:13:05', '2025-09-09 20:13:05');
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `category`, `organizer_id`, `max_participants`, `registered_count`, `registration_fee`, `requirements`, `banner_image`, `status`, `is_featured`, `registration_deadline`, `tags`, `created_at`, `updated_at`) VALUES ('3', 'Web Development Workshop', 'Learn modern web development with React, Node.js, and MongoDB. Hands-on workshop for beginners.', '2025-09-12 20:13:05', '10:00', '16:00', 'Computer Lab 1', 'workshop', '2', '30', '0', '50', 'Basic programming knowledge required', NULL, 'published', '0', '2025-09-10 20:13:05', '["web development","react","nodejs","workshop"]', '2025-09-09 20:13:05', '2025-09-09 20:13:05');
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `category`, `organizer_id`, `max_participants`, `registered_count`, `registration_fee`, `requirements`, `banner_image`, `status`, `is_featured`, `registration_deadline`, `tags`, `created_at`, `updated_at`) VALUES ('4', 'Inter-College Sports Meet', 'Annual sports competition featuring cricket, football, basketball, and athletics.', '2025-09-29 20:13:05', '08:00', '18:00', 'Sports Complex', 'sports', '1', '200', '-6', '25', 'Medical certificate required for participation', NULL, 'published', '0', '2025-09-24 20:13:05', '["sports","competition","athletics","team"]', '2025-09-09 20:13:05', '2025-09-12 11:40:36');
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `category`, `organizer_id`, `max_participants`, `registered_count`, `registration_fee`, `requirements`, `banner_image`, `status`, `is_featured`, `registration_deadline`, `tags`, `created_at`, `updated_at`) VALUES ('5', 'AI and Machine Learning Seminar', 'Expert talk on the latest trends in AI and ML by industry professionals.', '2025-09-21 20:13:05', '14:00', '17:00', 'Seminar Hall', 'seminar', '2', '150', '-1', '0', 'Basic understanding of programming concepts', NULL, 'published', '0', '2025-09-17 20:13:05', '["AI","machine learning","seminar","technology"]', '2025-09-09 20:13:05', '2025-09-09 20:28:49');
INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `start_time`, `end_time`, `venue`, `category`, `organizer_id`, `max_participants`, `registered_count`, `registration_fee`, `requirements`, `banner_image`, `status`, `is_featured`, `registration_deadline`, `tags`, `created_at`, `updated_at`) VALUES ('6', 'techwiz', 'best', '2025-09-10 00:00:00', '13:33', '13:35', 'asd', 'technical', '2', '2', '0', '200', 'best', NULL, 'draft', '0', '2025-09-09 13:32:00', '["sdfghj"]', '2025-09-09 20:32:36', '2025-09-09 20:32:36');

-- Table structure for registrations
DROP TABLE IF EXISTS `registrations`;
CREATE TABLE "registrations" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "status" varchar check ("status" in ('registered', 'cancelled', 'attended', 'no_show')) not null default 'registered', "qr_code" varchar, "amount_paid" numeric not null default '0', "payment_status" varchar check ("payment_status" in ('pending', 'paid', 'refunded')) not null default 'pending', "special_requirements" text, "cancelled_at" datetime, "created_at" datetime, "updated_at" datetime, "registration_date" datetime, "verification_code" varchar, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

-- Data for table registrations
INSERT INTO `registrations` (`id`, `event_id`, `user_id`, `status`, `qr_code`, `amount_paid`, `payment_status`, `special_requirements`, `cancelled_at`, `created_at`, `updated_at`, `registration_date`, `verification_code`) VALUES ('1', '5', '2', 'cancelled', NULL, '0', 'paid', NULL, NULL, '2025-09-09 20:28:35', '2025-09-11 07:08:18', '2025-09-09 20:28:35', 'REG-7Y32DFCZ');
INSERT INTO `registrations` (`id`, `event_id`, `user_id`, `status`, `qr_code`, `amount_paid`, `payment_status`, `special_requirements`, `cancelled_at`, `created_at`, `updated_at`, `registration_date`, `verification_code`) VALUES ('2', '2', '2', 'registered', NULL, '0', 'paid', NULL, NULL, '2025-09-10 22:13:42', '2025-09-10 22:13:42', '2025-09-10 22:13:42', NULL);
INSERT INTO `registrations` (`id`, `event_id`, `user_id`, `status`, `qr_code`, `amount_paid`, `payment_status`, `special_requirements`, `cancelled_at`, `created_at`, `updated_at`, `registration_date`, `verification_code`) VALUES ('3', '4', '1', 'registered', NULL, '25', 'pending', NULL, NULL, '2025-09-11 04:46:32', '2025-09-11 04:46:32', '2025-09-11 04:46:32', NULL);
INSERT INTO `registrations` (`id`, `event_id`, `user_id`, `status`, `qr_code`, `amount_paid`, `payment_status`, `special_requirements`, `cancelled_at`, `created_at`, `updated_at`, `registration_date`, `verification_code`) VALUES ('4', '4', '3', 'cancelled', NULL, '25', 'pending', NULL, NULL, '2025-09-11 05:11:30', '2025-09-11 07:55:08', '2025-09-11 05:11:30', NULL);

-- Table structure for attendance
DROP TABLE IF EXISTS `attendance`;
CREATE TABLE "attendance" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "registration_id" integer not null, "attended" tinyint(1) not null default '0', "check_in_time" datetime, "check_out_time" datetime, "scanned_by" varchar, "notes" text, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade, foreign key("registration_id") references "registrations"("id") on delete cascade);

-- Table structure for certificates
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE "certificates" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "certificate_number" varchar not null, "certificate_url" varchar, "type" varchar check ("type" in ('participation', 'achievement', 'completion')) not null default 'participation', "description" text, "issued_at" datetime, "issued_by" integer, "is_downloaded" tinyint(1) not null default '0', "downloaded_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade, foreign key("issued_by") references "users"("id"));

-- Table structure for feedback
DROP TABLE IF EXISTS `feedback`;
CREATE TABLE "feedback" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "rating" integer not null default '1', "comments" text, "ratings_breakdown" text, "is_anonymous" tinyint(1) not null default '0', "is_approved" tinyint(1) not null default '1', "approved_at" datetime, "approved_by" integer, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade, foreign key("approved_by") references "users"("id"));

-- Table structure for media_gallery
DROP TABLE IF EXISTS `media_gallery`;
CREATE TABLE "media_gallery" ("id" integer primary key autoincrement not null, "event_id" integer not null, "file_name" varchar not null, "file_path" varchar not null, "file_url" varchar not null, "file_type" varchar check ("file_type" in ('image', 'video')) not null, "mime_type" varchar not null, "file_size" integer not null, "caption" varchar, "description" text, "uploaded_by" integer not null, "is_featured" tinyint(1) not null default '0', "view_count" integer not null default '0', "metadata" text, "created_at" datetime, "updated_at" datetime, "status" varchar check ("status" in ('pending', 'approved', 'rejected')) not null default 'pending', "rejection_reason" text, foreign key("event_id") references "events"("id") on delete cascade, foreign key("uploaded_by") references "users"("id"));

-- Table structure for waitlist
DROP TABLE IF EXISTS `waitlist`;
CREATE TABLE "waitlist" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "position" integer not null, "status" varchar check ("status" in ('waiting', 'promoted', 'expired', 'cancelled')) not null default 'waiting', "promoted_at" datetime, "expires_at" datetime, "notes" text, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

-- Table structure for announcements
DROP TABLE IF EXISTS `announcements`;
CREATE TABLE "announcements" ("id" integer primary key autoincrement not null, "title" varchar not null, "content" text not null, "type" varchar check ("type" in ('general', 'event', 'urgent', 'maintenance')) not null default 'general', "target_audience" varchar check ("target_audience" in ('all', 'participants', 'organizers', 'specific_event')) not null default 'all', "event_id" integer, "created_by" integer not null, "is_active" tinyint(1) not null default '1', "is_featured" tinyint(1) not null default '0', "published_at" datetime, "expires_at" datetime, "view_count" integer not null default '0', "metadata" text, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("created_by") references "users"("id"));

-- Table structure for user_saved_media
DROP TABLE IF EXISTS `user_saved_media`;
CREATE TABLE "user_saved_media" ("id" integer primary key autoincrement not null, "user_id" integer not null, "media_id" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("media_id") references "media_gallery"("id") on delete cascade);

-- Table structure for event_shares
DROP TABLE IF EXISTS `event_shares`;
CREATE TABLE "event_shares" ("id" integer primary key autoincrement not null, "user_id" integer not null, "event_id" integer not null, "platform" varchar check ("platform" in ('facebook', 'twitter', 'linkedin', 'whatsapp', 'email', 'other')) not null, "share_url" varchar, "message" text, "ip_address" varchar, "user_agent" varchar, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("event_id") references "events"("id") on delete cascade);

-- Table structure for notifications
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE "notifications" ("id" varchar not null, "type" varchar not null, "notifiable_type" varchar not null, "notifiable_id" integer not null, "data" text not null, "read_at" datetime, "created_at" datetime, "updated_at" datetime, primary key ("id"));

-- Table structure for wishlists
DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE "wishlists" ("id" integer primary key autoincrement not null, "user_id" integer not null, "event_id" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("event_id") references "events"("id") on delete cascade);

-- Data for table wishlists
INSERT INTO `wishlists` (`id`, `user_id`, `event_id`, `created_at`, `updated_at`) VALUES ('1', '3', '3', '2025-09-11 05:28:26', '2025-09-11 05:28:26');
INSERT INTO `wishlists` (`id`, `user_id`, `event_id`, `created_at`, `updated_at`) VALUES ('2', '1', '3', '2025-09-11 06:58:28', '2025-09-11 06:58:28');

-- Table structure for event_edit_histories
DROP TABLE IF EXISTS `event_edit_histories`;
CREATE TABLE "event_edit_histories" ("id" integer primary key autoincrement not null, "event_id" integer not null, "user_id" integer not null, "changes" text not null, "edited_at" datetime not null, "created_at" datetime, "updated_at" datetime, foreign key("event_id") references "events"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

-- Table structure for download_histories
DROP TABLE IF EXISTS `download_histories`;
CREATE TABLE "download_histories" ("id" integer primary key autoincrement not null, "user_id" integer not null, "event_id" integer not null, "file_type" varchar check ("file_type" in ('certificate', 'invoice', 'report')) not null, "file_path" varchar not null, "certificate_id" integer, "registration_id" integer, "downloaded_at" datetime not null, "ip_address" varchar, "user_agent" text, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("event_id") references "events"("id") on delete cascade, foreign key("certificate_id") references "certificates"("id") on delete set null, foreign key("registration_id") references "registrations"("id") on delete set null);

-- Table structure for role_change_logs
DROP TABLE IF EXISTS `role_change_logs`;
CREATE TABLE "role_change_logs" ("id" integer primary key autoincrement not null, "user_id" integer not null, "old_role" varchar, "new_role" varchar, "action" varchar check ("action" in ('role_changed', 'suspended', 'unsuspended', 'deleted')) not null default 'role_changed', "reason" text not null, "changed_by" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("changed_by") references "users"("id") on delete cascade);

-- Table structure for settings
DROP TABLE IF EXISTS `settings`;
CREATE TABLE "settings" ("id" integer primary key autoincrement not null, "key" varchar not null, "value" text, "type" varchar check ("type" in ('string', 'integer', 'boolean', 'array', 'json')) not null default 'string', "description" text, "created_at" datetime, "updated_at" datetime);

-- Table structure for setting_change_logs
DROP TABLE IF EXISTS `setting_change_logs`;
CREATE TABLE "setting_change_logs" ("id" integer primary key autoincrement not null, "category" varchar check ("category" in ('general', 'security', 'email', 'sms', 'appearance', 'system')) not null, "changes" text not null, "changed_by" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("changed_by") references "users"("id") on delete cascade);

-- Table structure for payment_records
DROP TABLE IF EXISTS `payment_records`;
CREATE TABLE "payment_records" ("id" integer primary key autoincrement not null, "user_id" integer not null, "item_type" varchar check ("item_type" in ('event_registration', 'certificate')) not null, "item_id" integer not null, "amount" numeric not null, "currency" varchar not null default 'USD', "payment_method" varchar check ("payment_method" in ('credit_card', 'debit_card', 'paypal', 'bank_transfer')) not null, "status" varchar check ("status" in ('pending', 'completed', 'failed', 'refunded')) not null default 'pending', "transaction_id" varchar, "payment_details" text, "processed_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

-- Table structure for users
DROP TABLE IF EXISTS `users`;
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "mobile" varchar, "department" varchar, "enrollment_no" varchar, "role" varchar not null default ('visitor'), "is_active" tinyint(1) not null default ('1'), "last_login_at" datetime, "two_factor_enabled" tinyint(1) not null default '0', "two_factor_secret" varchar, "two_factor_recovery_codes" text, "suspended_at" datetime, "suspended_until" datetime, "suspension_reason" text, "suspended_by" integer, foreign key("suspended_by") references "users"("id") on delete set null);

-- Data for table users
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `mobile`, `department`, `enrollment_no`, `role`, `is_active`, `last_login_at`, `two_factor_enabled`, `two_factor_secret`, `two_factor_recovery_codes`, `suspended_at`, `suspended_until`, `suspension_reason`, `suspended_by`) VALUES ('1', 'System Administrator', 'admin@eventsphere.edu', '2025-09-09 20:13:04', '$2y$12$e1gCYkzCR2NqEffjh8Ygu.PP.LsNGqevmdRFgnaSF1lcwrHJ65za.', NULL, '2025-09-09 20:13:04', '2025-09-13 01:59:20', '1234567890', 'Administration', 'ADMIN001', 'admin', '1', '2025-09-13 01:59:20', '0', NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `mobile`, `department`, `enrollment_no`, `role`, `is_active`, `last_login_at`, `two_factor_enabled`, `two_factor_secret`, `two_factor_recovery_codes`, `suspended_at`, `suspended_until`, `suspension_reason`, `suspended_by`) VALUES ('2', 'Event Organizer', 'organizer@eventsphere.edu', '2025-09-09 20:13:05', '$2y$12$EF2bmE9NxAg2qZXkYmwl3eIIoNM8YP7KiB4uAZbLiDqfhL1a.eg3G', NULL, '2025-09-09 20:13:05', '2025-09-13 02:01:16', '1234567891', 'Student Affairs', 'ORG001', 'organizer', '1', '2025-09-13 02:01:16', '0', NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `mobile`, `department`, `enrollment_no`, `role`, `is_active`, `last_login_at`, `two_factor_enabled`, `two_factor_secret`, `two_factor_recovery_codes`, `suspended_at`, `suspended_until`, `suspension_reason`, `suspended_by`) VALUES ('3', 'Dani', 'student@eventsphere.edu', '2025-09-09 20:13:05', '$2y$12$BQ2X4u/7WUW5h4/Guszi.uI5vOnjwWoeqAYUV/Qc.ncPGx0PGBqaC', NULL, '2025-09-09 20:13:05', '2025-09-13 01:47:27', '1234567892', 'Computer Science', 'CS2024001', 'participant', '1', '2025-09-13 01:47:27', '0', NULL, NULL, NULL, NULL, NULL, NULL);

COMMIT;
PRAGMA foreign_keys=ON;
