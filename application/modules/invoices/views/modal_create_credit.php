<script type="text/javascript">
    $(function () {
        $('#modal-create-credit-invoice').modal('show');
        $('#create-credit-confirm').on('click', function () {
            $.post("<?php echo site_url('invoices/ajax/create_credit'); ?>", {
                    invoice_id: <?php echo $invoice_id; ?>,
                    client_name: $('#client_name').val(),
                    invoice_date_created: $('#invoice_date_created').val(),
                    invoice_group_id: $('#invoice_group_id').val(),
                    invoice_time_created: '<?php echo date('H:i:s') ?>',
                    invoice_password: $('#invoice_password').val(),
                    user_id: $('#user_id').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        window.location = "<?php echo site_url('invoices/view'); ?>/" + response.invoice_id;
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

<div class="modal fade" id="modal-create-credit-invoice" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('create_credit_invoice'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">

                    <input type="hidden" name="user_id" id="user_id" class="form-control"
                           value="<?php echo $invoice->user_id; ?>">

                    <input type="hidden" name="parent_id" id="parent_id"
                           value="<?php echo $invoice->invoice_id; ?>">

                    <input type="hidden" name="client_name" id="client_name" class="hidden"
                           value="<?php echo $invoice->client_name; ?>">

                    <input type="hidden" name="invoice_date_created" id="invoice_date_created"
                           value="<?php $credit_date = date_from_mysql(date('Y-m-d', time()), TRUE);
                           echo $credit_date; ?>">

                    <select name="invoice_group_id" id="invoice_group_id" class="hidden">
                        <option value=""></option>
                        <?php foreach ($invoice_groups as $invoice_group) { ?>
                            <option value="<?php echo $invoice_group->invoice_group_id; ?>"
                                <?php if ($this->mdl_settings->setting('default_invoice_group') == $invoice_group->invoice_group_id) {
                                    echo 'selected="selected"';
                                    $credit_invoice_group = $invoice_group->invoice_group_name;
                                } ?>>
                                <?php echo $invoice_group->invoice_group_name; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <div class="row">
                        <div class="col-sm-12 mt-2">
                            <div class="form-group">
                                <label for="invoice_password"><?php echo lang('invoice_password'); ?></label>
                                <input type="text" name="invoice_password" id="invoice_password" class="form-control"
                                       value="<?php if ($this->mdl_settings->setting('invoice_pre_password') == '') {
                                           echo '';
                                       } else {
                                           echo $this->mdl_settings->setting('invoice_pre_password');
                                       } ?>" style="margin: 0 auto;" autocomplete="off">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-3">
                            <h4><?php echo lang('credit_invoice_details'); ?></h4>

                            <table class="table">
                                <tr>
                                    <th style="width: 20%;"><i class="zmdi zmdi-account mr-2"></i> <?php echo lang('client'); ?></th>
                                    <td style="width: 5px;">:</td>
                                    <td class="font-weight-bolder"><?= $invoice->client_name; ?></td>
                                </tr>
                                <tr>
                                    <th style="width: 20%;"><i class="zmdi zmdi-calendar mr-2"></i> <?php echo lang('credit_invoice_date'); ?></th>
                                    <td style="width: 5px;">:</td>
                                    <td class="font-weight-bolder"><?= $credit_date; ?></td>
                                </tr>
                                <tr>
                                    <th style="width: 20%;"><i class="zmdi zmdi-collection-text mr-2"></i> <?php echo lang('invoice_group'); ?></th>
                                    <td style="width: 5px;">:</td>
                                    <td class="font-weight-bolder"><?= $credit_invoice_group; ?></td>
                                </tr>
                            </table>

                            <div class="alert alert-danger no-margin">
                                <?php echo lang('create_credit_invoice_alert'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="zmdi zmdi-mail-reply mr-1"></i> <?php echo lang('cancel'); ?>
                        </button>
                        <button class="btn btn-success" id="create-credit-confirm" type="button">
                            <i class="zmdi zmdi-check mr-1"></i> <?php echo lang('confirm'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
