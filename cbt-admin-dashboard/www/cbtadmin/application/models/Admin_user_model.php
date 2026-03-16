<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_user_model extends CI_Model
{
    protected $table = 'admin_users';

    public function findByIdentity($identity)
    {
        $normalized = strtolower(trim($identity));
        $sql = 'SELECT admin_users.*, rooms.name AS room_name, rooms.code AS room_code
            FROM '.$this->table.'
            LEFT JOIN rooms ON rooms.id = admin_users.room_id
            WHERE LOWER(admin_users.email) = ? OR LOWER(admin_users.username) = ?
            LIMIT 1';

        return $this->db->query($sql, array($normalized, $normalized))->row_array();
    }

    public function find($id)
    {
        return $this->db
            ->select('admin_users.*, rooms.name AS room_name, rooms.code AS room_code')
            ->from($this->table)
            ->join('rooms', 'rooms.id = admin_users.room_id', 'left')
            ->where('admin_users.id', $id)
            ->limit(1)
            ->get()
            ->row_array();
    }

    public function allRoomAdmins(array $filters = array())
    {
        $query = $this->db
            ->select('admin_users.*, rooms.name AS room_name, rooms.code AS room_code')
            ->from($this->table)
            ->join('rooms', 'rooms.id = admin_users.room_id', 'left')
            ->where('admin_users.role', 'proctor')
            ->order_by('rooms.code', 'ASC')
            ->order_by('admin_users.full_name', 'ASC');

        if (array_key_exists('room_id', $filters)) {
            $query->where('admin_users.room_id', (int) $filters['room_id']);
        }

        return $query
            ->get()
            ->result_array();
    }

    public function saveRoomAdmin(array $payload, $id = NULL)
    {
        $now = date('Y-m-d H:i:s');
        $data = array(
            'full_name' => trim($payload['full_name']),
            'username' => strtolower(trim($payload['username'])),
            'email' => strtolower(trim($payload['email'])),
            'role' => 'proctor',
            'room_id' => !empty($payload['room_id']) ? (int) $payload['room_id'] : NULL,
            'is_active' => !empty($payload['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );

        if (!empty($payload['password'])) {
            $data['password_hash'] = password_hash($payload['password'], PASSWORD_DEFAULT);
        }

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

    public function roleLabel($role)
    {
        $map = array(
            'superadmin' => 'Super Admin',
            'admin' => 'Administrator',
            'proctor' => 'Admin Ruang',
        );

        return $map[$role] ?? ucfirst($role);
    }

    public function auditOptions()
    {
        $rows = $this->db
            ->select('id, full_name, username, role')
            ->from($this->table)
            ->order_by('role', 'ASC')
            ->order_by('full_name', 'ASC')
            ->get()
            ->result_array();

        $options = array('' => 'Semua operator');
        foreach ($rows as $row) {
            $options[$row['id']] = $row['full_name'].' ('.$row['username'].' | '.role_label($row['role']).')';
        }

        return $options;
    }

    public function touchLastLogin($userId)
    {
        return $this->db
            ->where('id', $userId)
            ->update($this->table, array(
                'last_login_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ));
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
