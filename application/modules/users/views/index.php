<?php
$this->pageTitle = lang('users');
?>

<div class="card">
    <div class="card-header text-right">
        <?php echo pager(site_url('users/index'), 'mdl_users'); ?>

        <a class="btn btn-primary" href="<?php echo site_url('users/form'); ?>">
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
                        <th><?php echo lang('user_type'); ?></th>
                        <th><?php echo lang('email_address'); ?></th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr>
                            <td><?php echo $user->user_name; ?></td>
                            <td><?php echo $user_types[$user->user_type]; ?></td>
                            <td><?php echo $user->user_email; ?></td>
                            <td class="text-right">
                                <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('users/form/' . $user->user_id); ?>"
                                   title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>

                                <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('users/delete/' . $user->user_id); ?>"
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
