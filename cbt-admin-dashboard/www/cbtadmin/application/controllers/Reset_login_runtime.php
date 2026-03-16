<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reset_login_runtime extends App_Controller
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

        $this->render('reset_login/index', array(
            'page_title' => 'Reset Login',
            'rows' => $this->Participant_runtime_model->activeRows($filters),
            'summary' => $this->Participant_runtime_model->summary($filters),
            'is_admin_scope' => $this->isAdmin(),
        ));
    }

    public function run()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $filters = $this->scopeFilters();
        $participantIds = $this->selectedParticipantIds($filters);
        $reason = trim((string) $this->input->post('reason', TRUE));
        $result = $this->Participant_runtime_model->resetParticipants($participantIds, $this->currentUser['id'], $reason);

        if (!empty($result['success'])) {
            $count = count($participantIds);
            $this->recordActivity('reset_login.run', 'Menjalankan reset login untuk '.$count.' peserta.');
        }

        $type = !empty($result['success']) ? 'success' : 'error';
        $this->session->set_flashdata($type, $result['message']);
        redirect('reset-login');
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

    private function selectedParticipantIds(array $filters)
    {
        $mode = trim((string) $this->input->post('selection_mode', TRUE));

        if ($mode === 'all_active') {
            $rows = $this->Participant_runtime_model->activeRows($filters);
            return array_column($rows, 'id');
        }

        $ids = $this->input->post('participant_ids');
        if (!is_array($ids)) {
            return array();
        }

        $allowedRows = $this->Participant_runtime_model->activeRows($filters);
        $allowedIds = array_map('intval', array_column($allowedRows, 'id'));
        $requested = array_map('intval', $ids);

        return array_values(array_intersect($requested, $allowedIds));
    }
}
