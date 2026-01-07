<script type="text/javascript">
    $(function () {
        $('#quote_tax_submit').on('click', function () {
            $.post("<?php echo site_url('quotes/ajax/save_quote_tax_rate'); ?>", {
                    quote_id: <?php echo $quote_id; ?>,
                    tax_rate_id: $('#tax_rate_id').val(),
                    include_item_tax: $('#include_item_tax').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == 1) {
                        window.location = "<?php echo site_url('quotes/view'); ?>/" + <?php echo $quote_id; ?>;
                    }
                });
        });
    });
</script>

<div class="modal fade" id="add-quote-tax" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('add_quote_tax'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 mt-2">
                            <div class="form-group select">
                                <label for="tax_rate_id"><?php echo lang('tax_rate'); ?></label>
                                <select name="tax_rate_id" id="tax_rate_id" class="form-control">
                                    <option value="0"><?php echo lang('none'); ?></option>
                                    <?php foreach ($tax_rates as $tax_rate) { ?>
                                        <option
                                                value="<?php echo $tax_rate->tax_rate_id; ?>"><?php echo $tax_rate->tax_rate_percent . '% - ' . $tax_rate->tax_rate_name; ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group select">
                                <label for="include_item_tax"><?php echo lang('tax_rate_placement'); ?></label>

                                <select name="include_item_tax" id="include_item_tax" class="form-control">
                                    <option value="0">
                                        <?php echo lang('apply_before_item_tax'); ?>
                                    </option>
                                    <option value="1">
                                        <?php echo lang('apply_after_item_tax'); ?>
                                    </option>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="zmdi zmdi-mail-reply mr-1"></i> <?php echo lang('cancel'); ?>
                        </button>
                        <button class="btn btn-success" id="quote_tax_submit" type="button">
                            <i class="zmdi zmdi-check mr-1"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>