<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rooms extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin'));
        $this->load->model('Room_model');
    }

    public function index()
    {
        $this->render('rooms/index', array(
            'page_title' => 'Ruang Ujian',
            'rooms' => $this->Room_model->all(),
        ));
    }

    public function create()
    {
        $room = $this->defaultRoom();

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Room_model->save($this->payload());

            if ($result['success']) {
                $this->recordActivity('rooms.create', 'Menambah ruang ujian '.$this->input->post('name', TRUE).'.');
                $this->session->set_flashdata('success', 'Ruang baru berhasil disimpan.');
                redirect('rooms');
                return;
            }

            $this->session->set_flashdata('error', 'Ruang belum bisa disimpan: '.$result['message']);
        }

        $this->render('rooms/form', array(
            'page_title' => 'Tambah Ruang',
            'room' => $room,
            'form_action' => site_url('rooms/create'),
        ));
    }

    public function edit($id)
    {
        $room = $this->Room_model->find($id);
        if (!$room) {
            show_404();
        }

        if ($this->input->method() === 'post' && $this->isValid()) {
            $result = $this->Room_model->save($this->payload(), $id);

            if ($result['success']) {
                $this->recordActivity('rooms.update', 'Memperbarui ruang ujian '.$this->input->post('name', TRUE).'.');
                $this->session->set_flashdata('success', 'Perubahan ruang berhasil disimpan.');
                redirect('rooms');
                return;
            }

            $this->session->set_flashdata('error', 'Ruang belum bisa diperbarui: '.$result['message']);
        }

        $this->render('rooms/form', array(
            'page_title' => 'Edit Ruang',
            'room' => $room,
            'form_action' => site_url('rooms/'.$id.'/edit'),
        ));
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $room = $this->Room_model->find($id);
        if (!$room) {
            show_404();
        }

        $result = $this->Room_model->delete($id);

        if ($result['success']) {
            $this->recordActivity('rooms.delete', 'Menghapus ruang ujian '.$room['name'].'.');
            $this->session->set_flashdata('success', 'Ruang berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Ruang belum bisa dihapus: '.$result['message']);
        }

        redirect('rooms');
    }

    private function isValid()
    {
        $this->form_validation->set_rules('code', 'Kode ruang', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('name', 'Nama ruang', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('location', 'Lokasi', 'trim|max_length[150]');
        $this->form_validation->set_rules('capacity', 'Kapasitas', 'trim|required|integer|greater_than_equal_to[1]');
        $this->form_validation->set_rules('proctor_name', 'Nama pengawas', 'trim|max_length[120]');
        $this->form_validation->set_rules('proctor_login_code', 'Kode login proktor', 'trim|max_length[60]');
        $this->form_validation->set_rules('proctor_passcode', 'Passcode proktor', 'trim|max_length[60]');

        return $this->form_validation->run();
    }

    private function payload()
    {
        return array(
            'code' => strtoupper(trim($this->input->post('code', TRUE))),
            'name' => trim($this->input->post('name', TRUE)),
            'location' => trim($this->input->post('location', TRUE)),
            'capacity' => (int) $this->input->post('capacity', TRUE),
            'proctor_name' => trim($this->input->post('proctor_name', TRUE)),
            'proctor_login_code' => trim($this->input->post('proctor_login_code', TRUE)),
            'proctor_passcode' => trim($this->input->post('proctor_passcode', TRUE)),
            'notes' => trim($this->input->post('notes', TRUE)),
        );
    }

    private function defaultRoom()
    {
        return array(
            'code' => '',
            'name' => '',
            'location' => '',
            'capacity' => 20,
            'proctor_name' => '',
            'proctor_login_code' => '',
            'proctor_passcode' => '',
            'notes' => '',
        );
    }
}
