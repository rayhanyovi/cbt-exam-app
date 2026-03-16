<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('activities'); ?>">Kegiatan Ujian</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('activities'); ?>"><?= html_escape($page_title); ?></a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><?= html_escape($page_title); ?></div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('activities'); ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= $form_action; ?>" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="code">Kode kegiatan</label>
                            <input id="code" name="code" type="text" class="form-control" value="<?= html_escape(set_value('code', $activity['code'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Nama kegiatan</label>
                            <input id="title" name="title" type="text" class="form-control" value="<?= html_escape(set_value('title', $activity['title'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="academic_year">Tahun ajaran</label>
                            <input id="academic_year" name="academic_year" type="text" class="form-control" value="<?= html_escape(set_value('academic_year', $activity['academic_year'])); ?>" placeholder="2025/2026">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <?= form_dropdown('status', array('draft' => 'Draft', 'active' => 'Active', 'archived' => 'Archived'), set_value('status', $activity['status']), 'id="status" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="starts_on">Mulai</label>
                            <input id="starts_on" name="starts_on" type="date" class="form-control" value="<?= html_escape(set_value('starts_on', $activity['starts_on'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="ends_on">Selesai</label>
                            <input id="ends_on" name="ends_on" type="date" class="form-control" value="<?= html_escape(set_value('ends_on', $activity['ends_on'])); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi singkat</label>
                        <textarea id="description" name="description" rows="4" class="form-control"><?= html_escape(set_value('description', $activity['description'])); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan internal</label>
                        <textarea id="notes" name="notes" rows="4" class="form-control"><?= html_escape(set_value('notes', $activity['notes'])); ?></textarea>
                    </div>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan kegiatan</button>
                        <a class="btn btn-light border" href="<?= site_url('activities'); ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
