<script type="text/javascript">
    $(function () {
        // Display the create invoice modal
        $('#create-invoice-mena').modal('show');

        $('#create-invoice-mena').on('shown', function () {
            $("#client_name").focus();
        });

        $(document).ready(function () {
            $("#client_name").select2({
                createSearchChoice: function (term, data) {
                    if ($(data).filter(function () {
                            return this.text.localeCompare(term) === 0;
                        }).length === 0) {
                        return {id: term, text: term};
                    }
                },
                multiple: false,
                allowClear: true,
                dropdownAutoWidth : !0,
                width : "100%",
                dropdownParent: $('#create-invoice-mena'),
                data: [
                    <?php
                    $i=0;
                    foreach ($clients as $client){
                        echo "{
                        id: '".str_replace("'","\'",$client->client_name)."',
                        text: '".str_replace("'","\'",$client->client_name)."'
                        }";
                        if (($i+1) != count($clients)) echo ',';
                        $i++;
                    }
                    ?>
                ]
            });
            $("#client_name").focus();
        });

        // Creates the invoice
        $('#invoice_create_confirm').on('click', function () {
            // Posts the data to validate and create the invoice;
            // will create the new client if necessar
            $.post("<?php echo site_url('invoices/ajax/create'); ?>", {
                    client_name: $('#client_name').val(),
                    invoice_date_created: $('#invoice_date_created').val(),
                    invoice_group_id: $('#invoice_group_id').val(),
                    invoice_time_created: '<?php echo date('H:i:s') ?>',
                    invoice_password: $('#invoice_password').val(),
                    user_id: '<?php echo $this->session->userdata('user_id'); ?>',
                    payment_method: $('#payment_method_id').val(),
                    type:"Mena"
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        // The validation was successful and invoice was created
                        window.location = "<?php echo site_url('invoices/viewMena'); ?>/" + response.invoice_id;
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

<div class="modal fade" id="create-invoice-mena" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3>Create Invoice Mena</h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">

                    <input type="hidden" id="payment_method_id"
                           value="<?php echo $this->mdl_settings->setting('invoice_default_payment_method'); ?>">

                    <div class="row">
                        <div class="col-sm-6 mb-2 mt-2">
                            <div class="form-group select">
                                <label><?php echo lang('invoice_group'); ?></label>

                                <select name="invoice_group_id" id="invoice_group_id" class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($invoice_groups as $invoice_group) { ?>
                                        <option value="<?php echo $invoice_group->invoice_group_id; ?>"
                                                <?php if ($this->mdl_settings->setting('default_invoice_group') == $invoice_group->invoice_group_id) { ?>selected="selected"<?php } ?>><?php echo $invoice_group->invoice_group_name; ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-2 mt-2">
                            <div class="form-group has-feedback">
                                <label><?php echo lang('invoice_date'); ?></label>

                                <input name="invoice_date_created" id="invoice_date_created"
                                       class="form-control datepicker"
                                       value="<?php echo date(date_format_setting()); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group">
                                <label for="client_name"><?php echo lang('client'); ?></label>
                                <input type="text" name="client_name" id="client_name" class="form-control"
                                       autofocus="autofocus"
                                    <?php if ($client_name) echo 'value="' . html_escape($client_name) . '"'; ?>>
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
                        <button class="btn btn-success ajax-loader" id="invoice_create_confirm" type="button">
                            <i class="zmdi zmdi-check mr-1"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
