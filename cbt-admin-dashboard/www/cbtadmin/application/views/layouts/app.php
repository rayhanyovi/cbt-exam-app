<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($page_title); ?> | <?= html_escape(app_setting($site_settings, 'site_name', $app_name)); ?></title>
    <?php $freshCssVersion = @filemtime(FCPATH.'theme/azzara/assets/css/cbt-fresh.css') ?: time(); ?>
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/fonts.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/azzara.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/cbt-fresh.css?v='.$freshCssVersion); ?>">
</head>
<body>
    <div class="wrapper">
        <?php $this->load->view('partials/sidebar'); ?>
        <div class="main-panel">
            <?php $this->load->view('partials/topbar'); ?>
            <div class="cbt-content">
                <div class="cbt-page-inner">
                    <?php $this->load->view('partials/flash'); ?>
                    <?php $this->load->view($view); ?>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('theme/azzara/assets/js/core/jquery.3.2.1.min.js'); ?>"></script>
    <script src="<?= base_url('theme/azzara/assets/js/core/bootstrap.min.js'); ?>"></script>
</body>
</html>
