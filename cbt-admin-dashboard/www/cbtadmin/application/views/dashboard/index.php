<?php
$siteName = app_setting($site_settings, 'site_name', $app_name);
$schoolName = app_setting($site_settings, 'school_name', APP_SCHOOL_NAME);
$moodleBaseUrl = rtrim(app_setting($site_settings, 'moodle_base_url', base_url('../')), '/');
$tokenVisible = setting_bool($runtime_settings, 'token_visible');
$loginLocked = setting_bool($runtime_settings, 'login_locked');
$resumeTimer = setting_bool($runtime_settings, 'resume_timer_enabled', TRUE);
$antiNewtab = setting_bool($runtime_settings, 'anti_newtab_enabled');
$antiSubmitMinutes = setting_int($runtime_settings, 'anti_submit_minutes', 1000);
$isAdmin = user_is_admin($current_user);
$loginLabel = $isAdmin ? 'Administrator Utama' : 'Admin Ruang '.html_escape($current_user['room_code'] ?: '-');
?>

<div class="page-header">
    <h4 class="page-title">Dashboard</h4>
</div>

<?php if ($isAdmin && empty($current_activity)): ?>
    <div class="alert alert-warning">
        Kegiatan aktif belum dipilih. Tentukan dulu kegiatan ujian dan sesi aktif supaya kontrol runtime mengarah ke ujian yang benar.
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round legacy-stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <p class="card-category"><a class="dash-link legacy-stat-link" href="<?= site_url('participants'); ?>"><i class="fa fa-angle-double-right"></i> Peserta</a></p>
                            <h4 class="card-title"><?= (int) $summary['participant_count']; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round legacy-stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="far fa-folder"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <p class="card-category"><a class="dash-link legacy-stat-link" href="<?= site_url('rooms'); ?>"><i class="fa fa-angle-double-right"></i> Ruang</a></p>
                            <h4 class="card-title"><?= (int) $summary['room_count']; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round legacy-stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="far fa-chart-bar"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <p class="card-category"><a class="dash-link legacy-stat-link" href="<?= site_url('reset-login'); ?>"><i class="fa fa-angle-double-right"></i> Aktif</a></p>
                            <h4 class="card-title"><?= (int) $summary['active_participant_count']; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round legacy-stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-secondary bubble-shadow-small">
                            <i class="far fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="col col-stats ml-3 ml-sm-0">
                        <div class="numbers">
                            <p class="card-category"><a class="dash-link legacy-stat-link" href="<?= site_url('participant-status'); ?>"><i class="fa fa-angle-double-right"></i> Belum Submit</a></p>
                            <h4 class="card-title"><?= (int) $summary['active_participant_count']; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><i class="fa fa-desktop"></i> Informasi</div>
                </div>
            </div>
            <div class="card-body">
                <div class="legacy-info">
                    <p><b>Anda login sebagai <?= $loginLabel; ?></b></p>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Status</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= $loginLocked ? 'Login Baru Dikunci' : 'AKTIF'; ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Nama Sekolah</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= strtoupper(html_escape($schoolName)); ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Kegiatan Aktif</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= html_escape($current_activity['title'] ?? 'Belum dipilih'); ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Sesi Aktif</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= html_escape($current_session['title'] ?? 'Belum dipilih'); ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Quiz Moodle</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= html_escape($current_session['moodle_quiz_name'] ?? 'Belum dipetakan'); ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Token</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= $tokenVisible ? html_escape(app_setting($runtime_settings, 'current_token', '-')) : 'Disembunyikan'; ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Resume Timer</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= $resumeTimer ? 'ON' : 'OFF'; ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Anti Newtab</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= $antiNewtab ? 'ON' : 'OFF'; ?></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Anti Submit</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= (int) $antiSubmitMinutes; ?> menit</b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>URL Moodle</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<a href="<?= $moodleBaseUrl; ?>" target="_blank" rel="noopener"><?= html_escape($moodleBaseUrl); ?></a></b></div>
                    </div>
                    <div class="row legacy-info-row">
                        <div class="col-md-3"><b>Mount Moodle</b></div>
                        <div class="col-md-9"><b>: &nbsp;&nbsp;<?= html_escape($moodle_status['label'] ?? '-'); ?> / Moodledata <?= html_escape($moodledata_status['label'] ?? '-'); ?></b></div>
                    </div>
                </div>
            </div>
            <div class="card-footer small text-muted">
                Semoga lancar dan sukses!
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Ringkasan Operasional</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Sesi Ujian
                        <span class="badge badge-primary badge-pill"><?= (int) $summary['session_count']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Sesi Aktif
                        <span class="badge badge-primary badge-pill"><?= (int) $summary['active_session_count']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Perlu Reset
                        <span class="badge badge-warning badge-pill"><?= (int) $summary['reset_pending_count']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Blocked
                        <span class="badge badge-danger badge-pill"><?= (int) $summary['blocked_participant_count']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Submitted
                        <span class="badge badge-success badge-pill"><?= (int) $summary['submitted_participant_count']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Hasil Dinilai
                        <span class="badge badge-info badge-pill"><?= (int) $summary['graded_result_count']; ?></span>
                    </li>
                    <?php if ($isAdmin): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Admin Ruang
                            <span class="badge badge-secondary badge-pill"><?= (int) $summary['proctor_count']; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Kegiatan Ujian
                            <span class="badge badge-secondary badge-pill"><?= (int) $summary['activity_count']; ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Sesi Mendatang</h4>
            </div>
            <div class="card-body">
                <?php if ($upcoming_sessions): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sesi</th>
                                    <th>Tanggal</th>
                                    <th>Ruang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcoming_sessions as $session): ?>
                                    <tr>
                                        <td>
                                            <?= html_escape($session['title']); ?><br>
                                            <small class="text-muted"><?= html_escape(substr($session['start_time'], 0, 5)); ?> - <?= html_escape(substr($session['end_time'], 0, 5)); ?></small>
                                        </td>
                                        <td><?= html_escape($session['exam_date']); ?></td>
                                        <td><?= html_escape($session['room_name'] ?: '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada sesi aktif atau terjadwal.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Aktivitas Terbaru</h4>
            </div>
            <div class="card-body">
                <?php if ($recent_logs): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Aksi</th>
                                    <th>Operator</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_logs as $log): ?>
                                    <tr>
                                        <td><?= html_escape($log['created_at']); ?></td>
                                        <td>
                                            <?= html_escape($log['action']); ?><br>
                                            <small class="text-muted"><?= html_escape($log['description']); ?></small>
                                        </td>
                                        <td><?= html_escape($log['full_name'] ?: 'System'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada aktivitas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
