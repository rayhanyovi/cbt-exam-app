<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activities extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Exam_activity_model');
    }

    public function index()
    {
        $this->render('activities/index', array(
            'page_title' => 'Kegiatan Ujian',
            'activities' => $this->Exam_activity_model->all(),
        ));
    }

    public function create()
    {
        $activity = $this->defaultActivity();

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Exam_activity_model->save($this->payload());

            if ($result['success']) {
                $this->recordActivity('activities.create', 'Menambah kegiatan ujian '.$this->input->post('title', TRUE).'.');
                $this->session->set_flashdata('success', 'Kegiatan ujian baru berhasil disimpan.');
                redirect('activities');
                return;
            }

            $this->session->set_flashdata('error', 'Kegiatan ujian belum bisa disimpan: '.$result['message']);
        }

        $this->render('activities/form', array(
            'page_title' => 'Tambah Kegiatan Ujian',
            'activity' => $activity,
            'form_action' => site_url('activities/create'),
        ));
    }

    public function edit($id)
    {
        $activity = $this->Exam_activity_model->find($id);
        if (!$activity) {
            show_404();
        }

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Exam_activity_model->save($this->payload(), $id);

            if ($result['success']) {
                $this->recordActivity('activities.update', 'Memperbarui kegiatan ujian '.$this->input->post('title', TRUE).'.');
                $this->session->set_flashdata('success', 'Perubahan kegiatan ujian berhasil disimpan.');
                redirect('activities');
                return;
            }

            $this->session->set_flashdata('error', 'Kegiatan ujian belum bisa diperbarui: '.$result['message']);
        }

        $this->render('activities/form', array(
            'page_title' => 'Edit Kegiatan Ujian',
            'activity' => $activity,
            'form_action' => site_url('activities/'.$id.'/edit'),
        ));
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $activity = $this->Exam_activity_model->find($id);
        if (!$activity) {
            show_404();
        }

        $result = $this->Exam_activity_model->delete($id);

        if ($result['success']) {
            if ((int) $this->Setting_model->value('active_exam_activity_id', '0') === (int) $id) {
                $this->Setting_model->upsert('active_exam_activity_id', '');
            }

            $this->recordActivity('activities.delete', 'Menghapus kegiatan ujian '.$activity['title'].'.');
            $this->session->set_flashdata('success', 'Kegiatan ujian berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Kegiatan ujian belum bisa dihapus: '.$result['message']);
        }

        redirect('activities');
    }

    private function isValid()
    {
        $this->form_validation->set_rules('code', 'Kode kegiatan', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('title', 'Nama kegiatan', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('academic_year', 'Tahun ajaran', 'trim|max_length[20]');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        return $this->form_validation->run();
    }

    private function payload()
    {
        return array(
            'code' => $this->input->post('code', TRUE),
            'title' => $this->input->post('title', TRUE),
            'description' => $this->input->post('description', TRUE),
            'academic_year' => $this->input->post('academic_year', TRUE),
            'starts_on' => $this->input->post('starts_on', TRUE),
            'ends_on' => $this->input->post('ends_on', TRUE),
            'status' => $this->input->post('status', TRUE),
            'notes' => $this->input->post('notes', TRUE),
        );
    }

    private function defaultActivity()
    {
        return array(
            'code' => '',
            'title' => '',
            'description' => '',
            'academic_year' => '',
            'starts_on' => date('Y-m-d'),
            'ends_on' => date('Y-m-d'),
            'status' => 'draft',
            'notes' => '',
        );
    }
}
