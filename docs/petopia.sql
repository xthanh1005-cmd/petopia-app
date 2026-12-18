-- ==============================================================================
-- DATABASE INITIALIZATION & SEED SCRIPT FOR PETOPIA APPLICATION
-- Ứng dụng cộng đồng thú cưng Petopia (Cấu trúc 26 bảng + Dữ liệu mẫu hợp nhất)
-- Backend: Laravel / PHP | Database: MySQL | Mobile: React Native
-- Lưu ý hình ảnh:
--   - Ảnh thú cưng (50 loài): backend/public/uploads/pets/
--   - Ảnh cửa hàng (20 shop từ frontend/assets/images/shop/): backend/public/uploads/stores/
-- ==============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ------------------------------------------------------------------------------
-- 1. BẢNG roles: Phân quyền vai trò người dùng trong hệ thống
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL COMMENT 'Tên vai trò hiển thị',
    `slug` VARCHAR(100) NOT NULL UNIQUE COMMENT 'Mã định danh vai trò (admin, pet_owner, store_owner)',
    `description` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Mô tả vai trò',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng vai trò người dùng';

-- ------------------------------------------------------------------------------
-- 2. BẢNG users: Người dùng hệ thống (Admin, Chủ nuôi, Chủ cửa hàng)
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Khóa ngoại vai trò chính',
    `full_name` VARCHAR(150) NOT NULL COMMENT 'Họ và tên',
    `email` VARCHAR(191) NOT NULL UNIQUE COMMENT 'Email đăng nhập',
    `phone` VARCHAR(20) NULL DEFAULT NULL UNIQUE COMMENT 'Số điện thoại',
    `password` VARCHAR(255) NOT NULL COMMENT 'Mật khẩu đã mã hóa bcrypt/argon2',
    `avatar` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Đường dẫn ảnh đại diện',
    `date_of_birth` DATE NULL DEFAULT NULL COMMENT 'Ngày sinh',
    `gender` ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other' COMMENT 'Giới tính',
    `address` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Địa chỉ liên hệ',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái tài khoản (active, blocked, pending)',
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm xác thực email',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_users_role_id` (`role_id`),
    KEY `idx_users_status` (`status`),
    CONSTRAINT `fk_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng tài khoản người dùng';

-- ------------------------------------------------------------------------------
-- 3. BẢNG user_roles: Bảng liên kết nhiều-nhiều người dùng và vai trò
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_user_roles_user_role` (`user_id`, `role_id`),
    KEY `idx_user_roles_user_id` (`user_id`),
    KEY `idx_user_roles_role_id` (`role_id`),
    CONSTRAINT `fk_user_roles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_user_roles_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng liên kết người dùng và vai trò';

-- ------------------------------------------------------------------------------
-- 4. BẢNG pets: Hồ sơ thông tin thú cưng của người dùng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pets`;
CREATE TABLE `pets` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Chủ sở hữu thú cưng',
    `name` VARCHAR(100) NOT NULL COMMENT 'Tên thú cưng',
    `species` VARCHAR(50) NOT NULL COMMENT 'Loài thú cưng (chó, mèo, chim...)',
    `breed` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Giống loài cụ thể',
    `gender` ENUM('male', 'female', 'unknown') NOT NULL DEFAULT 'unknown' COMMENT 'Giới tính thú cưng',
    `date_of_birth` DATE NULL DEFAULT NULL COMMENT 'Ngày sinh ước lượng',
    `weight` DECIMAL(5, 2) NULL DEFAULT NULL COMMENT 'Cân nặng (kg)',
    `height` DECIMAL(5, 2) NULL DEFAULT NULL COMMENT 'Chiều cao (cm)',
    `color` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Màu sắc lông / đặc điểm',
    `description` TEXT NULL DEFAULT NULL COMMENT 'Mô tả tính cách, thói quen',
    `avatar` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Ảnh đại diện thú cưng',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái (active, lost, adopted, deceased)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_pets_user_id` (`user_id`),
    KEY `idx_pets_species` (`species`),
    KEY `idx_pets_status` (`status`),
    CONSTRAINT `fk_pets_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hồ sơ thú cưng';

-- ------------------------------------------------------------------------------
-- 5. BẢNG pet_images: Bộ sưu tập hình ảnh của thú cưng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_images`;
CREATE TABLE `pet_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_id` BIGINT UNSIGNED NOT NULL,
    `image_url` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn ảnh',
    `caption` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Chú thích ảnh',
    `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pet_images_pet_id` (`pet_id`),
    CONSTRAINT `fk_pet_images_pet_id` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hình ảnh của thú cưng';

-- ------------------------------------------------------------------------------
-- 6. BẢNG pet_health_records: Hồ sơ y tế, tiêm phòng, khám chữa bệnh
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_health_records`;
CREATE TABLE `pet_health_records` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_id` BIGINT UNSIGNED NOT NULL,
    `record_type` VARCHAR(50) NOT NULL COMMENT 'Loại hồ sơ (vaccination, deworming, treatment, checkup)',
    `title` VARCHAR(200) NOT NULL COMMENT 'Tiêu đề kiểm tra/tiêm chủng',
    `description` TEXT NULL DEFAULT NULL COMMENT 'Chi tiết chuẩn đoán/thuốc dùng',
    `clinic_name` VARCHAR(200) NULL DEFAULT NULL COMMENT 'Nơi thực hiện (phòng khám, bác sĩ)',
    `record_date` DATE NOT NULL COMMENT 'Ngày khám / ngày tiêm',
    `next_due_date` DATE NULL DEFAULT NULL COMMENT 'Ngày hẹn tái khám hoặc tiêm nhắc lại',
    `attachment_url` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Tệp hoặc ảnh hóa đơn, sổ y bạ đính kèm',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pet_health_records_pet_id` (`pet_id`),
    KEY `idx_pet_health_records_record_date` (`record_date`),
    KEY `idx_pet_health_records_next_due_date` (`next_due_date`),
    CONSTRAINT `fk_pet_health_records_pet_id` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hồ sơ sức khỏe thú cưng';

-- ------------------------------------------------------------------------------
-- 7. BẢNG health_reminders: Lịch nhắc nhở chăm sóc và sức khỏe thú cưng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `health_reminders`;
CREATE TABLE `health_reminders` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL COMMENT 'Tiêu đề nhắc nhở (tiêm phòng, uống thuốc, tắm gội, tẩy giun)',
    `reminder_type` VARCHAR(50) NOT NULL COMMENT 'Phân loại nhắc nhở',
    `reminder_date` DATETIME NOT NULL COMMENT 'Thời gian nhắc nhở kích hoạt',
    `repeat_type` VARCHAR(50) NULL DEFAULT 'none' COMMENT 'Lặp lại (none, daily, weekly, monthly, yearly)',
    `note` TEXT NULL DEFAULT NULL COMMENT 'Ghi chú thêm',
    `status` VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái (pending, completed, missed, cancelled)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_health_reminders_pet_id` (`pet_id`),
    KEY `idx_health_reminders_user_id` (`user_id`),
    KEY `idx_health_reminders_date` (`reminder_date`),
    KEY `idx_health_reminders_status` (`status`),
    CONSTRAINT `fk_health_reminders_pet_id` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_health_reminders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lịch nhắc sức khỏe';

-- ------------------------------------------------------------------------------
-- 8. BẢNG post_categories: Danh mục bài viết cộng đồng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `post_categories`;
CREATE TABLE `post_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL COMMENT 'Tên danh mục bài viết',
    `slug` VARCHAR(100) NOT NULL UNIQUE COMMENT 'Đường dẫn tĩnh duy nhất',
    `description` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Mô tả danh mục',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái danh mục (active, inactive)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng danh mục bài viết cộng đồng';

-- ------------------------------------------------------------------------------
-- 9. BẢNG posts: Bài viết trên mạng xã hội cộng đồng thú cưng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người đăng bài viết',
    `category_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Danh mục bài viết',
    `content` TEXT NOT NULL COMMENT 'Nội dung bài viết',
    `visibility` VARCHAR(50) NOT NULL DEFAULT 'public' COMMENT 'Phạm vi hiển thị (public, friends, private)',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái kiểm duyệt (active, pending, hidden, banned)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_posts_user_id` (`user_id`),
    KEY `idx_posts_category_id` (`category_id`),
    KEY `idx_posts_status` (`status`),
    KEY `idx_posts_created_at` (`created_at`),
    CONSTRAINT `fk_posts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_posts_category_id` FOREIGN KEY (`category_id`) REFERENCES `post_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng bài viết cộng đồng';

-- ------------------------------------------------------------------------------
-- 10. BẢNG post_images: Hình ảnh đính kèm bài viết
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `post_images`;
CREATE TABLE `post_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `post_id` BIGINT UNSIGNED NOT NULL,
    `image_url` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn ảnh',
    `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_post_images_post_id` (`post_id`),
    CONSTRAINT `fk_post_images_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hình ảnh bài viết';

-- ------------------------------------------------------------------------------
-- 11. BẢNG comments: Bình luận trong bài viết (hỗ trợ phân cấp cha - con)
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `post_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `parent_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'ID bình luận cha nếu là phản hồi',
    `content` TEXT NOT NULL COMMENT 'Nội dung bình luận',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái bình luận (active, hidden)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_comments_post_id` (`post_id`),
    KEY `idx_comments_user_id` (`user_id`),
    KEY `idx_comments_parent_id` (`parent_id`),
    CONSTRAINT `fk_comments_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_comments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_comments_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng bình luận bài viết';

-- ------------------------------------------------------------------------------
-- 12. BẢNG post_likes: Thả tim / thích bài viết
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `post_likes`;
CREATE TABLE `post_likes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `post_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_post_likes_post_user` (`post_id`, `user_id`),
    KEY `idx_post_likes_post_id` (`post_id`),
    KEY `idx_post_likes_user_id` (`user_id`),
    CONSTRAINT `fk_post_likes_post_id` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_post_likes_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lượt thích bài viết';

-- ------------------------------------------------------------------------------
-- 13. BẢNG follows: Theo dõi giữa người dùng với nhau
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `follows`;
CREATE TABLE `follows` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `follower_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người ấn theo dõi',
    `following_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người được theo dõi',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_follows_follower_following` (`follower_id`, `following_id`),
    KEY `idx_follows_follower_id` (`follower_id`),
    KEY `idx_follows_following_id` (`following_id`),
    CONSTRAINT `fk_follows_follower_id` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_follows_following_id` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng quan hệ theo dõi người dùng';

-- ------------------------------------------------------------------------------
-- 14. BẢNG lost_pet_reports: Tin báo thú cưng thất lạc / tìm kiếm
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `lost_pet_reports`;
CREATE TABLE `lost_pet_reports` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người tạo tin thất lạc',
    `pet_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Thú cưng tương ứng nếu có trong hồ sơ',
    `title` VARCHAR(255) NOT NULL COMMENT 'Tiêu đề tin báo',
    `description` TEXT NOT NULL COMMENT 'Đặc điểm nhận dạng chi tiết',
    `images` JSON NULL DEFAULT NULL COMMENT 'Danh sách đường dẫn ảnh',
    `species` VARCHAR(50) NOT NULL COMMENT 'Loài thú cưng',
    `breed` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Giống loài',
    `last_seen_address` VARCHAR(255) NOT NULL COMMENT 'Địa điểm nhìn thấy lần cuối',
    `latitude` DECIMAL(10, 8) NULL DEFAULT NULL COMMENT 'Vĩ độ vị trí thất lạc',
    `longitude` DECIMAL(11, 8) NULL DEFAULT NULL COMMENT 'Kinh độ vị trí thất lạc',
    `lost_date` DATETIME NOT NULL COMMENT 'Thời điểm thất lạc',
    `contact_phone` VARCHAR(20) NOT NULL COMMENT 'Số điện thoại liên hệ khi thấy thú cưng',
    `reward` DECIMAL(15, 2) NULL DEFAULT 0.00 COMMENT 'Tiền chuộc / hậu tạ (nếu có)',
    `status` VARCHAR(50) NOT NULL DEFAULT 'lost' COMMENT 'Trạng thái (lost, found, closed)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_lost_pet_reports_user_id` (`user_id`),
    KEY `idx_lost_pet_reports_pet_id` (`pet_id`),
    KEY `idx_lost_pet_reports_status` (`status`),
    KEY `idx_lost_pet_reports_coords` (`latitude`, `longitude`),
    CONSTRAINT `fk_lost_pet_reports_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_lost_pet_reports_pet_id` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng tin báo thú cưng thất lạc';

-- ------------------------------------------------------------------------------
-- 15. BẢNG adoption_posts: Tin đăng nhận nuôi thú cưng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `adoption_posts`;
CREATE TABLE `adoption_posts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người đăng tin cho nhận nuôi',
    `pet_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Thú cưng nếu có trong hồ sơ',
    `title` VARCHAR(255) NOT NULL COMMENT 'Tiêu đề tin nhận nuôi',
    `description` TEXT NOT NULL COMMENT 'Mô tả hoàn cảnh, tính cách thú cưng',
    `images` JSON NULL DEFAULT NULL COMMENT 'Danh sách đường dẫn ảnh',
    `species` VARCHAR(50) NOT NULL COMMENT 'Loài thú cưng',
    `breed` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Giống loài',
    `age_description` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Độ tuổi ước lượng (ví dụ: 3 tháng, 1 tuổi)',
    `gender` ENUM('male', 'female', 'unknown') NOT NULL DEFAULT 'unknown' COMMENT 'Giới tính',
    `health_status` TEXT NULL DEFAULT NULL COMMENT 'Tình trạng sức khỏe, tiêm chủng',
    `adoption_conditions` TEXT NULL DEFAULT NULL COMMENT 'Điều kiện đối với người nhận nuôi',
    `contact_phone` VARCHAR(20) NOT NULL COMMENT 'Số điện thoại liên hệ',
    `status` VARCHAR(50) NOT NULL DEFAULT 'available' COMMENT 'Trạng thái (available, pending, adopted, closed)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_adoption_posts_user_id` (`user_id`),
    KEY `idx_adoption_posts_pet_id` (`pet_id`),
    KEY `idx_adoption_posts_status` (`status`),
    CONSTRAINT `fk_adoption_posts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_adoption_posts_pet_id` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng tin cho nhận nuôi thú cưng';

-- ------------------------------------------------------------------------------
-- 16. BẢNG adoption_requests: Đơn / yêu cầu xin nhận nuôi từ người dùng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `adoption_requests`;
CREATE TABLE `adoption_requests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `adoption_post_id` BIGINT UNSIGNED NOT NULL,
    `requester_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người gửi yêu cầu nhận nuôi',
    `message` TEXT NOT NULL COMMENT 'Lời nhắn, lý do muốn nhận nuôi',
    `living_conditions` TEXT NULL DEFAULT NULL COMMENT 'Điều kiện chỗ ở, gia đình',
    `living_images` JSON NULL DEFAULT NULL COMMENT 'Ảnh môi trường sống',
    `experience` TEXT NULL DEFAULT NULL COMMENT 'Kinh nghiệm nuôi thú cưng trước đây',
    `contact_phone` VARCHAR(20) NOT NULL COMMENT 'Số điện thoại của người xin nhận nuôi',
    `status` VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái duyệt (pending, approved, rejected, cancelled)',
    `admin_note` TEXT NULL DEFAULT NULL COMMENT 'Ghi chú của người cho hoặc quản trị viên',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_adoption_requests_post_id` (`adoption_post_id`),
    KEY `idx_adoption_requests_requester_id` (`requester_id`),
    KEY `idx_adoption_requests_status` (`status`),
    CONSTRAINT `fk_adoption_requests_post_id` FOREIGN KEY (`adoption_post_id`) REFERENCES `adoption_posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_adoption_requests_requester_id` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng yêu cầu nhận nuôi thú cưng';

-- ------------------------------------------------------------------------------
-- 17. BẢNG conversations: Phòng chat / cuộc hội thoại
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `conversations`;
CREATE TABLE `conversations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_type` VARCHAR(50) NOT NULL DEFAULT 'direct' COMMENT 'Loại hội thoại (direct, group)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hội thoại trò chuyện';

-- ------------------------------------------------------------------------------
-- 18. BẢNG conversation_members: Thành viên tham gia cuộc hội thoại
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `conversation_members`;
CREATE TABLE `conversation_members` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `joined_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tham gia',
    `last_read_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm xem tin nhắn gần nhất',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_conv_members` (`conversation_id`, `user_id`),
    KEY `idx_conv_members_conversation_id` (`conversation_id`),
    KEY `idx_conv_members_user_id` (`user_id`),
    CONSTRAINT `fk_conv_members_conversation_id` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_conv_members_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng thành viên trong cuộc hội thoại';

-- ------------------------------------------------------------------------------
-- 19. BẢNG messages: Tin nhắn trao đổi trong hội thoại
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` BIGINT UNSIGNED NOT NULL,
    `sender_id` BIGINT UNSIGNED NOT NULL,
    `message_type` VARCHAR(50) NOT NULL DEFAULT 'text' COMMENT 'Loại tin nhắn (text, image, file, audio)',
    `content` TEXT NULL DEFAULT NULL COMMENT 'Nội dung tin nhắn',
    `attachment_url` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Đường dẫn tệp đính kèm nếu có',
    `read_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian đã đọc',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_messages_conversation_id` (`conversation_id`),
    KEY `idx_messages_sender_id` (`sender_id`),
    KEY `idx_messages_created_at` (`created_at`),
    CONSTRAINT `fk_messages_conversation_id` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_messages_sender_id` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng tin nhắn trao đổi';

-- ------------------------------------------------------------------------------
-- 20. BẢNG notifications: Thông báo gửi tới người dùng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người nhận thông báo',
    `type` VARCHAR(100) NOT NULL COMMENT 'Loại thông báo (post_like, comment, reminder, adoption, store_approved)',
    `title` VARCHAR(255) NOT NULL COMMENT 'Tiêu đề thông báo',
    `content` TEXT NOT NULL COMMENT 'Chi tiết thông báo',
    `data` JSON NULL DEFAULT NULL COMMENT 'Payload dữ liệu JSON liên quan',
    `read_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm xem thông báo',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user_id` (`user_id`),
    KEY `idx_notifications_read_at` (`read_at`),
    CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng thông báo hệ thống';

