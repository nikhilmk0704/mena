<?php
$this->pageTitle = lang('invoice_archive');
?>

<div class="card">
    <div class="card-header">
        <form action="<?php echo site_url('invoices/archive/'); ?>" method="post">
            <div class="row">
                <div class="col-sm-5">
                    <div class="form-group form-group--float mt-0">
                        <div class="input-group mb-0">
                            <input name="invoice_number" id="invoice_number" type="text" class="form-control border p-2" placeholder="<?= lang('filter_invoices'); ?>">
                            <i class="form-group__bar"></i>
                            <span class="input-group-addon">
                                <button class="btn btn-secondary text-uppercase" type="submit" style="font-size: 0.9rem;"><?php echo lang('filter_invoices'); ?></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div id="filter_results">
            <?php $this->layout->load_view('invoices/partial_invoice_archive', array('invoices_archive' => $invoices_archive)); ?>
        </div>
    </div>
</div>