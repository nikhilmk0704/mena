<div class="row">
    <div class="col-sm-12">
        <div class="box-container box-sm">
            <div class="box-heading"><?= lang('general'); ?></div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group form-group--float select">
                                    <label class="control-label"><?php echo lang('default_quote_group'); ?></label>
                                    <select name="settings[default_quote_group]" class="input-sm form-control">
                                        <option value=""></option>
                                        <?php foreach ($invoice_groups as $invoice_group) { ?>
                                            <option value="<?php echo $invoice_group->invoice_group_id; ?>"
                                                    <?php if ($this->mdl_settings->setting('default_quote_group') == $invoice_group->invoice_group_id) { ?>selected="selected"<?php } ?>><?php echo $invoice_group->invoice_group_name; ?></option>
                                        <?php } ?>
                                    </select>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group form-group--float select">
                                    <label class="control-label"><?php echo lang('mark_quotes_sent_pdf'); ?></label>
                                    <select name="settings[mark_quotes_sent_pdf]" class="input-sm form-control">
                                        <option value="0"
                                                <?php if (!$this->mdl_settings->setting('mark_quotes_sent_pdf')) { ?>selected="selected"<?php } ?>><?php echo lang('no'); ?></option>
                                        <option value="1"
                                                <?php if ($this->mdl_settings->setting('mark_quotes_sent_pdf')) { ?>selected="selected"<?php } ?>><?php echo lang('yes'); ?></option>
                                    </select>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group form-group--float">
                                    <input type="text" name="settings[quotes_expire_after]" class="input-sm form-control"
                                           value="<?php echo $this->mdl_settings->setting('quotes_expire_after'); ?>">
                                    <label class="control-label"><?php echo lang('quotes_expire_after'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group form-group--float">
                                    <input type="text" name="settings[quote_pre_password]" class="input-sm form-control"
                                           value="<?php echo $this->mdl_settings->setting('quote_pre_password'); ?>">
                                    <label class="control-label"><?php echo lang('quote_pre_password'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 border-left">
                        <div class="form-group form-group--float">
                            <label class="textarea-label"><?php echo lang('default_notes'); ?></label>
                            <textarea name="settings[default_quote_notes]" rows="3"
                                      class="input-sm form-control"><?php echo $this->mdl_settings->setting('default_quote_notes'); ?></textarea>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="box-container box-sm">
            <div class="box-heading"><?= lang('quote_template'); ?></div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group form-group--float select">
                            <label class="control-label"><?php echo lang('default_pdf_template'); ?></label>
                            <select name="settings[pdf_quote_template]" class="input-sm form-control">
                                <option value=""></option>
                                <?php foreach ($pdf_quote_templates as $quote_template) { ?>
                                    <option value="<?php echo $quote_template; ?>"
                                            <?php if ($this->mdl_settings->setting('pdf_quote_template') == $quote_template) { ?>selected="selected"<?php } ?>><?php echo $quote_template; ?></option>
                                <?php } ?>
                            </select>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group form-group--float select">
                            <label class="control-label"><?php echo lang('default_public_template'); ?></label>
                            <select name="settings[public_quote_template]" class="input-sm form-control">
                                <option value=""></option>
                                <?php foreach ($public_quote_templates as $quote_template) { ?>
                                    <option value="<?php echo $quote_template; ?>"
                                            <?php if ($this->mdl_settings->setting('public_quote_template') == $quote_template) { ?>selected="selected"<?php } ?>><?php echo $quote_template; ?></option>
                                <?php } ?>
                            </select>
                            <i class="form-group__bar"></i>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group form-group--float select">
                            <label class="control-label"><?php echo lang('default_email_template'); ?></label>
                            <select name="settings[email_quote_template]" class="input-sm form-control">
                                <option value=""></option>
                                <?php foreach ($email_templates_quote as $email_template) { ?>
                                    <option value="<?php echo $email_template->email_template_id; ?>"
                                            <?php if ($this->mdl_settings->setting('email_quote_template') == $email_template->email_template_id) { ?>selected="selected"<?php } ?>><?php echo $email_template->email_template_title; ?></option>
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