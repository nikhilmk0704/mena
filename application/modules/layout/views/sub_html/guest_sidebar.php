<?php
$this->load->helper('menu_helper');
$menus = getGuestMenuItems();
?>

<aside class="sidebar sidebar--hidden">
    <div class="scrollbar-inner">
        <div class="user">
            <div class="user__info">
                <img class="user__img" src="<?= base_url(); ?>/assets/materialadmin/demo/img/contacts/user_empty.png" alt="">
                <div>
                    <div class="user__name">Welcome!</div>
                    <div class="user__email"><?= $this->session->userdata['user_name']; ?></div>
                </div>
            </div>
        </div>
        <ul class="navigation">
            <?php
            foreach($menus as $menu){
            ?>
                <li class="<?= !empty($menu['items']) ? 'navigation__sub' : ''; ?>">
                    <a href="<?= $menu['url']; ?>"><i class="<?= $menu['icon']; ?>"></i> <?= $menu['label']; ?></a>

                    <?php if(!empty($menu['items'])){ ?>
                        <ul>
                        <?php
                        foreach($menu['items'] as $item){
                            $html_options = '';
                            if(!empty($item['htmlOptions'])){
                                foreach($item['htmlOptions'] as $attr => $val){
                                    $html_options .= $attr.' = "'.$val.'" ';
                                }
                            }
                        ?>
                            <li>
                                <a href="<?= $item['url'] ?>" <?= $html_options; ?>>
                                    <?php if(!empty($item['icon'])){ ?>
                                        <i class="<?= $item['icon']; ?> mr-2"></i>
                                    <?php } ?>
                                    <?= $item['label']; ?>
                                </a>
                            </li>
                        <?php } ?>
                        </ul>
                    <?php } ?>
                </li>
            <?php
            }
            ?>
        </ul>
    </div>
</aside>