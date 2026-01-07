<div class="row">
    <div class="col-sm-8 offset-sm-2">
        <div class="guest invoice">
            <div class="invoice__header mb-1">
                <h1><?php echo lang('quote'); ?> #<?php echo $quote->quote_number; ?></h1>
            </div>

            <div class="row invoice__address mb-5">
                <div class="col-9">
                    <h4><?= $quote->client_name; ?></h4>

                    <address>
                        <?php echo ($quote->client_address_1) ? $quote->client_address_1 . '<br>' : ''; ?>
                        <?php echo ($quote->client_address_2) ? $quote->client_address_2 . '<br>' : ''; ?>
                        <?php echo ($quote->client_city) ? $quote->client_city : ''; ?>
                        <?php echo ($quote->client_state) ? $quote->client_state : ''; ?>
                        <?php echo ($quote->client_zip) ? $quote->client_zip : ''; ?>
                        <?php echo ($quote->client_country) ? '<br>' . $quote->client_country : ''; ?>
                    </address>

                    <?php if ($quote->client_phone) { ?>
                        <span><strong><?php echo lang('phone'); ?>
                                :</strong> <?php echo $quote->client_phone; ?></span><br>
                    <?php } ?>
                    <?php if ($quote->client_fax) { ?>
                        <span><strong><?php echo lang('fax'); ?>
                                :</strong> <?php echo $quote->client_fax; ?></span><br />
                    <?php } ?>
                    <?php if ($quote->client_mobile) { ?>
                        <span><strong><?php echo lang('mobile'); ?>
                                :</strong> <?php echo $quote->client_mobile; ?></span><br />
                    <?php } ?>
                    <?php if ($quote->client_email) { ?>
                        <span><strong><?php echo lang('email'); ?>
                                :</strong> <?php echo $quote->client_email; ?></span><br />
                    <?php } ?>
                </div>
                <div class="col-3">
                    <div class="text-center">
                        <?php if($quote->quote_status_id == 4){ ?>
                            <h4 class="text-success text-uppercase"><?= lang('approved'); ?></h4>
                        <?php } elseif($quote->quote_status_id == 5){ ?>
                            <h4 class="text-danger text-uppercase"><?= lang('rejected'); ?></h4>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('date'); ?></span><br />
                                <span class="val"><?php echo date_from_mysql($quote->quote_date_created); ?></span>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('due_date'); ?></span><br />
                                <span class="val"><?php echo date_from_mysql($quote->quote_date_expires); ?></span>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2">
                            <div class="invoice__attrs__item text-left p-2">
                                <span class="title"><?= lang('total'); ?></span><br />
                                <span class="val"><?php echo format_currency($quote->quote_total); ?></span>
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
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($quote->quote_item_subtotal); ?></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('item_tax'); ?></th>
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($quote->quote_item_tax_total); ?></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('quote_tax'); ?></th>
                    <th colspan="2" class="text-right border-left-0">
                        <?php if ($quote_tax_rates) {
                            foreach ($quote_tax_rates as $quote_tax_rate) { ?>
                                <?php echo $quote_tax_rate->quote_tax_rate_name . ' ' . $quote_tax_rate->quote_tax_rate_percent; ?>%:
                                <?php echo format_currency($quote_tax_rate->quote_tax_rate_amount); ?><br/>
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
                        if ($quote->quote_discount_percent == floatval(0)) {
                            echo $quote->quote_discount_percent.'%';
                        } else {
                            echo format_currency($quote->quote_discount_amount);
                        }
                        ?>
                    </th>
                </tr>
                <tr class="bg-dark text-white font-weight-bolder" style="font-size: 1.2rem;">
                    <th colspan="5" class="text-right border-right-0"><?php echo lang('total'); ?></th>
                    <th colspan="2" class="text-right border-left-0"><?php echo format_currency($quote->quote_total); ?></th>
                </tr>
                </tbody>
            </table>

            <?php if($quote->notes){ ?>
            <div class="invoice__remarks">
                <h5 class="text-uppercase"><?= lang('notes'); ?></h5>
                <p><?= $quote->notes; ?></p>
            </div>
            <?php } ?>
        </div>

        <?php if (in_array($quote->quote_status_id, array(2, 3))) { ?>
        <div class="text-center mt-4">
            <a href="<?php echo site_url('guest/quotes/approve/' . $quote->quote_id); ?>" class="btn btn-lg btn-success text-uppercase font-weight-bolder"><i class="zmdi zmdi-check mr-2"></i> <?= lang('approve'); ?></a>
            <a href="<?php echo site_url('guest/quotes/reject/' . $quote->quote_id); ?>" class="btn btn-lg btn-danger text-uppercase font-weight-bolder ml-5"><i class="zmdi zmdi-block mr-2"></i> <?= lang('reject'); ?></a>
        </div>
        <?php } ?>
    </div>
</div>

<a target="_blank" href="<?php echo site_url('guest/quotes/generate_pdf/' . $quote_id); ?>" class="btn btn-success btn--action" data-toggle="tooltip" title="<?php echo lang('download_pdf'); ?>"><i class="zmdi zmdi-print"></i></a>