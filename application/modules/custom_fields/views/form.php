<?php
$this->pageTitle = lang('custom_field_form');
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
                            <div class="form-group form-group--float select">
                                <label><?php echo lang('table'); ?></label>
                                <select name="custom_field_table" id="custom_field_table"
                                        class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($custom_field_tables as $table => $label) { ?>
                                        <option value="<?php echo $table; ?>"
                                                <?php if ($this->mdl_custom_fields->form_value('custom_field_table') == $table) { ?>selected="selected"<?php } ?>><?php echo lang($label); ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="custom_field_label" id="custom_field_label" class="form-control"
                                       value="<?php echo $this->mdl_custom_fields->form_value('custom_field_label'); ?>">
                                <label><?php echo lang('label'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>