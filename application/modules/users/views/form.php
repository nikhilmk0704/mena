<?php
$this->pageTitle = lang('user_form');
?>

<?php if (isset($modal_user_client)) {
    echo $modal_user_client;
} ?>

<form method="post" class="form-horizontal">
    <div class="card">
        <div class="card-header text-right">
            <a href="<?= site_url('users/change_password/' . $id); ?>" class="btn btn-primary mr-3"><i class="zmdi zmdi-lock mr-1"></i> <?= lang('change_password'); ?></a>
            <?php echo $this->layout->load_view('layout/header_buttons'); ?>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="box-container box-sm">
                        <div class="box-heading"><?php echo lang('account_information'); ?></div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-3 text-right"><label><?php echo lang('name'); ?> :</label></div>
                                <div class="col-sm-9 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_name" id="user_name" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_name'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-3 text-right"><label><?php echo lang('company'); ?> :</label></div>
                                <div class="col-sm-9 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_company" id="user_company" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_company'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-3 text-right"><label><?php echo lang('email_address'); ?> :</label></div>
                                <div class="col-sm-9 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_email" id="user_email" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_email'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <?php if (!$id) { ?>
                                <div class="row">
                                    <div class="col-sm-3 text-right"><label><?php echo lang('password'); ?> :</label></div>
                                    <div class="col-sm-9 border-left">
                                        <div class="form-group form-group--float mt-0">
                                            <input type="password" name="user_password" id="user_password" class="form-control">
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-3 text-right"><label><?php echo lang('verify_password'); ?> :</label></div>
                                    <div class="col-sm-9 border-left">
                                        <div class="form-group form-group--float mt-0">
                                            <input type="password" name="user_passwordv" id="user_passwordv" class="form-control">
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="row">
                                <div class="col-sm-3 text-right"><label><?php echo lang('user_type'); ?> :</label></div>
                                <div class="col-sm-9 border-left">
                                    <div class="form-group form-group--float mt-0 select">
                                        <select name="user_type" id="user_type" class="form-control">
                                            <option value=""></option>
                                            <?php foreach ($user_types as $key => $type) { ?>
                                                <option value="<?php echo $key; ?>"
                                                        <?php if ($this->mdl_users->form_value('user_type') == $key) { ?>selected="selected"<?php } ?>><?php echo $type; ?></option>
                                            <?php } ?>
                                        </select>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="administrator_fields">
                <div class="col-sm-6">
                    <div class="box-container box-sm">
                        <div class="box-heading"><?php echo lang('address'); ?></div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('street_address'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_address_1" id="user_address_1" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_address_1'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('street_address_2'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_address_2" id="user_address_2" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_address_2'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('city'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_city" id="user_city" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_city'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('state'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_state" id="user_state" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_state'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('zip_code'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_zip" id="user_zip" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_zip'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right pt-4"><label><?php echo lang('country'); ?> :</label></div>
                                <div class="col-sm-8 border-left pt-3">
                                    <div class="form-group form-group--float mt-0 select">
                                        <select name="user_country" id="user_country" class="form-control">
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

                    <div class="mt-5 box-container box-sm">
                        <div class="box-heading"><?php echo lang('tax_information'); ?></div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('vat_id'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_vat_id" id="user_vat_id" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_vat_id'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('tax_code'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_tax_code" id="user_tax_code" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_tax_code'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="box-container box-sm">
                        <div class="box-heading"><?php echo lang('contact_information'); ?></div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('phone_number'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_phone" id="user_phone" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_phone'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('fax_number'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_fax" id="user_fax" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_fax'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('mobile_number'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_mobile" id="user_mobile" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_mobile'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4 text-right"><label><?php echo lang('web_address'); ?> :</label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" name="user_web" id="user_web" class="form-control"
                                               value="<?php echo $this->mdl_users->form_value('user_web'); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if($custom_fields){ ?>
                    <div class="mt-5 box-container box-sm">
                        <div class="box-heading"><?php echo lang('custom_fields'); ?></div>
                        <div class="box-body">
                            <?php foreach($custom_fields as $custom_field){ ?>
                            <div class="row">
                                <div class="col-sm-4 text-right"><label style="font-size: 0.9rem;"><?php echo $custom_field->custom_field_label; ?></label></div>
                                <div class="col-sm-8 border-left">
                                    <div class="form-group form-group--float mt-0">
                                        <input type="text" class="form-control"
                                               name="custom[<?php echo $custom_field->custom_field_column; ?>]"
                                               id="<?php echo $custom_field->custom_field_column; ?>"
                                               value="<?php echo form_prep($this->mdl_users->form_value('custom[' . $custom_field->custom_field_column . ']')); ?>">
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <div class="row" id="guest_fields">
                <div class="col-sm-12">
                    <div class="box-container box-sm">
                        <div class="box-heading"><?php echo lang('client_access'); ?></div>
                        <div class="box-body">
                            <div class="text-right">
                                <a href="#add-user-client" class="btn btn-secondary" data-toggle="modal">
                                    <i class="zmdi zmdi-plus-circle mr-2"></i>
                                    <?php echo lang('add_client'); ?>
                                </a>
                            </div>

                            <div id="div_user_client_table">
                                <?php echo $user_client_table; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(function () {
        show_fields();

        $('#user_type').change(function () {
            show_fields();
        });

        function show_fields() {
            $('#administrator_fields').slideUp('fast');
            $('#guest_fields').slideUp('fast');

            user_type = $('#user_type').val();

            if (user_type == 1) {
                $('#administrator_fields').slideDown();
            }
            else if (user_type == 2) {
                $('#guest_fields').slideDown();
            }
        }

        $("#user_country").select2({allowClear: true});
    });
</script>