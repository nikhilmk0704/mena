<?php
$this->pageTitle = lang('payments');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">

                <div class="text-right">
                    <?php echo pager(site_url('payments/index/'), 'mdl_payments'); ?>

                    <a class="create-payment btn btn-primary" href="<?php echo site_url('payments/form'); ?>">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <?php $this->layout->load_view('payments/partial_payment_table'); ?>
                </div>
            </div>
        </div>
    </div>
</div>