<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'third_party/autoloader_psp.php';
require_once APPPATH.'third_party/autoloader_psr.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class Participant_import_service
{
    private $CI;
    private $roomCache = array();
    private $sessionCache = array();

    private $fieldAliases = array(
        'registration_number' => array('registration_number', 'nomor_peserta', 'no_peserta', 'nomor peserta'),
        'full_name' => array('full_name', 'nama_lengkap', 'nama lengkap', 'nama'),
        'email' => array('email'),
        'gender' => array('gender', 'jenis_kelamin', 'jenis kelamin'),
        'school_origin' => array('school_origin', 'asal_sekolah', 'asal sekolah'),
        'class_group' => array('class_group', 'kelas', 'rombel'),
        'session_group' => array('session_group', 'kelompok_sesi', 'kelompok sesi', 'kelompok'),
        'seat_number' => array('seat_number', 'nomor_duduk', 'nomor duduk'),
        'room_code' => array('room_code', 'kode_ruang', 'kode ruang'),
        'session_code' => array('session_code', 'kode_sesi', 'kode sesi'),
        'moodle_username' => array('moodle_username', 'username_moodle', 'username moodle'),
        'initial_password' => array('initial_password', 'password_awal', 'password awal'),
        'status' => array('status'),
        'notes' => array('notes', 'catatan'),
    );

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->model('Participant_model');
        $this->CI->load->model('Room_model');
        $this->CI->load->model('Exam_session_model');
    }

    public function templateHeaders()
    {
        return array(
            'registration_number',
            'full_name',
            'email',
            'gender',
            'school_origin',
            'class_group',
            'session_group',
            'seat_number',
            'room_code',
            'session_code',
            'moodle_username',
            'initial_password',
            'status',
            'notes',
        );
    }

    public function templateSampleRows()
    {
        return array(
            array(
                'registration_number' => 'SIM001',
                'full_name' => 'Siswa Contoh Satu',
                'email' => 'sim001@cbt.local',
                'gender' => 'M',
                'school_origin' => 'SMA Contoh',
                'class_group' => 'XII IPA 1',
                'session_group' => 'Pagi',
                'seat_number' => '01',
                'room_code' => 'LAB-1',
                'session_code' => 'DEMO-S1-LAB1',
                'moodle_username' => 'sim001',
                'initial_password' => 'CBT0001',
                'status' => 'verified',
                'notes' => 'Contoh baris import.',
            ),
            array(
                'registration_number' => 'SIM002',
                'full_name' => 'Siswa Contoh Dua',
                'email' => 'sim002@cbt.local',
                'gender' => 'F',
                'school_origin' => 'SMA Contoh',
                'class_group' => 'XII IPA 1',
                'session_group' => 'Pagi',
                'seat_number' => '02',
                'room_code' => 'LAB-1',
                'session_code' => 'DEMO-S1-LAB1',
                'moodle_username' => '',
                'initial_password' => '',
                'status' => 'registered',
                'notes' => 'Biarkan username/password kosong jika ingin otomatis.',
            ),
        );
    }

    public function import($filePath, $originalName, array $options = array())
    {
        $report = array(
            'success' => FALSE,
            'created_count' => 0,
            'updated_count' => 0,
            'processed_count' => 0,
            'errors' => array(),
            'warnings' => array(),
        );

        try {
            $matrix = $this->readMatrix($filePath, $originalName);
        } catch (Throwable $throwable) {
            $report['errors'][] = 'File tidak bisa dibaca: '.$throwable->getMessage();
            return $report;
        }

        if (count($matrix) < 2) {
            $report['errors'][] = 'File import minimal harus berisi satu baris header dan satu baris data.';
            return $report;
        }

        $headerMap = $this->resolveHeaderMap($matrix[0], $report['errors']);
        if (!empty($report['errors'])) {
            return $report;
        }

        $rows = array();
        $seenRegistrationNumbers = array();

        foreach (array_slice($matrix, 1) as $rowIndex => $row) {
            $lineNumber = $rowIndex + 2;
            $normalizedRow = $this->extractRow($row, $headerMap);

            if ($this->isRowBlank($normalizedRow)) {
                continue;
            }

            $registrationNumber = trim((string) $normalizedRow['registration_number']);
            if ($registrationNumber === '') {
                $report['errors'][] = 'Baris '.$lineNumber.': nomor peserta wajib diisi.';
                continue;
            }

            $duplicateKey = strtolower($registrationNumber);
            if (isset($seenRegistrationNumbers[$duplicateKey])) {
                $report['errors'][] = 'Baris '.$lineNumber.': nomor peserta '.$registrationNumber.' duplikat di file import.';
                continue;
            }
            $seenRegistrationNumbers[$duplicateKey] = TRUE;

            $payloadResult = $this->buildPayload($normalizedRow, $options, $lineNumber);
            if (!empty($payloadResult['errors'])) {
                foreach ($payloadResult['errors'] as $error) {
                    $report['errors'][] = $error;
                }
                continue;
            }

            foreach ($payloadResult['warnings'] as $warning) {
                $report['warnings'][] = $warning;
            }

            $rows[] = $payloadResult['row'];
        }

        if (!empty($report['errors'])) {
            return $report;
        }

        $this->CI->db->trans_begin();

        foreach ($rows as $row) {
            $existing = $this->CI->Participant_model->findByRegistrationNumber($row['payload']['registration_number']);
            $result = $this->CI->Participant_model->save($row['payload'], $existing['id'] ?? NULL);

            if (!$result['success']) {
                $this->CI->db->trans_rollback();
                $report['errors'][] = 'Baris '.$row['line_number'].': gagal menyimpan peserta '.$row['payload']['registration_number'].' ('.$result['message'].').';
                return $report;
            }

            if ($existing) {
                $report['updated_count']++;
            } else {
                $report['created_count']++;
            }
        }

        if ($this->CI->db->trans_status() === FALSE) {
            $this->CI->db->trans_rollback();
            $report['errors'][] = 'Transaksi import dibatalkan karena ada kegagalan database.';
            return $report;
        }

        $this->CI->db->trans_commit();

        $report['success'] = TRUE;
        $report['processed_count'] = count($rows);

        return $report;
    }

    private function readMatrix($filePath, $originalName)
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (in_array($extension, array('csv', 'txt'), TRUE)) {
            return $this->readCsvMatrix($filePath);
        }

        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(TRUE);
        $spreadsheet = $reader->load($filePath);

        return $spreadsheet->getActiveSheet()->toArray('', TRUE, TRUE, FALSE);
    }

    private function readCsvMatrix($filePath)
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES);
        if ($lines === FALSE || empty($lines)) {
            return array();
        }

        $delimiter = $this->detectDelimiter($lines[0]);
        $rows = array();

        $handle = fopen($filePath, 'rb');
        if ($handle === FALSE) {
            return array();
        }

        while (($row = fgetcsv($handle, 0, $delimiter)) !== FALSE) {
            $rows[] = array_map(array($this, 'normalizeCell'), $row);
        }

        fclose($handle);

        return $rows;
    }

    private function detectDelimiter($line)
    {
        $candidates = array(',', ';', "\t");
        $scores = array();

        foreach ($candidates as $delimiter) {
            $scores[$delimiter] = count(str_getcsv($line, $delimiter));
        }

        arsort($scores);

        return (string) key($scores);
    }

    private function resolveHeaderMap(array $headerRow, array &$errors)
    {
        $normalizedHeaders = array();
        foreach ($headerRow as $index => $header) {
            $normalizedHeaders[$this->normalizeHeader($header)] = $index;
        }

        $map = array();
        foreach ($this->fieldAliases as $field => $aliases) {
            foreach ($aliases as $alias) {
                $normalizedAlias = $this->normalizeHeader($alias);
                if (array_key_exists($normalizedAlias, $normalizedHeaders)) {
                    $map[$field] = $normalizedHeaders[$normalizedAlias];
                    break;
                }
            }
        }

        foreach (array('registration_number', 'full_name') as $requiredField) {
            if (!array_key_exists($requiredField, $map)) {
                $errors[] = 'Header wajib tidak ditemukan: '.$requiredField.'. Gunakan template resmi untuk menghindari salah format.';
            }
        }

        return $map;
    }

    private function extractRow(array $row, array $headerMap)
    {
        $normalized = array();

        foreach ($this->fieldAliases as $field => $aliases) {
            $index = $headerMap[$field] ?? NULL;
            $normalized[$field] = $index !== NULL && array_key_exists($index, $row)
                ? trim((string) $this->normalizeCell($row[$index]))
                : '';
        }

        return $normalized;
    }

    private function buildPayload(array $row, array $options, $lineNumber)
    {
        $errors = array();
        $warnings = array();

        $status = $this->normalizeStatus($row['status']);
        if ($status === NULL) {
            $errors[] = 'Baris '.$lineNumber.': status '.$row['status'].' tidak dikenali.';
        }

        $gender = $this->normalizeGender($row['gender']);
        if ($gender === FALSE) {
            $errors[] = 'Baris '.$lineNumber.': gender '.$row['gender'].' tidak dikenali. Gunakan M/F atau kosongkan.';
        }

        $room = NULL;
        if ($row['room_code'] !== '') {
            $room = $this->resolveRoom($row['room_code']);
            if (!$room) {
                $errors[] = 'Baris '.$lineNumber.': room_code '.$row['room_code'].' tidak ditemukan.';
            }
        } elseif (!empty($options['default_room_id'])) {
            $room = $this->CI->Room_model->find((int) $options['default_room_id']);
        }

        $session = NULL;
        if ($row['session_code'] !== '') {
            $session = $this->resolveSession($row['session_code']);
            if (!$session) {
                $errors[] = 'Baris '.$lineNumber.': session_code '.$row['session_code'].' tidak ditemukan.';
            }
        } elseif (!empty($options['default_session_id'])) {
            $session = $this->CI->Exam_session_model->find((int) $options['default_session_id']);
        }

        if ($room === NULL && $session && !empty($session['room_id'])) {
            $room = $this->CI->Room_model->find((int) $session['room_id']);
            $warnings[] = 'Baris '.$lineNumber.': room_id diambil otomatis dari sesi '.$session['code'].'.';
        }

        if ($room && $session && !empty($session['room_id']) && (int) $session['room_id'] !== (int) $room['id']) {
            $errors[] = 'Baris '.$lineNumber.': room_code '.$room['code'].' tidak cocok dengan sesi '.$session['code'].'.';
        }

        if (trim((string) $row['full_name']) === '') {
            $errors[] = 'Baris '.$lineNumber.': nama lengkap wajib diisi.';
        }

        if ($row['email'] !== '' && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Baris '.$lineNumber.': email '.$row['email'].' tidak valid.';
        }

        $payload = array(
            'registration_number' => trim((string) $row['registration_number']),
            'full_name' => trim((string) $row['full_name']),
            'email' => trim((string) $row['email']),
            'gender' => $gender === FALSE ? '' : $gender,
            'school_origin' => trim((string) $row['school_origin']),
            'class_group' => trim((string) $row['class_group']),
            'session_group' => trim((string) $row['session_group']),
            'seat_number' => trim((string) $row['seat_number']),
            'moodle_username' => trim((string) $row['moodle_username']),
            'initial_password' => trim((string) $row['initial_password']),
            'room_id' => $room['id'] ?? '',
            'exam_session_id' => $session['id'] ?? '',
            'status' => $status ?: 'registered',
            'notes' => trim((string) $row['notes']),
        );

        return array(
            'errors' => $errors,
            'warnings' => $warnings,
            'row' => array(
                'line_number' => $lineNumber,
                'payload' => $payload,
            ),
        );
    }

    private function normalizeStatus($value)
    {
        $normalized = strtolower(trim((string) $value));
        if ($normalized === '') {
            return 'registered';
        }

        $map = array(
            'registered' => 'registered',
            'verify' => 'verified',
            'verified' => 'verified',
            'in-room' => 'in-room',
            'in room' => 'in-room',
            'in_room' => 'in-room',
            'submitted' => 'submitted',
        );

        return $map[$normalized] ?? NULL;
    }

    private function normalizeGender($value)
    {
        $normalized = strtolower(trim((string) $value));
        if ($normalized === '') {
            return '';
        }

        $map = array(
            'm' => 'M',
            'male' => 'M',
            'l' => 'M',
            'lk' => 'M',
            'laki-laki' => 'M',
            'f' => 'F',
            'female' => 'F',
            'p' => 'F',
            'pr' => 'F',
            'perempuan' => 'F',
        );

        return $map[$normalized] ?? FALSE;
    }

    private function resolveRoom($code)
    {
        $normalized = strtoupper(trim((string) $code));
        if (!array_key_exists($normalized, $this->roomCache)) {
            $this->roomCache[$normalized] = $this->CI->Room_model->findByCode($normalized);
        }

        return $this->roomCache[$normalized];
    }

    private function resolveSession($code)
    {
        $normalized = strtoupper(trim((string) $code));
        if (!array_key_exists($normalized, $this->sessionCache)) {
            $this->sessionCache[$normalized] = $this->CI->Exam_session_model->findByCode($normalized);
        }

        return $this->sessionCache[$normalized];
    }

    private function isRowBlank(array $row)
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return FALSE;
            }
        }

        return TRUE;
    }

    private function normalizeHeader($value)
    {
        $value = strtolower(trim((string) $value));
        $value = str_replace(array('-', ' '), '_', $value);

        return preg_replace('/[^a-z0-9_]/', '', $value);
    }

    private function normalizeCell($value)
    {
        if (is_string($value)) {
            $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);
        }

        return $value;
    }
}
