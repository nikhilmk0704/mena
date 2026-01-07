<title>
    <?php
    if ($this->mdl_settings->setting('custom_title') != '') {
        echo $this->mdl_settings->setting('custom_title');
    } else {
        echo 'smartBilling';
    } ?>
</title>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="NOINDEX,NOFOLLOW">

<link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/materialadmin/img/favicon.png">
<script src="<?php echo base_url(); ?>assets/materialadmin/vendors/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/materialadmin/vendors/dropzone/dropzone.js"></script>