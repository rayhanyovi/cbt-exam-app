<div class="auth-header">
    <h2>Masuk ke dashboard</h2>
    <p>
        Login bisa memakai email atau username.
        Default bootstrap: <strong><?= html_escape($default_admin_email); ?></strong>
        / <strong><?= html_escape($default_admin_username); ?></strong>
    </p>
</div>

<form method="post" class="stack-form">
    <div class="form-group">
        <label for="identity">Email atau username</label>
        <input id="identity" name="identity" type="text" class="form-control" value="<?= html_escape(set_value('identity')); ?>" placeholder="admin@cbt.local atau admin" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password admin" required>
    </div>

    <button type="submit" class="btn btn-accent btn-block">Masuk</button>
</form>

<div class="auth-footer-note">
    Password awal diatur lewat `.env` pada `CBTADMIN_DEFAULT_ADMIN_PASSWORD` dan sebaiknya segera diganti setelah login pertama.
</div>
