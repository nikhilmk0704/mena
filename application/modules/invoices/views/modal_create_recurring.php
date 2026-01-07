<script type="text/javascript">
    $(function () {
        // Display the create quote modal
        $('#modal_create_recurring').modal('show');

        get_recur_start_date();

        $('#recur_frequency').change(function () {
            get_recur_start_date();
        });

        // Creates the invoice
        $('#create_recurring_confirm').on('click', function () {
            $.post("<?php echo site_url('invoices/ajax/create_recurring'); ?>", {
                    invoice_id: <?php echo $invoice_id; ?>,
                    recur_start_date: $('#recur_start_date').val(),
                    recur_end_date: $('#recur_end_date').val(),
                    recur_frequency: $('#recur_frequency').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        window.location = "<?php echo site_url('invoices/view'); ?>/<?php echo $invoice_id; ?>";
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

        function get_recur_start_date() {
            $.post("<?php echo site_url('invoices/ajax/get_recur_start_date'); ?>", {
                    invoice_date: $('#invoice_date_created').val(),
                    recur_frequency: $('#recur_frequency').val()
                },
                function (data) {
                    $('#recur_start_date').val(data);
                });
        }
    });

</script>

<div class="modal fade" id="modal_create_recurring" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('create_recurring'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <div class="col-sm-12 mt-2">
                            <div class="form-group select">
                                <label><?php echo lang('every'); ?>: </label>
                                <select name="recur_frequency" id="recur_frequency" class="form-control">
                                    <?php foreach ($recur_frequencies as $key => $lang) { ?>
                                        <option value="<?php echo $key; ?>"
                                                <?php if ($key == '1M') { ?>selected="selected"<?php } ?>><?php echo lang($lang); ?></option>
                                    <?php } ?>
                                </select>

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group">
                                <label><?php echo lang('start_date'); ?>: </label>
                                <input name="recur_start_date" id="recur_start_date"
                                       class="form-control datepicker">
                                <span class="input-group-addon">

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group">
                                <label><?php echo lang('end_date'); ?> (<?php echo lang('optional'); ?>): </label>
                                <input name="recur_end_date" id="recur_end_date"
                                       class="form-control datepicker">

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
                        <button class="btn btn-success" id="create_recurring_confirm" type="button">
                            <i class="zmdi zmdi-check mr-1"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
