<?php
$this->pageTitle = lang('email_template_form');
?>
<form method="post" class="form-horizontal">
    <div class="card">
        <div class="card-header text-right">
            <?php $this->layout->load_view('layout/header_buttons'); ?>
        </div>
        <div class="card-body">
            <input class="hidden" name="is_update" type="hidden"
                <?php if ($this->mdl_email_templates->form_value('is_update')) {
                    echo 'value="1"';
                } else {
                    echo 'value="0"';
                } ?>
            >

            <div class="row">
                <div class="col-sm-2 text-right"><label><?php echo lang('title'); ?> :</label></div>
                <div class="col-sm-6 border-left">
                    <div class="form-group form-group--float mt-0">
                        <input type="text" name="email_template_title" id="email_template_title"
                               value="<?php echo $this->mdl_email_templates->form_value('email_template_title'); ?>"
                               class="form-control">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-2 text-right pt-3"><label style="font-size: 0.875rem;"><?php echo lang('type'); ?> : </label></div>
                <div class="col-sm-6 border-left pt-3">
                    <div class="radio radio--inline">
                        <input type="radio" name="email_template_type" id="email_template_type_invoice"
                               value="invoice">
                        <label class="radio__label" for="email_template_type_invoice"><?php echo lang('invoice'); ?></label>
                    </div>
                    <div class="radio radio--inline">
                        <input type="radio" name="email_template_type" id="email_template_type_quote"
                               value="quote">
                        <label class="radio__label" for="email_template_type_quote"><?php echo lang('quote'); ?></label>
                    </div>
                </div>
            </div>

            <hr class="mt-5" />

            <div class="row">
                <div class="col-sm-8">
                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('from_name'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0">
                                <input type="text" name="email_template_from_name" id="email_template_from_name"
                                       class="form-control taggable"
                                       value="<?php echo $this->mdl_email_templates->form_value('email_template_from_name'); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('from_email'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0">
                                <input type="text" name="email_template_from_email" id="email_template_from_email"
                                       class="form-control taggable"
                                       value="<?php echo $this->mdl_email_templates->form_value('email_template_from_email'); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('cc'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0">
                                <input type="text" name="email_template_cc" id="email_template_cc" class="form-control taggable"
                                       value="<?php echo $this->mdl_email_templates->form_value('email_template_cc'); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('bcc'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0">
                                <input type="text" name="email_template_bcc" id="email_template_bcc" class="form-control taggable"
                                       value="<?php echo $this->mdl_email_templates->form_value('email_template_bcc'); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('subject'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0">
                                <input type="text" name="email_template_subject" id="email_template_subject"
                                       class="form-control taggable"
                                       value="<?php echo html_escape($this->mdl_email_templates->form_value('email_template_subject')); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right"><label><?php echo lang('pdf_template'); ?> :</label></div>
                        <div class="col-sm-9 border-left">
                            <div class="form-group form-group--float mt-0 select">
                                <select name="email_template_pdf_template" id="email_template_pdf_template" class="form-control">
                                    <option value="" class="empty-option"></option>
                                    <?php foreach ($invoice_templates as $template): ?>
                                        <option class="hidden-invoice" value="<?php echo $template; ?>"
                                                <?php if ($selected_pdf_template == $template) { ?>selected="selected"<?php } ?>><?php echo $template; ?></option>
                                    <?php endforeach; ?>
                                    <?php foreach ($quote_templates as $template): ?>
                                        <option class="hidden-quote" value="<?php echo $template; ?>"
                                                <?php if ($selected_pdf_template == $template) { ?>selected="selected"<?php } ?>><?php echo $template; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3 text-right pt-4"><label><?php echo lang('body'); ?> :</label></div>
                        <div class="col-sm-9 border-left pt-4">
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Paragraph" class="html-tag btn btn-light" data-tag-type="text-paragraph"><i class="zmdi zmdi-long-arrow-return"></i></span>
                                <span data-toggle="tooltip" title="Bold" class="html-tag btn btn-light" data-tag-type="text-bold"><i class="zmdi zmdi-format-bold"></i></span>
                                <span data-toggle="tooltip" title="Italic" class="html-tag btn btn-light" data-tag-type="text-italic"><i class="zmdi zmdi-format-italic"></i></span>
                            </div>
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Heading 1" class="html-tag btn btn-light" data-tag-type="text-h1">H1</span>
                                <span data-toggle="tooltip" title="Heading 2" class="html-tag btn btn-light" data-tag-type="text-h2">H2</span>
                                <span data-toggle="tooltip" title="Heading 3" class="html-tag btn btn-light" data-tag-type="text-h3">H3</span>
                                <span data-toggle="tooltip" title="Heading 4" class="html-tag btn btn-light" data-tag-type="text-h4">H4</span>
                            </div>
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Code" class="html-tag btn btn-light" data-tag-type="text-code"><i class="zmdi zmdi-code"></i></span>
                                <span data-toggle="tooltip" title="Horizontal Line" class="html-tag btn btn-light" data-tag-type="text-hr"><i class="zmdi zmdi-format-subject"></i></span>
                                <span data-toggle="tooltip" title="CSS" class="html-tag btn btn-light" data-tag-type="text-css">CSS</span>
                            </div>

                            <textarea name="email_template_body" id="email_template_body" style="height: 200px;"
                                      class="email-template-body form-control taggable border p-3"><?php echo $this->mdl_email_templates->form_value('email_template_body'); ?></textarea>

                            <?php /*
                            <textarea name="email_template_body" id="email_template_body" style="height: 200px;"
                                      class="email-template-body form-control rich-text-editor"><?php echo $this->mdl_email_templates->form_value('email_template_body'); ?></textarea>
                            */ ?>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pl-3 pr-3 pt-2 pb-2">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h4 class="m-0"><?php echo lang('preview'); ?></h4>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <span id="email-template-preview-reload" class="pull-right cursor-pointer" data-toggle="tooltip" title="Refresh">
                                                <i class="zmdi zmdi-hc-2x zmdi-refresh"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pl-2 pr-2 pt-3 pb-1 email-preview">
                                    <iframe id="email-template-preview"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 border-left border-dark">
                    <h5 class="text-uppercase"><?php echo lang('email_template_tags'); ?></h5>
                    <?php echo lang('email_template_tags_instructions'); ?>

                    <div class="row mt-4">
                        <div class="col-sm-6">
                            <h6 class="border-bottom border-secondary pb-2"><?php echo lang('client'); ?></h6>
                            <small style="font-size: 0.9rem;">
                                <a href ="#" class="text-tag" data-tag="{{{client_name}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client_name'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_address_1}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?><?php echo lang('address'); ?>
                                    1</a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_address_2}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?> <?php echo lang('address'); ?>
                                    2</a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_city}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?> <?php echo lang('city'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_state}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?> <?php echo lang('state'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_zip}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?> <?php echo lang('zip_code'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{client_country}}}">
                                    <i class="zmdi zmdi-play mr-1"></i> <?php echo lang('client'); ?> <?php echo lang('country'); ?></a><br>
                                <?php foreach ($custom_fields['osssb_client_custom'] as $custom) { ?>
                                    <a href="#" class="text-tag"
                                       data-tag="{{{<?php echo $custom->custom_field_column; ?>}}}">
                                        <i class="zmdi zmdi-play mr-1"></i> <?php echo $custom->custom_field_label; ?></a>
                                    <br>
                                <?php } ?>
                            </small>

                            <h6 class="border-bottom border-secondary pb-2 mt-6"><?php echo lang('user'); ?></h6>
                            <small style="font-size: 0.9rem;">
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_name}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('name'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_company}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('company'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_address_1}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('address'); ?> 1</a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_address_2}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('address'); ?> 2</a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_city}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('city'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_state}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('state'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_zip}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('zip_code'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_country}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('country'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_phone}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('phone'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_fax}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('fax'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_mobile}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('mobile'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_email}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('email'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{user_web}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('user'); ?> <?php echo lang('web_address'); ?></a><br>
                                <?php foreach ($custom_fields['osssb_user_custom'] as $custom) { ?>
                                    <a href="#" class="text-tag"
                                       data-tag="{{{<?php echo $custom->custom_field_column; ?>}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo $custom->custom_field_label; ?></a>
                                    <br>
                                <?php } ?>
                            </small>
                        </div>

                        <div class="col-sm-6">
                            <h6 class="border-bottom border-secondary pb-2"><?php echo lang('invoices'); ?></h6>
                            <small style="font-size: 0.9rem;">
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_guest_url}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('guest_url'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_number}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('id'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_date_due}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('due_date'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_date_created}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('created'); ?></a><br>
                                <a href="#" class="text-tag" data-tag="{{{invoice_terms}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice_terms'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_total}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('total'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_paid}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('total_paid'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_balance}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('balance'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{invoice_status}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('invoice'); ?> <?php echo lang('status'); ?></a><br>
                                <?php foreach ($custom_fields['osssb_invoice_custom'] as $custom) { ?>
                                    <a href="#" class="text-tag"
                                       data-tag="{{{<?php echo $custom->custom_field_column; ?>}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo $custom->custom_field_label; ?></a>
                                    <br>
                                <?php } ?>
                            </small>

                            <h6 class="border-bottom border-secondary pb-2" style="margin-top: 2rem;"><?php echo lang('quotes'); ?></h6>
                            <small style="font-size: 0.9rem;">
                                <a href="#" class="text-tag"
                                   data-tag="{{{quote_total}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('quote'); ?> <?php echo lang('total'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{quote_date_created}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('quote_date'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{quote_date_expires}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('quote'); ?> <?php echo lang('expires'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{quote_number}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('quote'); ?> <?php echo lang('id'); ?></a><br>
                                <a href="#" class="text-tag"
                                   data-tag="{{{quote_guest_url}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('quote'); ?> <?php echo lang('guest_url'); ?></a><br>
                                <?php foreach ($custom_fields['osssb_quote_custom'] as $custom) { ?>
                                    <a href="#" class="text-tag"
                                       data-tag="{{{<?php echo $custom->custom_field_column; ?>}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo $custom->custom_field_label; ?></a>
                                    <br>
                                <?php } ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(function () {
        var email_template_type = "<?php echo $this->mdl_email_templates->form_value('email_template_type'); ?>";
        var $email_template_type_options = $("[name=email_template_type]");

        $email_template_type_options.click(function () {
            // remove class "show" and deselect any selected elements.
            $(".show").removeClass("show").parent("select").each(function () {
                this.options.selectedIndex = 0;
            });
            // add show class to corresponding class
            $(".hidden-" + $(this).val()).addClass("show");
        });
        if (email_template_type === "") {
            $email_template_type_options.first().click();
        } else {
            $email_template_type_options.each(function () {
                if ($(this).val() === email_template_type) {
                    $(this).click();
                }
            });
        }
    });
</script>