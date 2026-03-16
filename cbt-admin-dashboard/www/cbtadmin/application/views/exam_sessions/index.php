<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a>
        </li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('exam-sessions'); ?>">Sesi Ujian</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Sesi Ujian</div>
                    <div class="card-tools">
                        <a class="btn btn-primary btn-round btn-sm" href="<?= site_url('exam-sessions/create'); ?>">
                            <span class="btn-label"><i class="fa fa-plus"></i></span> Tambah Sesi
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Ruangan</th>
                                <th>Binding Moodle</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($sessions): ?>
                                <?php foreach ($sessions as $session): ?>
                                    <tr align="center">
                                        <td><?= html_escape($session['code']); ?></td>
                                        <td class="text-left"><?= html_escape($session['title']); ?></td>
                                        <td><?= html_escape($session['exam_date']); ?></td>
                                        <td><?= html_escape(substr($session['start_time'], 0, 5)); ?> - <?= html_escape(substr($session['end_time'], 0, 5)); ?></td>
                                        <td><?= html_escape($session['room_name'] ?: '-'); ?></td>
                                        <td class="text-left">
                                            <?php if (!empty($session['moodle_quiz_id'])): ?>
                                                <strong><?= html_escape($session['moodle_quiz_name'] ?: 'Quiz #'.$session['moodle_quiz_id']); ?></strong>
                                                <div class="table-note"><?= html_escape($session['moodle_course_shortname'] ?: $session['moodle_course_fullname'] ?: 'Course #'.$session['moodle_course_id']); ?></div>
                                            <?php else: ?>
                                                <span class="text-muted">Belum dipetakan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge-pill <?= status_badge_class($session['status']); ?>"><?= html_escape($session['status']); ?></span></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="<?= site_url('exam-sessions/'.$session['id'].'/edit'); ?>"><i class="fa fa-edit"></i></a>
                                            <form method="post" action="<?= site_url('exam-sessions/'.$session['id'].'/delete'); ?>" class="d-inline-block" onsubmit="return confirm('Hapus sesi ini?');">
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center text-muted">Belum ada sesi. Tambahkan sesi pertama untuk mulai menjadwalkan ujian.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
