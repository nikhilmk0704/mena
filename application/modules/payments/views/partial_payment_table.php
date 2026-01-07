<div class="table-responsive">
    <table class="table table-bordered table-condensed table-hover table-sm">

        <thead class="thead-dark">
        <tr>
            <th><?php echo lang('payment_date'); ?></th>
            <th><?php echo lang('invoice_date'); ?></th>
            <th><?php echo lang('invoice'); ?></th>
            <th><?php echo lang('client'); ?></th>
            <th><?php echo lang('amount'); ?></th>
            <th><?php echo lang('payment_method'); ?></th>
            <th><?php echo lang('note'); ?></th>
            <th></th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($payments as $payment) { ?>
            <tr>
                <td><?php echo date_from_mysql($payment->payment_date); ?></td>
                <td><?php echo date_from_mysql($payment->invoice_date_created); ?></td>
                <td><?php echo anchor('invoices/view/' . $payment->invoice_id, $payment->invoice_number); ?></td>
                <td>
                    <a href="<?php echo site_url('clients/view/' . $payment->client_id); ?>"
                       title="<?php echo lang('view_client'); ?>">
                        <?php echo $payment->client_name; ?>
                    </a>
                </td>
                <td><?php echo format_currency($payment->payment_amount); ?></td>
                <td><?php echo $payment->payment_method_name; ?></td>
                <td><?php echo $payment->payment_note; ?></td>
                <td class="text-right">
                    <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                    <div class="dropdown-menu grid-action" x-placement="bottom-start">
                        <a class="dropdown-item" href="<?php echo site_url('payments/form/' . $payment->payment_id); ?>">
                            <i class="zmdi zmdi-edit mr-2"></i> <?= lang('edit'); ?></a>
                        <a class="dropdown-item text-danger" href="<?php echo site_url('payments/delete/' . $payment->payment_id); ?>" onclick="return confirm('<?php echo lang('delete_record_warning'); ?>');">
                            <i class="zmdi zmdi-delete mr-2"></i> <?= lang('delete'); ?></a>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>