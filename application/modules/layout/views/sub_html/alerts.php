<?php if (function_exists('validation_errors')) {
    if (validation_errors()) {
        echo validation_errors('<div class="alert alert-danger">', '</div>');
    }
} ?>

<?php if ($this->session->flashdata('alert_success')) { ?>
<div class="alert alert-success alert-dismissible fade show">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">×</span>
    </button>
    <i class="zmdi zmdi-check-circle"></i> <?= $this->session->flashdata('alert_success'); ?>
</div>
<?php }
if ($this->session->flashdata('alert_info')) { ?>
    <div class="alert alert-info alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
        <i class="zmdi zmdi-info-outline"></i> <?= $this->session->flashdata('alert_info'); ?>
    </div>
<?php }
if ($this->session->flashdata('alert_error')) { ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
        <i class="zmdi zmdi-alert-triangle"></i> <?= $this->session->flashdata('alert_error'); ?>
    </div>
<?php } ?>
