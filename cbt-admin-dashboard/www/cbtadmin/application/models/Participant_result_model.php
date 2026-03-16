<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Participant_result_model extends CI_Model
{
    protected $table = 'participant_result_snapshots';
    protected $resultCache = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Moodle_integration_model');
    }

    public function syncAll()
    {
        $this->db->query(
            "INSERT INTO {$this->table} (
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
                END,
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
            LEFT JOIN {$this->table} AS existing_results
                ON existing_results.participant_id = participants.id
                AND existing_results.exam_session_id <=> participants.exam_session_id
            WHERE existing_results.id IS NULL
              AND participants.exam_session_id IS NOT NULL"
        );

        $this->db->query(
            "UPDATE {$this->table}
            INNER JOIN participants
                ON participants.id = {$this->table}.participant_id
            LEFT JOIN exam_sessions
                ON exam_sessions.id = participants.exam_session_id
            SET
                {$this->table}.room_id = participants.room_id,
                {$this->table}.exam_session_id = participants.exam_session_id,
                {$this->table}.subject_label = COALESCE(exam_sessions.title, {$this->table}.subject_label),
                {$this->table}.updated_at = NOW()
            WHERE participants.exam_session_id IS NOT NULL
              AND (
                  {$this->table}.exam_session_id IS NULL
                  OR {$this->table}.exam_session_id = participants.exam_session_id
              )"
        );
    }

    public function syncParticipant($participantId, $roomId = NULL, $examSessionId = NULL)
    {
        $participant = $this->participantSyncSourceQuery()
            ->where('participants.id', (int) $participantId)
            ->limit(1)
            ->get()
            ->row_array();

        if (!$participant || empty($participant['exam_session_id'])) {
            return;
        }

        $existing = $this->db
            ->where('participant_id', (int) $participantId)
            ->where('exam_session_id', (int) $participant['exam_session_id'])
            ->limit(1)
            ->get($this->table)
            ->row_array();

        $data = array(
            'participant_id' => (int) $participantId,
            'room_id' => $roomId !== NULL ? (int) $roomId : (int) $participant['room_id'],
            'exam_session_id' => $examSessionId !== NULL ? (int) $examSessionId : (int) $participant['exam_session_id'],
            'subject_label' => $participant['session_title'] ?: 'Tanpa sesi',
            'started_at' => $participant['runtime_started_at'] ?: NULL,
            'finished_at' => $participant['runtime_finished_at'] ?: NULL,
            'attempt_status' => $existing['attempt_status'] ?? $this->defaultAttemptStatus($participant),
            'result_source' => $existing['result_source'] ?? 'runtime_seed',
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if ($existing) {
            $this->db->where('id', $existing['id'])->update($this->table, $data);
        } else {
            $data['notes'] = $participant['runtime_notes'] ?: NULL;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert($this->table, $data);
        }
    }

    public function all(array $filters = array())
    {
        $cacheKey = md5(json_encode($filters));
        if (array_key_exists($cacheKey, $this->resultCache)) {
            return $this->resultCache[$cacheKey];
        }

        $query = $this->joinedQuery()
            ->order_by('exam_sessions.exam_date', 'ASC')
            ->order_by('exam_sessions.start_time', 'ASC')
            ->order_by('participants.full_name', 'ASC');

        if (!empty($filters['room_id'])) {
            $query->where('participant_result_snapshots.room_id', (int) $filters['room_id']);
        }

        if (!empty($filters['exam_session_id'])) {
            $query->where('participant_result_snapshots.exam_session_id', (int) $filters['exam_session_id']);
        }

        if (!empty($filters['participant_id'])) {
            $query->where('participant_result_snapshots.participant_id', (int) $filters['participant_id']);
        }

        if (!empty($filters['snapshot_id'])) {
            $query->where('participant_result_snapshots.id', (int) $filters['snapshot_id']);
        }

        $rows = $query->get()->result_array();
        $rows = $this->enrichWithMoodle($rows);
        $rows = $this->applyAttemptStatusFilter($rows, $filters['attempt_status'] ?? '');

        $this->resultCache[$cacheKey] = $rows;

        return $rows;
    }

    public function find($id)
    {
        $rows = $this->all(array(
            'snapshot_id' => (int) $id,
        ));

        return $rows ? $rows[0] : NULL;
    }

    public function summary(array $filters = array())
    {
        $rows = $this->all($filters);
        $summary = array(
            'total_count' => count($rows),
            'graded_count' => 0,
            'published_count' => 0,
            'passed_count' => 0,
            'average_score' => 0.0,
            'scored_count' => 0,
        );

        foreach ($rows as $row) {
            if ($row['score_final'] !== NULL && $row['score_final'] !== '') {
                $summary['graded_count']++;
                $summary['scored_count']++;
                $summary['average_score'] += (float) $row['score_final'];
            }

            if (!empty($row['published_at'])) {
                $summary['published_count']++;
            }

            if ((int) $row['passed_flag'] === 1) {
                $summary['passed_count']++;
            }
        }

        if ($summary['scored_count'] > 0) {
            $summary['average_score'] = round($summary['average_score'] / $summary['scored_count'], 2);
        }

        return $summary;
    }

    public function save($id, array $payload)
    {
        $row = $this->find($id);
        if (!$row) {
            return array(
                'success' => FALSE,
                'id' => $id,
                'message' => 'Data hasil tidak ditemukan.',
            );
        }

        if (($row['result_source'] ?? '') === 'moodle_sync') {
            return array(
                'success' => FALSE,
                'id' => $id,
                'message' => 'Hasil dari Moodle live bersifat read-only dari dashboard admin.',
            );
        }

        $data = $this->normalizePayload($payload, $row);
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->flushCache();

        return $this->dbResult($id);
    }

    public function exportRows(array $filters = array())
    {
        $rows = $this->all($filters);
        $exportRows = array();

        foreach ($rows as $row) {
            $exportRows[] = array(
                'session_code' => $row['session_code'] ?: '',
                'session_title' => $row['session_title'] ?: '',
                'subject_label' => $row['subject_label'] ?: '',
                'room_code' => $row['room_code'] ?: '',
                'room_name' => $row['room_name'] ?: '',
                'registration_number' => $row['registration_number'],
                'full_name' => $row['full_name'],
                'class_group' => $row['class_group'] ?: '',
                'session_group' => $row['session_group'] ?: '',
                'seat_number' => $row['seat_number'] ?: '',
                'attempt_status' => $row['attempt_status'],
                'result_source' => $row['result_source'] ?: '',
                'correct_answers' => (int) $row['correct_answers'],
                'wrong_answers' => (int) $row['wrong_answers'],
                'unanswered_answers' => (int) $row['unanswered_answers'],
                'score_raw' => $row['score_raw'] !== NULL ? (string) $row['score_raw'] : '',
                'score_final' => $row['score_final'] !== NULL ? (string) $row['score_final'] : '',
                'grade_label' => $row['grade_label'] ?: '',
                'passed_flag' => (int) $row['passed_flag'] === 1 ? '1' : '0',
                'published_at' => $row['published_at'] ?: '',
                'notes' => $row['notes'] ?: '',
            );
        }

        return $exportRows;
    }

    private function joinedQuery()
    {
        return $this->db
            ->select(
                'participant_result_snapshots.*, '.
                'participants.registration_number, participants.full_name, participants.class_group, participants.session_group, participants.seat_number, participants.moodle_username, '.
                'participants.status AS participant_status, '.
                'rooms.name AS room_name, rooms.code AS room_code, '.
                'exam_sessions.title AS session_title, exam_sessions.code AS session_code, exam_sessions.exam_date, exam_sessions.start_time, '.
                'exam_sessions.moodle_quiz_id, exam_sessions.moodle_quiz_name, exam_sessions.moodle_course_shortname, exam_sessions.moodle_course_fullname, '.
                'participant_runtime_statuses.login_state AS runtime_login_state, '.
                'participant_runtime_statuses.started_at AS runtime_started_at, '.
                'participant_runtime_statuses.submitted_at AS runtime_finished_at, '.
                'participant_runtime_statuses.notes AS runtime_notes'
            )
            ->from($this->table)
            ->join('participants', 'participants.id = participant_result_snapshots.participant_id')
            ->join('rooms', 'rooms.id = participant_result_snapshots.room_id', 'left')
            ->join('exam_sessions', 'exam_sessions.id = participant_result_snapshots.exam_session_id', 'left')
            ->join('participant_runtime_statuses', 'participant_runtime_statuses.participant_id = participants.id', 'left');
    }

    private function participantSyncSourceQuery()
    {
        return $this->db
            ->select(
                'participants.id, participants.room_id, participants.exam_session_id, participants.status AS participant_status, '.
                'exam_sessions.title AS session_title, '.
                'participant_runtime_statuses.login_state AS runtime_login_state, '.
                'participant_runtime_statuses.started_at AS runtime_started_at, '.
                'participant_runtime_statuses.submitted_at AS runtime_finished_at, '.
                'participant_runtime_statuses.notes AS runtime_notes'
            )
            ->from('participants')
            ->join('exam_sessions', 'exam_sessions.id = participants.exam_session_id', 'left')
            ->join('participant_runtime_statuses', 'participant_runtime_statuses.participant_id = participants.id', 'left');
    }

    private function enrichWithMoodle(array $rows)
    {
        if (empty($rows)) {
            return $rows;
        }

        $quizIds = array();
        $usernames = array();
        foreach ($rows as $row) {
            $quizId = (int) ($row['moodle_quiz_id'] ?? 0);
            $username = trim((string) ($row['moodle_username'] ?? ''));
            if ($quizId > 0 && $username !== '') {
                $quizIds[] = $quizId;
                $usernames[] = $username;
            }
        }

        $snapshot = $this->Moodle_integration_model->quizParticipationSnapshot($quizIds, $usernames);
        $passingScore = (float) app_setting($this->Setting_model->allKeyed(), 'passing_score', '75');

        foreach ($rows as &$row) {
            $row['result_origin'] = 'local';
            $quizId = (int) ($row['moodle_quiz_id'] ?? 0);
            $username = $this->normalizeUsername($row['moodle_username'] ?? '');
            if ($quizId < 1 || $username === '' || empty($snapshot['available'])) {
                continue;
            }

            $userExists = array_key_exists($username, $snapshot['users']);
            $attemptKey = $quizId.'|'.$username;
            $attempt = $snapshot['attempts'][$attemptKey] ?? NULL;

            if (!$userExists) {
                continue;
            }

            $row['result_source'] = 'moodle_sync';
            $row['result_origin'] = 'moodle';
            $row['subject_label'] = $row['moodle_quiz_name'] ?: $row['subject_label'];

            if (!$attempt) {
                $row['attempt_status'] = 'not_started';
                $row['score_raw'] = NULL;
                $row['score_final'] = NULL;
                $row['grade_label'] = NULL;
                $row['passed_flag'] = 0;
                $row['started_at'] = NULL;
                $row['finished_at'] = NULL;
                continue;
            }

            $scoreFinal = $attempt['final_grade'] !== NULL
                ? (float) $attempt['final_grade']
                : $this->scaledAttemptGrade($attempt);

            $row['attempt_status'] = $this->normalizeAttemptState($attempt['attempt_state']);
            $row['score_raw'] = $scoreFinal;
            $row['score_final'] = $scoreFinal;
            $row['grade_label'] = $scoreFinal !== NULL ? $this->defaultGradeLabel($scoreFinal) : NULL;
            $row['passed_flag'] = ($scoreFinal !== NULL && $scoreFinal >= $passingScore) ? 1 : 0;
            $row['started_at'] = !empty($attempt['time_start']) ? date('Y-m-d H:i:s', (int) $attempt['time_start']) : NULL;
            $row['finished_at'] = !empty($attempt['time_finish']) ? date('Y-m-d H:i:s', (int) $attempt['time_finish']) : NULL;
        }
        unset($row);

        return $rows;
    }

    private function applyAttemptStatusFilter(array $rows, $attemptStatus)
    {
        $attemptStatus = trim((string) $attemptStatus);
        if ($attemptStatus === '') {
            return $rows;
        }

        return array_values(array_filter($rows, static function ($row) use ($attemptStatus) {
            return (string) $row['attempt_status'] === $attemptStatus;
        }));
    }

    private function normalizePayload(array $payload, array $row)
    {
        $correct = max(0, (int) ($payload['correct_answers'] ?? 0));
        $wrong = max(0, (int) ($payload['wrong_answers'] ?? 0));
        $unanswered = max(0, (int) ($payload['unanswered_answers'] ?? 0));
        $scoreRaw = $this->calculateRawScore($correct, $wrong, $unanswered);

        $scoreFinalInput = trim((string) ($payload['score_final'] ?? ''));
        $scoreFinal = $scoreFinalInput !== ''
            ? round((float) $scoreFinalInput, 2)
            : $scoreRaw;

        $gradeLabel = strtoupper(trim((string) ($payload['grade_label'] ?? '')));
        if ($gradeLabel === '' && $scoreFinal !== NULL) {
            $gradeLabel = $this->defaultGradeLabel($scoreFinal);
        }

        $attemptStatus = $payload['attempt_status'] ?? $row['attempt_status'];
        $isPublished = (int) ($payload['is_published'] ?? 0) === 1;
        $publishedAt = $isPublished ? ($row['published_at'] ?: date('Y-m-d H:i:s')) : NULL;

        return array(
            'attempt_status' => $attemptStatus,
            'correct_answers' => $correct,
            'wrong_answers' => $wrong,
            'unanswered_answers' => $unanswered,
            'score_raw' => $scoreRaw,
            'score_final' => $scoreFinal,
            'grade_label' => $gradeLabel !== '' ? $gradeLabel : NULL,
            'passed_flag' => (int) ($payload['passed_flag'] ?? 0) === 1 ? 1 : 0,
            'published_at' => $publishedAt,
            'notes' => trim((string) ($payload['notes'] ?? '')) ?: NULL,
            'result_source' => 'manual',
            'finished_at' => in_array($attemptStatus, array('submitted', 'graded'), TRUE)
                ? ($row['finished_at'] ?: date('Y-m-d H:i:s'))
                : $row['finished_at'],
            'updated_at' => date('Y-m-d H:i:s'),
        );
    }

    private function calculateRawScore($correct, $wrong, $unanswered)
    {
        $total = $correct + $wrong + $unanswered;
        if ($total <= 0) {
            return NULL;
        }

        return round(($correct / $total) * 100, 2);
    }

    private function defaultGradeLabel($score)
    {
        if ($score >= 90) {
            return 'A';
        }
        if ($score >= 80) {
            return 'B';
        }
        if ($score >= 70) {
            return 'C';
        }
        if ($score >= 60) {
            return 'D';
        }

        return 'E';
    }

    private function defaultAttemptStatus(array $participant)
    {
        $runtimeState = $participant['runtime_login_state'] ?? '';
        if ($runtimeState === 'submitted' || ($participant['participant_status'] ?? '') === 'submitted') {
            return 'submitted';
        }
        if (in_array($runtimeState, array('logged_in', 'in_progress'), TRUE) || ($participant['participant_status'] ?? '') === 'in-room') {
            return 'in_progress';
        }

        return 'not_started';
    }

    private function normalizeAttemptState($attemptState)
    {
        switch ((string) $attemptState) {
            case 'finished':
                return 'graded';
            case 'overdue':
            case 'inprogress':
                return 'in_progress';
            case 'abandoned':
                return 'absent';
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

    private function dbResult($entityId)
    {
        $error = $this->db->error();

        if (!empty($error['code'])) {
            return array(
                'success' => FALSE,
                'id' => $entityId,
                'message' => $error['message'],
            );
        }

        return array(
            'success' => TRUE,
            'id' => $entityId,
            'message' => '',
        );
    }

    private function flushCache()
    {
        $this->resultCache = array();
    }
}
