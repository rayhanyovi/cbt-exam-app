<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot.'/mod/quiz/locallib.php');
require_once($CFG->dirroot.'/course/lib.php');
require_once($CFG->dirroot.'/lib/enrollib.php');

/**
 * Ensure CLI scripts always run with an admin account context.
 *
 * @return stdClass
 */
function local_cbtbridge_admin_user(): stdClass {
    global $USER;

    $admin = get_admin();
    if (!$admin) {
        throw new moodle_exception('Admin user can not be resolved for CBT bridge.');
    }

    $USER = $admin;

    return $admin;
}

/**
 * Output a JSON payload and finish the CLI process.
 *
 * @param array $payload
 * @param int $exitcode
 * @return void
 */
function local_cbtbridge_finish(array $payload, int $exitcode = 0): void {
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT).PHP_EOL;
    exit($exitcode);
}

/**
 * Normalise usernames for case-insensitive lookups.
 *
 * @param string $username
 * @return string
 */
function local_cbtbridge_normalize_username(string $username): string {
    return core_text::strtolower(trim($username));
}

/**
 * Build a non-guessable password that blocks new starts while preserving in-progress attempts.
 *
 * @param int $quizid
 * @param string $token
 * @return string
 */
function local_cbtbridge_locked_password(int $quizid, string $token): string {
    global $CFG;

    $seed = $quizid.'|'.$token.'|'.($CFG->siteidentifier ?? '').'|'.($CFG->passwordsaltmain ?? 'cbtbridge');
    return 'LOCK-'.substr(sha1($seed), 0, 20);
}

/**
 * Calculate the effective password to write to the quiz.
 *
 * @param int $quizid
 * @param string $token
 * @param bool $locked
 * @return string
 */
function local_cbtbridge_effective_password(int $quizid, string $token, bool $locked): string {
    $token = trim($token);
    if ($locked) {
        return local_cbtbridge_locked_password($quizid, $token);
    }

    return $token;
}

/**
 * Persist the original quiz password once so it can be restored when control is released.
 *
 * @param stdClass $quiz
 * @return void
 */
function local_cbtbridge_capture_baseline_password(stdClass $quiz): void {
    $capturedkey = 'quiz_'.$quiz->id.'_baselinecaptured';
    if (get_config('local_cbtbridge', $capturedkey)) {
        return;
    }

    set_config('quiz_'.$quiz->id.'_baselinepassword', (string) ($quiz->password ?? ''), 'local_cbtbridge');
    set_config($capturedkey, 1, 'local_cbtbridge');
}

/**
 * Update the live access controls of a quiz through Moodle code, not raw external SQL.
 *
 * @param int $quizid
 * @param string $token
 * @param bool $locked
 * @return array
 */
function local_cbtbridge_update_quiz_access(int $quizid, string $token = '', bool $locked = false): array {
    global $DB;

    $quiz = $DB->get_record('quiz', array('id' => $quizid), '*', MUST_EXIST);
    local_cbtbridge_capture_baseline_password($quiz);

    $token = trim($token);
    $baseline = (string) (get_config('local_cbtbridge', 'quiz_'.$quizid.'_baselinepassword') ?: '');
    $effectivepassword = $token === '' && !$locked
        ? $baseline
        : local_cbtbridge_effective_password($quizid, $token, $locked);

    $quiz->password = $effectivepassword;
    $quiz->timemodified = time();
    $DB->update_record('quiz', $quiz);

    set_config('quiz_'.$quizid.'_publishedtoken', $token, 'local_cbtbridge');
    set_config('quiz_'.$quizid.'_lockenabled', $locked ? 1 : 0, 'local_cbtbridge');
    set_config('quiz_'.$quizid.'_effectivepassword', $effectivepassword, 'local_cbtbridge');

    quiz_update_events($quiz);
    rebuild_course_cache($quiz->course, true);

    return array(
        'quizid' => (int) $quiz->id,
        'courseid' => (int) $quiz->course,
        'token' => $token,
        'locked' => $locked,
        'effective_password' => $effectivepassword,
        'baseline_password_restored' => $token === '' && !$locked,
    );
}

/**
 * Create or update a course with deterministic identifying data.
 *
 * @param testing_data_generator $generator
 * @param array $record
 * @return stdClass
 */
function local_cbtbridge_ensure_course(testing_data_generator $generator, array $record): stdClass {
    global $DB;

    $existing = $DB->get_record('course', array('shortname' => $record['shortname']));
    if ($existing) {
        $update = (object) array(
            'id' => $existing->id,
            'fullname' => $record['fullname'],
            'summary' => $record['summary'],
        );
        $DB->update_record('course', $update);
        return $DB->get_record('course', array('id' => $existing->id), '*', MUST_EXIST);
    }

    return $generator->create_course($record);
}

/**
 * Create or update a Moodle user used by demo bootstrap.
 *
 * @param testing_data_generator $generator
 * @param array $record
 * @return stdClass
 */
