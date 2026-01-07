<header class="header">
    <div class="navigation-trigger hidden-xl-up" data-ma-action="aside-open" data-ma-target=".sidebar">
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

    <?php if (isset($filter_display) and $filter_display == TRUE) { ?>
        <?php $this->layout->load_view('filter/jquery_filter'); ?>
        <form class="search" role="search" onsubmit="return false;">
            <div class="search__inner">
                <input id="filter" type="text" class="search-query form-control search__text"
                       placeholder="<?php echo $filter_placeholder; ?>">
                <i class="zmdi zmdi-search search__helper" data-ma-action="search-close"></i>
            </div>
        </form>
    <?php } ?>

    <ul class="top-nav">
        <li class="hidden-xl-up"><a href="" data-ma-action="search-open"><i class="zmdi zmdi-search"></i></a></li>

        <li class="dropdown header-settings">
            <!-- to add blinking red dot put class: top-nav__notify -->
            <a href="" data-toggle="dropdown" class="">
                <i class="zmdi zmdi-settings" data-toggle="tooltip" title="<?= lang('settings'); ?>"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu--block">
                <div class="listview listview--hover">
                    <div class="listview__scroll scrollbar-inner">
                        <a href="<?= site_url('custom_fields/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-dns mr-2"></i>
                                    <?= lang('custom_fields'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('email_templates/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-email mr-2"></i>
                                    <?= lang('email_templates'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('invoice_groups/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-labels mr-2"></i>
                                    <?= lang('invoice_groups'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('invoices/archive') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-archive mr-2"></i>
                                    <?= lang('invoice_archive'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('payment_methods/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-money mr-2"></i>
                                    <?= lang('payment_methods'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('tax_rates/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-money mr-2"></i>
                                    <?= lang('tax_rates'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('users/index') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-accounts mr-2"></i>
                                    <?= lang('users'); ?>
                                </div>
                            </div>
                        </a>

                        <a href="<?= site_url('settings') ?>" class="listview__item border-dark">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-settings mr-2"></i>
                                    <?= lang('settings'); ?>
                                </div>
                            </div>
                        </a>

                        <?php /** @todo
                        <a href="<?= site_url('import') ?>" class="listview__item">
                            <div class="listview__content">
                                <div class="listview__heading">
                                    <i class="zmdi zmdi-upload mr-2"></i>
                                    <?= lang('import'); ?>
                                </div>
                            </div>
                        </a>
                        */ ?>
                    </div>

                    <div class="p-1"></div>
                </div>
            </div>
        </li>

        <li>
            <a href="<?php echo site_url('sessions/logout'); ?>" class="" data-toggle="tooltip" title="<?php echo lang('logout'); ?>">
                <i class="zmdi zmdi-power-off"></i>
            </a>
        </li>
    </ul>
</header>