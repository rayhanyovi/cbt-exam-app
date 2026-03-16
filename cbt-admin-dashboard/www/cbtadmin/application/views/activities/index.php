<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home">
            <a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a>
        </li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('activities'); ?>">Kegiatan Ujian</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Kegiatan Ujian</div>
                    <div class="card-tools">
                        <a class="btn btn-primary btn-round btn-sm" href="<?= site_url('activities/create'); ?>">
                            <span class="btn-label"><i class="fa fa-plus"></i></span> Tambah Kegiatan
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
                                <th>Kegiatan</th>
                                <th>Tahun Ajaran</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($activities): ?>
                                <?php foreach ($activities as $activity): ?>
                                    <tr align="center">
                                        <td><?= html_escape($activity['code']); ?></td>
                                        <td class="text-left">
                                            <strong><?= html_escape($activity['title']); ?></strong>
                                            <div class="table-note"><?= html_escape($activity['description'] ?: 'Tanpa deskripsi singkat'); ?></div>
                                        </td>
                                        <td><?= html_escape($activity['academic_year'] ?: '-'); ?></td>
                                        <td><?= html_escape(($activity['starts_on'] ?: '-') . ' s.d. ' . ($activity['ends_on'] ?: '-')); ?></td>
                                        <td><span class="badge-pill <?= status_badge_class($activity['status']); ?>"><?= html_escape($activity['status']); ?></span></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="<?= site_url('activities/'.$activity['id'].'/edit'); ?>"><i class="fa fa-edit"></i></a>
                                            <form method="post" action="<?= site_url('activities/'.$activity['id'].'/delete'); ?>" class="d-inline-block" onsubmit="return confirm('Hapus kegiatan ujian ini?');">
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-muted">Belum ada kegiatan ujian. Tambahkan satu kegiatan supaya kontrol ujian punya konteks aktif.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
