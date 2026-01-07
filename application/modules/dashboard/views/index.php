<?php
$this->pageTitle = 'Dashboard';
$this->pageSubTitle = 'A Quick Overview';
?>
<div id="content">
    <div class="row quick-stats">
        <div class="col-sm-6 col-md-3">
            <div class="quick-stats__item bg-blue">
                <div class="quick-stats__info">
                    <h2>
                        <?php
                        echo shortNumber($quote_totals['total']).' / ';
                        echo shortNumber($quote_totals['amount'], true);
                        ?>
                    </h2>
                    <small>Total Quotes</small>
                    <span class="icon"><i class="zmdi zmdi-shopping-basket"></i></span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="quick-stats__item bg-green">
                <div class="quick-stats__info">
                    <h2>
                        <?php
                        echo shortNumber($invoice_totals['total']).' / ';
                        echo shortNumber($invoice_totals['amount'], true);
                        ?>
                    </h2>
                    <small>Total Invoices</small>
                    <span class="icon"><i class="zmdi zmdi-shopping-cart"></i></span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="quick-stats__item bg-red">
                <div class="quick-stats__info">
                    <h2>
                        <?php
                        echo shortNumber($overdue_invoice_totals['total']).' / ';
                        echo shortNumber($overdue_invoice_totals['amount'], true);
                        ?>
                    </h2>
                    <small>Total Overdue Invoices</small>
                    <span class="icon"><i class="zmdi zmdi-shopping-cart"></i></span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="quick-stats__item bg-purple">
                <div class="quick-stats__info">
                    <h2><?= shortNumber($total_clients); ?></h2>
                    <small>Total Clients</small>
                    <span class="icon"><i class="zmdi zmdi-accounts"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-center"><i class="zmdi zmdi-chart"></i>  <?php echo lang('quote_overview'); ?></h4>
                    <h6 class="card-subtitle text-center"><?php echo lang($quote_status_period); ?></h6>

                    <div class="row">
                        <div class="col-sm-12">
                            <div id="chart-quote-overview"></div>
                        </div>
                    </div>

                    <table class="table table-condensed table-sm mb-0">
                        <?php foreach ($quote_status_totals as $total) { ?>
                            <tr>
                                <td class="border-bottom">
                                    <a href="<?php echo site_url($total['href']); ?>">
                                        <?php echo $total['label']; ?>
                                    </a>
                                </td>
                                <td class="text-right font-weight-bolder border-bottom">
                                    <span class="<?php echo $total['class']; ?>">
                                        <?php echo format_currency($total['sum_total']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

        </div>
        <div class="col-xs-12 col-md-6">

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-center"><i class="zmdi zmdi-chart"></i>  <?php echo lang('invoice_overview'); ?></h4>
                    <h6 class="card-subtitle text-center"><?php echo lang($invoice_status_period); ?></h6>

                    <div class="row">
                        <div class="col-sm-12">
                            <div id="chart-invoice-overview"></div>
                        </div>
                    </div>

                    <table class="table table-condensed table-sm mb-0">
                        <?php foreach ($invoice_status_totals as $total) { ?>
                            <tr>
                                <td class="border-bottom">
                                    <a href="<?php echo site_url($total['href']); ?>">
                                        <?php echo $total['label']; ?>
                                    </a>
                                </td>
                                <td class="text-right font-weight-bolder border-bottom">
                                    <span class="<?php echo $total['class']; ?>">
                                        <?php echo format_currency($total['sum_total']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($overdue_invoices)) { ?>
                            <tr>
                                <td class="border-bottom" colspan="2">
                                    <?php echo lang('no_overdue_invoices'); ?>
                                </td>
                            </tr>
                        <?php } else{
                            $overdue_invoices_total = 0;
                            foreach ($overdue_invoices as $invoice) {
                                $overdue_invoices_total += $invoice->invoice_balance;
                            }
                        ?>
                            <tr>
                                <td class="border-bottom">
                                    <a href="<?php echo site_url('invoices/status/overdue'); ?>" class="text-danger" target="_blank">
                                        <i class="zmdi zmdi-open-in-new"></i> <?php echo lang('overdue_invoices'); ?>
                                    </a>
                                </td>
                                <td class="text-right font-weight-bolder border-bottom">
                                    <span class="text-danger">
                                        <?php echo format_currency($overdue_invoices_total); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-time-restore"></i>  <?php echo lang('recent_quotes'); ?></h4>

                    <table class="table table-striped table-condensed table-sm mb-0">
                        <thead>
                            <tr>
                                <th><?php echo lang('status'); ?></th>
                                <th style="min-width: 15%;"><?php echo lang('date'); ?></th>
                                <th style="min-width: 15%;"><?php echo lang('quote'); ?></th>
                                <th style="min-width: 35%;"><?php echo lang('client'); ?></th>
                                <th style="text-align: right;"><?php echo lang('balance'); ?></th>
                                <th class="text-center"><?php echo lang('pdf'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($quotes as $quote) { ?>
                            <tr>
                                <td>
                                <span class="label
                                <?php echo $quote_statuses[$quote->quote_status_id]['class']; ?>">
                                    <?php echo $quote_statuses[$quote->quote_status_id]['label']; ?>
                                </span>
                                </td>
                                <td>
                                    <?php echo date_from_mysql($quote->quote_date_created); ?>
                                </td>
                                <td>
                                    <?php echo anchor('quotes/view/' . $quote->quote_id, $quote->quote_number); ?>
                                </td>
                                <td>
                                    <?php echo anchor('clients/view/' . $quote->client_id, $quote->client_name); ?>
                                </td>
                                <td class="text-right font-weight-bolder">
                                    <?php echo format_currency($quote->quote_total); ?>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?php echo site_url('quotes/generate_pdf/' . $quote->quote_id); ?>"
                                       title="<?php echo lang('download_pdf'); ?>" target="_blank">
                                        <i class="zmdi zmdi-hc-2x zmdi-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>

                    <div class="text-right mt-3">
                        <?php echo anchor('quotes/status/all', '<i class="zmdi zmdi-search"></i> '.lang('view_all'), ['class' => 'btn btn-sm btn-outline-dark']); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><i class="zmdi zmdi-time-restore"></i>  <?php echo lang('recent_invoices'); ?></h4>

                    <table class="table table-striped table-condensed table-sm mb-0">
                        <thead>
                        <tr>
                            <th><?php echo lang('status'); ?></th>
                            <th style="min-width: 15%;"><?php echo lang('due_date'); ?></th>
                            <th style="min-width: 15%;"><?php echo lang('invoice'); ?></th>
                            <th style="min-width: 35%;"><?php echo lang('client'); ?></th>
                            <th style="text-align: right;"><?php echo lang('balance'); ?></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($invoices as $invoice) {
                            if ($this->config->item('disable_read_only') == TRUE) {
                                $invoice->is_read_only = 0;
                            } ?>
                            <tr>
                                <td>
                                <span
                                        class="label <?php echo $invoice_statuses[$invoice->invoice_status_id]['class']; ?>">
                                <?php echo $invoice_statuses[$invoice->invoice_status_id]['label'];
                                if ($invoice->invoice_sign == '-1') { ?>
                                    &nbsp;<i class="fa fa-credit-invoice"
                                             title="<?php echo lang('credit_invoice') ?>"></i>
                                <?php }
                                if ($invoice->is_read_only == 1) { ?>
                                    &nbsp;<i class="fa fa-read-only"
                                             title="<?php echo lang('read_only') ?>"></i>
                                <?php }; ?>
                                </span>
                                </td>
                                <td>
                                <span class="<?php if ($invoice->is_overdue) { ?>font-overdue<?php } ?>">
                                    <?php echo date_from_mysql($invoice->invoice_date_due); ?>
                                </span>
                                </td>
                                <td>
                                    <?php echo anchor('invoices/view/' . $invoice->invoice_id, $invoice->invoice_number); ?>
                                </td>
                                <td>
                                    <?php echo anchor('clients/view/' . $invoice->client_id, $invoice->client_name); ?>
                                </td>
                                <td class="text-right font-weight-bolder">
                                    <?php echo format_currency($invoice->invoice_balance * $invoice->invoice_sign); ?>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?php echo site_url('invoices/generate_pdf/' . $invoice->invoice_id); ?>"
                                       title="<?php echo lang('download_pdf'); ?>" target="_blank">
                                        <i class="fa fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>

                    <div class="text-right mt-3">
                        <?php echo anchor('invoices/status/all', '<i class="zmdi zmdi-search"></i> '.lang('view_all'), ['class' => 'btn btn-sm btn-outline-dark']); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= base_url(); ?>assets/materialadmin/vendors/Highcharts-8.0.0/code/highcharts.js"></script>
<script type="text/javascript" src="<?= base_url(); ?>assets/materialadmin/vendors/Highcharts-8.0.0/code/highcharts-more.js"></script>
<script type="text/javascript" src="<?= base_url(); ?>assets/materialadmin/vendors/Highcharts-8.0.0/code/themes/grid-light.js"></script>

<?php
global $CI;
$currency_symbol = $CI->mdl_settings->setting('currency_symbol');
$currency_symbol_placement = $CI->mdl_settings->setting('currency_symbol_placement');
?>
<script type="text/javascript">
    $(document).ready(function(){

        // quote over chart ////
        Highcharts.chart('chart-quote-overview', {
            chart: {
                zoomType: 'xy'
            },
            credits: {
                enabled: false,
            },
            title:{
                text: ''
            },
            xAxis: [{
                categories: <?= json_encode(array_keys($chart_quote_amount)) ?>,
                crosshair: true
            }],
            yAxis: [{ // Primary yAxis
                labels: {
                    format: '{value}',
                    style: {
                        // color: Highcharts.getOptions().colors[2]
                    }
                },
                title: {
                    text: '# Quotes',
                    style: {
                        // color: Highcharts.getOptions().colors[2]
                    }
                },
                opposite: true

            }, { // Secondary yAxis
                gridLineWidth: 0,
                title: {
                    text: 'Amount',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                labels: {
                    format: '<?= $currency_symbol_placement == 'before' ? $currency_symbol."" : ''; ?>{value}<?= $currency_symbol_placement != 'before' ? $currency_symbol."" : ''; ?>',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                }

            }],
            tooltip: {
                shared: true
            },
            legend: {
                layout: 'vertical',
                align: 'left',
                x: 80,
                verticalAlign: 'top',
                y: 55,
                floating: true,
                backgroundColor:
                    Highcharts.defaultOptions.legend.backgroundColor || // theme
                    'rgba(255,255,255,0.25)'
            },
            series: [{
                name: 'Total Amount',
                type: 'column',
                yAxis: 1,
                data: <?= json_encode(array_values($chart_quote_amount)) ?>,
                tooltip: {
                    valueSuffix: '<?= $currency_symbol_placement != 'before' ? $currency_symbol."" : ''; ?>',
                    valuePrefix: '<?= $currency_symbol_placement == 'before' ? $currency_symbol."" : ''; ?>',
                }

            }, {
                name: 'Total Quotes',
                type: 'spline',
                data: <?= json_encode(array_values($chart_quote_total)) ?>,
                tooltip: {
                    valueSuffix: ''
                }
            }],
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 400
                    },
                    chartOptions: {
                        legend: {
                            floating: false,
                            layout: 'horizontal',
                            align: 'center',
                            verticalAlign: 'bottom',
                            x: 0,
                            y: 0
                        },
                        yAxis: [{
                            labels: {
                                align: 'right',
                                x: 0,
                                y: -6
                            },
                            showLastLabel: false
                        }, {
                            labels: {
                                align: 'left',
                                x: 0,
                                y: -6
                            },
                            showLastLabel: false
                        }, {
                            visible: false
                        }]
                    }
                }]
            }
        });

        // invoice over chart ////
        Highcharts.chart('chart-invoice-overview', {
            chart: {
                zoomType: 'xy'
            },
            credits: {
                enabled: false,
            },
            title:{
                text: ''
            },
            xAxis: [{
                categories: <?= json_encode(array_keys($chart_invoice_amount)) ?>,
                crosshair: true
            }],
            yAxis: [{ // Primary yAxis
                labels: {
                    format: '{value}',
                    style: {
                        // color: Highcharts.getOptions().colors[2]
                    }
                },
                title: {
                    text: '# Invoices',
                    style: {
                        // color: Highcharts.getOptions().colors[2]
                    }
                },
                opposite: true

            }, { // Secondary yAxis
                gridLineWidth: 0,
                title: {
                    text: 'Amount',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                labels: {
                    format: '<?= $currency_symbol_placement == 'before' ? $currency_symbol."" : ''; ?>{value}<?= $currency_symbol_placement != 'before' ? $currency_symbol."" : ''; ?>',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                }

            }],
            tooltip: {
                shared: true
            },
            legend: {
                layout: 'vertical',
                align: 'left',
                x: 80,
                verticalAlign: 'top',
                y: 55,
                floating: true,
                backgroundColor:
                    Highcharts.defaultOptions.legend.backgroundColor || // theme
                    'rgba(255,255,255,0.25)'
            },
            series: [{
                name: 'Total Amount',
                type: 'column',
                yAxis: 1,
                data: <?= json_encode(array_values($chart_invoice_amount)) ?>,
                tooltip: {
                    valueSuffix: '<?= $currency_symbol_placement != 'before' ? $currency_symbol."" : ''; ?>',
                    valuePrefix: '<?= $currency_symbol_placement == 'before' ? $currency_symbol."" : ''; ?>',
                }

            }, {
                name: 'Total Invoices',
                type: 'spline',
                data: <?= json_encode(array_values($chart_invoice_total)) ?>,
                tooltip: {
                    valueSuffix: ''
                }
            }],
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 400
                    },
                    chartOptions: {
                        legend: {
                            floating: false,
                            layout: 'horizontal',
                            align: 'center',
                            verticalAlign: 'bottom',
                            x: 0,
                            y: 0
                        },
                        yAxis: [{
                            labels: {
                                align: 'right',
                                x: 0,
                                y: -6
                            },
                            showLastLabel: false
                        }, {
                            labels: {
                                align: 'left',
                                x: 0,
                                y: -6
                            },
                            showLastLabel: false
                        }, {
                            visible: false
                        }]
                    }
                }]
            }
        });
    });
</script>