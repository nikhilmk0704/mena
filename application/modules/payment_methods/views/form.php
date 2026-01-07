<?php
$this->pageTitle = lang('payment_method_form');
?>
<div class="row">
    <div class="col-sm-4 offset-sm-4">
        <form method="post" class="form-horizontal">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>
                <div class="card-body">
                    <input class="hidden" name="is_update" type="hidden"
                        <?php if ($this->mdl_payment_methods->form_value('is_update')) {
                            echo 'value="1"';
                        } else {
                            echo 'value="0"';
                        } ?>
                    >

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="payment_method_name" id="payment_method_name" class="form-control"
                                       value="<?php echo $this->mdl_payment_methods->form_value('payment_method_name'); ?>">
                                <label><?php echo lang('payment_method'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>