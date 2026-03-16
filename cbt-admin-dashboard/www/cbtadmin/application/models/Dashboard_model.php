<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function summary(array $currentUser = array())
    {
        $roomId = $this->scopeRoomId($currentUser);
        $this->load->model('Participant_runtime_model');
        $this->load->model('Participant_result_model');
        $runtimeFilters = array();
        if ($roomId !== NULL) {
            $runtimeFilters['room_id'] = $roomId;
        }
        $runtimeSummary = $this->Participant_runtime_model->summary($runtimeFilters);
        $resultSummary = $this->Participant_result_model->summary($runtimeFilters);

        return array(
            'room_count' => $this->countRows('rooms', $roomId ? array('id' => $roomId) : array()),
            'session_count' => $this->countRows('exam_sessions', $roomId ? array('room_id' => $roomId) : array()),
            'participant_count' => $this->countRows('participants', $roomId ? array('room_id' => $roomId) : array()),
            'active_session_count' => $this->countRows('exam_sessions', array_filter(array(
                'status' => 'active',
                'room_id' => $roomId,
            ), static function ($value) {
                return $value !== NULL;
            })),
            'proctor_count' => $this->countRows('admin_users', array('role' => 'proctor')),
            'activity_count' => (int) $this->db->count_all('exam_activities'),
            'active_participant_count' => $runtimeSummary['active_count'],
            'blocked_participant_count' => $runtimeSummary['blocked_count'],
            'reset_pending_count' => $runtimeSummary['reset_pending_count'],
            'submitted_participant_count' => $runtimeSummary['submitted_count'],
            'result_count' => $resultSummary['total_count'],
            'graded_result_count' => $resultSummary['graded_count'],
            'average_result_score' => $resultSummary['average_score'],
        );
    }

    public function upcomingSessions($limit = 5, array $currentUser = array())
    {
        $query = $this->db
            ->select('exam_sessions.*, rooms.name AS room_name')
            ->from('exam_sessions')
            ->join('rooms', 'rooms.id = exam_sessions.room_id', 'left')
            ->where_in('exam_sessions.status', array('scheduled', 'active'))
            ->order_by('exam_sessions.exam_date', 'ASC')
            ->order_by('exam_sessions.start_time', 'ASC')
            ->limit($limit);

        $roomId = $this->scopeRoomId($currentUser);
        if ($roomId) {
            $query->where('exam_sessions.room_id', $roomId);
        }

        return $query
            ->get()
            ->result_array();
    }

    private function scopeRoomId(array $currentUser)
    {
        if (($currentUser['role'] ?? '') === 'proctor') {
            return !empty($currentUser['room_id']) ? (int) $currentUser['room_id'] : -1;
        }

        return NULL;
    }

    private function countRows($table, array $conditions = array())
    {
        $query = $this->db->from($table);

        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }

        return (int) $query->count_all_results();
    }
}
