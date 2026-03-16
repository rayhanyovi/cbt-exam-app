<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Results extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin', 'proctor'));
        $this->load->model('Exam_session_model');
        $this->load->model('Participant_result_model');
        $this->load->model('Room_model');
    }

    public function index()
    {
        $this->Participant_result_model->syncAll();
        $filters = $this->selectedFilters();

        $this->render('results/index', array(
            'page_title' => 'Hasil Ujian',
            'results' => $this->Participant_result_model->all($filters),
            'summary' => $this->Participant_result_model->summary($filters),
            'room_options' => $this->roomOptionsForScope(),
            'session_options' => $this->sessionOptionsForScope($filters),
            'attempt_status_options' => $this->attemptStatusOptions(),
            'filters' => $filters,
            'can_manage_results' => $this->isAdmin(),
            'passing_score' => app_setting($this->sharedData['site_settings'], 'passing_score', '75'),
        ));
    }

    public function edit($id)
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $this->Participant_result_model->syncAll();

        $result = $this->Participant_result_model->find($id);
        if (!$result) {
            show_404();
        }

        if (($result['result_source'] ?? '') === 'moodle_sync') {
            $this->session->set_flashdata('error', 'Hasil yang bersumber langsung dari Moodle bersifat read-only dari dashboard admin.');
            redirect('results'.$this->querySuffix($this->selectedFilters()));
            return;
        }

        if ($this->input->method() === 'post' && $this->isValid()) {
            $save = $this->Participant_result_model->save($id, $this->payload());

            if ($save['success']) {
                $this->recordActivity(
                    'results.update',
                    'Memperbarui hasil ujian peserta '.$result['full_name'].' untuk '.$result['subject_label'].'.'
                );
                $this->session->set_flashdata('success', 'Hasil ujian berhasil diperbarui.');
                redirect('results'.$this->redirectSuffixFromInput());
                return;
            }

            $this->session->set_flashdata('error', 'Hasil ujian belum bisa diperbarui: '.$save['message']);
            $result = $this->Participant_result_model->find($id);
        }

        $this->render('results/form', array(
            'page_title' => 'Edit Hasil Ujian',
            'result' => $result,
            'form_action' => site_url('results/'.$id.'/edit'),
            'attempt_status_options' => $this->attemptStatusOptions(),
            'redirect_suffix' => $this->querySuffix($this->selectedFilters()),
            'passing_score' => app_setting($this->sharedData['site_settings'], 'passing_score', '75'),
        ));
    }

    public function export_csv()
    {
        $this->Participant_result_model->syncAll();
        $filters = $this->selectedFilters();
        $rows = $this->Participant_result_model->exportRows($filters);

        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Belum ada hasil ujian yang bisa diexport.');
            redirect('results'.$this->querySuffix($filters));
            return;
        }

        $filename = $this->filenameBase($filters).'.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $handle = fopen('php://output', 'w');
        fputcsv($handle, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        $this->recordActivity('results.export_csv', 'Mengunduh hasil ujian CSV.');
        exit;
    }

    public function export_xlsx()
    {
        $this->Participant_result_model->syncAll();
        $filters = $this->selectedFilters();
        $rows = $this->Participant_result_model->exportRows($filters);

        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Belum ada hasil ujian yang bisa diexport.');
            redirect('results'.$this->querySuffix($filters));
            return;
        }

        $headers = array_keys($rows[0]);
        $filename = $this->filenameBase($filters).'.xls';
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        echo "<table border=\"1\">";
        echo '<tr>';
        foreach ($headers as $header) {
            echo '<th>'.html_escape($header).'</th>';
        }
        echo '</tr>';

        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($headers as $header) {
                echo '<td>'.html_escape((string) $row[$header]).'</td>';
            }
            echo '</tr>';
        }
        echo '</table>';

        $this->recordActivity('results.export_excel', 'Mengunduh hasil ujian Excel-compatible.');
        exit;
    }

    private function selectedFilters()
    {
        $filters = array();

        if (($this->currentUser['role'] ?? '') === 'proctor') {
            $filters['room_id'] = !empty($this->currentUser['room_id'])
                ? (int) $this->currentUser['room_id']
                : -1;
        } else {
            $roomId = (int) $this->input->get('room_id');
            if ($roomId > 0) {
                $filters['room_id'] = $roomId;
            }
        }

        $sessionId = (int) $this->input->get('session_id');
        if ($sessionId > 0) {
            $filters['exam_session_id'] = $sessionId;
        }

        $attemptStatus = trim((string) $this->input->get('attempt_status', TRUE));
        if ($attemptStatus !== '') {
            $filters['attempt_status'] = $attemptStatus;
        }

        return $filters;
    }

    private function roomOptionsForScope()
    {
        if (($this->currentUser['role'] ?? '') === 'proctor') {
            if (empty($this->currentUser['room_id'])) {
                return array('' => 'Belum ada ruang terpasang');
            }

            return $this->Room_model->options(array('id' => (int) $this->currentUser['room_id']));
        }

        return $this->Room_model->options();
    }

    private function sessionOptionsForScope(array $filters)
    {
        if (($this->currentUser['role'] ?? '') === 'proctor' && empty($filters['room_id'])) {
            return array('' => 'Belum ada sesi');
        }

        $sessionFilters = array();
        if (!empty($filters['room_id'])) {
            $sessionFilters['room_id'] = $filters['room_id'];
        }

        return $this->Exam_session_model->options($sessionFilters);
    }

    private function attemptStatusOptions()
    {
        return array(
            'not_started' => 'Belum Mulai',
            'in_progress' => 'Sedang Mengerjakan',
            'submitted' => 'Sudah Submit',
            'graded' => 'Sudah Dinilai',
            'absent' => 'Tidak Hadir',
        );
    }

    private function isValid()
    {
        $this->form_validation->set_rules('attempt_status', 'Status hasil', 'trim|required|in_list[not_started,in_progress,submitted,graded,absent]');
        $this->form_validation->set_rules('correct_answers', 'Jawaban benar', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('wrong_answers', 'Jawaban salah', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('unanswered_answers', 'Tidak dijawab', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('grade_label', 'Grade', 'trim|max_length[20]');
        $this->form_validation->set_rules('notes', 'Catatan', 'trim|max_length[1000]');

        if (trim((string) $this->input->post('score_final', TRUE)) !== '') {
            $this->form_validation->set_rules('score_final', 'Nilai akhir', 'trim|numeric|greater_than_equal_to[0]');
        }

        return $this->form_validation->run();
    }

    private function payload()
    {
        return array(
            'attempt_status' => $this->input->post('attempt_status', TRUE),
            'correct_answers' => $this->input->post('correct_answers', TRUE),
            'wrong_answers' => $this->input->post('wrong_answers', TRUE),
            'unanswered_answers' => $this->input->post('unanswered_answers', TRUE),
            'score_final' => trim((string) $this->input->post('score_final', TRUE)),
            'grade_label' => trim((string) $this->input->post('grade_label', TRUE)),
            'passed_flag' => (int) $this->input->post('passed_flag', TRUE),
            'is_published' => (int) $this->input->post('is_published', TRUE),
            'notes' => trim((string) $this->input->post('notes', TRUE)),
        );
    }

    private function filenameBase(array $filters)
    {
        $parts = array('hasil-ujian');

        if (!empty($filters['room_id'])) {
            $parts[] = 'room-'.$filters['room_id'];
        }

        if (!empty($filters['exam_session_id'])) {
            $parts[] = 'session-'.$filters['exam_session_id'];
        }

        return implode('-', $parts).'-'.date('Ymd-His');
    }

    private function querySuffix(array $filters)
    {
        $query = array();

        if (!empty($filters['room_id'])) {
            $query['room_id'] = (int) $filters['room_id'];
        }

        if (!empty($filters['exam_session_id'])) {
            $query['session_id'] = (int) $filters['exam_session_id'];
        }

        if (!empty($filters['attempt_status'])) {
            $query['attempt_status'] = $filters['attempt_status'];
        }

        if (empty($query)) {
            return '';
        }

        return '?'.http_build_query($query);
    }

    private function redirectSuffixFromInput()
    {
        $filters = array(
            'room_id' => (int) $this->input->post('filter_room_id', TRUE),
            'exam_session_id' => (int) $this->input->post('filter_session_id', TRUE),
            'attempt_status' => trim((string) $this->input->post('filter_attempt_status', TRUE)),
        );

        return $this->querySuffix(array_filter($filters, static function ($value) {
            return $value !== NULL && $value !== '' && $value !== 0;
        }));
    }
}
