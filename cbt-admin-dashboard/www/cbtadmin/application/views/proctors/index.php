<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a>
        </li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('proctors'); ?>">Admin Ruang</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Admin Ruang</div>
                    <div class="card-tools">
                        <a class="btn btn-primary btn-round btn-sm" href="<?= site_url('proctors/create'); ?>">
                            <span class="btn-label"><i class="fa fa-plus"></i></span> Tambah Admin Ruang
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover legacy-table">
                        <thead>
                            <tr align="center">
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Ruang</th>
                                <th>Status</th>
                                <th>Login Terakhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($proctors): ?>
                                <?php foreach ($proctors as $proctor): ?>
                                    <tr align="center">
                                        <td class="text-left"><?= html_escape($proctor['full_name']); ?></td>
                                        <td><?= html_escape($proctor['username']); ?></td>
                                        <td class="text-left"><?= html_escape($proctor['email']); ?></td>
                                        <td><?= html_escape(($proctor['room_code'] ?: '-') . ' ' . ($proctor['room_name'] ? '- '.$proctor['room_name'] : '')); ?></td>
                                        <td><span class="badge-pill <?= (int) $proctor['is_active'] === 1 ? 'badge-soft-emerald' : 'badge-soft-slate'; ?>"><?= (int) $proctor['is_active'] === 1 ? 'Aktif' : 'Nonaktif'; ?></span></td>
                                        <td><?= html_escape($proctor['last_login_at'] ?: '-'); ?></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="<?= site_url('proctors/'.$proctor['id'].'/edit'); ?>"><i class="fa fa-edit"></i></a>
                                            <form method="post" action="<?= site_url('proctors/'.$proctor['id'].'/delete'); ?>" class="d-inline-block" onsubmit="return confirm('Hapus admin ruang ini?');">
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">Belum ada admin ruang. Tambahkan akun proktor pertama agar role terpisah mulai bisa dipakai.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
