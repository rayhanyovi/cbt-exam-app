<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($page_title); ?> | <?= html_escape(app_setting($site_settings, 'site_name', $app_name)); ?></title>
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/fonts.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/azzara.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('theme/azzara/assets/css/cbt-fresh.css'); ?>">
</head>
<body class="login">
    <div class="wrapper wrapper-login">
        <div class="container container-login animated fadeIn">
            <h3 class="text-center"><?= html_escape(app_setting($site_settings, 'site_name', $app_name)); ?></h3>
            <div class="login-form">
                <?php $this->load->view('partials/flash'); ?>
                <?php $this->load->view($view); ?>
            </div>
        </div>
    </div>
</body>
</html>