function local_cbtbridge_ensure_user(testing_data_generator $generator, array $record): stdClass {
    global $DB;

    $username = local_cbtbridge_normalize_username($record['username']);
    $existing = $DB->get_record('user', array('username' => $username, 'deleted' => 0));
    if ($existing) {
        $update = (object) array(
            'id' => $existing->id,
            'firstname' => $record['firstname'],
            'lastname' => $record['lastname'],
            'email' => $record['email'],
            'idnumber' => $record['idnumber'],
            'auth' => 'manual',
            'confirmed' => 1,
        );
        if (!empty($record['password'])) {
            $update->password = hash_internal_user_password($record['password']);
        }
        $DB->update_record('user', $update);
        return $DB->get_record('user', array('id' => $existing->id), '*', MUST_EXIST);
    }

    $record['username'] = $username;
    return $generator->create_user($record);
}

/**
 * Ensure a manual enrolment exists for the course and the user is enrolled as student.
 *
 * @param testing_data_generator $generator
 * @param int $courseid
 * @param int $userid
 * @return void
 */
function local_cbtbridge_enrol_student(testing_data_generator $generator, int $courseid, int $userid): void {
    global $DB;

    $roleid = $DB->get_field('role', 'id', array('shortname' => 'student'), MUST_EXIST);
    $generator->enrol_user($userid, $courseid, $roleid, 'manual', 0, 0, ENROL_USER_ACTIVE);
}

/**
 * Ensure a quiz exists inside the supplied course.
 *
 * @param testing_data_generator $generator
 * @param int $courseid
 * @param array $record
 * @return stdClass
 */
function local_cbtbridge_ensure_quiz(testing_data_generator $generator, int $courseid, array $record): stdClass {
    global $DB;

    $existing = $DB->get_record('quiz', array('course' => $courseid, 'name' => $record['name']));
    if ($existing) {
        $update = (object) array(
            'id' => $existing->id,
            'timeopen' => $record['timeopen'],
            'timeclose' => $record['timeclose'],
            'timelimit' => $record['timelimit'],
            'grade' => $record['grade'],
            'preferredbehaviour' => $record['preferredbehaviour'],
            'attempts' => $record['attempts'],
            'password' => $record['quizpassword'],
            'timemodified' => time(),
        );
        $DB->update_record('quiz', $update);
        return $DB->get_record('quiz', array('id' => $existing->id), '*', MUST_EXIST);
    }

    return $generator->create_module('quiz', $record);
}

/**
 * Ensure a few default questions are attached to the quiz.
 *
 * @param testing_data_generator $generator
 * @param int $courseid
 * @param stdClass $quiz
 * @return void
 */
function local_cbtbridge_ensure_quiz_questions(testing_data_generator $generator, int $courseid, stdClass $quiz): void {
    global $DB;

    if ($DB->record_exists('quiz_slots', array('quizid' => $quiz->id))) {
        return;
    }

    $questiongenerator = $generator->get_plugin_generator('core_question');
    $context = context_course::instance($courseid);
    $category = $questiongenerator->create_question_category(array(
        'contextid' => $context->id,
        'name' => 'CBT Bridge Demo Quiz '.$quiz->id,
    ));

    for ($slot = 1; $slot <= 3; $slot++) {
        $question = $questiongenerator->create_question('shortanswer', null, array(
            'category' => $category->id,
            'name' => $quiz->name.' Q'.$slot,
            'questiontext' => '<p>Pertanyaan demo '.$slot.' untuk '.$quiz->name.'.</p>',
        ));
        quiz_add_quiz_question($question->id, $quiz);
    }
}

/**
 * Ensure a deterministic attempt state exists for a user in a quiz.
 *
 * @param mod_quiz_generator $quizgenerator
 * @param stdClass $quiz
 * @param stdClass $user
 * @param string $targetstate
 * @return stdClass|null
 */
function local_cbtbridge_ensure_attempt_state(mod_quiz_generator $quizgenerator, stdClass $quiz, stdClass $user, string $targetstate) {
    global $DB, $USER;

    $USER = $user;
    $attempts = quiz_get_user_attempts($quiz->id, $user->id, 'all', true);
    if (!empty($attempts)) {
        $latest = end($attempts);
        if ($targetstate === 'finished' && $latest->state === quiz_attempt::FINISHED) {
            return $latest;
        }
        if ($targetstate === 'inprogress' && $latest->state === quiz_attempt::IN_PROGRESS) {
            return $latest;
        }
    }

    $attempt = $quizgenerator->create_attempt($quiz->id, $user->id);

    if ($targetstate === 'finished') {
        $attemptobj = quiz_attempt::create($attempt->id);
        $attemptobj->process_finish(time(), false);
        return $DB->get_record('quiz_attempts', array('id' => $attempt->id), '*', MUST_EXIST);
    }

    return $attempt;
}

/**
 * Create demo data for live exam operational testing.
 *
 * @param array $options
 * @return array
 */
