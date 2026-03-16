<header class="print-header">
    <div>
        <span class="print-header__eyebrow">Dokumen Operasional</span>
        <h1>Berita Acara Ujian</h1>
        <p>Form ini dirancang untuk rekap pelaksanaan ujian tiap ruang setelah sesi berjalan atau selesai.</p>
    </div>
    <dl class="meta-list">
        <dt>Sekolah</dt>
        <dd><?= html_escape(app_setting($site_settings, 'school_name', APP_SCHOOL_NAME)); ?></dd>
        <dt>Kegiatan</dt>
        <dd><?= html_escape($document_context['current_activity']['title'] ?? 'Belum disetel'); ?></dd>
        <dt>Sesi</dt>
        <dd><?= html_escape($document_context['selected_session']['title'] ?? ($document_context['current_session']['title'] ?? 'Semua sesi')); ?></dd>
        <dt>Dicetak</dt>
        <dd><?= html_escape($document_context['generated_at']); ?></dd>
    </dl>
</header>

<?php if ($room_summaries): ?>
    <?php foreach ($room_summaries as $index => $summary): ?>
        <?php if ($index > 0): ?><div class="page-break"></div><?php endif; ?>

        <section class="doc-grid" style="margin-bottom: 18px;">
            <article class="doc-block">
                <h3><?= html_escape($summary['room']['code'].' - '.$summary['room']['name']); ?></h3>
                <p class="doc-note">
                    Lokasi: <?= html_escape($summary['room']['location'] ?: '-'); ?>
                    <br>
                    Kapasitas: <?= (int) $summary['room']['capacity']; ?> peserta
                </p>
            </article>

            <article class="doc-block">
                <h3>Petugas Ruang</h3>
                <?php if ($summary['proctors']): ?>
                    <?php foreach ($summary['proctors'] as $proctor): ?>
                        <p class="doc-note">
                            <strong><?= html_escape($proctor['full_name']); ?></strong>
                            <br>
                            <?= html_escape($proctor['username']); ?> / <?= html_escape($proctor['email']); ?>
                        </p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="doc-note">Belum ada admin ruang terpasang.</p>
                <?php endif; ?>
            </article>
        </section>

        <section class="summary-strip">
            <article class="summary-card">
                <span>Total peserta</span>
                <strong><?= count($summary['participants']); ?></strong>
                <p>Peserta terdaftar di ruang ini.</p>
            </article>
            <article class="summary-card">
                <span>Sudah submit</span>
                <strong><?= (int) ($summary['status_counts']['submitted'] ?? 0); ?></strong>
                <p>Mengikuti status master peserta saat dokumen dibuat.</p>
            </article>
            <article class="summary-card">
                <span>Masih proses</span>
                <strong><?= (int) (($summary['status_counts']['in-room'] ?? 0) + ($summary['status_counts']['verified'] ?? 0)); ?></strong>
                <p>Dapat dipakai sebagai acuan awal sebelum verifikasi manual.</p>
            </article>
        </section>

        <table class="table-doc">
            <tbody>
                <tr>
                    <th style="width: 28%;">Tanggal / Jam</th>
                    <td style="height: 48px;"></td>
                </tr>
                <tr>
                    <th>Mata ujian / mapel</th>
                    <td></td>
                </tr>
                <tr>
                    <th>Jumlah hadir</th>
                    <td></td>
                </tr>
                <tr>
                    <th>Jumlah tidak hadir</th>
                    <td></td>
                </tr>
                <tr>
                    <th>Kendala teknis</th>
                    <td style="height: 90px;"></td>
                </tr>
                <tr>
                    <th>Catatan proktor</th>
                    <td style="height: 90px;"></td>
                </tr>
            </tbody>
        </table>

        <table class="table-doc" style="margin-top: 18px;">
            <thead>
                <tr>
                    <th style="width: 44px;">No</th>
                    <th>Peserta</th>
                    <th>Status master</th>
                    <th>No duduk</th>
                    <th>Catatan manual</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($summary['participants']): ?>
                    <?php foreach ($summary['participants'] as $participantIndex => $participant): ?>
                        <tr>
                            <td><?= (int) ($participantIndex + 1); ?></td>
                            <td>
                                <strong><?= html_escape($participant['full_name']); ?></strong>
                                <div class="doc-note"><?= html_escape($participant['registration_number']); ?></div>
                            </td>
                            <td><?= html_escape($participant['status']); ?></td>
                            <td><?= html_escape($participant['seat_number'] ?: '-'); ?></td>
                            <td></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada peserta di ruang ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <section class="signature-grid">
            <article class="signature-box">
                <div>Petugas ruang,</div>
                <div class="signature-line">Admin Ruang / Proktor</div>
            </article>
            <article class="signature-box">
                <div>Koordinator ujian,</div>
                <div class="signature-line">Penanggung jawab CBT</div>
            </article>
            <article class="signature-box">
                <div>Kepala sekolah / pengesah,</div>
                <div class="signature-line">Pengesahan</div>
            </article>
        </section>
    <?php endforeach; ?>
<?php else: ?>
    <section class="empty-state">
        Belum ada ringkasan ruang yang bisa dicetak untuk berita acara.
    </section>
<?php endif; ?>
