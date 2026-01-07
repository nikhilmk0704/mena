<?php
$this->pageTitle = lang('payment_form');
?>
<script type="text/javascript">
    $(function () {
        $('#invoice_id').focus();

        amounts = JSON.parse('<?php echo $amounts; ?>');
        invoice_payment_methods = JSON.parse('<?php echo $invoice_payment_methods; ?>');
        $('#invoice_id').change(function () {
            var invoice_identifier = "invoice" + $('#invoice_id').val();
            $('#payment_amount').val(amounts[invoice_identifier]);
            $('#payment_amount').focus();
            $('#payment_method_id option[value="' + invoice_payment_methods[invoice_identifier] + '"]').prop('selected', true);
            if (invoice_payment_methods[invoice_identifier] != 0) {
                $('#payment_method_id').prop('disabled', true);
            } else {
                $('#payment_method_id').prop('disabled', false);
            };
        });

    });
</script>

<form method="post" class="form-horizontal">

    <?php if ($payment_id) { ?>
        <input type="hidden" name="payment_id" value="<?php echo $payment_id; ?>">
    <?php } ?>
    <div class="row">
        <div class="col-sm-6 offset-sm-3">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <label for="invoice_id" class="control-label"><?php echo lang('invoice'); ?></label>
                                <select name="invoice_id" id="invoice_id" class="form-control select2">
                                    <?php if (!$payment_id) { ?>
                                        <option value=""><?= lang('none'); ?></option>
                                        <?php foreach ($open_invoices as $invoice) { ?>
                                            <option value="<?php echo $invoice->invoice_id; ?>"
                                                    <?php if ($this->mdl_payments->form_value('invoice_id') == $invoice->invoice_id) { ?>selected="selected"<?php } ?>><?php echo $invoice->invoice_number . ' - ' . $invoice->client_name . ' - ' . format_currency($invoice->invoice_balance); ?></option>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <option
                                                value="<?php echo $payment->invoice_id; ?>"><?php echo $payment->invoice_number . ' - ' . $payment->client_name . ' - ' . format_currency($payment->invoice_balance); ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input name="payment_date" id="payment_date"
                                       class="form-control datepicker"
                                       value="<?php echo date_from_mysql($this->mdl_payments->form_value('payment_date')); ?>">
                                <label for="payment_date" class="control-label"><?php echo lang('date'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float">
                                <input name="payment_amount" id="payment_amount"
                                       class="form-control"
                                       value="<?php echo format_amount($this->mdl_payments->form_value('payment_amount')); ?>">
                                <label for="payment_amount" class="control-label"><?php echo lang('amount'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float select">
                                <label for="payment_method_id" class="control-label"><?php echo lang('payment_method'); ?></label>
                                <select id="payment_method_id" name="payment_method_id" class="form-control"
                                    <?php echo($this->mdl_payments->form_value('payment_method_id') ? 'disabled="disabled"' : ''); ?>>

                                    <?php foreach ($payment_methods as $payment_method) { ?>
                                        <option value="<?php echo $payment_method->payment_method_id; ?>"
                                                <?php if ($this->mdl_payments->form_value('payment_method_id') == $payment_method->payment_method_id) { ?>selected="selected"<?php } ?>>
                                            <?php echo $payment_method->payment_method_name; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-2">
                            <div class="form-group form-group--float">
                                <label for="payment_note" class="textarea-label"><?php echo lang('note'); ?></label>
                                <textarea rows="3" name="payment_note"
                                          class="form-control"><?php echo $this->mdl_payments->form_value('payment_note'); ?></textarea>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <?php if($custom_fields){ ?>
                    <div class="box-container box-sm mt-5">
                        <div class="box-heading text-dark"><?= lang('custom_fields'); ?></div>
                        <div class="box-body">
                            <div class="row">
                                <?php foreach ($custom_fields as $custom_field) { ?>
                                    <div class="col-sm-6">
                                        <div class="form-group form-group--float">
                                            <input type="text" name="custom[<?php echo $custom_field->custom_field_column; ?>]"
                                                   id="<?php echo $custom_field->custom_field_column; ?>"
                                                   class="form-control"
                                                   value="<?php echo form_prep($this->mdl_payments->form_value('custom[' . $custom_field->custom_field_column . ']')); ?>">
                                            <label><?php echo $custom_field->custom_field_label; ?></label>
                                            <i class="form-group__bar"></i>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

</form>
