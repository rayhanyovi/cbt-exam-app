<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_control extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Exam_activity_model');
        $this->load->model('Exam_session_model');
        $this->load->model('Moodle_integration_model');
        $this->load->library('Moodle_bridge_service');
    }

    public function index()
    {
        $settings = $this->Setting_model->allKeyed();
        $previousSettings = $settings;

        if ($this->input->method() === 'post') {
            $result = $this->handleUpdate($settings);
            if ($result['success']) {
                $this->session->set_flashdata('success', $result['message']);
                redirect('exam-control');
                return;
            }

            $this->session->set_flashdata('error', $result['message']);
            $settings = array_merge($settings, $this->payloadPreview());
        }

        $activeSessionId = (int) app_setting($settings, 'active_exam_session_id', '0');
        $activeSession = $activeSessionId > 0 ? $this->Exam_session_model->find($activeSessionId) : NULL;
        $activeQuiz = !empty($activeSession['moodle_quiz_id'])
            ? $this->Moodle_integration_model->quizDetails($activeSession['moodle_quiz_id'])
            : NULL;

        $this->render('exam_control/index', array(
            'page_title' => 'Kontrol Ujian',
            'settings' => $settings,
            'previous_settings' => $previousSettings,
            'activity_options' => $this->Exam_activity_model->options(),
            'session_options' => $this->Exam_session_model->options(array(
                'with_mapping_status' => TRUE,
            )),
            'moodle_ready' => $this->Moodle_integration_model->isInstalled(),
            'active_session' => $activeSession,
            'active_quiz' => $activeQuiz,
        ));
    }

    private function handleUpdate(array $settings)
    {
        $this->form_validation->set_rules('active_exam_activity_id', 'Kegiatan aktif', 'trim|integer');
        $this->form_validation->set_rules('active_exam_session_id', 'Sesi aktif', 'trim|integer');
        $this->form_validation->set_rules('current_token', 'Token', 'trim|max_length[30]');
        $this->form_validation->set_rules('anti_submit_minutes', 'Anti submit', 'trim|required|integer|greater_than_equal_to[0]');

        if (!$this->form_validation->run()) {
            return array(
                'success' => FALSE,
                'message' => validation_errors(' ', ' '),
            );
        }

        $payload = $this->payloadPreview();
        $activeSessionId = (int) $payload['active_exam_session_id'];
        $activeSession = $activeSessionId > 0 ? $this->Exam_session_model->find($activeSessionId) : NULL;
        if ($activeSessionId > 0 && !$activeSession) {
            return array(
                'success' => FALSE,
                'message' => 'Sesi aktif yang dipilih tidak ditemukan.',
            );
        }

        if ($activeSession && empty($activeSession['moodle_quiz_id'])) {
            return array(
                'success' => FALSE,
                'message' => 'Sesi aktif wajib dipetakan ke quiz Moodle dulu sebelum dijalankan.',
            );
        }

        $previousActiveSessionId = (int) app_setting($settings, 'active_exam_session_id', '0');
        $previousActiveSession = $previousActiveSessionId > 0 ? $this->Exam_session_model->find($previousActiveSessionId) : NULL;

        if ($activeSession && !$this->Moodle_integration_model->isInstalled()) {
            return array(
                'success' => FALSE,
                'message' => 'Moodle belum ter-install atau belum bisa diakses, jadi sesi aktif belum bisa dijalankan live.',
            );
        }

        if ($activeSession && !$this->syncActiveQuiz($activeSession, $payload)) {
            return array(
                'success' => FALSE,
                'message' => $this->moodle_bridge_service->lastError() ?: 'Gagal menerapkan token dan lock ke quiz Moodle aktif.',
            );
        }

        $previousQuizNeedsCleanup = $previousActiveSession
            && !empty($previousActiveSession['moodle_quiz_id'])
            && (!$activeSession || (int) $previousActiveSession['id'] !== (int) $activeSession['id']);

        if ($previousQuizNeedsCleanup) {
            $cleanup = $this->moodle_bridge_service->applyQuizAccess(
                (int) $previousActiveSession['moodle_quiz_id'],
                '',
                FALSE
            );

            if (!$cleanup['success']) {
                $this->Setting_model->upsertMany($payload);
                $this->recordRuntimeActivities($settings, $payload, $activeSession, TRUE);

                return array(
                    'success' => TRUE,
                    'message' => 'Kontrol ujian disimpan, tetapi quiz sebelumnya belum bisa dibersihkan otomatis: '.$cleanup['message'],
                );
            }
        }

        $this->Setting_model->upsertMany($payload);
        $this->recordRuntimeActivities($settings, $payload, $activeSession, FALSE);

        return array(
            'success' => TRUE,
            'message' => 'Kontrol ujian berhasil diperbarui dan disinkronkan ke Moodle.',
        );
    }

    private function syncActiveQuiz(array $activeSession, array $payload)
    {
        $result = $this->moodle_bridge_service->applyQuizAccess(
            (int) $activeSession['moodle_quiz_id'],
            $payload['current_token'],
            $payload['login_locked'] === '1'
        );

        return !empty($result['success']);
    }

    private function recordRuntimeActivities(array $before, array $after, array $activeSession = NULL, $cleanupWarning = FALSE)
    {
        $beforeToken = app_setting($before, 'current_token', '');
        $afterToken = $after['current_token'];
        if ($beforeToken !== $afterToken) {
            $this->recordActivity(
                'exam_control.publish_token',
                'Mengganti token global menjadi '.($afterToken !== '' ? $afterToken : 'kosong').'.'
            );
        }

        $beforeLock = setting_bool($before, 'login_locked');
        $afterLock = $after['login_locked'] === '1';
        if ($beforeLock !== $afterLock) {
            $this->recordActivity(
                'exam_control.toggle_lock',
                $afterLock
                    ? 'Mengaktifkan lock start attempt baru di Moodle.'
                    : 'Membuka lock start attempt baru di Moodle.'
            );
        }

        $beforeSessionId = (int) app_setting($before, 'active_exam_session_id', '0');
        $afterSessionId = (int) $after['active_exam_session_id'];
        if ($beforeSessionId !== $afterSessionId) {
            $this->recordActivity(
                'exam_control.activate_session',
                $activeSession
                    ? 'Mengaktifkan sesi '.$activeSession['title'].' sebagai sesi live.'
                    : 'Melepas sesi aktif dari kontrol live.'
            );
        }

        $message = 'Memperbarui kontrol ujian live.';
        if ($activeSession && !empty($activeSession['moodle_quiz_name'])) {
            $message .= ' Quiz Moodle: '.$activeSession['moodle_quiz_name'].'.';
        }
        if ($cleanupWarning) {
            $message .= ' Pembersihan quiz sebelumnya masih perlu dicek manual.';
        }

        $this->recordActivity('exam_control.update', $message);
    }

    private function payloadPreview()
    {
        return array(
            'active_exam_activity_id' => trim((string) $this->input->post('active_exam_activity_id', TRUE)),
            'active_exam_session_id' => trim((string) $this->input->post('active_exam_session_id', TRUE)),
            'current_token' => strtoupper(trim((string) $this->input->post('current_token', TRUE))),
            'token_visible' => $this->input->post('token_visible', TRUE) ? '1' : '0',
            'login_locked' => $this->input->post('login_locked', TRUE) ? '1' : '0',
            'resume_timer_enabled' => $this->input->post('resume_timer_enabled', TRUE) ? '1' : '0',
            'anti_submit_minutes' => trim((string) $this->input->post('anti_submit_minutes', TRUE)),
            'anti_newtab_enabled' => $this->input->post('anti_newtab_enabled', TRUE) ? '1' : '0',
            'runtime_notes' => trim((string) $this->input->post('runtime_notes', TRUE)),
        );
    }
}
