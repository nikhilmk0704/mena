<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped table-sm">
        <thead class="thead-dark">
        <tr>
            <th><?php echo lang('client_name'); ?></th>
            <th><?php echo lang('email_address'); ?></th>
            <th><?php echo lang('phone_number'); ?></th>
            <th style="text-align: right;"><?php echo lang('balance'); ?></th>
            <th class="text-center"><?php echo lang('active'); ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($records as $client) { ?>
            <tr>
                <td><?php echo anchor('clients/view/' . $client->client_id, $client->client_name); ?></td>
                <td><?php echo $client->client_email; ?></td>
                <td><?php echo(($client->client_phone ? $client->client_phone : ($client->client_mobile ? $client->client_mobile : ''))); ?></td>
                <td style="text-align: right;"><?php echo format_currency($client->client_invoice_balance); ?></td>
                <td class="text-center"><?php echo ($client->client_active) ? '<span class="badge badge-success">'.lang('yes').'</span>' : '<span class="badge badge-danger">'.lang('no').'</span>'; ?></td>
                <td class="text-right">
                    <button type="button" data-toggle="dropdown" class="btn btn-sm btn-primary" aria-expanded="false"><?php echo lang('options'); ?> <i class="zmdi zmdi-caret-down ml-2"></i></button>
                    <div class="dropdown-menu grid-action" x-placement="bottom-start">
                        <a class="dropdown-item" href="<?php echo site_url('clients/view/' . $client->client_id); ?>">
                            <i class="zmdi zmdi-search mr-2"></i> <?= lang('view'); ?></a>
                        <a class="dropdown-item" href="<?php echo site_url('clients/form/' . $client->client_id); ?>">
                            <i class="zmdi zmdi-edit mr-2"></i> <?= lang('edit'); ?></a>
                        <a class="dropdown-item client-create-quote" data-client-name="<?php echo $client->client_name; ?>" href="#">
                            <i class="zmdi zmdi-plus-circle mr-2"></i> <?= lang('create_quote'); ?></a>
                        <a class="dropdown-item client-create-invoice" data-client-name="<?php echo $client->client_name; ?>" href="#">
                            <i class="zmdi zmdi-shopping-cart-add mr-2"></i> <?= lang('create_invoice'); ?></a>

                        <a class="dropdown-item text-danger" href="<?php echo site_url('clients/delete/' . $client->client_id); ?>" onclick="return confirm('<?php echo lang('delete_client_warning'); ?>');">
                            <i class="zmdi zmdi-delete mr-2"></i> <?= lang('delete'); ?></a>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>