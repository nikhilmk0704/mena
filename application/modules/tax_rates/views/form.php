<?php
$this->pageTitle = lang('tax_rate_form');
?>
<div class="row">
    <div class="col-sm-4 offset-sm-4">
        <form method="post" class="form-horizontal">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="tax_rate_name" id="tax_rate_name" class="form-control"
                                       value="<?php echo $this->mdl_tax_rates->form_value('tax_rate_name'); ?>">
                                <label><?php echo lang('tax_rate_name'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <label><?php echo lang('tax_rate_percent'); ?></label>
                                <div class="input-group">
                                    <input type="text" name="tax_rate_percent" id="tax_rate_percent" class="form-control pl-0"
                                           value="<?php echo $this->mdl_tax_rates->form_value('tax_rate_percent'); ?>">
                                    <span class="input-group-addon">%</span>
                                </div>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>