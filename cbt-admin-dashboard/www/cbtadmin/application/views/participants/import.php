<section class="section-header">
    <div>
        <span class="eyebrow">Bulk Import</span>
        <h3>Import Peserta</h3>
        <p>Gunakan halaman ini untuk upload peserta massal dari file spreadsheet. Import akan melakukan update otomatis jika nomor peserta sudah ada.</p>
    </div>
    <div class="hero-actions">
        <a class="ghost-link" href="<?= site_url('participants/template-csv'); ?>">Template CSV</a>
        <a class="ghost-link" href="<?= site_url('participants/template-excel'); ?>">Template Excel</a>
        <a class="ghost-link" href="<?= site_url('participants'); ?>">Kembali ke daftar</a>
    </div>
</section>

<?php if (!empty($import_report)): ?>
    <section class="panel-grid" style="margin-bottom: 20px;">
        <article class="panel-card span-two">
            <div class="panel-head">
                <div>
                    <span class="eyebrow">Import Report</span>
                    <h3>Ringkasan proses</h3>
                </div>
            </div>

            <section class="metrics-grid" style="margin-bottom: 18px;">
                <article class="metric-card">
                    <span class="metric-label">Diproses</span>
                    <strong><?= (int) $import_report['processed_count']; ?></strong>
                    <p>Baris yang lolos validasi dasar dan masuk ke proses simpan.</p>
                </article>
                <article class="metric-card">
                    <span class="metric-label">Baru</span>
                    <strong><?= (int) $import_report['created_count']; ?></strong>
                    <p>Peserta baru yang tercipta dari batch ini.</p>
                </article>
                <article class="metric-card">
                    <span class="metric-label">Update</span>
                    <strong><?= (int) $import_report['updated_count']; ?></strong>
                    <p>Peserta yang sudah ada dan diperbarui lewat import ulang.</p>
                </article>
            </section>

            <?php if (!empty($import_report['errors'])): ?>
                <div class="alert-panel alert-error-panel" style="margin-bottom: 12px;">
                    <strong>Import belum dijalankan karena ada error:</strong>
                    <?php foreach ($import_report['errors'] as $error): ?>
                        <div><?= html_escape($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($import_report['warnings'])): ?>
                <div class="alert-panel alert-success-panel">
                    <strong>Catatan import:</strong>
                    <?php foreach ($import_report['warnings'] as $warning): ?>
                        <div><?= html_escape($warning); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </section>
<?php endif; ?>

<section class="panel-grid">
    <article class="panel-card">
        <div class="panel-head">
            <div>
                <span class="eyebrow">Upload</span>
                <h3>Jalankan import</h3>
            </div>
        </div>

        <form method="post" enctype="multipart/form-data" class="stack-form">
            <div class="form-group">
                <label for="import_file">File peserta</label>
                <input id="import_file" name="import_file" type="file" class="form-control" accept=".csv,.txt,.xls,.xlsx" required>
                <div class="table-note">Format yang didukung: <?= html_escape(strtoupper(implode(', ', $supported_extensions))); ?>.</div>
            </div>

            <div class="form-grid two-up">
                <div class="form-group">
                    <label for="default_room_id">Default ruang</label>
                    <?= form_dropdown(
                        'default_room_id',
                        $room_options,
                        $default_room_id,
                        'id="default_room_id" class="form-control"'
                    ); ?>
                    <div class="table-note">Dipakai jika file tidak mengisi `room_code`.</div>
                </div>

                <div class="form-group">
                    <label for="default_session_id">Default sesi</label>
                    <?= form_dropdown(
                        'default_session_id',
                        $session_options,
                        $default_session_id,
                        'id="default_session_id" class="form-control"'
                    ); ?>
                    <div class="table-note">Dipakai jika file tidak mengisi `session_code`.</div>
                </div>
            </div>

            <div class="alert-panel alert-success-panel">
                Nomor peserta dipakai sebagai kunci `upsert`.
                <br>
                Jika nomor peserta sudah ada, data lama akan diperbarui, bukan dibuat duplikat.
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Import peserta</button>
            </div>
        </form>
    </article>

    <article class="panel-card span-two">
        <div class="panel-head">
            <div>
                <span class="eyebrow">Format</span>
                <h3>Header yang dikenali</h3>
            </div>
        </div>

        <div class="alert-panel alert-success-panel" style="margin-bottom: 16px;">
            Header wajib:
            <strong>`registration_number`</strong> dan <strong>`full_name`</strong>.
            Header lain opsional.
        </div>

        <div class="table-shell">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <?php foreach ($template_headers as $header): ?>
                            <th><?= html_escape($header); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($template_rows as $row): ?>
                        <tr>
                            <?php foreach ($template_headers as $header): ?>
                                <td><?= html_escape($row[$header] ?? ''); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
