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
            <a href="<?= site_url('documents'); ?>">Dokumen</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
            <a href="<?= site_url('documents'); ?>">Cetak Dokumen</a>
        </li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Dokumen Ujian</div>
                    <div class="card-tools">
                        <?php if (user_is_admin($current_user)): ?>
                            <a class="btn btn-info btn-border btn-round btn-sm mr-2" href="<?= site_url('participants/export-moodle').(empty($filters) ? '' : '?'.http_build_query(array_filter(array('room_id' => $filters['room_id'] ?? '', 'session_id' => $filters['exam_session_id'] ?? '')))); ?>">
                                <span class="btn-label"><i class="fa fa-download"></i></span> Export2Moodle
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="legacy-filter-grid">
                    <div class="form-group">
                        <label for="room_id">Ruang</label>
                        <select id="room_id" name="room_id" class="form-control" <?= $is_admin_scope ? '' : 'disabled'; ?>>
                            <?php foreach ($room_options as $value => $label): ?>
                                <option value="<?= html_escape($value); ?>" <?= (string) ($filters['room_id'] ?? '') === (string) $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!$is_admin_scope && !empty($filters['room_id'])): ?>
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
                    <div class="form-group legacy-filter-actions">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Terapkan</button>
                        <a class="btn btn-light btn-sm border" href="<?= site_url('documents'); ?>">Reset</a>
                    </div>
                </form>

                <div class="legacy-status-summary mb-3">
                    <span class="legacy-summary-chip">Ruang: <?= (int) $summary['room_count']; ?></span>
                    <span class="legacy-summary-chip">Peserta: <?= (int) $summary['participant_count']; ?></span>
                    <span class="legacy-summary-chip">Admin Ruang: <?= (int) $summary['proctor_count']; ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>No</th>
                                <th>Dokumen</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($documents as $index => $document): ?>
                                <tr align="center">
                                    <td><?= $index + 1; ?></td>
                                    <td class="text-left"><strong><?= html_escape($document['title']); ?></strong></td>
                                    <td class="text-left"><?= html_escape($document['description']); ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="<?= html_escape($document['url']); ?>" target="_blank" rel="noopener">
                                            <i class="fa fa-print"></i> <?= html_escape($document['button']); ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Ruang</th>
                                <th>Peserta</th>
                                <th>Admin Ruang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rooms): ?>
                                <?php foreach ($rooms as $room): ?>
                                    <?php $roomId = (int) $room['id']; ?>
                                    <tr align="center">
                                        <td class="text-left"><?= html_escape($room['code'].' - '.$room['name']); ?></td>
                                        <td><?= (int) ($room_participant_counts[$roomId] ?? 0); ?> peserta</td>
                                        <td class="text-left">
                                            <?php if (!empty($proctors_by_room[$roomId])): ?>
                                                <?php foreach ($proctors_by_room[$roomId] as $proctor): ?>
                                                    <div class="table-note"><?= html_escape($proctor['full_name']); ?> (<?= html_escape($proctor['username']); ?>)</div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Belum ada admin ruang</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data ruang atau peserta dalam scope dokumen saat ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
