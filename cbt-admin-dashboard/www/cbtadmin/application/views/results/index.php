<?php
$query = array_filter(array(
    'room_id' => $filters['room_id'] ?? '',
    'session_id' => $filters['exam_session_id'] ?? '',
    'attempt_status' => $filters['attempt_status'] ?? '',
), static function ($value) {
    return $value !== NULL && $value !== '';
});
$querySuffix = $query ? '?'.http_build_query($query) : '';
$colspan = $can_manage_results ? 9 : 8;
?>

<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>">
                <i class="flaticon-home"></i>
            </a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
            <a href="<?= site_url('results'); ?>">Hasil Ujian</a>
        </li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Hasil Ujian</div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm mr-2" href="<?= site_url('results/export-csv').$querySuffix; ?>">
                            <span class="btn-label"><i class="fa fa-download"></i></span> Export CSV
                        </a>
                        <a class="btn btn-primary btn-round btn-sm" href="<?= site_url('results/export-xlsx').$querySuffix; ?>">
                            <span class="btn-label"><i class="fa fa-file-excel"></i></span> Export Excel
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="legacy-filter-grid">
                    <div class="form-group">
                        <label for="room_id">Ruang</label>
                        <select id="room_id" name="room_id" class="form-control" <?= $can_manage_results ? '' : 'disabled'; ?>>
                            <?php foreach ($room_options as $value => $label): ?>
                                <option value="<?= html_escape($value); ?>" <?= (string) ($filters['room_id'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!$can_manage_results && !empty($filters['room_id'])): ?>
                            <input type="hidden" name="room_id" value="<?= (int) $filters['room_id']; ?>">
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="session_id">Sesi Ujian</label>
                        <select id="session_id" name="session_id" class="form-control">
                            <?php foreach ($session_options as $value => $label): ?>
                                <option value="<?= html_escape($value); ?>" <?= (string) ($filters['exam_session_id'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="attempt_status">Status Hasil</label>
                        <select id="attempt_status" name="attempt_status" class="form-control">
                            <option value="">Semua status</option>
                            <?php foreach ($attempt_status_options as $value => $label): ?>
                                <option value="<?= html_escape($value); ?>" <?= (string) ($filters['attempt_status'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group legacy-filter-actions">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Terapkan</button>
                        <a class="btn btn-light btn-sm border" href="<?= site_url('results'); ?>">Reset</a>
                    </div>
                </form>

                <div class="legacy-status-summary mb-3">
                    <span class="legacy-summary-chip">Total: <?= (int) $summary['total_count']; ?></span>
                    <span class="legacy-summary-chip">Dinilai: <?= (int) $summary['graded_count']; ?></span>
                    <span class="legacy-summary-chip">Lulus: <?= (int) $summary['passed_count']; ?></span>
                    <span class="legacy-summary-chip">Rata-rata: <?= html_escape(score_display($summary['average_score'])); ?></span>
                    <span class="legacy-summary-chip">Siap Export: <?= (int) $summary['published_count']; ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Peserta</th>
                                <?php if ($can_manage_results): ?><th>Ruang</th><?php endif; ?>
                                <th>Sesi / Test</th>
                                <th>Status</th>
                                <th>Jawaban</th>
                                <th>Nilai</th>
                                <th>Grade</th>
                                <th>Publish</th>
                                <?php if ($can_manage_results): ?><th>Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($results): ?>
                                <?php foreach ($results as $result): ?>
                                    <tr align="center">
                                        <td class="text-left">
                                            <strong><?= html_escape($result['full_name']); ?></strong>
                                            <div class="table-note"><?= html_escape($result['registration_number']); ?> | <?= html_escape($result['class_group'] ?: '-'); ?></div>
                                        </td>
                                        <?php if ($can_manage_results): ?>
                                            <td><?= html_escape(($result['room_code'] ?: '-') . ($result['room_name'] ? ' - '.$result['room_name'] : '')); ?></td>
                                        <?php endif; ?>
                                        <td class="text-left">
                                            <strong><?= html_escape($result['subject_label'] ?: '-'); ?></strong>
                                            <div class="table-note"><?= html_escape($result['session_code'] ?: '-'); ?> | <?= html_escape($result['session_title'] ?: '-'); ?></div>
                                            <div class="table-note"><?= html_escape(result_source_label($result['result_source'])); ?></div>
                                        </td>
                                        <td><span class="badge-pill <?= status_badge_class($result['attempt_status']); ?>"><?= html_escape(result_attempt_label($result['attempt_status'])); ?></span></td>
                                        <td>
                                            <?= (int) $result['correct_answers']; ?> benar
                                            <div class="table-note"><?= (int) $result['wrong_answers']; ?> salah | <?= (int) $result['unanswered_answers']; ?> kosong</div>
                                        </td>
                                        <td>
                                            <strong><?= html_escape(score_display($result['score_final'])); ?></strong>
                                            <div class="table-note">Raw: <?= html_escape(score_display($result['score_raw'])); ?></div>
                                        </td>
                                        <td>
                                            <strong><?= html_escape($result['grade_label'] ?: '-'); ?></strong>
                                            <div class="table-note"><?= (int) $result['passed_flag'] === 1 ? 'Lulus' : 'Belum lulus'; ?></div>
                                        </td>
                                        <td>
                                            <span class="badge-pill <?= !empty($result['published_at']) ? 'badge-soft-emerald' : 'badge-soft-slate'; ?>">
                                                <?= !empty($result['published_at']) ? 'Siap' : 'Draft'; ?>
                                            </span>
                                            <div class="table-note"><?= html_escape($result['published_at'] ?: '-'); ?></div>
                                        </td>
                                        <?php if ($can_manage_results): ?>
                                            <td>
                                                <?php if (($result['result_source'] ?? '') === 'moodle_sync'): ?>
                                                    <span class="text-muted">Readonly</span>
                                                <?php else: ?>
                                                    <a class="btn btn-primary btn-sm" href="<?= site_url('results/'.$result['id'].'/edit').$querySuffix; ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= $colspan; ?>" class="text-center text-muted">Belum ada snapshot hasil ujian pada scope ini. Pastikan peserta sudah terhubung ke sesi ujian.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
