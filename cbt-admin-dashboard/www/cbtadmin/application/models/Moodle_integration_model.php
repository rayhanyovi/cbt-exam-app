<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Moodle_integration_model extends CI_Model
{
    private $moodleDb;
    private $prefix;
    private $lastError = '';
    private $tableCache = array();

    public function __construct()
    {
        parent::__construct();
        $this->prefix = preg_replace('/[^A-Za-z0-9_]/', '', MOODLE_DB_PREFIX ?: 'mdl_');
    }

    public function snapshot()
    {
        $snapshot = array(
            'extension_ready' => $this->hasPostgresSupport(),
            'connected' => FALSE,
            'installed' => FALSE,
            'error' => '',
            'db_host' => getenv('MOODLE_DBHOST') ?: 'moodle-db',
            'db_name' => getenv('MOODLE_DBNAME') ?: 'dbformoodle',
            'db_port' => (int) (getenv('MOODLE_DBPORT') ?: 5432),
            'db_prefix' => $this->prefix,
            'db_version' => '',
            'table_count' => 0,
            'site_name' => '',
            'site_url' => '',
            'moodle_version' => '',
            'counts' => array(
                'users' => 0,
                'courses' => 0,
                'quizzes' => 0,
                'attempts' => 0,
                'active_attempts' => 0,
            ),
            'recent_users' => array(),
            'recent_courses' => array(),
            'recent_quizzes' => array(),
            'recent_attempts' => array(),
            'attempt_states' => array(),
        );

        if (!$snapshot['extension_ready']) {
            $snapshot['error'] = 'Ekstensi PostgreSQL untuk PHP belum aktif di container admin.';
            return $snapshot;
        }

        if (!$this->connect()) {
            $snapshot['error'] = $this->lastError ?: 'Koneksi ke PostgreSQL Moodle gagal.';
            return $snapshot;
        }

        $snapshot['connected'] = TRUE;
        $snapshot['db_version'] = (string) $this->scalar('SELECT version()');
        $snapshot['table_count'] = (int) $this->scalar(
            'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name LIKE ?',
            array('public', $this->prefix.'%')
        );

        if (!$this->tableExists('config')) {
            $snapshot['error'] = 'Database PostgreSQL Moodle bisa diakses, tetapi tabel Moodle belum ditemukan. Jalankan installer Moodle terlebih dahulu.';
            return $snapshot;
        }

        $snapshot['installed'] = TRUE;
        $snapshot['site_name'] = (string) $this->configValue('sitename');
        $snapshot['site_url'] = (string) $this->configValue('wwwroot');
        $snapshot['moodle_version'] = (string) ($this->configValue('release') ?: $this->configValue('version'));
        $snapshot['counts'] = array(
            'users' => $this->tableExists('user')
                ? (int) $this->scalar('SELECT COUNT(*) FROM '.$this->table('user').' WHERE deleted = 0 AND username <> ?', array('guest'))
                : 0,
            'courses' => $this->tableExists('course')
                ? (int) $this->scalar('SELECT COUNT(*) FROM '.$this->table('course').' WHERE id <> 1')
                : 0,
            'quizzes' => $this->tableExists('quiz')
                ? (int) $this->scalar('SELECT COUNT(*) FROM '.$this->table('quiz'))
                : 0,
            'attempts' => $this->tableExists('quiz_attempts')
                ? (int) $this->scalar('SELECT COUNT(*) FROM '.$this->table('quiz_attempts'))
                : 0,
            'active_attempts' => $this->tableExists('quiz_attempts')
                ? (int) $this->scalar(
                    'SELECT COUNT(*) FROM '.$this->table('quiz_attempts').' WHERE state IN (?, ?)',
                    array('inprogress', 'overdue')
                )
                : 0,
        );

        if ($this->tableExists('user')) {
            $snapshot['recent_users'] = $this->queryRows(
                'SELECT id, username, email, firstname, lastname, suspended
                 FROM '.$this->table('user').'
                 WHERE deleted = 0 AND username <> ?
                 ORDER BY id DESC
                 LIMIT 8',
                array('guest')
            );
        }

        if ($this->tableExists('course')) {
            $snapshot['recent_courses'] = $this->queryRows(
                'SELECT id, shortname, fullname, visible
                 FROM '.$this->table('course').'
                 WHERE id <> 1
                 ORDER BY id DESC
                 LIMIT 8'
            );
        }

        if ($this->tableExists('quiz') && $this->tableExists('course')) {
            $snapshot['recent_quizzes'] = $this->queryRows(
                'SELECT quiz.id, quiz.name, quiz.timeopen, quiz.timeclose, course.shortname AS course_shortname
                 FROM '.$this->table('quiz').' AS quiz
                 INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
                 ORDER BY quiz.id DESC
                 LIMIT 8'
            );
        }

        if ($this->tableExists('quiz_attempts')) {
            $snapshot['attempt_states'] = $this->queryRows(
                'SELECT state, COUNT(*) AS total
                 FROM '.$this->table('quiz_attempts').'
                 GROUP BY state
                 ORDER BY total DESC, state ASC'
            );
        }

        if ($this->tableExists('quiz_attempts') && $this->tableExists('user') && $this->tableExists('quiz') && $this->tableExists('course')) {
            $snapshot['recent_attempts'] = $this->queryRows(
                'SELECT
                    quiz_attempts.id,
                    quiz_attempts.attempt,
                    quiz_attempts.state,
                    quiz_attempts.sumgrades,
                    quiz_attempts.timestart,
                    quiz_attempts.timefinish,
                    users.username,
                    users.firstname,
                    users.lastname,
                    quiz.name AS quiz_name,
                    course.shortname AS course_shortname
                 FROM '.$this->table('quiz_attempts').' AS quiz_attempts
                 INNER JOIN '.$this->table('user').' AS users ON users.id = quiz_attempts.userid
                 INNER JOIN '.$this->table('quiz').' AS quiz ON quiz.id = quiz_attempts.quiz
                 INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
                 ORDER BY
                    CASE WHEN quiz_attempts.timefinish > 0 THEN quiz_attempts.timefinish ELSE quiz_attempts.timestart END DESC,
                    quiz_attempts.id DESC
                 LIMIT 12'
            );
        }

        return $snapshot;
    }

    public function isInstalled()
    {
        return $this->connect() && $this->tableExists('config');
    }

    public function quizCatalog()
    {
        if (!$this->isInstalled() || !$this->tableExists('course') || !$this->tableExists('quiz')) {
            return array();
        }

        return $this->queryRows(
            'SELECT
                quiz.id AS quiz_id,
                quiz.name AS quiz_name,
                quiz.timeopen,
                quiz.timeclose,
                quiz.grade AS quiz_grade,
                quiz.sumgrades AS quiz_sumgrades,
                course.id AS course_id,
                course.shortname AS course_shortname,
                course.fullname AS course_fullname,
                course.visible AS course_visible
             FROM '.$this->table('quiz').' AS quiz
             INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
             WHERE course.id <> 1
             ORDER BY course.shortname ASC, quiz.name ASC, quiz.id ASC'
        );
    }

    public function quizDetails($quizId)
    {
        $quizId = (int) $quizId;
        if ($quizId < 1 || !$this->isInstalled() || !$this->tableExists('course') || !$this->tableExists('quiz')) {
            return NULL;
        }

        $rows = $this->queryRows(
            'SELECT
                quiz.id AS quiz_id,
                quiz.name AS quiz_name,
                quiz.timeopen,
                quiz.timeclose,
                quiz.grade AS quiz_grade,
                quiz.sumgrades AS quiz_sumgrades,
                quiz.password AS quiz_password,
                course.id AS course_id,
                course.shortname AS course_shortname,
                course.fullname AS course_fullname
             FROM '.$this->table('quiz').' AS quiz
             INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
             WHERE quiz.id = ?
             LIMIT 1',
            array($quizId)
        );

        return $rows ? $rows[0] : NULL;
    }

    public function quizParticipationSnapshot(array $quizIds, array $usernames)
    {
        $snapshot = array(
            'available' => FALSE,
            'error' => '',
            'quizzes' => array(),
            'users' => array(),
            'attempts' => array(),
        );

        $quizIds = $this->normalizeIds($quizIds);
        $usernames = $this->normalizeUsernames($usernames);

        if (empty($quizIds) || empty($usernames)) {
            $snapshot['available'] = $this->isInstalled();
            return $snapshot;
        }

        if (!$this->isInstalled()) {
            $snapshot['error'] = $this->lastError ?: 'Moodle belum siap dipakai sebagai source of truth.';
            return $snapshot;
        }

        if (!$this->tableExists('course') || !$this->tableExists('quiz') || !$this->tableExists('user')) {
            $snapshot['error'] = 'Tabel Moodle yang dibutuhkan untuk sinkronisasi belum lengkap.';
            return $snapshot;
        }

        $snapshot['available'] = TRUE;

        $quizRows = $this->queryRows(
            'SELECT
                quiz.id AS quiz_id,
                quiz.name AS quiz_name,
                quiz.grade AS quiz_grade,
                quiz.sumgrades AS quiz_sumgrades,
                quiz.timeopen,
                quiz.timeclose,
                course.id AS course_id,
                course.shortname AS course_shortname,
                course.fullname AS course_fullname
             FROM '.$this->table('quiz').' AS quiz
             INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
             WHERE quiz.id IN ('.$this->inPlaceholders(count($quizIds)).')',
            $quizIds
        );

        foreach ($quizRows as $row) {
            $snapshot['quizzes'][(int) $row['quiz_id']] = $row;
        }

        $usernameParams = array_map(array($this, 'normalizeUsername'), $usernames);
        $userRows = $this->queryRows(
            'SELECT id, username, firstname, lastname, email
             FROM '.$this->table('user').'
             WHERE deleted = 0
               AND LOWER(username) IN ('.$this->inPlaceholders(count($usernameParams)).')',
            $usernameParams
        );

        foreach ($userRows as $row) {
            $snapshot['users'][$this->normalizeUsername($row['username'])] = $row;
        }

        if (empty($snapshot['users']) || !$this->tableExists('quiz_attempts')) {
            return $snapshot;
        }

        $gradeSelect = 'NULL AS final_grade';
        $gradeJoin = '';
        if ($this->tableExists('quiz_grades')) {
            $gradeSelect = 'quiz_grades.grade AS final_grade';
            $gradeJoin = 'LEFT JOIN '.$this->table('quiz_grades').' AS quiz_grades
                ON quiz_grades.quiz = quiz_attempts.quiz AND quiz_grades.userid = quiz_attempts.userid';
        }

        $attemptRows = $this->queryRows(
            'SELECT DISTINCT ON (quiz_attempts.quiz, LOWER(users.username))
                quiz_attempts.id AS attempt_id,
                quiz_attempts.quiz AS quiz_id,
                quiz_attempts.userid AS user_id,
                quiz_attempts.attempt AS attempt_number,
                quiz_attempts.state AS attempt_state,
                quiz_attempts.sumgrades AS attempt_sumgrades,
                quiz_attempts.timestart AS time_start,
                quiz_attempts.timefinish AS time_finish,
                quiz_attempts.timemodified AS time_modified,
                users.username,
                users.firstname,
                users.lastname,
                '.$gradeSelect.',
                quiz.name AS quiz_name,
                quiz.grade AS quiz_grade,
                quiz.sumgrades AS quiz_sumgrades,
                course.id AS course_id,
                course.shortname AS course_shortname,
                course.fullname AS course_fullname
             FROM '.$this->table('quiz_attempts').' AS quiz_attempts
             INNER JOIN '.$this->table('user').' AS users ON users.id = quiz_attempts.userid
             INNER JOIN '.$this->table('quiz').' AS quiz ON quiz.id = quiz_attempts.quiz
             INNER JOIN '.$this->table('course').' AS course ON course.id = quiz.course
             '.$gradeJoin.'
             WHERE quiz_attempts.quiz IN ('.$this->inPlaceholders(count($quizIds)).')
               AND LOWER(users.username) IN ('.$this->inPlaceholders(count($usernameParams)).')
             ORDER BY quiz_attempts.quiz ASC, LOWER(users.username) ASC, quiz_attempts.attempt DESC, quiz_attempts.id DESC',
            array_merge($quizIds, $usernameParams)
        );

        foreach ($attemptRows as $row) {
            $key = (int) $row['quiz_id'].'|'.$this->normalizeUsername($row['username']);
            $snapshot['attempts'][$key] = $row;
        }

        return $snapshot;
    }

    private function connect()
    {
        if ($this->moodleDb instanceof CI_DB_query_builder) {
            return TRUE;
        }

        try {
            $this->moodleDb = $this->load->database('moodle', TRUE);
            if (!$this->moodleDb) {
                $this->lastError = 'Konfigurasi koneksi Moodle tidak bisa dimuat.';
                return FALSE;
            }

            $this->moodleDb->query('SET default_transaction_read_only = on');
            return TRUE;
        } catch (Throwable $throwable) {
            $this->lastError = $throwable->getMessage();
            return FALSE;
        }
    }

    private function hasPostgresSupport()
    {
        return extension_loaded('pgsql') || extension_loaded('pdo_pgsql');
    }

    private function tableExists($baseName)
    {
        $tableName = $this->table($baseName);
        if (array_key_exists($tableName, $this->tableCache)) {
            return $this->tableCache[$tableName];
        }

        $exists = FALSE;
        if ($this->connect()) {
            $exists = (bool) $this->scalar(
                'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name = ?',
                array('public', $tableName)
            );
        }

        $this->tableCache[$tableName] = $exists;

        return $exists;
    }

    private function configValue($name)
    {
        if (!$this->tableExists('config')) {
            return '';
        }

        return $this->scalar(
            'SELECT value FROM '.$this->table('config').' WHERE name = ? LIMIT 1',
            array($name)
        );
    }

    private function scalar($sql, array $params = array())
    {
        $query = $this->moodleDb->query($sql, $params);
        $row = $query->row_array();
        if (!$row) {
            return NULL;
        }

        return reset($row);
    }

    private function queryRows($sql, array $params = array())
    {
        return $this->moodleDb->query($sql, $params)->result_array();
    }

    private function table($baseName)
    {
        return $this->prefix.$baseName;
    }

    private function normalizeIds(array $values)
    {
        return array_values(array_unique(array_filter(array_map('intval', $values))));
    }

    private function normalizeUsernames(array $values)
    {
        $normalized = array();
        foreach ($values as $value) {
            $value = $this->normalizeUsername($value);
            if ($value !== '') {
                $normalized[$value] = $value;
            }
        }

        return array_values($normalized);
    }

    private function normalizeUsername($value)
    {
        $value = trim((string) $value);
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    }

    private function inPlaceholders($count)
    {
        return implode(', ', array_fill(0, max(1, (int) $count), '?'));
    }
}
