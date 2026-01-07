<?php
$this->pageTitle = lang('products');
?>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="text-right">
                    <?php echo pager(site_url('products/index'), 'mdl_products'); ?>

                    <a class="create-product btn btn-primary" href="<?php echo site_url('products/form'); ?>">
                        <i class="zmdi zmdi-plus mr-1"></i> <?php echo lang('new'); ?>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="filter_results">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed table-hover table-sm">

                            <thead class="thead-dark">
                            <tr>
                                <th><?php echo lang('family'); ?></th>
                                <th><?php echo lang('product_sku'); ?></th>
                                <th><?php echo lang('product_name'); ?></th>
                                <th><?php echo lang('product_description'); ?></th>
                                <th><?php echo lang('product_price'); ?></th>
                                <th><?php echo lang('tax_rate'); ?></th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($products as $product) { ?>
                                <tr>
                                    <td><?php echo $product->family_name; ?></td>
                                    <td><?php echo $product->product_sku; ?></td>
                                    <td><?php echo $product->product_name; ?></td>
                                    <td><?php echo nl2br($product->product_description); ?></td>
                                    <td><?php echo format_currency($product->product_price); ?></td>
                                    <td><?php echo ($product->tax_rate_id) ? $product->tax_rate_name : lang('none'); ?></td>
                                    <td class="text-right">
                                        <a data-toggle="tooltip" class="btn btn-sm btn-primary mr-2" href="<?php echo site_url('products/form/' . $product->product_id); ?>"
                                           title="<?php echo lang('edit'); ?>"><i class="zmdi zmdi-edit fa-margin"></i></a>
                                        <a data-toggle="tooltip" class="btn btn-sm btn-danger"  href="<?php echo site_url('products/delete/' . $product->product_id); ?>"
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
    </div>
</div>