<?php
$this->pageTitle = lang('recurring_invoices');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <?php echo pager(site_url('invoices/recurring/index'), 'mdl_invoices_recurring'); ?>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
                                <th><?php echo lang('status'); ?></th>
                                <th><?php echo lang('base_invoice'); ?></th>
                                <th><?php echo lang('client'); ?></th>
                                <th><?php echo lang('start_date'); ?></th>
                                <th><?php echo lang('end_date'); ?></th>
                                <th><?php echo lang('every'); ?></th>
                                <th><?php echo lang('next_date'); ?></th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($recurring_invoices as $invoice) { ?>
                                <tr>
                                    <td>
                                        <span class="badge <?= ($invoice->recur_status == 'active') ? 'badge-success' : 'badge-dark' ?>">
                                            <?php echo lang($invoice->recur_status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo site_url('invoices/view/' . $invoice->invoice_id); ?>"
                                           title="<?php echo lang('edit'); ?>">
                                            <?php echo $invoice->invoice_number; ?>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="<?php echo site_url('clients/view/' . $invoice->client_id); ?>"
                                           title="<?php echo lang('view_client'); ?>">
                                            <?php echo $invoice->client_name; ?>
                                        </a>
                                    </td>
                                    <td><?php echo date_from_mysql($invoice->recur_start_date); ?></td>
                                    <td><?php echo date_from_mysql($invoice->recur_end_date); ?></td>
                                    <td><?php echo lang($recur_frequencies[$invoice->recur_frequency]); ?></td>
                                    <td><?php echo date_from_mysql($invoice->recur_next_date); ?></td>

                                    <td class="text-right">
                                        <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                                        <div class="dropdown-menu grid-action" x-placement="bottom-start">
                                            <a class="dropdown-item" href="<?php echo site_url('invoices/recurring/stop/' . $invoice->invoice_recurring_id); ?>">
                                                <i class="fa fa-ban fa-margin"></i> <?php echo lang('stop'); ?>
                                            </a>

                                            <a class="dropdown-item" href="<?php echo site_url('invoices/recurring/delete/' . $invoice->invoice_recurring_id); ?>"
                                               onclick="return confirm('<?php echo lang('delete_record_warning'); ?>');">
                                                <i class="fa fa-trash-o fa-margin"></i> <?php echo lang('delete'); ?>
                                            </a>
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