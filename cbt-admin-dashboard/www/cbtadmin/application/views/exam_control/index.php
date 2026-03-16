<?php
$tokenVisible = setting_bool($settings, 'token_visible');
$loginLocked = setting_bool($settings, 'login_locked');
$resumeTimer = setting_bool($settings, 'resume_timer_enabled', TRUE);
$antiNewtab = setting_bool($settings, 'anti_newtab_enabled');
?>
<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a>
        </li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('exam-control'); ?>">Kontrol Ujian</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Kontrol Ujian</div>
                    <div class="card-tools">
                        <div class="legacy-status-summary">
                            <span class="legacy-summary-chip">Token: <?= $tokenVisible && app_setting($settings, 'current_token', '') !== '' ? html_escape(app_setting($settings, 'current_token', '')) : 'Hidden'; ?></span>
                            <span class="legacy-summary-chip">Lock: <?= $loginLocked ? 'Aktif' : 'Normal'; ?></span>
                            <span class="legacy-summary-chip">Moodle: <?= !empty($moodle_ready) ? 'Detected' : 'Pending'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($active_session) && !empty($active_session['moodle_quiz_id'])): ?>
                    <div class="alert alert-success">
                        Session live dipetakan ke <strong><?= html_escape($active_session['moodle_quiz_name'] ?: 'Quiz #'.$active_session['moodle_quiz_id']); ?></strong>.
                    </div>
                <?php elseif (empty($moodle_ready)): ?>
                    <div class="alert alert-warning">Moodle belum ter-install atau belum terbaca oleh admin.</div>
                <?php else: ?>
                    <div class="alert alert-warning">Session aktif wajib dipetakan dulu ke quiz Moodle dari menu <strong>Sesi Ujian</strong>.</div>
                <?php endif; ?>

                <form method="post">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="active_exam_activity_id">Kegiatan Aktif</label>
                            <?= form_dropdown('active_exam_activity_id', $activity_options, set_value('active_exam_activity_id', app_setting($settings, 'active_exam_activity_id', '')), 'id="active_exam_activity_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="active_exam_session_id">Sesi Aktif</label>
                            <?= form_dropdown('active_exam_session_id', $session_options, set_value('active_exam_session_id', app_setting($settings, 'active_exam_session_id', '')), 'id="active_exam_session_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="current_token">Token Global Aktif</label>
                            <input id="current_token" name="current_token" type="text" class="form-control" value="<?= html_escape(set_value('current_token', app_setting($settings, 'current_token', ''))); ?>">
                        </div>
                        <div class="form-group">
                            <label for="anti_submit_minutes">Anti Submit</label>
                            <input id="anti_submit_minutes" name="anti_submit_minutes" type="number" min="0" class="form-control" value="<?= html_escape(set_value('anti_submit_minutes', app_setting($settings, 'anti_submit_minutes', '1000'))); ?>">
                        </div>
                    </div>

                    <div class="legacy-checkbox-grid">
                        <label class="legacy-checkbox-item"><input type="hidden" name="token_visible" value="0"><input name="token_visible" type="checkbox" value="1" <?= input_checked(setting_bool($settings, 'token_visible')); ?>> Tampilkan token di dashboard</label>
                        <label class="legacy-checkbox-item"><input type="hidden" name="login_locked" value="0"><input name="login_locked" type="checkbox" value="1" <?= input_checked(setting_bool($settings, 'login_locked')); ?>> Blok start attempt baru</label>
                        <label class="legacy-checkbox-item"><input type="hidden" name="resume_timer_enabled" value="0"><input name="resume_timer_enabled" type="checkbox" value="1" <?= input_checked(setting_bool($settings, 'resume_timer_enabled', TRUE)); ?>> Aktifkan resume timer</label>
                        <label class="legacy-checkbox-item"><input type="hidden" name="anti_newtab_enabled" value="0"><input name="anti_newtab_enabled" type="checkbox" value="1" <?= input_checked(setting_bool($settings, 'anti_newtab_enabled')); ?>> Aktifkan anti newtab</label>
                    </div>

                    <div class="form-group mt-3">
                        <label for="runtime_notes">Catatan Runtime</label>
                        <textarea id="runtime_notes" name="runtime_notes" rows="4" class="form-control"><?= html_escape(set_value('runtime_notes', app_setting($settings, 'runtime_notes', ''))); ?></textarea>
                    </div>

                    <?php if (!empty($active_quiz)): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-info mb-3">
                                    <strong><?= html_escape($active_quiz['quiz_name']); ?></strong><br>
                                    <?= html_escape($active_quiz['course_shortname']); ?> | Quiz ID <?= (int) $active_quiz['quiz_id']; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info mb-3">
                                    Open: <?= !empty($active_quiz['timeopen']) ? html_escape(date('Y-m-d H:i', (int) $active_quiz['timeopen'])) : '-'; ?><br>
                                    Close: <?= !empty($active_quiz['timeclose']) ? html_escape(date('Y-m-d H:i', (int) $active_quiz['timeclose'])) : '-'; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-success">Simpan dan Sinkronkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
