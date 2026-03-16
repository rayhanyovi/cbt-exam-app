<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->model('Exam_activity_model');
        $this->load->model('Exam_session_model');
    }

    public function index()
    {
        $settings = $this->Setting_model->allKeyed();
        $summary = $this->Dashboard_model->summary($this->currentUser);
        $upcomingSessions = $this->Dashboard_model->upcomingSessions(5, $this->currentUser);
        $recentLogs = $this->currentUser['role'] === 'proctor'
            ? $this->Activity_log_model->recent(8, $this->currentUser['id'])
            : $this->Activity_log_model->recent();
        $currentActivity = $this->currentActivity($settings);
        $currentSession = $this->currentSession($settings);

        $this->render('dashboard/index', array(
            'page_title' => 'Dashboard',
            'summary' => $summary,
            'upcoming_sessions' => $upcomingSessions,
            'recent_logs' => $recentLogs,
            'current_activity' => $currentActivity,
            'current_session' => $currentSession,
            'runtime_settings' => $settings,
            'moodle_status' => moodle_path_status(MOODLE_MOUNT_PATH),
            'moodledata_status' => moodle_path_status(MOODLEDATA_MOUNT_PATH),
        ));
    }

    private function currentActivity(array $settings)
    {
        $activityId = (int) app_setting($settings, 'active_exam_activity_id', '0');
        if ($activityId < 1) {
            return NULL;
        }

        return $this->Exam_activity_model->find($activityId);
    }

    private function currentSession(array $settings)
    {
        $sessionId = (int) app_setting($settings, 'active_exam_session_id', '0');
        if ($sessionId < 1) {
            return NULL;
        }

        return $this->Exam_session_model->find($sessionId);
    }
}
