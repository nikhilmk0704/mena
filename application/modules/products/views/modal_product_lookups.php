<script type="text/javascript">
    $(function () {
        // Display the create invoice modal
        $('#modal-choose-items').modal('show');

        setTimeout(function(){
            refreshTooltip();
        },500);

        // Creates the invoice
        $('.select-items-confirm').on('click', function () {
            var product_ids = [];

            $("input[name='product_ids[]']:checked").each(function () {
                product_ids.push(parseInt($(this).val()));
            });

            $.post("<?php echo site_url('products/ajax/process_product_selections'); ?>", {
                product_ids: product_ids
            }, function (data) {
                items = JSON.parse(data);

                for (var key in items) {
                    // Set default tax rate id if empty
                    if (!items[key].tax_rate_id) items[key].tax_rate_id = 0;

                    if ($('#item_table tbody:last input[name=item_name]').val() !== '') {
                        $('#new_row').clone().appendTo('#item_table').removeAttr('id').addClass('item').show();
                    }
                    $('#item_table tbody:last input[name=item_name]').val(items[key].product_name);
                    $('#item_table tbody:last textarea[name=item_description]').val(items[key].product_description);
                    $('#item_table tbody:last input[name=item_price]').val(items[key].product_price);
                    $('#item_table tbody:last input[name=item_quantity]').val('1');
                    $('#item_table tbody:last select[name=item_tax_rate_id]').val(items[key].tax_rate_id);
                    scrollTo('#item_table tr:last');

                    $('#modal-choose-items').modal('hide');
                }
            });
        });

        // Toggle checkbox when click on row
        $('#products_table tr').on('click', function (event) {
            if (event.target.type !== 'checkbox') {
                $(':checkbox', this).trigger('click');
            }
        });

        // Filter on search button click
        $('#filter-button').on('click', function () {
            products_filter();
        });

        // Filter on family dropdown change
        $("#filter_family").change(function () {
            products_filter();
        });

        // Filter products
        function products_filter() {
            var filter_family = $('#filter_family').val();
            var filter_product = $('#filter_product').val();
            var lookup_url = "<?php echo site_url('products/ajax/modal_product_lookups'); ?>/";
            lookup_url += Math.floor(Math.random() * 1000) + '/?';

            if (filter_family) {
                lookup_url += "&filter_family=" + filter_family;
            }

            if (filter_product) {
                lookup_url += "&filter_product=" + filter_product;
            }

            // refresh modal
            $('#modal-choose-items').modal('hide');
            setTimeout(function(){
                $('#modal-placeholder').load(lookup_url);
            },500);
        }
    });
</script>

<div class="modal fade" id="modal-choose-items" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('add_product'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="fa fa-close"></i></a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <?php /*
                        <div class="col-sm-4">
                            <div class="form-group filter-form">
                                <!-- ToDo
					<select name="filter_family" id="filter_family" class="form-control">
						<option value=""><?php echo lang('any_family'); ?></option>
						<?php foreach ($families as $family) { ?>
						<option value="<?php echo $family->family_id; ?>"
							<?php if (isset($filter_family) && $family->family_id == $filter_family) {
                                    echo ' selected="selected"';
                                } ?>><?php echo $family->family_name; ?></option>
						<?php } ?>
					</select>
					-->
                            </div>
                        </div>
                        */ ?>

                        <div class="col-sm-7">
                            <div class="form-group form-group--float">
                                <label><?php echo lang('product_name'); ?></label>
                                <input type="text" class="form-control" name="filter_product" id="filter_product"
                                       value="<?php echo $filter_product ?>">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-1 pt-4">
                            <button type="button" id="filter-button"
                                    class="btn btn-primary font-weight-bolder" data-toggle="tooltip" title="<?= lang('search_product'); ?>"><i class="zmdi zmdi-search"></i></button>

                            <!-- ToDo
                            <button type="button" id="reset-button" class="btn btn-default">
                                <?php //echo lang('reset'); ?>
                            </button>
                            -->
                        </div>

                        <?php /*
                        <div class="col-xs-4 text-right">
                            <div class="btn-group">
                                <button class="btn btn-danger" type="button" data-dismiss="modal">
                                    <i class="fa fa-times"></i>
                                    <?php echo lang('cancel'); ?>
                                </button>
                                <button class="select-items-confirm btn btn-success" type="button">
                                    <i class="fa fa-check"></i>
                                    <?php echo lang('submit'); ?>
                                </button>
                            </div>
                        </div>
                        */ ?>
                    </div>
                    <br/>

                    <div class="table-responsive">
                        <table id="products_table" class="table table-bordered table-striped table-condensed table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th>&nbsp;</th>
                                <th><?php echo lang('product_sku'); ?></th>
                                <th><?php echo lang('family_name'); ?></th>
                                <th><?php echo lang('product_name'); ?></th>
                                <th><?php echo lang('product_description'); ?></th>
                                <th class="text-right"><?php echo lang('product_price'); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($products as $product) { ?>
                                <tr>
                                    <td class="text-left">
                                        <input type="checkbox" name="product_ids[]"
                                               value="<?php echo $product->product_id; ?>">
                                    </td>
                                    <td nowrap class="text-left">
                                        <b><?php echo $product->product_sku; ?></b>
                                    </td>
                                    <td>
                                        <b><?php echo $product->family_name; ?></b>
                                    </td>
                                    <td>
                                        <b><?php echo $product->product_name; ?></b>
                                    </td>
                                    <td>
                                        <?php echo nl2br($product->product_description); ?>
                                    </td>
                                    <td class="text-right">
                                        <?php echo format_currency($product->product_price); ?>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="zmdi zmdi-mail-reply mr-1"></i>
                            <?php echo lang('cancel'); ?>
                        </button>
                        <button class="select-items-confirm btn btn-success" type="button">
                            <i class="zmdi zmdi-check mr-1"></i>
                            <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>