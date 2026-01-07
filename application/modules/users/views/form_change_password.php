<?php
$this->pageTitle = lang('change_password');
?>
<div class="row">
    <div class="col-sm-4 offset-sm-4">
        <form method="post" class="form-horizontal">
            <div class="card">
                <div class="card-header text-right">
                    <?php $this->layout->load_view('layout/header_buttons'); ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="password" name="user_password" id="user_password"
                                       class="form-control">
                                <label><?php echo lang('password'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <input type="password" name="user_passwordv" id="user_passwordv"
                                       class="form-control">
                                <label><?php echo lang('verify_password'); ?></label>
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>