<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>
        <?php
        if ($this->mdl_settings->setting('custom_title') != '') {
            echo $this->mdl_settings->setting('custom_title');
        } else {
            echo 'smartBilling';
        } ?>
    </title>

    <!-- Vendor styles -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/materialadmin/vendors/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/materialadmin/vendors/animate.css/animate.min.css">

    <!-- App styles -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/materialadmin/css/app.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/materialadmin/css/custom.css">
</head>

<body data-ma-theme="blue">
<div class="login">

    <!-- Forgot Password -->
    <div class="login__block" id="l-forget-password" style="display: block">
        <div class="login__block__header palette-Purple bg">
            <img src="<?= base_url(); ?>assets/materialadmin/img/logo_400x200.png" />
        </div>

        <div class="login__block__body text-left">
            <?php require_once 'application/modules/layout/views/sub_html/alerts.php'; ?>

            <form class="form-horizontal" method="post" action="<?php echo base_url(); ?>sessions/passwordreset/">
                <h5 class="m-0"><?php echo lang('set_new_password'); ?></h5>

                <div class="form-group form-group--float mt-4">
                    <input type="password" name="new_password" id="new_password" class="form-control">
                    <label><?php echo lang('new_password'); ?></label>
                    <i class="form-group__bar"></i>
                </div>
                <input name="user_id" value="<?php echo $user_id; ?>" type="hidden">

                <button type="submit" name="btn_new_password" value="<?php echo lang('set_new_password'); ?>" class="btn btn-primary btn-block mt-4"><i class="zmdi zmdi-check mr-2"></i> <?php echo lang('set_new_password'); ?></button>
            </form>
        </div>
    </div>
</div>

<!-- Javascript -->
<!-- Vendors -->
<script src="<?php echo base_url(); ?>assets/materialadmin/vendors/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/materialadmin/vendors/popper.js/popper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/materialadmin/vendors/bootstrap/js/bootstrap.min.js"></script>

<!-- App functions and actions -->
<script src="<?php echo base_url(); ?>assets/materialadmin/js/app.min.js"></script>
<script src="<?php echo base_url(); ?>assets/materialadmin/js/custom.js"></script>

<script type="text/javascript">
    $(function () {
        $('#new_password').focus();
    });
</script>

</body>
</html>