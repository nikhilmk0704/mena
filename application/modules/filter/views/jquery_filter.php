<script type="text/javascript">

    var delay = (function () {
        var timer = 0;
        return function (callback, ms) {
            clearTimeout(timer);
            timer = setTimeout(callback, ms);
        };
    })();

    $(function () {

        $('#filter').on('keyup', function () {
            delay(function () {
                pageLoader.show();
                $.post('<?php echo site_url('filter/ajax/' . $filter_method); ?>',
                    {
                        filter_query: $('#filter').val()
                    }, function (data) {
                        pageLoader.hide();
                        $('#filter_results').html(data);
                    });
            }, 1000);

        });

    });

</script>