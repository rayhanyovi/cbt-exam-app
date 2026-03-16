<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
    }

    public function index()
    {
        $settings = $this->Setting_model->allKeyed();

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('site_name', 'Nama aplikasi', 'trim|required|max_length[120]');
            $this->form_validation->set_rules('school_name', 'Nama instansi', 'trim|required|max_length[150]');
            $this->form_validation->set_rules('moodle_base_url', 'URL Moodle', 'trim|required');
            $this->form_validation->set_rules('contact_email', 'Email kontak', 'trim|valid_email|max_length[190]');
            $this->form_validation->set_rules('support_phone', 'Nomor kontak', 'trim|max_length[60]');
            $this->form_validation->set_rules('timezone', 'Timezone', 'trim|required|max_length[120]');

            if ($this->form_validation->run()) {
                $payload = array(
                    'site_name' => trim($this->input->post('site_name', TRUE)),
                    'school_name' => trim($this->input->post('school_name', TRUE)),
                    'moodle_base_url' => trim($this->input->post('moodle_base_url', TRUE)),
                    'contact_email' => trim($this->input->post('contact_email', TRUE)),
                    'support_phone' => trim($this->input->post('support_phone', TRUE)),
                    'timezone' => trim($this->input->post('timezone', TRUE)),
                    'notes' => trim($this->input->post('notes', TRUE)),
                );

                $this->Setting_model->upsertMany($payload);
                $this->recordActivity('settings.update', 'Memperbarui pengaturan dasar server CBT.');
                $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan.');
                redirect('settings');
                return;
            }
        }

        $this->render('settings/index', array(
            'page_title' => 'Pengaturan',
            'settings' => $settings,
            'moodle_status' => moodle_path_status(MOODLE_MOUNT_PATH),
            'moodledata_status' => moodle_path_status(MOODLEDATA_MOUNT_PATH),
        ));
    }
}
