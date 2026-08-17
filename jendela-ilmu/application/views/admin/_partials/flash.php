<?php if ($this->session->flashdata('success')): ?>
    <div class="flash" data-toast="success"><?= html_escape($this->session->flashdata('success')) ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('warning')): ?>
    <div class="flash" data-toast="warning"><?= html_escape($this->session->flashdata('warning')) ?></div>
<?php endif; ?>
