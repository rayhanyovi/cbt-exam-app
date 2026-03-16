<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_activity_model extends CI_Model
{
    protected $table = 'exam_activities';

    public function all()
    {
        return $this->db
            ->order_by('status', 'ASC')
            ->order_by('starts_on', 'DESC')
            ->order_by('title', 'ASC')
            ->get($this->table)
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

    public function options()
    {
        $options = array('' => 'Pilih kegiatan ujian');
        foreach ($this->all() as $activity) {
            $options[$activity['id']] = $activity['code'].' - '.$activity['title'];
        }

        return $options;
    }

    public function save(array $payload, $id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $data = array(
            'code' => strtoupper(trim($payload['code'])),
            'title' => trim($payload['title']),
            'description' => trim($payload['description']),
            'academic_year' => trim($payload['academic_year']),
            'starts_on' => $payload['starts_on'] ?: NULL,
            'ends_on' => $payload['ends_on'] ?: NULL,
            'status' => $payload['status'],
            'notes' => trim($payload['notes']),
            'updated_at' => $now,
        );

        if ($id) {
            $this->db->where('id', $id)->update($this->table, $data);
            $entityId = $id;
        } else {
            $data['created_at'] = $now;
            $this->db->insert($this->table, $data);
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