-- ------------------------------------------------------------------------------
-- 21. BẢNG reports: Báo cáo vi phạm nội dung hoặc hành vi xấu
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reporter_id` BIGINT UNSIGNED NOT NULL COMMENT 'Người báo cáo',
    `target_type` VARCHAR(100) NOT NULL COMMENT 'Đối tượng bị báo cáo (post, comment, pet_store, user, lost_pet_report, adoption_post)',
    `target_id` BIGINT UNSIGNED NOT NULL COMMENT 'ID của đối tượng bị báo cáo',
    `reason` VARCHAR(255) NOT NULL COMMENT 'Lý do vi phạm',
    `description` TEXT NULL DEFAULT NULL COMMENT 'Mô tả chi tiết bằng chứng',
    `status` VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái xử lý (pending, resolved, rejected)',
    `handled_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Quản trị viên xử lý',
    `handled_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xử lý',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reports_reporter_id` (`reporter_id`),
    KEY `idx_reports_target` (`target_type`, `target_id`),
    KEY `idx_reports_status` (`status`),
    KEY `idx_reports_handled_by` (`handled_by`),
    CONSTRAINT `fk_reports_reporter_id` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reports_handled_by` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng báo cáo vi phạm';

-- ------------------------------------------------------------------------------
-- 22. BẢNG pet_store_categories: Danh mục phân loại cửa hàng thú cưng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_store_categories`;
CREATE TABLE `pet_store_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL COMMENT 'Tên danh mục cửa hàng (Phòng khám thú y, Pet Shop, Spa cắt tỉa...)',
    `slug` VARCHAR(100) NOT NULL UNIQUE COMMENT 'Đường dẫn tĩnh duy nhất',
    `description` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Mô tả danh mục',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái danh mục (active, inactive)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng danh mục cửa hàng thú cưng';

-- ------------------------------------------------------------------------------
-- 23. BẢNG pet_stores: Cửa hàng thú cưng, phòng khám, spa dịch vụ
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_stores`;
CREATE TABLE `pet_stores` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `owner_id` BIGINT UNSIGNED NOT NULL COMMENT 'Chủ cửa hàng (người quản lý/tạo)',
    `category_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Danh mục cửa hàng',
    `name` VARCHAR(200) NOT NULL COMMENT 'Tên cửa hàng thú cưng',
    `description` TEXT NULL DEFAULT NULL COMMENT 'Mô tả dịch vụ và tiện ích',
    `phone` VARCHAR(20) NOT NULL COMMENT 'Số điện thoại liên hệ cửa hàng',
    `email` VARCHAR(191) NULL DEFAULT NULL COMMENT 'Email cửa hàng',
    `website` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Website hoặc Fanpage',
    `address` VARCHAR(255) NOT NULL COMMENT 'Địa chỉ chi tiết (số nhà, tên đường)',
    `province_code` VARCHAR(50) NOT NULL COMMENT 'Mã tỉnh / thành phố',
    `district_code` VARCHAR(50) NOT NULL COMMENT 'Mã quận / huyện',
    `ward_code` VARCHAR(50) NOT NULL COMMENT 'Mã phường / xã',
    `latitude` DECIMAL(10, 8) NULL DEFAULT NULL COMMENT 'Vĩ độ vị trí GPS',
    `longitude` DECIMAL(11, 8) NULL DEFAULT NULL COMMENT 'Kinh độ vị trí GPS',
    `opening_hours` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Giờ mở cửa (VD: 08:00 - 21:00)',
    `status` VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái duyệt (pending, approved, rejected, hidden)',
    `approved_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Quản trị viên đã duyệt',
    `approved_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời điểm được duyệt',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_pet_stores_owner_id` (`owner_id`),
    KEY `idx_pet_stores_category_id` (`category_id`),
    KEY `idx_pet_stores_status` (`status`),
    KEY `idx_pet_stores_admin_codes` (`province_code`, `district_code`, `ward_code`),
    KEY `idx_pet_stores_coordinates` (`latitude`, `longitude`),
    KEY `idx_pet_stores_approved_by` (`approved_by`),
    CONSTRAINT `fk_pet_stores_owner_id` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pet_stores_category_id` FOREIGN KEY (`category_id`) REFERENCES `pet_store_categories` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pet_stores_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng cửa hàng thú cưng';

-- ------------------------------------------------------------------------------
-- 24. BẢNG pet_store_images: Hình ảnh không gian, sản phẩm của cửa hàng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_store_images`;
CREATE TABLE `pet_store_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_store_id` BIGINT UNSIGNED NOT NULL,
    `image_url` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn ảnh',
    `caption` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Chú thích ảnh',
    `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự ưu tiên hiển thị',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pet_store_images_store_id` (`pet_store_id`),
    CONSTRAINT `fk_pet_store_images_store_id` FOREIGN KEY (`pet_store_id`) REFERENCES `pet_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng hình ảnh cửa hàng';

-- ------------------------------------------------------------------------------
-- 25. BẢNG pet_store_services: Dịch vụ và bảng giá do cửa hàng cung cấp
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_store_services`;
CREATE TABLE `pet_store_services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_store_id` BIGINT UNSIGNED NOT NULL,
    `service_name` VARCHAR(150) NOT NULL COMMENT 'Tên dịch vụ (Tắm sấy, Cắt tỉa lông, Khám tổng quát, Khách sạn thú cưng...)',
    `description` TEXT NULL DEFAULT NULL COMMENT 'Mô tả quy trình dịch vụ',
    `price_from` DECIMAL(15, 2) NULL DEFAULT 0.00 COMMENT 'Giá từ (VND)',
    `price_to` DECIMAL(15, 2) NULL DEFAULT 0.00 COMMENT 'Giá đến (VND)',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái hoạt động (active, inactive)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_pet_store_services_store_id` (`pet_store_id`),
    KEY `idx_pet_store_services_status` (`status`),
    CONSTRAINT `fk_pet_store_services_store_id` FOREIGN KEY (`pet_store_id`) REFERENCES `pet_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng dịch vụ cửa hàng';

-- ------------------------------------------------------------------------------
-- 26. BẢNG pet_store_reviews: Đánh giá và nhận xét từ khách hàng
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `pet_store_reviews`;
CREATE TABLE `pet_store_reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pet_store_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL COMMENT 'Số sao đánh giá (1 - 5 sao)',
    `content` TEXT NULL DEFAULT NULL COMMENT 'Nội dung nhận xét',
    `status` VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái (active, hidden)',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Thời gian xóa mềm',
    PRIMARY KEY (`id`),
    KEY `idx_pet_store_reviews_store_id` (`pet_store_id`),
    KEY `idx_pet_store_reviews_user_id` (`user_id`),
    KEY `idx_pet_store_reviews_status` (`status`),
    CONSTRAINT `fk_pet_store_reviews_store_id` FOREIGN KEY (`pet_store_id`) REFERENCES `pet_stores` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pet_store_reviews_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng đánh giá cửa hàng thú cưng';

-- ------------------------------------------------------------------------------
-- DỮ LIỆU MẪU ĐẦY ĐỦ CHO TẤT CẢ 26 BẢNG (COMPREHENSIVE SEED DATA)
-- Bao gồm 50 thú cưng và 20 cửa hàng thú cưng từ frontend/assets/images/shop/
-- ------------------------------------------------------------------------------

-- 1. BẢNG roles (5 bản ghi)
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Quản trị viên', 'admin', 'Toàn quyền quản trị hệ thống, kiểm duyệt nội dung và quản lý người dùng'),
(2, 'Kiểm duyệt viên', 'moderator', 'Kiểm duyệt bài viết, báo cáo vi phạm và xét duyệt cửa hàng thú cưng'),
(3, 'Chủ nuôi thú cưng', 'pet_owner', 'Người dùng thông thường, quản lý hồ sơ thú cưng và tương tác cộng đồng'),
(4, 'Chủ cửa hàng', 'store_owner', 'Chủ cơ sở pet shop, spa, phòng khám thú cưng đăng ký kinh doanh'),
(5, 'Bác sĩ thú y', 'veterinarian', 'Bác sĩ chuyên môn tư vấn sức khỏe và giải đáp thắc mắc người nuôi');

-- 2. BẢNG users (8 bản ghi)
-- Mật khẩu mặc định: 'password' (đã hash bcrypt: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi)
INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `phone`, `password`, `avatar`, `date_of_birth`, `gender`, `address`, `status`, `email_verified_at`) VALUES
(1, 1, 'Quản Trị Viên Petopia', 'admin@petopia.vn', '0900000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb', '1990-01-01', 'other', 'Số 1 Lý Tự Trọng, Bến Nghé, Quận 1, TP.HCM', 'active', NOW()),
(2, 2, 'Lê Thị Kiểm Duyệt', 'mod@petopia.vn', '0900000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1517841905240-472988babdf9', '1995-05-10', 'female', 'Số 120 Điện Biên Phủ, Phường Đa Kao, Quận 1, TP.HCM', 'active', NOW()),
(3, 3, 'Nguyễn Hoàng Long', 'long.nguyen@gmail.com', '0912345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6', '1998-04-12', 'male', 'Toà Landmark 2, Vinhomes Central Park, Bình Thạnh, TP.HCM', 'active', NOW()),
(4, 3, 'Trần Bảo Mai', 'mai.tran@gmail.com', '0923456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330', '2000-09-24', 'female', '45 Nguyễn Thị Minh Khai, Phường Bến Nghé, Quận 1, TP.HCM', 'active', NOW()),
(5, 3, 'Phạm Quốc Bảo', 'bao.pham@gmail.com', '0934567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d', '1997-12-03', 'male', '78 Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội', 'active', NOW()),
(6, 4, 'Đặng Minh Hưng', 'hung.petspa@gmail.com', '0945678901', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e', '1992-07-18', 'male', '250 Nguyễn Trãi, Phường 3, Quận 5, TP.HCM', 'active', NOW()),
(7, 4, 'Vũ Thu Trang', 'trang.petclinic@gmail.com', '0956789012', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2', '1993-11-30', 'female', '15 Thảo Điền, Phường Thảo Điền, TP. Thủ Đức, TP.HCM', 'active', NOW()),
(8, 5, 'Bác sĩ Vũ Đình Trọng', 'dr.trong@vetcare.vn', '0967890123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'https://images.unsplash.com/photo-1622253692010-333f2da6031d', '1988-03-15', 'male', '88 Xã Đàn, Phường Phương Liên, Quận Đống Đa, Hà Nội', 'active', NOW());

-- 3. BẢNG user_roles (8 bản ghi)
INSERT INTO `user_roles` (`id`, `user_id`, `role_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 3),
(5, 5, 3),
(6, 6, 4),
(7, 7, 4),
(8, 8, 5);

-- 4. BẢNG pets (50 bản ghi - từ frontend/assets/images/pet/)
INSERT INTO `pets` (`id`, `user_id`, `name`, `species`, `breed`, `gender`, `date_of_birth`, `weight`, `height`, `color`, `description`, `avatar`, `status`, `created_at`, `updated_at`) VALUES
-- 5 loài Cá (ID 1..5)
(1, 3, 'Cầu Vồng', 'Cá', 'Cá 7 màu', 'male', '2026-02-15', 0.01, 4.00, 'Đuôi ngũ sắc ánh kim', 'Bầy cá Guppy đuôi xòe rực rỡ, bơi lội tung tăng trong hồ thủy sinh rêu Java, rất háu ăn trùn chỉ.', '/uploads/pets/ca-7-mau.jpg', 'active', '2026-06-01 08:00:00', '2026-12-01 08:00:00'),
(2, 5, 'Kohaku', 'Cá', 'Cá Koi', 'female', '2024-05-10', 1.85, 42.00, 'Trắng tuyết khoang đỏ cam', 'Bé Koi Nhật dòng Kohaku thân thon đẹp, dạn người, hay ngoi lên mặt nước đớp cám khi nghe tiếng vỗ tay.', '/uploads/pets/ca-koi.jpg', 'active', '2026-06-02 08:15:00', '2026-12-01 08:00:00'),
(3, 4, 'Bầu Trời', 'Cá', 'Cá Neon', 'unknown', '2026-03-20', 0.01, 3.00, 'Xanh dương phát quang sọc đỏ', 'Cá Neon bơi thành đàn đồng bộ cực đẹp dưới ánh đèn LED thủy sinh buổi tối, tính hiền hòa nuôi chung tép cảnh.', '/uploads/pets/ca-neon.jpg', 'active', '2026-06-03 09:00:00', '2026-12-01 08:00:00'),
(4, 3, 'Mũ Đỏ', 'Cá', 'Cá Vàng', 'female', '2025-07-08', 0.25, 14.00, 'Vàng cam ánh bạc', 'Bé cá vàng Oranda má phúng phính, vây đuôi thướt tha như dải lụa, thích ăn rong mềm và thức ăn viên chìm.', '/uploads/pets/ca-vang.jpg', 'active', '2026-06-04 09:30:00', '2026-12-01 08:00:00'),
(5, 8, 'Hỏa Long', 'Cá', 'Cá Xiêm', 'male', '2025-11-12', 0.02, 6.50, 'Đỏ rực viền xanh ngọc', 'Cá Betta Halfmoon vây xòe tròn 180 độ cực kỳ oai vệ, hay phồng mang mỗi khi soi gương buổi sáng.', '/uploads/pets/ca-xiem.jpg', 'active', '2026-06-05 10:00:00', '2026-12-01 08:00:00'),

-- 10 loài Chó (ID 6..15)
(6, 3, 'Bão Tuyết', 'Chó', 'Chó Alaska', 'male', '2024-03-14', 36.50, 63.00, 'Đen trắng', 'Chàng Alaska Malamute to lớn nhưng tâm hồn em bé, cực kỳ thích nằm phòng máy lạnh và kéo chủ đi dạo công viên.', '/uploads/pets/cho-alaska.jpg', 'active', '2026-06-06 08:00:00', '2026-12-01 08:00:00'),
(7, 4, 'Hạt Tiêu', 'Chó', 'Chó Chihuahua', 'female', '2025-01-22', 2.10, 19.00, 'Vàng kem', 'Bé Chihuahua nhỏ nhắn bỏ lọt lòng bàn tay, tai vểnh lanh lợi, rất trung thành và quấn chủ suốt ngày.', '/uploads/pets/cho-chihuahua.jpg', 'active', '2026-06-07 08:30:00', '2026-12-01 08:00:00'),
(8, 5, 'Mông Đào', 'Chó', 'Chó Corgi', 'female', '2024-06-18', 11.40, 28.00, 'Vàng trắng', 'Corgi Pembroke chân ngắn mông trái tim siêu đáng yêu, ham ăn phô mai và chạy lon ton rất nhanh.', '/uploads/pets/cho-corgi.jpg', 'lost', '2026-06-08 09:00:00', '2026-12-01 08:00:00'),
(9, 4, 'Nắng Vàng', 'Chó', 'Chó Golden', 'male', '2023-11-05', 29.80, 58.00, 'Vàng kim', 'Chú chó Golden Retriever dịu dàng, thân thiện với trẻ nhỏ và các bé mèo, rất mê bơi lội và nhặt bóng tennis.', '/uploads/pets/cho-golden.jpg', 'active', '2026-06-09 09:30:00', '2026-12-01 08:00:00'),
(10, 3, 'Ngáo Đá', 'Chó', 'Chó Husky', 'male', '2024-08-25', 23.50, 56.00, 'Xám trắng mắt xanh', 'Siberian Husky mắt xanh biếc chuẩn soái ca, biểu cảm hài hước và hay hú đáp lại mỗi khi nghe tiếng còi xe.', '/uploads/pets/cho-husky.jpg', 'active', '2026-06-10 10:00:00', '2026-12-01 08:00:00'),
(11, 2, 'Bông Gòn', 'Chó', 'Chó Phốc Sóc', 'female', '2025-04-11', 2.40, 21.00, 'Cam vàng xù', 'Bé Pomeranian lông xù như cục bông gòn biết đi, rất thích đi spa cắt tỉa tạo hình gấu Boo tròn xoe.', '/uploads/pets/cho-phoc-soc.jpg', 'active', '2026-06-11 10:30:00', '2026-12-01 08:00:00'),
(12, 3, 'Socola', 'Chó', 'Chó Poodle', 'male', '2024-09-09', 4.30, 27.50, 'Nâu đỏ xoăn', 'Bé Poodle Toy thông minh, biết ngồi, bắt tay và đứng bằng hai chân xin bánh thưởng, lông xoăn không rụng.', '/uploads/pets/cho-poodle.jpg', 'lost', '2026-06-12 11:00:00', '2026-12-01 08:00:00'),
(13, 5, 'Xệ Mặt', 'Chó', 'Chó Pug', 'male', '2024-02-17', 7.80, 31.00, 'Vàng nâu mặt đen', 'Anh chàng Pug mặt xệ ngộ nghĩnh, ngủ ngáy khò khè siêu đáng yêu và cực kỳ mê ngủ trưa cùng chủ.', '/uploads/pets/cho-pug.jpg', 'active', '2026-06-13 11:30:00', '2026-12-01 08:00:00'),
(14, 4, 'Mây Trắng', 'Chó', 'Chó Samoyed', 'female', '2024-04-02', 21.00, 52.00, 'Trắng tuyết', 'Nàng Samoyed luôn nở nụ cười thiên thần tỏa nắng, bộ lông trắng bồng bềnh mượt mà và tính tình hiền lành.', '/uploads/pets/cho-samoyed.jpg', 'active', '2026-06-14 12:00:00', '2026-12-01 08:00:00'),
(15, 5, 'Kitsune', 'Chó', 'Chó Shiba', 'male', '2025-02-28', 9.60, 39.00, 'Vàng nâu trắng', 'Shiba Inu mặt bánh bao sạch sẽ như mèo, đi vệ sinh đúng chỗ, thích sưởi nắng ban công buổi sáng.', '/uploads/pets/cho-shiba.jpg', 'adopted', '2026-06-15 12:30:00', '2026-12-01 08:00:00'),

-- 10 loài Hamster (ID 16..25)
(16, 4, 'Bò Sữa', 'Hamster', 'Hamster Bear Bò Sữa', 'female', '2026-04-12', 0.13, 14.00, 'Trắng khoang đen', 'Bé Hamster Bear khoang đen trắng giống bò sữa, rất dạn tay, thích ăn hạt hướng dương và chạy wheel buổi tối.', '/uploads/pets/hamster-bear-bo-sua.jpg', 'active', '2026-06-16 08:00:00', '2026-12-01 08:00:00'),
(17, 3, 'Mật Ong', 'Hamster', 'Hamster Bear', 'male', '2026-05-03', 0.14, 15.00, 'Vàng mật ong', 'Hamster Bear lông ngắn mịn mũm mĩm, hai túi má luôn căng phồng hạt kê, ngủ cuộn tròn trong lót chuồng gỗ thông.', '/uploads/pets/hamster-bear.jpg', 'active', '2026-06-17 08:30:00', '2026-12-01 08:00:00'),
(18, 5, 'Lùn Tũn', 'Hamster', 'Hamster Campbell', 'male', '2026-04-28', 0.05, 9.00, 'Xám nâu sọc lưng', 'Chú chuột Hamster Campbell nhỏ xíu nhanh nhẹn, hay chui vào ống nhựa ngắm chủ làm việc.', '/uploads/pets/hamster-campbell.jpg', 'active', '2026-06-18 09:00:00', '2026-12-01 08:00:00'),
(19, 2, 'Cacao', 'Hamster', 'Hamster Mặt Nâu', 'female', '2026-06-01', 0.04, 8.50, 'Vàng cát mặt nâu', 'Robo Mặt Nâu bé nhỏ với đôi mắt đen láy tròn xoe, chạy wheel tốc độ cao cực kỳ vui mắt.', '/uploads/pets/hamster-mat-nau.jpg', 'active', '2026-06-19 09:30:00', '2026-12-01 08:00:00'),
(20, 4, 'Bánh Bao', 'Hamster', 'Hamster Mặt Trắng', 'female', '2026-05-19', 0.04, 8.00, 'Nâu vàng mặt trắng', 'Bé Robo Mặt Trắng đáng yêu, thích đào hang trong cát tắm thơm và nhấm nháp sâu gạo sấy.', '/uploads/pets/hamster-mat-trang.jpg', 'active', '2026-06-20 10:00:00', '2026-12-01 08:00:00'),
(21, 3, 'Hạt Dẻ', 'Hamster', 'Hamster Sóc', 'male', '2026-04-05', 0.05, 9.50, 'Xám tro sọc lưng đen', 'Bé Winter White màu sóc tự nhiên, hiền lành, cho phép vuốt nhẹ trên lòng bàn tay mà không cắn.', '/uploads/pets/hamster-soc.jpg', 'active', '2026-06-21 10:30:00', '2026-12-01 08:00:00'),
(22, 4, 'Gấu Xù', 'Hamster', 'Hamster Teddy Bear', 'male', '2026-03-18', 0.15, 16.00, 'Vàng kem xù dài', 'Hamster Teddy Bear lông dài bồng bềnh như thú nhồi bông, thích được chải lông nhẹ bằng bàn chải mềm.', '/uploads/pets/hamster-teddy-bear.jpg', 'active', '2026-06-22 11:00:00', '2026-12-01 08:00:00'),
(23, 5, 'Bạch Tuyết', 'Hamster', 'Hamster Trắng Sọc', 'female', '2026-05-25', 0.04, 9.00, 'Trắng muốt sọc lưng xám', 'Winter White Trắng Sọc tinh nghịch, rất thích ăn táo tươi cắt hạt lựu và leo cầu thang gỗ.', '/uploads/pets/hamster-trang-soc.jpg', 'active', '2026-06-23 11:30:00', '2026-12-01 08:00:00'),
(24, 8, 'Vằn Mây', 'Hamster', 'Hamster Trung Quốc', 'male', '2026-03-30', 0.05, 10.50, 'Nâu xám sọc mảnh', 'Hamster Trung Quốc thân dài đuôi thon, thích bám ngón tay chủ leo trèo như chú sóc tí hon.', '/uploads/pets/hamster-trung-quoc.jpg', 'active', '2026-06-24 12:00:00', '2026-12-01 08:00:00'),
(25, 3, 'Chanh Tươi', 'Hamster', 'Hamster Vàng Chanh', 'female', '2026-06-10', 0.05, 9.00, 'Vàng chanh nhạt', 'Bé Winter White Vàng Chanh tròn vo như quả chanh nhỏ, hay ngủ ngửa bụng trên nhà gốm mát.', '/uploads/pets/hamster-vang-chanh.jpg', 'active', '2026-06-25 12:30:00', '2026-12-01 08:00:00'),

