<div class="table-responsive">
    <table class="table table-bordered table-condensed table-hover table-sm">

        <thead class="thead-dark">
        <tr>
            <th><?php echo lang('status'); ?></th>
            <th><?php echo lang('invoice'); ?></th>
            <th><?php echo lang('created'); ?></th>
            <th><?php echo lang('due_date'); ?></th>
            <th><?php echo lang('client_name'); ?></th>
            <th style="text-align: right;"><?php echo lang('amount'); ?></th>
            <th style="text-align: right;"><?php echo lang('balance'); ?></th>
            <th></th>
        </tr>
        </thead>

        <tbody>
        <?php
        foreach ($invoices as $invoice) {
            if ($this->config->item('disable_read_only') == TRUE) {
                $invoice->is_read_only = 0;
            }
        ?>
            <tr>
                <td>
                    <?php /*
                    <span class="badge <?php echo $invoice_statuses[$invoice->invoice_status_id]['class']; ?>"><?php echo $invoice_statuses[$invoice->invoice_status_id]['label']; ?></span>
                    */ ?>
                    <span class="badge <?php echo ($invoice->invoice_sign == '-1') ? 'credit-invoice' : $invoice_statuses[$invoice->invoice_status_id]['class']; ?>">
                        <?php echo $invoice_statuses[$invoice->invoice_status_id]['label'];
                        if ($invoice->invoice_sign == '-1') { ?>
                            &nbsp;<i class="zmdi zmdi-money-off" data-toggle="tooltip"
                                     title="<?php echo lang('credit_invoice') ?>"></i>
                        <?php }
                        if ($invoice->is_read_only == 1) { ?>
                            &nbsp;<i class="zmdi zmdi-block" data-toggle="tooltip"
                                     title="<?php echo lang('read_only') ?>"></i>
                        <?php }; ?>
                    </span>
                </td>
                <td>
                    <a href="<?php echo site_url('invoices/viewMena/' . $invoice->invoice_id); ?>"
                       title="<?php echo lang('edit'); ?>">
                        <?php echo $invoice->invoice_number; ?>
                    </a>
                </td>
                <td>
                    <?php echo date_from_mysql($invoice->invoice_date_created); ?>
                </td>
                <td class="<?= $invoice->is_overdue ? 'text-danger' : ''; ?>">
                    <?php echo date_from_mysql($invoice->invoice_date_due); ?>
                </td>
                <td>
                    <a href="<?php echo site_url('clients/view/' . $invoice->client_id); ?>"
                       title="<?php echo lang('view_client'); ?>">
                        <?php echo $invoice->client_name; ?>
                    </a>
                </td>
                <td class="text-right <?= $invoice->invoice_sign == '-1' ? 'text-danger' : ''; ?>">
                    <?php echo format_currency($invoice->invoice_total); ?>
                </td>
                <td class="text-right">
                    <?php echo format_currency($invoice->invoice_balance); ?>
                </td>
                <td class="text-right">
                    <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                    <div class="dropdown-menu grid-action" x-placement="bottom-start">
                        <?php if ($invoice->is_read_only != 1) { ?>
                        <a class="dropdown-item" href="<?php echo site_url('invoices/viewMena/' . $invoice->invoice_id); ?>">
                            <i class="zmdi zmdi-edit mr-2"></i> <?= lang('edit'); ?></a>
                        <?php } ?>
                        <a target="_blank" class="dropdown-item" href="<?php echo site_url('invoices/generate_pdf_mena/' . $invoice->invoice_id); ?>">
                            <i class="zmdi zmdi-print mr-2"></i> <?= lang('download_pdf'); ?></a>
                        <a class="dropdown-item" href="<?php echo site_url('mailer/invoice/' . $invoice->invoice_id); ?>">
                            <i class="zmdi zmdi-email mr-2"></i> <?= lang('send_email'); ?></a>

                        <a class="dropdown-item invoice-add-payment"
                           data-invoice-id="<?php echo $invoice->invoice_id; ?>"
                           data-invoice-balance="<?php echo $invoice->invoice_balance; ?>"
                           data-invoice-payment-method="<?php echo $invoice->payment_method; ?>">
                            <i class="zmdi zmdi-money mr-2"></i> <?= lang('enter_payment'); ?></a>

                        <?php if ($invoice->invoice_status_id == 1 || ($this->config->item('enable_invoice_deletion') === TRUE && $invoice->is_read_only != 1)) { ?>
                        <a class="dropdown-item text-danger" href="<?php echo site_url('invoices/delete/' . $invoice->invoice_id); ?>" onclick="return confirm('<?php echo lang('delete_invoice_warning'); ?>');">
                            <i class="zmdi zmdi-delete mr-2"></i> <?= lang('delete'); ?></a>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>