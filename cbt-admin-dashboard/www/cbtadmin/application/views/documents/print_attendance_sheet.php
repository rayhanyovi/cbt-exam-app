<header class="print-header">
    <div>
        <span class="print-header__eyebrow">Dokumen Operasional</span>
        <h1>Daftar Hadir Peserta</h1>
        <p>Lembar absensi ini disiapkan untuk penandatanganan peserta dan catatan manual proktor selama sesi ujian berlangsung.</p>
    </div>
    <dl class="meta-list">
        <dt>Sekolah</dt>
        <dd><?= html_escape(app_setting($site_settings, 'school_name', APP_SCHOOL_NAME)); ?></dd>
        <dt>Kegiatan</dt>
        <dd><?= html_escape($document_context['current_activity']['title'] ?? 'Belum disetel'); ?></dd>
        <dt>Ruang</dt>
        <dd><?= html_escape($document_context['selected_room']['name'] ?? 'Semua ruang'); ?></dd>
        <dt>Sesi</dt>
        <dd><?= html_escape($document_context['selected_session']['title'] ?? ($document_context['current_session']['title'] ?? 'Semua sesi')); ?></dd>
    </dl>
</header>

<?php if ($participants): ?>
    <section class="summary-strip">
        <article class="summary-card">
            <span>Peserta</span>
            <strong><?= count($participants); ?></strong>
            <p>Total nama yang masuk ke lembar hadir ini.</p>
        </article>
        <article class="summary-card">
            <span>Token aktif</span>
            <strong><?= html_escape(app_setting($site_settings, 'current_token', '-')); ?></strong>
            <p>Token yang sedang tersimpan pada kontrol ujian.</p>
        </article>
        <article class="summary-card">
            <span>Dicetak</span>
            <strong><?= html_escape($document_context['generated_at']); ?></strong>
            <p>Siapkan tanda tangan sebelum sesi dimulai.</p>
        </article>
    </section>

    <table class="table-doc">
        <thead>
            <tr>
                <th style="width: 44px;">No</th>
                <th>No peserta</th>
                <th>Nama peserta</th>
                <th>Kelas</th>
                <th>Ruang / Sesi</th>
                <th>Jam hadir</th>
                <th>Tanda tangan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($participants as $index => $participant): ?>
                <tr>
                    <td><?= (int) ($index + 1); ?></td>
                    <td><?= html_escape($participant['registration_number']); ?></td>
                    <td>
                        <strong><?= html_escape($participant['full_name']); ?></strong>
                        <div class="doc-note"><?= html_escape($participant['moodle_username'] ?: '-'); ?></div>
                    </td>
                    <td><?= html_escape($participant['class_group'] ?: '-'); ?></td>
                    <td><?= html_escape(($participant['room_name'] ?: '-') . ' / ' . ($participant['session_title'] ?: '-')); ?></td>
                    <td style="height: 56px;"></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <section class="signature-grid">
        <article class="signature-box">
            <div>Mengetahui,</div>
            <div class="signature-line">Koordinator CBT</div>
        </article>
        <article class="signature-box">
            <div>Petugas ruang,</div>
            <div class="signature-line">Admin Ruang / Proktor</div>
        </article>
        <article class="signature-box">
            <div>Verifikator,</div>
            <div class="signature-line">Panitia Ujian</div>
        </article>
    </section>
<?php else: ?>
    <section class="empty-state">
        Belum ada peserta untuk daftar hadir pada scope ini.
    </section>
<?php endif; ?>
