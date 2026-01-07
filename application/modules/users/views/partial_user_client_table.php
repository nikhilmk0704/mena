<div class="table-responsive mt-3">
    <table class="table table-bordered table-sm">

        <thead class="thead-dark">
        <tr>
            <th><?php echo lang('client'); ?></th>
            <th><?php echo lang('options'); ?></th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($user_clients as $user_client) { ?>
            <tr>
                <td><?php echo $user_client->client_name; ?></td>
                <td class="text-right">
                    <?php if ($id) { ?>
                        <a class="btn btn-sm btn-danger"
                           href="<?php echo site_url('users/delete_user_client/' . $id . '/' . $user_client->user_client_id); ?>">
                            <i class="zmdi zmdi-close"></i>
                        </a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>