<?php
$moodleBaseUrl = rtrim(app_setting($site_settings, 'moodle_base_url', base_url('../')), '/');
$memory = $maintenance['memory'];
$disk = $maintenance['disk'];
$loadAverage = !empty($maintenance['load_average'])
    ? implode(' / ', array_map(static function ($value) { return number_format((float) $value, 2, '.', ''); }, $maintenance['load_average']))
    : '-';
$formatUnix = static function ($value) {
    $timestamp = (int) $value;
    return $timestamp > 0 ? date('Y-m-d H:i', $timestamp) : '-';
};
?>
<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('moodle-integration'); ?>">Moodle Integration</a></li>
    </ul>
</div>

<?php if (!empty($snapshot['error'])): ?>
    <div class="alert alert-danger"><?= html_escape($snapshot['error']); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Moodle Integration</div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm mr-2" href="<?= html_escape($moodleBaseUrl); ?>" target="_blank" rel="noopener">
                            <span class="btn-label"><i class="fa fa-external-link-alt"></i></span> Buka Moodle
                        </a>
                        <a class="btn btn-primary btn-round btn-sm" href="<?= html_escape($moodleBaseUrl); ?>/admin/index.php" target="_blank" rel="noopener">
                            <span class="btn-label"><i class="fa fa-cog"></i></span> Admin Moodle
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="legacy-status-summary mb-3">
                    <span class="legacy-summary-chip">PostgreSQL: <?= $snapshot['connected'] ? 'Connected' : 'Offline'; ?></span>
                    <span class="legacy-summary-chip">Install: <?= $snapshot['installed'] ? 'Detected' : 'Pending'; ?></span>
                    <span class="legacy-summary-chip">Users: <?= (int) $snapshot['counts']['users']; ?></span>
                    <span class="legacy-summary-chip">Courses: <?= (int) $snapshot['counts']['courses']; ?></span>
                    <span class="legacy-summary-chip">Quizzes: <?= (int) $snapshot['counts']['quizzes']; ?></span>
                    <span class="legacy-summary-chip">Attempt Aktif: <?= (int) $snapshot['counts']['active_attempts']; ?></span>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-striped legacy-table">
                            <tbody>
                                <tr><th>PHP PostgreSQL</th><td><?= $snapshot['extension_ready'] ? 'Ready' : 'Missing'; ?></td></tr>
                                <tr><th>Koneksi DB</th><td><?= html_escape($snapshot['db_host'].':'.$snapshot['db_port'].' / '.$snapshot['db_name']); ?></td></tr>
                                <tr><th>Prefix tabel</th><td><?= html_escape($snapshot['db_prefix']); ?> (<?= (int) $snapshot['table_count']; ?> tabel)</td></tr>
                                <tr><th>Site name</th><td><?= html_escape($snapshot['site_name'] ?: '-'); ?></td></tr>
                                <tr><th>Release</th><td><?= html_escape($snapshot['moodle_version'] ?: '-'); ?></td></tr>
                                <tr><th>PostgreSQL</th><td><?= html_escape($snapshot['db_version'] ?: '-'); ?></td></tr>
                                <tr><th>Moodle mount</th><td><?= html_escape($moodle_status['label']); ?></td></tr>
                                <tr><th>Moodledata mount</th><td><?= html_escape($moodledata_status['label']); ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-striped legacy-table">
                            <tbody>
                                <tr><th>Hostname</th><td><?= html_escape($maintenance['hostname']); ?></td></tr>
                                <tr><th>PHP</th><td><?= html_escape($maintenance['php_version']); ?></td></tr>
                                <tr><th>Server time</th><td><?= html_escape($maintenance['server_time']); ?></td></tr>
                                <tr><th>Uptime</th><td><?= html_escape(uptime_human($maintenance['uptime_seconds'])); ?></td></tr>
                                <tr><th>Load average</th><td><?= html_escape($loadAverage); ?></td></tr>
                                <tr><th>RAM</th><td><?= html_escape(bytes_human($memory['used_bytes'])); ?> / <?= html_escape(bytes_human($memory['total_bytes'])); ?></td></tr>
                                <tr><th>Disk</th><td><?= html_escape(bytes_human($disk['used_bytes'])); ?> / <?= html_escape(bytes_human($disk['total_bytes'])); ?></td></tr>
                                <tr><th>Moodle URL</th><td><?= html_escape($moodleBaseUrl); ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    Tools ini bekerja langsung pada direktori cache di <strong>moodledata</strong>. Purge membersihkan cache utama, Delete juga menyapu temp dan trashdir.
                </div>

                <div class="legacy-filter-actions mb-3">
                    <form method="post" action="<?= site_url('moodle-integration/purge-caches'); ?>" class="d-inline-block">
                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Purge cache Moodle sekarang?');">Purge Caches</button>
                    </form>
                    <form method="post" action="<?= site_url('moodle-integration/delete-caches'); ?>" class="d-inline-block">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus cache, temp, dan trash Moodle sekarang?');">Delete Caches</button>
                    </form>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Target</th>
                                <th>Path</th>
                                <th>Status</th>
                                <th>Scope</th>
                                <th>Isi</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($maintenance['cache_targets']): ?>
                                <?php foreach ($maintenance['cache_targets'] as $target): ?>
                                    <tr align="center">
                                        <td><?= html_escape($target['label']); ?></td>
                                        <td class="text-left"><?= html_escape($target['relative_path']); ?></td>
                                        <td><?= $target['exists'] ? ($target['writable'] ? 'Ready' : 'Read only') : 'Missing'; ?></td>
                                        <td><?= $target['included_in_purge'] ? 'Purge' : '-'; ?><?= $target['included_in_delete'] ? ($target['included_in_purge'] ? ' + Delete' : 'Delete') : ''; ?></td>
                                        <td><?= (int) $target['file_count']; ?> file / <?= (int) $target['dir_count']; ?> dir / <?= html_escape(bytes_human($target['size_bytes'])); ?></td>
                                        <td class="text-left"><?= html_escape($target['notes']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-muted">Belum ada target cache yang bisa dibaca dari moodledata.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card legacy-subcard">
                            <div class="card-header"><div class="card-title">State Attempt Quiz</div></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped legacy-table">
                                        <thead><tr><th>State</th><th>Total</th></tr></thead>
                                        <tbody>
                                            <?php if ($snapshot['attempt_states']): ?>
                                                <?php foreach ($snapshot['attempt_states'] as $row): ?>
                                                    <tr><td><?= html_escape($row['state'] ?: 'unknown'); ?></td><td><?= (int) $row['total']; ?></td></tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="2" class="text-center text-muted">Belum ada data attempt.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card legacy-subcard">
                            <div class="card-header"><div class="card-title">Attempt Terbaru dari Moodle</div></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover legacy-table">
                                        <thead>
                                            <tr align="center"><th>ID</th><th>User</th><th>Course</th><th>Quiz</th><th>Attempt</th><th>State</th><th>Mulai</th><th>Selesai</th><th>Nilai</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($snapshot['recent_attempts']): ?>
                                                <?php foreach ($snapshot['recent_attempts'] as $attempt): ?>
                                                    <tr align="center">
                                                        <td><?= (int) $attempt['id']; ?></td>
                                                        <td class="text-left"><?= html_escape($attempt['username'].' | '.trim($attempt['firstname'].' '.$attempt['lastname'])); ?></td>
                                                        <td><?= html_escape($attempt['course_shortname']); ?></td>
                                                        <td class="text-left"><?= html_escape($attempt['quiz_name']); ?></td>
                                                        <td>#<?= (int) $attempt['attempt']; ?></td>
                                                        <td><?= html_escape($attempt['state']); ?></td>
                                                        <td><?= html_escape($formatUnix($attempt['timestart'])); ?></td>
                                                        <td><?= html_escape($formatUnix($attempt['timefinish'])); ?></td>
                                                        <td><?= $attempt['sumgrades'] !== NULL ? html_escape((string) $attempt['sumgrades']) : '-'; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="9" class="text-center text-muted">Belum ada attempt terbaru.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card legacy-subcard">
                            <div class="card-header"><div class="card-title">Course Terbaru</div></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped legacy-table">
                                        <thead><tr><th>ID</th><th>Shortname</th><th>Nama Course</th><th>Visible</th></tr></thead>
                                        <tbody>
                                            <?php if ($snapshot['recent_courses']): foreach ($snapshot['recent_courses'] as $course): ?>
                                                <tr><td><?= (int) $course['id']; ?></td><td><?= html_escape($course['shortname']); ?></td><td><?= html_escape($course['fullname']); ?></td><td><?= (int) $course['visible'] === 1 ? 'Yes' : 'No'; ?></td></tr>
                                            <?php endforeach; else: ?>
                                                <tr><td colspan="4" class="text-center text-muted">Belum ada course.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card legacy-subcard">
                            <div class="card-header"><div class="card-title">Quiz Terbaru</div></div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped legacy-table">
                                        <thead><tr><th>ID</th><th>Quiz</th><th>Course</th><th>Open</th><th>Close</th></tr></thead>
                                        <tbody>
                                            <?php if ($snapshot['recent_quizzes']): foreach ($snapshot['recent_quizzes'] as $quiz): ?>
                                                <tr><td><?= (int) $quiz['id']; ?></td><td><?= html_escape($quiz['name']); ?></td><td><?= html_escape($quiz['course_shortname']); ?></td><td><?= html_escape($formatUnix($quiz['timeopen'])); ?></td><td><?= html_escape($formatUnix($quiz['timeclose'])); ?></td></tr>
                                            <?php endforeach; else: ?>
                                                <tr><td colspan="5" class="text-center text-muted">Belum ada quiz.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card legacy-subcard mt-3">
                    <div class="card-header"><div class="card-title">User Terbaru dari Moodle</div></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover legacy-table">
                                <thead><tr align="center"><th>ID</th><th>Username</th><th>Nama</th><th>Email</th><th>Status</th></tr></thead>
                                <tbody>
                                    <?php if ($snapshot['recent_users']): foreach ($snapshot['recent_users'] as $user): ?>
                                        <tr align="center"><td><?= (int) $user['id']; ?></td><td><?= html_escape($user['username']); ?></td><td class="text-left"><?= html_escape(trim($user['firstname'].' '.$user['lastname'])); ?></td><td class="text-left"><?= html_escape($user['email']); ?></td><td><?= (int) $user['suspended'] === 1 ? 'Suspended' : 'Active'; ?></td></tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="5" class="text-center text-muted">Belum ada user Moodle.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
