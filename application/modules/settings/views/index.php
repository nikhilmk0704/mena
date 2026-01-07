<?php
$this->pageTitle = lang('settings');
?>
    <form method="post" id="form-settings" enctype="multipart/form-data">
    <div class="card">
        <div class="card-header text-right"><?php $this->layout->load_view('layout/header_buttons'); ?></div>
        <div class="card-body">
                <div class="tab-container">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#settings-general" role="tab"><?php echo lang('general'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#settings-invoices" role="tab"><?php echo lang('invoices'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#settings-quotes" role="tab"><?php echo lang('quotes'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#settings-taxes" role="tab"><?php echo lang('taxes'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#settings-email" role="tab"><?php echo lang('email'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#settings-merchant" role="tab"><?php echo lang('merchant_account'); ?></a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane active fade show" id="settings-general" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_general'); ?>
                        </div>
                        <div class="tab-pane fade" id="settings-invoices" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_invoices'); ?>
                        </div>
                        <div class="tab-pane fade" id="settings-quotes" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_quotes'); ?>
                        </div>
                        <div class="tab-pane fade" id="settings-taxes" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_taxes'); ?>
                        </div>
                        <div class="tab-pane fade" id="settings-email" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_email'); ?>
                        </div>
                        <div class="tab-pane fade" id="settings-merchant" role="tabpanel">
                            <?php $this->layout->load_view('settings/partial_settings_merchant'); ?>
                        </div>
                    </div>
                </div>

        </div>
    </div>
    </form>

<script type="text/javascript">
    $().ready(function () {
        $('#btn-submit').attr('type', 'submit');

        $('#btn-cancel').on('click', function () {
            history.go(-1);
        });
        $("[name='settings[default_country]']").select2({allowClear: true});
    });
</script>