<?php
$segment = $this->uri->segment(1) ?: 'dashboard';
$siteName = app_setting($site_settings, 'site_name', $app_name);
$schoolName = app_setting($site_settings, 'school_name', APP_SCHOOL_NAME);
$userLabel = $current_user['username'] ?: $current_user['email'];
?>
<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user legacy-user-card">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm mr-3">
                        <img src="<?= base_url('theme/azzara/assets/img/avatar.png'); ?>" alt="avatar" class="avatar-img rounded-circle">
                    </div>
                    <div class="info p-0">
                        <span class="legacy-user-id"><?= html_escape($userLabel); ?></span>
                        <span class="user-level"><?= html_escape($current_user['full_name']); ?></span>
                        <span class="legacy-user-role"><?= html_escape(role_label($current_user['role'])); ?></span>
                    </div>
                </div>
            </div>

            <ul class="nav nav-collapse legacy-sidebar-subnav">
                <li>
                    <a href="<?= rtrim(app_setting($site_settings, 'moodle_base_url', base_url('../')), '/'); ?>/admin/index.php" target="_blank" rel="noopener">
                        <span class="sub-item">Buka Admin Moodle</span>
                    </a>
                </li>
            </ul>

            <ul class="nav nav-primary">
                <li class="nav-item <?= nav_active($segment, 'dashboard') ? 'active' : ''; ?>">
                    <a href="<?= site_url('dashboard'); ?>"><i class="fas fa-home"></i><p>Dashboard</p></a>
                </li>
                <li class="nav-item <?= nav_active($segment, 'participants') ? 'active' : ''; ?>">
                    <a href="<?= site_url('participants'); ?>"><i class="fas fa-users"></i><p>Peserta</p></a>
                </li>
                <li class="nav-item <?= nav_active($segment, 'participant-status') ? 'active' : ''; ?>">
                    <a href="<?= site_url('participant-status'); ?>"><i class="fas fa-user-check"></i><p>Status Peserta</p></a>
                </li>
                <li class="nav-item <?= nav_active($segment, 'reset-login') ? 'active' : ''; ?>">
                    <a href="<?= site_url('reset-login'); ?>"><i class="fas fa-key"></i><p>Reset Login</p></a>
                </li>
                <li class="nav-item <?= nav_active($segment, 'documents') ? 'active' : ''; ?>">
                    <a href="<?= site_url('documents'); ?>"><i class="fas fa-print"></i><p>Dokumen Ujian</p></a>
                </li>
                <li class="nav-item <?= nav_active($segment, 'results') ? 'active' : ''; ?>">
                    <a href="<?= site_url('results'); ?>"><i class="fas fa-poll"></i><p>Hasil Ujian</p></a>
                </li>
                <?php if (user_is_admin($current_user)): ?>
                    <li class="nav-item <?= nav_active($segment, 'activities') ? 'active' : ''; ?>">
                        <a href="<?= site_url('activities'); ?>"><i class="fas fa-calendar-alt"></i><p>Kegiatan Ujian</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'exam-control') ? 'active' : ''; ?>">
                        <a href="<?= site_url('exam-control'); ?>"><i class="fas fa-sliders-h"></i><p>Kontrol Ujian</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'rooms') ? 'active' : ''; ?>">
                        <a href="<?= site_url('rooms'); ?>"><i class="fas fa-door-open"></i><p>Ruang Ujian</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'exam-sessions') ? 'active' : ''; ?>">
                        <a href="<?= site_url('exam-sessions'); ?>"><i class="fas fa-clock"></i><p>Sesi Ujian</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'proctors') ? 'active' : ''; ?>">
                        <a href="<?= site_url('proctors'); ?>"><i class="fas fa-user-shield"></i><p>Admin Ruang</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'moodle-integration') ? 'active' : ''; ?>">
                        <a href="<?= site_url('moodle-integration'); ?>"><i class="fas fa-plug"></i><p>Moodle Integration</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'activity-logs') ? 'active' : ''; ?>">
                        <a href="<?= site_url('activity-logs'); ?>"><i class="fas fa-history"></i><p>Audit Log</p></a>
                    </li>
                    <li class="nav-item <?= nav_active($segment, 'settings') ? 'active' : ''; ?>">
                        <a href="<?= site_url('settings'); ?>"><i class="fas fa-cog"></i><p>Pengaturan</p></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
