<?php
$exportQuery = http_build_query(array_filter($filters, static function ($value) {
    return $value !== '';
}));
?>
<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('activity-logs'); ?>">Audit Log</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Audit Log</div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm mr-2" href="<?= site_url('activity-logs/export-csv').($exportQuery ? '?'.$exportQuery : ''); ?>">
                            <span class="btn-label"><i class="fa fa-download"></i></span> Export CSV
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="legacy-filter-grid">
                    <div class="form-group">
                        <label for="action_keyword">Keyword aksi</label>
                        <input id="action_keyword" name="action_keyword" type="text" class="form-control" value="<?= html_escape($filters['action_keyword'] ?? ''); ?>" placeholder="Contoh: results., documents., reset_login">
                    </div>
                    <div class="form-group">
                        <label for="admin_user_id">Operator</label>
                        <select id="admin_user_id" name="admin_user_id" class="form-control">
                            <?php foreach ($admin_options as $value => $label): ?>
                                <option value="<?= html_escape($value); ?>" <?= (string) ($filters['admin_user_id'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date_from">Dari tanggal</label>
                        <input id="date_from" name="date_from" type="date" class="form-control" value="<?= html_escape($filters['date_from'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="date_to">Sampai tanggal</label>
                        <input id="date_to" name="date_to" type="date" class="form-control" value="<?= html_escape($filters['date_to'] ?? ''); ?>">
                    </div>
                    <div class="form-group legacy-filter-actions">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Terapkan</button>
                        <a class="btn btn-light btn-sm border" href="<?= site_url('activity-logs'); ?>">Reset</a>
                    </div>
                </form>

                <div class="alert alert-success">
                    Halaman ini menampilkan maksimal 200 log terbaru. Gunakan export CSV untuk menarik sampai 5000 log sesuai filter aktif.
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Waktu</th>
                                <th>Aksi</th>
                                <th>Deskripsi</th>
                                <th>Operator</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($logs): ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr align="center">
                                        <td><?= html_escape($log['created_at']); ?></td>
                                        <td class="text-left">
                                            <strong><?= html_escape($log['action']); ?></strong>
                                            <div class="table-note"><?= html_escape(role_label($log['role'] ?? '')); ?></div>
                                        </td>
                                        <td class="text-left"><?= html_escape($log['description']); ?></td>
                                        <td class="text-left">
                                            <strong><?= html_escape($log['full_name'] ?: 'System'); ?></strong>
                                            <div class="table-note"><?= html_escape($log['username'] ?: '-'); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">Belum ada log pada filter ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
