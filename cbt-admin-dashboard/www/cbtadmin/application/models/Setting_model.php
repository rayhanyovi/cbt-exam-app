<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model
{
    protected $table = 'settings';

    public function allKeyed()
    {
        $rows = $this->db
            ->order_by('setting_key', 'ASC')
            ->get($this->table)
            ->result_array();

        $settings = array();
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        return $settings;
    }

    public function value($key, $default = '')
    {
        $row = $this->db
            ->select('setting_value')
            ->where('setting_key', $key)
            ->limit(1)
            ->get($this->table)
            ->row_array();

        return $row ? $row['setting_value'] : $default;
    }

    public function upsertMany(array $settings)
    {
        foreach ($settings as $key => $value) {
            $exists = $this->db
                ->select('setting_key')
                ->where('setting_key', $key)
                ->get($this->table)
                ->row_array();

            $payload = array(
                'setting_key' => $key,
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s'),
            );

            if ($exists) {
                $this->db->where('setting_key', $key)->update($this->table, $payload);
            } else {
                $this->db->insert($this->table, $payload);
            }
        }
    }

    public function upsert($key, $value)
    {
        $this->upsertMany(array($key => $value));
    }
}
