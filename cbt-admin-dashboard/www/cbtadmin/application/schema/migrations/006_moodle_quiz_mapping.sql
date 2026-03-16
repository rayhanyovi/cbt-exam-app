ALTER TABLE exam_sessions
    ADD COLUMN IF NOT EXISTS moodle_quiz_id BIGINT UNSIGNED NULL AFTER moodle_course_id,
    ADD COLUMN IF NOT EXISTS moodle_course_shortname VARCHAR(120) NULL AFTER moodle_quiz_id,
    ADD COLUMN IF NOT EXISTS moodle_course_fullname VARCHAR(255) NULL AFTER moodle_course_shortname,
    ADD COLUMN IF NOT EXISTS moodle_quiz_name VARCHAR(255) NULL AFTER moodle_course_fullname;

ALTER TABLE exam_sessions
    ADD INDEX idx_exam_sessions_moodle_quiz_id (moodle_quiz_id);
