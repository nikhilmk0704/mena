<?php
$this->pageTitle = lang('invoice_aging');
?>

<div class="card">
    <div class="card-header">
        <form method="post" action="<?php echo site_url($this->uri->uri_string()); ?>">
            <div class="form-group">
                <button type="submit" name="btn_submit" value="<?php echo lang('run_report'); ?>" class="btn btn-success"><i class="zmdi zmdi-settings mr-2"></i> <?php echo lang('run_report'); ?></button>
            </div>
        </form>
    </div>
</div>
