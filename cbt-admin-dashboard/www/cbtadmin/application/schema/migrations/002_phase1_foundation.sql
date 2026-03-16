ALTER TABLE admin_users
    MODIFY role ENUM('superadmin', 'operator', 'admin', 'proctor') NOT NULL DEFAULT 'operator';

UPDATE admin_users
SET role = 'admin'
WHERE role = 'operator';

ALTER TABLE admin_users
    ADD COLUMN username VARCHAR(60) NULL AFTER full_name,
    ADD COLUMN room_id BIGINT UNSIGNED NULL AFTER role;

UPDATE admin_users
SET username = CONCAT('user', id)
WHERE username IS NULL OR username = '';

ALTER TABLE admin_users
    MODIFY role ENUM('superadmin', 'admin', 'proctor') NOT NULL DEFAULT 'admin',
    ADD UNIQUE KEY uniq_admin_users_username (username),
    ADD CONSTRAINT fk_admin_users_room
        FOREIGN KEY (room_id) REFERENCES rooms (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS exam_activities (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    academic_year VARCHAR(20) NULL,
    starts_on DATE NULL,
    ends_on DATE NULL,
    status ENUM('draft', 'active', 'archived') NOT NULL DEFAULT 'draft',
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_exam_activities_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
