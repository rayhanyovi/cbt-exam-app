<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Room_model extends CI_Model
{
    protected $table = 'rooms';

    public function all(array $filters = array())
    {
        $query = $this->db
            ->order_by('code', 'ASC');

        if (array_key_exists('id', $filters)) {
            $query->where('id', (int) $filters['id']);
        }

        return $query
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

    public function findByCode($code)
    {
        $normalized = strtoupper(trim((string) $code));

        return $this->db
            ->where('code', $normalized)
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

    public function options(array $filters = array())
    {
        $options = array('' => 'Pilih ruangan');
        foreach ($this->all($filters) as $room) {
            $options[$room['id']] = $room['code'].' - '.$room['name'];
        }

        return $options;
    }

    public function save(array $payload, $id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $payload = $this->normalizePayload($payload);
        $payload['updated_at'] = $now;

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

    private function normalizePayload(array $payload)
    {
        $payload['proctor_login_code'] = $payload['proctor_login_code'] !== ''
            ? strtoupper(trim($payload['proctor_login_code']))
            : strtoupper(trim($payload['code']));

        $payload['proctor_passcode'] = $payload['proctor_passcode'] !== ''
            ? strtoupper(trim($payload['proctor_passcode']))
            : $this->defaultPasscode($payload['code']);

        return $payload;
    }

    private function defaultPasscode($code)
    {
        $prefix = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string) $code));
        $prefix = substr($prefix, 0, 4);
        if ($prefix === '') {
            $prefix = 'ROOM';
        }

        return $prefix.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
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