-- 10 loài Mèo (ID 26..35)
(26, 4, 'Pharaoh', 'Mèo', 'Mèo Ai Cập (Sphynx)', 'male', '2024-07-14', 4.10, 26.00, 'Hồng da xám nhạt', 'Mèo Sphynx không lông thân thiện, thích chui vào chăn ấm ngủ cùng chủ và mặc áo len màu sắc vào mùa mưa.', '/uploads/pets/meo-ai-cap.jpg', 'active', '2026-06-26 08:00:00', '2026-12-01 08:00:00'),
(27, 3, 'Xám Mập', 'Mèo', 'Mèo Anh Lông Ngắn', 'male', '2024-01-20', 5.20, 25.00, 'Xám xanh (Blue)', 'Hoàng thượng ALN má bánh bao phúng phính, tính điềm đạm, cực kỳ nghiện pate cá ngừ và sưởi nắng ban công.', '/uploads/pets/meo-anh-long-ngan.jpg', 'lost', '2026-06-27 08:30:00', '2026-12-01 08:00:00'),
(28, 4, 'Bông Tuyết', 'Mèo', 'Mèo Ba Tư (Persian)', 'female', '2024-10-03', 3.60, 24.00, 'Trắng tinh', 'Công chúa mèo Ba Tư mặt tịt kiêu kỳ, bộ lông dài trắng muốt được chải chuốt mỗi ngày, thích nằm gối nhung.', '/uploads/pets/meo-ba-tu.jpg', 'active', '2026-06-28 09:00:00', '2026-12-01 08:00:00'),
(29, 5, 'Báo Gấm', 'Mèo', 'Mèo Bengal', 'male', '2024-05-27', 5.40, 29.00, 'Vàng nâu đốm báo', 'Chàng Bengal năng động với bộ lông đốm báo hoang dã óng ả, mê nhảy bắt cần câu mèo và chạy bánh xe tập thể dục.', '/uploads/pets/meo-bengal.jpg', 'active', '2026-06-29 09:30:00', '2026-12-01 08:00:00'),
(30, 3, 'Lùn Đáng Yêu', 'Mèo', 'Mèo Chân Ngắn (Munchkin)', 'female', '2025-03-11', 3.10, 17.50, 'Vàng trắng bicolor', 'Bé Munchkin chân ngắn tũn nhưng rất nhanh nhẹn, hay đứng bằng hai chân sau nhìn ngắm mọi người cực cưng.', '/uploads/pets/meo-chan-ngan.jpg', 'active', '2026-06-30 10:00:00', '2026-12-01 08:00:00'),
(31, 8, 'Sư Tử Con', 'Mèo', 'Mèo Lông Dài Mỹ', 'male', '2023-12-19', 6.80, 33.00, 'Nâu vằn bờm trắng', 'Mèo Maine Coon / Lông Dài Mỹ to khỏe, đuôi xù như chổi lông gà, tính tình hiền khô và biết chào khách.', '/uploads/pets/meo-long-dai-my.jpg', 'active', '2026-07-01 10:30:00', '2026-12-01 08:00:00'),
(32, 4, 'Mướp Nhỏ', 'Mèo', 'Mèo Mướp', 'female', '2025-08-15', 3.40, 23.00, 'Vằn mướp xám đen', 'Bé mèo mướp Việt Nam thông minh, bắt thằn lằn siêu đỉnh, đi vệ sinh thau cát chuẩn và rất biết nịnh chủ.', '/uploads/pets/meo-muop.jpg', 'adopted', '2026-07-02 11:00:00', '2026-12-01 08:00:00'),
(33, 2, 'Búp Bê', 'Mèo', 'Mèo Ragdoll', 'female', '2024-11-08', 4.70, 28.00, 'Trắng kem seal bicolor', 'Nàng Ragdoll mắt xanh ngọc bích, cứ bế lên là mềm nhũn ngoan ngoãn nằm gọn trong vòng tay.', '/uploads/pets/meo-ragdoll.jpg', 'active', '2026-07-03 11:30:00', '2026-12-01 08:00:00'),
(34, 5, 'Mochi', 'Mèo', 'Mèo Tai Cụp (Scottish Fold)', 'female', '2025-05-06', 3.90, 23.50, 'Xám bạc vằn nhẹ', 'Bé Scottish Fold đôi tai cụp tròn xoe như cục bánh mochi, tính cách hiền hòa thích nghe tiếng nhạc nhẹ.', '/uploads/pets/meo-tai-cup.jpg', 'active', '2026-07-04 12:00:00', '2026-12-01 08:00:00'),
(35, 3, 'Mặt Than', 'Mèo', 'Mèo Xiêm', 'male', '2024-09-21', 4.00, 26.50, 'Kem mặt tai chân nâu sẫm', 'Chú mèo Xiêm mắt xanh sáng rực, hay nói chuyện meo meo đáp lại chủ mỗi khi đi làm về.', '/uploads/pets/meo-xiem.jpg', 'active', '2026-07-05 12:30:00', '2026-12-01 08:00:00'),

-- 5 loài Sóc (ID 36..40)
(36, 4, 'Lượn Mây', 'Sóc', 'Sóc Bay Úc', 'male', '2025-06-14', 0.13, 16.00, 'Xám bạc sọc đen lưng', 'Bé Sugar Glider (Sóc Bay Úc) thích nằm trong túi vải trước ngực chủ, buổi tối lướt bay từ vai sang tay cực khéo.', '/uploads/pets/soc-bay-uc.jpg', 'active', '2026-07-06 08:00:00', '2026-12-01 08:00:00'),
(37, 3, 'Đuôi Xù', 'Sóc', 'Sóc Bông', 'female', '2025-09-02', 0.35, 22.00, 'Nâu đỏ bụng trắng', 'Bé sóc bông đuôi xù rậm đáng yêu, rất mê gặm hạt óc chó, hạt dẻ cười và nhảy nhót trên cành gỗ.', '/uploads/pets/soc-bong.jpg', 'active', '2026-07-07 08:30:00', '2026-12-01 08:00:00'),
(38, 5, 'Alvin', 'Sóc', 'Sóc Chuột', 'male', '2026-01-17', 0.11, 14.00, 'Nâu sọc trắng đen lưng', 'Bé sóc chuột Chipmunk lanh lợi, hai má phồng to khi giấu hạt, cực kỳ hiếu động và thích đào rêu.', '/uploads/pets/soc-chuot.jpg', 'active', '2026-07-08 09:00:00', '2026-12-01 08:00:00'),
(39, 8, 'Prairie', 'Sóc', 'Sóc Đất Bắc Mỹ', 'male', '2025-04-29', 0.95, 30.00, 'Vàng nâu cát', 'Chú sóc đất Bắc Mỹ mũm mĩm, hay đứng thẳng hai chân cảnh giới và phát tiếng kêu yahoo cực kỳ thân thiện.', '/uploads/pets/soc-dat-bac-my.jpg', 'active', '2026-07-09 09:30:00', '2026-12-01 08:00:00'),
(40, 2, 'Nâu Bé', 'Sóc', 'Sóc Đất', 'female', '2025-11-24', 0.28, 19.00, 'Nâu đất sọc kem', 'Bé sóc đất hiền khô, thích ăn bắp non, táo ngọt và nằm phơi nắng nhẹ buổi sáng trong lồng rộng.', '/uploads/pets/soc-dat.jpg', 'active', '2026-07-10 10:00:00', '2026-12-01 08:00:00'),

-- 5 loài Thỏ (ID 41..45)
(41, 4, 'Bông Xù', 'Thỏ', 'Thỏ Bông', 'female', '2025-10-12', 1.60, 24.00, 'Trắng kem', 'Bé Thỏ Bông lông mịn mượt như nhung, thích ăn cỏ khô Timothy và rau xà lách giòn, rất dạn người.', '/uploads/pets/tho-bong.jpg', 'adopted', '2026-07-11 08:00:00', '2026-12-01 08:00:00'),
(42, 3, 'Simba', 'Thỏ', 'Thỏ Đầu Sư Tử', 'male', '2025-08-03', 1.45, 22.00, 'Nâu xám bờm trắng', 'Chú Thỏ Đầu Sư Tử có chỏm lông bờm xù quanh mặt cực ngầu nhưng tính tình nhút nhát dễ thương.', '/uploads/pets/tho-dau-su-tu.jpg', 'active', '2026-07-12 08:30:00', '2026-12-01 08:00:00'),
(43, 5, 'Nhung Mịn', 'Thỏ', 'Thỏ Lông Nhung', 'female', '2025-12-05', 1.75, 25.00, 'Xám khói', 'Bé Thỏ Rex lông nhung sờ êm tay như thảm lụa, đi vệ sinh đúng khay gỗ nén và rất thích được xoa đầu.', '/uploads/pets/tho-long-nhung.jpg', 'active', '2026-07-13 09:00:00', '2026-12-01 08:00:00'),
(44, 4, 'Bé Tí', 'Thỏ', 'Thỏ Lùn', 'male', '2026-02-11', 0.95, 18.00, 'Trắng mắt hồng', 'Bé Thỏ Lùn Hà Lan Netherland Dwarf tai ngắn nhỏ xíu, chỉ nặng chưa tới 1kg, thích chạy vòng quanh chân chủ.', '/uploads/pets/tho-lun.jpg', 'active', '2026-07-14 09:30:00', '2026-12-01 08:00:00'),
(45, 2, 'Cụp Tai', 'Thỏ', 'Thỏ Tai Cụp', 'female', '2025-07-19', 1.80, 23.00, 'Vàng kem trắng', 'Bé thỏ Holland Lop đôi tai dài rủ xuống hai bên má phúng phính, cực kỳ hiền và hay ngủ trưa cạnh gối ôm.', '/uploads/pets/tho-tai-cup.jpg', 'active', '2026-07-15 10:00:00', '2026-12-01 08:00:00'),

-- 5 loài Chim / Vẹt (ID 46..50)
(46, 3, 'Mào Đỏ', 'Chim', 'Vẹt Chào Mào', 'male', '2025-05-01', 0.04, 18.00, 'Nâu đen má trắng tách đỏ', 'Chú chim dạn người hót líu lo mỗi sáng sớm, thích ăn chuối chín, cào cào và tắm nước mát trong lồng.', '/uploads/pets/vet-chao-mao.jpg', 'lost', '2026-07-16 08:00:00', '2026-12-01 08:00:00'),
(47, 5, 'Mào Vàng', 'Chim', 'Vẹt Mào Úc', 'male', '2025-03-22', 0.10, 31.00, 'Xám trắng má cam mào vàng', 'Chú Vẹt Cockatiel thông minh biết huýt sáo theo giai điệu, thích đậu trên vai chủ xem phim buổi tối.', '/uploads/pets/vet-mao-uc.jpg', 'active', '2026-07-17 08:30:00', '2026-12-01 08:00:00'),
(48, 4, 'Đào Hồng', 'Chim', 'Vẹt Mẫu Đơn', 'female', '2025-09-14', 0.05, 16.00, 'Xanh lá mặt cam hồng', 'Bé Lovebird (Vẹt Mẫu Đơn) màu sắc rực rỡ, quấn chủ và thích gặm đồ chơi gỗ màu sắc.', '/uploads/pets/vet-mau-don.jpg', 'active', '2026-07-18 09:00:00', '2026-12-01 08:00:00'),
(49, 8, 'Mặt Trời', 'Chim', 'Vẹt Sun Conure', 'male', '2024-12-08', 0.12, 29.00, 'Vàng cam cánh xanh lam', 'Bé Vẹt Sun Conure lông rực như ánh mặt trời, đã tập free-flight cơ bản và biết gọi tên khi thấy đồ ăn.', '/uploads/pets/vet-sun-conure.jpg', 'adopted', '2026-07-19 09:30:00', '2026-12-01 08:00:00'),
(50, 3, 'Yến Xanh', 'Chim', 'Vẹt Yến Phụng', 'female', '2026-01-09', 0.04, 17.50, 'Xanh dương trắng', 'Bé Vẹt Yến Phụng nhỏ nhắn lanh lợi, thích ríu rít trò chuyện cùng gương và ăn hạt kê chùm.', '/uploads/pets/vet-yen-phung.jpg', 'active', '2026-07-20 10:00:00', '2026-12-01 08:00:00');

-- 5. BẢNG pet_images (50 bản ghi)
INSERT INTO `pet_images` (`id`, `pet_id`, `image_url`, `caption`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, '/uploads/pets/ca-7-mau.jpg', 'Cá 7 màu Cầu Vồng bơi lội rực rỡ trong hồ thủy sinh', 1, '2026-06-01 08:00:00', '2026-12-01 08:00:00'),
(2, 2, '/uploads/pets/ca-koi.jpg', 'Cá Koi Kohaku màu trắng đỏ nổi bật dưới làn nước trong', 1, '2026-06-02 08:15:00', '2026-12-01 08:00:00'),
(3, 3, '/uploads/pets/ca-neon.jpg', 'Đàn Cá Neon phát sáng xanh rực dưới ánh đèn hồ', 1, '2026-06-03 09:00:00', '2026-12-01 08:00:00'),
(4, 4, '/uploads/pets/ca-vang.jpg', 'Cá Vàng Mũ Đỏ vây đuôi thướt tha đang tìm thức ăn', 1, '2026-06-04 09:30:00', '2026-12-01 08:00:00'),
(5, 5, '/uploads/pets/ca-xiem.jpg', 'Cá Xiêm Hỏa Long xòe vây oai vệ khoe sắc đỏ rực', 1, '2026-06-05 10:00:00', '2026-12-01 08:00:00'),
(6, 6, '/uploads/pets/cho-alaska.jpg', 'Bé Alaska Bão Tuyết bộ lông dày mượt sau khi đi spa', 1, '2026-06-06 08:00:00', '2026-12-01 08:00:00'),
(7, 7, '/uploads/pets/cho-chihuahua.jpg', 'Bé Chihuahua Hạt Tiêu đôi tai vểnh ngơ ngác trước ống kính', 1, '2026-06-07 08:30:00', '2026-12-01 08:00:00'),
(8, 8, '/uploads/pets/cho-corgi.jpg', 'Corgi Mông Đào cười tươi rói khi đi dạo công viên', 1, '2026-06-08 09:00:00', '2026-12-01 08:00:00'),
(9, 9, '/uploads/pets/cho-golden.jpg', 'Golden Nắng Vàng ngồi ngoan ngoãn chờ thưởng bánh', 1, '2026-06-09 09:30:00', '2026-12-01 08:00:00'),
(10, 10, '/uploads/pets/cho-husky.jpg', 'Husky Ngáo Đá tạo dáng cực ngầu với đôi mắt xanh biếc', 1, '2026-06-10 10:00:00', '2026-12-01 08:00:00'),
(11, 11, '/uploads/pets/cho-phoc-soc.jpg', 'Phốc Sóc Bông Gòn tròn xoe như gấu bông nhỏ', 1, '2026-06-11 10:30:00', '2026-12-01 08:00:00'),
(12, 12, '/uploads/pets/cho-poodle.jpg', 'Poodle Socola vừa được tỉa lông gọn gàng đáng yêu', 1, '2026-06-12 11:00:00', '2026-12-01 08:00:00'),
(13, 13, '/uploads/pets/cho-pug.jpg', 'Pug Xệ Mặt với biểu cảm hờn dỗi hài hước', 1, '2026-06-13 11:30:00', '2026-12-01 08:00:00'),
(14, 14, '/uploads/pets/cho-samoyed.jpg', 'Samoyed Mây Trắng nụ cười thiên thần trắng tinh khôi', 1, '2026-06-14 12:00:00', '2026-12-01 08:00:00'),
(15, 15, '/uploads/pets/cho-shiba.jpg', 'Shiba Kitsune khuôn mặt bánh bao phúng phính', 1, '2026-06-15 12:30:00', '2026-12-01 08:00:00'),
(16, 16, '/uploads/pets/hamster-bear-bo-sua.jpg', 'Hamster Bear Bò Sữa đang nhâm nhi hạt hướng dương', 1, '2026-06-16 08:00:00', '2026-12-01 08:00:00'),
(17, 17, '/uploads/pets/hamster-bear.jpg', 'Hamster Bear Mật Ong tròn mũm mĩm trên lòng bàn tay', 1, '2026-06-17 08:30:00', '2026-12-01 08:00:00'),
(18, 18, '/uploads/pets/hamster-campbell.jpg', 'Hamster Campbell Lùn Tũn ngó nghiêng khám phá lồng mới', 1, '2026-06-18 09:00:00', '2026-12-01 08:00:00'),
(19, 19, '/uploads/pets/hamster-mat-nau.jpg', 'Hamster Mặt Nâu Cacao bé xíu với đôi mắt đen tròn', 1, '2026-06-19 09:30:00', '2026-12-01 08:00:00'),
(20, 20, '/uploads/pets/hamster-mat-trang.jpg', 'Hamster Mặt Trắng Bánh Bao thích thú trong khay cát tắm', 1, '2026-06-20 10:00:00', '2026-12-01 08:00:00'),
(21, 21, '/uploads/pets/hamster-soc.jpg', 'Hamster Sóc Hạt Dẻ ngoan ngoãn ngồi ăn bánh cốm', 1, '2026-06-21 10:30:00', '2026-12-01 08:00:00'),
(22, 22, '/uploads/pets/hamster-teddy-bear.jpg', 'Hamster Teddy Bear Gấu Xù bộ lông dài bồng bềnh', 1, '2026-06-22 11:00:00', '2026-12-01 08:00:00'),
(23, 23, '/uploads/pets/hamster-trang-soc.jpg', 'Hamster Trắng Sọc Bạch Tuyết đáng yêu bên hạt kê', 1, '2026-06-23 11:30:00', '2026-12-01 08:00:00'),
(24, 24, '/uploads/pets/hamster-trung-quoc.jpg', 'Hamster Trung Quốc Vằn Mây leo trèo cực khéo', 1, '2026-06-24 12:00:00', '2026-12-01 08:00:00'),
(25, 25, '/uploads/pets/hamster-vang-chanh.jpg', 'Hamster Vàng Chanh tròn vo ngủ ngon lành', 1, '2026-06-25 12:30:00', '2026-12-01 08:00:00'),
(26, 26, '/uploads/pets/meo-ai-cap.jpg', 'Mèo Ai Cập Pharaoh với ánh mắt sắc sảo đầy cuốn hút', 1, '2026-06-26 08:00:00', '2026-12-01 08:00:00'),
(27, 27, '/uploads/pets/meo-anh-long-ngan.jpg', 'Mèo Anh Lông Ngắn Xám Mập sưởi nắng ban công', 1, '2026-06-27 08:30:00', '2026-12-01 08:00:00'),
(28, 28, '/uploads/pets/meo-ba-tu.jpg', 'Mèo Ba Tư Bông Tuyết kiêu sa với bộ lông trắng muốt', 1, '2026-06-28 09:00:00', '2026-12-01 08:00:00'),
(29, 29, '/uploads/pets/meo-bengal.jpg', 'Mèo Bengal Báo Gấm khoe bộ lông hoa văn đốm báo', 1, '2026-06-29 09:30:00', '2026-12-01 08:00:00'),
(30, 30, '/uploads/pets/meo-chan-ngan.jpg', 'Mèo Chân Ngắn Munchkin tò mò nhìn ống kính máy ảnh', 1, '2026-06-30 10:00:00', '2026-12-01 08:00:00'),
(31, 31, '/uploads/pets/meo-long-dai-my.jpg', 'Mèo Lông Dài Mỹ Sư Tử Con vóc dáng oai vệ', 1, '2026-07-01 10:30:00', '2026-12-01 08:00:00'),
(32, 32, '/uploads/pets/meo-muop.jpg', 'Mèo Mướp Nhỏ nằm cuộn tròn ngoan ngoãn trên đệm êm', 1, '2026-07-02 11:00:00', '2026-12-01 08:00:00'),
(33, 33, '/uploads/pets/meo-ragdoll.jpg', 'Mèo Ragdoll Búp Bê đôi mắt xanh biếc long lanh', 1, '2026-07-03 11:30:00', '2026-12-01 08:00:00'),
(34, 34, '/uploads/pets/meo-tai-cup.jpg', 'Mèo Tai Cụp Mochi tròn trịa đáng yêu hết nấc', 1, '2026-07-04 12:00:00', '2026-12-01 08:00:00'),
(35, 35, '/uploads/pets/meo-xiem.jpg', 'Mèo Xiêm Mặt Than dáng thanh thoát quý phái', 1, '2026-07-05 12:30:00', '2026-12-01 08:00:00'),
(36, 36, '/uploads/pets/soc-bay-uc.jpg', 'Sóc Bay Úc Lượn Mây ngó đầu khỏi túi ngủ êm ái', 1, '2026-07-06 08:00:00', '2026-12-01 08:00:00'),
(37, 37, '/uploads/pets/soc-bong.jpg', 'Sóc Bông Đuôi Xù đang ôm hạt óc chó thưởng thức', 1, '2026-07-07 08:30:00', '2026-12-01 08:00:00'),
(38, 38, '/uploads/pets/soc-chuot.jpg', 'Sóc Chuột Alvin sọc lưng nổi bật đang tìm hạt dẻ', 1, '2026-07-08 09:00:00', '2026-12-01 08:00:00'),
(39, 39, '/uploads/pets/soc-dat-bac-my.jpg', 'Sóc Đất Bắc Mỹ Prairie đứng thẳng bằng hai chân sau', 1, '2026-07-09 09:30:00', '2026-12-01 08:00:00'),
(40, 40, '/uploads/pets/soc-dat.jpg', 'Sóc Đất Nâu Bé tắm nắng sớm trong khu vườn nhỏ', 1, '2026-07-10 10:00:00', '2026-12-01 08:00:00'),
(41, 41, '/uploads/pets/tho-bong.jpg', 'Thỏ Bông Xù thưởng thức cỏ Timothy xanh mướt', 1, '2026-07-11 08:00:00', '2026-12-01 08:00:00'),
(42, 42, '/uploads/pets/tho-dau-su-tu.jpg', 'Thỏ Đầu Sư Tử Simba với chỏm lông bờm bồng bềnh', 1, '2026-07-12 08:30:00', '2026-12-01 08:00:00'),
(43, 43, '/uploads/pets/tho-long-nhung.jpg', 'Thỏ Lông Nhung mịn màng nằm thư giãn', 1, '2026-07-13 09:00:00', '2026-12-01 08:00:00'),
(44, 44, '/uploads/pets/tho-lun.jpg', 'Thỏ Lùn Bé Tí nhỏ nhắn lọt thỏm trong giỏ mây', 1, '2026-07-14 09:30:00', '2026-12-01 08:00:00'),
(45, 45, '/uploads/pets/tho-tai-cup.jpg', 'Thỏ Tai Cụp hai tai dài rủ xuống má phúng phính', 1, '2026-07-15 10:00:00', '2026-12-01 08:00:00'),
(46, 46, '/uploads/pets/vet-chao-mao.jpg', 'Chào Mào Mào Đỏ đứng cầu hót vang buổi sáng', 1, '2026-07-16 08:00:00', '2026-12-01 08:00:00'),
(47, 47, '/uploads/pets/vet-mao-uc.jpg', 'Vẹt Mào Úc Mào Vàng má cam rạng rỡ đậu trên tay chủ', 1, '2026-07-17 08:30:00', '2026-12-01 08:00:00'),
(48, 48, '/uploads/pets/vet-mau-don.jpg', 'Vẹt Mẫu Đơn Đào Hồng bộ lông xanh cam tươi tắn', 1, '2026-07-18 09:00:00', '2026-12-01 08:00:00'),
(49, 49, '/uploads/pets/vet-sun-conure.jpg', 'Vẹt Sun Conure Mặt Trời màu vàng cam rực rỡ', 1, '2026-07-19 09:30:00', '2026-12-01 08:00:00'),
(50, 50, '/uploads/pets/vet-yen-phung.jpg', 'Vẹt Yến Phụng Yến Xanh ríu rít đậu trên cành gỗ', 1, '2026-07-20 10:00:00', '2026-12-01 08:00:00');

