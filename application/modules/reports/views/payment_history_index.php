<?php
$this->pageTitle = lang('payment_history');
?>

<div class="card">
    <div class="card-header">
        <form method="post" action="<?php echo site_url($this->uri->uri_string()); ?>">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group form-group--float mt-3">
                        <label style="bottom: 2.50rem;"><?php echo lang('from_date'); ?></label>
                        <input name="from_date" id="from_date"
                               class="form-control datepicker border border-dark p-2">
                        <i class="form-group__bar"></i>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="form-group form-group--float mt-3">
                        <label style="bottom: 2.50rem;"><?php echo lang('to_date'); ?></label>
                        <input name="to_date" id="to_date"
                               class="form-control datepicker border border-dark p-2">
                        <i class="form-group__bar"></i>
                    </div>
                </div>

                <div class="col-sm-2 pt-3">
                    <button type="submit" name="btn_submit" value="<?php echo lang('run_report'); ?>" class="btn btn-success"><i class="zmdi zmdi-settings mr-2"></i> <?php echo lang('run_report'); ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
