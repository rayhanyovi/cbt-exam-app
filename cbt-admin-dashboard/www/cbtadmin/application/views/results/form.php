<?php $query = array(); parse_str(ltrim((string) $redirect_suffix, '?'), $query); ?>
<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('results'); ?>">Hasil Ujian</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('results').$redirect_suffix; ?>">Edit Hasil</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Identitas Peserta</div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped legacy-table mb-0">
                    <tbody>
                        <tr><th>Peserta</th><td><?= html_escape($result['full_name']); ?></td></tr>
                        <tr><th>No peserta</th><td><?= html_escape($result['registration_number']); ?></td></tr>
                        <tr><th>Ruang</th><td><?= html_escape(($result['room_code'] ?: '-') . ($result['room_name'] ? ' - '.$result['room_name'] : '')); ?></td></tr>
                        <tr><th>Sesi</th><td><?= html_escape($result['session_title'] ?: '-'); ?></td></tr>
                        <tr><th>Label hasil</th><td><?= html_escape($result['subject_label'] ?: '-'); ?></td></tr>
                        <tr><th>Runtime terakhir</th><td><?= html_escape(login_state_label($result['runtime_login_state'] ?: 'not_started')); ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Snapshot Hasil</div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('results').$redirect_suffix; ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= $form_action; ?>" class="legacy-form-layout">
                    <input type="hidden" name="filter_room_id" value="<?= html_escape($query['room_id'] ?? ''); ?>">
                    <input type="hidden" name="filter_session_id" value="<?= html_escape($query['session_id'] ?? ''); ?>">
                    <input type="hidden" name="filter_attempt_status" value="<?= html_escape($query['attempt_status'] ?? ''); ?>">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="attempt_status">Status hasil</label>
                            <?= form_dropdown('attempt_status', $attempt_status_options, set_value('attempt_status', $result['attempt_status']), 'id="attempt_status" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="score_final">Nilai akhir</label>
                            <input id="score_final" name="score_final" type="number" min="0" step="0.01" class="form-control" value="<?= html_escape(set_value('score_final', $result['score_final'] !== NULL ? (string) $result['score_final'] : '')); ?>" placeholder="Kosongkan untuk mengikuti nilai mentah">
                        </div>
                        <div class="form-group">
                            <label for="correct_answers">Jawaban benar</label>
                            <input id="correct_answers" name="correct_answers" type="number" min="0" class="form-control" value="<?= html_escape(set_value('correct_answers', (string) $result['correct_answers'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="wrong_answers">Jawaban salah</label>
                            <input id="wrong_answers" name="wrong_answers" type="number" min="0" class="form-control" value="<?= html_escape(set_value('wrong_answers', (string) $result['wrong_answers'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="unanswered_answers">Tidak dijawab</label>
                            <input id="unanswered_answers" name="unanswered_answers" type="number" min="0" class="form-control" value="<?= html_escape(set_value('unanswered_answers', (string) $result['unanswered_answers'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="grade_label">Grade</label>
                            <input id="grade_label" name="grade_label" type="text" maxlength="20" class="form-control" value="<?= html_escape(set_value('grade_label', $result['grade_label'] ?: '')); ?>">
                        </div>
                    </div>
                    <div class="legacy-checkbox-grid mb-3">
                        <label class="legacy-checkbox-item">
                            <input type="hidden" name="passed_flag" value="0">
                            <input name="passed_flag" type="checkbox" value="1" <?= input_checked((string) set_value('passed_flag', (string) $result['passed_flag']) === '1'); ?>>
                            Tandai lulus. Threshold referensi: <?= html_escape($passing_score); ?>
                        </label>
                        <label class="legacy-checkbox-item">
                            <input type="hidden" name="is_published" value="0">
                            <input name="is_published" type="checkbox" value="1" <?= input_checked((string) set_value('is_published', $result['published_at'] ? '1' : '0') === '1'); ?>>
                            Tandai siap diexport / diarsipkan
                        </label>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan hasil</label>
                        <textarea id="notes" name="notes" rows="4" class="form-control"><?= html_escape(set_value('notes', $result['notes'] ?: '')); ?></textarea>
                    </div>
                    <div class="alert alert-success">
                        Nilai mentah saat ini: <strong><?= html_escape(score_display($result['score_raw'])); ?></strong>. Jika nilai akhir kosong, sistem akan mengikuti nilai mentah.
                    </div>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan hasil</button>
                        <a class="btn btn-light border" href="<?= site_url('results').$redirect_suffix; ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
