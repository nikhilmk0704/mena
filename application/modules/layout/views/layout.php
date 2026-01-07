<!doctype html>

<!--[if lt IE 7]>
<html class="no-js ie6 oldie" lang="en"> <![endif]-->
<!--[if IE 7]>
<html class="no-js ie7 oldie" lang="en"> <![endif]-->
<!--[if IE 8]>
<html class="no-js ie8 oldie" lang="en"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en"> <!--<![endif]-->

<head>
    <?php
    require_once 'sub_html/head.php';
    require_once 'sub_html/styles.php';
    ?>
</head>

<body data-ma-theme="blue">
    <main class="main">
        <div id="fullpage-loader" class="page-loader" style="display: none;">
            <div class="page-loader__spinner">
                <svg viewBox="25 25 50 50">
                    <circle cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
                </svg>
            </div>
            <div class="page-loader_text animated infinite flash slower"></div>
        </div>

        <?php
        require_once 'sub_html/app_header.php';
        require_once 'sub_html/app_sidebar.php';
        ?>

        <section class="content">
            <header class="content__title">
                <?php if($this->pageTitle){ ?>
                <h1><?= $this->pageTitle; ?></h1>
                <?php } ?>
                <?= $this->pageSubTitle ? '<h3>'.$this->pageSubTitle.'</h3>' : ''; ?>
            </header>

            <div class="main_content">
                <?php require_once 'sub_html/alerts.php'; ?>
                <?php echo $content; ?>
            </div>

            <?php require_once 'sub_html/app_footer.php'; ?>
        </section>
    </main>
<?php
require_once 'sub_html/scripts.php';
require_once 'sub_html/inline_scripts.php';
?>

</body>
</html>
