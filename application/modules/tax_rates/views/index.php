<?php
$this->pageTitle = lang('tax_rates');
?>

<div class="card">
    <div class="card-header text-right">
        <?php echo pager(site_url('tax_rates/index'), 'mdl_tax_rates'); ?>

        <a class="btn btn-primary" href="<?php echo site_url('tax_rates/form'); ?>">
            <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
        </a>
    </div>
    <div class="card-body">
        <div id="filter_results">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed table-hover table-sm">

                    <thead class="thead-dark">
                    <tr>
                        <th><?php echo lang('tax_rate_name'); ?></th>
                        <th><?php echo lang('tax_rate_percent'); ?></th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($tax_rates as $tax_rate) { ?>
                        <tr>
                            <td><?php echo $tax_rate->tax_rate_name; ?></td>
                            <td><?php echo $tax_rate->tax_rate_percent; ?>%</td>
                            <td class="text-right">
                                <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('tax_rates/form/' . $tax_rate->tax_rate_id); ?>"
                                   title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>

                                <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('tax_rates/delete/' . $tax_rate->tax_rate_id); ?>"
                                   title="<?php echo lang('delete'); ?>"
                                   onclick="return confirm('<?php echo lang('delete_record_warning'); ?>');"><i
                                            class="zmdi zmdi-delete fa-margin"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
