<script type="text/javascript">
    $(function () {
        $('#enter-payment').modal('show');

        $('#enter-payment').on('shown', function () {
            $('#payment_amount').focus();
        });

        $('#btn_modal_payment_submit').on('click', function () {
            $.post("<?php echo site_url('payments/ajax/add'); ?>", {
                    invoice_id: $('#invoice_id').val(),
                    payment_amount: $('#payment_amount').val(),
                    payment_method_id: $('#payment_method_id').val(),
                    payment_date: $('#payment_date').val(),
                    payment_note: $('#payment_note').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        // The validation was successful and payment was added
                        window.location = "<?php echo $_SERVER['HTTP_REFERER']; ?>";
                    }
                    else {
                        // The validation was not successful
                        $('.control-group').removeClass('has-error');
                        for (var key in response.validation_errors) {
                            $('#' + key).parent().parent().addClass('has-error');

                        }
                    }
                });
        });
    });
</script>

<div class="modal fade" id="enter-payment" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3><?php echo lang('enter_payment'); ?></h3>
                <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
            </div>

            <div class="modal-body">
                <form>
                    <input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo $invoice_id; ?>">

                    <div class="row">
                        <div class="col-sm-6 mt-2">
                            <div class="form-group">
                                <label for="payment_amount"><?php echo lang('amount'); ?></label>

                                <input type="text" name="payment_amount" id="payment_amount" class="form-control"
                                       value="<?php echo (isset($invoice_balance) ? format_amount($invoice_balance):''); ?>">

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="form-group has-feedback">
                                <label class="payment_date"><?php echo lang('payment_date'); ?></label>
                                <input name="payment_date" id="payment_date"
                                       class="form-control datepicker"
                                       value="<?php echo date(date_format_setting()); ?>">

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group select">
                                <label for="payment_method_id"><?php echo lang('payment_method'); ?></label>
                                <select name="payment_method_id" id="payment_method_id" class="form-control"
                                    <?php echo(!empty($invoice_payment_method) ? 'disabled="disabled"' : ''); ?>>
                                    <option value=""></option>
                                    <?php foreach ($payment_methods as $payment_method) { ?>
                                        <option value="<?php echo $payment_method->payment_method_id; ?>"
                                            <?php if (isset($invoice_payment_method)
                                                && $invoice_payment_method == $payment_method->payment_method_id) {
                                                echo 'selected="selected"';
                                            }?>>
                                            <?php echo $payment_method->payment_method_name; ?>
                                        </option>
                                    <?php } ?>
                                </select>

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group">
                                <label class="bottom-3_5" for="payment_note"><?php echo lang('note'); ?></label>
                                <textarea name="payment_note" id="payment_note" class="form-control"></textarea>

                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <div class="btn-group">
                    <button class="btn btn-danger" type="button" data-dismiss="modal">
                        <i class="zmdi zmdi-mail-reply mr-1"></i>
                        <?php echo lang('cancel'); ?>
                    </button>
                    <button class="btn btn-success" id="btn_modal_payment_submit" type="button">
                        <i class="zmdi zmdi-check mr-1"></i>
                        <?php echo lang('submit'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
