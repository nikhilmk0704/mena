<?php
$this->pageTitle = lang('payments');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <?php echo pager(site_url('guest/payments/index/'), 'mdl_payments'); ?>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
                                <th><?php echo lang('date'); ?></th>
                                <th><?php echo lang('invoice'); ?></th>
                                <th><?php echo lang('amount'); ?></th>
                                <th><?php echo lang('payment_method'); ?></th>
                                <th><?php echo lang('note'); ?></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($payments as $payment) { ?>
                                <tr>
                                    <td><?php echo date_from_mysql($payment->payment_date); ?></td>
                                    <td><?php echo $payment->invoice_number; ?></td>
                                    <td><?php echo format_currency($payment->payment_amount); ?></td>
                                    <td><?php echo $payment->payment_method_name; ?></td>
                                    <td><?php echo $payment->payment_note; ?></td>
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