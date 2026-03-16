<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_session_model extends CI_Model
{
    protected $table = 'exam_sessions';

    public function all(array $filters = array())
    {
        $query = $this->db
            ->select('exam_sessions.*, rooms.name AS room_name, rooms.code AS room_code')
            ->from($this->table)
            ->join('rooms', 'rooms.id = exam_sessions.room_id', 'left')
            ->order_by('exam_sessions.exam_date', 'ASC')
            ->order_by('exam_sessions.start_time', 'ASC');

        if (!empty($filters['room_id'])) {
            $query->where('exam_sessions.room_id', (int) $filters['room_id']);
        }

        if (!empty($filters['require_moodle_mapping'])) {
            $query->where('exam_sessions.moodle_quiz_id IS NOT NULL', NULL, FALSE);
        }

        if (!empty($filters['status'])) {
            $query->where('exam_sessions.status', $filters['status']);
        }

        return $query
            ->get()
            ->result_array();
    }

    public function find($id)
    {
        return $this->db
            ->where('id', $id)
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

    public function findByCode($code)
    {
        return $this->db
            ->where('code', strtoupper(trim((string) $code)))
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

    public function options(array $filters = array())
    {
        $options = array('' => 'Pilih sesi ujian');
        foreach ($this->all($filters) as $session) {
            $label = $session['code'].' - '.$session['title'];
            if (!empty($filters['with_mapping_status'])) {
                $label .= !empty($session['moodle_quiz_id'])
                    ? ' | Moodle: '.($session['moodle_quiz_name'] ?: '#'.$session['moodle_quiz_id'])
                    : ' | Belum dipetakan';
            }

            $options[$session['id']] = $label;
        }

        return $options;
    }

    public function save(array $payload, $id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $payload['updated_at'] = $now;
        $payload['room_id'] = $payload['room_id'] ?: NULL;
        $payload['moodle_course_id'] = $payload['moodle_course_id'] ?: NULL;
        $payload['moodle_quiz_id'] = $payload['moodle_quiz_id'] ?: NULL;
        $payload['moodle_course_shortname'] = $payload['moodle_course_shortname'] ?: NULL;
        $payload['moodle_course_fullname'] = $payload['moodle_course_fullname'] ?: NULL;
        $payload['moodle_quiz_name'] = $payload['moodle_quiz_name'] ?: NULL;

        if ($id) {
            $this->db->where('id', $id)->update($this->table, $payload);
            $entityId = $id;
        } else {
            $payload['created_at'] = $now;
            $this->db->insert($this->table, $payload);
            $entityId = $this->db->insert_id();
        }

        return $this->dbResult($entityId);
    }

    public function delete($id)
    {
        $this->db->where('id', $id)->delete($this->table);
        return $this->dbResult($id);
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
}
