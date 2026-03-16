CREATE TABLE IF NOT EXISTS participant_result_snapshots (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    participant_id BIGINT UNSIGNED NOT NULL,
    room_id BIGINT UNSIGNED NULL,
    exam_session_id BIGINT UNSIGNED NULL,
    subject_label VARCHAR(150) NULL,
    result_source ENUM('manual', 'runtime_seed', 'moodle_sync') NOT NULL DEFAULT 'manual',
    attempt_status ENUM('not_started', 'in_progress', 'submitted', 'graded', 'absent') NOT NULL DEFAULT 'not_started',
    correct_answers INT UNSIGNED NOT NULL DEFAULT 0,
    wrong_answers INT UNSIGNED NOT NULL DEFAULT 0,
    unanswered_answers INT UNSIGNED NOT NULL DEFAULT 0,
    score_raw DECIMAL(6,2) NULL,
    score_final DECIMAL(6,2) NULL,
    grade_label VARCHAR(20) NULL,
    passed_flag TINYINT(1) NOT NULL DEFAULT 0,
    started_at DATETIME NULL,
    finished_at DATETIME NULL,
    published_at DATETIME NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_participant_result_participant_session (participant_id, exam_session_id),
    INDEX idx_participant_result_room_id (room_id),
    INDEX idx_participant_result_exam_session_id (exam_session_id),
    INDEX idx_participant_result_attempt_status (attempt_status),
    CONSTRAINT fk_participant_result_participant
        FOREIGN KEY (participant_id) REFERENCES participants (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_participant_result_room
        FOREIGN KEY (room_id) REFERENCES rooms (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT fk_participant_result_exam_session
        FOREIGN KEY (exam_session_id) REFERENCES exam_sessions (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO participant_result_snapshots (
    participant_id,
    room_id,
    exam_session_id,
    subject_label,
    result_source,
    attempt_status,
    started_at,
    finished_at,
    notes,
    created_at,
    updated_at
)
SELECT
    participants.id,
    participants.room_id,
    participants.exam_session_id,
    COALESCE(exam_sessions.title, CONCAT('Sesi ', participants.exam_session_id)),
    'runtime_seed',
    CASE
        WHEN participant_runtime_statuses.login_state = 'submitted' OR participants.status = 'submitted' THEN 'submitted'
        WHEN participant_runtime_statuses.login_state IN ('logged_in', 'in_progress') OR participants.status = 'in-room' THEN 'in_progress'
        ELSE 'not_started'
    END AS attempt_status,
    participant_runtime_statuses.started_at,
    participant_runtime_statuses.submitted_at,
    participant_runtime_statuses.notes,
    NOW(),
    NOW()
FROM participants
LEFT JOIN exam_sessions
    ON exam_sessions.id = participants.exam_session_id
LEFT JOIN participant_runtime_statuses
    ON participant_runtime_statuses.participant_id = participants.id
LEFT JOIN participant_result_snapshots AS existing_results
    ON existing_results.participant_id = participants.id
    AND existing_results.exam_session_id <=> participants.exam_session_id
WHERE existing_results.id IS NULL
  AND participants.exam_session_id IS NOT NULL;

UPDATE participant_result_snapshots
INNER JOIN participants
    ON participants.id = participant_result_snapshots.participant_id
LEFT JOIN exam_sessions
    ON exam_sessions.id = participants.exam_session_id
SET
    participant_result_snapshots.room_id = participants.room_id,
    participant_result_snapshots.exam_session_id = participants.exam_session_id,
    participant_result_snapshots.subject_label = COALESCE(exam_sessions.title, participant_result_snapshots.subject_label),
    participant_result_snapshots.updated_at = NOW()
WHERE participants.exam_session_id IS NOT NULL
  AND (
      participant_result_snapshots.exam_session_id IS NULL
      OR participant_result_snapshots.exam_session_id = participants.exam_session_id
  );
