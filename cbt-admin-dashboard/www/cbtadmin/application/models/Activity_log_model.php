<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model
{
    protected $table = 'activity_logs';

    public function create($adminUserId, $action, $description)
    {
        return $this->db->insert($this->table, array(
            'admin_user_id' => $adminUserId,
            'action' => $action,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function recent($limit = 8, $adminUserId = NULL)
    {
        $query = $this->db
            ->select('activity_logs.*, admin_users.full_name')
            ->from($this->table)
            ->join('admin_users', 'admin_users.id = activity_logs.admin_user_id', 'left')
            ->order_by('activity_logs.created_at', 'DESC')
            ->limit($limit);

        if ($adminUserId) {
            $query->where('activity_logs.admin_user_id', $adminUserId);
        }

        return $query
            ->get()
            ->result_array();
    }

    public function all(array $filters = array(), $limit = 200)
    {
        $query = $this->db
            ->select('activity_logs.*, admin_users.full_name, admin_users.username, admin_users.role')
            ->from($this->table)
            ->join('admin_users', 'admin_users.id = activity_logs.admin_user_id', 'left');

        $query = $this->applyFilters($query, $filters)
            ->order_by('activity_logs.created_at', 'DESC');

        if ($limit !== NULL) {
            $query->limit((int) $limit);
        }

        return $query
            ->get()
            ->result_array();
    }

    public function exportRows(array $filters = array(), $limit = 5000)
    {
        $rows = $this->all($filters, $limit);
        $exportRows = array();

        foreach ($rows as $row) {
            $exportRows[] = array(
                'created_at' => $row['created_at'],
                'action' => $row['action'],
                'description' => $row['description'],
                'operator_name' => $row['full_name'] ?: 'System',
                'operator_username' => $row['username'] ?: '',
                'operator_role' => $row['role'] ?: '',
            );
        }

        return $exportRows;
    }

    private function applyFilters(CI_DB_query_builder $query, array $filters = array())
    {
        if (!empty($filters['admin_user_id'])) {
            $query->where('activity_logs.admin_user_id', (int) $filters['admin_user_id']);
        }

        if (!empty($filters['action_keyword'])) {
            $query->like('activity_logs.action', $filters['action_keyword']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('DATE(activity_logs.created_at) >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('DATE(activity_logs.created_at) <=', $filters['date_to']);
        }

        return $query;
    }
}
