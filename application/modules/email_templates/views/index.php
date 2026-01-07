<?php
$this->pageTitle = lang('email_templates');
?>

<div class="card">
    <div class="card-header text-right">
        <?php echo pager(site_url('email_templates/index'), 'mdl_email_templates'); ?>

        <a class="btn btn-primary" href="<?php echo site_url('email_templates/form'); ?>">
            <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
        </a>
    </div>
    <div class="card-body">
        <div id="filter_results">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed table-hover table-sm">

                    <thead class="thead-dark">
                    <tr>
                        <th><?php echo lang('title'); ?></th>
                        <th><?php echo lang('type'); ?></th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($email_templates as $email_template) { ?>
                        <tr>
                            <td><?php echo $email_template->email_template_title; ?></td>
                            <td><?php echo lang($email_template->email_template_type); ?></td>
                            <td class="text-right">
                                <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('email_templates/form/' . $email_template->email_template_id); ?>"
                                   title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>

                                <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('email_templates/delete/' . $email_template->email_template_id); ?>"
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
