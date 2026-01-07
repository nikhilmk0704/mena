<?php
$this->pageTitle = lang('dashboard');
?>

<?php if ($overdue_invoices) { ?>
<div class="card">
    <div class="card-header bg-danger p-2 pl-3">
        <h3 class="card-title m-0 text-uppercase font-weight-bolder text-white"><?php echo lang('overdue_invoices'); ?></h3>
    </div>
    <div class="card-body p-3 pt-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped table-sm mb-0">

                <thead class="thead-dark">
                <tr class="text-uppercase">
                    <th><?php echo lang('invoice'); ?></th>
                    <th><?php echo lang('created'); ?></th>
                    <th><?php echo lang('due_date'); ?></th>
                    <th><?php echo lang('client_name'); ?></th>
                    <th><?php echo lang('amount'); ?></th>
                    <th><?php echo lang('balance'); ?></th>
                    <th></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($overdue_invoices as $invoice) { ?>
                    <tr>
                        <td>
                            <a href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>"><?php echo $invoice->invoice_number; ?></a>
                        </td>
                        <td>
                            <?php echo date_from_mysql($invoice->invoice_date_created); ?>
                        </td>
                        <td>
                            <span class="font-overdue">
                                <?php echo date_from_mysql($invoice->invoice_date_due); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $invoice->client_name; ?>
                        </td>
                        <td>
                            <?php echo format_currency($invoice->invoice_total); ?>
                        </td>
                        <td>
                            <?php echo format_currency($invoice->invoice_balance); ?>
                        </td>
                        <td class="text-right" style="width: 15%;">
                            <a href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>"
                               class="btn btn-primary btn-sm" data-toggle="tooltip" title="<?php echo lang('view'); ?>">
                                <i class="zmdi zmdi-search"></i>
                            </a>

                            <a href="<?php echo site_url('guest/invoices/generate_pdf/' . $invoice->invoice_id); ?>"
                               class="btn btn-primary btn-sm ml-2" data-toggle="tooltip" title="<?php echo lang('pdf'); ?>">
                                <i class="zmdi zmdi-print"></i>
                            </a>

                            <?php if ($this->mdl_settings->setting('merchant_enabled') == 1 and $invoice->invoice_balance > 0) { ?>
                                <a href="<?php echo site_url('guest/payment_handler/make_payment/' . $invoice->invoice_url_key); ?>"
                                   class="btn btn-sm btn-success ml-2">
                                    <i class="zmdi zmdi-check mr-1"></i>
                                    <?php echo lang('pay_now'); ?>
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </div>
</div>
<?php } ?>

<?php if ($open_quotes) { ?>
<div class="card">
    <div class="card-header p-2 pl-3">
        <h3 class="card-title m-0 text-uppercase font-weight-bolder"><?php echo lang('quotes_requiring_approval'); ?></h3>
    </div>
    <div class="card-body p-3 pt-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped table-sm mb-0">

                <thead class="thead-dark">
                <tr class="text-uppercase">
                    <th><?php echo lang('quote'); ?></th>
                    <th><?php echo lang('created'); ?></th>
                    <th><?php echo lang('due_date'); ?></th>
                    <th><?php echo lang('client_name'); ?></th>
                    <th><?php echo lang('amount'); ?></th>
                    <th></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($open_quotes as $quote) { ?>
                    <tr>
                        <td>
                            <a href="<?php echo site_url('guest/quotes/view/' . $quote->quote_id); ?>"
                               title="<?php echo lang('edit'); ?>">
                                <?php echo $quote->quote_number; ?>
                            </a>
                        </td>
                        <td>
                            <?php echo date_from_mysql($quote->quote_date_created); ?>
                        </td>
                        <td>
                            <?php echo date_from_mysql($quote->quote_date_expires); ?>
                        </td>
                        <td>
                            <?php echo $quote->client_name; ?>
                        </td>
                        <td>
                            <?php echo format_currency($quote->quote_total); ?>
                        </td>
                        <td class="text-right" style="width: 20%;">
                            <a href="<?php echo site_url('guest/quotes/view/' . $quote->quote_id); ?>"
                               class="btn btn-primary btn-sm" data-toggle="tooltip" title="<?php echo lang('view'); ?>">
                                <i class="zmdi zmdi-search"></i>
                            </a>

                            <a href="<?php echo site_url('guest/quotes/generate_pdf/' . $quote->quote_id); ?>"
                               class="btn btn-primary btn-sm ml-2" data-toggle="tooltip" title="<?php echo lang('pdf'); ?>">
                                <i class="zmdi zmdi-print"></i>
                            </a>

                            <?php if (in_array($quote->quote_status_id, array(2, 3))) { ?>
                                <a href="<?php echo site_url('guest/quotes/approve/' . $quote->quote_id); ?>"
                                   class="btn btn-sm btn-success ml-2">
                                    <i class="zmdi zmdi-check mr-1"></i>
                                    <?php echo lang('approve'); ?>
                                </a>
                                <a href="<?php echo site_url('guest/quotes/reject/' . $quote->quote_id); ?>"
                                   class="btn btn-sm btn-danger ml-2">
                                    <i class="zmdi zmdi-block mr-1"></i>
                                    <?php echo lang('reject'); ?>
                                </a>
                            <?php } elseif ($quote->quote_status_id == 4) { ?>
                                <a href="#"
                                   class="btn btn-sm btn-success ml-2 disabled">
                                    <i class="zmdi zmdi-check mr-1"></i>
                                    <?php echo lang('approved'); ?>
                                </a>
                            <?php } elseif ($quote->quote_status_id == 5) { ?>
                                <a href="#"
                                   class="btn btn-sm btn-danger ml-2 disabled">
                                    <i class="zmdi zmdi-block mr-1"></i>
                                    <?php echo lang('rejected'); ?>
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </div>
</div>
<?php } ?>

<div class="card">
    <div class="card-header p-2 pl-3">
        <h3 class="card-title m-0 text-uppercase font-weight-bolder"><?php echo lang('open_invoices'); ?></h3>
    </div>
    <div class="card-body p-3 pt-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped table-sm mb-0">

                <thead class="thead-dark">
                <tr class="text-uppercase">
                    <th><?php echo lang('invoice'); ?></th>
                    <th><?php echo lang('created'); ?></th>
                    <th><?php echo lang('due_date'); ?></th>
                    <th><?php echo lang('client_name'); ?></th>
                    <th><?php echo lang('amount'); ?></th>
                    <th><?php echo lang('balance'); ?></th>
                    <th></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($open_invoices as $invoice) { ?>
                    <tr>
                        <td>
                            <a href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>">
                                <?php echo $invoice->invoice_number; ?>
                            </a>
                        </td>
                        <td>
                            <?php echo date_from_mysql($invoice->invoice_date_created); ?>
                        </td>
                        <td>
                            <span class="<?php if ($invoice->is_overdue) { ?>font-overdue<?php } ?>">
                                <?php echo date_from_mysql($invoice->invoice_date_due); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $invoice->client_name; ?>
                        </td>
                        <td>
                            <?php echo format_currency($invoice->invoice_total); ?>
                        </td>
                        <td>
                            <?php echo format_currency($invoice->invoice_balance); ?>
                        </td>
                        <td class="text-right" style="width: 15%;">
                            <a href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>"
                               class="btn btn-primary btn-sm" data-toggle="tooltip" title="<?php echo lang('view'); ?>">
                                <i class="zmdi zmdi-search"></i>
                            </a>

                            <a href="<?php echo site_url('guest/invoices/generate_pdf/' . $invoice->invoice_id); ?>"
                               class="btn btn-primary btn-sm ml-2" data-toggle="tooltip" title="<?php echo lang('pdf'); ?>">
                                <i class="zmdi zmdi-print"></i>
                            </a>

                            <?php if ($this->mdl_settings->setting('merchant_enabled') == 1 and $invoice->invoice_balance > 0) { ?>
                                <a href="<?php echo site_url('guest/payment_handler/make_payment/' . $invoice->invoice_url_key); ?>"
                                   class="btn btn-sm btn-success ml-2">
                                    <i class="zmdi zmdi-check mr-1"></i>
                                    <?php echo lang('pay_now'); ?>
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </div>
</div>