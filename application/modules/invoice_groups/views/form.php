<?php
$this->pageTitle = lang('invoice_group_form');
?>
<form method="post" class="form-horizontal">
    <div class="card">
        <div class="card-header text-right">
            <?php $this->layout->load_view('layout/header_buttons'); ?>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-8">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="invoice_group_name" id="invoice_group_name" class="form-control"
                                       value="<?php echo $this->mdl_invoice_groups->form_value('invoice_group_name'); ?>">
                                <label><?php echo lang('name'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" class="form-control taggable"
                                       name="invoice_group_identifier_format" id="invoice_group_identifier_format"
                                       value="<?php echo $this->mdl_invoice_groups->form_value('invoice_group_identifier_format'); ?>">
                                <label><?php echo lang('identifier_format'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                            <small class="text-info">e.g. INV-{{{id}}}</small>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="invoice_group_next_id" id="invoice_group_next_id" class="form-control"
                                       value="<?php echo $this->mdl_invoice_groups->form_value('invoice_group_next_id'); ?>">
                                <label><?php echo lang('next_id'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="invoice_group_left_pad" id="invoice_group_left_pad" class="form-control"
                                       value="<?php echo $this->mdl_invoice_groups->form_value('invoice_group_left_pad'); ?>">
                                <label><?php echo lang('left_pad'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 border-left">
                    <h5 class="text-uppercase"><?php echo lang('identifier_format_template_tags'); ?></h5>
                    <?php echo lang('identifier_format_template_tags_instructions'); ?>

                    <div class="row mt-4">
                        <div class="col-sm-12">
                            <small style="font-size: 0.9rem;">
                                <a href="#" class="text-tag" data-tag="{{{id}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('id'); ?></a><br>
                                <a href="#" class="text-tag" data-tag="{{{year}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('current_year'); ?></a><br>
                                <a href="#" class="text-tag" data-tag="{{{month}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('current_month'); ?></a><br>
                                <a href="#" class="text-tag" data-tag="{{{day}}}"><i class="zmdi zmdi-play mr-1"></i> <?php echo lang('current_day'); ?></a><br>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>