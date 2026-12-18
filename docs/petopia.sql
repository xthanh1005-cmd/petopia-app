-- ==============================================================================
-- DATABASE INITIALIZATION SCRIPT FOR PETOPIA APPLICATION
-- Ứng dụng cộng đồng thú cưng Petopia
-- Backend: Laravel / PHP | Database: MySQL | Mobile: React Native
-- ==============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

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
    `latitude` DECIMAL(10, 8) NOT NULL COMMENT 'Vĩ độ vị trí GPS',
    `longitude` DECIMAL(11, 8) NOT NULL COMMENT 'Kinh độ vị trí GPS',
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
-- Mỗi bảng có ít nhất 5 bản ghi mẫu, các bảng trọng yếu có từ 7 - 12 bản ghi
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

-- 4. BẢNG pets (7 bản ghi)
INSERT INTO `pets` (`id`, `user_id`, `name`, `species`, `breed`, `gender`, `date_of_birth`, `weight`, `color`, `description`, `avatar`, `status`) VALUES
(1, 3, 'Bơ', 'Chó', 'Poodle Tiny', 'male', '2023-03-15', 4.20, 'Nâu đỏ', 'Bé rất tăng động, thích ăn xúc xích và chạy nhảy trong công viên.', 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e', 'active'),
(2, 3, 'Miu Miu', 'Mèo', 'Anh lông ngắn', 'female', '2022-08-10', 4.50, 'Xám xanh (Blue)', 'Khá chảnh, thích nằm sưởi nắng buổi sáng và ăn pate cá hồi.', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba', 'active'),
(3, 4, 'Lu Lu', 'Chó', 'Golden Retriever', 'male', '2021-11-20', 28.50, 'Vàng kim', 'Hiền lành, thân thiện với trẻ nhỏ và rất thích bơi lội.', 'https://images.unsplash.com/photo-1552053831-71594a27632d', 'active'),
(4, 4, 'Kem', 'Mèo', 'Ba Tư (Persian)', 'female', '2023-01-05', 3.30, 'Trắng tuyết', 'Lông dày mượt, tính cách nhẹ nhàng, thích được chải lông.', 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce', 'active'),
(5, 5, 'Đậu Đậu', 'Chó', 'Corgi Pembroke', 'female', '2022-05-12', 11.00, 'Vàng trắng', 'Mông trái tim đáng yêu, chân ngắn lanh lợi, thích xin ăn.', 'https://images.unsplash.com/photo-1612536057832-2ff7ead58194', 'active'),
(6, 5, 'Sữa', 'Mèo', 'Munchkin chân ngắn', 'male', '2023-07-22', 3.00, 'Bicolor xám trắng', 'Rất tò mò, thích leo trèo dù chân ngắn tũn.', 'https://images.unsplash.com/photo-1574158622682-e40e69881006', 'active'),
(7, 4, 'Kiki', 'Chó', 'Phốc Sóc Pomeranian', 'female', '2023-09-01', 2.10, 'Trắng kem', 'Bé nhỏ xíu như cục bông gòn, sủa rất vang khi có khách đến.', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb', 'active');

-- 5. BẢNG pet_images (10 bản ghi)
INSERT INTO `pet_images` (`id`, `pet_id`, `image_url`, `caption`, `sort_order`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e', 'Bé Bơ đi dạo công viên', 1),
(2, 1, 'https://images.unsplash.com/photo-1587300003388-59208cc962cb', 'Bơ vừa cắt tỉa lông xong', 2),
(3, 2, 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba', 'Miu Miu nằm ngủ trưa lười biếng', 1),
(4, 2, 'https://images.unsplash.com/photo-1573865526739-10659fec78a5', 'Miu ngắm chim ngoài ban công', 2),
(5, 3, 'https://images.unsplash.com/photo-1552053831-71594a27632d', 'Lu Lu đi bơi ở hồ', 1),
(6, 3, 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d', 'Lu Lu đùa nghịch cùng bóng', 2),
(7, 4, 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce', 'Kem ngơ ngác trước ống kính', 1),
(8, 5, 'https://images.unsplash.com/photo-1612536057832-2ff7ead58194', 'Góc nghiêng mông trái tim của Đậu', 1),
(9, 6, 'https://images.unsplash.com/photo-1574158622682-e40e69881006', 'Sữa chơi đuổi bắt tia laser', 1),
(10, 7, 'https://images.unsplash.com/photo-1587300003388-59208cc962cb', 'Kiki mặc áo ấm mùa đông', 1);

-- 6. BẢNG pet_health_records (7 bản ghi)
INSERT INTO `pet_health_records` (`id`, `pet_id`, `record_type`, `title`, `description`, `clinic_name`, `record_date`, `next_due_date`, `attachment_url`) VALUES
(1, 1, 'vaccination', 'Tiêm ngừa Vaccine 7 bệnh mũi 3', 'Tiêm phòng mũi tổng hợp Vanguard Plus 5/L, bé khỏe mạnh không sốt', 'PetCare Clinic Q1', '2023-06-15', '2024-06-15', 'https://example.com/health/so-tiem-bo.pdf'),
(2, 1, 'deworming', 'Tẩy giun định kỳ Endogard', 'Uống 1/2 viên Endogard 10kg, phân bình thường', 'Thực hiện tại nhà', '2024-01-10', '2024-04-10', NULL),
(3, 2, 'vaccination', 'Tiêm phòng 4 bệnh mèo PureVax', 'Tiêm mũi hàng năm phòng giảm bạch cầu, viêm mũi khí quản', 'Bệnh viện Thú y Thảo Điền', '2023-09-05', '2024-09-05', 'https://example.com/health/so-tiem-miu.pdf'),
(4, 3, 'treatment', 'Điều trị viêm da kẽ ngón', 'Vệ sinh sát khuẩn và bôi mỡ Gentrisone 7 ngày, đeo loa cổ', 'Dr. Trọng VetCare', '2024-02-14', '2024-02-21', NULL),
(5, 4, 'checkup', 'Khám tổng quát và cạo vôi răng', 'Răng miệng sạch, chỉ số máu ổn định, cân nặng 3.3kg', 'PetClinic Sài Gòn', '2024-03-01', '2024-09-01', 'https://example.com/health/xet-nghiem-kem.pdf'),
(6, 5, 'vaccination', 'Tiêm phòng dại Rabisin', 'Tiêm phòng bệnh dại định kỳ 1 năm/lần', 'Chi cục thú y Cầu Giấy', '2023-11-10', '2024-11-10', NULL),
(7, 6, 'surgery', 'Phẫu thuật triệt sản mèo đực', 'Hồi phục tốt sau mổ, vết thương khô ráo', 'Phòng khám thú y 24/7', '2024-01-20', NULL, NULL);

-- 7. BẢNG health_reminders (6 bản ghi)
INSERT INTO `health_reminders` (`id`, `pet_id`, `user_id`, `title`, `reminder_type`, `reminder_date`, `repeat_type`, `note`, `status`) VALUES
(1, 1, 3, 'Tiêm nhắc lại mũi Vaccine 7 bệnh', 'vaccine', '2024-06-15 09:00:00', 'yearly', 'Nhớ đưa bé đến PetCare trước 11h sáng để tiêm', 'pending'),
(2, 1, 3, 'Uống thuốc tẩy giun quý 2', 'deworming', '2024-04-10 08:00:00', 'monthly', 'Uống thuốc trước khi cho ăn sáng 30 phút', 'pending'),
(3, 2, 3, 'Nhỏ gáy trị ve rận và giun tim Revolution', 'medication', '2024-04-01 20:00:00', 'monthly', 'Không tắm cho Miu trong vòng 48h sau nhỏ gáy', 'pending'),
(4, 3, 4, 'Đi tắm spa và cắt tỉa lông', 'grooming', '2024-04-05 14:00:00', 'none', 'Đặt lịch bên Paws & Claws Spa chi nhánh Q1', 'pending'),
(5, 5, 5, 'Tái khám định kỳ xương khớp', 'checkup', '2024-05-15 10:00:00', 'none', 'Corgi cần kiểm tra cột sống và khớp háng', 'pending'),
(6, 4, 4, 'Chải lông và sấy khô ngừa nấm lông', 'grooming', '2024-03-20 18:30:00', 'weekly', 'Dùng lược chải chuyên dụng cho mèo Ba Tư', 'completed');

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

-- 14. BẢNG lost_pet_reports (5 bản ghi)
INSERT INTO `lost_pet_reports` (`id`, `user_id`, `pet_id`, `title`, `description`, `species`, `breed`, `last_seen_address`, `latitude`, `longitude`, `lost_date`, `contact_phone`, `reward`, `status`) VALUES
(1, 3, 1, 'Tìm chó Poodle lông nâu lạc tại Vinhomes Central Park', 'Bé đeo vòng cổ màu đỏ có gắn chuông, rất nhát người lạ. Ai thấy xin giữ giúp và gọi ngay cho gia đình.', 'Chó', 'Poodle Tiny', 'Công viên Vinhomes Central Park, 208 Nguyễn Hữu Cảnh, P.22, Bình Thạnh, TP.HCM', 10.79371000, 106.72183000, '2024-03-10 17:30:00', '0912345678', 3000000.00, 'lost'),
(2, 4, NULL, 'Lạc mèo ta tam thể gần chợ Bến Thành', 'Mèo cái khoảng 2 tuổi, mắt xanh lá cây, đuôi gấp khúc nhẹ ở đuôi. Đang nuôi con nhỏ.', 'Mèo', 'Mèo ta tam thể', 'Gần ngã tư Lê Lợi - Pasteur, P. Bến Nghé, Quận 1, TP.HCM', 10.77256000, 106.69805000, '2024-03-08 20:00:00', '0923456789', 1500000.00, 'lost'),
(3, 5, NULL, 'Báo tin thất lạc cún Husky màu xám trắng tại Cầu Giấy', 'Bé Husky 1 tuổi rưỡi, nặng 22kg, mắt 2 màu xanh nâu, bị tuột xích chạy mất khi đi dạo.', 'Chó', 'Siberian Husky', 'Khu đô thị Dịch Vọng, Phường Dịch Vọng, Cầu Giấy, Hà Nội', 21.03152000, 105.79287000, '2024-03-05 06:30:00', '0934567890', 5000000.00, 'found'),
(4, 3, NULL, 'Tìm mèo Anh lông dài trắng xám tại Thảo Điền', 'Mèo đực đã triệt sản, béo mập khoảng 5kg, lạc từ ban công tầng trệt chung cư.', 'Mèo', 'Anh lông dài', 'Đường Quốc Hương, Thảo Điền, TP. Thủ Đức, TP.HCM', 10.80628000, 106.73295000, '2024-03-09 21:00:00', '0912345678', 2000000.00, 'lost'),
(5, 5, NULL, 'Lạc bé Phốc sóc lông vàng nhạt tại Đống Đa', 'Bé nhỏ 2.5kg, bị giật mình bởi tiếng còi xe tải và chạy vào ngõ 88 Xã Đàn.', 'Chó', 'Pomeranian', '88 Xã Đàn, Phương Liên, Đống Đa, Hà Nội', 21.01358000, 105.83944000, '2024-03-07 19:15:00', '0934567890', 2500000.00, 'closed');

-- 15. BẢNG adoption_posts (5 bản ghi)
INSERT INTO `adoption_posts` (`id`, `user_id`, `pet_id`, `title`, `description`, `species`, `breed`, `age_description`, `gender`, `health_status`, `adoption_conditions`, `contact_phone`, `status`) VALUES
(1, 4, NULL, 'Tìm chủ yêu thương cho bé mèo mướp cứu hộ', 'Bé được cứu từ bãi xe, rất ngoan và quấn người, biết đi vệ sinh thau cát đúng chỗ.', 'Mèo', 'Mèo mướp ta', 'Khoảng 3 tháng tuổi', 'female', 'Đã tẩy giun và nhỏ gáy trị ve rận, sức khỏe tốt', 'Cam kết nuôi trong nhà, không thả rông, tiêm phòng định kỳ và triệt sản khi đến tuổi', '0923456789', 'available'),
(2, 3, NULL, 'Cần tìm mái ấm mới cho cún lai nhật dễ thương', 'Do chủ cũ chuyển công tác đi nước ngoài gấp không thể mang theo. Cún rất ngoan, không sủa bậy.', 'Chó', 'Chó lai Nhật', 'Khoảng 1 tuổi', 'male', 'Đã tiêm phòng 2 mũi và tẩy giun đầy đủ', 'Ưu tiên gia đình có không gian, có tình yêu thương động vật và kinh tế ổn định', '0912345678', 'available'),
(3, 5, NULL, 'Cho nhận nuôi 2 bé mèo con bị bỏ rơi', 'Hai bé mèo đen mun đáng yêu, ăn hạt ngâm nước ấm và uống sữa tươi không lactose tốt.', 'Mèo', 'Mèo lai', '1.5 tháng tuổi', 'unknown', 'Khỏe mạnh, lanh lợi, không bị nấm', 'Nhận cả 2 bé cùng nhau để có bạn chơi cùng', '0934567890', 'pending'),
(4, 4, NULL, 'Tìm chủ mới cho bé Poodle đực màu trắng', 'Bé bị chủ cũ bỏ rơi ở trạm thú y do chân khập khiễng nhẹ, nay đã hồi phục bình thường.', 'Chó', 'Poodle', '2 tuổi', 'male', 'Đã triệt sản và tiêm phòng dại', 'Yêu cầu không xích nhốt, cho bé ngủ trong nhà', '0923456789', 'adopted'),
(5, 5, NULL, 'Cần tìm chủ cho cún cỏ vàng thông minh', 'Cún biết nghe lệnh ngồi, bắt tay, giữ nhà rất giỏi.', 'Chó', 'Chó cỏ Việt Nam', '8 tháng tuổi', 'female', 'Sức đề kháng rất tốt, ăn uống dễ', 'Yêu thương và không bán lại', '0934567890', 'available');

-- 16. BẢNG adoption_requests (5 bản ghi)
INSERT INTO `adoption_requests` (`id`, `adoption_post_id`, `requester_id`, `message`, `living_conditions`, `experience`, `contact_phone`, `status`, `admin_note`) VALUES
(1, 1, 3, 'Em muốn nhận nuôi bé mèo mướp, nhà em chung cư có rào chắn an toàn và đã có sẵn đồ chơi cho mèo.', 'Chung cư 80m2 có lưới an toàn ban công', 'Đang nuôi 1 bé mèo ALN 2 năm', '0912345678', 'approved', 'Người nhận nuôi có điều kiện rất tốt, đã phỏng vấn qua video call'),
(2, 1, 5, 'Mình xin đăng ký nhận nuôi bé nếu bạn trên chưa nhận nhé.', 'Nhà riêng mặt đất 60m2', 'Đã từng nuôi mèo ta 5 năm', '0934567890', 'rejected', 'Đã duyệt cho người gửi đơn đầu tiên'),
(3, 2, 4, 'Em rất thích giống cún lai nhật này và muốn mang bé về bầu bạn cùng bé Lu Lu ở nhà.', 'Nhà phố có sân vườn nhỏ', 'Có kinh nghiệm chăm sóc chó lớn', '0923456789', 'pending', 'Đang chờ hẹn gặp trực tiếp làm quen bé cún'),
(4, 3, 3, 'Mình muốn nhận cả 2 bé mèo con về nuôi chung cùng lúc.', 'Căn hộ chung cư cao cấp', 'Đã chuẩn bị sẵn sữa KMR và chuồng ấm', '0912345678', 'pending', 'Đang xem xét điều kiện'),
(5, 4, 5, 'Gia đình em rất thương các bé khuyết tật, mong muốn nhận nuôi bé Poodle này.', 'Nhà riêng có sân gạch', 'Rất yêu quý chó nhỏ', '0934567890', 'approved', 'Đã hoàn tất thủ tục bàn giao thú cưng');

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
(3, 3, 'health_reminder', 'Lịch nhắc sức khỏe', 'Hôm nay đến lịch tiêm phòng định kỳ cho bé Bơ.', '{"pet_id": 1, "reminder_id": 1}', NULL, '2024-03-10 08:00:00'),
(4, 4, 'adoption_request', 'Yêu cầu nhận nuôi mới', 'Bạn nhận được 1 yêu cầu nhận nuôi từ Nguyễn Hoàng Long.', '{"adoption_post_id": 1, "request_id": 1}', NOW(), '2024-03-01 09:02:00'),
(5, 6, 'store_approved', 'Cửa hàng đã được duyệt', 'Cửa hàng Paws & Claws Pet Spa của bạn đã được quản trị viên duyệt thành công.', '{"store_id": 1}', NOW(), '2024-03-01 14:00:00'),
(6, 7, 'store_approved', 'Cửa hàng đã được duyệt', 'Cửa hàng PetCare Veterinary Hospital của bạn đã được quản trị viên duyệt thành công.', '{"store_id": 2}', NOW(), '2024-03-01 14:30:00'),
(7, 3, 'lost_pet_alert', 'Tin báo thú cưng thất lạc gần bạn', 'Có thú cưng thất lạc vừa được báo cách bạn 500m tại Bình Thạnh.', '{"report_id": 1}', NULL, '2024-03-10 17:35:00');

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

-- 23. BẢNG pet_stores (6 bản ghi)
INSERT INTO `pet_stores` (`id`, `owner_id`, `category_id`, `name`, `description`, `phone`, `email`, `website`, `address`, `province_code`, `district_code`, `ward_code`, `latitude`, `longitude`, `opening_hours`, `status`, `approved_by`, `approved_at`) VALUES
(1, 6, 3, 'Paws & Claws Pet Spa & Grooming', 'Dịch vụ spa làm đẹp thú cưng chuẩn quốc tế, trang thiết bị máy sấy bồn tắm thủy lực hiện đại.', '0945678901', 'contact@pawsclaws.vn', 'https://pawsclaws.vn', '250 Nguyễn Trãi, Phường 3, Quận 5, TP.HCM', '79', '774', '27289', 10.75548000, 106.67891000, '08:30 - 20:30', 'approved', 1, '2024-03-01 14:00:00'),
(2, 7, 1, 'PetCare Veterinary Hospital Thảo Điền', 'Bệnh viện thú y trang bị máy X-quang kỹ thuật số, siêu âm Doppler màu, xét nghiệm máu sinh hóa tự động.', '0956789012', 'info@petcare.vn', 'https://petcare.vn', '15 Thảo Điền, Phường Thảo Điền, TP. Thủ Đức, TP.HCM', '79', '769', '26740', 10.80415000, 106.73528000, '24/7 (Cấp cứu cả đêm)', 'approved', 1, '2024-03-01 14:30:00'),
(3, 6, 2, 'Pet City - Siêu thị thú cưng cao cấp', 'Chuyên cung cấp thức ăn chính hãng nhập khẩu từ Pháp, Mỹ, Hàn Quốc và phụ kiện cao cấp cho boss.', '0945678999', 'support@petcity.vn', 'https://petcity.vn', '174 Cộng Hòa, Phường 12, Quận Tân Bình, TP.HCM', '79', '766', '26947', 10.80164000, 106.65089000, '08:00 - 22:00', 'approved', 1, '2024-03-02 09:00:00'),
(4, 7, 4, 'Saigon Luxury Pet Hotel & Resort', 'Khách sạn thú cưng có phòng máy lạnh riêng biệt, camera theo dõi 24/24 cho chủ xem từ xa trên điện thoại.', '0956789888', 'hotel@saigonpet.vn', 'https://saigonpethotel.vn', '88 Đường số 7, KDC Trung Sơn, Bình Hưng, Bình Chánh, TP.HCM', '79', '785', '27670', 10.74230000, 106.68540000, '07:30 - 21:00', 'approved', 1, '2024-03-02 10:00:00'),
(5, 6, 1, 'Hà Nội Vet Care Clinic', 'Phòng khám thú y uy tín tại Hà Nội do đội ngũ thạc sĩ, bác sĩ nhiều năm kinh nghiệm phụ trách.', '0967890123', 'clinic@vetcare.vn', 'https://vetcare.vn', '88 Xã Đàn, Phường Phương Liên, Quận Đống Đa, Hà Nội', '01', '006', '01900', 21.01358000, 105.83944000, '08:00 - 21:00', 'approved', 2, '2024-03-03 11:30:00'),
(6, 7, 3, 'Happy Paws Grooming & Pet Coffee', 'Không gian tích hợp quán cà phê thú cưng và khu vực spa tắm sấy, tạo kiểu chuyên nghiệp.', '0988776655', 'happypaws@gmail.com', 'https://happypaws.vn', '125 Cầu Giấy, Phường Quan Hoa, Quận Cầu Giấy, Hà Nội', '01', '005', '01700', 21.03340000, 105.79810000, '08:30 - 21:30', 'pending', NULL, NULL);

-- 24. BẢNG pet_store_images (10 bản ghi)
INSERT INTO `pet_store_images` (`id`, `pet_store_id`, `image_url`, `caption`, `sort_order`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7', 'Mặt tiền sang trọng của Paws & Claws', 1),
(2, 1, 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee', 'Khu vực bồn tắm thủy lực massage', 2),
(3, 2, 'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def', 'Phòng khám đa khoa và trang thiết bị hiện đại', 1),
(4, 2, 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf', 'Khu phòng mổ vô trùng', 2),
(5, 3, 'https://images.unsplash.com/photo-1583511655826-05700d52f4d9', 'Kệ trưng bày thức ăn và phụ kiện', 1),
(6, 4, 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55', 'Phòng nghỉ khách sạn có đệm êm ái', 1),
(7, 4, 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1', 'Khu vui chơi vận động trong nhà', 2),
(8, 5, 'https://images.unsplash.com/photo-1576201836106-db1758fd1c97', 'Phòng siêu âm và xét nghiệm Vet Care Hà Nội', 1),
(9, 6, 'https://images.unsplash.com/photo-1535294435445-d7249524ef2e', 'Khuôn viên cà phê thú cưng Happy Paws', 1),
(10, 6, 'https://images.unsplash.com/photo-1548767797-d8c844163c4c', 'Góc cắt tỉa tạo kiểu lông nghệ thuật', 2);

-- 25. BẢNG pet_store_services (12 bản ghi)
INSERT INTO `pet_store_services` (`id`, `pet_store_id`, `service_name`, `description`, `price_from`, `price_to`, `status`) VALUES
(1, 1, 'Tắm sấy và vệ sinh trọn gói cho cún', 'Gồm tắm khử mùi, sấy tơi lông, vắt tuyến hôi, vệ sinh tai và cắt mài móng', 150000.00, 350000.00, 'active'),
(2, 1, 'Cắt tỉa tạo kiểu lông thời trang', 'Tạo kiểu theo yêu cầu (kiểu gấu bông Teddy, kiểu sư tử, nhuộm tai móng)', 250000.00, 600000.00, 'active'),
(3, 2, 'Khám tổng quát và tư vấn dinh dưỡng', 'Bác sĩ kiểm tra tai, mắt, họng, tim phổi và cân nặng', 100000.00, 200000.00, 'active'),
(4, 2, 'Tiêm Vaccine 7 bệnh cho chó (Mỹ)', 'Sử dụng vaccine Vanguard Plus chính hãng có sổ theo dõi', 200000.00, 250000.00, 'active'),
(5, 2, 'Cấp cứu và điều trị nội trú 24/7', 'Hệ thống lồng oxy và truyền dịch kiểm soát tự động', 300000.00, 1000000.00, 'active'),
(6, 3, 'Bán thức ăn hạt Royal Canin các dòng', 'Hạt cho chó mèo các lứa tuổi từ nhỏ đến trưởng thành', 120000.00, 950000.00, 'active'),
(7, 3, 'Phụ kiện chuồng, dây dắt, balo phi hành gia', 'Balo vận chuyển và đệm nằm cao cấp', 80000.00, 650000.00, 'active'),
(8, 4, 'Khách sạn phòng Deluxe cho chó mèo', 'Phòng điều hòa 24/24, phục vụ 3 bữa/ngày, camera xem trực tuyến', 200000.00, 450000.00, 'active'),
(9, 4, 'Khách sạn phòng VIP Penthouse thú cưng', 'Phòng rộng 4m2 có sân chơi riêng và menu thịt tươi tự chọn', 400000.00, 800000.00, 'active'),
(10, 5, 'Khám và xét nghiệm máu sinh hóa', 'Bộ chỉ số gan, thận, đường huyết nhanh chóng trong 15 phút', 250000.00, 500000.00, 'active'),
(11, 5, 'Phẫu thuật triệt sản chó mèo an toàn', 'Gây mê bay khí dung an toàn cho tim mạch, mau tỉnh', 500000.00, 1500000.00, 'active'),
(12, 6, 'Gói Spa tắm dưỡng lông thảo mộc cho mèo', 'Dùng dầu tắm dịu nhẹ organic chuyên dụng phục hồi lông xơ rối', 180000.00, 320000.00, 'active');

-- 26. BẢNG pet_store_reviews (8 bản ghi)
INSERT INTO `pet_store_reviews` (`id`, `pet_store_id`, `user_id`, `rating`, `content`, `status`, `created_at`) VALUES
(1, 1, 3, 5, 'Nhân viên spa Paws & Claws rất kiên nhẫn và nhẹ nhàng với bé Poodle nhà mình. Cắt quả đầu tròn xoe ai nhìn cũng khen!', 'active', '2024-03-02 11:00:00'),
(2, 1, 4, 5, 'Spa sạch sẽ, thơm tho, không bị mùi hôi như một số tiệm khác. Giá cả hợp lý so với dịch vụ.', 'active', '2024-03-03 15:30:00'),
(3, 2, 4, 5, 'Bệnh viện PetCare cấp cứu bé Lu Lu đêm khuya rất kịp thời và tận tâm. Bác sĩ chuyên môn cao, cảm ơn bệnh viện nhiều!', 'active', '2024-03-04 09:20:00'),
(4, 2, 3, 4, 'Cơ sở vật chất tốt, máy móc hiện đại, chỉ có điểm trừ là vào giờ cao điểm phải chờ hơi lâu một chút.', 'active', '2024-03-05 16:40:00'),
(5, 3, 5, 5, 'Đồ ở Pet City rất phong phú, mình mua được đầy đủ đồ dùng từ cát vệ sinh đến pate cho mèo.', 'active', '2024-03-06 14:10:00'),
(6, 4, 3, 5, 'Dịp tết vừa rồi mình gửi 2 bé ở khách sạn Saigon Pet, có camera theo dõi cả ngày rất an tâm công tác xa.', 'active', '2024-03-07 10:00:00'),
(7, 5, 5, 5, 'Bác sĩ Trọng tại Vet Care Hà Nội khám cực kỳ cẩn thận và dặn dò chu đáo, phòng khám sạch đẹp.', 'active', '2024-03-08 17:15:00'),
(8, 4, 4, 4, 'Phòng máy lạnh sạch sẽ, các bạn nhân viên dắt cún đi dạo đều đặn mỗi chiều.', 'active', '2024-03-09 11:30:00');

SET FOREIGN_KEY_CHECKS = 1;
