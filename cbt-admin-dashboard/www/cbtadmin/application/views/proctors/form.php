<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('proctors'); ?>">Admin Ruang</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('proctors'); ?>"><?= html_escape($page_title); ?></a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><?= html_escape($page_title); ?></div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('proctors'); ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= $form_action; ?>" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="full_name">Nama lengkap</label>
                            <input id="full_name" name="full_name" type="text" class="form-control" value="<?= html_escape(set_value('full_name', $proctor['full_name'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="room_id">Ruang</label>
                            <?= form_dropdown('room_id', $room_options, set_value('room_id', $proctor['room_id']), 'id="room_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="username">Username login</label>
                            <input id="username" name="username" type="text" class="form-control" value="<?= html_escape(set_value('username', $proctor['username'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email login</label>
                            <input id="email" name="email" type="email" class="form-control" value="<?= html_escape(set_value('email', $proctor['email'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password <?= $password_required ? '' : '(kosongkan jika tidak diubah)'; ?></label>
                            <input id="password" name="password" type="password" class="form-control" <?= $password_required ? 'required' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <label>Status akun</label>
                            <div class="legacy-checkbox-grid">
                                <label class="legacy-checkbox-item">
                                    <input type="hidden" name="is_active" value="0">
                                    <input id="is_active" name="is_active" type="checkbox" value="1" <?= input_checked((int) set_value('is_active', $proctor['is_active']) === 1); ?>>
                                    Aktifkan akun ini untuk login proktor
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan akun</button>
                        <a class="btn btn-light border" href="<?= site_url('proctors'); ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
