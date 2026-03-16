<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('participants'); ?>">Peserta</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('participants'); ?>"><?= html_escape($page_title); ?></a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><?= html_escape($page_title); ?></div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('participants'); ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="registration_number">Nomor peserta</label>
                            <input id="registration_number" name="registration_number" type="text" class="form-control" value="<?= html_escape(set_value('registration_number', $participant['registration_number'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="full_name">Nama lengkap</label>
                            <input id="full_name" name="full_name" type="text" class="form-control" value="<?= html_escape(set_value('full_name', $participant['full_name'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control" value="<?= html_escape(set_value('email', $participant['email'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="gender">Jenis kelamin</label>
                            <?= form_dropdown('gender', yes_no_options(), set_value('gender', $participant['gender']), 'id="gender" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="school_origin">Asal sekolah</label>
                            <input id="school_origin" name="school_origin" type="text" class="form-control" value="<?= html_escape(set_value('school_origin', $participant['school_origin'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="class_group">Kelas/Rombel</label>
                            <input id="class_group" name="class_group" type="text" class="form-control" value="<?= html_escape(set_value('class_group', $participant['class_group'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="session_group">Kelompok sesi</label>
                            <input id="session_group" name="session_group" type="text" class="form-control" value="<?= html_escape(set_value('session_group', $participant['session_group'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="seat_number">Nomor duduk</label>
                            <input id="seat_number" name="seat_number" type="text" class="form-control" value="<?= html_escape(set_value('seat_number', $participant['seat_number'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="room_id">Ruangan</label>
                            <?= form_dropdown('room_id', $room_options, set_value('room_id', $participant['room_id']), 'id="room_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="exam_session_id">Sesi ujian</label>
                            <?= form_dropdown('exam_session_id', $session_options, set_value('exam_session_id', $participant['exam_session_id']), 'id="exam_session_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="moodle_username">Username Moodle</label>
                            <input id="moodle_username" name="moodle_username" type="text" class="form-control" value="<?= html_escape(set_value('moodle_username', $participant['moodle_username'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="initial_password">Password awal Moodle</label>
                            <input id="initial_password" name="initial_password" type="text" class="form-control" value="<?= html_escape(set_value('initial_password', $participant['initial_password'])); ?>">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <?= form_dropdown('status', array('registered' => 'Registered', 'verified' => 'Verified', 'in-room' => 'In Room', 'submitted' => 'Submitted'), set_value('status', $participant['status']), 'id="status" class="form-control"'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea id="notes" name="notes" rows="4" class="form-control"><?= html_escape(set_value('notes', $participant['notes'])); ?></textarea>
                    </div>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan peserta</button>
                        <a class="btn btn-light border" href="<?= site_url('participants'); ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
