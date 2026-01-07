<div class="row">
    <div class="col-sm-6">
        <h4 class="card-body__title mb-4"><?php echo lang('contact_information'); ?></h4>

        <ul class="icon-list">
            <li><i class="zmdi zmdi-phone"></i> <?php echo $client->client_phone; ?></li>
            <li><i class="zmdi zmdi-smartphone-android"></i> <?php echo $client->client_mobile; ?></li>
            <li><i class="zmdi zmdi-print"></i> <?php echo $client->client_fax; ?></li>
            <li><i class="zmdi zmdi-email"></i> <?php echo $client->client_email; ?></li>
            <li><i class="zmdi zmdi-globe"></i> <?php echo $client->client_web; ?></li>
        </ul>
    </div>

    <div class="col-sm-6">
        <h4 class="card-body__title mb-4"><?php echo lang('tax_information'); ?></h4>

        <ul class="icon-list">
            <li><?php echo lang('vat_id'); ?> : <?php echo $client->client_vat_id; ?></li>
            <li><?php echo lang('tax_code'); ?> : <?php echo $client->client_tax_code; ?></li>
        </ul>
    </div>
</div>

<div class="row mt-4">
    <div class="col-sm-12">
        <h4 class="card-body__title mb-4"><?php echo lang('custom_fields'); ?></h4>

        <table class="table table-condensed table-striped">
            <?php foreach ($custom_fields as $custom_field) { ?>
                <tr>
                    <td><?php echo $custom_field->custom_field_label ?></td>
                    <td><?php echo $client->{$custom_field->custom_field_column}; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<hr />

<div class="row">
    <div class="col-sm-12">
        <h4 class="card-body__title mb-4"><?php echo lang('notes'); ?></h4>

        <div id="notes_list">
            <?php echo $partial_notes; ?>
        </div>

        <div class="card bg-light">
            <div class="card-body">
                <form>
                    <div class="form-group">
                        <input type="hidden" name="client_id" id="client_id"
                               value="<?php echo $client->client_id; ?>">
                        <textarea id="client_note" class="form-control" rows="1" placeholder="<?php echo lang('add_notes'); ?>"></textarea>
                        <i class="form-group__bar"></i>
                    </div>

                    <input type="button" id="save_client_note" class="btn btn-primary mt-2"
                           value="<?php echo lang('add_notes'); ?>">
                </form>
            </div>
        </div>
    </div>
</div>