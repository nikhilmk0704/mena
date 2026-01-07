<?php
$this->pageTitle = lang('email_invoice');
?>
<form method="post" class="form-horizontal" action="<?php echo site_url('mailer/send_invoice/' . $invoice->invoice_id) ?>">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-right">
                    <button class="btn btn-sm btn-primary ajax-loader" name="btn_send" value="1">
                        <i class="zmdi zmdi-mail-send mr-1"></i>
                        <?php echo lang('send'); ?>
                    </button>
                    <button class="btn btn-sm btn-danger ml-2" name="btn_cancel" value="1">
                        <i class="zmdi zmdi-mail-reply mr-1"></i>
                        <?php echo lang('cancel'); ?>
                    </button>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group form-group--float select required">
                                <label for="email_template" class="control-label"><?php echo lang('email_template'); ?>: </label>
                                <select name="email_template" id="email_template" class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($email_templates as $email_template): ?>
                                        <option value="<?php echo $email_template->email_template_id; ?>"
                                                <?php if ($selected_email_template == $email_template->email_template_id) { ?>selected="selected"<?php } ?>><?php echo $email_template->email_template_title; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group form-group--float select required">
                                <label for="pdf_template" class="control-label"><?php echo lang('pdf_template'); ?>: </label>
                                <select name="pdf_template" id="pdf_template" class="form-control">
                                    <option value=""></option>
                                    <?php foreach ($pdf_templates as $pdf_template): ?>
                                        <option value="<?php echo $pdf_template; ?>"
                                                <?php if ($selected_pdf_template == $pdf_template):
                                                ?>selected="selected"<?php endif; ?>>
                                            <?php echo $pdf_template; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group form-group--float required">
                                <input type="text" name="from_name" id="from_name" class="form-control"
                                       value="<?php echo $invoice->user_name; ?>">
                                <label for="from_name" class="control-label"><?php echo lang('from_name'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group form-group--float required">
                                <input type="text" name="from_email" id="from_email" class="form-control"
                                       value="<?php echo $invoice->user_email; ?>">
                                <label for="from_email" class="control-label"><?php echo lang('from_email'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group form-group--float required">
                                <input type="text" name="to_email" id="to_email" class="form-control"
                                       value="<?php echo $invoice->client_email; ?>">
                                <label for="to_email" class="control-label"><?php echo lang('to_email'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group form-group--float">
                                <input type="text" name="cc" id="cc" class="form-control" value="">
                                <label for="cc" class="control-label"><?php echo lang('cc'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group form-group--float">
                                <input type="text" name="bcc" id="bcc" class="form-control" value="">
                                <label for="bcc" class="control-label"><?php echo lang('bcc'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float required">
                                <input type="text" name="subject" id="subject" class="form-control" value="<?php echo lang('invoice') . ' #' . $invoice->invoice_number; ?>">
                                <label for="subject" class="control-label"><?php echo lang('subject'); ?>: </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-12">
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Paragraph" class="html-tag btn btn-light" data-tag-type="text-paragraph"><i class="zmdi zmdi-long-arrow-return"></i></span>
                                <span data-toggle="tooltip" title="Bold" class="html-tag btn btn-light" data-tag-type="text-bold"><i class="zmdi zmdi-format-bold"></i></span>
                                <span data-toggle="tooltip" title="Italic" class="html-tag btn btn-light" data-tag-type="text-italic"><i class="zmdi zmdi-format-italic"></i></span>
                            </div>
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Heading 1" class="html-tag btn btn-light" data-tag-type="text-h1">H1</span>
                                <span data-toggle="tooltip" title="Heading 2" class="html-tag btn btn-light" data-tag-type="text-h2">H2</span>
                                <span data-toggle="tooltip" title="Heading 3" class="html-tag btn btn-light" data-tag-type="text-h3">H3</span>
                                <span data-toggle="tooltip" title="Heading 4" class="html-tag btn btn-light" data-tag-type="text-h4">H4</span>
                            </div>
                            <div class="html-tags btn-group btn-group-sm">
                                <span data-toggle="tooltip" title="Code" class="html-tag btn btn-light" data-tag-type="text-code"><i class="zmdi zmdi-code"></i></span>
                                <span data-toggle="tooltip" title="Horizontal Line" class="html-tag btn btn-light" data-tag-type="text-hr"><i class="zmdi zmdi-format-subject"></i></span>
                                <span data-toggle="tooltip" title="CSS" class="html-tag btn btn-light" data-tag-type="text-css">CSS</span>
                            </div>

                            <textarea name="body" id="body" style="height: 200px;"
                                      class="email-template-body form-control taggable border p-3"><?php echo $this->mdl_email_templates->form_value('email_template_body'); ?></textarea>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pl-3 pr-3 pt-2 pb-2">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h4 class="m-0"><?php echo lang('preview'); ?></h4>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <span id="email-template-preview-reload" class="pull-right cursor-pointer" data-toggle="tooltip" title="Refresh">
                                                <i class="zmdi zmdi-hc-2x zmdi-refresh"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pl-2 pr-2 pt-3 pb-1 email-preview">
                                    <iframe id="email-template-preview"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-sm-2">
                            <div class="form-group form-group--float">
                                Attachments:
                                <!-- The fileinput-button span is used to style the file input field as button -->
                                <span class="btn btn-success fileinput-button">
                                    <i class="zmdi zmdi-plus"></i>
                                    <span><?php echo lang('add_files'); ?></span>
                                </span>
                            </div>
                        </div>

                        <div class="col-sm-10">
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
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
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
            $.getJSON("<?php echo site_url('upload/upload_file/' . $invoice->client_id. '/'. $invoice->invoice_url_key) ?>", function (data) {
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

    $(function () {
        var template_fields = ["body", "subject", "from_name", "from_email", "cc", "bcc", "pdf_template"];

        $('#email_template').change(function () {
            var email_template_id = $(this).val();

            if (email_template_id == '') return;

            $.post("<?php echo site_url('email_templates/ajax/get_content'); ?>", {
                email_template_id: email_template_id
            }, function (data) {
                inject_email_template(template_fields, JSON.parse(data));
            });
        });

        var selected_email_template = '<?php echo $email_template ?>';
        inject_email_template(template_fields, selected_email_template);
    });
</script>