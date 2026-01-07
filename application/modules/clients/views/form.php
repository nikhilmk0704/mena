<?php
$this->pageTitle = lang('client_form');
?>
<script type="text/javascript">
    $(function () {
        $('#client_name').focus();
        $("#client_country").select2({allowClear: true});
    });
</script>

<form method="post" class="form-sm">

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>
                <div class="card-body">
                    <input class="hidden" name="is_update" type="hidden"
                        <?php if ($this->mdl_clients->form_value('is_update')) {
                            echo 'value="1"';
                        } else {
                            echo 'value="0"';
                        } ?>
                    >

                    <h3 class="legend-heading">
                        <?php echo lang('personal_information'); ?>
                        <div class="toggle-switch toggle-switch--green ml-3">
                            <input id="client_active" name="client_active" value="1" type="checkbox" class="toggle-switch__checkbox"
                                <?php if ($this->mdl_clients->form_value('client_active') == 1
                                    or !is_numeric($this->mdl_clients->form_value('client_active'))
                                ) {
                                    echo 'checked="checked"';
                                } ?>
                            >
                            <i class="toggle-switch__helper"></i>
                        </div>
                    </h3>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input id="client_name" name="client_name" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_name'); ?>">
                                <label><?php echo lang('client_name'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="legend-heading"><?php echo lang('address'); ?></h3>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input id="client_address_1" name="client_address_1" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_address_1'); ?>">
                                <label><?php echo lang('street_address'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input id="client_address_2" name="client_address_2" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_address_2'); ?>">
                                <label><?php echo lang('street_address_2'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_city" name="client_city" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_city'); ?>">
                                <label><?php echo lang('city'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_state" name="client_state" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_state'); ?>">
                                <label><?php echo lang('state'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_zip" name="client_zip" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_zip'); ?>">
                                <label><?php echo lang('zip_code'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float select required">
                                <label><?php echo lang('country'); ?>: </label>
                                <select name="client_country" id="client_country" class="form-control">
                                    <option></option>
                                    <?php foreach ($countries as $cldr => $country) { ?>
                                        <option value="<?php echo $cldr; ?>"
                                                <?php if ($selected_country == $cldr) { ?>selected="selected"<?php } ?>><?php echo $country ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="legend-heading"><?php echo lang('contact_information'); ?></h3>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_phone" name="client_phone" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_phone'); ?>">
                                <label><?php echo lang('phone_number'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_fax" name="client_fax" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_fax'); ?>">
                                <label><?php echo lang('fax_number'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group form-group--float">
                                <input id="client_mobile" name="client_mobile" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_mobile'); ?>">
                                <label><?php echo lang('mobile_number'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input id="client_email" name="client_email" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_email'); ?>">
                                <label><?php echo lang('email_address'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input id="client_web" name="client_web" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_web'); ?>">
                                <label><?php echo lang('web_address'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <h3 class="legend-heading mt-5"><?php echo lang('tax_information'); ?></h3>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input id="client_vat_id" name="client_vat_id" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_vat_id'); ?>">
                                <label><?php echo lang('vat_id'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input id="client_tax_code" name="client_tax_code" type="text" class="form-control"
                                       value="<?php echo $this->mdl_clients->form_value('client_tax_code'); ?>">
                                <label><?php echo lang('tax_code'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($custom_fields) { ?>
        <div class="card">
            <div class="card-body">
                <h3 class="legend-heading"><?php echo lang('custom_fields'); ?></h3>

                <div class="row">
                    <?php foreach ($custom_fields as $custom_field) { ?>
                        <div class="col-sm-3">
                            <div class="form-group form-group--float">
                                <input type="text" class="form-control"
                                       name="custom[<?php echo $custom_field->custom_field_column; ?>]"
                                       id="<?php echo $custom_field->custom_field_column; ?>"
                                       value="<?php echo form_prep($this->mdl_clients->form_value('custom[' . $custom_field->custom_field_column . ']')); ?>">
                                <label><?php echo $custom_field->custom_field_label; ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</form>
