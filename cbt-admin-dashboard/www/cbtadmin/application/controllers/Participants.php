<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Participants extends App_Controller
{
    private $supportedImportExtensions = array('csv', 'txt', 'xls', 'xlsx');

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Participant_model');
        $this->load->model('Room_model');
        $this->load->model('Exam_session_model');
    }

    public function index()
    {
        $filters = array();
        if (($this->currentUser['role'] ?? '') === 'proctor') {
            $filters['room_id'] = !empty($this->currentUser['room_id'])
                ? (int) $this->currentUser['room_id']
                : -1;
        }

        $this->render('participants/index', array(
            'page_title' => 'Peserta',
            'participants' => $this->Participant_model->all($filters),
            'can_manage_participants' => $this->isAdmin(),
        ));
    }

    public function export_moodle()
    {
        $this->requireRoles(array('superadmin', 'admin'));

        $filters = array();
        $roomId = (int) $this->input->get('room_id');
        if ($roomId > 0) {
            $filters['room_id'] = $roomId;
        }

        $sessionId = (int) $this->input->get('session_id');
        if ($sessionId > 0) {
            $filters['exam_session_id'] = $sessionId;
        }

        $rows = $this->Participant_model->moodleExportRows($filters);
        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Belum ada peserta yang bisa diexport ke format Moodle.');
            redirect('participants');
            return;
        }

        $filename = 'moodle-users-'.date('Ymd-His').'.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $handle = fopen('php://output', 'w');
        fputcsv($handle, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        $scope = array();
        if (!empty($filters['room_id'])) {
            $scope[] = 'ruang #'.$filters['room_id'];
        }
        if (!empty($filters['exam_session_id'])) {
            $scope[] = 'sesi #'.$filters['exam_session_id'];
        }

        $this->recordActivity(
            'participants.export_moodle',
            'Mengunduh export peserta ke format Moodle'.($scope ? ' untuk '.implode(', ', $scope) : '').'.'
        );
        exit;
    }

    public function import()
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->library('Participant_import_service');
        $report = NULL;

        if ($this->input->method() === 'post') {
            $upload = $this->prepareImportUpload();

            if (!$upload['success']) {
                $report = array(
                    'success' => FALSE,
                    'errors' => array($upload['message']),
                    'warnings' => array(),
                    'created_count' => 0,
                    'updated_count' => 0,
                    'processed_count' => 0,
                );
            } else {
                $report = $this->participant_import_service->import(
                    $upload['path'],
                    $upload['original_name'],
                    array(
                        'default_room_id' => (int) $this->input->post('default_room_id', TRUE),
                        'default_session_id' => (int) $this->input->post('default_session_id', TRUE),
                    )
                );

                @unlink($upload['path']);

                if (!empty($report['success'])) {
                    $this->recordActivity(
                        'participants.import',
                        'Mengimpor '.$report['processed_count'].' peserta (baru: '.$report['created_count'].', update: '.$report['updated_count'].').'
                    );
                    $message = 'Import peserta berhasil. Diproses: '.$report['processed_count'].', baru: '.$report['created_count'].', update: '.$report['updated_count'].'.';
                    if (!empty($report['warnings'])) {
                        $message .= ' Warning: '.count($report['warnings']).' catatan import.';
                    }
                    $this->session->set_flashdata('success', $message);
                    redirect('participants');
                    return;
                }
            }
        }

        $this->render('participants/import', array(
            'page_title' => 'Import Peserta',
            'room_options' => $this->Room_model->options(),
            'session_options' => $this->sessionOptions(),
            'template_headers' => $this->participant_import_service->templateHeaders(),
            'template_rows' => $this->participant_import_service->templateSampleRows(),
            'import_report' => $report,
            'default_room_id' => set_value('default_room_id', ''),
            'default_session_id' => set_value('default_session_id', ''),
            'supported_extensions' => $this->supportedImportExtensions,
        ));
    }

    public function template_csv()
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->library('Participant_import_service');

        $headers = $this->participant_import_service->templateHeaders();
        $rows = $this->participant_import_service->templateSampleRows();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="template-peserta-cbt.csv"');

        $handle = fopen('php://output', 'w');
        fputcsv($handle, $headers);
        foreach ($rows as $row) {
            $ordered = array();
            foreach ($headers as $header) {
                $ordered[] = $row[$header] ?? '';
            }
            fputcsv($handle, $ordered);
        }
        fclose($handle);

        $this->recordActivity('participants.template_csv', 'Mengunduh template import peserta CSV.');
        exit;
    }

    public function template_excel()
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->library('Participant_import_service');

        $headers = $this->participant_import_service->templateHeaders();
        $rows = $this->participant_import_service->templateSampleRows();

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="template-peserta-cbt.xls"');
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
                echo '<td>'.html_escape((string) ($row[$header] ?? '')).'</td>';
            }
            echo '</tr>';
        }
        echo '</table>';

        $this->recordActivity('participants.template_excel', 'Mengunduh template import peserta Excel-compatible.');
        exit;
    }

    public function create()
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $participant = $this->defaultParticipant();

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Participant_model->save($this->payload());

            if ($result['success']) {
                $this->recordActivity('participants.create', 'Menambah peserta '.$this->input->post('full_name', TRUE).'.');
                $this->session->set_flashdata('success', 'Peserta baru berhasil disimpan.');
                redirect('participants');
                return;
            }

            $this->session->set_flashdata('error', 'Peserta belum bisa disimpan: '.$result['message']);
        }

        $this->render('participants/form', array(
            'page_title' => 'Tambah Peserta',
            'participant' => $participant,
            'room_options' => $this->Room_model->options(),
            'session_options' => $this->sessionOptions(),
            'form_action' => site_url('participants/create'),
        ));
    }

    public function edit($id)
    {
        $this->requireRoles(array('superadmin', 'admin'));
        $participant = $this->Participant_model->find($id);
        if (!$participant) {
            show_404();
        }

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Participant_model->save($this->payload(), $id);

            if ($result['success']) {
                $this->recordActivity('participants.update', 'Memperbarui peserta '.$this->input->post('full_name', TRUE).'.');
                $this->session->set_flashdata('success', 'Perubahan peserta berhasil disimpan.');
                redirect('participants');
                return;
            }

            $this->session->set_flashdata('error', 'Peserta belum bisa diperbarui: '.$result['message']);
        }

        $this->render('participants/form', array(
            'page_title' => 'Edit Peserta',
            'participant' => $participant,
            'room_options' => $this->Room_model->options(),
            'session_options' => $this->sessionOptions(),
            'form_action' => site_url('participants/'.$id.'/edit'),
        ));
    }

    public function delete($id)
    {
        $this->requireRoles(array('superadmin', 'admin'));
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $participant = $this->Participant_model->find($id);
        if (!$participant) {
            show_404();
        }

        $result = $this->Participant_model->delete($id);

        if ($result['success']) {
            $this->recordActivity('participants.delete', 'Menghapus peserta '.$participant['full_name'].'.');
            $this->session->set_flashdata('success', 'Peserta berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Peserta belum bisa dihapus: '.$result['message']);
        }

        redirect('participants');
    }

    private function isValid()
    {
        $this->form_validation->set_rules('registration_number', 'Nomor peserta', 'trim|required|max_length[60]');
        $this->form_validation->set_rules('full_name', 'Nama lengkap', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[190]');
        $this->form_validation->set_rules('school_origin', 'Asal sekolah', 'trim|max_length[150]');
        $this->form_validation->set_rules('class_group', 'Kelas/Rombel', 'trim|max_length[80]');
        $this->form_validation->set_rules('session_group', 'Kelompok sesi', 'trim|max_length[80]');
        $this->form_validation->set_rules('seat_number', 'Nomor duduk', 'trim|max_length[30]');
        $this->form_validation->set_rules('moodle_username', 'Username Moodle', 'trim|max_length[120]');
        $this->form_validation->set_rules('initial_password', 'Password awal', 'trim|max_length[120]');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        return $this->form_validation->run();
    }

    private function payload()
    {
        return array(
            'registration_number' => trim($this->input->post('registration_number', TRUE)),
            'full_name' => trim($this->input->post('full_name', TRUE)),
            'email' => trim($this->input->post('email', TRUE)),
            'gender' => $this->input->post('gender', TRUE),
            'school_origin' => trim($this->input->post('school_origin', TRUE)),
            'class_group' => trim($this->input->post('class_group', TRUE)),
            'session_group' => trim($this->input->post('session_group', TRUE)),
            'seat_number' => trim($this->input->post('seat_number', TRUE)),
            'moodle_username' => trim($this->input->post('moodle_username', TRUE)),
            'initial_password' => trim($this->input->post('initial_password', TRUE)),
            'room_id' => $this->input->post('room_id', TRUE),
            'exam_session_id' => $this->input->post('exam_session_id', TRUE),
            'status' => $this->input->post('status', TRUE),
            'notes' => trim($this->input->post('notes', TRUE)),
        );
    }

    private function sessionOptions()
    {
        return $this->Exam_session_model->options();
    }

    private function prepareImportUpload()
    {
        if (empty($_FILES['import_file']) || !is_array($_FILES['import_file'])) {
            return array(
                'success' => FALSE,
                'message' => 'File import belum dipilih.',
            );
        }

        $file = $_FILES['import_file'];
        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return array(
                'success' => FALSE,
                'message' => 'Upload file gagal. Pastikan file tidak rusak dan ukurannya tidak melebihi batas server.',
            );
        }

        $originalName = (string) ($file['name'] ?? 'import.csv');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($extension, $this->supportedImportExtensions, TRUE)) {
            return array(
                'success' => FALSE,
                'message' => 'Format file tidak didukung. Gunakan salah satu: '.implode(', ', $this->supportedImportExtensions).'.',
            );
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'cbt_import_');
        if ($tempPath === FALSE) {
            return array(
                'success' => FALSE,
                'message' => 'Gagal menyiapkan file sementara untuk import.',
            );
        }

        $targetPath = $tempPath.'.'.$extension;
        @unlink($tempPath);

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return array(
                'success' => FALSE,
                'message' => 'File upload tidak bisa dipindahkan ke lokasi sementara.',
            );
        }

        return array(
            'success' => TRUE,
            'path' => $targetPath,
            'original_name' => $originalName,
        );
    }

    private function defaultParticipant()
    {
        return array(
            'registration_number' => '',
            'full_name' => '',
            'email' => '',
            'gender' => '',
            'school_origin' => '',
            'class_group' => '',
            'session_group' => '',
            'seat_number' => '',
            'moodle_username' => '',
            'initial_password' => '',
            'room_id' => '',
            'exam_session_id' => '',
            'status' => 'registered',
            'notes' => '',
        );
    }
}
