<div class="row">
    <div class="col-sm-4">
        <div class="form-group form-group--float select">
            <label for="settings[email_send_method]" class="control-label">
                <?php echo lang('email_send_method'); ?>
            </label>
            <select name="settings[email_send_method]" id="email_send_method"
                    class="input-sm form-control">
                <option value=""></option>
                <option value="phpmail"
                        <?php if ($this->mdl_settings->setting('email_send_method') == 'phpmail') { ?>selected="selected"<?php } ?>>
                    <?php echo lang('email_send_method_phpmail'); ?>
                </option>
                <option value="sendmail"
                        <?php if ($this->mdl_settings->setting('email_send_method') == 'sendmail') { ?>selected="selected"<?php } ?>>
                    <?php echo lang('email_send_method_sendmail'); ?>
                </option>
                <option value="smtp"
                        <?php if ($this->mdl_settings->setting('email_send_method') == 'smtp') { ?>selected="selected"<?php } ?>>
                    <?php echo lang('email_send_method_smtp'); ?>
                </option>
            </select>
            <i class="form-group__bar"></i>
        </div>
    </div>
</div>

<div id="div-smtp-settings">
    <div class="box-container box-sm mt-5">
        <div class="box-heading"><?= lang('email_send_method_smtp').' '.lang('settings'); ?></div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_server_address'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float mt-0">
                        <input type="text" name="settings[smtp_server_address]" class="input-sm form-control"
                               value="<?php echo $this->mdl_settings->setting('smtp_server_address'); ?>">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_requires_authentication'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float select mt-0">
                        <select name="settings[smtp_authentication]" class="input-sm form-control">
                            <option value="0"
                                    <?php if (!$this->mdl_settings->setting('smtp_authentication')) { ?>selected="selected"<?php } ?>>
                                <?php echo lang('no'); ?>
                            </option>
                            <option value="1"
                                    <?php if ($this->mdl_settings->setting('smtp_authentication')) { ?>selected="selected"<?php } ?>>
                                <?php echo lang('yes'); ?>
                            </option>
                        </select>
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_username'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float mt-0">
                        <input type="text" name="settings[smtp_username]" class="input-sm form-control"
                               value="<?php echo $this->mdl_settings->setting('smtp_username'); ?>">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_password'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float mt-0">
                        <input type="password" id="smtp_password" class="input-sm form-control" name="settings[smtp_password]"
                               value="<?php $this->load->library('encrypt'); echo $this->encrypt->decode($this->mdl_settings->setting('smtp_password')); ?>">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_port'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float mt-0">
                        <input type="text" name="settings[smtp_port]" class="input-sm form-control"
                               value="<?php echo $this->mdl_settings->setting('smtp_port'); ?>">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('smtp_security'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float select mt-0">
                        <select name="settings[smtp_security]" class="input-sm form-control">
                            <option value=""
                                    <?php if (!$this->mdl_settings->setting('smtp_security')) { ?>selected="selected"<?php } ?>><?php echo lang('none'); ?></option>
                            <option value="ssl"
                                    <?php if ($this->mdl_settings->setting('smtp_security') == 'ssl') { ?>selected="selected"<?php } ?>><?php echo lang('smtp_ssl'); ?></option>
                            <option value="tls"
                                    <?php if ($this->mdl_settings->setting('smtp_security') == 'tls') { ?>selected="selected"<?php } ?>><?php echo lang('smtp_tls'); ?></option>
                        </select>
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3 text-right">
                    <label class="control-label"><?php echo lang('email_pdf_attachment'); ?> :</label>
                </div>
                <div class="col-sm-5 border-left">
                    <div class="form-group form-group--float select mt-0">
                        <select name="settings[email_pdf_attachment]" class="input-sm form-control">
                            <option value="0"
                                    <?php if (!$this->mdl_settings->setting('email_pdf_attachment')) { ?>selected="selected"<?php } ?>>
                                <?php echo lang('no'); ?>
                            </option>
                            <option value="1"
                                    <?php if ($this->mdl_settings->setting('email_pdf_attachment')) { ?>selected="selected"<?php } ?>>
                                <?php echo lang('yes'); ?>
                            </option>
                        </select>
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        toggle_smtp_settings();

        $('#email_send_method').change(function () {
            toggle_smtp_settings();
        });

        function toggle_smtp_settings() {

            email_send_method = $('#email_send_method').val();

            if (email_send_method == 'smtp') {
                $('#div-smtp-settings').slideDown('slow');
            }
            else {
                $('#div-smtp-settings').slideUp('slow')
            }
        }

    });
</script>