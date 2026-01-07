<script type="text/javascript">
    Dropzone.autoDiscover = false;

    $(function () {
        $('.nav-tabs').tab();
        $('.tip').tooltip();

        //$('body').on('focus', ".datepicker", function () {
        //    $(this).datepicker({
        //        autoclose: true,
        //        format: '<?php //echo date_format_datepicker(); ?>//',
        //        language: '<?php //echo lang('cldr'); ?>//',
        //        weekStart: '<?php //echo $this->mdl_settings->setting('first_day_of_week'); ?>//'
        //    });
        //});

        $('body').on('focus', ".datepicker", function () {
            $(this).flatpickr({
                dateFormat: '<?php echo date_format_flatpicker(); ?>',
                locale: '<?php echo lang('cldr'); ?>',
            });
        });

        $('.create-invoice').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_create_invoice'); ?>");
        });

        $('.create-quote').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('quotes/ajax/modal_create_quote'); ?>");
        });

        $('#btn_quote_to_invoice').on('click', function () {
            quote_id = $(this).data('quote-id');
            $('#modal-placeholder').load("<?php echo site_url('quotes/ajax/modal_quote_to_invoice'); ?>/" + quote_id);
        });

        $('#btn_copy_invoice').on('click', function () {
            invoice_id = $(this).data('invoice-id');
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_copy_invoice'); ?>", {invoice_id: invoice_id});
        });

        $('#btn_create_credit').on('click', function () {
            invoice_id = $(this).data('invoice-id');
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_create_credit'); ?>", {invoice_id: invoice_id});
        });

        $('#btn_copy_quote').on('click', function () {
            quote_id = $(this).data('quote-id');
            $('#modal-placeholder').load("<?php echo site_url('quotes/ajax/modal_copy_quote'); ?>", {quote_id: quote_id});
        });

        $('.client-create-invoice').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_create_invoice'); ?>", {
                client_name: $(this).data('client-name')
            });
        });
        $('.create-invoice-mena').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('invoices/ajax/modal_create_invoice_mena'); ?>", {
                client_name: $(this).data('client-name')
            });
        });
        $('.client-create-quote').on('click', function () {
            $('#modal-placeholder').load("<?php echo site_url('quotes/ajax/modal_create_quote'); ?>", {
                client_name: $(this).data('client-name')
            });
        });

        $(document).on('click', '.invoice-add-payment', function () {
            invoice_id = $(this).data('invoice-id');
            invoice_balance = $(this).data('invoice-balance');
            invoice_payment_method = $(this).data('invoice-payment-method');
            $('#modal-placeholder').load("<?php echo site_url('payments/ajax/modal_add_payment'); ?>", {
                invoice_id: invoice_id,
                invoice_balance: invoice_balance,
                invoice_payment_method: invoice_payment_method
            });
        });
    });

</script>