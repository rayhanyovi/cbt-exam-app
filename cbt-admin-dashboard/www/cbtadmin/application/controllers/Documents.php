<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Documents extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRoles(array('superadmin', 'admin', 'proctor'));
        $this->load->model('Admin_user_model');
        $this->load->model('Exam_activity_model');
        $this->load->model('Exam_session_model');
        $this->load->model('Participant_model');
        $this->load->model('Room_model');
        $this->load->model('Setting_model');
    }

    public function index()
    {
        $filters = $this->selectedFilters();
        $context = $this->documentContext($filters);
        $participants = $this->Participant_model->all($filters);
        $rooms = $this->roomsForDocuments($filters);
        $proctors = $this->proctorsByRoom($filters);

        $summary = array(
            'room_count' => count($rooms),
            'participant_count' => count($participants),
            'proctor_count' => $this->countGroupedRows($proctors),
        );

        $documents = array(
            array(
                'title' => 'Kode Login Proktor',
                'description' => 'Dokumen ringkas untuk kode login dan passcode tiap ruang berikut admin ruang yang terpasang.',
                'url' => site_url('documents/proctor-codes').$this->querySuffix($filters),
                'button' => 'Buka dokumen',
            ),
            array(
                'title' => 'Kartu Peserta',
                'description' => 'Kartu siap cetak berisi identitas peserta, ruang, sesi, username Moodle, dan password awal.',
                'url' => site_url('documents/participant-cards').$this->querySuffix($filters),
                'button' => 'Cetak kartu',
            ),
            array(
                'title' => 'Daftar Hadir',
                'description' => 'Lembar absensi per ruang untuk ditandatangani peserta saat pelaksanaan CBT.',
                'url' => site_url('documents/attendance-sheet').$this->querySuffix($filters),
                'button' => 'Cetak hadir',
            ),
            array(
                'title' => 'Berita Acara',
                'description' => 'Form rekap ringkas pelaksanaan ujian per ruang yang bisa dipakai proktor setelah sesi selesai.',
                'url' => site_url('documents/minutes-report').$this->querySuffix($filters),
                'button' => 'Cetak berita acara',
            ),
        );

        $this->render('documents/index', array(
            'page_title' => 'Dokumen Ujian',
            'documents' => $documents,
            'summary' => $summary,
            'rooms' => $rooms,
            'filters' => $context['filters'],
            'room_options' => $context['room_options'],
            'session_options' => $context['session_options'],
            'selected_room' => $context['selected_room'],
            'selected_session' => $context['selected_session'],
            'current_activity' => $context['current_activity'],
            'current_session' => $context['current_session'],
            'room_participant_counts' => $this->participantCountsByRoom($participants),
            'proctors_by_room' => $proctors,
            'is_admin_scope' => $this->isAdmin(),
        ));
    }

    public function proctor_codes()
    {
        $filters = $this->selectedFilters();
        $context = $this->documentContext($filters);
        $rooms = $this->roomsForDocuments($filters);
        $participants = $this->Participant_model->all($filters);

        $this->recordActivity(
            'documents.proctor_codes',
            'Membuka dokumen kode login proktor'.$this->scopeDescription($context).'.'
        );

        $this->renderPrint('documents/print_proctor_codes', array(
            'page_title' => 'Kode Login Proktor',
            'back_url' => site_url('documents').$this->querySuffix($filters),
            'rooms' => $rooms,
            'proctors_by_room' => $this->proctorsByRoom($filters),
            'room_participant_counts' => $this->participantCountsByRoom($participants),
            'document_context' => $context,
        ));
    }

    public function participant_cards()
    {
        $filters = $this->selectedFilters();
        $context = $this->documentContext($filters);
        $participants = $this->Participant_model->all($filters);

        $this->recordActivity(
            'documents.participant_cards',
            'Membuka dokumen kartu peserta'.$this->scopeDescription($context).'.'
        );

        $this->renderPrint('documents/print_participant_cards', array(
            'page_title' => 'Kartu Peserta',
            'back_url' => site_url('documents').$this->querySuffix($filters),
            'participants' => $participants,
            'document_context' => $context,
        ));
    }

    public function attendance_sheet()
    {
        $filters = $this->selectedFilters();
        $context = $this->documentContext($filters);
        $participants = $this->Participant_model->all($filters);

        $this->recordActivity(
            'documents.attendance_sheet',
            'Membuka dokumen daftar hadir'.$this->scopeDescription($context).'.'
        );

        $this->renderPrint('documents/print_attendance_sheet', array(
            'page_title' => 'Daftar Hadir',
            'back_url' => site_url('documents').$this->querySuffix($filters),
            'participants' => $participants,
            'document_context' => $context,
        ));
    }

    public function minutes_report()
    {
        $filters = $this->selectedFilters();
        $context = $this->documentContext($filters);
        $rooms = $this->roomsForDocuments($filters);
        $participants = $this->Participant_model->all($filters);

        $this->recordActivity(
            'documents.minutes_report',
            'Membuka dokumen berita acara'.$this->scopeDescription($context).'.'
        );

        $this->renderPrint('documents/print_minutes_report', array(
            'page_title' => 'Berita Acara Ujian',
            'back_url' => site_url('documents').$this->querySuffix($filters),
            'room_summaries' => $this->roomSummaries($rooms, $participants, $this->proctorsByRoom($filters)),
            'document_context' => $context,
        ));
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

        return $filters;
    }

    private function documentContext(array $filters)
    {
        $settings = $this->sharedData['site_settings'] ?? $this->Setting_model->allKeyed();
        $selectedRoom = !empty($filters['room_id']) ? $this->Room_model->find($filters['room_id']) : NULL;
        $selectedSession = !empty($filters['exam_session_id'])
            ? $this->Exam_session_model->find($filters['exam_session_id'])
            : NULL;

        $activeActivity = NULL;
        $activeActivityId = (int) ($settings['active_exam_activity_id'] ?? 0);
        if ($activeActivityId > 0) {
            $activeActivity = $this->Exam_activity_model->find($activeActivityId);
        }

        $activeSession = NULL;
        $activeSessionId = (int) ($settings['active_exam_session_id'] ?? 0);
        if ($activeSessionId > 0) {
            $activeSession = $this->Exam_session_model->find($activeSessionId);
        }

        return array(
            'filters' => $filters,
            'selected_room' => $selectedRoom,
            'selected_session' => $selectedSession,
            'current_activity' => $activeActivity,
            'current_session' => $activeSession,
            'room_options' => $this->roomOptionsForScope(),
            'session_options' => $this->sessionOptionsForScope($filters),
            'generated_at' => date('d M Y H:i'),
        );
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

        return $this->Exam_session_model->options($filters);
    }

    private function roomsForDocuments(array $filters)
    {
        $roomFilters = array();
        if (!empty($filters['room_id'])) {
            $roomFilters['id'] = (int) $filters['room_id'];
        } elseif (($this->currentUser['role'] ?? '') === 'proctor') {
            $roomFilters['id'] = !empty($this->currentUser['room_id'])
                ? (int) $this->currentUser['room_id']
                : -1;
        }

        return $this->Room_model->all($roomFilters);
    }

    private function proctorsByRoom(array $filters)
    {
        $grouped = array();
        $rows = $this->Admin_user_model->allRoomAdmins($filters);

        foreach ($rows as $row) {
            $roomId = (int) ($row['room_id'] ?? 0);
            if (!isset($grouped[$roomId])) {
                $grouped[$roomId] = array();
            }

            $grouped[$roomId][] = $row;
        }

        return $grouped;
    }

    private function participantCountsByRoom(array $participants)
    {
        $counts = array();

        foreach ($participants as $participant) {
            $roomId = (int) ($participant['room_id'] ?? 0);
            if (!isset($counts[$roomId])) {
                $counts[$roomId] = 0;
            }

            $counts[$roomId]++;
        }

        return $counts;
    }

    private function roomSummaries(array $rooms, array $participants, array $proctorsByRoom)
    {
        $participantGroups = array();
        foreach ($participants as $participant) {
            $roomId = (int) ($participant['room_id'] ?? 0);
            if (!isset($participantGroups[$roomId])) {
                $participantGroups[$roomId] = array();
            }

            $participantGroups[$roomId][] = $participant;
        }

        $summaries = array();
        foreach ($rooms as $room) {
            $roomId = (int) $room['id'];
            $roomParticipants = $participantGroups[$roomId] ?? array();
            $statusCounts = array(
                'registered' => 0,
                'verified' => 0,
                'in-room' => 0,
                'submitted' => 0,
            );

            foreach ($roomParticipants as $participant) {
                $status = $participant['status'] ?: 'registered';
                if (!isset($statusCounts[$status])) {
                    $statusCounts[$status] = 0;
                }
                $statusCounts[$status]++;
            }

            $summaries[] = array(
                'room' => $room,
                'participants' => $roomParticipants,
                'proctors' => $proctorsByRoom[$roomId] ?? array(),
                'status_counts' => $statusCounts,
            );
        }

        return $summaries;
    }

    private function countGroupedRows(array $rows)
    {
        $count = 0;
        foreach ($rows as $group) {
            $count += count($group);
        }

        return $count;
    }

    private function scopeDescription(array $context)
    {
        $parts = array();

        if (!empty($context['selected_room']['name'])) {
            $parts[] = ' untuk ruang '.$context['selected_room']['name'];
        }

        if (!empty($context['selected_session']['title'])) {
            $parts[] = ' sesi '.$context['selected_session']['title'];
        }

        return implode('', $parts);
    }

    private function querySuffix(array $filters)
    {
        $query = array();

        if (!empty($filters['room_id']) && (int) $filters['room_id'] > 0) {
            $query['room_id'] = (int) $filters['room_id'];
        }

        if (!empty($filters['exam_session_id']) && (int) $filters['exam_session_id'] > 0) {
            $query['session_id'] = (int) $filters['exam_session_id'];
        }

        if (empty($query)) {
            return '';
        }

        return '?'.http_build_query($query);
    }
}
