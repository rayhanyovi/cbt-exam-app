<section class="section-header">
    <div>
        <span class="eyebrow">Runtime History</span>
        <h3>Riwayat Peserta</h3>
        <p><?= html_escape($participant['full_name']); ?> | <?= html_escape($participant['registration_number']); ?> | <?= html_escape($participant['room_name'] ?: 'Tanpa ruang'); ?></p>
    </div>
    <a class="ghost-link" href="<?= site_url('participant-status'); ?>">Kembali ke monitor</a>
</section>

<section class="metrics-grid">
    <article class="metric-card">
        <span class="metric-label">Status Runtime</span>
        <strong><?= html_escape(login_state_label($participant['login_state'])); ?></strong>
        <p>Snapshot runtime peserta saat ini.</p>
    </article>
    <article class="metric-card">
        <span class="metric-label">Blocked</span>
        <strong><?= (int) $participant['is_blocked'] === 1 ? 'Ya' : 'Tidak'; ?></strong>
        <p>Status blokir akses peserta.</p>
    </article>
    <article class="metric-card">
        <span class="metric-label">Reset</span>
        <strong><?= (int) $participant['reset_count']; ?>x</strong>
        <p>Total reset login yang pernah dijalankan.</p>
    </article>
    <article class="metric-card">
        <span class="metric-label">Last Seen</span>
        <strong><?= html_escape($participant['last_seen_at'] ?: '-'); ?></strong>
        <p>Aktivitas terakhir yang tercatat di admin baru.</p>
    </article>
</section>

<div class="table-shell">
    <table class="table table-hover data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Jenis event</th>
                <th>Deskripsi</th>
                <th>Operator</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($events): ?>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= html_escape($event['created_at']); ?></td>
                        <td><?= html_escape($event['event_type']); ?></td>
                        <td><?= html_escape($event['description']); ?></td>
                        <td><?= html_escape($event['admin_name'] ?: 'System'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="empty-row">Belum ada event runtime yang tercatat untuk peserta ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
