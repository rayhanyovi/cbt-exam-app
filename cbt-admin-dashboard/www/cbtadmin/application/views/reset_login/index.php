<?php
$colspan = $is_admin_scope ? 7 : 6;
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
            <a href="<?= site_url('participant-status'); ?>">Status Peserta</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
            <a href="<?= site_url('reset-login'); ?>">Reset Login</a>
        </li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <form method="post" action="<?= site_url('reset-login/run'); ?>">
            <div class="card">
                <div class="card-header">
                    <div class="card-head-row">
                        <div class="card-title">Reset Login Peserta</div>
                        <div class="card-tools">
                            <a href="<?= site_url('participant-status'); ?>" class="btn btn-info btn-border btn-round btn-sm mr-2">
                                <span class="btn-label"><i class="fa fa-angle-double-left"></i></span> Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="legacy-status-summary mb-3">
                        <span class="legacy-summary-chip">Aktif: <?= (int) $summary['active_count']; ?></span>
                        <span class="legacy-summary-chip">Perlu Reset: <?= (int) $summary['reset_pending_count']; ?></span>
                        <span class="legacy-summary-chip">Blocked: <?= (int) $summary['blocked_count']; ?></span>
                        <span class="legacy-summary-chip">Submitted: <?= (int) $summary['submitted_count']; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="reason">Catatan reset</label>
                        <textarea id="reason" name="reason" rows="3" class="form-control" placeholder="Contoh: browser hang, listrik padam, peserta logout sendiri"></textarea>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover legacy-table runtime-table">
                            <thead>
                                <tr align="center">
                                    <th>Pilih</th>
                                    <th>No</th>
                                    <th>Nama Peserta</th>
                                    <?php if ($is_admin_scope): ?><th>Ruang</th><?php endif; ?>
                                    <th>Status</th>
                                    <th>Activity</th>
                                    <th>Reset Terakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($rows): ?>
                                    <?php foreach ($rows as $index => $row): ?>
                                        <tr align="center">
                                            <td><input type="checkbox" name="participant_ids[]" value="<?= (int) $row['id']; ?>"></td>
                                            <td><?= $index + 1; ?></td>
                                            <td class="text-left">
                                                <?= html_escape($row['full_name']); ?>
                                                <div class="table-note"><?= html_escape($row['registration_number']); ?> / <?= html_escape($row['session_title'] ?: 'Tanpa sesi'); ?></div>
                                            </td>
                                            <?php if ($is_admin_scope): ?><td><?= html_escape($row['room_name'] ?: '-'); ?></td><?php endif; ?>
                                            <td><span class="badge-pill <?= status_badge_class($row['login_state']); ?>"><?= html_escape(login_state_label($row['login_state'])); ?></span></td>
                                            <td><?= html_escape($row['last_seen_at'] ?: '--:--:--'); ?></td>
                                            <td>
                                                <?= (int) $row['reset_count']; ?>x
                                                <div class="table-note"><?= html_escape($row['last_reset_at'] ?: '-'); ?></div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?= $colspan; ?>" class="text-center text-muted">Belum ada peserta aktif yang membutuhkan kontrol reset login pada scope ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" name="selection_mode" value="all_active" class="btn btn-warning btn-border btn-round btn-sm mr-2">
                        <span class="btn-label"><i class="fa fa-sync"></i></span> Reset Semua Aktif
                    </button>
                    <button type="submit" name="selection_mode" value="selected" class="btn btn-primary btn-round btn-sm">
                        <span class="btn-label"><i class="fa fa-key"></i></span> Reset Terpilih
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