-- 6. BẢNG pet_health_records (30 bản ghi)
INSERT INTO `pet_health_records` (`id`, `pet_id`, `record_type`, `title`, `description`, `clinic_name`, `record_date`, `next_due_date`, `attachment_url`, `created_at`, `updated_at`) VALUES
(1, 6, 'vaccination', 'Tiêm nhắc lại Vaccine 7 bệnh cho chó lớn', 'Tiêm Vanguard Plus 5/L đầy đủ, bé Bão Tuyết hợp tác tốt và không sốt sau tiêm.', 'PetXinh', '2026-04-10', '2027-04-10', NULL, '2026-04-10 10:00:00', '2026-04-10 10:00:00'),
(2, 6, 'deworming', 'Tẩy giun định kỳ chó trọng lượng lớn', 'Sử dụng 3.5 viên Drontal Plus theo cân nặng 36.5kg, tiêu hóa ổn định.', 'PetXinh', '2026-10-10', '2027-01-10', NULL, '2026-10-10 09:30:00', '2026-10-10 09:30:00'),
(3, 7, 'vaccination', 'Tiêm phòng dại Rabisin hàng năm', 'Tiêm 1 liều Rabisin định kỳ cho bé Chihuahua, kiểm tra răng miệng sạch.', 'PAWO Pet Shop Quận 7', '2026-05-15', '2027-05-15', NULL, '2026-05-15 14:00:00', '2026-05-15 14:00:00'),
(4, 8, 'checkup', 'Khám xương khớp và cột sống Corgi', 'Bác sĩ kiểm tra khớp háng và đĩa đệm, chỉ số vận động bình thường, cần giữ cân dưới 12kg.', 'Shiny Pet Spa & Hotel', '2026-09-02', '2027-03-02', NULL, '2026-09-02 15:20:00', '2026-09-02 15:20:00'),
(5, 9, 'treatment', 'Điều trị viêm tai ngoài do ẩm sau bơi', 'Vệ sinh ống tai bằng Epi-Otic và nhỏ thuốc Otibiotic 7 ngày, đã khỏi hoàn toàn.', 'PetXinh', '2026-08-18', '2026-08-25', NULL, '2026-08-18 11:10:00', '2026-08-18 11:10:00'),
(6, 10, 'vaccination', 'Tiêm phòng 7 bệnh + Ho cũi chó', 'Tiêm đủ phác đồ 7 bệnh và vaccine phòng ho cũi chó trước mùa mưa.', 'OhMyPet Petshop', '2026-07-05', '2027-07-05', NULL, '2026-07-05 16:00:00', '2026-07-05 16:00:00'),
(7, 11, 'checkup', 'Cạo vôi răng siêu âm và khám tổng quát', 'Răng hàm sạch mảng bám, nhịp tim và hô hấp hoàn toàn bình thường.', 'Hachiko Petshop Thủ Đức', '2026-11-01', '2027-05-01', NULL, '2026-11-01 10:30:00', '2026-11-01 10:30:00'),
(8, 12, 'deworming', 'Nhỏ gáy phòng ve rận và giun tim NexGard Spectra', 'Dùng 1 viên nhai NexGard Spectra 3.5-7.5kg, lông da sạch bóng không ve.', 'Pet Mart', '2026-11-15', '2026-12-15', NULL, '2026-11-15 09:00:00', '2026-11-15 09:00:00'),
(9, 13, 'checkup', 'Kiểm tra hô hấp và vệ sinh nếp nhăn mặt', 'Nếp nhăn vùng mũi khô ráo, bác sĩ hướng dẫn lau mặt hàng ngày sau ăn.', 'Boss City Pet Shop', '2026-09-20', '2027-03-20', NULL, '2026-09-20 14:40:00', '2026-09-20 14:40:00'),
(10, 14, 'vaccination', 'Tiêm nhắc lại Vaccine 7 bệnh và Dại', 'Bé Samoyed đủ cân nặng và sức khỏe tốt để tiêm nhắc cả 2 mũi.', 'Petstore - Pet Shop & Spa Thú Cưng Quận 9', '2026-06-22', '2027-06-22', NULL, '2026-06-22 10:00:00', '2026-06-22 10:00:00'),
(11, 15, 'surgery', 'Phẫu thuật triệt sản chó đực thẩm mỹ', 'Vết mổ nhỏ khâu chỉ tự tiêu, hồi phục sau 7 ngày ăn uống bình thường.', 'ILU Pet', '2026-08-03', NULL, NULL, '2026-08-03 13:30:00', '2026-08-03 13:30:00'),
(12, 26, 'checkup', 'Kiểm tra da liễu và siêu âm tim định kỳ Sphynx', 'Da sạch không nấm, tim mạch ổn định, cần bôi kem dưỡng ẩm chuyên dụng cho mèo.', 'Kin Neko Pet Shop', '2026-10-12', '2027-04-12', NULL, '2026-10-12 11:00:00', '2026-10-12 11:00:00'),
(13, 27, 'vaccination', 'Tiêm phòng 4 bệnh mèo PureVax', 'Tiêm mũi phòng giảm bạch cầu, herpes, calici và chlamydia cho mèo ALN.', 'PetXinh', '2026-05-28', '2027-05-28', NULL, '2026-05-28 09:45:00', '2026-05-28 09:45:00'),
(14, 28, 'treatment', 'Vệ sinh tuyến lệ và trị nấm nhẹ vùng cổ', 'Tắm thuốc Ketoconazole kết hợp lau mắt hằng ngày, lông mọc lại dày đẹp.', 'Pet''s Home Gò Vấp', '2026-09-10', '2026-09-24', NULL, '2026-09-10 15:00:00', '2026-09-10 15:00:00'),
(15, 29, 'deworming', 'Nhỏ gáy Revolution Plus cho mèo Bengal', 'Phòng nội ngoại ký sinh trùng, giun tim và rận tai định kỳ mỗi tháng.', 'HDPET Cs3', '2026-11-20', '2026-12-20', NULL, '2026-11-20 17:00:00', '2026-11-20 17:00:00'),
(16, 30, 'vaccination', 'Tiêm mũi 2 Vaccine 4 bệnh cho mèo con', 'Bé Munchkin tiêm mũi 2 đúng hẹn, không phản ứng phụ.', 'Tiểu Joon Joon Pet Shop', '2026-04-18', '2027-04-18', NULL, '2026-04-18 10:15:00', '2026-04-18 10:15:00'),
(17, 31, 'checkup', 'Xét nghiệm máu sinh hóa tổng quát', 'Chỉ số gan thận, đường huyết ở mức chuẩn, cân nặng 6.8kg khỏe mạnh.', 'Shiny Pet Spa & Hotel', '2026-10-05', '2027-04-05', NULL, '2026-10-05 08:45:00', '2026-10-05 08:45:00'),
(18, 32, 'surgery', 'Phẫu thuật triệt sản mèo cái cứu hộ', 'Hồi sức nhanh, mặc áo bảo hộ 7 ngày vết thương liền đẹp hoàn toàn.', 'Puchi Pet', '2026-09-14', NULL, NULL, '2026-09-14 14:00:00', '2026-09-14 14:00:00'),
(19, 33, 'deworming', 'Uống thuốc tẩy giun Drontal Cat', 'Uống 1 viên Drontal cho mèo trên 4kg, ăn pate bình thường.', 'VC Pet Shop', '2026-10-28', '2027-01-28', NULL, '2026-10-28 11:20:00', '2026-10-28 11:20:00'),
(20, 34, 'checkup', 'Kiểm tra khớp xương mèo Scottish Fold', 'Khớp đuôi và chân linh hoạt tốt, bổ sung thêm dầu cá hồi và glucosamine.', 'Boss City Pet Shop', '2026-11-08', '2027-05-08', NULL, '2026-11-08 16:30:00', '2026-11-08 16:30:00'),
(21, 35, 'vaccination', 'Tiêm phòng Dại và 4 bệnh định kỳ', 'Tiêm phòng đầy đủ sổ tiêm chủng cho bé mèo Xiêm.', 'Okyo Pet Shop', '2026-07-19', '2027-07-19', NULL, '2026-07-19 10:00:00', '2026-07-19 10:00:00'),
(22, 41, 'checkup', 'Khám răng cửa và đường tiêu hóa thỏ', 'Răng mài đều đẹp nhờ ăn đủ cỏ Timothy, phân viên tròn đều.', 'Tiệm thú cưng ALU Biên Hòa', '2026-08-25', '2027-02-25', NULL, '2026-08-25 14:00:00', '2026-08-25 14:00:00'),
(23, 42, 'treatment', 'Trị ghẻ tai nhẹ ở thỏ bằng thuốc nhỏ chuyên dụng', 'Vệ sinh ráy tai và nhỏ Ivermectin liều chuẩn thú y ngoại lai, hết sạch sau 10 ngày.', 'Chaien Pet Shop', '2026-10-02', '2026-10-16', NULL, '2026-10-02 15:30:00', '2026-10-02 15:30:00'),
(24, 45, 'checkup', 'Cắt móng và kiểm tra lông bàn chân thỏ tai cụp', 'Móng được cắt gọn an toàn, đệm chân không bị loét pododermatitis.', 'JB petgarden', '2026-11-12', '2027-01-12', NULL, '2026-11-12 09:40:00', '2026-11-12 09:40:00'),
(25, 47, 'checkup', 'Khám phân tươi và mỏ vẹt Mào Úc', 'Không có ký sinh trùng đường ruột, mỏ và móng cân đối khỏe mạnh.', 'Shop Thú Cưng Mập Pet Hourse', '2026-09-29', '2027-03-29', NULL, '2026-09-29 10:20:00', '2026-09-29 10:20:00'),
(26, 49, 'deworming', 'Tẩy giun định kỳ cho vẹt Sun Conure', 'Pha thuốc tẩy giun chuyên dụng cho chim cảnh liều lượng chính xác theo 120g.', 'PetXinh', '2026-10-18', '2027-04-18', NULL, '2026-10-18 11:00:00', '2026-10-18 11:00:00'),
(27, 22, 'checkup', 'Kiểm tra túi má và răng cửa Hamster Teddy Bear', 'Hai túi má sạch không dính thức ăn ướt, răng cửa độ dài chuẩn.', 'OhMyPet Petshop', '2026-11-05', '2027-02-05', NULL, '2026-11-05 16:00:00', '2026-11-05 16:00:00'),
(28, 36, 'checkup', 'Kiểm tra dinh dưỡng canxi cho Sóc Bay Úc', 'Tỉ lệ canxi/phốt pho trong khẩu phần tốt, không có dấu hiệu liệt chân sau.', 'Hachiko Petshop Thủ Đức', '2026-10-22', '2027-04-22', NULL, '2026-10-22 14:15:00', '2026-10-22 14:15:00'),
(29, 39, 'deworming', 'Xổ giun định kỳ cho Sóc Đất Bắc Mỹ', 'Bé ăn uống bình thường sau xổ giun, hoạt bát và tăng cân đều.', 'ILU Pet', '2026-09-15', '2027-03-15', NULL, '2026-09-15 10:50:00', '2026-09-15 10:50:00'),
(30, 2, 'treatment', 'Tắm muối và xử lý ký sinh trùng hồ cá Koi', 'Kiểm tra pH nước đạt 7.2, xử lý phòng nấm mang định kỳ giao mùa.', 'Thực hiện tại nhà', '2026-11-18', '2027-02-18', NULL, '2026-11-18 08:30:00', '2026-11-18 08:30:00');

