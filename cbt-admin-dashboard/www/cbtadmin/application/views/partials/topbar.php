<?php
$siteName = app_setting($site_settings, 'site_name', $app_name);
$schoolName = app_setting($site_settings, 'school_name', APP_SCHOOL_NAME);
?>
<div class="main-header">
    <div class="logo-header" data-background-color="blue">
        <a href="<?= site_url('dashboard'); ?>" class="logo text-white font-weight-bold">
            CBT Admin
        </a>
        <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false">
            <span class="navbar-toggler-icon">
                <i class="icon-menu"></i>
            </span>
        </button>
    </div>
    <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
        <div class="container-fluid">
            <div class="legacy-topbar-title">
                <?= html_escape($schoolName ?: $siteName); ?>
            </div>
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                <li class="nav-item mr-3 text-white-50 small">
                    <?= html_escape($current_user['full_name']); ?> | <?= html_escape(role_label($current_user['role'])); ?>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light btn-sm legacy-logout-btn" href="<?= site_url('logout'); ?>">Logout</a>
                </li>
            </ul>
        </div>
    </nav>
</div>
