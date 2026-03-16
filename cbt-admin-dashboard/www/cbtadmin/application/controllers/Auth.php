<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_user_model');
        $this->load->model('Activity_log_model');
    }

    public function index()
    {
        if ($this->session->userdata('admin_user')) {
            redirect('dashboard');
        }

        redirect('login');
    }

    public function login()
    {
        if ($this->session->userdata('admin_user')) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('identity', 'Email atau username', 'trim|required');
            $this->form_validation->set_rules('password', 'Password', 'trim|required');

            if ($this->form_validation->run()) {
                $identity = $this->input->post('identity', TRUE);
                $password = (string) $this->input->post('password', FALSE);
                $user = $this->Admin_user_model->findByIdentity($identity);

                if ($user && (int) $user['is_active'] === 1 && password_verify($password, $user['password_hash'])) {
                    $sessionPayload = array(
                        'id' => $user['id'],
                        'full_name' => $user['full_name'],
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'room_id' => $user['room_id'],
                        'room_name' => $user['room_name'] ?? '',
                        'room_code' => $user['room_code'] ?? '',
                    );

                    $this->session->set_userdata('admin_user', $sessionPayload);
                    $this->Admin_user_model->touchLastLogin($user['id']);
                    $this->Activity_log_model->create($user['id'], 'auth.login', 'Masuk ke dashboard CBT Admin.');

                    redirect('dashboard');
                    return;
                }

                $this->session->set_flashdata('error', 'Email atau password belum cocok.');
            }
        }

        $this->renderPublic('auth/login', array(
            'page_title' => 'Masuk',
            'default_admin_email' => getenv('CBTADMIN_DEFAULT_ADMIN_EMAIL') ?: 'admin@cbt.local',
            'default_admin_username' => getenv('CBTADMIN_DEFAULT_ADMIN_USERNAME') ?: $this->defaultAdminUsername(),
        ));
    }

    public function logout()
    {
        $adminUser = $this->session->userdata('admin_user');
        if ($adminUser) {
            $this->Activity_log_model->create($adminUser['id'], 'auth.logout', 'Keluar dari dashboard CBT Admin.');
        }

        $this->session->unset_userdata('admin_user');
        $this->session->set_flashdata('success', 'Sesi berhasil ditutup.');
        redirect('login');
    }

    private function defaultAdminUsername()
    {
        $email = getenv('CBTADMIN_DEFAULT_ADMIN_EMAIL') ?: 'admin@cbt.local';
        $identity = strtolower(trim((string) strstr($email, '@', TRUE)));
        if ($identity === '') {
            return 'admin';
        }

        $username = preg_replace('/[^a-z0-9]+/', '.', $identity);
        $username = trim($username, '.');

        return $username ?: 'admin';
    }
}
