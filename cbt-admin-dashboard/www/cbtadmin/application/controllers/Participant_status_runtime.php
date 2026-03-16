<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Participant_status_runtime extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin', 'proctor'));
        $this->load->model('Participant_runtime_model');
    }

    public function index()
    {
        $filters = $this->scopeFilters();

        $this->render('participant_status/index', array(
            'page_title' => 'Status Peserta',
            'rows' => $this->Participant_runtime_model->monitorRows($filters),
            'summary' => $this->Participant_runtime_model->summary($filters),
            'state_options' => $this->stateOptions(),
            'is_admin_scope' => $this->isAdmin(),
        ));
    }

    public function state($participantId)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $row = $this->scopedParticipant($participantId);
        $loginState = trim((string) $this->input->post('login_state', TRUE));
        $notes = trim((string) $this->input->post('notes', TRUE));

        if (!array_key_exists($loginState, $this->stateOptions())) {
            $this->session->set_flashdata('error', 'Status runtime yang dipilih belum valid.');
            redirect('participant-status');
            return;
        }

        $result = $this->Participant_runtime_model->transitionState($row['id'], $loginState, $this->currentUser['id'], $notes);
        if (!empty($result['success'])) {
            $this->recordActivity('participant_status.state', 'Mengubah status peserta '.$row['full_name'].' ke '.login_state_label($loginState).'.');
        }
        $this->flashFromResult($result);
        redirect('participant-status');
    }

    public function block($participantId)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $row = $this->scopedParticipant($participantId);
        $result = $this->Participant_runtime_model->block($row['id'], $this->currentUser['id']);
        if (!empty($result['success'])) {
            $this->recordActivity('participant_status.block', 'Memblokir peserta '.$row['full_name'].'.');
        }
        $this->flashFromResult($result);
        redirect('participant-status');
    }

    public function unblock($participantId)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $row = $this->scopedParticipant($participantId);
        $result = $this->Participant_runtime_model->unblock($row['id'], $this->currentUser['id']);
        if (!empty($result['success'])) {
            $this->recordActivity('participant_status.unblock', 'Membuka blokir peserta '.$row['full_name'].'.');
        }
        $this->flashFromResult($result);
        redirect('participant-status');
    }

    public function history($participantId)
    {
        $row = $this->scopedParticipant($participantId);

        $this->render('participant_status/history', array(
            'page_title' => 'Riwayat Peserta',
            'participant' => $row,
            'events' => $this->Participant_runtime_model->history($row['id']),
        ));
    }

    private function scopeFilters()
    {
        $filters = array();

        if (($this->currentUser['role'] ?? '') === 'proctor') {
            $filters['room_id'] = !empty($this->currentUser['room_id'])
                ? (int) $this->currentUser['room_id']
                : -1;
        }

        return $filters;
    }

    private function scopedParticipant($participantId)
    {
        $row = $this->Participant_runtime_model->findByParticipant((int) $participantId);
        if (!$row) {
            show_404();
        }

        if (($this->currentUser['role'] ?? '') === 'proctor' && (int) $row['room_id'] !== (int) ($this->currentUser['room_id'] ?? 0)) {
            show_404();
        }

        return $row;
    }

    private function stateOptions()
    {
        return array(
            'not_started' => 'Belum Login',
            'logged_in' => 'Sudah Login',
            'in_progress' => 'Sedang Mengerjakan',
            'submitted' => 'Sudah Submit',
            'reset_pending' => 'Perlu Reset',
            'logged_out' => 'Logout',
        );
    }

    private function flashFromResult(array $result)
    {
        $type = !empty($result['success']) ? 'success' : 'error';
        $this->session->set_flashdata($type, $result['message']);
    }
}
