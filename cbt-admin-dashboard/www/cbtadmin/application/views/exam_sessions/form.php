<div class="page-header">
    <ul class="breadcrumbs2">
        <li class="nav-home"><a href="<?= site_url('dashboard'); ?>"><i class="flaticon-home"></i></a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('exam-sessions'); ?>">Sesi Ujian</a></li>
        <li class="separator"><i class="flaticon-right-arrow"></i></li>
        <li class="nav-item"><a href="<?= site_url('exam-sessions'); ?>"><?= html_escape($page_title); ?></a></li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title"><?= html_escape($page_title); ?></div>
                    <div class="card-tools">
                        <a class="btn btn-info btn-border btn-round btn-sm" href="<?= site_url('exam-sessions'); ?>">Kembali</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" class="legacy-form-layout">
                    <div class="legacy-filter-grid">
                        <div class="form-group">
                            <label for="code">Kode sesi</label>
                            <input id="code" name="code" type="text" class="form-control" value="<?= html_escape(set_value('code', $session['code'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Judul sesi</label>
                            <input id="title" name="title" type="text" class="form-control" value="<?= html_escape(set_value('title', $session['title'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="exam_date">Tanggal ujian</label>
                            <input id="exam_date" name="exam_date" type="date" class="form-control" value="<?= html_escape(set_value('exam_date', $session['exam_date'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="room_id">Ruangan</label>
                            <?= form_dropdown('room_id', $room_options, set_value('room_id', $session['room_id']), 'id="room_id" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="start_time">Jam mulai</label>
                            <input id="start_time" name="start_time" type="time" class="form-control" value="<?= html_escape(set_value('start_time', $session['start_time'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="end_time">Jam selesai</label>
                            <input id="end_time" name="end_time" type="time" class="form-control" value="<?= html_escape(set_value('end_time', $session['end_time'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <?= form_dropdown('status', array('draft' => 'Draft', 'scheduled' => 'Scheduled', 'active' => 'Active', 'completed' => 'Completed', 'archived' => 'Archived'), set_value('status', $session['status']), 'id="status" class="form-control"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="moodle_quiz_id">Quiz Moodle</label>
                            <select id="moodle_quiz_id" name="moodle_quiz_id" class="form-control">
                                <option value="">Belum dihubungkan ke quiz Moodle</option>
                                <?php $selectedQuizId = (string) set_value('moodle_quiz_id', $session['moodle_quiz_id']); ?>
                                <?php if ($selectedQuizId !== '' && empty($moodle_binding['selected_present']) && !empty($moodle_binding['selected_label'])): ?>
                                    <option value="<?= html_escape($selectedQuizId); ?>" selected>[Tersimpan] <?= html_escape($moodle_binding['selected_label']); ?></option>
                                <?php endif; ?>
                                <?php foreach ($moodle_binding['groups'] as $group): ?>
                                    <optgroup label="<?= html_escape($group['course_label']); ?>">
                                        <?php foreach ($group['quizzes'] as $quiz): ?>
                                            <option value="<?= (int) $quiz['quiz_id']; ?>" <?= $selectedQuizId === (string) $quiz['quiz_id'] ? 'selected' : ''; ?>>
                                                <?= html_escape($quiz['quiz_name']); ?> (#<?= (int) $quiz['quiz_id']; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="form-control"><?= html_escape(set_value('description', $session['description'])); ?></textarea>
                    </div>
                    <?php if (!empty($session['moodle_quiz_name'])): ?>
                        <div class="alert alert-success">
                            Mapping tersimpan saat ini: <strong><?= html_escape($session['moodle_quiz_name']); ?></strong>
                            pada course <strong><?= html_escape($session['moodle_course_shortname'] ?: $session['moodle_course_fullname']); ?></strong>.
                        </div>
                    <?php endif; ?>
                    <div class="legacy-form-actions">
                        <button type="submit" class="btn btn-success">Simpan sesi</button>
                        <a class="btn btn-light border" href="<?= site_url('exam-sessions'); ?>">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
