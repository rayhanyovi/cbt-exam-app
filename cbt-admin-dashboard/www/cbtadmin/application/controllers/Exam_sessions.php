<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_sessions extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Exam_session_model');
        $this->load->model('Moodle_integration_model');
        $this->load->model('Room_model');
    }

    public function index()
    {
        $this->render('exam_sessions/index', array(
            'page_title' => 'Sesi Ujian',
            'sessions' => $this->Exam_session_model->all(),
        ));
    }

    public function create()
    {
        $session = $this->defaultSession();
        $moodleBinding = $this->moodleBindingOptions($session);

        if ($this->input->method() === 'post' && $this->isValid()) {
            $resolved = $this->resolvePayload($session);
            if (!$resolved['success']) {
                $this->session->set_flashdata('error', $resolved['message']);
            } else {
                $result = $this->Exam_session_model->save($resolved['payload']);

                if ($result['success']) {
                    $description = 'Menambah sesi ujian '.$this->input->post('title', TRUE).'.';
                    if (!empty($resolved['payload']['moodle_quiz_id'])) {
                        $description .= ' Dipetakan ke quiz Moodle '.$resolved['payload']['moodle_quiz_name'].'.';
                    }
                    $this->recordActivity('sessions.create', $description);
                    $this->session->set_flashdata('success', 'Sesi ujian baru berhasil dibuat.');
                    redirect('exam-sessions');
                    return;
                }

                $this->session->set_flashdata('error', 'Sesi ujian belum bisa disimpan: '.$result['message']);
            }
        }

        $this->render('exam_sessions/form', array(
            'page_title' => 'Tambah Sesi Ujian',
            'session' => $session,
            'room_options' => $this->Room_model->options(),
            'moodle_binding' => $moodleBinding,
            'form_action' => site_url('exam-sessions/create'),
        ));
    }

    public function edit($id)
    {
        $session = $this->Exam_session_model->find($id);
        if (!$session) {
            show_404();
        }

        $moodleBinding = $this->moodleBindingOptions($session);

        if ($this->input->method() === 'post' && $this->isValid()) {
            $resolved = $this->resolvePayload($session);
            if (!$resolved['success']) {
                $this->session->set_flashdata('error', $resolved['message']);
            } else {
                $result = $this->Exam_session_model->save($resolved['payload'], $id);

                if ($result['success']) {
                    $description = 'Memperbarui sesi ujian '.$this->input->post('title', TRUE).'.';
                    if (!empty($resolved['payload']['moodle_quiz_id'])) {
                        $description .= ' Mapping Moodle: '.$resolved['payload']['moodle_quiz_name'].'.';
                    } else {
                        $description .= ' Mapping Moodle dilepas.';
                    }
                    $this->recordActivity('sessions.update', $description);
                    $this->session->set_flashdata('success', 'Perubahan sesi ujian berhasil disimpan.');
                    redirect('exam-sessions');
                    return;
                }

                $this->session->set_flashdata('error', 'Sesi ujian belum bisa diperbarui: '.$result['message']);
            }
        }

        $this->render('exam_sessions/form', array(
            'page_title' => 'Edit Sesi Ujian',
            'session' => $session,
            'room_options' => $this->Room_model->options(),
            'moodle_binding' => $moodleBinding,
            'form_action' => site_url('exam-sessions/'.$id.'/edit'),
        ));
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $session = $this->Exam_session_model->find($id);
        if (!$session) {
            show_404();
        }

        $result = $this->Exam_session_model->delete($id);

        if ($result['success']) {
            $this->recordActivity('sessions.delete', 'Menghapus sesi ujian '.$session['title'].'.');
            $this->session->set_flashdata('success', 'Sesi ujian berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Sesi ujian belum bisa dihapus: '.$result['message']);
        }

        redirect('exam-sessions');
    }

    private function isValid()
    {
        $this->form_validation->set_rules('code', 'Kode sesi', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('title', 'Nama sesi', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('exam_date', 'Tanggal ujian', 'trim|required');
        $this->form_validation->set_rules('start_time', 'Jam mulai', 'trim|required');
        $this->form_validation->set_rules('end_time', 'Jam selesai', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
        $this->form_validation->set_rules('moodle_quiz_id', 'Quiz Moodle', 'trim|integer');

        return $this->form_validation->run();
    }

    private function resolvePayload(array $currentSession = array())
    {
        $payload = array(
            'code' => strtoupper(trim($this->input->post('code', TRUE))),
            'title' => trim($this->input->post('title', TRUE)),
            'description' => trim($this->input->post('description', TRUE)),
            'exam_date' => $this->input->post('exam_date', TRUE),
            'start_time' => $this->input->post('start_time', TRUE),
            'end_time' => $this->input->post('end_time', TRUE),
            'status' => $this->input->post('status', TRUE),
            'room_id' => $this->input->post('room_id', TRUE),
            'moodle_course_id' => NULL,
            'moodle_quiz_id' => NULL,
            'moodle_course_shortname' => NULL,
            'moodle_course_fullname' => NULL,
            'moodle_quiz_name' => NULL,
        );

        $selectedQuizId = (int) $this->input->post('moodle_quiz_id', TRUE);
        if ($selectedQuizId < 1) {
            return array(
                'success' => TRUE,
                'payload' => $payload,
                'message' => '',
            );
        }

        $quiz = $this->Moodle_integration_model->quizDetails($selectedQuizId);
        if (!$quiz && !empty($currentSession) && (int) ($currentSession['moodle_quiz_id'] ?? 0) === $selectedQuizId) {
            $quiz = array(
                'quiz_id' => (int) $currentSession['moodle_quiz_id'],
                'quiz_name' => $currentSession['moodle_quiz_name'],
                'course_id' => (int) $currentSession['moodle_course_id'],
                'course_shortname' => $currentSession['moodle_course_shortname'],
                'course_fullname' => $currentSession['moodle_course_fullname'],
            );
        }

        if (!$quiz) {
            return array(
                'success' => FALSE,
                'payload' => $payload,
                'message' => 'Quiz Moodle yang dipilih belum valid atau Moodle belum ter-install.',
            );
        }

        $payload['moodle_course_id'] = (int) $quiz['course_id'];
        $payload['moodle_quiz_id'] = (int) $quiz['quiz_id'];
        $payload['moodle_course_shortname'] = $quiz['course_shortname'] ?: NULL;
        $payload['moodle_course_fullname'] = $quiz['course_fullname'] ?: NULL;
        $payload['moodle_quiz_name'] = $quiz['quiz_name'] ?: NULL;

        return array(
            'success' => TRUE,
            'payload' => $payload,
            'message' => '',
        );
    }

    private function defaultSession()
    {
        return array(
            'code' => '',
            'title' => '',
            'description' => '',
            'exam_date' => date('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => 'draft',
            'room_id' => '',
            'moodle_course_id' => '',
            'moodle_quiz_id' => '',
            'moodle_course_shortname' => '',
            'moodle_course_fullname' => '',
            'moodle_quiz_name' => '',
        );
    }

    private function moodleBindingOptions(array $session)
    {
        $catalog = $this->Moodle_integration_model->quizCatalog();
        $selectedQuizId = (int) ($session['moodle_quiz_id'] ?? 0);
        $selectedPresent = FALSE;
        $groups = array();

        foreach ($catalog as $row) {
            $courseKey = (int) $row['course_id'];
            if (!isset($groups[$courseKey])) {
                $groups[$courseKey] = array(
                    'course_label' => trim(($row['course_shortname'] ?: 'Course #'.$courseKey).' - '.($row['course_fullname'] ?: 'Tanpa nama')),
                    'quizzes' => array(),
                );
            }

            $groups[$courseKey]['quizzes'][] = $row;
            if ((int) $row['quiz_id'] === $selectedQuizId) {
                $selectedPresent = TRUE;
            }
        }

        return array(
            'installed' => $this->Moodle_integration_model->isInstalled(),
            'groups' => $groups,
            'selected_present' => $selectedPresent,
            'selected_label' => !empty($session['moodle_quiz_name'])
                ? trim(($session['moodle_course_shortname'] ?: 'Course').': '.$session['moodle_quiz_name'])
                : '',
        );
    }
}
