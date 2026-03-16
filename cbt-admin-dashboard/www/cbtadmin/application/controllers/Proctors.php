<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proctors extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Admin_user_model');
        $this->load->model('Room_model');
    }

    public function index()
    {
        $this->render('proctors/index', array(
            'page_title' => 'Admin Ruang',
            'proctors' => $this->Admin_user_model->allRoomAdmins(),
        ));
    }

    public function create()
    {
        $proctor = $this->defaultProctor();

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Admin_user_model->saveRoomAdmin($this->payload());

            if ($result['success']) {
                $this->recordActivity('proctors.create', 'Menambah admin ruang '.$this->input->post('full_name', TRUE).'.');
                $this->session->set_flashdata('success', 'Admin ruang baru berhasil disimpan.');
                redirect('proctors');
                return;
            }

            $this->session->set_flashdata('error', 'Admin ruang belum bisa disimpan: '.$result['message']);
        }

        $this->render('proctors/form', array(
            'page_title' => 'Tambah Admin Ruang',
            'proctor' => $proctor,
            'room_options' => $this->Room_model->options(),
            'form_action' => site_url('proctors/create'),
            'password_required' => TRUE,
        ));
    }

    public function edit($id)
    {
        $proctor = $this->Admin_user_model->find($id);
        if (!$proctor || $proctor['role'] !== 'proctor') {
            show_404();
        }

        if ($this->input->method() === 'post' && $this->isValid(FALSE)) {
            $result = $this->Admin_user_model->saveRoomAdmin($this->payload(), $id);

            if ($result['success']) {
                $this->recordActivity('proctors.update', 'Memperbarui admin ruang '.$this->input->post('full_name', TRUE).'.');
                $this->session->set_flashdata('success', 'Perubahan admin ruang berhasil disimpan.');
                redirect('proctors');
                return;
            }

            $this->session->set_flashdata('error', 'Admin ruang belum bisa diperbarui: '.$result['message']);
        }

        $this->render('proctors/form', array(
            'page_title' => 'Edit Admin Ruang',
            'proctor' => $proctor,
            'room_options' => $this->Room_model->options(),
            'form_action' => site_url('proctors/'.$id.'/edit'),
            'password_required' => FALSE,
        ));
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $proctor = $this->Admin_user_model->find($id);
        if (!$proctor || $proctor['role'] !== 'proctor') {
            show_404();
        }

        $result = $this->Admin_user_model->delete($id);

        if ($result['success']) {
            $this->recordActivity('proctors.delete', 'Menghapus admin ruang '.$proctor['full_name'].'.');
            $this->session->set_flashdata('success', 'Admin ruang berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Admin ruang belum bisa dihapus: '.$result['message']);
        }

        redirect('proctors');
    }

    private function isValid($passwordRequired = TRUE)
    {
        $this->form_validation->set_rules('full_name', 'Nama lengkap', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('username', 'Username login', 'trim|required|max_length[60]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[190]');
        $this->form_validation->set_rules('room_id', 'Ruangan', 'trim|required|integer');

        if ($passwordRequired) {
            $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
        } elseif (trim((string) $this->input->post('password', FALSE)) !== '') {
            $this->form_validation->set_rules('password', 'Password', 'trim|min_length[8]');
        }

        return $this->form_validation->run();
    }

    private function payload()
    {
        return array(
            'full_name' => $this->input->post('full_name', TRUE),
            'username' => $this->input->post('username', TRUE),
            'email' => $this->input->post('email', TRUE),
            'room_id' => $this->input->post('room_id', TRUE),
            'password' => trim((string) $this->input->post('password', FALSE)),
            'is_active' => $this->input->post('is_active', TRUE) ? 1 : 0,
        );
    }

    private function defaultProctor()
    {
        return array(
            'full_name' => '',
            'username' => '',
            'email' => '',
            'room_id' => '',
            'is_active' => 1,
        );
    }
}
