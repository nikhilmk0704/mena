<?php
$this->pageTitle = lang('add_family');
?>
<form method="post" class="form-horizontal">

    <div class="row">
        <div class="col-sm-4 offset-sm-4">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>
                <div class="card-body">
                    <input class="hidden" name="is_update" type="hidden"
                        <?php if ($this->mdl_families->form_value('is_update')) {
                            echo 'value="1"';
                        } else {
                            echo 'value="0"';
                        } ?>
                    >

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="text" name="family_name" id="family_name" class="form-control"
                                       value="<?php echo $this->mdl_families->form_value('family_name'); ?>">
                                <label for="family_name" class="control-label">
                                    <?php echo lang('family_name'); ?>:
                                </label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>