function local_cbtbridge_bootstrap_demo(array $options = array()): array {
    global $DB, $CFG;

    local_cbtbridge_admin_user();

    require_once($CFG->dirroot.'/lib/testing/classes/util.php');

    $generator = testing_util::get_data_generator();
    $quizgenerator = $generator->get_plugin_generator('mod_quiz');

    $course = local_cbtbridge_ensure_course($generator, array(
        'fullname' => $options['course_fullname'] ?? 'Demo Ujian CBT 2026',
        'shortname' => $options['course_shortname'] ?? 'CBT-DEMO-2026',
        'summary' => 'Course demo untuk bootstrap operasional CBT.',
        'enablecompletion' => 1,
        'numsections' => 2,
    ));

    $now = time();
    $quizspecs = array(
        array(
            'session_code' => 'DEMO-S1-LAB1',
            'name' => 'Sesi 1 Pagi - Lab 1',
            'timeopen' => $now - 1800,
            'timeclose' => $now + 7200,
            'timelimit' => 5400,
        ),
        array(
            'session_code' => 'DEMO-S2-LAB2',
            'name' => 'Sesi 2 Siang - Lab 2',
            'timeopen' => $now + 3600,
            'timeclose' => $now + 10800,
            'timelimit' => 5400,
        ),
    );

    $createdquizzes = array();
    foreach ($quizspecs as $quizspec) {
        $quiz = local_cbtbridge_ensure_quiz($generator, (int) $course->id, array(
            'course' => (int) $course->id,
            'name' => $quizspec['name'],
            'timeopen' => $quizspec['timeopen'],
            'timeclose' => $quizspec['timeclose'],
            'timelimit' => $quizspec['timelimit'],
            'preferredbehaviour' => 'deferredfeedback',
            'attempts' => 1,
            'grade' => 100,
            'quizpassword' => '',
            'showblocks' => 0,
        ));
        local_cbtbridge_ensure_quiz_questions($generator, (int) $course->id, $quiz);
        $createdquizzes[] = array(
            'session_code' => $quizspec['session_code'],
            'course_id' => (int) $course->id,
            'course_shortname' => $course->shortname,
            'course_fullname' => $course->fullname,
            'quiz_id' => (int) $quiz->id,
            'quiz_name' => $quiz->name,
        );
    }

    $userspecs = array(
        array('username' => 'demo001', 'password' => 'CBT0001', 'firstname' => 'Andi', 'lastname' => 'Setiawan', 'email' => 'demo001@cbt.local', 'idnumber' => 'DEMO001'),
        array('username' => 'demo002', 'password' => 'CBT0002', 'firstname' => 'Bunga', 'lastname' => 'Maharani', 'email' => 'demo002@cbt.local', 'idnumber' => 'DEMO002'),
        array('username' => 'demo003', 'password' => 'CBT0003', 'firstname' => 'Citra', 'lastname' => 'Lestari', 'email' => 'demo003@cbt.local', 'idnumber' => 'DEMO003'),
        array('username' => 'demo004', 'password' => 'CBT0004', 'firstname' => 'Dimas', 'lastname' => 'Prabowo', 'email' => 'demo004@cbt.local', 'idnumber' => 'DEMO004'),
        array('username' => 'demo005', 'password' => 'CBT0005', 'firstname' => 'Eka', 'lastname' => 'Permata', 'email' => 'demo005@cbt.local', 'idnumber' => 'DEMO005'),
        array('username' => 'demo006', 'password' => 'CBT0006', 'firstname' => 'Farhan', 'lastname' => 'Nugraha', 'email' => 'demo006@cbt.local', 'idnumber' => 'DEMO006'),
    );

    $createdusers = array();
    foreach ($userspecs as $userspec) {
        $user = local_cbtbridge_ensure_user($generator, $userspec);
        local_cbtbridge_enrol_student($generator, (int) $course->id, (int) $user->id);
        $createdusers[] = array(
            'id' => (int) $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'idnumber' => $user->idnumber,
        );
    }

    $quiz1 = $DB->get_record('quiz', array('id' => $createdquizzes[0]['quiz_id']), '*', MUST_EXIST);
    $demo002 = $DB->get_record('user', array('username' => 'demo002'), '*', MUST_EXIST);
    $demo003 = $DB->get_record('user', array('username' => 'demo003'), '*', MUST_EXIST);

    local_cbtbridge_ensure_attempt_state($quizgenerator, $quiz1, $demo002, 'inprogress');
    local_cbtbridge_ensure_attempt_state($quizgenerator, $quiz1, $demo003, 'finished');

    return array(
        'course' => array(
            'id' => (int) $course->id,
            'shortname' => $course->shortname,
            'fullname' => $course->fullname,
        ),
        'quizzes' => $createdquizzes,
        'users' => $createdusers,
        'attempt_summary' => array(
            'quiz1_inprogress_username' => 'demo002',
            'quiz1_finished_username' => 'demo003',
        ),
    );
}

