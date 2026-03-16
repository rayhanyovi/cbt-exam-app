<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_logs extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Activity_log_model');
        $this->load->model('Admin_user_model');
    }

    public function index()
    {
        $filters = $this->filtersFromInput();

        $this->render('activity_logs/index', array(
            'page_title' => 'Audit Log',
            'logs' => $this->Activity_log_model->all($filters),
            'filters' => $filters,
            'admin_options' => $this->Admin_user_model->auditOptions(),
        ));
    }

    public function export_csv()
    {
        $filters = $this->filtersFromInput();
        $rows = $this->Activity_log_model->exportRows($filters);

        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Belum ada audit log yang cocok dengan filter export.');
            redirect('activity-logs');
            return;
        }

        $filename = 'audit-log-'.date('Ymd-His').'.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $handle = fopen('php://output', 'w');
        fputcsv($handle, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        $this->recordActivity('activity_logs.export_csv', 'Mengunduh audit log CSV.');
        exit;
    }

    private function filtersFromInput()
    {
        return array(
            'action_keyword' => trim((string) $this->input->get('action_keyword', TRUE)),
            'admin_user_id' => trim((string) $this->input->get('admin_user_id', TRUE)),
            'date_from' => trim((string) $this->input->get('date_from', TRUE)),
            'date_to' => trim((string) $this->input->get('date_to', TRUE)),
        );
    }
}
