<?php
$siteName = app_setting($settings, 'site_name', APP_NAME);
$schoolName = app_setting($settings, 'school_name', APP_SCHOOL_NAME);
?>
<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('settings'); ?>">Pengaturan</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Status Mount</div>
                </div>
            </div>
            <div class="card-body">
                <div class="status-list">
                    <div class="status-row">
                        <span>Moodle mount</span>
                        <span class="status-pill <?= $moodle_status['class']; ?>"><?= html_escape($moodle_status['label']); ?></span>
                    </div>
                    <div class="status-row">
                        <span>Moodledata mount</span>
                        <span class="status-pill <?= $moodledata_status['class']; ?>"><?= html_escape($moodledata_status['label']); ?></span>
                    </div>
                    <div class="status-row">
                        <span>Identitas aktif</span>
                        <span class="status-link"><?= html_escape($siteName); ?> / <?= html_escape($schoolName); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Konfigurasi Dasar</div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="site_name">Nama aplikasi</label>
                            <input id="site_name" name="site_name" type="text" class="form-control" value="<?= html_escape(set_value('site_name', app_setting($settings, 'site_name', APP_NAME))); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="school_name">Nama instansi</label>
                            <input id="school_name" name="school_name" type="text" class="form-control" value="<?= html_escape(set_value('school_name', app_setting($settings, 'school_name', APP_SCHOOL_NAME))); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="moodle_base_url">URL Moodle</label>
                            <input id="moodle_base_url" name="moodle_base_url" type="text" class="form-control" value="<?= html_escape(set_value('moodle_base_url', app_setting($settings, 'moodle_base_url', 'http://localhost/'))); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="timezone">Timezone</label>
                            <input id="timezone" name="timezone" type="text" class="form-control" value="<?= html_escape(set_value('timezone', app_setting($settings, 'timezone', 'Asia/Jakarta'))); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="contact_email">Email kontak</label>
                            <input id="contact_email" name="contact_email" type="email" class="form-control" value="<?= html_escape(set_value('contact_email', app_setting($settings, 'contact_email', 'admin@cbt.local'))); ?>">
                        </div>
                        <div class="form-group">
                            <label for="support_phone">Nomor kontak</label>
                            <input id="support_phone" name="support_phone" type="text" class="form-control" value="<?= html_escape(set_value('support_phone', app_setting($settings, 'support_phone', ''))); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan operasional</label>
                        <textarea id="notes" name="notes" rows="5" class="form-control"><?= html_escape(set_value('notes', app_setting($settings, 'notes', ''))); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan pengaturan</button>
                </form>
            </div>
        </div>
    </div>
</div>
