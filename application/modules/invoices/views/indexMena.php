<?php
$this->pageTitle = lang('invoices');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <a class="hidden-sm-down btn <?= ($status == 'all') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/all'); ?>"><?php echo lang('all'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'draft') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/draft'); ?>"><?php echo lang('draft'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'sent') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/sent'); ?>"><?php echo lang('sent'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'viewed') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/viewed'); ?>"><?php echo lang('viewed'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'paid') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/paid'); ?>"><?php echo lang('paid'); ?></a>
                    <a class="hidden-sm-down btn <?= ($status == 'overdue') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('invoices/statusMena/overdue'); ?>"><?php echo lang('overdue'); ?></a>

                    <?php echo pager(site_url('invoices/statusMena/' . $this->uri->segment(3)), 'mdl_invoices', true); ?>

                    <button type="button" class="btn btn-dark submenu-toggle hidden-md-up"
                            data-toggle="collapse" data-target="#ip-submenu-collapse">
                        <i class="zmdi zmdi-menu mr-1"></i> <?php echo lang('submenu'); ?>
                    </button>
                    <a class="create-invoice-mena btn btn-primary" href="#">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>

                <div id="submenu">
                    <div class="collapse clearfix" id="ip-submenu-collapse">
                        <div class="submenu-row mt-3">
                            <?php echo pager(site_url('invoices/statusMena/' . $this->uri->segment(3)), 'mdl_invoices'); ?>
                        </div>

                        <div class="submenu-row mt-3">
                            <a class=" btn <?= ($status == 'all') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/all'); ?>"><?php echo lang('all'); ?></a>
                            <a class=" btn <?= ($status == 'draft') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/draft'); ?>"><?php echo lang('draft'); ?></a>
                            <a class=" btn <?= ($status == 'sent') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/sent'); ?>"><?php echo lang('sent'); ?></a>
                            <a class=" btn <?= ($status == 'viewed') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/viewed'); ?>"><?php echo lang('viewed'); ?></a>
                            <a class=" btn <?= ($status == 'paid') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/paid'); ?>"><?php echo lang('paid'); ?></a>
                            <a class=" btn <?= ($status == 'overdue') ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('invoices/statusMena/overdue'); ?>"><?php echo lang('overdue'); ?></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <?php $this->layout->load_view('invoices/partial_invoice_table_mena', array('invoices' => $invoices)); ?>
                </div>
            </div>
        </div>
    </div>
</div>