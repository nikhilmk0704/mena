<?php
$this->pageTitle = lang('invoices');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <a class="btn <?= ($status == 'open') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('guest/invoices/status/open'); ?>"><?php echo lang('open'); ?></a>
                    <a class="btn <?= ($status == 'paid') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('guest/invoices/status/paid'); ?>"><?php echo lang('paid'); ?></a>

                    <?php echo pager(site_url('guest/invoices/status/' . $this->uri->segment(4)), 'mdl_invoices'); ?>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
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
                            <?php foreach ($invoices as $invoice) { ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>"
                                           title="<?php echo lang('view'); ?>">
                                            <?php echo $invoice->invoice_number; ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php echo date_from_mysql($invoice->invoice_date_created); ?>
                                    </td>
                                    <td>
                                        <?php echo date_from_mysql($invoice->invoice_date_due); ?>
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
                                    <td class="text-right">
                                        <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                                        <div class="dropdown-menu grid-action" x-placement="bottom-start">
                                            <a class="dropdown-item" href="<?php echo site_url('guest/invoices/view/' . $invoice->invoice_id); ?>">
                                                <i class="zmdi zmdi-search mr-2"></i> <?= lang('view'); ?></a>

                                            <a target="_blank" class="dropdown-item" href="<?php echo site_url('guest/invoices/generate_pdf/' . $invoice->invoice_id); ?>">
                                                <i class="zmdi zmdi-print mr-2"></i> <?= lang('pdf'); ?></a>

                                            <?php if ($this->mdl_settings->setting('merchant_enabled') == 1 and $invoice->invoice_balance > 0) { ?>
                                                <a class="dropdown-item text-success" href="<?php echo site_url('guest/payment_handler/make_payment/' . $invoice->invoice_url_key); ?>">
                                                    <i class="zmdi zmdi-check mr-1"></i>
                                                    <?php echo lang('pay_now'); ?>
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>