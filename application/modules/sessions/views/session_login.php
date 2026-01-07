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

    <!-- Login -->
    <div class="login__block active" id="l-login">
        <div class="login__block__header">
            <h4 style="color:#ffffff;">Mena Tyre Crafts</h4>
            <!-- <img src="<?= base_url(); ?>assets/materialadmin/img/logo_400x200.png" /> -->
        </div>

        <div class="login__block__body text-left">
            <?php require_once 'application/modules/layout/views/sub_html/alerts.php'; ?>

            <form class="form-horizontal" method="post" action="<?php echo site_url($this->uri->uri_string()); ?>">
                <div class="form-group form-group--float">
                    <input type="text" name="email" id="email" class="form-control">
                    <label><?php echo lang('email'); ?></label>
                    <i class="form-group__bar"></i>
                </div>

                <div class="form-group form-group--float">
                    <input type="password" name="password" id="password" class="form-control">
                    <label><?php echo lang('password'); ?></label>
                    <i class="form-group__bar"></i>
                </div>

                <div class="row mt-4">
                    <div class="col-sm-12">
                        <button value="<?php echo lang('login'); ?>" name="btn_login" type="submit" class="btn btn-primary btn-block"><i class="zmdi zmdi-sign-in mr-2"></i> <?php echo lang('login'); ?></button>
                    </div>
                    <div class="col-sm-12 text-right pt-3">
                        <a class="link-fp text-dark" href="<?= site_url('sessions/passwordreset'); ?>"><?php echo lang('forgot_your_password'); ?></a>
                    </div>
                </div>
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
        $('#email').focus();
    });
</script>

</body>
</html>