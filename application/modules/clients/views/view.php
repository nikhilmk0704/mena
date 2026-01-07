<div class="content__inner content__inner--sm">
    <header class="content__title">
        <h1><?php echo $client->client_name; ?></h1>
        <small>
            <?php echo ($client->client_address_1) ? $client->client_address_1 . '<br>' : ''; ?>
            <?php echo ($client->client_address_2) ? $client->client_address_2 . '<br>' : ''; ?>
            <?php echo ($client->client_city) ? $client->client_city : ''; ?>
            <?php echo ($client->client_state) ? $client->client_state : ''; ?>
            <?php echo ($client->client_zip) ? $client->client_zip : ''; ?>
            <?php echo ($client->client_country) ? '<br>' . $client->client_country : ''; ?>
        </small>

        <div class="actions">
            <a href="<?php echo site_url('clients/form/' . $client->client_id); ?>" class="actions__item zmdi zmdi-edit" data-toggle="tooltip" title="<?php echo lang('edit'); ?>"></a>

            <div class="dropdown actions__item">
                <i data-toggle="dropdown" class="zmdi zmdi-more-vert" aria-expanded="false"></i>
                <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(30px, 26px, 0px);">
                    <a href="#" class="dropdown-item client-create-quote" data-client-name="<?php echo $client->client_name; ?>">
                        <i class="zmdi zmdi-plus-circle mr-2"></i> <?php echo lang('create_quote'); ?>
                    </a>

                    <a href="#" class="dropdown-item client-create-invoice" data-client-name="<?php echo $client->client_name; ?>">
                        <i class="zmdi zmdi-shopping-cart-add mr-2"></i> <?php echo lang('create_invoice'); ?>
                    </a>

                    <a href="<?php echo site_url('clients/delete/' . $client->client_id); ?>" class="dropdown-item bg-danger text-white" onclick="return confirm('<?php echo lang('delete_client_warning'); ?>');">
                        <i class="zmdi zmdi-delete mr-2"></i> <?php echo lang('delete'); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="row">
        <div class="col-sm-4">
            <div class="quick-stats__item bg-blue mb-3">
                <div class="quick-stats__info">
                    <h2><?php echo format_currency($client->client_invoice_total); ?></h2>
                    <small><?php echo lang('total_billed'); ?></small>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="quick-stats__item bg-green mb-3">
                <div class="quick-stats__info">
                    <h2><?php echo format_currency($client->client_invoice_paid); ?></h2>
                    <small><?php echo lang('total_paid'); ?></small>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="quick-stats__item bg-red mb-3">
                <div class="quick-stats__info">
                    <h2><?php echo format_currency($client->client_invoice_balance); ?></h2>
                    <small><?php echo lang('total_balance'); ?></small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="tab-container mb-0">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#clientDetails" role="tab"><?php echo lang('details'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#clientQuotes" role="tab"><?php echo lang('quotes'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#clientInvoices" role="tab"><?php echo lang('invoices'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#clientPayments" role="tab"><?php echo lang('payments'); ?></a>
                    </li>
                </ul>

                <div class="tab-content pb-0">
                    <div class="tab-pane active fade show" id="clientDetails" role="tabpanel">
                        <?php require_once 'sub_html/details.php'; ?>
                    </div>

                    <div class="tab-pane fade" id="clientQuotes" role="tabpanel">
                        <?php echo $quote_table; ?>
                    </div>
                    <div class="tab-pane fade" id="clientInvoices" role="tabpanel">
                        <?php echo $invoice_table; ?>
                    </div>
                    <div class="tab-pane fade" id="clientPayments" role="tabpanel">
                        <?php echo $payment_table; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $('#save_client_note').on('click', function () {
            $.post("<?php echo site_url('clients/ajax/save_client_note'); ?>",
                {
                    client_id: $('#client_id').val(),
                    client_note: $('#client_note').val()
                }, function (data) {
                    var response = JSON.parse(data);
                    if (response.success == '1') {
                        // The validation was successful
                        $('.has-error').removeClass('has-error');
                        $('#client_note').val('');

                        $('#notes_list').load("<?php echo site_url('clients/ajax/load_client_notes'); ?>",
                            {
                                client_id: <?php echo $client->client_id; ?>
                            });
                    }
                    else {
                        // The validation was not successful
                        $('.has-error').removeClass('has-error');
                        console.log(response.validation_errors);
                        for (var key in response.validation_errors) {
                            $('#' + key).parent().addClass('has-error');
                        }
                    }
                });
        });

    });
</script>

