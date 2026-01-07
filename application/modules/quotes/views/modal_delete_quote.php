<script type="text/javascript">
    $(function () {
        $('#modal_delete_quote_confirm').on('click', function () {
            quote_id = $(this).data('quote-id');
            window.location = '<?php echo site_url('quotes/delete'); ?>/' + quote_id;
        });
    });
</script>

<div class="modal fade" id="delete-quote" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3><?php echo lang('delete_quote'); ?></h3>
                <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <?php echo lang('delete_quote_warning'); ?>
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group">
                    <a href="#" id="modal_delete_quote_confirm" class="btn btn-danger"
                       data-quote-id="<?php echo $quote->quote_id; ?>">
                        <i class="zmdi zmdi-check mr-1"></i> <?php echo lang('yes'); ?>
                    </a>
                    <a href="#" class="btn btn-success" data-dismiss="modal">
                        <i class="zmdi zmdi-mail-reply mr-1"></i> <?php echo lang('no'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>