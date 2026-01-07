<div class="invoice position-relative">
    <div class="bg-light p-3 position-absolute" style="top: 0px; left: 0px; width: 100%;">
        <div class="row">
            <div class="col-sm-6">
                <h1># <?php echo $quote->quote_number; ?></h1>
            </div>
            <div class="col-sm-6">
                <div class="text-right">
                    <div class="btn-group">
                        <div class="options btn-group pull-left">
                            <a class="btn btn-dark dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                                <i class="zmdi zmdi-settings mr-1"></i> <?php echo lang('options'); ?>
                            </a>
                            <ul class="dropdown-menu grid-action" x-placement="bottom-start">
                                <li>
                                    <a href="#add-quote-tax" data-toggle="modal" class="dropdown-item">
                                        <i class="zmdi zmdi-plus-circle mr-1"></i>
                                        <?php echo lang('add_quote_tax'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_generate_pdf"
                                       data-quote-id="<?php echo $quote_id; ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-print mr-1"></i>
                                        <?php echo lang('download_pdf'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url('mailer/quote/' . $quote->quote_id); ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-mail-send mr-1"></i>
                                        <?php echo lang('send_email'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_quote_to_invoice"
                                       data-quote-id="<?php echo $quote_id; ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-refresh mr-1"></i>
                                        <?php echo lang('quote_to_invoice'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="btn_copy_quote"
                                       data-quote-id="<?php echo $quote_id; ?>" class="dropdown-item">
                                        <i class="zmdi zmdi-copy mr-1"></i>
                                        <?php echo lang('copy_quote'); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="#delete-quote" data-toggle="modal" class="dropdown-item text-danger">
                                        <i class="zmdi zmdi-delete mr-1"></i> <?php echo lang('delete'); ?>
                                    </a>
                                </li>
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

                        <a href="#" class="btn btn-success ajax-loader ml-2" id="btn_save_quote">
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
                        <a href="<?php echo site_url('clients/view/' . $quote->client_id); ?>"><?php echo $quote->client_name; ?></a>
                        <?php if ($quote->quote_status_id == 1) { ?>
                            <span id="quote_change_client" class="zmdi zmdi-open-in-new cursor-pointer"
                                  data-toggle="tooltip" data-placement="bottom"
                                  title="<?php echo lang('change_client'); ?>"></span>
                        <?php } ?>
                    </h4>

                    <address>
                        <?php echo ($quote->client_address_1) ? $quote->client_address_1 . '<br>' : ''; ?>
                        <?php echo ($quote->client_address_2) ? $quote->client_address_2 . '<br>' : ''; ?>
                        <?php echo ($quote->client_city) ? $quote->client_city : ''; ?>
                        <?php echo ($quote->client_state) ? $quote->client_state : ''; ?>
                        <?php echo ($quote->client_zip) ? $quote->client_zip : ''; ?>
                        <?php echo ($quote->client_country) ? '<br>' . $quote->client_country : ''; ?>
                    </address>

                    <?php if ($quote->client_phone) { ?>
                        <span><strong><?php echo lang('phone'); ?>
                                :</strong> <?php echo $quote->client_phone; ?></span><br>
                    <?php } ?>
                    <?php if ($quote->client_fax) { ?>
                        <span><strong><?php echo lang('fax'); ?>
                                :</strong> <?php echo $quote->client_fax; ?></span><br />
                    <?php } ?>
                    <?php if ($quote->client_mobile) { ?>
                        <span><strong><?php echo lang('mobile'); ?>
                                :</strong> <?php echo $quote->client_mobile; ?></span><br />
                    <?php } ?>
                    <?php if ($quote->client_email) { ?>
                        <span><strong><?php echo lang('email'); ?>
                                :</strong> <?php echo $quote->client_email; ?></span><br />
                    <?php } ?>
                </div>

                <div class="col-sm-6 border-left">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" id="quote_number" class="form-control"
                                           value="<?php echo $quote->quote_number; ?>">
                                    <label><?php echo lang('quote'); ?> #</label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float select mt-3">
                                    <label><?php echo lang('status'); ?> #</label>
                                    <select name="quote_status_id" id="quote_status_id"
                                            class="form-control input-sm">
                                        <?php foreach ($quote_statuses as $key => $status) { ?>
                                            <option value="<?php echo $key; ?>"
                                                    <?php if ($key == $quote->quote_status_id) { ?>selected="selected"<?php } ?>>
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
                                    <input type="text" name="quote_date_created" id="quote_date_created" class="form-control datepicker"
                                           value="<?php echo date_from_mysql($quote->quote_date_created); ?>">
                                    <label><?php echo lang('date'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" name="quote_password" id="quote_password" class="form-control"
                                           value="<?php echo $quote->quote_password; ?>">
                                    <label><?php echo lang('quote_password'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <div class="form-group form-group--float mt-3">
                                    <input type="text" name="quote_date_expires" id="quote_date_expires" class="form-control datepicker"
                                           value="<?php echo date_from_mysql($quote->quote_date_expires); ?>">
                                    <label><?php echo lang('expires'); ?></label>
                                    <i class="form-group__bar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $this->layout->load_view('quotes/partial_item_table'); ?>

    <hr />

    <div class="row">
        <div class="col-xs-12 col-sm-4 pt-4">
            <div class="form-group">
                <label style="top: -1.5rem;"><?php echo lang('notes'); ?></label>
                <textarea name="notes" id="notes" rows="3"
                          class="form-control border border-radius p-2" style="font-size: 0.9rem;"><?php echo $quote->notes; ?></textarea>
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
                           value="<?php echo form_prep($this->mdl_quotes->form_value('custom[' . $custom_field->custom_field_column . ']')); ?>">
                    <i class="form-group__bar"></i>
                </div>
            </div>
        <?php } ?>
        </div>
    <?php } ?>

    <?php if ($quote->quote_status_id != 1) { ?>
        <hr />
        <p>
            <strong class="font-weight-bolder"><?php echo lang('guest_url'); ?>:</strong>
            <a href="<?= site_url('guest/view/quote/' . $quote->quote_url_key); ?>" target="_blank">
                <?= site_url('guest/view/quote/' . $quote->quote_url_key); ?>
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
        });

        $('#quote_change_client').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('quotes/ajax/modal_change_client'); ?>", {
                quote_id: <?php echo $quote_id; ?>,
                client_name: "<?php echo $this->db->escape_str($quote->client_name); ?>"
            });
        });


        <?php if (!$items) { ?>
        $('#new_row').clone().appendTo('#item_table').removeAttr('id').addClass('item').show();
        <?php } ?>

        $('#btn_save_quote').on('click', function () {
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
            $.post("<?php echo site_url('quotes/ajax/save'); ?>", {
                    quote_id: <?php echo $quote_id; ?>,
                    quote_number: $('#quote_number').val(),
                    quote_date_created: $('#quote_date_created').val(),
                    quote_date_expires: $('#quote_date_expires').val(),
                    quote_status_id: $('#quote_status_id').val(),
                    quote_password: $('#quote_password').val(),
                    items: JSON.stringify(items),
                    quote_discount_amount: $('#quote_discount_amount').val(),
                    quote_discount_percent: $('#quote_discount_percent').val(),
                    notes: $('#notes').val(),
                    custom: $('input[name^=custom]').serializeArray()
                },
                function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        window.location = "<?php echo site_url('quotes/view'); ?>/" + <?php echo $quote_id; ?>;
                    }
                    else {
                        $('.control-group').removeClass('error');
                        for (var key in response.validation_errors) {
                            $('#' + key).parent().parent().addClass('error');
                        }
                    }
                });
        });

        $('#btn_generate_pdf').on('click', function () {
            window.open('<?php echo site_url('quotes/generate_pdf/' . $quote_id); ?>', '_blank');
        });

        $(document).ready(function () {
            if ($('#quote_discount_percent').val().length > 0) {
                $('#quote_discount_amount').prop('disabled', true);
            }
            if ($('#quote_discount_amount').val().length > 0) {
                $('#quote_discount_percent').prop('disabled', true);
            }
        });

        $('#quote_discount_amount').on('keyup', function () {
            if (this.value.length > 0) {
                $('#quote_discount_percent').prop('disabled', true);
            } else {
                $('#quote_discount_percent').prop('disabled', false);
            }
        });
        $('#quote_discount_percent').on('keyup', function () {
            if (this.value.length > 0) {
                $('#quote_discount_amount').prop('disabled', true);
            } else {
                $('#quote_discount_amount').prop('disabled', false);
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
        url: "<?php echo site_url('upload/upload_file/' . $quote->client_id. '/'.$quote->quote_url_key) ?>", // Set the url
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
            $.getJSON("<?php echo site_url('upload/upload_file/' . $quote->client_id. '/'.$quote->quote_url_key) ?>", function (data) {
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
            url: "<?php echo site_url('upload/delete_file/'.$quote->quote_url_key) ?>",
            type: "POST",
            data: {'name': file.name}
        });
    });
</script>

<?php echo $modal_delete_quote; ?>
<?php echo $modal_add_quote_tax; ?>