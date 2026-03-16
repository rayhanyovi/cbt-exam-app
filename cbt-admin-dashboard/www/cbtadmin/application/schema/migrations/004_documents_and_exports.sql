ALTER TABLE rooms
    ADD COLUMN IF NOT EXISTS proctor_login_code VARCHAR(60) NULL AFTER proctor_name,
    ADD COLUMN IF NOT EXISTS proctor_passcode VARCHAR(60) NULL AFTER proctor_login_code;

UPDATE rooms
SET
    proctor_login_code = CASE
        WHEN proctor_login_code IS NULL OR proctor_login_code = '' THEN UPPER(code)
        ELSE proctor_login_code
    END,
    proctor_passcode = CASE
        WHEN proctor_passcode IS NULL OR proctor_passcode = '' THEN CONCAT(UPPER(LEFT(REPLACE(code, ' ', ''), 4)), LPAD(id, 3, '0'))
        ELSE proctor_passcode
    END;

ALTER TABLE participants
    ADD COLUMN IF NOT EXISTS class_group VARCHAR(80) NULL AFTER school_origin,
    ADD COLUMN IF NOT EXISTS session_group VARCHAR(80) NULL AFTER class_group,
    ADD COLUMN IF NOT EXISTS seat_number VARCHAR(30) NULL AFTER session_group,
    ADD COLUMN IF NOT EXISTS moodle_username VARCHAR(120) NULL AFTER seat_number,
    ADD COLUMN IF NOT EXISTS initial_password VARCHAR(120) NULL AFTER moodle_username;

UPDATE participants
SET
    moodle_username = CASE
        WHEN moodle_username IS NULL OR moodle_username = '' THEN LOWER(REPLACE(registration_number, ' ', ''))
        ELSE moodle_username
    END,
    initial_password = CASE
        WHEN initial_password IS NULL OR initial_password = '' THEN CONCAT('CBT', RIGHT(REPLACE(registration_number, ' ', ''), 4))
        ELSE initial_password
    END;
