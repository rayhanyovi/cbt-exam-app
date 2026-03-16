<?php
$colspan = $is_admin_scope ? 10 : 9;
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
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Status Peserta</div>
                    <div class="card-tools">
                        <a href="<?= site_url('reset-login'); ?>" class="btn btn-info btn-border btn-round btn-sm mr-2">
                            <span class="btn-label"><i class="fa fa-angle-double-right"></i></span> Reset Login
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="legacy-status-summary mb-3">
                    <span class="legacy-summary-chip">Total: <?= (int) $summary['total_count']; ?></span>
                    <span class="legacy-summary-chip">Aktif: <?= (int) $summary['active_count']; ?></span>
                    <span class="legacy-summary-chip">Perlu Reset: <?= (int) $summary['reset_pending_count']; ?></span>
                    <span class="legacy-summary-chip">Blocked: <?= (int) $summary['blocked_count']; ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table runtime-table">
                        <thead>
                            <tr align="center">
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Peserta</th>
                                <?php if ($is_admin_scope): ?><th>Ruang</th><?php endif; ?>
                                <th>Sesi</th>
                                <th>Status</th>
                                <th>Source</th>
                                <th>Activity</th>
                                <th>Reset</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rows): ?>
                                <?php foreach ($rows as $index => $row): ?>
                                    <tr align="center">
                                        <td><?= $index + 1; ?></td>
                                        <td><?= html_escape($row['registration_number']); ?></td>
                                        <td class="text-left">
                                            <?= html_escape($row['full_name']); ?>
                                            <?php if (!empty($row['email'])): ?>
                                                <div class="table-note"><?= html_escape($row['email']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <?php if ($is_admin_scope): ?><td><?= html_escape($row['room_name'] ?: '-'); ?></td><?php endif; ?>
                                        <td><?= html_escape($row['session_title'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge-pill <?= status_badge_class($row['login_state']); ?>">
                                                <?= html_escape(login_state_label($row['login_state'])); ?>
                                            </span>
                                            <?php if ((int) $row['is_blocked'] === 1): ?>
                                                <div class="table-note text-danger">Blocked</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge-pill <?= $row['runtime_source'] === 'moodle' ? 'badge-soft-emerald' : ($row['runtime_source'] === 'fallback' ? 'badge-soft-gold' : 'badge-soft-slate'); ?>">
                                                <?= html_escape(runtime_source_label($row['runtime_source'])); ?>
                                            </span>
                                            <?php if (!empty($row['moodle_attempt_state'])): ?>
                                                <div class="table-note"><?= html_escape($row['moodle_attempt_state']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= html_escape($row['last_seen_at'] ?: '--:--:--'); ?>
                                            <?php if (!empty($row['runtime_notes'])): ?>
                                                <div class="table-note"><?= html_escape($row['runtime_notes']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= (int) $row['reset_count']; ?>x
                                            <div class="table-note"><?= html_escape($row['last_reset_at'] ?: '-'); ?></div>
                                        </td>
                                        <td class="text-center runtime-actions-cell">
                                            <?php if ($row['runtime_source'] !== 'moodle'): ?>
                                                <form method="post" action="<?= site_url('participant-status/'.$row['id'].'/state'); ?>" class="legacy-inline-form">
                                                    <select name="login_state" class="form-control form-control-sm legacy-select">
                                                        <?php foreach ($state_options as $value => $label): ?>
                                                            <option value="<?= html_escape($value); ?>" <?= $row['login_state'] === $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm">Set</button>
                                                </form>
                                            <?php else: ?>
                                                <div class="table-note">Kelola via Moodle</div>
                                            <?php endif; ?>

                                            <div class="runtime-mini-actions">
                                                <?php if ((int) $row['is_blocked'] === 1): ?>
                                                    <form method="post" action="<?= site_url('participant-status/'.$row['id'].'/unblock'); ?>" class="d-inline-block">
                                                        <button type="submit" class="btn btn-info btn-sm">Buka</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="post" action="<?= site_url('participant-status/'.$row['id'].'/block'); ?>" class="d-inline-block">
                                                        <button type="submit" class="btn btn-warning btn-sm">Blok</button>
                                                    </form>
                                                <?php endif; ?>
                                                <a class="btn btn-light btn-sm border" href="<?= site_url('participant-status/'.$row['id'].'/history'); ?>">Riwayat</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= $colspan; ?>" class="text-center text-muted">Belum ada data runtime peserta pada scope ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
