<?php
$this->pageTitle = lang('quotes');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <a class="hidden-sm-down btn <?= ($status == 'all') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/all'); ?>"><?php echo lang('all'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'draft') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/draft'); ?>"><?php echo lang('draft'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'sent') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/sent'); ?>"><?php echo lang('sent'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'viewed') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/viewed'); ?>"><?php echo lang('viewed'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'approved') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/approved'); ?>"><?php echo lang('approved'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'rejected') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/rejected'); ?>"><?php echo lang('rejected'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'canceled') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('quotes/status/canceled'); ?>"><?php echo lang('canceled'); ?></a>

                    <?php echo pager(site_url('quotes/status/' . $this->uri->segment(3)), 'mdl_quotes', true); ?>

                    <button type="button" class="btn btn-dark submenu-toggle hidden-md-up"
                            data-toggle="collapse" data-target="#ip-submenu-collapse">
                        <i class="zmdi zmdi-menu mr-1"></i> <?php echo lang('submenu'); ?>
                    </button>
                    <a class="create-quote btn btn-primary" href="#">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>

                <div id="submenu">
                    <div class="collapse clearfix" id="ip-submenu-collapse">
                        <div class="submenu-row mt-3">
                            <?php echo pager(site_url('quotes/status/' . $this->uri->segment(3)), 'mdl_quotes'); ?>
                        </div>

                        <div class="submenu-row mt-3">
                            <a class="btn <?= ($status == 'all') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/all'); ?>"><?php echo lang('all'); ?></a>
                            <a class="btn <?= ($status == 'draft') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/draft'); ?>"><?php echo lang('draft'); ?></a>
                            <a class="btn <?= ($status == 'sent') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/sent'); ?>"><?php echo lang('sent'); ?></a>
                            <a class="btn <?= ($status == 'viewed') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/viewed'); ?>"><?php echo lang('viewed'); ?></a>
                            <a class="btn <?= ($status == 'approved') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/approved'); ?>"><?php echo lang('approved'); ?></a>
                            <a class="btn <?= ($status == 'rejected') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/rejected'); ?>"><?php echo lang('rejected'); ?></a>
                            <a class="btn <?= ($status == 'canceled') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('quotes/status/canceled'); ?>"><?php echo lang('canceled'); ?></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <?php $this->layout->load_view('quotes/partial_quote_table', array('quotes' => $quotes)); ?>
                </div>
            </div>
        </div>
    </div>
</div>