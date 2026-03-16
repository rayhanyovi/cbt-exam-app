<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_Controller extends CI_Controller
{
    protected $sharedData = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->sharedData['site_settings'] = $this->Setting_model->allKeyed();
        $this->sharedData['app_name'] = APP_NAME;
        $this->sharedData['page_title'] = APP_NAME;
    }

    protected function renderPublic($view, array $data = array())
    {
        $payload = array_merge($this->sharedData, $data);
        $payload['view'] = $view;
        $this->load->view('layouts/auth', $payload);
    }
}

class App_Controller extends CI_Controller
{
    protected $sharedData = array();
    protected $currentUser = array();

    public function __construct()
    {
        parent::__construct();

        $adminUser = $this->session->userdata('admin_user');
        if (!$adminUser || empty($adminUser['id'])) {
            redirect('login');
        }

        $this->load->model('Admin_user_model');
        $this->load->model('Setting_model');
        $this->load->model('Activity_log_model');
        $freshUser = $this->Admin_user_model->find($adminUser['id']);

        if (!$freshUser || (int) $freshUser['is_active'] !== 1) {
            $this->session->unset_userdata('admin_user');
            $this->session->set_flashdata('error', 'Sesi Anda sudah tidak aktif. Silakan login lagi.');
            redirect('login');
        }

        $this->currentUser = $this->sessionPayload($freshUser);
        $this->session->set_userdata('admin_user', $this->currentUser);

        $this->sharedData['site_settings'] = $this->Setting_model->allKeyed();
        $this->sharedData['current_user'] = $this->currentUser;
        $this->sharedData['app_name'] = APP_NAME;
        $this->sharedData['page_title'] = APP_NAME;
    }

    protected function render($view, array $data = array())
    {
        $payload = array_merge($this->sharedData, $data);
        $payload['view'] = $view;
        $this->load->view('layouts/app', $payload);
    }

    protected function renderPrint($view, array $data = array())
    {
        $payload = array_merge($this->sharedData, $data);
        $payload['view'] = $view;
        $this->load->view('layouts/print', $payload);
    }

    protected function recordActivity($action, $description)
    {
        $this->Activity_log_model->create(
            $this->currentUser['id'] ?? NULL,
            $action,
            $description
        );
    }

    protected function requireRoles(array $roles)
    {
        if (!in_array($this->currentUser['role'] ?? '', $roles, TRUE)) {
            $this->session->set_flashdata('error', 'Akses untuk menu ini dibatasi sesuai peran pengguna.');
            redirect('dashboard');
        }
    }

    protected function isAdmin()
    {
        return in_array($this->currentUser['role'] ?? '', array('superadmin', 'admin'), TRUE);
    }

    private function sessionPayload(array $user)
    {
        return array(
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'room_id' => $user['room_id'],
            'room_name' => $user['room_name'] ?? '',
            'room_code' => $user['room_code'] ?? '',
        );
    }
}
