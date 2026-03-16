<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Moodle_integration extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Moodle_integration_model');
        $this->load->library('Moodle_maintenance_service');
    }

    public function index()
    {
        $snapshot = $this->Moodle_integration_model->snapshot();
        $maintenance = $this->moodle_maintenance_service->snapshot();

        $this->render('moodle_integration/index', array(
            'page_title' => 'Moodle Integration',
            'snapshot' => $snapshot,
            'maintenance' => $maintenance,
            'moodle_status' => moodle_path_status(MOODLE_MOUNT_PATH),
            'moodledata_status' => moodle_path_status(MOODLEDATA_MOUNT_PATH),
        ));
    }

    public function purge_caches()
    {
        $this->handleMaintenanceAction(
            array($this->moodle_maintenance_service, 'purgeCaches'),
            'moodle_integration.purge_caches'
        );
    }

    public function delete_caches()
    {
        $this->handleMaintenanceAction(
            array($this->moodle_maintenance_service, 'deleteCaches'),
            'moodle_integration.delete_caches'
        );
    }

    private function handleMaintenanceAction(callable $handler, $activityAction)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $result = call_user_func($handler);

        if (!empty($result['success'])) {
            $summary = $result['details'];
            $this->recordActivity(
                $activityAction,
                'Menjalankan '.$summary['mode'].' cache Moodle. File: '.$summary['cleared_files'].', direktori: '.$summary['cleared_dirs'].'.'
            );
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->recordActivity(
                $activityAction,
                'Mencoba menjalankan maintenance cache Moodle, tetapi belum berhasil sempurna.'
            );
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('moodle-integration');
    }
}
