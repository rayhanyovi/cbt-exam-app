<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function app_setting(array $settings, $key, $default = '')
{
    return array_key_exists($key, $settings) ? $settings[$key] : $default;
}

function nav_active($segment, $value)
{
    return $segment === $value ? 'is-active' : '';
}

function user_has_role(array $user, $roles)
{
    $roles = is_array($roles) ? $roles : array($roles);
    return in_array($user['role'] ?? '', $roles, TRUE);
}

function user_is_admin(array $user)
{
    return user_has_role($user, array('superadmin', 'admin'));
}

function role_label($role)
{
    $map = array(
        'superadmin' => 'Super Admin',
        'admin' => 'Administrator',
        'proctor' => 'Admin Ruang',
    );

    return $map[$role] ?? ucfirst((string) $role);
}

function setting_bool(array $settings, $key, $default = FALSE)
{
    $value = app_setting($settings, $key, $default ? '1' : '0');
    return in_array((string) $value, array('1', 'true', 'yes', 'on'), TRUE);
}

function setting_int(array $settings, $key, $default = 0)
{
    return (int) app_setting($settings, $key, (string) $default);
}

function input_checked($checked)
{
    return $checked ? 'checked' : '';
}

function status_badge_class($status)
{
    $map = array(
        'draft' => 'badge-soft-slate',
        'scheduled' => 'badge-soft-blue',
        'active' => 'badge-soft-emerald',
        'completed' => 'badge-soft-gold',
        'archived' => 'badge-soft-slate',
        'registered' => 'badge-soft-blue',
        'verified' => 'badge-soft-emerald',
        'in-room' => 'badge-soft-gold',
        'submitted' => 'badge-soft-slate',
        'graded' => 'badge-soft-emerald',
        'absent' => 'badge-soft-red',
        'not_started' => 'badge-soft-blue',
        'logged_in' => 'badge-soft-blue',
        'in_progress' => 'badge-soft-gold',
        'reset_pending' => 'badge-soft-red',
        'logged_out' => 'badge-soft-slate',
        'superadmin' => 'badge-soft-emerald',
        'admin' => 'badge-soft-blue',
        'proctor' => 'badge-soft-gold',
    );

    return $map[$status] ?? 'badge-soft-slate';
}

function login_state_label($state)
{
    $map = array(
        'not_started' => 'Belum Login',
        'logged_in' => 'Sudah Login',
        'in_progress' => 'Sedang Mengerjakan',
        'submitted' => 'Sudah Submit',
        'reset_pending' => 'Perlu Reset',
        'logged_out' => 'Logout',
    );

    return $map[$state] ?? ucfirst(str_replace('_', ' ', (string) $state));
}

function result_attempt_label($state)
{
    $map = array(
        'not_started' => 'Belum Mulai',
        'in_progress' => 'Sedang Mengerjakan',
        'submitted' => 'Sudah Submit',
        'graded' => 'Sudah Dinilai',
        'absent' => 'Tidak Hadir',
    );

    return $map[$state] ?? ucfirst(str_replace('_', ' ', (string) $state));
}

function runtime_source_label($source)
{
    $map = array(
        'local' => 'Internal Admin',
        'moodle' => 'Moodle Live',
        'fallback' => 'Fallback Lokal',
    );

    return $map[$source] ?? ucfirst(str_replace('_', ' ', (string) $source));
}

function result_source_label($source)
{
    $map = array(
        'manual' => 'Manual',
        'runtime_seed' => 'Snapshot Internal',
        'moodle_sync' => 'Moodle Live',
    );

    return $map[$source] ?? ucfirst(str_replace('_', ' ', (string) $source));
}

function score_display($score)
{
    if ($score === NULL || $score === '') {
        return '-';
    }

    return number_format((float) $score, 2, '.', '');
}

function yes_no_options()
{
    return array(
        '' => 'Pilih opsi',
        'M' => 'Laki-laki',
        'F' => 'Perempuan',
    );
}

function moodle_path_status($path)
{
    if (is_dir($path)) {
        return array('label' => 'Tersedia', 'class' => 'ok');
    }

    return array('label' => 'Belum termount', 'class' => 'warn');
}

function bytes_human($bytes)
{
    if ($bytes === NULL || $bytes === FALSE) {
        return '-';
    }

    $bytes = (float) $bytes;
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    $index = 0;

    while ($bytes >= 1024 && $index < count($units) - 1) {
        $bytes /= 1024;
        $index++;
    }

    $precision = $index === 0 ? 0 : 2;

    return number_format($bytes, $precision, '.', '').' '.$units[$index];
}

function percent_human($value)
{
    if ($value === NULL || $value === FALSE) {
        return '-';
    }

    return number_format((float) $value, 1, '.', '').'%';
}

function uptime_human($seconds)
{
    if ($seconds === NULL || $seconds === FALSE) {
        return '-';
    }

    $seconds = max(0, (int) $seconds);
    $days = intdiv($seconds, 86400);
    $seconds %= 86400;
    $hours = intdiv($seconds, 3600);
    $seconds %= 3600;
    $minutes = intdiv($seconds, 60);

    $parts = array();
    if ($days > 0) {
        $parts[] = $days.' hari';
    }
    if ($hours > 0) {
        $parts[] = $hours.' jam';
    }
    if ($minutes > 0 || empty($parts)) {
        $parts[] = $minutes.' menit';
    }

    return implode(' ', $parts);
}
