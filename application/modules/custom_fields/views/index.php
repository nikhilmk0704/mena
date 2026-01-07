<?php
$this->pageTitle = lang('custom_fields');
?>

<div class="card">
    <div class="card-header text-right">
        <?php echo pager(site_url('custom_fields/index'), 'mdl_custom_fields'); ?>

        <a class="btn btn-primary" href="<?php echo site_url('custom_fields/form'); ?>">
            <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
        </a>
    </div>
    <div class="card-body">
        <div id="filter_results">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed table-hover table-sm">

                    <thead class="thead-dark">
                    <tr>
                        <th><?php echo lang('table'); ?></th>
                        <th><?php echo lang('label'); ?></th>
                        <th><?php echo lang('column'); ?></th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($custom_fields as $custom_field) { ?>
                        <tr>
                            <td><?php echo $custom_field->custom_field_table; ?></td>
                            <td><?php echo $custom_field->custom_field_label; ?></td>
                            <td><?php echo $custom_field->custom_field_column; ?></td>
                            <td class="text-right">
                                <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('custom_fields/form/' . $custom_field->custom_field_id); ?>"
                                   title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>

                                <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('custom_fields/delete/' . $custom_field->custom_field_id); ?>"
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
