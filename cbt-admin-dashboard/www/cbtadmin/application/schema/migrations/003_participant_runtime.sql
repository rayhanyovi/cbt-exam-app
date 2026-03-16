CREATE TABLE IF NOT EXISTS participant_runtime_statuses (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    participant_id BIGINT UNSIGNED NOT NULL,
    room_id BIGINT UNSIGNED NULL,
    exam_session_id BIGINT UNSIGNED NULL,
    login_state ENUM('not_started', 'logged_in', 'in_progress', 'submitted', 'reset_pending', 'logged_out') NOT NULL DEFAULT 'not_started',
    is_blocked TINYINT(1) NOT NULL DEFAULT 0,
    device_label VARCHAR(120) NULL,
    ip_address VARCHAR(45) NULL,
    last_seen_at DATETIME NULL,
    started_at DATETIME NULL,
    submitted_at DATETIME NULL,
    reset_count INT UNSIGNED NOT NULL DEFAULT 0,
    last_reset_at DATETIME NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_participant_runtime_statuses_participant (participant_id),
    INDEX idx_participant_runtime_statuses_room_id (room_id),
    INDEX idx_participant_runtime_statuses_exam_session_id (exam_session_id),
    INDEX idx_participant_runtime_statuses_login_state (login_state),
    CONSTRAINT fk_participant_runtime_statuses_participant
        FOREIGN KEY (participant_id) REFERENCES participants (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_participant_runtime_statuses_room
        FOREIGN KEY (room_id) REFERENCES rooms (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT fk_participant_runtime_statuses_exam_session
        FOREIGN KEY (exam_session_id) REFERENCES exam_sessions (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS participant_runtime_events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    participant_id BIGINT UNSIGNED NOT NULL,
    admin_user_id BIGINT UNSIGNED NULL,
    event_type VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_participant_runtime_events_participant_id (participant_id),
    INDEX idx_participant_runtime_events_created_at (created_at),
    CONSTRAINT fk_participant_runtime_events_participant
        FOREIGN KEY (participant_id) REFERENCES participants (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_participant_runtime_events_admin_user
        FOREIGN KEY (admin_user_id) REFERENCES admin_users (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO participant_runtime_statuses (
    participant_id,
    room_id,
    exam_session_id,
    login_state,
    is_blocked,
    created_at,
    updated_at
)
SELECT
    participants.id,
    participants.room_id,
    participants.exam_session_id,
    CASE
        WHEN participants.status = 'submitted' THEN 'submitted'
        WHEN participants.status = 'in-room' THEN 'in_progress'
        ELSE 'not_started'
    END AS login_state,
    0,
    NOW(),
    NOW()
FROM participants
LEFT JOIN participant_runtime_statuses
    ON participant_runtime_statuses.participant_id = participants.id
WHERE participant_runtime_statuses.id IS NULL;
