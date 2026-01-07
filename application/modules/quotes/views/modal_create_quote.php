<script type="text/javascript">
    $(function () {
        // Display the create quote modal
        $('#create-quote').modal('show');

        $('#create-quote').on('shown', function () {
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
                dropdownAutoWidth : !0,
                width : "100%",
                dropdownParent: $('#create-quote'),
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

            $('.datepicker').flatpickr({
                dateFormat: '<?php echo date_format_flatpicker(); ?>',
                locale: '<?php echo lang('cldr'); ?>',
            });
        });

        // Creates the quote
        $('#quote_create_confirm').on('click', function () {
            console.log('clicked');
            // Posts the data to validate and create the quote;
            // will create the new client if necessary
            $.post("<?php echo site_url('quotes/ajax/create'); ?>", {
                    client_name: $('#client_name').val(),
                    quote_date_created: $('#quote_date_created').val(),
                    quote_password: $('#quote_password').val(),
                    user_id: '<?php echo $this->session->userdata('user_id'); ?>',
                    invoice_group_id: $('#invoice_group_id').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        // The validation was successful and quote was created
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

<div class="modal fade" id="create-quote" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('create_quote'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group form-group--float select required">
                                <label for="invoice_group_id"><?php echo lang('invoice_group'); ?>: </label>
                                <select name="invoice_group_id" id="invoice_group_id"
                                        class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($invoice_groups as $invoice_group) { ?>
                                        <option value="<?php echo $invoice_group->invoice_group_id; ?>"
                                                <?php if ($this->mdl_settings->setting('default_quote_group') == $invoice_group->invoice_group_id) { ?>selected="selected"<?php } ?>><?php echo $invoice_group->invoice_group_name; ?></option>
                                    <?php } ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group--float required">
                                <label><?= lang('quote_date') ?></label>
                                <input name="quote_date_created" id="quote_date_created"
                                       class="form-control datepicker"
                                       value="<?php echo date(date_format_setting()); ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12 mt-2">
                            <div class="form-group form-group--float required">
                                <label for="client_name"><?php echo lang('client'); ?></label>
                                <input type="text" name="client_name" id="client_name" class="form-control"
                                       autofocus="autofocus"
                                    <?php if ($client_name) echo 'value="' . html_escape($client_name) . '"'; ?>>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="quote_password" id="quote_password" class="form-control"
                                       value="<?php if ($this->mdl_settings->setting('quote_pre_password') == '') {
                                           echo '';
                                       } else {
                                           echo $this->mdl_settings->setting('quote_pre_password');
                                       } ?>" style="margin: 0 auto;" autocomplete="off">
                                <label><?= lang('quote_password') ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="zmdi zmdi-mail-reply mr-2"></i> <?php echo lang('cancel'); ?>
                        </button>
                        <button class="btn btn-success ajax-loader" id="quote_create_confirm" type="button">
                            <i class="zmdi zmdi-check mr-2"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
