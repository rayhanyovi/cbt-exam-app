INSERT INTO exam_activities (
    code,
    title,
    description,
    academic_year,
    starts_on,
    ends_on,
    status,
    notes,
    created_at,
    updated_at
)
VALUES (
    'DEMO-CBT-2026',
    'Demo Ujian CBT 2026',
    'Data demo operasional untuk simulasi dashboard baru.',
    '2025/2026',
    '2026-04-01',
    '2026-04-05',
    'active',
    'Seed demo untuk pengujian modul operasional.',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    academic_year = VALUES(academic_year),
    starts_on = VALUES(starts_on),
    ends_on = VALUES(ends_on),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO rooms (
    code,
    name,
    location,
    capacity,
    proctor_name,
    proctor_login_code,
    proctor_passcode,
    notes,
    created_at,
    updated_at
)
VALUES
    (
        'LAB-1',
        'Laboratorium CBT 1',
        'Gedung A Lantai 2',
        30,
        'Proktor Lab 1',
        'LAB1PROCTOR',
        'LAB1001',
        'Seed demo ruang utama.',
        NOW(),
        NOW()
    ),
    (
        'LAB-2',
        'Laboratorium CBT 2',
        'Gedung B Lantai 1',
        24,
        'Proktor Lab 2',
        'LAB2PROCTOR',
        'LAB2002',
        'Seed demo ruang cadangan.',
        NOW(),
        NOW()
    )
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    location = VALUES(location),
    capacity = VALUES(capacity),
    proctor_name = VALUES(proctor_name),
    proctor_login_code = VALUES(proctor_login_code),
    proctor_passcode = VALUES(proctor_passcode),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO exam_sessions (
    code,
    title,
    description,
    exam_date,
    start_time,
    end_time,
    status,
    room_id,
    moodle_course_id,
    created_at,
    updated_at
)
SELECT
    'DEMO-S1-LAB1',
    'Sesi 1 Pagi - Lab 1',
    'Sesi demo pagi untuk ruang Lab 1.',
    '2026-04-01',
    '07:30:00',
    '09:30:00',
    'active',
    rooms.id,
    NULL,
    NOW(),
    NOW()
FROM rooms
WHERE rooms.code = 'LAB-1'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    exam_date = VALUES(exam_date),
    start_time = VALUES(start_time),
    end_time = VALUES(end_time),
    status = VALUES(status),
    room_id = VALUES(room_id),
    updated_at = VALUES(updated_at);

INSERT INTO exam_sessions (
    code,
    title,
    description,
    exam_date,
    start_time,
    end_time,
    status,
    room_id,
    moodle_course_id,
    created_at,
    updated_at
)
SELECT
    'DEMO-S2-LAB2',
    'Sesi 2 Siang - Lab 2',
    'Sesi demo siang untuk ruang Lab 2.',
    '2026-04-01',
    '10:00:00',
    '12:00:00',
    'scheduled',
    rooms.id,
    NULL,
    NOW(),
    NOW()
FROM rooms
WHERE rooms.code = 'LAB-2'
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    exam_date = VALUES(exam_date),
    start_time = VALUES(start_time),
    end_time = VALUES(end_time),
    status = VALUES(status),
    room_id = VALUES(room_id),
    updated_at = VALUES(updated_at);

INSERT INTO admin_users (
    full_name,
    username,
    email,
    password_hash,
    role,
    room_id,
    is_active,
    created_at,
    updated_at
)
SELECT
    'Proktor Lab 1',
    'proktor.lab1',
    'proktor.lab1@cbt.local',
    '$2y$10$9DKh8rZObnnSkGLWa3GB1OZMa9stV/a2WKUPLa9y9Y7zzXEnsTh9e',
    'proctor',
    rooms.id,
    1,
    NOW(),
    NOW()
FROM rooms
WHERE rooms.code = 'LAB-1'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    room_id = VALUES(room_id),
    is_active = VALUES(is_active),
    updated_at = VALUES(updated_at);

INSERT INTO admin_users (
    full_name,
    username,
    email,
    password_hash,
    role,
    room_id,
    is_active,
    created_at,
    updated_at
)
SELECT
    'Proktor Lab 2',
    'proktor.lab2',
    'proktor.lab2@cbt.local',
    '$2y$10$9DKh8rZObnnSkGLWa3GB1OZMa9stV/a2WKUPLa9y9Y7zzXEnsTh9e',
    'proctor',
    rooms.id,
    1,
    NOW(),
    NOW()
FROM rooms
WHERE rooms.code = 'LAB-2'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    password_hash = VALUES(password_hash),
    role = VALUES(role),
    room_id = VALUES(room_id),
    is_active = VALUES(is_active),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO001',
    'Andi Setiawan',
    'demo001@cbt.local',
    'M',
    'SMA Demo Nusantara',
    'XII IPA 1',
    'Pagi',
    '01',
    'demo001',
    'CBT0001',
    rooms.id,
    exam_sessions.id,
    'verified',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S1-LAB1'
WHERE rooms.code = 'LAB-1'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO002',
    'Bunga Maharani',
    'demo002@cbt.local',
    'F',
    'SMA Demo Nusantara',
    'XII IPA 1',
    'Pagi',
    '02',
    'demo002',
    'CBT0002',
    rooms.id,
    exam_sessions.id,
    'in-room',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S1-LAB1'
WHERE rooms.code = 'LAB-1'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO003',
    'Citra Lestari',
    'demo003@cbt.local',
    'F',
    'SMA Demo Nusantara',
    'XII IPA 2',
    'Pagi',
    '03',
    'demo003',
    'CBT0003',
    rooms.id,
    exam_sessions.id,
    'submitted',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S1-LAB1'
WHERE rooms.code = 'LAB-1'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO004',
    'Dimas Prabowo',
    'demo004@cbt.local',
    'M',
    'SMK Demo Karya',
    'XII TKJ 1',
    'Siang',
    '01',
    'demo004',
    'CBT0004',
    rooms.id,
    exam_sessions.id,
    'registered',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S2-LAB2'
WHERE rooms.code = 'LAB-2'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO005',
    'Eka Permata',
    'demo005@cbt.local',
    'F',
    'SMK Demo Karya',
    'XII TKJ 1',
    'Siang',
    '02',
    'demo005',
    'CBT0005',
    rooms.id,
    exam_sessions.id,
    'verified',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S2-LAB2'
WHERE rooms.code = 'LAB-2'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participants (
    registration_number,
    full_name,
    email,
    gender,
    school_origin,
    class_group,
    session_group,
    seat_number,
    moodle_username,
    initial_password,
    room_id,
    exam_session_id,
    status,
    notes,
    created_at,
    updated_at
)
SELECT
    'DEMO006',
    'Farhan Nugraha',
    'demo006@cbt.local',
    'M',
    'SMK Demo Karya',
    'XII TKJ 2',
    'Siang',
    '03',
    'demo006',
    'CBT0006',
    rooms.id,
    exam_sessions.id,
    'verified',
    'Demo seed participant.',
    NOW(),
    NOW()
FROM rooms
JOIN exam_sessions ON exam_sessions.code = 'DEMO-S2-LAB2'
WHERE rooms.code = 'LAB-2'
ON DUPLICATE KEY UPDATE
    full_name = VALUES(full_name),
    email = VALUES(email),
    gender = VALUES(gender),
    school_origin = VALUES(school_origin),
    class_group = VALUES(class_group),
    session_group = VALUES(session_group),
    seat_number = VALUES(seat_number),
    moodle_username = VALUES(moodle_username),
    initial_password = VALUES(initial_password),
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    status = VALUES(status),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO participant_runtime_statuses (
    participant_id,
    room_id,
    exam_session_id,
    login_state,
    is_blocked,
    last_seen_at,
    started_at,
    submitted_at,
    reset_count,
    last_reset_at,
    notes,
    created_at,
    updated_at
)
SELECT
    participants.id,
    participants.room_id,
    participants.exam_session_id,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 'logged_in'
        WHEN 'DEMO002' THEN 'in_progress'
        WHEN 'DEMO003' THEN 'submitted'
        WHEN 'DEMO004' THEN 'not_started'
        WHEN 'DEMO005' THEN 'reset_pending'
        WHEN 'DEMO006' THEN 'logged_out'
        ELSE 'not_started'
    END,
    CASE
        WHEN participants.registration_number = 'DEMO005' THEN 1
        ELSE 0
    END,
    NOW(),
    CASE
        WHEN participants.registration_number IN ('DEMO001', 'DEMO002', 'DEMO003') THEN NOW()
        ELSE NULL
    END,
    CASE
        WHEN participants.registration_number = 'DEMO003' THEN NOW()
        ELSE NULL
    END,
    CASE
        WHEN participants.registration_number = 'DEMO005' THEN 1
        ELSE 0
    END,
    CASE
        WHEN participants.registration_number = 'DEMO005' THEN NOW()
        ELSE NULL
    END,
    'Demo seed runtime.',
    NOW(),
    NOW()
FROM participants
WHERE participants.registration_number IN ('DEMO001', 'DEMO002', 'DEMO003', 'DEMO004', 'DEMO005', 'DEMO006')
ON DUPLICATE KEY UPDATE
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    login_state = VALUES(login_state),
    is_blocked = VALUES(is_blocked),
    last_seen_at = VALUES(last_seen_at),
    started_at = VALUES(started_at),
    submitted_at = VALUES(submitted_at),
    reset_count = VALUES(reset_count),
    last_reset_at = VALUES(last_reset_at),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

DELETE FROM participant_runtime_events
WHERE description LIKE 'Demo seed:%';

INSERT INTO participant_runtime_events (
    participant_id,
    admin_user_id,
    event_type,
    description,
    created_at
)
SELECT
    participants.id,
    NULL,
    'seed.runtime',
    CONCAT('Demo seed: status runtime awal untuk ', participants.registration_number, '.'),
    NOW()
FROM participants
WHERE participants.registration_number IN ('DEMO001', 'DEMO002', 'DEMO003', 'DEMO004', 'DEMO005', 'DEMO006');

INSERT INTO participant_result_snapshots (
    participant_id,
    room_id,
    exam_session_id,
    subject_label,
    result_source,
    attempt_status,
    correct_answers,
    wrong_answers,
    unanswered_answers,
    score_raw,
    score_final,
    grade_label,
    passed_flag,
    started_at,
    finished_at,
    published_at,
    notes,
    created_at,
    updated_at
)
SELECT
    participants.id,
    participants.room_id,
    participants.exam_session_id,
    exam_sessions.title,
    'manual',
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 'graded'
        WHEN 'DEMO002' THEN 'submitted'
        WHEN 'DEMO003' THEN 'graded'
        WHEN 'DEMO004' THEN 'not_started'
        WHEN 'DEMO005' THEN 'absent'
        WHEN 'DEMO006' THEN 'submitted'
        ELSE 'not_started'
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 38
        WHEN 'DEMO002' THEN 30
        WHEN 'DEMO003' THEN 35
        WHEN 'DEMO006' THEN 24
        ELSE 0
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 2
        WHEN 'DEMO002' THEN 8
        WHEN 'DEMO003' THEN 5
        WHEN 'DEMO006' THEN 10
        ELSE 0
    END,
    CASE participants.registration_number
        WHEN 'DEMO002' THEN 2
        WHEN 'DEMO006' THEN 6
        ELSE 0
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 95.00
        WHEN 'DEMO002' THEN 75.00
        WHEN 'DEMO003' THEN 87.50
        WHEN 'DEMO006' THEN 60.00
        ELSE NULL
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 95.00
        WHEN 'DEMO002' THEN 78.00
        WHEN 'DEMO003' THEN 88.00
        WHEN 'DEMO006' THEN 62.00
        ELSE NULL
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 'A'
        WHEN 'DEMO002' THEN 'C'
        WHEN 'DEMO003' THEN 'B'
        WHEN 'DEMO006' THEN 'D'
        ELSE NULL
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 1
        WHEN 'DEMO002' THEN 1
        WHEN 'DEMO003' THEN 1
        ELSE 0
    END,
    participant_runtime_statuses.started_at,
    CASE
        WHEN participants.registration_number IN ('DEMO001', 'DEMO002', 'DEMO003', 'DEMO006') THEN NOW()
        ELSE NULL
    END,
    CASE
        WHEN participants.registration_number IN ('DEMO001', 'DEMO003') THEN NOW()
        ELSE NULL
    END,
    CASE participants.registration_number
        WHEN 'DEMO001' THEN 'Demo seed: hasil final PAS Matematika.'
        WHEN 'DEMO002' THEN 'Demo seed: nilai masih menunggu verifikasi akhir.'
        WHEN 'DEMO003' THEN 'Demo seed: hasil stabil dan siap export.'
        WHEN 'DEMO004' THEN 'Demo seed: peserta belum mulai ujian.'
        WHEN 'DEMO005' THEN 'Demo seed: peserta tidak hadir.'
        WHEN 'DEMO006' THEN 'Demo seed: nilai perlu review pengawas.'
        ELSE 'Demo seed.'
    END,
    NOW(),
    NOW()
FROM participants
JOIN exam_sessions
    ON exam_sessions.id = participants.exam_session_id
LEFT JOIN participant_runtime_statuses
    ON participant_runtime_statuses.participant_id = participants.id
WHERE participants.registration_number IN ('DEMO001', 'DEMO002', 'DEMO003', 'DEMO004', 'DEMO005', 'DEMO006')
ON DUPLICATE KEY UPDATE
    room_id = VALUES(room_id),
    exam_session_id = VALUES(exam_session_id),
    subject_label = VALUES(subject_label),
    result_source = VALUES(result_source),
    attempt_status = VALUES(attempt_status),
    correct_answers = VALUES(correct_answers),
    wrong_answers = VALUES(wrong_answers),
    unanswered_answers = VALUES(unanswered_answers),
    score_raw = VALUES(score_raw),
    score_final = VALUES(score_final),
    grade_label = VALUES(grade_label),
    passed_flag = VALUES(passed_flag),
    started_at = VALUES(started_at),
    finished_at = VALUES(finished_at),
    published_at = VALUES(published_at),
    notes = VALUES(notes),
    updated_at = VALUES(updated_at);

INSERT INTO settings (setting_key, setting_value, updated_at)
SELECT 'active_exam_activity_id', CAST(id AS CHAR), NOW()
FROM exam_activities
WHERE code = 'DEMO-CBT-2026'
ON DUPLICATE KEY UPDATE
    setting_value = VALUES(setting_value),
    updated_at = VALUES(updated_at);

INSERT INTO settings (setting_key, setting_value, updated_at)
SELECT 'active_exam_session_id', CAST(id AS CHAR), NOW()
FROM exam_sessions
WHERE code = 'DEMO-S1-LAB1'
ON DUPLICATE KEY UPDATE
    setting_value = VALUES(setting_value),
    updated_at = VALUES(updated_at);

INSERT INTO settings (setting_key, setting_value, updated_at)
VALUES
    ('current_token', 'DEMO26', NOW()),
    ('token_visible', '1', NOW()),
    ('runtime_notes', 'Seed demo aktif untuk pengujian modul operasional.', NOW())
ON DUPLICATE KEY UPDATE
    setting_value = VALUES(setting_value),
    updated_at = VALUES(updated_at);
