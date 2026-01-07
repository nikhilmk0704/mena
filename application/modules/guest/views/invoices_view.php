<div class="row">
    <div class="col-sm-8 offset-sm-2">
        <div class="guest invoice">
            <div class="invoice__header mb-1">
                <h1><?php echo lang('invoice'); ?> #<?php echo $invoice->invoice_number; ?></h1>
            </div>

            <div class="row invoice__address mb-5">
                <div class="col-9">
                    <h4><?= $invoice->client_name; ?></h4>

                    <address>
                        <?php echo ($invoice->client_address_1) ? $invoice->client_address_1 . '<br>' : ''; ?>
                        <?php echo ($invoice->client_address_2) ? $invoice->client_address_2 . '<br>' : ''; ?>
                        <?php echo ($invoice->client_city) ? $invoice->client_city : ''; ?>
                        <?php echo ($invoice->client_state) ? $invoice->client_state : ''; ?>
                        <?php echo ($invoice->client_zip) ? $invoice->client_zip : ''; ?>
                        <?php echo ($invoice->client_country) ? '<br>' . $invoice->client_country : ''; ?>
                    </address>

                    <?php if ($invoice->client_phone) { ?>
                        <span><strong><?php echo lang('phone'); ?>
                                :</strong> <?php echo $invoice->client_phone; ?></span><br>
                    <?php } ?>
                    <?php if ($invoice->client_fax) { ?>
                        <span><strong><?php echo lang('fax'); ?>
                                :</strong> <?php echo $invoice->client_fax; ?></span><br />
                    <?php } ?>
                    <?php if ($invoice->client_mobile) { ?>
                        <span><strong><?php echo lang('mobile'); ?>
                                :</strong> <?php echo $invoice->client_mobile; ?></span><br />
                    <?php } ?>
                    <?php if ($invoice->client_email) { ?>
                        <span><strong><?php echo lang('email'); ?>
                                :</strong> <?php echo $invoice->client_email; ?></span><br />
                    <?php } ?>
                </div>
                <div class="col-3">
                    <div class="text-center">
                        <?php if($invoice->invoice_status_id == 4){ ?>
                            <h4 class="text-success text-uppercase"><?= lang('paid'); ?></h4>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('date'); ?></span><br />
                                <span class="val"><?php echo date_from_mysql($invoice->invoice_date_created); ?></span>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('due_date'); ?></span><br />
                                <span class="val"><?php echo date_from_mysql($invoice->invoice_date_due); ?></span>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('total'); ?></span><br />
                                <span class="val"><?php echo format_currency($invoice->invoice_total); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-bordered invoice__table table-sm">
                <thead class="thead-light">
                <tr class="text-uppercase">
                    <th>#</th>
                    <th><?php echo lang('item').' '.lang('description'); ?></th>
                    <th class="text-right"><?php echo lang('price'); ?></th>
                    <th class="text-right"><?php echo lang('quantity'); ?></th>
                    <th class="text-right"><?php echo lang('discount'); ?></th>
                    <th class="text-right"><?php echo lang('tax'); ?></th>
                    <th class="text-right"><?php echo lang('total'); ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                foreach ($items as $item) { $i++; ?>
                    <tr>
                        <td><?= $i; ?>.</td>
                        <td style="width: 40%">
                            <?php echo $item->item_name; ?>
                            <div class="text-muted">
                                <?php echo $item->item_description; ?>
                            </div>
                        </td>
                        <td class="text-right"><?php echo format_amount($item->item_price); ?></td>
                        <td class="text-right"><?php echo $item->item_quantity; ?></td>
                        <td class="text-right"><?php echo format_currency($item->item_discount); ?></td>
                        <td class="text-right"><?php echo format_amount($item->item_tax_total); ?></td>
                        <td class="text-right"><?php echo format_currency($item->item_total); ?></td>
                    </tr>
                <?php } ?>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('subtotal'); ?></th>
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($invoice->invoice_item_subtotal); ?></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('item_tax'); ?></th>
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($invoice->invoice_item_tax_total); ?></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('invoice_tax'); ?></th>
                    <th colspan="2" class="text-right border-left-0">
                        <?php if ($invoice_tax_rates) {
                            foreach ($invoice_tax_rates as $invoice_tax_rate) { ?>
                                <?php echo $invoice_tax_rate->invoice_tax_rate_name . ' ' . $invoice_tax_rate->invoice_tax_rate_percent; ?>%:
                                <?php echo format_currency($invoice_tax_rate->invoice_tax_rate_amount); ?><br/>
                            <?php }
                        } else {
                            echo format_currency('0');
                        } ?>
                    </th>
                </tr>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('discount'); ?></th>
                    <th colspan="2" class="text-right border-left-0">
                        <?php
                        if ($invoice->invoice_discount_percent == floatval(0)) {
                            echo $invoice->invoice_discount_percent.'%';
                        } else {
                            echo format_currency($invoice->invoice_discount_amount);
                        }
                        ?>
                    </th>
                </tr>
                <tr class="bg-dark text-white font-weight-bolder" style="font-size: 1.2rem;">
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('total'); ?></th>
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($invoice->invoice_total); ?></th>
                </tr>
                <tr class="font-weight-bolder" style="font-size: 1rem;">
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('paid'); ?></th>
                    <th colspan="2" class="text-right border-left-0 text-success"><?php echo format_currency($invoice->invoice_paid); ?></th>
                </tr>
                <tr class="font-weight-bolder" style="font-size: 1rem;">
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('balance'); ?></th>
                    <th colspan="2" class="text-right border-left-0 text-danger"><?php echo format_currency($invoice->invoice_balance); ?></th>
                </tr>
                </tbody>
            </table>

            <?php if($invoice->invoice_terms){ ?>
                <div class="invoice__remarks">
                    <h5 class="text-uppercase"><?= lang('invoice_terms'); ?></h5>
                    <p><?= nl2br($invoice->invoice_terms); ?></p>
                </div>
            <?php } ?>
        </div>

        <?php if ($this->mdl_settings->setting('merchant_enabled') == 1 and $invoice->invoice_balance > 0) { ?>
            <div class="text-center mt-4">
                <a href="<?php echo site_url('guest/payment_handler/make_payment/' . $invoice->invoice_url_key); ?>" class="btn btn-lg btn-success text-uppercase font-weight-bolder"><i class="zmdi zmdi-check mr-2"></i> <?= lang('pay_now'); ?></a>
            </div>
        <?php } ?>
    </div>
</div>

<a target="_blank" href="<?php echo site_url('guest/invoices/generate_pdf/' . $invoice->invoice_id); ?>" class="btn btn-success btn--action" data-toggle="tooltip" title="<?php echo lang('download_pdf'); ?>"><i class="zmdi zmdi-print"></i></a>

<script type="text/javascript">

    $(function () {
        $('#btn_generate_pdf').on('click', function () {
            window.location = '<?php echo site_url('invoices/generate_pdf/' . $invoice_id); ?>';
        });
    });

</script>