<?php
$isAdmin = (bool) $can_manage_participants;
$colspan = $isAdmin ? 8 : 7;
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
            <a href="<?= site_url('participants'); ?>">Daftar Peserta</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
            <a href="<?= site_url('participants'); ?>">Data CBTAdmin</a>
        </li>
    </ul>
</div>

<div class="alert alert-danger legacy-page-alert" role="alert">
    Daftar peserta CBTAdmin digunakan untuk keperluan dokumen ujian
    (kartu peserta, daftar hadir, berita acara, dsb), serta dapat digunakan
    untuk generate username peserta ke Moodle.
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Daftar Peserta CBTAdmin</div>
                    <?php if ($isAdmin): ?>
                        <div class="card-tools">
                            <div class="dropdown">
                                <a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="btn-label">
                                        <i class="fa fa-cog"></i>
                                    </span>
                                    Option
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div class="arrow"></div>
                                    <a class="dropdown-item" href="<?= site_url('participants/import'); ?>">
                                        <i class="fa fa-file"></i>&nbsp; Upload Template
                                    </a>
                                    <a class="dropdown-item" href="<?= site_url('participants/template-csv'); ?>">
                                        <i class="fa fa-download"></i>&nbsp; Template CSV
                                    </a>
                                    <a class="dropdown-item" href="<?= site_url('participants/template-excel'); ?>">
                                        <i class="fa fa-download"></i>&nbsp; Template Excel
                                    </a>
                                    <a class="dropdown-item" href="<?= site_url('participants/export-moodle'); ?>">
                                        <i class="fa fa-server"></i>&nbsp; Export2Moodle
                                    </a>
                                    <a class="dropdown-item" href="<?= site_url('participants/create'); ?>">
                                        <i class="fa fa-user-plus"></i>&nbsp; Tambah Manual
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table participants-table">
                        <thead>
                            <tr align="center">
                                <th class="text-center" width="25">No</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Nama Peserta</th>
                                <th class="text-center">Rombel</th>
                                <th class="text-center">Ruang</th>
                                <th class="text-center">Kel. Sesi</th>
                                <th class="text-center">Status</th>
                                <?php if ($isAdmin): ?><th class="text-center">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($participants): ?>
                                <?php foreach ($participants as $index => $participant): ?>
                                    <tr align="center">
                                        <td><?= $index + 1; ?></td>
                                        <td><?= html_escape($participant['moodle_username'] ?: $participant['registration_number']); ?></td>
                                        <td class="text-left"><?= html_escape($participant['full_name']); ?></td>
                                        <td><?= html_escape($participant['class_group'] ?: '-'); ?></td>
                                        <td><?= html_escape($participant['room_name'] ?: '-'); ?></td>
                                        <td><?= html_escape($participant['session_group'] ?: ($participant['session_title'] ?: '-')); ?></td>
                                        <td>
                                            <span class="badge-pill <?= status_badge_class($participant['status']); ?>">
                                                <?= html_escape($participant['status']); ?>
                                            </span>
                                        </td>
                                        <?php if ($isAdmin): ?>
                                            <td class="text-center">
                                                <a class="btn btn-primary btn-sm" href="<?= site_url('participants/'.$participant['id'].'/edit'); ?>">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form method="post" action="<?= site_url('participants/'.$participant['id'].'/delete'); ?>" class="d-inline-block" onsubmit="return confirm('Hapus peserta ini?');">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= $colspan; ?>" class="text-center text-muted">Belum ada peserta pada scope ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