-- 7. BẢNG health_reminders (25 bản ghi)
INSERT INTO `health_reminders` (`id`, `pet_id`, `user_id`, `title`, `reminder_type`, `reminder_date`, `repeat_type`, `note`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, 3, 'Nhỏ gáy phòng ve rận cho bé Bão Tuyết', 'medication', '2026-12-20 08:30:00', 'monthly', 'Không tắm trong 48 giờ sau khi nhỏ thuốc vào gáy.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(2, 6, 3, 'Đưa Bão Tuyết đi spa chải lông rụng', 'grooming', '2026-12-24 14:00:00', 'monthly', 'Đặt lịch tại Hachiko Petshop Thủ Đức để thổi lông tơ.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(3, 7, 4, 'Tiêm nhắc lại Vaccine dại cho Hạt Tiêu', 'vaccine', '2027-05-15 09:00:00', 'yearly', 'Mang theo sổ tiêm chủng màu xanh khi tới phòng khám.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(4, 9, 4, 'Tẩy giun quý 1 cho Golden Nắng Vàng', 'deworming', '2027-01-05 08:00:00', 'monthly', 'Cho uống thuốc trước bữa ăn sáng 30 phút.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(5, 10, 3, 'Dắt Husky Ngáo Đá chạy bộ công viên buổi tối', 'care', '2026-12-19 18:30:00', 'daily', 'Mang theo bình nước và túi nhặt phân cho bé.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(6, 11, 2, 'Cắt tỉa tạo hình gấu Boo cho Bông Gòn', 'grooming', '2026-12-28 10:00:00', 'monthly', 'Đặt lịch groomer tại Pet''s Home Gò Vấp.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(7, 13, 5, 'Lau nếp nhăn mặt và nhỏ nước muối sinh lý cho Pug', 'care', '2026-12-18 20:00:00', 'daily', 'Lau khô bằng bông tẩy trang mềm tránh hăm da.', 'completed', '2026-12-01 08:00:00', '2026-12-18 08:00:00'),
(8, 14, 4, 'Tắm sấy khô dưỡng lông trắng cho Samoyed Mây Trắng', 'grooming', '2026-12-22 15:00:00', 'weekly', 'Dùng dầu xả dưỡng ẩm chống xơ rối vùng đuôi.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(9, 26, 4, 'Lau mình bằng khăn ấm và bôi dưỡng ẩm cho Sphynx', 'care', '2026-12-19 21:00:00', 'weekly', 'Vệ sinh kỹ phần kẽ tai và móng cho Pharaoh.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(10, 28, 4, 'Chải lông ngừa búi lông cho Mèo Ba Tư Bông Tuyết', 'grooming', '2026-12-19 19:30:00', 'daily', 'Dùng lược răng xoay kết hợp xịt dưỡng chống tĩnh điện.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(11, 29, 5, 'Nhỏ gáy Revolution Plus tháng 12 cho Bengal Báo Gấm', 'medication', '2026-12-20 20:00:00', 'monthly', 'Kiểm tra cân nặng trước khi nhỏ đúng tuýp.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(12, 30, 3, 'Cắt móng và vệ sinh tai cho mèo Munchkin', 'grooming', '2026-12-21 10:00:00', 'weekly', 'Thưởng súp thưởng Ciao sau khi cắt móng xong.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(13, 31, 8, 'Tái khám sinh hóa máu định kỳ cho mèo Sư Tử Con', 'checkup', '2027-04-05 09:00:00', 'none', 'Nhịn ăn 6 tiếng trước khi lấy máu xét nghiệm.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(14, 33, 2, 'Cho Ragdoll Búp Bê uống gel tiêu búi lông', 'medication', '2026-12-20 18:00:00', 'weekly', 'Bôi 2cm gel lên mu bàn chân hoặc cho liếm trực tiếp.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(15, 34, 5, 'Bổ sung viên nhai Glucosamine cho mèo Mochi', 'medication', '2026-12-19 08:00:00', 'daily', 'Trộn chung vào pate buổi sáng giúp bảo vệ sụn khớp.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(16, 16, 4, 'Thay lót chuồng mùn cưa nén cho Hamster Bò Sữa', 'care', '2026-12-21 17:00:00', 'weekly', 'Rửa sạch bình nước bi và wheel chạy bằng nước ấm.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(17, 22, 4, 'Chải lông và kiểm tra cát tắm cho Teddy Bear Gấu Xù', 'grooming', '2026-12-19 20:30:00', 'weekly', 'Thay cát tắm mới có hương hoa oải hương dịu nhẹ.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(18, 25, 3, 'Bổ sung rau cải ngọt và sâu sấy cho Hamster Chanh Tươi', 'care', '2026-12-18 19:00:00', 'daily', 'Rau rửa sạch để thật ráo nước tránh tiêu chảy.', 'completed', '2026-12-01 08:00:00', '2026-12-18 08:00:00'),
(19, 36, 4, 'Pha mật ong dinh dưỡng HPW cho Sóc Bay Úc Lượn Mây', 'care', '2026-12-18 21:00:00', 'daily', 'Cho ăn kèm trái cây tươi cắt nhỏ vào buổi tối.', 'completed', '2026-12-01 08:00:00', '2026-12-18 08:00:00'),
(20, 39, 8, 'Tái khám và kiểm tra phân Sóc Đất Bắc Mỹ', 'checkup', '2027-03-15 10:00:00', 'none', 'Đem mẫu phân tươi đến phòng khám thú y ngoại lai.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(21, 42, 3, 'Bổ sung cỏ Timothy tươi và vệ sinh khay vệ sinh Thỏ Simba', 'care', '2026-12-19 07:30:00', 'daily', 'Kiểm tra bình nước tự động không bị tắc.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(22, 45, 2, 'Cắt móng định kỳ cho Thỏ Tai Cụp', 'grooming', '2027-01-12 10:30:00', 'monthly', 'Đưa qua JB petgarden cắt móng và chải lông.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(23, 47, 5, 'Phun sương tắm nắng sáng cho Vẹt Mào Úc', 'care', '2026-12-19 08:00:00', 'weekly', 'Tắm nắng nhẹ trước 9h sáng trong 15 phút để tổng hợp vitamin D3.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(24, 2, 5, 'Thay 20% nước và vệ sinh lọc hồ Cá Koi Kohaku', 'care', '2026-12-20 07:00:00', 'weekly', 'Bổ sung men vi sinh làm trong nước sau khi thay.', 'pending', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(25, 4, 3, 'Kiểm tra độ pH và lọc thác hồ Cá Vàng Mũ Đỏ', 'care', '2026-12-16 18:00:00', 'weekly', 'Đã kiểm tra ổn định ở mức pH 7.0, cá bơi khỏe.', 'completed', '2026-12-01 08:00:00', '2026-12-16 18:00:00');

-- 8. BẢNG post_categories (5 bản ghi)
INSERT INTO `post_categories` (`id`, `name`, `slug`, `description`, `status`) VALUES
(1, 'Chia sẻ kinh nghiệm', 'chia-se-kinh-nghiem', 'Kinh nghiệm nuôi dưỡng, huấn luyện và trị bệnh thường gặp ở thú cưng', 'active'),
(2, 'Khoảnh khắc đáng yêu', 'khoanh-khac-dang-yeu', 'Hình ảnh và câu chuyện hài hước hằng ngày của các boss', 'active'),
(3, 'Hỏi đáp - Tư vấn sức khỏe', 'hoi-dap-tu-van-suc-khoe', 'Trao đổi thắc mắc về triệu chứng, thuốc và chế độ ăn', 'active'),
(4, 'Tìm bạn giao lưu', 'tim-ban-giao-luu', 'Kết nối những người nuôi cùng giống chó mèo tại địa phương', 'active'),
(5, 'Dinh dưỡng & Thức ăn', 'dinh-duong-thuc-an', 'Đánh giá các loại hạt, pate và công thức tự nấu thức ăn tươi (BARF)', 'active');

-- 9. BẢNG posts (7 bản ghi)
INSERT INTO `posts` (`id`, `user_id`, `category_id`, `content`, `visibility`, `status`, `created_at`) VALUES
(1, 3, 1, 'Kinh nghiệm trị nấm da cho mèo Anh lông ngắn tại nhà hiệu quả chỉ sau 2 tuần! Các sen dùng dung dịch Betadine pha loãng kết hợp xịt Nizoral nhé, nhớ đeo loa chống liếm 24/24.', 'public', 'active', '2024-03-01 10:30:00'),
(2, 4, 2, 'Cuối tuần dắt Lu Lu đi công viên Tao Đàn bơi lội và chạy bắt bóng. Nhìn cái mặt hớn hở thế này có đáng yêu không cơ chứ! Mọi người hay dắt cún đi chơi ở đâu thế?', 'public', 'active', '2024-03-02 15:45:00'),
(3, 5, 3, 'Cún Corgi nhà mình dạo này hay bỏ ăn hạt khô, chỉ ăn khi trộn thịt gà luộc. Bác sĩ hoặc bạn nào có bí quyết kích thích ăn uống cho bé không ạ?', 'public', 'active', '2024-03-03 09:15:00'),
(4, 3, 2, 'Bé Bơ hôm nay được chủ cho đi spa cắt tóc mới, biến hình từ cục giẻ lau thành quý ông lịch lãm ngay lập tức!', 'public', 'active', '2024-03-04 18:00:00'),
(5, 8, 1, '[Góc Bác Sĩ Thú Y] Thời tiết nồm ẩm chuyển mùa rất dễ khiến chó mèo bị viêm hô hấp và ve rận phát triển mạnh. Chủ nuôi cần lưu ý giữ ấm và nhỏ gáy phòng ngừa định kỳ nhé.', 'public', 'active', '2024-03-05 08:00:00'),
(6, 4, 5, 'Review top 3 loại hạt cho mèo nhạy cảm tiêu hóa: Royal Canin Sensible, Orijen Cat & Kitten và Taste of the Wild. Bé nhà mình ăn Orijen lông mượt hẳn!', 'public', 'active', '2024-03-06 20:10:00'),
(7, 5, 4, 'Tìm hội các bạn nuôi Corgi khu vực Cầu Giấy - Hà Nội off cuối tuần giao lưu cho các bé làm quen nào!', 'public', 'active', '2024-03-07 14:20:00');

-- 10. BẢNG post_images (8 bản ghi)
INSERT INTO `post_images` (`id`, `post_id`, `image_url`, `sort_order`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba', 1),
(2, 2, 'https://images.unsplash.com/photo-1552053831-71594a27632d', 1),
(3, 2, 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d', 2),
(4, 3, 'https://images.unsplash.com/photo-1612536057832-2ff7ead58194', 1),
(5, 4, 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e', 1),
(6, 5, 'https://images.unsplash.com/photo-1622253692010-333f2da6031d', 1),
(7, 6, 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce', 1),
(8, 7, 'https://images.unsplash.com/photo-1612536057832-2ff7ead58194', 1);

-- 11. BẢNG comments (8 bản ghi)
INSERT INTO `comments` (`id`, `post_id`, `user_id`, `parent_id`, `content`, `status`, `created_at`) VALUES
(1, 1, 4, NULL, 'Cảm ơn bạn chia sẻ nhé, bé nhà mình cũng từng bị nấm tai khổ sở cả tháng.', 'active', '2024-03-01 11:00:00'),
(2, 1, 3, 1, 'Đúng rồi bạn, quan trọng nhất là phải kiên trì và giữ chuồng nệm luôn khô ráo!', 'active', '2024-03-01 11:20:00'),
(3, 2, 5, NULL, 'Bé Lu Lu cười xinh quá! Nhìn cưng xỉu luôn.', 'active', '2024-03-02 16:00:00'),
(4, 3, 8, NULL, 'Chào bạn, bạn nên kiểm tra xem nướu răng bé có bị viêm hay sưng đỏ không. Nếu răng bình thường thì có thể do bé kén ăn, bạn áp dụng phương pháp bỏ đói 20 phút rồi cất bát nhé.', 'active', '2024-03-03 10:00:00'),
(5, 3, 5, 4, 'Dạ em cảm ơn bác sĩ Trọng nhiều ạ, em sẽ làm theo hướng dẫn ngay!', 'active', '2024-03-03 10:15:00'),
(6, 4, 4, NULL, 'Cắt quả lông nhìn tròn xoe cưng quá Bơ ơi!', 'active', '2024-03-04 18:30:00'),
(7, 5, 3, NULL, 'Bài viết rất hữu ích của bác sĩ, cảm ơn bác sĩ nhiều ạ.', 'active', '2024-03-05 09:00:00'),
(8, 7, 5, NULL, 'Hiện tại nhóm đã có 5 bạn đăng ký off ở công viên Cầu Giấy rồi nhé mọi người!', 'active', '2024-03-07 16:00:00');

-- 12. BẢNG post_likes (10 bản ghi)
INSERT INTO `post_likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(1, 1, 4, NOW()),
(2, 1, 5, NOW()),
(3, 2, 3, NOW()),
(4, 2, 5, NOW()),
(5, 2, 8, NOW()),
(6, 3, 4, NOW()),
(7, 4, 4, NOW()),
(8, 4, 5, NOW()),
(9, 5, 3, NOW()),
(10, 5, 4, NOW());

-- 13. BẢNG follows (8 bản ghi)
INSERT INTO `follows` (`id`, `follower_id`, `following_id`, `created_at`) VALUES
(1, 3, 4, NOW()),
(2, 3, 8, NOW()),
(3, 4, 3, NOW()),
(4, 4, 8, NOW()),
(5, 5, 3, NOW()),
(6, 5, 4, NOW()),
(7, 5, 8, NOW()),
(8, 6, 8, NOW());

-- 14. BẢNG lost_pet_reports (10 bản ghi)
INSERT INTO `lost_pet_reports` (`id`, `user_id`, `pet_id`, `title`, `description`, `images`, `species`, `breed`, `last_seen_address`, `latitude`, `longitude`, `lost_date`, `contact_phone`, `reward`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 8, 'Tìm bé Corgi Mông Đào thất lạc khu vực Cầu Giấy', 'Bé Corgi cái màu vàng trắng, đeo vòng cổ xanh dương có thẻ tên, rất ham ăn và thân thiện. Bị tuột dây dắt khi đi dạo tối.', JSON_ARRAY('/uploads/pets/cho-corgi.jpg'), 'Chó', 'Chó Corgi', 'Công viên Cầu Giấy, Duy Tân, Dịch Vọng, Cầu Giấy, Hà Nội', 21.02895000, 105.79248000, '2026-12-12 19:30:00', '0934567890', 5000000.00, 'lost', '2026-12-12 20:00:00', '2026-12-12 20:00:00'),
(2, 3, 12, 'Tìm gấp chó Poodle Socola màu nâu đỏ ở Bình Thạnh', 'Bé Poodle đực nặng 4.3kg, vừa cắt tỉa lông gọn gàng, hơi nhát người lạ. Ai giữ được xin gọi ngay gia đình đến đón.', JSON_ARRAY('/uploads/pets/cho-poodle.jpg'), 'Chó', 'Chó Poodle', '179 Xô Viết Nghệ Tĩnh, Gia Định, Bình Thạnh, TP.HCM', 10.79918000, 106.71114000, '2026-12-14 17:15:00', '0912345678', 3000000.00, 'lost', '2026-12-14 18:00:00', '2026-12-14 18:00:00'),
(3, 3, 27, 'Lạc bé Mèo Anh Lông Ngắn Xám Mập tại Thảo Điền', 'Mèo đực xám xanh nặng 5.2kg, má phúng phính, đi lạc qua ban công tầng 1 chung cư lúc khuya.', JSON_ARRAY('/uploads/pets/meo-anh-long-ngan.jpg'), 'Mèo', 'Mèo Anh Lông Ngắn', '29 Tống Hữu Định, Thảo Điền, Thủ Đức, TP.HCM', 10.80610000, 106.73420000, '2026-12-15 22:00:00', '0912345678', 2500000.00, 'lost', '2026-12-16 07:30:00', '2026-12-16 07:30:00'),
(4, 3, 46, 'Tìm chim Vẹt Chào Mào dạn người bay lạc ở Gò Vấp', 'Chú chim có mào đen tách đỏ rất dạn người, biết huýt sáo và thích đậu tay người. Ai thấy đậu vào nhà xin cho gia đình chuộc lại.', JSON_ARRAY('/uploads/pets/vet-chao-mao.jpg'), 'Chim', 'Vẹt Chào Mào', '680 Phan Văn Trị, Gò Vấp, TP.HCM', 10.83402000, 106.66875000, '2026-12-16 08:20:00', '0912345678', 1500000.00, 'lost', '2026-12-16 09:00:00', '2026-12-16 09:00:00'),
(5, 4, NULL, 'Tìm cún Husky xám trắng mắt 2 màu gần phố Yên Lãng', 'Cún đực 2 tuổi nặng 22kg, chạy theo xe máy ra đầu ngõ Yên Lãng. Gia đình rất lo lắng, xin hậu tạ xứng đáng.', JSON_ARRAY('/uploads/pets/cho-husky.jpg'), 'Chó', 'Chó Husky', '126 Phố Yên Lãng, Đống Đa, Hà Nội', 21.00995000, 105.81554000, '2026-12-10 18:45:00', '0923456789', 4000000.00, 'lost', '2026-12-10 19:30:00', '2026-12-10 19:30:00'),
(6, 5, NULL, 'Tìm mèo Ragdoll mắt xanh bị sổng lồng gần Hồ Hoàng Cầu', 'Mèo cái lông dài trắng kem, mắt xanh dương, rất hiền không cắn cào khi người lạ bế.', JSON_ARRAY('/uploads/pets/meo-ragdoll.jpg'), 'Mèo', 'Mèo Ragdoll', '135 Phố Hoàng Cầu, Đống Đa, Hà Nội', 21.01650000, 105.82150000, '2026-12-11 16:00:00', '0934567890', 3000000.00, 'lost', '2026-12-11 17:15:00', '2026-12-11 17:15:00'),
(7, 4, NULL, 'Tìm bé Phốc Sóc vàng cam lạc tại Phú Nhuận', 'Bé cái 2.3kg, mặc áo caro đỏ lúc thất lạc gần đường Huỳnh Văn Bánh.', JSON_ARRAY('/uploads/pets/cho-phoc-soc.jpg'), 'Chó', 'Chó Phốc Sóc', '134A1 Huỳnh Văn Bánh, Phú Nhuận, TP.HCM', 10.79229900, 106.67930740, '2026-11-28 20:10:00', '0923456789', 2000000.00, 'found', '2026-11-28 21:00:00', '2026-11-30 10:00:00'),
(8, 2, NULL, 'Tìm bé Thỏ Tai Cụp màu vàng kem ở Hải Châu, Đà Nẵng', 'Bé thỏ sổng ra sân trước gần đường 3 Tháng 2, rất thích ăn cà rốt và rau cải.', JSON_ARRAY('/uploads/pets/tho-tai-cup.jpg'), 'Thỏ', 'Thỏ Tai Cụp', '174 Đường 3 Tháng 2, Hải Châu, Đà Nẵng', 16.08285000, 108.22135000, '2026-12-13 07:30:00', '0900000002', 800000.00, 'lost', '2026-12-13 08:30:00', '2026-12-13 08:30:00'),
(9, 8, NULL, 'Báo tin tìm Sóc Bay Úc bay qua cửa sổ khu vực Quận 7', 'Bé Sugar Glider màu xám bạc, hay tìm chỗ tối ấm như rèm cửa hoặc chậu cây.', JSON_ARRAY('/uploads/pets/soc-bay-uc.jpg'), 'Sóc', 'Sóc Bay Úc', '187 Nguyễn Thị Thập, Tân Mỹ, Quận 7, TP.HCM', 10.73350000, 106.70420000, '2026-12-09 21:40:00', '0967890123', 1200000.00, 'found', '2026-12-09 22:00:00', '2026-12-11 09:00:00'),
(10, 5, NULL, 'Tìm bé Shiba vàng trắng lạc gần đường Vũ Tông Phan', 'Chú chó Shiba 1 tuổi, đeo vòng cổ đỏ có chuông nhỏ, đã được hàng xóm giữ giúp.', JSON_ARRAY('/uploads/pets/cho-shiba.jpg'), 'Chó', 'Chó Shiba', '505 Vũ Tông Phan, Khương Đình, Hà Nội', 20.99070000, 105.81430000, '2026-11-20 17:00:00', '0934567890', 2000000.00, 'closed', '2026-11-20 18:00:00', '2026-11-22 12:00:00');

-- 15. BẢNG adoption_posts (12 bản ghi)
INSERT INTO `adoption_posts` (`id`, `user_id`, `pet_id`, `title`, `description`, `images`, `species`, `breed`, `age_description`, `gender`, `health_status`, `adoption_conditions`, `contact_phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 32, 'Tìm chủ mới yêu thương cho bé Mèo Mướp Nhỏ cứu hộ', 'Bé được cứu hộ và chăm sóc khỏe mạnh tại nhà, cực kỳ quấn người, biết đi vệ sinh thau cát đúng chỗ và rất ngoan.', JSON_ARRAY('/uploads/pets/meo-muop.jpg'), 'Mèo', 'Mèo Mướp', '16 tháng tuổi', 'female', 'Đã tiêm 4 bệnh, tẩy giun và triệt sản an toàn.', 'Nuôi trong nhà có lưới chắn ban công, không thả rông.', '0923456789', 'adopted', '2026-10-05 09:00:00', '2026-11-10 15:00:00'),
(2, 5, 15, 'Tìm gia đình mới cho bé Shiba Kitsune do chủ đi du học', 'Kitsune rất sạch sẽ, nghe lời, quen ăn hạt Royal Canin và thịt gà luộc. Cần tìm người yêu thương thật lòng.', JSON_ARRAY('/uploads/pets/cho-shiba.jpg'), 'Chó', 'Chó Shiba', '1 tuổi 9 tháng', 'male', 'Đã tiêm phòng 7 bệnh + dại đầy đủ, đã triệt sản.', 'Cam kết không bán lại, có thời gian dắt bé đi dạo mỗi ngày.', '0934567890', 'adopted', '2026-10-12 10:30:00', '2026-11-20 14:00:00'),
(3, 4, 41, 'Tặng bé Thỏ Bông Xù hiền lành cho bạn biết chăm thỏ cảnh', 'Bé Thỏ Bông ăn cỏ Timothy và rau củ sạch rất ngoan, thích nằm vuốt ve trong nhà.', JSON_ARRAY('/uploads/pets/tho-bong.jpg'), 'Thỏ', 'Thỏ Bông', '14 tháng tuổi', 'female', 'Răng miệng khỏe mạnh, không nấm ghẻ.', 'Chuẩn bị sẵn chuồng rộng, máng cỏ và không nuôi chung chó săn.', '0923456789', 'adopted', '2026-10-20 11:00:00', '2026-11-25 16:00:00'),
(4, 8, 49, 'Tìm người có kinh nghiệm nhận nuôi Vẹt Sun Conure Mặt Trời', 'Bé vẹt dạn người, biết bay lại khi gọi tên và thích ăn trái cây tươi.', JSON_ARRAY('/uploads/pets/vet-sun-conure.jpg'), 'Chim', 'Vẹt Sun Conure', '2 tuổi', 'male', 'Khỏe mạnh, đã tẩy giun định kỳ.', 'Ưu tiên người từng nuôi vẹt cảnh, có lồng lớn và thời gian chơi cùng bé.', '0967890123', 'adopted', '2026-11-01 08:30:00', '2026-12-01 11:00:00'),
(5, 3, NULL, 'Tìm mái ấm cho bé Golden Vàng siêu hiền tại TP.HCM', 'Bé Golden 1 tuổi rất thân thiện với trẻ nhỏ và người lớn tuổi, thích chơi bóng và đi dạo công viên.', JSON_ARRAY('/uploads/pets/cho-golden.jpg'), 'Chó', 'Chó Golden', '1 tuổi', 'male', 'Đã tiêm 3 mũi 7 bệnh, sổ giun đầy đủ.', 'Gia đình có không gian sinh hoạt thoải mái, yêu thương động vật.', '0912345678', 'available', '2026-12-05 09:00:00', '2026-12-05 09:00:00'),
(6, 4, NULL, 'Cho nhận nuôi bé Mèo Tai Cụp Mochi cực kỳ ngoan ngoãn', 'Do chuyển công tác ra nước ngoài dài hạn nên cần tìm sen mới yêu thương chăm sóc bé chu đáo.', JSON_ARRAY('/uploads/pets/meo-tai-cup.jpg'), 'Mèo', 'Mèo Tai Cụp (Scottish Fold)', '10 tháng tuổi', 'female', 'Đã tiêm 2 mũi 4 bệnh, sạch rận tai, ăn hạt rất khỏe.', 'Nuôi hoàn toàn trong nhà, gửi ảnh cập nhật tình hình tháng đầu.', '0923456789', 'available', '2026-12-07 10:15:00', '2026-12-07 10:15:00'),
(7, 5, NULL, 'Tìm chủ yêu thương cho bé Poodle Toy nâu đỏ', 'Bé Poodle 8 tháng tuổi, thông minh và cực kỳ quấn người, thích đi dạo buổi chiều.', JSON_ARRAY('/uploads/pets/cho-poodle.jpg'), 'Chó', 'Chó Poodle', '8 tháng tuổi', 'male', 'Sức khỏe tốt, đã tiêm đủ vaccine cơ bản.', 'Không xích nhốt ngoài trời, chải lông thường xuyên cho bé.', '0934567890', 'available', '2026-12-09 14:20:00', '2026-12-09 14:20:00'),
(8, 2, NULL, 'Tặng kèm lồng bé Hamster Bear Bò Sữa cho bạn yêu gặm nhấm', 'Bé Hamster Bear Bò Sữa rất hiền không cắn tay, tặng kèm wheel chạy, bình nước và thức ăn.', JSON_ARRAY('/uploads/pets/hamster-bear-bo-sua.jpg'), 'Hamster', 'Hamster Bear Bò Sữa', '4 tháng tuổi', 'female', 'Nhanh nhẹn, bộ lông bóng mượt không bệnh ngoài da.', 'Đặt chuồng nơi thoáng mát tránh nắng gắt và thay lót định kỳ.', '0900000002', 'available', '2026-12-10 15:00:00', '2026-12-10 15:00:00'),
(9, 4, NULL, 'Tìm chủ cho bé Thỏ Lùn Hà Lan trắng xinh xắn', 'Bé Thỏ Lùn nhỏ nhắn hiền lành, đã quen đi vệ sinh vào khay góc chuồng.', JSON_ARRAY('/uploads/pets/tho-lun.jpg'), 'Thỏ', 'Thỏ Lùn', '6 tháng tuổi', 'male', 'Khỏe mạnh, ăn cỏ khô và viên nén tốt.', 'Có kiến thức cơ bản chăm sóc thỏ cảnh, không cho ăn rau ướt.', '0923456789', 'available', '2026-12-11 16:30:00', '2026-12-11 16:30:00'),
(10, 3, NULL, 'Cho nhận nuôi đôi Vẹt Yến Phụng Xanh dạn người', 'Vẹt Yến Phụng khỏe mạnh, hót líu lo vui cửa vui nhà, thích ăn kê và rau cải xanh.', JSON_ARRAY('/uploads/pets/vet-yen-phung.jpg'), 'Chim', 'Vẹt Yến Phụng', '9 tháng tuổi', 'female', 'Lông mượt, mắt sáng, không rận mạt.', 'Tặng kèm cóng ăn uống; yêu cầu giữ lồng sạch sẽ thoáng mát.', '0912345678', 'available', '2026-12-12 09:45:00', '2026-12-12 09:45:00'),
(11, 5, NULL, 'Tặng đàn Cá 7 Màu & Cá Neon thủy sinh cho người chơi hồ cá', 'Do nâng cấp hồ Koi ngoài sân nên tặng lại đàn cá 7 màu và Neon khỏe mạnh, lên màu đẹp.', JSON_ARRAY('/uploads/pets/ca-7-mau.jpg', '/uploads/pets/ca-neon.jpg'), 'Cá', 'Cá 7 màu', '3 tháng tuổi', 'unknown', 'Cá khỏe mạnh bơi theo đàn, đã thuần nước máy khử clo.', 'Đã có sẵn hồ thủy sinh hoặc bể lọc chạy ổn định.', '0934567890', 'available', '2026-12-14 11:00:00', '2026-12-14 11:00:00'),
(12, 8, NULL, 'Tìm chủ mới cho bé Sóc Bông Đuôi Xù siêu đáng yêu', 'Bé sóc đã thuần người từ nhỏ, thích ăn hạt óc chó và chạy nhảy trên tay chủ.', JSON_ARRAY('/uploads/pets/soc-bong.jpg'), 'Sóc', 'Sóc Bông', '11 tháng tuổi', 'female', 'Rất khỏe mạnh, lông đuôi dày xù.', 'Chuẩn bị lồng cao thoáng có nhánh gỗ leo trèo cho bé.', '0967890123', 'pending', '2026-12-15 13:20:00', '2026-12-15 13:20:00');

-- 16. BẢNG adoption_requests (8 bản ghi)
INSERT INTO `adoption_requests` (`id`, `adoption_post_id`, `requester_id`, `message`, `living_conditions`, `living_images`, `experience`, `contact_phone`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Mình rất thương bé Mèo Mướp Nhỏ, nhà có sẵn lưới an toàn ban công và thau cát tự động cho bé.', 'Căn hộ chung cư 85m2, có lưới an toàn ban công', NULL, 'Đang nuôi 2 bé mèo khỏe mạnh hơn 3 năm', '0912345678', 'approved', 'Đã xác minh điều kiện nhà ở và bàn giao bé Mèo Mướp thành công.', '2026-10-08 10:00:00', '2026-11-10 15:00:00'),
(2, 2, 4, 'Gia đình em rất yêu giống chó Shiba, cam kết chăm sóc bé Kitsune chu đáo và gửi ảnh mỗi tuần.', 'Nhà phố 2 tầng có sân thượng rào kín', NULL, 'Đang nuôi Golden nên rất rành chăm sóc chó', '0923456789', 'approved', 'Chủ cũ đã phỏng vấn và bàn giao bé Kitsune.', '2026-10-15 14:20:00', '2026-11-20 14:00:00'),
(3, 3, 2, 'Mình muốn đón bé Thỏ Bông Xù về nuôi chung khu vực sân vườn có mái che mát mẻ.', 'Nhà riêng yên tĩnh, có chuồng gỗ thông gió tốt', NULL, 'Từng nuôi thỏ tai cụp hơn 2 năm', '0900000002', 'approved', 'Đã bàn giao bé Thỏ Bông Xù cho người nhận nuôi.', '2026-10-25 09:30:00', '2026-11-25 16:00:00'),
(4, 4, 3, 'Em có kinh nghiệm huấn luyện vẹt thả bay tự do và có lồng inox rộng rãi cho Sun Conure.', 'Phòng riêng thoáng nắng sáng, lồng 120cm', NULL, 'Đang chăm sóc vẹt Yến Phụng và Chào Mào', '0912345678', 'approved', 'Người nhận nuôi có kiến thức chăm sóc chim cảnh tốt.', '2026-11-04 16:00:00', '2026-12-01 11:00:00'),
(5, 5, 4, 'Mình muốn nhận nuôi bé Golden Vàng để làm bạn với bé Golden ở nhà cho vui.', 'Nhà có sân vườn 40m2 tại Quận 1', NULL, 'Đang nuôi Golden Nắng Vàng 3 năm', '0923456789', 'pending', 'Đang hẹn cuối tuần gặp mặt trực tiếp cho 2 bé làm quen.', '2026-12-08 11:15:00', '2026-12-08 11:15:00'),
(6, 6, 5, 'Em rất thích mèo Tai Cụp, phòng ngủ có máy lạnh và đã mua sẵn cây cào móng cho bé Mochi.', 'Phòng riêng chung cư kín cửa lưới', NULL, 'Đang nuôi mèo Bengal và mèo Scottish Fold', '0934567890', 'pending', 'Đang chờ chủ bé duyệt lịch ghé thăm.', '2026-12-10 19:00:00', '2026-12-10 19:00:00'),
(7, 8, 3, 'Mình ở gần khu vực Bình Thạnh, có thể qua đón bé Hamster Bear Bò Sữa ngay cuối tuần.', 'Bàn làm việc thoáng mát, tránh nắng trực tiếp', NULL, 'Đang nuôi 3 bé Hamster khỏe mạnh', '0912345678', 'pending', 'Chủ cũ đang kiểm tra lại lịch hẹn bàn giao.', '2026-12-13 10:40:00', '2026-12-13 10:40:00'),
(8, 12, 4, 'Mình xin đăng ký nhận bé Sóc Bông Đuôi Xù, đã chuẩn bị lồng cao 1m và hạt óc chó.', 'Ban công có mái che và lưới bảo vệ', NULL, 'Chưa nuôi sóc nhưng đã tìm hiểu kỹ tài liệu chăm sóc', '0923456789', 'rejected', 'Ưu tiên người có kinh nghiệm chăm sóc sóc cảnh trước đó.', '2026-12-16 09:00:00', '2026-12-17 10:00:00');

-- 17. BẢNG conversations (5 bản ghi)
INSERT INTO `conversations` (`id`, `conversation_type`, `created_at`) VALUES
(1, 'direct', '2024-03-01 09:00:00'),
(2, 'direct', '2024-03-02 14:00:00'),
(3, 'direct', '2024-03-03 10:30:00'),
(4, 'direct', '2024-03-04 16:45:00'),
(5, 'group', '2024-03-05 20:00:00');

-- 18. BẢNG conversation_members (10 bản ghi)
INSERT INTO `conversation_members` (`id`, `conversation_id`, `user_id`, `joined_at`, `last_read_at`) VALUES
(1, 1, 3, '2024-03-01 09:00:00', NOW()),
(2, 1, 4, '2024-03-01 09:00:00', NOW()),
(3, 2, 4, '2024-03-02 14:00:00', NOW()),
(4, 2, 8, '2024-03-02 14:00:00', NOW()),
(5, 3, 5, '2024-03-03 10:30:00', NOW()),
(6, 3, 6, '2024-03-03 10:30:00', NOW()),
(7, 4, 3, '2024-03-04 16:45:00', NOW()),
(8, 4, 7, '2024-03-04 16:45:00', NOW()),
(9, 5, 3, '2024-03-05 20:00:00', NOW()),
(10, 5, 4, '2024-03-05 20:00:00', NOW());

-- 19. BẢNG messages (12 bản ghi)
INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `message_type`, `content`, `attachment_url`, `read_at`, `created_at`) VALUES
(1, 1, 3, 'text', 'Chào bạn Mai, mình thấy bài đăng nhận nuôi bé mèo mướp của bạn.', NULL, NOW(), '2024-03-01 09:05:00'),
(2, 1, 4, 'text', 'Chào Long nhé! Bé mèo mướp vẫn còn bạn ơi, bạn có tiện qua xem bé không?', NULL, NOW(), '2024-03-01 09:08:00'),
(3, 1, 3, 'text', 'Chiều mai tầm 17h mình ghé qua nhà bạn được không?', NULL, NOW(), '2024-03-01 09:10:00'),
(4, 1, 4, 'text', 'Okie bạn, tới nơi alo mình số 0923456789 nhé!', NULL, NOW(), '2024-03-01 09:12:00'),
(5, 2, 4, 'text', 'Dạ chào Bác sĩ Trọng, cún Golden nhà em bị ngứa kẽ chân hay liếm, em nên dùng thuốc gì ạ?', NULL, NOW(), '2024-03-02 14:05:00'),
(6, 2, 8, 'text', 'Chào bạn, khả năng bé bị viêm da do nấm hoặc ẩm ướt sau khi đi dạo. Bạn chụp ảnh kẽ móng gửi bác sĩ xem nhé.', NULL, NOW(), '2024-03-02 14:15:00'),
(7, 2, 4, 'image', 'Ảnh kẽ chân bé Lu Lu', 'https://example.com/uploads/viem-da-chan.jpg', NOW(), '2024-03-02 14:20:00'),
(8, 3, 5, 'text', 'Shop cho mình hỏi dịch vụ tắm sấy cho Corgi 11kg giá bao nhiêu ạ?', NULL, NOW(), '2024-03-03 10:35:00'),
(9, 3, 6, 'text', 'Chào bạn, gói tắm sấy trọn gói cho cún 10-15kg bên mình là 250.000đ bao gồm cả vắt tuyến hôi và cắt mài móng bạn nha.', NULL, NOW(), '2024-03-03 10:40:00'),
(10, 4, 3, 'text', 'Phòng khám PetCare có nhận khám ngoài giờ buổi tối không ạ?', NULL, NOW(), '2024-03-04 16:50:00'),
(11, 4, 7, 'text', 'Dạ bên em có bác sĩ trực cấp cứu 24/7 tại chi nhánh Thảo Điền bạn nhé.', NULL, NOW(), '2024-03-04 16:55:00'),
(12, 5, 3, 'text', 'Hôm nay nhóm đi off công viên vui quá mọi người ơi!', NULL, NOW(), '2024-03-05 20:05:00');

-- 20. BẢNG notifications (7 bản ghi)
INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `content`, `data`, `read_at`, `created_at`) VALUES
(1, 4, 'post_like', 'Có người thích bài viết', 'Nguyễn Hoàng Long đã thích bài viết của bạn.', '{"post_id": 2, "user_id": 3}', NOW(), '2024-03-02 16:05:00'),
(2, 3, 'comment', 'Bình luận mới', 'Trần Bảo Mai đã bình luận về bài viết của bạn.', '{"post_id": 1, "comment_id": 1}', NOW(), '2024-03-01 11:00:00'),
(3, 3, 'health_reminder', 'Lịch nhắc sức khỏe', 'Hôm nay đến lịch chăm sóc định kỳ cho bé Bão Tuyết.', '{"pet_id": 6, "reminder_id": 1}', NULL, '2024-03-10 08:00:00'),
(4, 4, 'adoption_request', 'Yêu cầu nhận nuôi mới', 'Bạn nhận được 1 yêu cầu nhận nuôi từ Nguyễn Hoàng Long.', '{"adoption_post_id": 1, "request_id": 1}', NOW(), '2024-03-01 09:02:00'),
(5, 6, 'store_approved', 'Cửa hàng đã được duyệt', 'Cửa hàng Chaien Pet Shop của bạn đã được quản trị viên duyệt thành công.', '{"store_id": 1}', NOW(), '2024-03-01 14:00:00'),
(6, 7, 'store_approved', 'Cửa hàng đã được duyệt', 'Cửa hàng ILU Pet của bạn đã được quản trị viên duyệt thành công.', '{"store_id": 2}', NOW(), '2024-03-01 14:30:00'),
(7, 3, 'lost_pet_alert', 'Tin báo thú cưng thất lạc gần bạn', 'Có thú cưng thất lạc vừa được báo cách bạn 500m tại Bình Thạnh.', '{"report_id": 2}', NULL, '2024-03-10 17:35:00');

-- 21. BẢNG reports (5 bản ghi)
INSERT INTO `reports` (`id`, `reporter_id`, `target_type`, `target_id`, `reason`, `description`, `status`, `handled_by`, `handled_at`) VALUES
(1, 3, 'post', 3, 'Spam nội dung', 'Tài khoản đăng bán hàng giả mạo dưới bài viết cộng đồng', 'resolved', 2, '2024-03-03 15:00:00'),
(2, 4, 'user', 5, 'Hành vi quấy rối', 'Người dùng gửi tin nhắn spam liên tục làm phiền', 'rejected', 2, '2024-03-04 11:00:00'),
(3, 5, 'pet_store', 3, 'Thông tin địa chỉ sai lệch', 'Địa chỉ cửa hàng không có thật trên thực tế', 'pending', NULL, NULL),
(4, 3, 'comment', 6, 'Ngôn từ xúc phạm thô tục', 'Bình luận chửi bới trong bài viết hỏi đáp thú y', 'resolved', 1, '2024-03-05 10:30:00'),
(5, 4, 'lost_pet_report', 3, 'Báo tin giả mạo lừa đảo', 'Yêu cầu chuyển khoản tiền cọc trước khi nhận cún', 'pending', NULL, NULL);

-- 22. BẢNG pet_store_categories (5 bản ghi)
INSERT INTO `pet_store_categories` (`id`, `name`, `slug`, `description`, `status`) VALUES
(1, 'Phòng khám & Bệnh viện thú y', 'phong-kham-benh-vien-thu-y', 'Dịch vụ khám chữa bệnh, cấp cứu 24/7, phẫu thuật, tiêm vaccine cho thú cưng', 'active'),
(2, 'Pet Shop & Cửa hàng phụ kiện', 'pet-shop-phu-kien', 'Cung cấp thức ăn hạt, pate, thực phẩm chức năng, chuồng nệm và đồ chơi', 'active'),
(3, 'Spa & Grooming cắt tỉa lông', 'spa-grooming-cat-tia-long', 'Tắm sấy khử mùi, vệ sinh tai móng, cắt tỉa lông thẩm mỹ và nhuộm lông', 'active'),
(4, 'Khách sạn thú cưng (Pet Hotel)', 'khach-san-thu-cung-pet-hotel', 'Trông giữ, lưu trú thú cưng phòng máy lạnh sạch sẽ khi chủ vắng nhà', 'active'),
(5, 'Trung tâm huấn luyện chó', 'trung-tam-huan-luyen-cho', 'Dạy cún các kỹ năng cơ bản, bảo vệ mục tiêu và sửa các tật xấu', 'active');

-- 23. BẢNG pet_stores (20 bản ghi - từ frontend/assets/images/shop/)
INSERT INTO `pet_stores` (`id`, `owner_id`, `category_id`, `name`, `description`, `phone`, `email`, `website`, `address`, `province_code`, `district_code`, `ward_code`, `latitude`, `longitude`, `opening_hours`, `status`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 'Chaien Pet Shop', 'Hệ thống cửa hàng thú cưng hàng đầu tại Cần Thơ, chuyên cung cấp thức ăn hạt nhập khẩu, pate, cát vệ sinh, phụ kiện thời trang và hỗ trợ tư vấn dinh dưỡng miễn phí.', '0357213333', 'contact@chaienpet.vn', 'https://chaienpet.vn', '104 Đ. Đồng Văn Cống, Bình Thủy, Cần Thơ', '92', '918', '31177', 10.06285000, 105.75682000, '08:00 - 21:30', 'approved', 1, '2026-11-01 09:00:00', '2026-11-01 08:00:00', '2026-12-01 08:00:00'),
(2, 7, 3, 'ILU Pet', 'Spa thú cưng chuyên nghiệp tại Đống Đa, Hà Nội với quy trình tắm sấy khử mùi 9 bước, cắt tỉa tạo kiểu lông nghệ thuật chuẩn Hàn Quốc và siêu thị phụ kiện đa dạng.', '0912681260', 'ilupet.hanoi@gmail.com', 'https://ilupet.vn', '126 P. Yên Lãng, Đống Đa, Hà Nội', '01', '006', '00214', 21.00995000, 105.81554000, '08:30 - 21:00', 'approved', 1, '2026-11-01 09:10:00', '2026-11-01 08:10:00', '2026-12-01 08:00:00'),
(3, 6, 2, 'Hachiko Petshop Thủ Đức', 'Siêu thị thú cưng sầm uất tại khu vực Thủ Đức, quy tụ hơn 2.000 sản phẩm thức ăn, sữa bột, đồ chơi cho chó mèo, thỏ, hamster cùng dịch vụ tắm sấy nhanh gọn.', '0963146186', 'thuduc@hachikopet.vn', 'https://hachikopet.vn', '128 Đ. Hoàng Diệu 2, Thủ Đức, TP.HCM', '79', '769', '26818', 10.85420000, 106.76750000, '08:00 - 22:00', 'approved', 1, '2026-11-01 09:20:00', '2026-11-01 08:20:00', '2026-12-01 08:00:00'),
(4, 7, 2, 'HDPET Cs3', 'Cửa hàng thú cưng uy tín khu vực Cầu Giấy, Hà Nội chuyên cung cấp thức ăn hạt cao cấp, thuốc nhỏ gáy phòng ve rận, chuồng nệm và phụ kiện chăm sóc chó mèo, thú nhỏ.', '0983243129', 'cs3@hdpet.vn', 'https://hdpet.vn', '12A9 Ngõ 243 Trần Quốc Hoàn, Cầu Giấy, Hà Nội', '01', '005', '00167', 21.04172000, 105.78415000, '08:30 - 21:30', 'approved', 1, '2026-11-01 09:30:00', '2026-11-01 08:30:00', '2026-12-01 08:00:00'),
(5, 6, 2, 'OhMyPet Petshop', 'Thiên đường mua sắm dành cho thú cưng tại Phú Nhuận với đầy đủ thức ăn dinh dưỡng, quần áo thời trang, balo phi hành gia và khu vực spa vệ sinh thân thiện.', '0901341341', 'hello@ohmypet.vn', 'https://ohmypet.vn', '134A1 Huỳnh Văn Bánh, Phú Nhuận, TP.HCM', '79', '768', '27079', 10.79229900, 106.67930740, '08:30 - 21:30', 'approved', 1, '2026-11-01 09:40:00', '2026-11-01 08:40:00', '2026-12-01 08:00:00'),
(6, 7, 4, 'Shiny Pet Spa & Hotel', 'Tổ hợp Spa Grooming cao cấp và Khách sạn thú cưng chuẩn 5 sao tại hồ Hoàng Cầu, phòng máy lạnh riêng biệt có camera theo dõi 24/7 và khu vui chơi trong nhà.', '0935135135', 'booking@shinypet.com.vn', 'https://shinypet.com.vn', '135 P. Hoàng Cầu, Đống Đa, Hà Nội', '01', '006', '00217', 21.01650000, 105.82150000, '08:00 - 21:00', 'approved', 1, '2026-11-01 09:50:00', '2026-11-01 08:50:00', '2026-12-01 08:00:00'),
(7, 6, 3, 'Petstore - Pet Shop & Spa Thú Cưng Quận 9', 'Cơ sở chăm sóc thú cưng tại KDC Gia Hòa Phước Long với dịch vụ tắm trị liệu nấm da, cắt tỉa lông thẩm mỹ, trông giữ theo ngày và cung cấp thực phẩm tươi BARF.', '0909151151', 'q9@petstore.vn', 'https://petstore.vn', '151 Huy Cận, KDC Gia Hòa, Phước Long, TP.HCM', '79', '769', '26851', 10.81512000, 106.77835000, '08:00 - 21:00', 'approved', 1, '2026-11-02 09:00:00', '2026-11-02 08:00:00', '2026-12-01 08:00:00'),
(8, 7, 4, 'JB petgarden', 'Không gian sân vườn thoáng mát kết hợp khách sạn thú cưng và dịch vụ tắm sấy tại Hòa Xuân, Đà Nẵng, giúp các bé chó mèo vận động tự nhiên như ở nhà.', '0905169169', 'jbpetgarden@gmail.com', 'https://jbpetgarden.vn', '169 Bùi Thiện Ngộ, Hoà Xuân, Đà Nẵng', '48', '495', '20314', 16.00745000, 108.22115000, '07:30 - 20:30', 'approved', 1, '2026-11-02 09:10:00', '2026-11-02 08:10:00', '2026-12-01 08:00:00'),
(9, 6, 1, 'Boss City Pet Shop', 'Trung tâm thú y, siêu thị thú cưng và spa grooming uy tín tại Hải Châu, Đà Nẵng. Trang bị phòng khám chuyên khoa, siêu âm, xét nghiệm nhanh và lưu chuồng theo dõi.', '0905174174', 'care@bosscity.vn', 'https://bosscity.vn', '174 Đ. 3 Tháng 2, Hải Châu, Đà Nẵng', '48', '492', '20227', 16.08285000, 108.22135000, '08:00 - 21:30', 'approved', 1, '2026-11-02 09:20:00', '2026-11-02 08:20:00', '2026-12-01 08:00:00'),
(10, 7, 2, 'Pet Mart', 'Chi nhánh siêu thị thú cưng hiện đại trên đường Xô Viết Nghệ Tĩnh, cung cấp đầy đủ thức ăn hạt, sữa tắm, đồ chơi thông minh và dịch vụ cắt tỉa lông chuyên nghiệp.', '02871069906', 'lienhe@petmart.vn', 'https://www.petmart.vn', '179 Xô Viết Nghệ Tĩnh, Gia Định, Hồ Chí Minh', '79', '765', '26926', 10.79918000, 106.71114000, '08:00 - 22:00', 'approved', 1, '2026-11-02 09:30:00', '2026-11-02 08:30:00', '2026-12-01 08:00:00'),
(11, 6, 3, 'PAWO Pet Shop Quận 7', 'Cửa hàng và phòng spa tạo kiểu lông chó mèo chuẩn quốc tế tại Quận 7, cam kết không dùng thuốc an thần, quy trình khử khuẩn dụng cụ sau mỗi lượt khách.', '0938187187', 'q7@pawo.vn', 'https://pawo.vn', '187 Nguyễn Thị Thập, Tân Mỹ, TP.HCM', '79', '778', '27472', 10.73350000, 106.70420000, '08:30 - 21:30', 'approved', 1, '2026-11-02 09:40:00', '2026-11-02 08:40:00', '2026-12-01 08:00:00'),
(12, 7, 3, 'Puchi Pet', 'Boutique spa và phụ kiện thú cưng nằm trong khu đô thị An Phú An Khánh, không gian yên tĩnh sạch đẹp chuyên chăm sóc lông xù cho Poodle, Bichon, Phốc Sóc và mèo cảnh.', '0908027007', 'hello@puchipet.vn', 'https://puchipet.vn', '27 Số 7, Khu đô thị An Phú An Khánh, An Khánh, Hồ Chí Minh', '79', '769', '27094', 10.79240000, 106.74060000, '09:00 - 20:30', 'approved', 1, '2026-11-02 09:50:00', '2026-11-02 08:50:00', '2026-12-01 08:00:00'),
(13, 6, 2, 'Tiểu Joon Joon Pet Shop', 'Cửa hàng phụ kiện, thức ăn và spa thú cưng được cộng đồng Tân Phú yêu thích với mức giá sinh viên, nhân viên nhiệt tình và nhiều mẫu áo quần thú cưng dễ thương.', '0932271271', 'tieujoonjoon@gmail.com', 'https://tieujoonjoonpet.vn', '271 Tân Sơn Nhì, P. Tân Sơn Nhì, TP.HCM', '79', '767', '27010', 10.79735130, 106.63114150, '08:30 - 21:30', 'approved', 1, '2026-11-03 09:00:00', '2026-11-03 08:00:00', '2026-12-01 08:00:00'),
(14, 7, 4, 'Kin Neko Pet Shop', 'Không gian Pet Shop, Cà phê mèo và Khách sạn lưu trú phong cách Nhật Bản tại Thảo Điền, chuyên chăm sóc mèo cưng với phòng riêng ấm cúng và đồ chơi leo trèo.', '0902029029', 'contact@kinpetshop.com', 'https://kinpetshop.com', '29 Tống Hữu Định, Thảo Điền, Thủ Đức, TP.HCM', '79', '769', '26740', 10.80610000, 106.73420000, '09:00 - 21:30', 'approved', 1, '2026-11-03 09:10:00', '2026-11-03 08:10:00', '2026-12-01 08:00:00'),
(15, 6, 2, 'Tiệm thú cưng ALU Biên Hòa', 'Điểm hẹn quen thuộc của cộng đồng yêu thú cưng tại Biên Hòa - Đồng Nai, cung cấp hạt dinh dưỡng, cát đậu nành, lồng vận chuyển và nhận tắm vệ sinh cuối tuần.', '0974044044', 'alubienhoa@gmail.com', 'https://alupetbienhoa.vn', '44 Nguyễn Phúc Chu, Trảng Dài, Đồng Nai', '75', '731', '26011', 10.97762000, 106.86563000, '08:00 - 21:00', 'approved', 1, '2026-11-03 09:20:00', '2026-11-03 08:20:00', '2026-12-01 08:00:00'),
(16, 7, 3, 'Okyo Pet Shop', 'Cửa hàng thú cưng và spa tắm sấy chuyên sâu tại Bình Tân, hỗ trợ đưa đón thú cưng tận nhà trong bán kính 5km và tư vấn chăm sóc lông da miễn phí.', '0907445445', 'okyopetshop@gmail.com', 'https://okyopet.vn', '445A Hương Lộ 3, Bình Hưng Hòa, TP.HCM', '79', '777', '27436', 10.80140000, 106.61040000, '08:30 - 21:00', 'approved', 1, '2026-11-03 09:30:00', '2026-11-03 08:30:00', '2026-12-01 08:00:00'),
(17, 6, 2, 'Shop Thú Cưng Mập Pet Hourse', 'Cửa hàng thú cưng nổi tiếng tại Khương Đình, Hà Nội chuyên phụ kiện cho chó mèo, hamster, thỏ và chim cảnh với hàng trăm mẫu vòng cổ, nệm ngủ và thức ăn chính hãng.', '0985505505', 'mappethouse@gmail.com', 'https://mappethouse.vn', '505 Vũ Tông Phan, Khương Đình, Hà Nội', '01', '009', '00367', 20.99070000, 105.81430000, '08:30 - 21:30', 'approved', 1, '2026-11-03 09:40:00', '2026-11-03 08:40:00', '2026-12-01 08:00:00'),
(18, 7, 3, 'Pet''s Home Gò Vấp', 'Trung tâm làm đẹp và chăm sóc thú cưng quy mô lớn trên trục đường Phan Văn Trị, trang bị bồn sục khí nano, máy sấy tĩnh âm và đội ngũ groomer đạt chứng chỉ quốc tế.', '0933680680', 'govap@petshome.vn', 'https://petshome.vn', '680 Phan Văn Trị, Gò Vấp, TP.HCM', '79', '764', '26881', 10.83402000, 106.66875000, '08:30 - 21:30', 'approved', 1, '2026-11-03 09:50:00', '2026-11-03 08:50:00', '2026-12-01 08:00:00'),
(19, 6, 1, 'PetXinh', 'Phòng khám thú y và siêu thị thú cưng tổng hợp tại Gò Vấp với bác sĩ trực khám nội ngoại khoa, tiêm chủng vaccine, siêu âm thai, điều trị thú nhỏ (thỏ, hamster, vẹt) và spa.', '0908730730', 'contact@petxinh.net', 'https://petxinh.net', '730 Lê Đức Thọ, An Hội Đông, TP.HCM', '79', '764', '26875', 10.84701000, 106.67001000, '08:00 - 21:30', 'approved', 1, '2026-11-04 09:00:00', '2026-11-04 08:00:00', '2026-12-01 08:00:00'),
(20, 7, 2, 'VC Pet Shop', 'Cửa hàng thú cưng tại Phạm Văn Đồng, Hà Nội chuyên cung cấp các dòng hạt dinh dưỡng, pate nội địa Trung - Nhật, sữa tắm trị liệu và dịch vụ tỉa lông gọn gàng cho chó mèo.', '0969059008', 'info@vcpetshop.com', 'https://vcpetshop.com', '8 Ng. 59 Đ. Phạm Văn Đồng, Phú Diễn, Hà Nội', '01', '021', '00619', 21.04360000, 105.77940000, '08:30 - 21:30', 'approved', 1, '2026-11-04 09:10:00', '2026-11-04 08:10:00', '2026-12-01 08:00:00');

-- 24. BẢNG pet_store_images (20 bản ghi)
INSERT INTO `pet_store_images` (`id`, `pet_store_id`, `image_url`, `caption`, `sort_order`, `created_at`) VALUES
(1, 1, '/uploads/stores/chaien-pet-shop.jpg', 'Mặt tiền cửa hàng Chaien Pet Shop tại Cần Thơ', 0, '2026-11-01 08:00:00'),
(2, 2, '/uploads/stores/ilu-pet.jpg', 'Không gian cửa hàng & spa ILU Pet tại 126 Yên Lãng, Hà Nội', 0, '2026-11-01 08:10:00'),
(3, 3, '/uploads/stores/hachiko-petshop-thu-duc.png', 'Bảng hiệu và khu vực trưng bày sản phẩm Hachiko Petshop Thủ Đức', 0, '2026-11-01 08:20:00'),
(4, 4, '/uploads/stores/hdpet-cs3.jpg', 'Cửa hàng thú cưng HDPET Cs3 tại Cầu Giấy, Hà Nội', 0, '2026-11-01 08:30:00'),
(5, 5, '/uploads/stores/ohmypet-petshop.jpg', 'Không gian mua sắm ấm cúng tại OhMyPet Petshop Phú Nhuận', 0, '2026-11-01 08:40:00'),
(6, 6, '/uploads/stores/shiny-pet-spa-hotel.jpg', 'Khu vực tiếp đón và spa Shiny Pet Spa & Hotel Hoàng Cầu', 0, '2026-11-01 08:50:00'),
(7, 7, '/uploads/stores/petstore-spa-quan-9.jpg', 'Mặt tiền Petstore - Pet Shop & Spa Thú Cưng Quận 9', 0, '2026-11-02 08:00:00'),
(8, 8, '/uploads/stores/jb-petgarden.jpg', 'Khuôn viên sân vườn xanh mát của JB petgarden Đà Nẵng', 0, '2026-11-02 08:10:00'),
(9, 9, '/uploads/stores/boss-city-pet-shop.jpg', 'Phòng khám và cửa hàng Boss City Pet Shop Hải Châu, Đà Nẵng', 0, '2026-11-02 08:20:00'),
(10, 10, '/uploads/stores/pet-mart.jpg', 'Siêu thị thú cưng Pet Mart tại 179 Xô Viết Nghệ Tĩnh, TP.HCM', 0, '2026-11-02 08:30:00'),
(11, 11, '/uploads/stores/pawo-pet-shop-quan-7.jpg', 'Mặt tiền sang trọng PAWO Pet Shop Quận 7', 0, '2026-11-02 08:40:00'),
(12, 12, '/uploads/stores/puchi-pet.jpg', 'Không gian boutique spa Puchi Pet tại An Phú An Khánh', 0, '2026-11-02 08:50:00'),
(13, 13, '/uploads/stores/tieu-joon-joon-pet-shop.jpg', 'Cửa hàng Tiểu Joon Joon Pet Shop tại 271 Tân Sơn Nhì', 0, '2026-11-03 08:00:00'),
(14, 14, '/uploads/stores/kin-neko-pet-shop.jpg', 'Không gian phong cách Nhật Bản của Kin Neko Pet Shop Thảo Điền', 0, '2026-11-03 08:10:00'),
(15, 15, '/uploads/stores/tiem-thu-cung-alu-bien-hoa.jpg', 'Tiệm thú cưng ALU Biên Hòa tại 44 Nguyễn Phúc Chu, Đồng Nai', 0, '2026-11-03 08:20:00'),
(16, 16, '/uploads/stores/okyo-pet-shop.jpg', 'Cửa hàng và khu vực chăm sóc Okyo Pet Shop Bình Tân', 0, '2026-11-03 08:30:00'),
(17, 17, '/uploads/stores/shop-thu-cung-map-pet-hourse.jpg', 'Shop Thú Cưng Mập Pet Hourse tại 505 Vũ Tông Phan, Hà Nội', 0, '2026-11-03 08:40:00'),
(18, 18, '/uploads/stores/pets-home-go-vap.jpg', 'Mặt tiền Pet''s Home Gò Vấp trên đường Phan Văn Trị', 0, '2026-11-03 08:50:00'),
(19, 19, '/uploads/stores/petxinh.jpg', 'Phòng khám và cửa hàng PetXinh tại 730 Lê Đức Thọ, TP.HCM', 0, '2026-11-04 08:00:00'),
(20, 20, '/uploads/stores/vc-pet-shop.jpg', 'VC Pet Shop tại ngõ 59 Phạm Văn Đồng, Hà Nội', 0, '2026-11-04 08:10:00');

-- 25. BẢNG pet_store_services (60 bản ghi)
INSERT INTO `pet_store_services` (`id`, `pet_store_id`, `service_name`, `description`, `price_from`, `price_to`, `status`, `created_at`, `updated_at`) VALUES
-- Store 1: Chaien Pet Shop
(1, 1, 'Tư vấn khẩu phần & phối trộn hạt dinh dưỡng', 'Chọn dòng hạt và pate phù hợp theo độ tuổi, giống chó mèo và thể trạng tiêu hóa.', 50000.00, 450000.00, 'active', '2026-11-01 08:00:00', '2026-12-01 08:00:00'),
(2, 1, 'Tắm sấy vệ sinh cơ bản cho chó mèo', 'Tắm sữa tắm thảo mộc, vệ sinh tai, cắt mài móng và chải lông tơi mượt.', 120000.00, 300000.00, 'active', '2026-11-01 08:00:00', '2026-12-01 08:00:00'),
(3, 1, 'Combo phụ kiện chuồng, cát đậu nành & đồ chơi', 'Set đồ dùng khởi đầu cho chủ mới đón chó mèo hoặc hamster về nhà.', 180000.00, 750000.00, 'active', '2026-11-01 08:00:00', '2026-12-01 08:00:00'),

-- Store 2: ILU Pet
(4, 2, 'Spa tắm sấy 9 bước khử mùi chuyên sâu', 'Làm sạch tuyến hôi, cạo vệ sinh bàn chân, bụng và sấy tạo độ phồng tự nhiên.', 150000.00, 380000.00, 'active', '2026-11-01 08:10:00', '2026-12-01 08:00:00'),
(5, 2, 'Cắt tỉa tạo kiểu lông Hàn Quốc (Teddy, Boo)', 'Tạo dáng bằng kéo thủ công không gây căng thẳng cho Poodle, Bichon, Phốc Sóc.', 300000.00, 650000.00, 'active', '2026-11-01 08:10:00', '2026-12-01 08:00:00'),
(6, 2, 'Tắm dưỡng phục hồi lông xơ rối cho mèo cảnh', 'Dùng dầu xả dưỡng keratin giúp giảm rụng lông và bóng mượt cho mèo lông dài.', 220000.00, 420000.00, 'active', '2026-11-01 08:10:00', '2026-12-01 08:00:00'),

-- Store 3: Hachiko Petshop Thủ Đức
(7, 3, 'Cung cấp thức ăn hạt & pate nhập khẩu chính hãng', 'Đầy đủ Royal Canin, Zenith, Taste of the Wild, Ciao và thức ăn thú nhỏ.', 45000.00, 1200000.00, 'active', '2026-11-01 08:20:00', '2026-12-01 08:00:00'),
(8, 3, 'Tắm gội và gỡ rối lông cho chó lớn (Alaska, Golden)', 'Thổi sạch lông rụng theo mùa bằng máy thổi áp lực chuyên dụng.', 250000.00, 550000.00, 'active', '2026-11-01 08:20:00', '2026-12-01 08:00:00'),
(9, 3, 'Cắt móng, vệ sinh tai và cạo lông bàn chân', 'Dịch vụ lẻ nhanh chóng trong 20 phút không cần đặt lịch trước.', 50000.00, 100000.00, 'active', '2026-11-01 08:20:00', '2026-12-01 08:00:00'),

-- Store 4: HDPET Cs3
(10, 4, 'Bán phụ kiện dây dắt, vòng cổ & balo phi hành gia', 'Mẫu mã trẻ trung bền đẹp, phù hợp cho cún mèo dưới 10kg di chuyển.', 90000.00, 580000.00, 'active', '2026-11-01 08:30:00', '2026-12-01 08:00:00'),
(11, 4, 'Thức ăn & cát vệ sinh giao nhanh nội thành Hà Nội', 'Cát đất sét Nhật, cát đậu nành ít bụi khử mùi nhanh.', 65000.00, 420000.00, 'active', '2026-11-01 08:30:00', '2026-12-01 08:00:00'),
(12, 4, 'Tắm sấy khử khuẩn & phòng ve rận định kỳ', 'Kết hợp dầu tắm dịu nhẹ và kiểm tra da lông tổng quát.', 140000.00, 320000.00, 'active', '2026-11-01 08:30:00', '2026-12-01 08:00:00'),

-- Store 5: OhMyPet Petshop
(13, 5, 'Thời trang áo quần, phụ kiện lễ hội cho thú cưng', 'Đa dạng kích cỡ từ XS đến 3XL cho Chihuahua, Corgi, Mèo Anh.', 75000.00, 350000.00, 'active', '2026-11-01 08:40:00', '2026-12-01 08:00:00'),
(14, 5, 'Spa tắm thư giãn tinh dầu sả chanh', 'Giúp bé thư giãn, xua đuổi côn trùng và khử mùi hôi da lông.', 150000.00, 360000.00, 'active', '2026-11-01 08:40:00', '2026-12-01 08:00:00'),
(15, 5, 'Combo dinh dưỡng sữa bột & vitamin lông da', 'Bổ sung dầu cá hồi Na Uy, canxi và men tiêu hóa cho chó mèo.', 120000.00, 680000.00, 'active', '2026-11-01 08:40:00', '2026-12-01 08:00:00'),

-- Store 6: Shiny Pet Spa & Hotel
(16, 6, 'Khách sạn phòng Standard có camera giám sát', 'Phòng riêng máy lạnh 24/24, phục vụ 2 bữa hạt và thịt tươi mỗi ngày.', 180000.00, 320000.00, 'active', '2026-11-01 08:50:00', '2026-12-01 08:00:00'),
(17, 6, 'Khách sạn phòng VIP Penthouse sân chơi riêng', 'Dành cho chó lớn hoặc gia đình gửi nhiều bé ở chung, gửi video cập nhật 2 lần/ngày.', 350000.00, 650000.00, 'active', '2026-11-01 08:50:00', '2026-12-01 08:00:00'),
(18, 6, 'Gói Grooming cắt tỉa tạo kiểu cao cấp', 'Tạo kiểu thẩm mỹ kết hợp ủ dưỡng lông suôn mượt chuẩn show.', 280000.00, 620000.00, 'active', '2026-11-01 08:50:00', '2026-12-01 08:00:00'),

-- Store 7: Petstore - Pet Shop & Spa Thú Cưng Quận 9
(19, 7, 'Tắm trị liệu nấm da & viêm da tiết bã', 'Sử dụng sữa tắm y khoa dịu nhẹ kết hợp sấy ấm khử ẩm kỹ.', 180000.00, 400000.00, 'active', '2026-11-02 08:00:00', '2026-12-01 08:00:00'),
(20, 7, 'Cắt tỉa lông tạo kiểu cho chó mèo theo yêu cầu', 'Cắt gọn gàng thoáng mát hoặc tạo dáng tròn dễ thương.', 240000.00, 520000.00, 'active', '2026-11-02 08:00:00', '2026-12-01 08:00:00'),
(21, 7, 'Trông giữ thú cưng theo ngày & giao thức ăn tươi', 'Chế độ ăn thịt gà, bí đỏ hấp dinh dưỡng không chất bảo quản.', 130000.00, 280000.00, 'active', '2026-11-02 08:00:00', '2026-12-01 08:00:00'),

-- Store 8: JB petgarden
(22, 8, 'Lưu trú khách sạn sân vườn vận động tự do', 'Khu vực sân cỏ sạch sẽ có nhân viên trông coi dắt đi dạo sáng chiều.', 150000.00, 350000.00, 'active', '2026-11-02 08:10:00', '2026-12-01 08:00:00'),
(23, 8, 'Tắm sấy và vệ sinh toàn diện chó mèo', 'Tắm sạch bùn đất, cắt móng, nhổ lông tai và chải mượt.', 130000.00, 320000.00, 'active', '2026-11-02 08:10:00', '2026-12-01 08:00:00'),
(24, 8, 'Dịch vụ trông giữ ban ngày (Pet Daycare)', 'Giữ bé an toàn trong lúc chủ đi làm hoặc đi du lịch trong ngày.', 90000.00, 160000.00, 'active', '2026-11-02 08:10:00', '2026-12-01 08:00:00'),

-- Store 9: Boss City Pet Shop
(25, 9, 'Khám tổng quát & siêu âm chẩn đoán thú y', 'Bác sĩ thú y kiểm tra tim phổi, tai mũi họng và siêu âm ổ bụng.', 120000.00, 350000.00, 'active', '2026-11-02 08:20:00', '2026-12-01 08:00:00'),
(26, 9, 'Tiêm phòng Vaccine 4 bệnh, 7 bệnh & Dại', 'Sử dụng vaccine nhập khẩu bảo quản lạnh chuẩn, cấp sổ tiêm đầy đủ.', 180000.00, 320000.00, 'active', '2026-11-02 08:20:00', '2026-12-01 08:00:00'),
(27, 9, 'Phẫu thuật triệt sản và cạo vôi răng siêu âm', 'Gây mê khí dung an toàn, theo dõi hậu phẫu chu đáo.', 450000.00, 1400000.00, 'active', '2026-11-02 08:20:00', '2026-12-01 08:00:00'),

-- Store 10: Pet Mart
(28, 10, 'Siêu thị thức ăn, đồ chơi và phụ kiện cao cấp', 'Phân phối chính hãng Royal Canin, Ferplast, Trixie, Tropiclean.', 60000.00, 1500000.00, 'active', '2026-11-02 08:30:00', '2026-12-01 08:00:00'),
(29, 10, 'Gói tắm gội và cắt tỉa lông chuyên nghiệp', 'Thực hiện trong phòng kính minh bạch cho chủ nuôi quan sát trực tiếp.', 200000.00, 600000.00, 'active', '2026-11-02 08:30:00', '2026-12-01 08:00:00'),
(30, 10, 'Vệ sinh cạo vôi và chăm sóc răng miệng không gây mê', 'Làm sạch mảng bám nhẹ nhàng và xịt thơm miệng hương bạc hà.', 150000.00, 300000.00, 'active', '2026-11-02 08:30:00', '2026-12-01 08:00:00'),

-- Store 11: PAWO Pet Shop Quận 7
(31, 11, 'Spa tắm sục Ozon diệt khuẩn và phục hồi da lông', 'Bồn tắm sục Ozon giúp làm sạch sâu lỗ chân lông và giảm ngứa rụng lông.', 220000.00, 480000.00, 'active', '2026-11-02 08:40:00', '2026-12-01 08:00:00'),
(32, 11, 'Cắt tỉa tạo kiểu thẩm mỹ chó mèo', 'Groomer nhiều năm kinh nghiệm cắt tỉa khéo léo, giữ bé thoải mái suốt buổi.', 320000.00, 700000.00, 'active', '2026-11-02 08:40:00', '2026-12-01 08:00:00'),
(33, 11, 'Nhuộm tạo điểm nhấn tai đuôi bằng màu hữu cơ', 'Thuốc nhuộm thực vật an toàn không kích ứng da thú cưng.', 200000.00, 450000.00, 'active', '2026-11-02 08:40:00', '2026-12-01 08:00:00'),

-- Store 12: Puchi Pet
(34, 12, 'Boutique Grooming cắt tỉa chuyên sâu dòng lông xù', 'Chuyên biệt cho Poodle, Bichon, Maltipoo và Phốc Sóc.', 300000.00, 680000.00, 'active', '2026-11-02 08:50:00', '2026-12-01 08:00:00'),
(35, 12, 'Tắm sấy dưỡng ẩm và massage thư giãn cho mèo', 'Không gian riêng tách biệt hoàn toàn với khu vực chó để mèo không sợ hãi.', 200000.00, 400000.00, 'active', '2026-11-02 08:50:00', '2026-12-01 08:00:00'),
(36, 12, 'Cung cấp phụ kiện vòng cổ da & dây dắt thiết kế', 'Phụ kiện thủ công mềm mại không gây hằn cổ thú cưng.', 150000.00, 550000.00, 'active', '2026-11-02 08:50:00', '2026-12-01 08:00:00'),

-- Store 13: Tiểu Joon Joon Pet Shop
(37, 13, 'Bán hạt, pate, bánh thưởng & cát vệ sinh giá tốt', 'Nhiều combo tiết kiệm cho hộ nuôi nhiều chó mèo.', 35000.00, 500000.00, 'active', '2026-11-03 08:00:00', '2026-12-01 08:00:00'),
(38, 13, 'Tắm sấy vệ sinh cơ bản và vắt tuyến hôi', 'Vệ sinh sạch sẽ, sấy khô kỹ, thơm tho suốt cả tuần.', 110000.00, 260000.00, 'active', '2026-11-03 08:00:00', '2026-12-01 08:00:00'),
(39, 13, 'Cắt tỉa gọn gàng mùa nóng cho chó mèo', 'Cạo lông tạo thoáng mát hoặc tỉa ngắn sạch sẽ vùng bụng mông.', 200000.00, 380000.00, 'active', '2026-11-03 08:00:00', '2026-12-01 08:00:00'),

-- Store 14: Kin Neko Pet Shop
(40, 14, 'Khách sạn mèo phòng gỗ riêng biệt chuẩn Nhật', 'Mỗi phòng có nhà cây, bệ nhảy, khay cát và camera riêng theo dõi.', 160000.00, 340000.00, 'active', '2026-11-03 08:10:00', '2026-12-01 08:00:00'),
(41, 14, 'Tắm gội và gỡ rối lông dài chuyên cho mèo', 'Phòng tắm yên tĩnh, dùng dầu tắm Nhật Bản giúp lông tơi bồng.', 220000.00, 420000.00, 'active', '2026-11-03 08:10:00', '2026-12-01 08:00:00'),
(42, 14, 'Cung cấp trụ cào móng, nhà cây & thức ăn Nhật', 'Pate Ciao, hạt Silver Spoon và đồ chơi cần câu lông vũ.', 50000.00, 1800000.00, 'active', '2026-11-03 08:10:00', '2026-12-01 08:00:00'),

-- Store 15: Tiệm thú cưng ALU Biên Hòa
(43, 15, 'Thức ăn hạt, sữa tắm & đồ chơi cho chó mèo Biên Hòa', 'Cập nhật liên tục các dòng hạt mới và phụ kiện thiết yếu.', 40000.00, 650000.00, 'active', '2026-11-03 08:20:00', '2026-12-01 08:00:00'),
(44, 15, 'Tắm gội, cắt móng và vệ sinh tai cho thú cưng', 'Nhân viên nhẹ nhàng kiên nhẫn với các bé nhát nước.', 100000.00, 280000.00, 'active', '2026-11-03 08:20:00', '2026-12-01 08:00:00'),
(45, 15, 'Combo chuồng sắt, khay vệ sinh & đệm ngủ êm', 'Đa dạng kích thước cho cả chó lớn và mèo con mới về nhà.', 220000.00, 950000.00, 'active', '2026-11-03 08:20:00', '2026-12-01 08:00:00'),

-- Store 16: Okyo Pet Shop
(46, 16, 'Combo tắm sấy vệ sinh & đưa đón tận nhà', 'Hỗ trợ đón trả bé trong bán kính 5km khu vực Bình Tân - Tân Phú.', 140000.00, 350000.00, 'active', '2026-11-03 08:30:00', '2026-12-01 08:00:00'),
(47, 16, 'Cắt tỉa lông thẩm mỹ & gỡ rối lông bết', 'Xử lý nhẹ nhàng các mảng lông bết mà không làm đau da bé.', 250000.00, 550000.00, 'active', '2026-11-03 08:30:00', '2026-12-01 08:00:00'),
(48, 16, 'Trông giữ thú cưng dịp lễ Tết & cuối tuần', 'Phòng sạch thoáng mát, gửi ảnh video báo cáo tình hình hằng ngày.', 130000.00, 260000.00, 'active', '2026-11-03 08:30:00', '2026-12-01 08:00:00'),

-- Store 17: Shop Thú Cưng Mập Pet Hourse
(49, 17, 'Phụ kiện & thức ăn cho Chó, Mèo, Hamster, Thỏ, Sóc', 'Đầy đủ cỏ Timothy, lót chuồng gỗ thông, hạt dinh dưỡng và thức ăn gặm nhấm.', 30000.00, 480000.00, 'active', '2026-11-03 08:40:00', '2026-12-01 08:00:00'),
(50, 17, 'Lồng nuôi chuyên dụng cho Hamster, Thỏ & Vẹt cảnh', 'Nhiều mẫu lồng mica, chuồng lắp ghép rộng rãi dễ vệ sinh.', 180000.00, 850000.00, 'active', '2026-11-03 08:40:00', '2026-12-01 08:00:00'),
(51, 17, 'Tắm khô, cắt móng cho chó mèo & thú nhỏ', 'Chăm sóc vệ sinh nhẹ nhàng không gây hoảng sợ.', 70000.00, 220000.00, 'active', '2026-11-03 08:40:00', '2026-12-01 08:00:00'),

-- Store 18: Pet's Home Gò Vấp
(52, 18, 'Spa tắm sục nano dưỡng ẩm da lông cao cấp', 'Hạt bọt siêu mịn làm sạch sâu bụi bẩn, giúp lông bồng bềnh lâu mùi.', 180000.00, 420000.00, 'active', '2026-11-03 08:50:00', '2026-12-01 08:00:00'),
(53, 18, 'Cắt tỉa lông thi đấu & tạo dáng thời trang', 'Do đội ngũ groomer có bằng cấp quốc tế trực tiếp thực hiện.', 300000.00, 750000.00, 'active', '2026-11-03 08:50:00', '2026-12-01 08:00:00'),
(54, 18, 'Dịch vụ vệ sinh toàn diện cho mèo lông dài', 'Bao gồm chải gỡ lông rụng, vệ sinh mắt tai và cắt mài móng.', 180000.00, 360000.00, 'active', '2026-11-03 08:50:00', '2026-12-01 08:00:00'),

-- Store 19: PetXinh
(55, 19, 'Khám chữa bệnh tổng quát chó mèo & thú nhỏ', 'Khám nội ngoại khoa cho chó, mèo, thỏ, hamster, sóc và vẹt cảnh.', 100000.00, 350000.00, 'active', '2026-11-04 08:00:00', '2026-12-01 08:00:00'),
(56, 19, 'Tiêm phòng Vaccine & tẩy giun định kỳ có sổ theo dõi', 'Tư vấn lịch tiêm chuẩn theo từng lứa tuổi và nhắc hẹn tái khám.', 150000.00, 300000.00, 'active', '2026-11-04 08:00:00', '2026-12-01 08:00:00'),
(57, 19, 'Siêu thị phụ kiện & thức ăn thú nhỏ (Hamster, Thỏ, Vẹt)', 'Cỏ khô, mùn cưa khử mùi, ngũ cốc và vitamin cho thú nhỏ.', 35000.00, 450000.00, 'active', '2026-11-04 08:00:00', '2026-12-01 08:00:00'),

-- Store 20: VC Pet Shop
(58, 20, 'Thức ăn hạt, pate & súp thưởng nội địa chính hãng', 'Giá cạnh tranh, hạn sử dụng mới, tư vấn đổi hạt không đau bụng.', 45000.00, 520000.00, 'active', '2026-11-04 08:10:00', '2026-12-01 08:00:00'),
(59, 20, 'Tắm sấy và cắt tỉa vệ sinh chó mèo', 'Làm sạch gọn gàng vùng mắt, bàn chân, bụng và cắt móng an toàn.', 130000.00, 320000.00, 'active', '2026-11-04 08:10:00', '2026-12-01 08:00:00'),
(60, 20, 'Combo phụ kiện balo, bát ăn chống gù & nệm nằm', 'Đồ dùng chất liệu an toàn, dễ giặt sạch cho chó mèo sống chung cư.', 120000.00, 620000.00, 'active', '2026-11-04 08:10:00', '2026-12-01 08:00:00');

-- 26. BẢNG pet_store_reviews (40 bản ghi)
INSERT INTO `pet_store_reviews` (`id`, `pet_store_id`, `user_id`, `rating`, `content`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 5, 'Shop ở Cần Thơ rất nhiều đồ cho chó mèo và thỏ, nhân viên tư vấn loại hạt cực kỳ có tâm.', 'active', '2026-11-05 10:00:00', '2026-11-05 10:00:00'),
(2, 1, 4, 5, 'Giá hợp lý, cát vệ sinh và đồ chơi luôn có sẵn hàng mới.', 'active', '2026-11-12 14:20:00', '2026-11-12 14:20:00'),
(3, 2, 5, 5, 'Bé Poodle nhà mình cắt tỉa bên ILU Pet Yên Lãng về ai cũng khen tròn xinh như gấu bông.', 'active', '2026-11-06 11:30:00', '2026-11-06 11:30:00'),
(4, 2, 8, 4, 'Spa sạch sẽ thơm tho, cuối tuần hơi đông nên mọi người đặt lịch trước cho tiện nhé.', 'active', '2026-11-14 16:00:00', '2026-11-14 16:00:00'),
(5, 3, 3, 5, 'Hachiko Thủ Đức rộng rãi, có cả đồ cho sóc bay và hamster nên mình hay ghé mua cuối tuần.', 'active', '2026-11-07 09:45:00', '2026-11-07 09:45:00'),
(6, 3, 4, 5, 'Tắm cho bé Alaska to đùng mà nhân viên làm rất nhanh nhẹn, sấy khô tơi mượt.', 'active', '2026-11-15 15:10:00', '2026-11-15 15:10:00'),
(7, 4, 5, 5, 'HDPET ngay Trần Quốc Hoàn tiện đường đi làm, đồ ăn hạt chuẩn hãng không lo hàng giả.', 'active', '2026-11-08 18:00:00', '2026-11-08 18:00:00'),
(8, 4, 8, 4, 'Anh chị chủ thân thiện, hay tặng kèm mẫu thử pate mới cho bé mèo.', 'active', '2026-11-16 10:20:00', '2026-11-16 10:20:00'),
(9, 5, 4, 5, 'OhMyPet nhiều đồ áo quần xinh xỉu, mình mua 3 bộ cho bé Chihuahua mặc tết.', 'active', '2026-11-09 13:15:00', '2026-11-09 13:15:00'),
(10, 5, 2, 5, 'Tắm tinh dầu sả chanh thơm dịu nhẹ, bé nhà mình không bị ngứa nữa.', 'active', '2026-11-17 17:00:00', '2026-11-17 17:00:00'),
(11, 6, 5, 5, 'Đợt đi công tác 4 ngày gửi Corgi ở Shiny Pet Hoàng Cầu rất yên tâm vì mở app xem camera lúc nào cũng thấy.', 'active', '2026-11-10 12:00:00', '2026-11-10 12:00:00'),
(12, 6, 8, 5, 'Phòng lưu trú sạch không có mùi hôi, các bạn dắt cún đi dạo đều đặn.', 'active', '2026-11-18 09:30:00', '2026-11-18 09:30:00'),
(13, 7, 3, 5, 'Petstore khu Gia Hòa rất sạch sẽ, tắm trị nấm cho mèo cực kỳ hiệu quả sau 2 tuần.', 'active', '2026-11-11 14:40:00', '2026-11-11 14:40:00'),
(14, 7, 2, 4, 'Dịch vụ nhiệt tình, đóng gói đồ ăn tươi sạch sẽ cho bé.', 'active', '2026-11-19 16:20:00', '2026-11-19 16:20:00'),
(15, 8, 2, 5, 'JB petgarden có sân vườn rộng cho cún chạy nhảy thích lắm, không bị nhốt chuồng bí bách.', 'active', '2026-11-12 11:00:00', '2026-11-12 11:00:00'),
(16, 8, 4, 5, 'Gửi bé Thỏ ở đây khi về quê 3 ngày, về thấy bé tăng cân lông mượt mà.', 'active', '2026-11-20 15:45:00', '2026-11-20 15:45:00'),
(17, 9, 4, 5, 'Boss City Đà Nẵng khám và tiêm phòng rất nhẹ tay, bác sĩ giải thích rõ ràng.', 'active', '2026-11-13 09:20:00', '2026-11-13 09:20:00'),
(18, 9, 5, 4, 'Siêu âm và xét nghiệm nhanh, có đầy đủ thuốc bổ lẫn phụ kiện ngay tại tầng 1.', 'active', '2026-11-21 10:15:00', '2026-11-21 10:15:00'),
(19, 10, 3, 5, 'Pet Mart Xô Viết Nghệ Tĩnh hàng hóa siêu đa dạng, phòng spa kính trong suốt rất an tâm.', 'active', '2026-11-14 14:00:00', '2026-11-14 14:00:00'),
(20, 10, 4, 5, 'Mình mua đầy đủ balo, cát và máy lọc nước cho mèo ở đây, nhân viên hỗ trợ nhiệt tình.', 'active', '2026-11-22 18:10:00', '2026-11-22 18:10:00'),
(21, 11, 4, 5, 'PAWO Quận 7 tắm sục Ozon xong bé Phốc Sóc hết rụng lông hẳn, thơm phức cả tuần.', 'active', '2026-11-15 11:30:00', '2026-11-15 11:30:00'),
(22, 11, 3, 5, 'Groomer rất nhẹ nhàng, không la mắng khi cún hơi tăng động.', 'active', '2026-11-23 16:40:00', '2026-11-23 16:40:00'),
(23, 12, 3, 5, 'Puchi Pet ở An Phú An Khánh cực kỳ tinh tế, có phòng spa tách riêng cho mèo nên bé không bị hoảng.', 'active', '2026-11-16 10:00:00', '2026-11-16 10:00:00'),
(24, 12, 2, 5, 'Cắt tỉa lông đẹp chuẩn từng milimet, phụ kiện vòng cổ da xịn lắm.', 'active', '2026-11-24 14:50:00', '2026-11-24 14:50:00'),
(25, 13, 3, 5, 'Tiểu Joon Joon Tân Sơn Nhì giá mềm hơn hẳn nhiều chỗ khác mà chất lượng tắm sấy vẫn rất kỹ.', 'active', '2026-11-17 13:20:00', '2026-11-17 13:20:00'),
(26, 13, 4, 4, 'Shop nhỏ nhưng sạch sẽ, có nhiều đồ chơi gặm sạch răng cho cún.', 'active', '2026-11-25 19:00:00', '2026-11-25 19:00:00'),
(27, 14, 3, 5, 'Kin Neko Thảo Điền đúng kiểu thiên đường cho hội nuôi mèo, phòng khách sạn gỗ sạch sẽ ấm cúng.', 'active', '2026-11-18 11:45:00', '2026-11-18 11:45:00'),
(28, 14, 4, 5, 'Gửi bé Ba Tư đi tắm gỡ rối về lông bồng bềnh thích mê.', 'active', '2026-11-26 15:30:00', '2026-11-26 15:30:00'),
(29, 15, 2, 5, 'Tiệm ALU Biên Hòa rất tiện cho anh chị em Đồng Nai, đầy đủ thức ăn cát mèo giá tốt.', 'active', '2026-11-19 09:50:00', '2026-11-19 09:50:00'),
(30, 15, 3, 4, 'Tắm cho bé Corgi sạch sẽ thơm lâu, chủ tiệm vui vẻ thân thiện.', 'active', '2026-11-27 17:15:00', '2026-11-27 17:15:00'),
(31, 16, 4, 5, 'Okyo Pet Shop có dịch vụ đưa đón tận nhà ở Bình Tân cực tiện cho người bận rộn.', 'active', '2026-11-20 10:30:00', '2026-11-20 10:30:00'),
(32, 16, 2, 5, 'Gỡ lông bết nhẹ nhàng, bé mèo nhà mình đi tắm về vui vẻ chứ không stress.', 'active', '2026-11-28 14:10:00', '2026-11-28 14:10:00'),
(33, 17, 5, 5, 'Mập Pet Hourse Vũ Tông Phan đủ đồ từ chó mèo tới hamster, thỏ, sóc; cỏ Timothy rất xanh thơm.', 'active', '2026-11-21 16:00:00', '2026-11-21 16:00:00'),
(34, 17, 8, 5, 'Lồng nuôi hamster và vẹt nhiều mẫu đẹp, giá phải chăng.', 'active', '2026-11-29 11:20:00', '2026-11-29 11:20:00'),
(35, 18, 3, 5, 'Pet''s Home Gò Vấp không gian sang xịn, bồn tắm nano giúp bé Poodle hết hẳn gàu.', 'active', '2026-11-22 15:00:00', '2026-11-22 15:00:00'),
(36, 18, 4, 5, 'Cắt tỉa lông đẹp đều, nhân viên chụp hình check-in cho boss siêu có tâm.', 'active', '2026-11-30 13:40:00', '2026-11-30 13:40:00'),
(37, 19, 3, 5, 'PetXinh Lê Đức Thọ vừa có bác sĩ thú y giỏi vừa bán đồ cho cả hamster, thỏ và vẹt.', 'active', '2026-11-23 10:15:00', '2026-11-23 10:15:00'),
(38, 19, 4, 5, 'Đưa bé Golden đi khám viêm tai ở đây bác sĩ kê thuốc chuẩn, mau khỏi lắm.', 'active', '2026-12-01 09:30:00', '2026-12-01 09:30:00'),
(39, 20, 5, 5, 'VC Pet Shop ngõ 59 Phạm Văn Đồng ship đồ nhanh, tư vấn đổi hạt cho mèo nhạy cảm rất chuẩn.', 'active', '2026-11-24 17:45:00', '2026-11-24 17:45:00'),
(40, 20, 8, 4, 'Đa dạng súp thưởng và đồ dùng chung cư, giá niêm yết rõ ràng.', 'active', '2026-12-02 12:10:00', '2026-12-02 12:10:00');

SET FOREIGN_KEY_CHECKS = 1;
