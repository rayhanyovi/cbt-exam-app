<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('rooms'); ?>">Ruang Ujian</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('rooms'); ?>"><?= html_escape($page_title); ?></a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><?= html_escape($page_title); ?></div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('rooms'); ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="code">Kode ruang</label>
                            <input id="code" name="code" type="text" class="form-control" value="<?= html_escape(set_value('code', $room['code'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="name">Nama ruang</label>
                            <input id="name" name="name" type="text" class="form-control" value="<?= html_escape(set_value('name', $room['name'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="location">Lokasi</label>
                            <input id="location" name="location" type="text" class="form-control" value="<?= html_escape(set_value('location', $room['location'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="capacity">Kapasitas</label>
                            <input id="capacity" name="capacity" type="number" min="1" class="form-control" value="<?= html_escape(set_value('capacity', $room['capacity'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="proctor_name">Nama pengawas</label>
                            <input id="proctor_name" name="proctor_name" type="text" class="form-control" value="<?= html_escape(set_value('proctor_name', $room['proctor_name'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="proctor_login_code">Kode login proktor</label>
                            <input id="proctor_login_code" name="proctor_login_code" type="text" class="form-control" value="<?= html_escape(set_value('proctor_login_code', $room['proctor_login_code'])); ?>" placeholder="Otomatis ikut kode ruang jika dikosongkan">
                        </div>
                        <div class="form-group">
                            <label for="proctor_passcode">Passcode proktor</label>
                            <input id="proctor_passcode" name="proctor_passcode" type="text" class="form-control" value="<?= html_escape(set_value('proctor_passcode', $room['proctor_passcode'])); ?>" placeholder="Otomatis dibuat jika dikosongkan">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea id="notes" name="notes" rows="4" class="form-control"><?= html_escape(set_value('notes', $room['notes'])); ?></textarea>
                    </div>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan ruang</button>
                        <a class="btn btn-light border" href="<?= site_url('rooms'); ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
