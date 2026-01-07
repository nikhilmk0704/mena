<script type="text/javascript">
    $(function () {
        $('#modal_delete_invoice_confirm').on('click', function () {
            // alert($(this).data('invoice-id'));
            invoice_id = $(this).data('invoice-id');
            window.location = '<?php echo site_url('invoices/delete'); ?>/' + invoice_id;
        });
    });
</script>

<div class="modal fade" id="delete-invoice" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3><?php echo lang('delete_invoice'); ?></h3>
                <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <?php echo lang('delete_invoice_warning'); ?>
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group">
                    <a href="#" id="modal_delete_invoice_confirm" class="btn btn-danger"
                       data-invoice-id="<?php echo $invoice->invoice_id; ?>">
                        <i class="zmdi zmdi-check mr-1"></i>
                        <?php echo lang('confirm_deletion') ?>
                    </a>

                    <a href="#" class="btn btn-success" data-dismiss="modal">
                        <i class="zmdi zmdi-mail-reply mr-1"></i> <?php echo lang('no'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>