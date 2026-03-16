<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Participant_model extends CI_Model
{
    protected $table = 'participants';

    public function all(array $filters = array())
    {
        $query = $this->db
            ->select(
                'participants.*, rooms.name AS room_name, rooms.code AS room_code, '.
                'exam_sessions.title AS session_title, exam_sessions.code AS session_code'
            )
            ->from($this->table)
            ->join('rooms', 'rooms.id = participants.room_id', 'left')
            ->join('exam_sessions', 'exam_sessions.id = participants.exam_session_id', 'left')
            ->order_by('participants.full_name', 'ASC');

        if (!empty($filters['room_id'])) {
            $query->where('participants.room_id', (int) $filters['room_id']);
        }

        if (!empty($filters['exam_session_id'])) {
            $query->where('participants.exam_session_id', (int) $filters['exam_session_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('participants.status', $filters['status']);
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

    public function findByRegistrationNumber($registrationNumber)
    {
        return $this->db
            ->where('registration_number', trim((string) $registrationNumber))
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

    public function save(array $payload, $id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $payload = $this->normalizePayload($payload);
        $payload['updated_at'] = $now;
        $payload['room_id'] = $payload['room_id'] ?: NULL;
        $payload['exam_session_id'] = $payload['exam_session_id'] ?: NULL;
        $payload['email'] = $payload['email'] ?: NULL;
        $payload['gender'] = $payload['gender'] ?: NULL;

        if ($id) {
            $this->db->where('id', $id)->update($this->table, $payload);
            $entityId = $id;
        } else {
            $payload['created_at'] = $now;
            $this->db->insert($this->table, $payload);
            $entityId = $this->db->insert_id();
        }

        if ($entityId) {
            $this->load->model('Participant_runtime_model');
            $this->Participant_runtime_model->syncParticipant(
                $entityId,
                $payload['room_id'],
                $payload['exam_session_id']
            );

            $this->load->model('Participant_result_model');
            $this->Participant_result_model->syncParticipant(
                $entityId,
                $payload['room_id'],
                $payload['exam_session_id']
            );
        }

        return $this->dbResult($entityId);
    }

    public function delete($id)
    {
        $this->db->where('id', $id)->delete($this->table);
        return $this->dbResult($id);
    }

    public function moodleExportRows(array $filters = array())
    {
        $rows = $this->all($filters);
        $exportRows = array();

        foreach ($rows as $row) {
            $name = $this->splitName($row['full_name']);
            $exportRows[] = array(
                'username' => $row['moodle_username'],
                'password' => $row['initial_password'],
                'firstname' => $name['firstname'],
                'lastname' => $name['lastname'],
                'email' => $row['email'] ?: '',
                'idnumber' => $row['registration_number'],
                'department' => $row['class_group'] ?: '',
                'institution' => $row['school_origin'] ?: '',
                'city' => $row['session_group'] ?: '',
            );
        }

        return $exportRows;
    }

    private function normalizePayload(array $payload)
    {
        $payload['class_group'] = trim((string) ($payload['class_group'] ?? ''));
        $payload['session_group'] = trim((string) ($payload['session_group'] ?? ''));
        $payload['seat_number'] = trim((string) ($payload['seat_number'] ?? ''));
        $payload['moodle_username'] = $payload['moodle_username'] !== ''
            ? strtolower(trim((string) $payload['moodle_username']))
            : $this->defaultMoodleUsername($payload['registration_number']);
        $payload['initial_password'] = $payload['initial_password'] !== ''
            ? trim((string) $payload['initial_password'])
            : $this->defaultInitialPassword($payload['registration_number']);

        return $payload;
    }

    private function defaultMoodleUsername($registrationNumber)
    {
        $value = strtolower(trim((string) $registrationNumber));
        $value = preg_replace('/[^a-z0-9]+/', '.', $value);
        $value = trim($value, '.');

        return $value ?: 'peserta';
    }

    private function defaultInitialPassword($registrationNumber)
    {
        $value = preg_replace('/[^0-9A-Za-z]/', '', strtoupper((string) $registrationNumber));
        $value = $value !== '' ? $value : 'PESERTA';

        return 'CBT'.substr($value, -4);
    }

    private function splitName($fullName)
    {
        $clean = trim((string) $fullName);
        if ($clean === '') {
            return array(
                'firstname' => 'Peserta',
                'lastname' => 'CBT',
            );
        }

        $parts = preg_split('/\s+/', $clean);
        if (count($parts) === 1) {
            return array(
                'firstname' => $parts[0],
                'lastname' => 'CBT',
            );
        }

        $firstname = array_shift($parts);
        $lastname = implode(' ', $parts);

        return array(
            'firstname' => $firstname,
            'lastname' => $lastname,
        );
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
