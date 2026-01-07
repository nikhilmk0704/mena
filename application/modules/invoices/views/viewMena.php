<div class="invoice position-relative">
    <div class="bg-light p-3 position-absolute" style="top: 0px; left: 0px; width: 100%;">
        <div class="row">
            <div class="col-sm-6">
                <h1># <?php echo $invoice->invoice_number; ?></h1>
            </div>
            <div class="col-sm-6">
                <div class="text-right">
                    <div class="btn-group">
                        <div class="options btn-group pull-left">
                            <a class="btn btn-dark dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                                <i class="zmdi zmdi-settings mr-1"></i> <?php echo lang('options'); ?>
                            </a>
                            <ul class="dropdown-menu grid-action" x-placement="bottom-start">
                                <?php if ($invoice->is_read_only != 1) { ?>
                                <li>
                                    <a href="#add-invoice-tax" data-toggle="modal" class="dropdown-item">
                                        <i class="zmdi zmdi-plus-circle mr-1"></i>
                                        <?php echo lang('add_invoice_tax'); ?>
                                    </a>
                                </li>
                                <?php } ?>
                                <li>
                                    <a href="#" id="btn_create_credit" class="dropdown-item" data-invoice-id="<?php echo $invoice_id; ?>">
                                        <i class="zmdi zmdi-minus-circle mr-1"></i> <?php echo lang('create_credit_invoice'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item invoice-add-payment"
                                       data-invoice-id="<?php echo $invoice_id; ?>"
                                       data-invoice-balance="<?php echo $invoice->invoice_balance; ?>"
                                       data-invoice-payment-method="<?php echo $invoice->payment_method; ?>">
                                        <i class="zmdi zmdi-card mr-1"></i>
                                        <?php echo lang('enter_payment'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_generate_pdf"
                                       data-invoice-id="<?php echo $invoice_id; ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-print mr-1"></i>
                                        <?php echo lang('download_pdf'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url('mailer/invoice/' . $invoice->invoice_id); ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-mail-send mr-1"></i>
                                        <?php echo lang('send_email'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_create_recurring" class="dropdown-item"
                                       data-invoice-id="<?php echo $invoice_id; ?>">
                                        <i class="zmdi zmdi-repeat mr-1"></i>
                                        <?php echo lang('create_recurring'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_copy_invoice"
                                       data-invoice-id="<?php echo $invoice_id; ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-copy mr-1"></i>
                                        <?php echo lang('copy_invoice'); ?>
                                    </a>
                                </li>
                                <?php if ($invoice->invoice_status_id == 1 || ($this->config->item('enable_invoice_deletion') === TRUE && $invoice->is_read_only != 1)) { ?>
                                <li>
                                    <li>
                                        <a href="#delete-invoice" class="dropdown-item text-danger" data-toggle="modal">
                                            <i class="zmdi zmdi-delete mr-1"></i>
                                            <?php echo lang('delete'); ?>
                                        </a>
                                    </li>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>

                        <a href="#" class="btn_add_row btn btn-secondary ml-2">
                            <i class="zmdi zmdi-plus-circle mr-1"></i>
                            <?php echo lang('add_new_row'); ?>
                        </a>
                        <a href="#" class="btn_add_product btn btn-secondary ml-2">
                            <i class="zmdi zmdi-widgets mr-1"></i>
                            <?php echo lang('add_product'); ?>
                        </a>

                        <a href="#" class="btn btn-success ajax-loader ml-2" id="btn_save_invoice">
                            <i class="zmdi zmdi-check mr-1"></i>
                            <?php echo lang('save'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="invoice__header mt-4 text-left p-0 pt-3"></div>

    <div class="row invoice__address">
        <div class="col-12">
            <div class="row">
                <div class="col-sm-6">
                    <h4>
                        <a href="<?php echo site_url('clients/view/' . $invoice->client_id); ?>"><?php echo $invoice->client_name; ?></a>
                        <?php if ($invoice->invoice_status_id == 1) { ?>
                            <span id="invoice_change_client" class="zmdi zmdi-open-in-new cursor-pointer"
                                  data-toggle="tooltip" data-placement="bottom"
                                  title="<?php echo lang('change_client'); ?>"></span>
                        <?php } ?>
                    </h4>

                    <address>
                        <?php echo ($invoice->client_address_1) ? $invoice->client_address_1 . '<br>' : ''; ?>
                        <?php echo ($invoice->client_address_2) ? $invoice->client_address_2 . '<br>' : ''; ?>
                        <?php echo ($invoice->client_city) ? $invoice->client_city : ''; ?>
                        <?php echo ($invoice->client_state) ? $invoice->client_state : ''; ?>
                        <?php echo ($invoice->client_zip) ? $invoice->client_zip : ''; ?>
                        <?php echo ($invoice->client_country) ? '<br>' . $invoice->client_country : ''; ?>
                    </address>

                    <?php if ($invoice->client_phone) { ?>
                        <span><strong><?php echo lang('phone'); ?>
                                :</strong> <?php echo $invoice->client_phone; ?></span><br>
                    <?php } ?>
                    <?php if ($invoice->client_fax) { ?>
                        <span><strong><?php echo lang('fax'); ?>
                                :</strong> <?php echo $invoice->client_fax; ?></span><br />
                    <?php } ?>
                    <?php if ($invoice->client_mobile) { ?>
                        <span><strong><?php echo lang('mobile'); ?>
                                :</strong> <?php echo $invoice->client_mobile; ?></span><br />
                    <?php } ?>
                    <?php if ($invoice->client_email) { ?>
                        <span><strong><?php echo lang('email'); ?>
                                :</strong> <?php echo $invoice->client_email; ?></span><br />
                    <?php } ?>
                </div>

                <div class="col-sm-6 border-left">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" id="invoice_number" class="form-control"
                                           value="<?php echo $invoice->invoice_number; ?>">
                                    <label><?php echo lang('invoice'); ?> #</label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float select mt-3">
                                    <label><?php echo lang('status'); ?> #</label>
                                    <select name="invoice_status_id" id="invoice_status_id"
                                            class="form-control input-sm">
                                        <?php foreach ($invoice_statuses as $key => $status) { ?>
                                            <option value="<?php echo $key; ?>"
                                                    <?php if ($key == $invoice->invoice_status_id) { ?>selected="selected"<?php } ?>>
                                                <?php echo $status['label']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" name="invoice_date_created" id="invoice_date_created" class="form-control datepicker"
                                           value="<?php echo date_from_mysql($invoice->invoice_date_created); ?>">
                                    <label><?php echo lang('date'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3 select">
                                    <label><?php echo lang('payment_method'); ?></label>
                                    <select name="payment_method" id="payment_method" class="form-control"
                                        <?php if ($invoice->is_read_only == 1 && $invoice->invoice_status_id == 4) {
                                            echo 'disabled="disabled"';
                                        } ?>>
                                        <option value=""><?php echo lang('select_payment_method'); ?></option>
                                        <?php foreach ($payment_methods as $payment_method) { ?>
                                            <option <?php if ($invoice->payment_method == $payment_method->payment_method_id) echo "selected" ?>
                                                    value="<?php echo $payment_method->payment_method_id; ?>">
                                                <?php echo $payment_method->payment_method_name; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" name="invoice_date_due" id="invoice_date_due" class="form-control datepicker"
                                           value="<?php echo date_from_mysql($invoice->invoice_date_due); ?>"
                                        <?php if ($invoice->is_read_only == 1) {
                                            echo 'disabled="disabled"';
                                        } ?>>
                                    <label><?php echo lang('due_date'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" name="invoice_password" id="invoice_password" class="form-control"
                                           value="<?php echo $invoice->invoice_password; ?>">
                                    <label><?php echo lang('invoice_password'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $this->layout->load_view('invoices/partial_item_table_mena'); ?>

    <hr />

    <div class="row">
        <div class="col-xs-12 col-sm-4 pt-4">
            <div class="form-group">
                <label style="top: -1.5rem;"><?php echo lang('notes'); ?></label>
                <textarea name="notes" id="notes" rows="3"
                          class="form-control border border-radius p-2" style="font-size: 0.9rem;"><?php echo $invoice->notes; ?></textarea>
            </div>
        </div>

        <div class="col-xs-12 col-sm-8">
            <div class="form-group">
                <label style="position: unset"><?php echo lang('attachments'); ?></label>
                <br />

                <!-- The fileinput-button span is used to style the file input field as button -->
                <span class="btn btn-light fileinput-button">
                    <i class="zmdi zmdi-plus-circle mr-1"></i>
                    <span><?php echo lang('add_files'); ?></span>
                </span>
            </div>

            <!-- dropzone -->
            <div id="actions" class="mt-3">
                <div class="col-lg-7"></div>
                <div class="col-lg-5">
                    <!-- The global file processing state -->
                    <span class="fileupload-process">
                        <div id="total-progress" class="progress progress-striped active" role="progressbar"
                             aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                            <div class="progress-bar progress-bar-success" style="width:0%;"
                                 data-dz-uploadprogress></div>
                        </div>
                    </span>
                </div>

                <div class="table table-striped" class="files" id="previews">
                    <div id="template" class="row file-row">
                        <!-- This is used as the file preview template -->
                        <div class="col-sm-2 text-center">
                            <span class="preview"><img class="widget-profile__img" data-dz-thumbnail/></span>
                        </div>
                        <div class="col-sm-6">
                            <p class="name" data-dz-name></p>
                            <strong class="error text-danger" data-dz-errormessage></strong>
                        </div>
                        <div class="col-sm-2">
                            <p class="size" data-dz-size></p>

                            <div class="progress progress-striped active" role="progressbar" aria-valuemin="0"
                                 aria-valuemax="100" aria-valuenow="0">
                                <div class="progress-bar progress-bar-success" style="..."
                                     data-dz-uploadprogress></div>
                            </div>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button data-dz-remove class="btn btn-danger btn-sm">
                                <i class="zmdi zmdi-delete mr-1"></i>
                                <span><?php echo lang('delete'); ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- stop dropzone -->
        </div>
    </div>

    <?php if ($custom_fields){ ?>
        <hr />
        <h5 class="no-margin"><?php echo lang('custom_fields'); ?></h5>

        <div class="row mt-5">
            <?php foreach ($custom_fields as $custom_field) { ?>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label><?php echo $custom_field->custom_field_label; ?></label>
                        <input type="text" class="form-control"
                               name="custom[<?php echo $custom_field->custom_field_column; ?>]"
                               id="<?php echo $custom_field->custom_field_column; ?>"
                               value="<?php echo form_prep($this->mdl_invoices->form_value('custom[' . $custom_field->custom_field_column . ']')); ?>">
                        <i class="form-group__bar"></i>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($invoice->invoice_status_id != 1) { ?>
        <hr />
        <p>
            <strong class="font-weight-bolder"><?php echo lang('guest_url'); ?>:</strong>
            <a href="<?= site_url('guest/view/invoice/' . $invoice->invoice_url_key); ?>" target="_blank">
                <?= site_url('guest/view/invoice/' . $invoice->invoice_url_key); ?>
            </a>
            <i class="zmdi zmdi-open-in-new ml-2"></i>
        </p>
    <?php } ?>
</div>

<script type="text/javascript">
    $(function () {
        $('.btn_add_product').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('products/ajax/modal_product_lookups'); ?>/" + Math.floor(Math.random() * 1000));
        });

        $('.btn_add_row').on('click', function () {
            $('#new_row').clone().appendTo('#item_table').removeAttr('id').addClass('item').show();
            scrollTo('#item_table tr:last');
        });

        $('#invoice_change_client').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_change_client'); ?>", {
                invoice_id: <?php echo $invoice_id; ?>,
                client_name: "<?php echo $this->db->escape_str($invoice->client_name); ?>"
            });
        });


        <?php if (!$items) { ?>
        $('#new_row').clone().appendTo('#item_table').removeAttr('id').addClass('item').show();
        <?php } ?>

        $('#btn_create_recurring').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_create_recurring'); ?>", {invoice_id: <?php echo $invoice_id; ?>});
        });

        $('#btn_save_invoice').on('click', function () {
            var items = [];
            var item_order = 1;
            
            $('table tbody.item').each(function () {
                var row = {};
                $(this).find('input,select,textarea').each(function () {
                    if ($(this).is(':checkbox')) {
                        row[$(this).attr('name')] = $(this).is(':checked');
                    } else {
                        row[$(this).attr('name')] = $(this).val();
                    }
                });
                
                row['item_order'] = item_order;
                item_order++;
                items.push(row);
            });
            var taxRate = 18;
            var totalPrice = 0;
            $.each(items, function( key, value ) {
                if(value.item_name != 'Labour'){
                    totalPrice += value.item_price * value.item_quantity
                }
                
            });
            items = items.filter((item) => item.item_name != 'Labour');
            console.log(items)
            //total price with tax 
            var totalPriceWithTax =  totalPrice + (totalPrice*taxRate/100);
            var totalBillAmount = $("#total_amount_manual").val();
            labourAmountWithTax = totalBillAmount - totalPriceWithTax;
            labourAmountWithoutTax = labourAmountWithTax*100/(100+taxRate);
            //Loop Items Array to 
            //Labour Item.....
            var rowLabour = {};
            rowLabour['invoice_id'] = <?php echo $invoice_id; ?>;
            rowLabour['item_description'] = 'Labour';
            rowLabour['item_discount_amount'] = 0;
            rowLabour['item_name'] = 'Labour';
            rowLabour['item_order'] = item_order;
            rowLabour['item_price'] = labourAmountWithoutTax;
            rowLabour['item_quantity'] = 1;
            rowLabour['item_tax_rate_id'] = 1;
            items.push(rowLabour);
            $.post("<?php echo site_url('invoices/ajax/saveMena'); ?>", {
                    invoice_id: <?php echo $invoice_id; ?>,
                    invoice_number: $('#invoice_number').val(),
                    invoice_date_created: $('#invoice_date_created').val(),
                    invoice_date_due: $('#invoice_date_due').val(),
                    invoice_status_id: $('#invoice_status_id').val(),
                    invoice_password: $('#invoice_password').val(),
                    items: JSON.stringify(items),
                    invoice_discount_amount: $('#invoice_discount_amount').val(),
                    invoice_discount_percent: $('#invoice_discount_percent').val(),
                    invoice_terms: $('#invoice_terms').val(),
                    custom: $('input[name^=custom]').serializeArray(),
                    payment_method: $('#payment_method').val()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        window.location = "<?php echo site_url('invoices/viewMena'); ?>/" + <?php echo $invoice_id; ?>;
                    }
                    else {
                        $('#fullpage-loader').hide();
                        $('.control-group').removeClass('has-error');
                        $('div.alert[class*="alert-"]').remove();
                        var resp_errors = response.validation_errors,
                            all_resp_errors = '';
                        for (var key in resp_errors) {
                            $('#' + key).parent().addClass('has-error');
                            all_resp_errors += resp_errors[key];
                        }
                        $('#invoice_form').prepend('<div class="alert alert-danger">' + all_resp_errors + '</div>');
                    }
                });
        });

        $('#btn_generate_pdf').on('click', function () {
            window.open('<?php echo site_url('invoices/generate_pdf_mena/' . $invoice_id); ?>', '_blank');
        });

        $(document).ready(function () {
            if ($('#invoice_discount_percent').val().length > 0) {
                $('#invoice_discount_amount').prop('disabled', true);
            }
            if ($('#invoice_discount_amount').val().length > 0) {
                $('#invoice_discount_percent').prop('disabled', true);
            }
        });

        $('#invoice_discount_amount').on('keyup', function () {
            if (this.value.length > 0) {
                $('#invoice_discount_percent').prop('disabled', true);
            } else {
                $('#invoice_discount_percent').prop('disabled', false);
            }
        });
        $('#invoice_discount_percent').on('keyup', function () {
            if (this.value.length > 0) {
                $('#invoice_discount_amount').prop('disabled', true);
            } else {
                $('#invoice_discount_amount').prop('disabled', false);
            }
        });

        var fixHelper = function (e, tr) {
            var $originals = tr.children();
            var $helper = tr.clone();
            $helper.children().each(function (index) {
                $(this).width($originals.eq(index).width())
            });
            return $helper;
        };

        $("#item_table").sortable({
            helper: fixHelper,
            items: 'tbody'
        });
    });

    // Get the template HTML and remove it from the document
    var previewNode = document.querySelector("#template");
    previewNode.id = "";
    var previewTemplate = previewNode.parentNode.innerHTML;
    previewNode.parentNode.removeChild(previewNode);
    var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
        url: "<?php echo site_url('upload/upload_file/' . $invoice->client_id. '/'.$invoice->invoice_url_key) ?>", // Set the url
        thumbnailWidth: 80,
        thumbnailHeight: 80,
        parallelUploads: 20,
        uploadMultiple: false,
        previewTemplate: previewTemplate,
        autoQueue: true, // Make sure the files aren't queued until manually added
        previewsContainer: "#previews", // Define the container to display the previews
        clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.
        init: function () {
            thisDropzone = this;
            $.getJSON("<?php echo site_url('upload/upload_file/' . $invoice->client_id. '/'.$invoice->invoice_url_key) ?>", function (data) {
                $.each(data, function (index, val) {
                    var mockFile = {fullname: val.fullname, size: val.size, name: val.name};
                    thisDropzone.options.addedfile.call(thisDropzone, mockFile);
                    if (val.fullname.match(/\.(jpg|jpeg|png|gif)$/)) {
                        thisDropzone.options.thumbnail.call(thisDropzone, mockFile,
                            '<?php echo base_url(); ?>uploads/customer_files/' + val.fullname);
                    } else {
                        thisDropzone.options.thumbnail.call(thisDropzone, mockFile,
                            '<?php echo base_url(); ?>assets/default/img/favicon.png');
                    }
                    thisDropzone.emit("complete", mockFile);
                    thisDropzone.emit("success", mockFile);
                });
            });
        }
    });

    myDropzone.on("addedfile", function (file) {
        myDropzone.emit("thumbnail", file, '<?php echo base_url(); ?>assets/default/img/favicon.png');
    });

    // Update the total progress bar
    myDropzone.on("totaluploadprogress", function (progress) {
        document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
    });

    myDropzone.on("sending", function (file) {
        // Show the total progress bar when upload starts
        document.querySelector("#total-progress").style.opacity = "1";
    });

    // Hide the total progress bar when nothing's uploading anymore
    myDropzone.on("queuecomplete", function (progress) {
        document.querySelector("#total-progress").style.opacity = "0";
    });

    myDropzone.on("removedfile", function (file) {
        $.ajax({
            url: "<?php echo site_url('upload/delete_file/'.$invoice->invoice_url_key) ?>",
            type: "POST",
            data: {'name': file.name}
        });
    });
</script>

<?php echo $modal_delete_invoice; ?>
<?php echo $modal_add_invoice_tax; ?>