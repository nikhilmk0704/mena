<?php
$this->pageTitle = lang('products_form');
?>
<form method="post" class="form-horizontal">
    <div class="card">
        <div class="card-header text-right">
            <?php $this->layout->load_view('layout/header_buttons'); ?>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-8">
                    <div class="box-container">
                        <div class="box-heading">
                            <?php if ($this->mdl_products->form_value('product_id')) : ?>
                                #<?php echo $this->mdl_products->form_value('product_id'); ?>&nbsp;
                                <?php echo $this->mdl_products->form_value('product_name'); ?>
                            <?php else : ?>
                                <?php echo lang('new_product'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group form-group--float select">
                                        <label class="control-label"><?php echo lang('family'); ?></label>
                                        <select name="family_id" id="family_id" class="form-control select2">
                                            <option value="0"><?php echo lang('select_family'); ?></option>
                                            <?php foreach ($families as $family) { ?>
                                                <option value="<?php echo $family->family_id; ?>"
                                                        <?php if ($this->mdl_products->form_value('family_id') == $family->family_id) { ?>selected="selected"<?php } ?>><?php echo $family->family_name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group form-group--float">
                                        <input type="text" name="product_name" id="product_name" class="form-control"
                                               value="<?php echo $this->mdl_products->form_value('product_name'); ?>">
                                        <label class="control-label"><?php echo lang('product_name'); ?></label>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group form-group--float">
                                        <input type="text" name="product_sku" id="product_sku" class="form-control"
                                               value="<?php echo $this->mdl_products->form_value('product_sku'); ?>">
                                        <label class="control-label"><?php echo lang('product_sku'); ?></label>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group form-group--float">
                                        <input type="text" name="product_price" id="product_price" class="form-control"
                                               value="<?php echo $this->mdl_products->form_value('product_price'); ?>">
                                        <label class="control-label"><?php echo lang('product_price'); ?></label>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group form-group--float">
                                        <label class="control-label"><?php echo lang('tax_rate'); ?></label>
                                        <select name="tax_rate_id" id="tax_rate_id" class="form-control">
                                            <option value="0"><?php echo lang('none'); ?></option>
                                            <?php foreach ($tax_rates as $tax_rate) { ?>
                                                <option value="<?php echo $tax_rate->tax_rate_id; ?>"
                                                    <?php if ($this->mdl_products->form_value('tax_rate_id') == $tax_rate->tax_rate_id) { ?> selected="selected" <?php } ?>
                                                >
                                                    <?php echo $tax_rate->tax_rate_name
                                                        . ' (' . format_amount($tax_rate->tax_rate_percent) . '%)'; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group form-group--float">
                                        <label class="textarea-label"><?php echo lang('product_description'); ?></label>
                                        <textarea name="product_description" id="product_description" class="form-control"
                                                  rows="3"><?php echo $this->mdl_products->form_value('product_description'); ?></textarea>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="box-container">
                        <div class="box-heading">
                            <?= lang('extra_information'); ?>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group--float">
                                        <input type="text" name="purchase_price" id="purchase_price" class="form-control"
                                               value="<?php echo $this->mdl_products->form_value('purchase_price'); ?>">
                                        <label class="control-label"><?php echo lang('purchase_price'); ?></label>
                                        <i class="form-group__bar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>