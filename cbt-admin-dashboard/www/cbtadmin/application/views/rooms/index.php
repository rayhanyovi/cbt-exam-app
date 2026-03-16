<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a>
        </li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('rooms'); ?>">Ruang Ujian</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><i class="fa fa-building"></i> Daftar Ruang</div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm mr-2" href="<?= site_url('documents/proctor-codes'); ?>" target="_blank" rel="noopener">
                            <span class="btn-label"><i class="fa fa-print"></i></span> Cetak Kode Login
                        </a>
                        <a class="btn btn-primary btn-round btn-sm" href="<?= site_url('rooms/create'); ?>">
                            <span class="btn-label"><i class="fa fa-plus"></i></span> Tambah Ruang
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
                                <th>Nama Ruang</th>
                                <th>Lokasi</th>
                                <th>Kapasitas</th>
                                <th>Pengawas</th>
                                <th>Kode Proktor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rooms): ?>
                                <?php foreach ($rooms as $room): ?>
                                    <tr align="center">
                                        <td><?= html_escape($room['code']); ?></td>
                                        <td class="text-left"><?= html_escape($room['name']); ?></td>
                                        <td class="text-left"><?= html_escape($room['location'] ?: '-'); ?></td>
                                        <td><?= (int) $room['capacity']; ?></td>
                                        <td><?= html_escape($room['proctor_name'] ?: '-'); ?></td>
                                        <td>
                                            <strong><?= html_escape($room['proctor_login_code'] ?: '-'); ?></strong>
                                            <div class="table-note"><?= html_escape($room['proctor_passcode'] ?: '-'); ?></div>
                                        </td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="<?= site_url('rooms/'.$room['id'].'/edit'); ?>"><i class="fa fa-edit"></i></a>
                                            <form method="post" action="<?= site_url('rooms/'.$room['id'].'/delete'); ?>" class="d-inline-block" onsubmit="return confirm('Hapus ruang ini?');">
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">Belum ada ruang. Tambahkan ruang pertama untuk memulai.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
