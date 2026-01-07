<?php
$this->pageTitle = lang('invoice_groups');
?>

<div class="card">
    <div class="card-header text-right">
        <?php echo pager(site_url('invoice_groups/index'), 'mdl_invoice_groups'); ?>

        <a class="btn btn-primary" href="<?php echo site_url('invoice_groups/form'); ?>">
            <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
        </a>
    </div>
    <div class="card-body">
        <div id="filter_results">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed table-hover table-sm">

                    <thead class="thead-dark">
                    <tr>
                        <th><?php echo lang('name'); ?></th>
                        <th><?php echo lang('next_id'); ?></th>
                        <th><?php echo lang('left_pad'); ?></th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($invoice_groups as $invoice_group) { ?>
                        <tr>
                            <td><?php echo $invoice_group->invoice_group_name; ?></td>
                            <td><?php echo $invoice_group->invoice_group_next_id; ?></td>
                            <td><?php echo $invoice_group->invoice_group_left_pad; ?></td>
                            <td class="text-right">
                                <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('invoice_groups/form/' . $invoice_group->invoice_group_id); ?>"
                                   title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>

                                <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('invoice_groups/delete/' . $invoice_group->invoice_group_id); ?>"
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