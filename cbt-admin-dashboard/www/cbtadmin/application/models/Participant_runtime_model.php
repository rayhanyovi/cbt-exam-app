<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Participant_runtime_model extends CI_Model
{
    protected $table = 'participant_runtime_statuses';
    protected $eventsTable = 'participant_runtime_events';
    protected $monitorCache = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Moodle_integration_model');
    }

    public function ensureAll()
    {
        $this->db->query(
            'INSERT INTO '.$this->table.' (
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
                    WHEN participants.status = "submitted" THEN "submitted"
                    WHEN participants.status = "in-room" THEN "in_progress"
                    ELSE "not_started"
                END,
                0,
                NOW(),
                NOW()
            FROM participants
            LEFT JOIN '.$this->table.'
                ON '.$this->table.'.participant_id = participants.id
            WHERE '.$this->table.'.id IS NULL'
        );

        $this->db->query(
            'UPDATE '.$this->table.'
             INNER JOIN participants ON participants.id = '.$this->table.'.participant_id
             SET '.$this->table.'.room_id = participants.room_id,
                 '.$this->table.'.exam_session_id = participants.exam_session_id,
                 '.$this->table.'.updated_at = '.$this->table.'.updated_at
             WHERE NOT ('.$this->table.'.room_id <=> participants.room_id)
                OR NOT ('.$this->table.'.exam_session_id <=> participants.exam_session_id)'
        );
    }

    public function syncParticipant($participantId, $roomId = NULL, $examSessionId = NULL)
    {
        $this->ensureAll();

        $exists = $this->db
            ->select('id')
            ->where('participant_id', $participantId)
            ->limit(1)
            ->get($this->table)
            ->row_array();

        if ($exists) {
            $this->db
                ->where('participant_id', $participantId)
                ->update($this->table, array(
                    'room_id' => $roomId ?: NULL,
                    'exam_session_id' => $examSessionId ?: NULL,
                    'updated_at' => date('Y-m-d H:i:s'),
                ));

            return;
        }

        $this->db->insert($this->table, array(
            'participant_id' => $participantId,
            'room_id' => $roomId ?: NULL,
            'exam_session_id' => $examSessionId ?: NULL,
            'login_state' => 'not_started',
            'is_blocked' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function monitorRows(array $filters = array())
    {
        $this->ensureAll();
        $cacheKey = md5(json_encode($filters));
        if (array_key_exists($cacheKey, $this->monitorCache)) {
            return $this->monitorCache[$cacheKey];
        }

        $rows = $this->baseMonitorQuery($filters)
            ->order_by('participant_runtime_statuses.is_blocked', 'DESC')
            ->order_by('participants.full_name', 'ASC')
            ->get()
            ->result_array();

        $rows = $this->enrichWithMoodle($rows);
        $rows = $this->applyRuntimeFilters($rows, $filters);

        $this->monitorCache[$cacheKey] = $rows;

        return $rows;
    }

    public function activeRows(array $filters = array())
    {
        $filters['states'] = array('logged_in', 'in_progress', 'reset_pending');
        return $this->monitorRows($filters);
    }

    public function summary(array $filters = array())
    {
        $rows = $this->monitorRows($filters);
        $summary = array(
            'total_count' => count($rows),
            'active_count' => 0,
            'blocked_count' => 0,
            'reset_pending_count' => 0,
            'submitted_count' => 0,
        );

        foreach ($rows as $row) {
            if (in_array($row['login_state'], array('logged_in', 'in_progress'), TRUE)) {
                $summary['active_count']++;
            }

            if ((int) $row['is_blocked'] === 1) {
                $summary['blocked_count']++;
            }

            if ($row['login_state'] === 'reset_pending') {
                $summary['reset_pending_count']++;
            }

            if ($row['login_state'] === 'submitted') {
                $summary['submitted_count']++;
            }
        }

        return $summary;
    }

    public function findByParticipant($participantId)
    {
        $rows = $this->monitorRows(array(
            'participant_id' => (int) $participantId,
        ));

        return $rows ? $rows[0] : NULL;
    }

    public function transitionState($participantId, $loginState, $adminUserId = NULL, $notes = '')
    {
        $row = $this->findByParticipant($participantId);
        if (!$row) {
            return array(
                'success' => FALSE,
                'message' => 'Peserta tidak ditemukan.',
            );
        }

        $now = date('Y-m-d H:i:s');
        $update = array(
            'login_state' => $loginState,
            'updated_at' => $now,
        );

        if (in_array($loginState, array('logged_in', 'in_progress', 'submitted'), TRUE)) {
            $update['last_seen_at'] = $now;
        }

        if (in_array($loginState, array('logged_in', 'in_progress', 'submitted'), TRUE) && empty($row['started_at'])) {
            $update['started_at'] = $now;
        }

        if ($loginState === 'submitted') {
            $update['submitted_at'] = $now;
        }

        if ($loginState === 'reset_pending') {
            $update['last_reset_at'] = $now;
            $this->db->set('reset_count', 'reset_count + 1', FALSE);
        }

        if ($notes !== '') {
            $update['notes'] = $notes;
        }

        $this->db
            ->where('participant_id', $participantId)
            ->update($this->table, $update);

        $participantStatus = $this->participantStatusForState($row['status'], $loginState);
        $this->db
            ->where('id', $participantId)
            ->update('participants', array(
                'status' => $participantStatus,
                'updated_at' => $now,
            ));

        $description = 'Mengubah status runtime peserta '.$row['full_name'].' menjadi '.login_state_label($loginState).'.';
        if ($notes !== '') {
            $description .= ' Catatan: '.$notes;
        }

        $this->logEvent($participantId, $adminUserId, 'runtime.transition', $description);
        $this->flushCache();

        return $this->dbResult('Status runtime peserta berhasil diperbarui.');
    }

    public function block($participantId, $adminUserId = NULL)
    {
        $row = $this->findByParticipant($participantId);
        if (!$row) {
            return array(
                'success' => FALSE,
                'message' => 'Peserta tidak ditemukan.',
            );
        }

        $this->db
            ->where('participant_id', $participantId)
            ->update($this->table, array(
                'is_blocked' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ));

        $this->logEvent(
            $participantId,
            $adminUserId,
            'runtime.block',
            'Memblokir akses peserta '.$row['full_name'].'.'
        );
        $this->flushCache();

        return $this->dbResult('Peserta berhasil diblok.');
    }

    public function unblock($participantId, $adminUserId = NULL)
    {
        $row = $this->findByParticipant($participantId);
        if (!$row) {
            return array(
                'success' => FALSE,
                'message' => 'Peserta tidak ditemukan.',
            );
        }

        $this->db
            ->where('participant_id', $participantId)
            ->update($this->table, array(
                'is_blocked' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ));

        $this->logEvent(
            $participantId,
            $adminUserId,
            'runtime.unblock',
            'Membuka blokir akses peserta '.$row['full_name'].'.'
        );
        $this->flushCache();

        return $this->dbResult('Blokir peserta berhasil dibuka.');
    }

    public function resetParticipants(array $participantIds, $adminUserId = NULL, $reason = '')
    {
        $participantIds = array_values(array_filter(array_map('intval', $participantIds)));
        if (empty($participantIds)) {
            return array(
                'success' => FALSE,
                'message' => 'Belum ada peserta yang dipilih untuk reset login.',
            );
        }

        foreach ($participantIds as $participantId) {
            $row = $this->findByParticipant($participantId);
            if (!$row) {
                continue;
            }

            $this->db->set('reset_count', 'reset_count + 1', FALSE);
            $this->db
                ->where('participant_id', $participantId)
                ->update($this->table, array(
                    'login_state' => 'reset_pending',
                    'last_reset_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ));

            $this->db
                ->where('id', $participantId)
                ->update('participants', array(
                    'status' => 'verified',
                    'updated_at' => date('Y-m-d H:i:s'),
                ));

            $description = 'Menandai login peserta '.$row['full_name'].' untuk di-reset.';
            if ($reason !== '') {
                $description .= ' Catatan: '.$reason;
            }

            $this->logEvent($participantId, $adminUserId, 'runtime.reset_login', $description);
        }

        $this->flushCache();

        return $this->dbResult('Reset login peserta berhasil diproses.');
    }

    public function history($participantId, $limit = 50)
    {
        return $this->db
            ->select('participant_runtime_events.*, admin_users.full_name AS admin_name')
            ->from($this->eventsTable)
            ->join('admin_users', 'admin_users.id = participant_runtime_events.admin_user_id', 'left')
            ->where('participant_runtime_events.participant_id', $participantId)
            ->order_by('participant_runtime_events.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    private function baseMonitorQuery(array $filters = array())
    {
        $query = $this->db
            ->select(
                'participants.*, rooms.name AS room_name, rooms.code AS room_code, '.
                'exam_sessions.title AS session_title, exam_sessions.code AS session_code, '.
                'exam_sessions.moodle_quiz_id, exam_sessions.moodle_quiz_name, exam_sessions.moodle_course_shortname, exam_sessions.moodle_course_fullname, '.
                'participant_runtime_statuses.login_state, participant_runtime_statuses.is_blocked, '.
                'participant_runtime_statuses.device_label, participant_runtime_statuses.ip_address, '.
                'participant_runtime_statuses.last_seen_at, participant_runtime_statuses.started_at, '.
                'participant_runtime_statuses.submitted_at, participant_runtime_statuses.reset_count, '.
                'participant_runtime_statuses.last_reset_at, participant_runtime_statuses.notes AS runtime_notes'
            )
            ->from('participants')
            ->join($this->table, $this->table.'.participant_id = participants.id', 'inner')
            ->join('rooms', 'rooms.id = participants.room_id', 'left')
            ->join('exam_sessions', 'exam_sessions.id = participants.exam_session_id', 'left');

        if (array_key_exists('participant_id', $filters)) {
            $query->where('participants.id', (int) $filters['participant_id']);
        }

        if (array_key_exists('room_id', $filters)) {
            $query->where('participants.room_id', (int) $filters['room_id']);
        }

        if (array_key_exists('is_blocked', $filters)) {
            $query->where($this->table.'.is_blocked', (int) $filters['is_blocked']);
        }

        return $query;
    }

    private function enrichWithMoodle(array $rows)
    {
        if (empty($rows)) {
            return $rows;
        }

        $quizIds = array();
        $usernames = array();
        foreach ($rows as $row) {
            $rowQuizId = (int) ($row['moodle_quiz_id'] ?? 0);
            $rowUsername = trim((string) ($row['moodle_username'] ?? ''));
            if ($rowQuizId > 0 && $rowUsername !== '') {
                $quizIds[] = $rowQuizId;
                $usernames[] = $rowUsername;
            }
        }

        $snapshot = $this->Moodle_integration_model->quizParticipationSnapshot($quizIds, $usernames);

        foreach ($rows as &$row) {
            $row['runtime_source'] = 'local';
            $row['moodle_attempt_state'] = '';
            $row['moodle_attempt_id'] = NULL;
            $row['moodle_grade'] = NULL;

            $quizId = (int) ($row['moodle_quiz_id'] ?? 0);
            $username = $this->normalizeUsername($row['moodle_username'] ?? '');
            if ($quizId < 1 || $username === '' || empty($snapshot['available'])) {
                continue;
            }

            $row['runtime_source'] = 'moodle';
            $userExists = array_key_exists($username, $snapshot['users']);
            $attemptKey = $quizId.'|'.$username;
            $attempt = $snapshot['attempts'][$attemptKey] ?? NULL;

            if (!$userExists) {
                $row['runtime_source'] = 'fallback';
                $row['runtime_notes'] = trim(($row['runtime_notes'] ? $row['runtime_notes'].' | ' : '').'Username Moodle belum ditemukan.');
                continue;
            }

            if ($attempt) {
                $row['moodle_attempt_state'] = $attempt['attempt_state'];
                $row['moodle_attempt_id'] = (int) $attempt['attempt_id'];
                $row['moodle_grade'] = $attempt['final_grade'] !== NULL
                    ? (float) $attempt['final_grade']
                    : $this->scaledAttemptGrade($attempt);

                if ($row['login_state'] !== 'reset_pending') {
                    $row['login_state'] = $this->normalizeAttemptState($attempt['attempt_state']);
                }

                $row['started_at'] = !empty($attempt['time_start']) ? date('Y-m-d H:i:s', (int) $attempt['time_start']) : $row['started_at'];
                $row['submitted_at'] = !empty($attempt['time_finish']) ? date('Y-m-d H:i:s', (int) $attempt['time_finish']) : $row['submitted_at'];
                $lastSeen = !empty($attempt['time_finish'])
                    ? (int) $attempt['time_finish']
                    : (!empty($attempt['time_modified']) ? (int) $attempt['time_modified'] : (int) $attempt['time_start']);
                $row['last_seen_at'] = $lastSeen > 0 ? date('Y-m-d H:i:s', $lastSeen) : $row['last_seen_at'];
                continue;
            }

            if ($row['login_state'] !== 'reset_pending') {
                $row['login_state'] = 'not_started';
            }
            $row['started_at'] = NULL;
            $row['submitted_at'] = NULL;
            $row['last_seen_at'] = NULL;
        }
        unset($row);

        return $rows;
    }

    private function applyRuntimeFilters(array $rows, array $filters)
    {
        if (empty($filters['states'])) {
            return $rows;
        }

        return array_values(array_filter($rows, static function ($row) use ($filters) {
            return in_array($row['login_state'], $filters['states'], TRUE);
        }));
    }

    private function normalizeAttemptState($attemptState)
    {
        switch ((string) $attemptState) {
            case 'finished':
                return 'submitted';
            case 'overdue':
            case 'inprogress':
                return 'in_progress';
            case 'abandoned':
                return 'logged_out';
            default:
                return 'not_started';
        }
    }

    private function scaledAttemptGrade(array $attempt)
    {
        if ($attempt['attempt_sumgrades'] === NULL || $attempt['attempt_sumgrades'] === '') {
            return NULL;
        }

        $quizSumGrades = (float) ($attempt['quiz_sumgrades'] ?? 0);
        $quizGrade = (float) ($attempt['quiz_grade'] ?? 0);
        if ($quizSumGrades <= 0 || $quizGrade <= 0) {
            return (float) $attempt['attempt_sumgrades'];
        }

        return round(((float) $attempt['attempt_sumgrades'] / $quizSumGrades) * $quizGrade, 2);
    }

    private function normalizeUsername($value)
    {
        $value = trim((string) $value);
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    }

    private function participantStatusForState($currentStatus, $loginState)
    {
        switch ($loginState) {
            case 'logged_in':
            case 'in_progress':
                return 'in-room';
            case 'submitted':
                return 'submitted';
            case 'reset_pending':
            case 'logged_out':
                return $currentStatus === 'registered' ? 'registered' : 'verified';
            case 'not_started':
            default:
                return $currentStatus ?: 'registered';
        }
    }

    private function logEvent($participantId, $adminUserId, $eventType, $description)
    {
        $this->db->insert($this->eventsTable, array(
            'participant_id' => $participantId,
            'admin_user_id' => $adminUserId,
            'event_type' => $eventType,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }

    private function dbResult($successMessage)
    {
        $error = $this->db->error();

        if (!empty($error['code'])) {
            return array(
                'success' => FALSE,
                'message' => $error['message'],
            );
        }

        return array(
            'success' => TRUE,
            'message' => $successMessage,
        );
    }

    private function flushCache()
    {
        $this->monitorCache = array();
    }
}
