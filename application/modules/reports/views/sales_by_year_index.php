<?php
$this->pageTitle = lang('sales_by_date');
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

                <div class="col-sm-2">
                    <div class="form-group form-group--float mt-3">
                        <label style="bottom: 2.50rem;"><?php echo lang('min_quantity'); ?></label>
                        <input type="number" id="minQuantity" name="minQuantity" min="0" class="form-control border border-dark p-2">
                        <i class="form-group__bar"></i>
                    </div>
                </div>

                <div class="col-sm-2">
                    <div class="form-group form-group--float mt-3">
                        <label style="bottom: 2.50rem;"><?php echo lang('max_quantity'); ?></label>
                        <input type="number" id="maxQuantity" name="maxQuantity" min="0" class="form-control border border-dark p-2">
                        <i class="form-group__bar"></i>
                    </div>
                </div>

                <div class="col-sm-2 pt-4 text-right">
                    <div class="checkbox checkbox--inline">
                        <input type="checkbox" name="checkboxTax" id="checkboxTax" value="">
                        <label class="checkbox__label" for="checkboxTax"><?= lang('values_with_taxes'); ?></label>
                    </div>
                </div>

                <div class="col-sm-2 pt-3">
                    <button type="submit" name="btn_submit" value="<?php echo lang('run_report'); ?>" class="btn btn-success"><i class="zmdi zmdi-settings mr-2"></i> <?php echo lang('run_report'); ?></button>
                </div>
            </div>
        </form>
    </div>
</div>