<?php
$this->pageTitle = lang('families');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="text-right">
                    <?php echo pager(site_url('families/index'), 'mdl_families'); ?>

                    <a class="create-family btn btn-primary" href="<?php echo site_url('families/form'); ?>">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
                                <th><?php echo lang('family_name'); ?></th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($families as $family) { ?>
                                <tr>
                                    <td><?php echo $family->family_name; ?></td>
                                    <td class="text-right">
                                        <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('families/form/' . $family->family_id); ?>"
                                           title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>
                                        <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('families/delete/' . $family->family_id); ?>"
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
    </div>
</div>