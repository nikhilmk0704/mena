<?php
$this->pageTitle = lang('quotes');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <a class="btn <?= ($status == 'open') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('guest/quotes/status/open'); ?>"><?php echo lang('open'); ?></a>
                    <a class="btn <?= ($status == 'approved') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('guest/quotes/status/approved'); ?>"><?php echo lang('approved'); ?></a>
                    <a class="btn <?= ($status == 'rejected') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('guest/quotes/status/rejected'); ?>"><?php echo lang('rejected'); ?></a>

                    <?php echo pager(site_url('guest/quotes/status/' . $this->uri->segment(3)), 'mdl_quotes'); ?>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
                                <th><?php echo lang('quote'); ?></th>
                                <th><?php echo lang('created'); ?></th>
                                <th><?php echo lang('due_date'); ?></th>
                                <th><?php echo lang('client_name'); ?></th>
                                <th><?php echo lang('amount'); ?></th>
                                <th><?php echo lang('status'); ?></th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($quotes as $quote) { ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo site_url('guest/quotes/view/' . $quote->quote_id); ?>"
                                           title="<?php echo lang('view'); ?>">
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
                                    <td>
                                        <span class="badge <?= ($quote->quote_status_id == 4) ? 'badge-success' : (($quote->quote_status_id == 5) ? 'badge-danger' : 'badge-primary'); ?>">
                                            <?php
                                            if($quote->quote_status_id == 4){
                                                echo lang('approved');
                                            }
                                            elseif($quote->quote_status_id == 5){
                                                echo lang('rejected');
                                            }
                                            else{
                                                echo lang('open');
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                                        <div class="dropdown-menu grid-action" x-placement="bottom-start">
                                            <a class="dropdown-item" href="<?php echo site_url('guest/quotes/view/' . $quote->quote_id); ?>">
                                                <i class="zmdi zmdi-search mr-2"></i> <?= lang('view'); ?></a>
                                            <a target="_blank" class="dropdown-item" href="<?php echo site_url('guest/quotes/generate_pdf/' . $quote->quote_id); ?>">
                                                <i class="zmdi zmdi-print mr-2"></i> <?= lang('pdf'); ?></a>

                                            <?php if (in_array($quote->quote_status_id, array(2, 3))) { ?>
                                                <a class="dropdown-item text-success" href="<?php echo site_url('guest/quotes/approve/' . $quote->quote_id); ?>">
                                                    <i class="zmdi zmdi-check mr-1"></i>
                                                    <?php echo lang('approve'); ?>
                                                </a>
                                                <a class="dropdown-item text-danger" href="<?php echo site_url('guest/quotes/reject/' . $quote->quote_id); ?>">
                                                    <i class="zmdi zmdi-block mr-1"></i>
                                                    <?php echo lang('reject'); ?>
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