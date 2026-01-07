<header class="header">
    <div class="navigation-trigger" data-ma-action="aside-open" data-ma-target=".sidebar">
        <div class="navigation-trigger__inner">
            <i class="navigation-trigger__line"></i>
            <i class="navigation-trigger__line"></i>
            <i class="navigation-trigger__line"></i>
        </div>
    </div>

    <div class="header__logo hidden-sm-down">
        <h1>
            <a href="<?= base_url(); ?>">
                <?php
                if ($this->mdl_settings->setting('custom_title') != '') {
                    echo $this->mdl_settings->setting('custom_title');
                } else {
                    echo 'smartBilling';
                } ?>
            </a>
        </h1>
    </div>

    <div class="header__logo hidden-sm-up">
        <?php
        if ($this->mdl_settings->setting('custom_title') != '') {
            echo $this->mdl_settings->setting('custom_title');
        } else {
            echo 'smartBilling';
        } ?>
    </div>

    <?php
    $this->load->helper('menu_helper');
    $menu_items = getGuestMenuItems();
    ?>

    <ul class="top-nav">
        <?php
        foreach($menu_items as $menu_item){
        ?>
            <li class="hidden-md-down custom-top-menu">
                <a href="<?= $menu_item['url']; ?>" class="" data-toggle="tooltip" title="<?= $menu_item['label']; ?>">
                    <i class="<?= $menu_item['icon']; ?>"></i> <?= $menu_item['label']; ?>
                </a>
            </li>
        <?php
        }
        ?>
        <li class="border-left border-light">
            <a href="<?php echo site_url('sessions/logout'); ?>" class="" data-toggle="tooltip" title="<?php echo lang('logout'); ?>">
                <i class="zmdi zmdi-power-off"></i>
            </a>
        </li>
    </ul>
</header>