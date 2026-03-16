<header class="print-header">
    <div>
        <span class="print-header__eyebrow">Dokumen Operasional</span>
        <h1>Kartu Peserta</h1>
        <p>Kartu ini bisa dibagikan sebelum ujian dimulai sebagai acuan identitas, ruang, sesi, dan kredensial awal peserta.</p>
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
            <span>Total kartu</span>
            <strong><?= count($participants); ?></strong>
            <p>Peserta yang akan tercetak pada scope ini.</p>
        </article>
        <article class="summary-card">
            <span>Ruang</span>
            <strong><?= html_escape($document_context['selected_room']['code'] ?? 'ALL'); ?></strong>
            <p><?= html_escape($document_context['selected_room']['name'] ?? 'Multi ruang'); ?></p>
        </article>
        <article class="summary-card">
            <span>Dicetak</span>
            <strong><?= html_escape($document_context['generated_at']); ?></strong>
            <p>Gunakan halaman ini langsung dari browser untuk print.</p>
        </article>
    </section>

    <section class="card-grid">
        <?php foreach ($participants as $participant): ?>
            <article class="candidate-card">
                <div class="candidate-card__top">
                    <div>
                        <span class="print-header__eyebrow">Kartu Ujian CBT</span>
                        <h3><?= html_escape($participant['full_name']); ?></h3>
                        <p class="doc-note"><?= html_escape($participant['registration_number']); ?></p>
                    </div>
                    <div class="candidate-card__code">
                        <div style="font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase;">Ruang</div>
                        <div style="font-size: 24px; line-height: 1.1;"><?= html_escape($participant['room_code'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="card-meta">
                    <strong>Sesi</strong>
                    <span><?= html_escape($participant['session_title'] ?: '-'); ?></span>
                    <strong>Kelas</strong>
                    <span><?= html_escape($participant['class_group'] ?: '-'); ?></span>
                    <strong>Kelompok</strong>
                    <span><?= html_escape($participant['session_group'] ?: '-'); ?></span>
                    <strong>No duduk</strong>
                    <span><?= html_escape($participant['seat_number'] ?: '-'); ?></span>
                    <strong>Username</strong>
                    <span><?= html_escape($participant['moodle_username'] ?: '-'); ?></span>
                    <strong>Password awal</strong>
                    <span><?= html_escape($participant['initial_password'] ?: '-'); ?></span>
                    <strong>Asal sekolah</strong>
                    <span><?= html_escape($participant['school_origin'] ?: '-'); ?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="empty-state">
        Belum ada peserta yang bisa dicetak pada scope ini.
    </section>
<?php endif; ?>
