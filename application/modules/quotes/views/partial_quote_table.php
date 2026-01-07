<div class="table-responsive">
    <table class="table table-bordered table-condensed table-hover table-sm">

        <thead class="thead-dark">
        <tr>
            <th><?php echo lang('status'); ?></th>
            <th><?php echo lang('quote'); ?></th>
            <th><?php echo lang('created'); ?></th>
            <th><?php echo lang('due_date'); ?></th>
            <th><?php echo lang('client_name'); ?></th>
            <th style="text-align: right; padding-right: 25px;"><?php echo lang('amount'); ?></th>
            <th></th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($quotes as $quote) { ?>
            <tr>
                <td>
                    <span
                        class="badge <?php echo $quote_statuses[$quote->quote_status_id]['class']; ?>"><?php echo $quote_statuses[$quote->quote_status_id]['label']; ?></span>
                </td>
                <td>
                    <a href="<?php echo site_url('quotes/view/' . $quote->quote_id); ?>"
                       title="<?php echo lang('edit'); ?>">
                        <?php echo $quote->quote_number; ?>
                    </a>
                </td>
                <td>
                    <?php echo date_from_mysql($quote->quote_date_created); ?>
                </td>
                <td>
                    <?php echo date_from_mysql($quote->quote_date_expires); ?>
                </td>
                <td>
                    <a href="<?php echo site_url('clients/view/' . $quote->client_id); ?>"
                       title="<?php echo lang('view_client'); ?>">
                        <?php echo $quote->client_name; ?>
                    </a>
                </td>
                <td style="text-align: right; padding-right: 25px;">
                    <?php echo format_currency($quote->quote_total); ?>
                </td>
                <td class="text-right">
                    <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                    <div class="dropdown-menu grid-action" x-placement="bottom-start">
                        <a class="dropdown-item" href="<?php echo site_url('quotes/view/' . $quote->quote_id); ?>">
                            <i class="zmdi zmdi-edit mr-2"></i> <?= lang('edit'); ?></a>
                        <a target="_blank" class="dropdown-item" href="<?php echo site_url('quotes/generate_pdf/' . $quote->quote_id); ?>">
                            <i class="zmdi zmdi-print mr-2"></i> <?= lang('download_pdf'); ?></a>
                        <a class="dropdown-item" href="<?php echo site_url('mailer/quote/' . $quote->quote_id); ?>">
                            <i class="zmdi zmdi-email mr-2"></i> <?= lang('send_email'); ?></a>
                        <a class="dropdown-item text-danger" href="<?php echo site_url('quotes/delete/' . $quote->quote_id); ?>" onclick="return confirm('<?php echo lang('delete_quote_warning'); ?>');">
                            <i class="zmdi zmdi-delete mr-2"></i> <?= lang('delete'); ?></a>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>