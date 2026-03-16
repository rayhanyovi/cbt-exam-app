<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Moodle_maintenance_service
{
    private $dataroot;

    public function __construct()
    {
        $this->dataroot = rtrim(MOODLEDATA_MOUNT_PATH, '/');
    }

    public function snapshot()
    {
        $cacheTargets = $this->cacheTargets();
        $purgeCount = 0;
        $deleteCount = 0;

        foreach ($cacheTargets as $target) {
            if (!empty($target['included_in_purge'])) {
                $purgeCount++;
            }
            if (!empty($target['included_in_delete'])) {
                $deleteCount++;
            }
        }

        return array(
            'hostname' => gethostname() ?: php_uname('n'),
            'php_version' => PHP_VERSION,
            'server_time' => date('Y-m-d H:i:s'),
            'uptime_seconds' => $this->uptimeSeconds(),
            'load_average' => $this->loadAverage(),
            'memory' => $this->memoryStats(),
            'disk' => $this->diskStats($this->dataroot),
            'dataroot' => $this->dataroot,
            'dataroot_exists' => is_dir($this->dataroot),
            'dataroot_writable' => is_dir($this->dataroot) && is_writable($this->dataroot),
            'cache_targets' => $cacheTargets,
            'purge_target_count' => $purgeCount,
            'delete_target_count' => $deleteCount,
        );
    }

    public function purgeCaches()
    {
        return $this->clearTargets(array('cache', 'localcache', 'muc'), 'purge');
    }

    public function deleteCaches()
    {
        return $this->clearTargets(array('cache', 'localcache', 'muc', 'temp', 'trashdir'), 'delete');
    }

    public function cacheTargets()
    {
        $targets = array();
        foreach ($this->targetDefinitions() as $key => $definition) {
            $targets[] = $this->targetSnapshot($key, $definition);
        }

        return $targets;
    }

    private function clearTargets(array $keys, $mode)
    {
        if (!is_dir($this->dataroot)) {
            return array(
                'success' => FALSE,
                'message' => 'Moodledata belum termount, jadi cache tidak bisa dikelola dari UI admin.',
                'details' => array(),
            );
        }

        if (!is_writable($this->dataroot)) {
            return array(
                'success' => FALSE,
                'message' => 'Moodledata termount tetapi tidak writable dari container admin.',
                'details' => array(),
            );
        }

        $summary = array(
            'mode' => $mode,
            'cleared_files' => 0,
            'cleared_dirs' => 0,
            'targets' => array(),
            'errors' => array(),
        );

        foreach ($keys as $key) {
            $definitions = $this->targetDefinitions();
            if (!array_key_exists($key, $definitions)) {
                continue;
            }

            $result = $this->clearTarget($key, $definitions[$key]);
            $summary['targets'][] = $result;
            $summary['cleared_files'] += (int) ($result['cleared_files'] ?? 0);
            $summary['cleared_dirs'] += (int) ($result['cleared_dirs'] ?? 0);

            if (empty($result['success']) && !empty($result['message'])) {
                $summary['errors'][] = $result['label'].': '.$result['message'];
            }
        }

        $success = empty($summary['errors']);
        if ($success) {
            $message = ucfirst($mode).' cache Moodle selesai. File dibersihkan: '.$summary['cleared_files'].', direktori: '.$summary['cleared_dirs'].'.';
        } else {
            $message = ucfirst($mode).' cache Moodle selesai dengan catatan: '.implode(' | ', $summary['errors']);
        }

        return array(
            'success' => $success,
            'message' => $message,
            'details' => $summary,
        );
    }

    private function clearTarget($key, array $definition)
    {
        $path = $this->targetPath($definition['relative_path']);
        $result = array(
            'key' => $key,
            'label' => $definition['label'],
            'path' => $path,
            'cleared_files' => 0,
            'cleared_dirs' => 0,
            'success' => TRUE,
            'message' => '',
        );

        if (is_link($path)) {
            $result['success'] = FALSE;
            $result['message'] = 'Target berupa symbolic link dan sengaja tidak disentuh.';
            return $result;
        }

        if (!file_exists($path)) {
            if (!@mkdir($path, 0775, TRUE) && !is_dir($path)) {
                $result['success'] = FALSE;
                $result['message'] = 'Direktori target tidak ada dan gagal dibuat.';
            }

            return $result;
        }

        if (!is_dir($path)) {
            $result['success'] = FALSE;
            $result['message'] = 'Target bukan direktori.';
            return $result;
        }

        if (!is_writable($path)) {
            $result['success'] = FALSE;
            $result['message'] = 'Direktori target tidak writable.';
            return $result;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $pathname = $item->getPathname();
            $deleted = FALSE;

            if ($item->isLink()) {
                $deleted = @unlink($pathname);
            } elseif ($item->isDir()) {
                $deleted = @rmdir($pathname);
                if ($deleted) {
                    $result['cleared_dirs']++;
                }
            } else {
                $deleted = @unlink($pathname);
                if ($deleted) {
                    $result['cleared_files']++;
                }
            }

            if (!$deleted) {
                $result['success'] = FALSE;
                $result['message'] = 'Ada file atau direktori yang gagal dibersihkan.';
            }
        }

        return $result;
    }

    private function targetSnapshot($key, array $definition)
    {
        $path = $this->targetPath($definition['relative_path']);
        $exists = is_dir($path);
        $stats = $exists ? $this->directoryStats($path) : array(
            'size_bytes' => 0,
            'file_count' => 0,
            'dir_count' => 0,
        );

        return array(
            'key' => $key,
            'label' => $definition['label'],
            'relative_path' => $definition['relative_path'],
            'path' => $path,
            'exists' => $exists,
            'writable' => $exists && is_writable($path),
            'size_bytes' => $stats['size_bytes'],
            'file_count' => $stats['file_count'],
            'dir_count' => $stats['dir_count'],
            'included_in_purge' => !empty($definition['included_in_purge']),
            'included_in_delete' => !empty($definition['included_in_delete']),
            'notes' => $definition['notes'],
        );
    }

    private function directoryStats($path)
    {
        $stats = array(
            'size_bytes' => 0,
            'file_count' => 0,
            'dir_count' => 0,
        );

        if (!is_dir($path) || is_link($path)) {
            return $stats;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isLink()) {
                $stats['file_count']++;
                continue;
            }

            if ($item->isDir()) {
                $stats['dir_count']++;
                continue;
            }

            $stats['file_count']++;
            $stats['size_bytes'] += (int) $item->getSize();
        }

        return $stats;
    }

    private function diskStats($path)
    {
        if (!is_dir($path)) {
            return array(
                'total_bytes' => NULL,
                'free_bytes' => NULL,
                'used_bytes' => NULL,
                'usage_percent' => NULL,
            );
        }

        $total = @disk_total_space($path);
        $free = @disk_free_space($path);
        $used = ($total !== FALSE && $free !== FALSE) ? $total - $free : NULL;
        $usagePercent = ($total && $used !== NULL)
            ? ($used / $total) * 100
            : NULL;

        return array(
            'total_bytes' => $total !== FALSE ? (int) $total : NULL,
            'free_bytes' => $free !== FALSE ? (int) $free : NULL,
            'used_bytes' => $used !== NULL ? (int) $used : NULL,
            'usage_percent' => $usagePercent,
        );
    }

    private function memoryStats()
    {
        $meminfo = $this->procMeminfo();
        if (empty($meminfo['MemTotal'])) {
            return array(
                'total_bytes' => NULL,
                'available_bytes' => NULL,
                'used_bytes' => NULL,
                'usage_percent' => NULL,
            );
        }

        $total = (int) $meminfo['MemTotal'] * 1024;
        $available = !empty($meminfo['MemAvailable'])
            ? (int) $meminfo['MemAvailable'] * 1024
            : NULL;
        $used = $available !== NULL ? $total - $available : NULL;
        $usagePercent = ($total > 0 && $used !== NULL)
            ? ($used / $total) * 100
            : NULL;

        return array(
            'total_bytes' => $total,
            'available_bytes' => $available,
            'used_bytes' => $used,
            'usage_percent' => $usagePercent,
        );
    }

    private function procMeminfo()
    {
        $path = '/proc/meminfo';
        if (!is_readable($path)) {
            return array();
        }

        $rows = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($rows === FALSE) {
            return array();
        }

        $result = array();
        foreach ($rows as $row) {
            if (preg_match('/^([^:]+):\s+([0-9]+)/', $row, $matches)) {
                $result[$matches[1]] = $matches[2];
            }
        }

        return $result;
    }

    private function loadAverage()
    {
        if (!function_exists('sys_getloadavg')) {
            return array();
        }

        $values = sys_getloadavg();
        if (!is_array($values)) {
            return array();
        }

        return array_map(static function ($value) {
            return round((float) $value, 2);
        }, $values);
    }

    private function uptimeSeconds()
    {
        $path = '/proc/uptime';
        if (!is_readable($path)) {
            return NULL;
        }

        $content = trim((string) @file_get_contents($path));
        if ($content === '') {
            return NULL;
        }

        $parts = preg_split('/\s+/', $content);

        return isset($parts[0]) ? (int) floor((float) $parts[0]) : NULL;
    }

    private function targetDefinitions()
    {
        return array(
            'cache' => array(
                'label' => 'Cache utama',
                'relative_path' => 'cache',
                'included_in_purge' => TRUE,
                'included_in_delete' => TRUE,
                'notes' => 'Cache utama Moodle.',
            ),
            'localcache' => array(
                'label' => 'Local cache',
                'relative_path' => 'localcache',
                'included_in_purge' => TRUE,
                'included_in_delete' => TRUE,
                'notes' => 'Cache lokal hasil build dan metadata.',
            ),
            'muc' => array(
                'label' => 'MUC cache',
                'relative_path' => 'muc',
                'included_in_purge' => TRUE,
                'included_in_delete' => TRUE,
                'notes' => 'Universal cache store Moodle.',
            ),
            'temp' => array(
                'label' => 'Temp',
                'relative_path' => 'temp',
                'included_in_purge' => FALSE,
                'included_in_delete' => TRUE,
                'notes' => 'File sementara selama proses ujian/import.',
            ),
            'trashdir' => array(
                'label' => 'Trash',
                'relative_path' => 'trashdir',
                'included_in_purge' => FALSE,
                'included_in_delete' => TRUE,
                'notes' => 'File buangan Moodle yang aman dibersihkan.',
            ),
        );
    }

    private function targetPath($relativePath)
    {
        return $this->dataroot.'/'.trim($relativePath, '/');
    }
}
