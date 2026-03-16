<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Moodle_bridge_service
{
    private $lastError = '';
    private $lastPayload = array();

    public function applyQuizAccess($quizId, $token, $locked)
    {
        return $this->runScript('apply_quiz_access.php', array(
            'quizid' => (int) $quizId,
            'token' => (string) $token,
            'lock' => (int) ($locked ? 1 : 0),
        ));
    }

    public function bootstrapDemo(array $options = array())
    {
        return $this->runScript('bootstrap_demo.php', array(
            'course-shortname' => $options['course_shortname'] ?? 'CBT-DEMO-2026',
            'course-fullname' => $options['course_fullname'] ?? 'Demo Ujian CBT 2026',
        ));
    }

    public function lastError()
    {
        return $this->lastError;
    }

    public function lastPayload()
    {
        return $this->lastPayload;
    }

    private function runScript($scriptName, array $arguments)
    {
        $scriptPath = rtrim(MOODLE_MOUNT_PATH, '/').'/local/cbtbridge/cli/'.$scriptName;
        if (!is_file($scriptPath)) {
            $this->lastError = 'Script bridge Moodle tidak ditemukan: '.$scriptPath;
            $this->lastPayload = array();
            return array(
                'success' => FALSE,
                'message' => $this->lastError,
            );
        }

        $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg($scriptPath);
        foreach ($arguments as $key => $value) {
            if ($value === NULL) {
                continue;
            }

            $command .= ' --'.$key.'='.escapeshellarg((string) $value);
        }

        $output = array();
        $exitCode = 1;
        exec($command.' 2>&1', $output, $exitCode);
        $rawOutput = trim(implode("\n", $output));

        $payload = json_decode($rawOutput, TRUE);
        if (!is_array($payload)) {
            $this->lastError = $rawOutput !== ''
                ? $rawOutput
                : 'Bridge Moodle merespons tanpa payload JSON yang valid.';
            $this->lastPayload = array();
            return array(
                'success' => FALSE,
                'message' => $this->lastError,
                'exit_code' => $exitCode,
            );
        }

        $this->lastPayload = $payload;
        $this->lastError = !empty($payload['success']) ? '' : ($payload['message'] ?? 'Bridge Moodle gagal diproses.');

        return array(
            'success' => !empty($payload['success']) && $exitCode === 0,
            'message' => $payload['message'] ?? ($exitCode === 0 ? 'OK' : 'Bridge Moodle gagal diproses.'),
            'payload' => $payload['result'] ?? array(),
            'exit_code' => $exitCode,
            'raw' => $payload,
        );
    }
}
