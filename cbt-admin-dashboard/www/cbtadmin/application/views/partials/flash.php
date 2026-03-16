<?php if ($this->session->flashdata('success')): ?>
    <div class="alert-panel alert-success-panel">
        <?= html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert-panel alert-error-panel">
        <?= html_escape($this->session->flashdata('error')); ?>
    </div>
<?php endif; ?>

<?php if (validation_errors()): ?>
    <div class="alert-panel alert-error-panel">
        <?= validation_errors('<div>', '</div>'); ?>
    </div>
<?php endif; ?>
