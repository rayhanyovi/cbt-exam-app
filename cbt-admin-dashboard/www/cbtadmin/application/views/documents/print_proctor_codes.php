<header class="print-header">
    <div>
        <span class="print-header__eyebrow">Dokumen Operasional</span>
        <h1>Kode Login Proktor</h1>
        <p>Dokumen ini dipakai untuk membagikan akun login ruang beserta passcode operasional kepada proktor yang bertugas.</p>
    </div>
    <dl class="meta-list">
        <dt>Sekolah</dt>
        <dd><?= html_escape(app_setting($site_settings, 'school_name', APP_SCHOOL_NAME)); ?></dd>
        <dt>Kegiatan</dt>
        <dd><?= html_escape($document_context['current_activity']['title'] ?? 'Belum disetel'); ?></dd>
        <dt>Scope</dt>
        <dd><?= html_escape($document_context['selected_room']['name'] ?? 'Semua ruang'); ?></dd>
        <dt>Dicetak</dt>
        <dd><?= html_escape($document_context['generated_at']); ?></dd>
    </dl>
</header>

<?php if ($rooms): ?>
    <section class="summary-strip">
        <article class="summary-card">
            <span>Ruang</span>
            <strong><?= count($rooms); ?></strong>
            <p>Total ruang yang dibawa ke dokumen ini.</p>
        </article>
        <article class="summary-card">
            <span>Admin ruang</span>
            <strong><?= array_sum(array_map('count', $proctors_by_room)); ?></strong>
            <p>Jumlah akun proktor yang sudah terpasang.</p>
        </article>
        <article class="summary-card">
            <span>Peserta</span>
            <strong><?= array_sum($room_participant_counts); ?></strong>
            <p>Peserta pada scope ruang yang sama.</p>
        </article>
    </section>

    <section class="doc-grid">
        <?php foreach ($rooms as $room): ?>
            <?php $roomId = (int) $room['id']; ?>
            <article class="doc-block">
                <h3><?= html_escape($room['code'].' - '.$room['name']); ?></h3>
                <p class="doc-note">
                    Lokasi: <?= html_escape($room['location'] ?: '-'); ?>
                    <br>
                    Kapasitas: <?= (int) $room['capacity']; ?> peserta
                    <br>
                    Peserta terpasang: <?= (int) ($room_participant_counts[$roomId] ?? 0); ?>
                </p>

                <table class="table-doc">
                    <tbody>
                        <tr>
                            <th style="width: 34%;">Kode login</th>
                            <td><strong><?= html_escape($room['proctor_login_code'] ?: '-'); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Passcode</th>
                            <td><strong><?= html_escape($room['proctor_passcode'] ?: '-'); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Catatan ruang</th>
                            <td><?= html_escape($room['notes'] ?: 'Tidak ada catatan khusus.'); ?></td>
                        </tr>
                    </tbody>
                </table>

                <table class="table-doc">
                    <thead>
                        <tr>
                            <th>Admin ruang</th>
                            <th>Username</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($proctors_by_room[$roomId])): ?>
                            <?php foreach ($proctors_by_room[$roomId] as $proctor): ?>
                                <tr>
                                    <td><?= html_escape($proctor['full_name']); ?></td>
                                    <td><?= html_escape($proctor['username']); ?></td>
                                    <td><?= html_escape($proctor['email']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">Belum ada admin ruang untuk ruangan ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="empty-state">
        Belum ada ruang yang bisa dicetak pada scope ini.
    </section>
<?php endif; ?>
