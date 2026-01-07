<?php $this->layout->load_view('clients/jquery_client_lookup'); ?>

<script type="text/javascript">
    $(function () {
        $('#modal_copy_quote').on('shown', function () {
            $("#client_name").focus();
        });

        $().ready(function () {
            $("[name='client_name']").select2({
                createSearchChoice: function (term, data) {
                    if ($(data).filter(function () {
                        return this.text.localeCompare(term) === 0;
                    }).length === 0) {
                        return {id: term, text: term};
                    }
                },
                multiple: false,
                allowClear: true,
                dropdownAutoWidth: !0,
                width: "100%",
                dropdownParent: $('#modal_copy_quote'),
                data: [
                    <?php
                    $i = 0;
                    foreach ($clients as $client) {
                        echo "{
                        id: '" . str_replace("'", "\'", $client->client_name) . "',
                        text: '" . str_replace("'", "\'", $client->client_name) . "'
                        }";
                        if (($i + 1) != count($clients)) echo ',';
                        $i++;
                    }
                    ?>
                ]
            });
        });

        $('#modal_copy_quote').modal('show');

        // Creates the quote
        $('#copy_quote_confirm').on('click', function () {
            $.post("<?php echo site_url('quotes/ajax/copy_quote'); ?>", {
                    quote_id: <?php echo $quote_id; ?>,
                    client_name: $('#client_name').val(),
                    quote_date_created: $('#quote_date_created').val(),
                    invoice_group_id: $('#invoice_group_id').val(),
                    user_id: $('#user_id').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        window.location = "<?php echo site_url('quotes/view'); ?>/" + response.quote_id;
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

<div class="modal fade" id="modal_copy_quote" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('copy_quote'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">

                    <input type="hidden" name="user_id" id="user_id"
                           value="<?php echo $quote->user_id; ?>">

                    <div class="row">
                        <div class="col-sm-12 mt-2">
                            <div class="form-group">
                                <label for="client_name">
                                    <?php echo lang('client'); ?>
                                </label>

                                <?php /*
                                <input type="text" name="client_name" id="client_name"
                                       class="form-control" autocomplete="off" data-typeahead=""
                                       data-provide="typeahead" data-items="8" data-source=''
                                       value="<?php echo $quote->client_name; ?>">
                                */ ?>

                                <input type="text" name="client_name" id="client_name" class="form-control"
                                       autofocus="autofocus"
                                    <?php if ($quote->client_name) echo 'value="' . html_escape($quote->client_name) . '"'; ?>>


                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group has-feedback">
                                <label for="quote_date_created">
                                    <?php echo lang('quote_date'); ?>
                                </label>

                                <input name="quote_date_created" id="quote_date_created"
                                       class="form-control datepicker"
                                       value="<?php echo date_from_mysql($quote->quote_date_created, TRUE); ?>">

                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-5">
                            <div class="form-group select">
                                <label for="invoice_group_id">
                                    <?php echo lang('invoice_group'); ?>
                                </label>

                                <select name="invoice_group_id" id="invoice_group_id" class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($invoice_groups as $invoice_group) { ?>
                                        <option value="<?php echo $invoice_group->invoice_group_id; ?>"
                                                <?php if ($this->mdl_settings->setting('default_quote_group') == $invoice_group->invoice_group_id) { ?>selected="selected"<?php } ?>><?php echo $invoice_group->invoice_group_name; ?></option>
                                    <?php } ?>
                                </select>

                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="fa fa-times"></i> <?php echo lang('cancel'); ?>
                        </button>
                        <button class="btn btn-success" id="copy_quote_confirm" type="button">
                            <i class="fa fa-check"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
