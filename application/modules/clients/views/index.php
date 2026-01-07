<?php
$this->pageTitle = lang('clients');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <a class="hidden-sm-down btn <?= ($this->uri->segment(3) == 'active' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('clients/status/active'); ?>"><?php echo lang('active'); ?></a>
                    <a class="hidden-sm-down btn <?= ($this->uri->segment(3) == 'inactive' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                       href="<?php echo site_url('clients/status/inactive'); ?>"><?php echo lang('inactive'); ?></a>
                    <a class="hidden-sm-down btn <?= ($this->uri->segment(3) == 'all' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-5"
                       href="<?php echo site_url('clients/status/all'); ?>"><?php echo lang('all'); ?></a>

                    <?php echo pager(site_url('clients/status/' . $this->uri->segment(3)), 'mdl_clients', true); ?>

                    <button type="button" class="btn btn-dark submenu-toggle hidden-md-up"
                            data-toggle="collapse" data-target="#ip-submenu-collapse">
                        <i class="zmdi zmdi-menu mr-1"></i> <?php echo lang('submenu'); ?>
                    </button>
                    <a class="btn btn-primary" href="<?php echo site_url('clients/form'); ?>">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>

                <div id="submenu">
                    <div class="collapse clearfix" id="ip-submenu-collapse">
                        <div class="submenu-row mt-3">
                            <?php echo pager(site_url('clients/status/' . $this->uri->segment(3)), 'mdl_clients'); ?>
                        </div>

                        <div class="submenu-row mt-3">
                            <a class="btn btn-sm <?= ($this->uri->segment(3) == 'active' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('clients/status/active'); ?>"><?php echo lang('active'); ?></a>
                            <a class="btn btn-sm <?= ($this->uri->segment(3) == 'inactive' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-2"
                               href="<?php echo site_url('clients/status/inactive'); ?>"><?php echo lang('inactive'); ?></a>
                            <a class="btn btn-sm <?= ($this->uri->segment(3) == 'all' or !$this->uri->segment(3)) ? 'btn-secondary' : 'btn-light'; ?> mr-5"
                               href="<?php echo site_url('clients/status/all'); ?>"><?php echo lang('all'); ?></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <?php $this->layout->load_view('clients/partial_client_table'); ?>
                </div>
            </div>
        </div>
    </div>
</div>