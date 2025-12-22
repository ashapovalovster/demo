<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="apple-touch-icon" sizes="152x152" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <?php
    $Path=$_SERVER['REQUEST_URI'];
    $URI=get_site_url().$Path;
    if(is_single() || is_page()){
        $title = get_post_meta(get_the_ID(), "meta-title", true);
    }
    elseif(is_category()){
        $cat_term = 'category_'.$wp_query->get_queried_object_id();
        $title =  get_field("meta-title", $cat_term);
        $description = get_field("meta-description", $cat_term);
    }
    $description = get_bloginfo( 'description' );
    $title = get_bloginfo( 'name');
    if ( has_post_thumbnail() ) :
        $post_thumbnail_url = get_the_post_thumbnail_url($id, 'large');
    endif;
    if(!isset($post_thumbnail_url) || $post_thumbnail_url==''){
        $post_thumbnail_url = get_template_directory_uri() . '/assets/img/default_post_thumbnail.jpg';
    }

    ?>
    <title><?php bloginfo('name'); ?><?php wp_title( '|', true, 'left' ); ?></title>

    <meta property="og:image"         content="<?php echo $post_thumbnail_url;?>" />

    <?php
    if (strpos($_SERVER['REQUEST_URI'], '/news/page/') !== false) {
        echo '<link rel="canonical" href="https://europolymer-trading.ru/news/" />';
    }

    if (is_post_type_archive('news') || is_page('news')) {
        echo '<meta name="description" content="&#12304; Новости &#12305; компании «Европолимер-Трейдинг» &#9989; Заходите и читайте! &#10148; 36+ лет на рынке! &#10148; 300+ постоянных покупателей! " />' . "\n";
    }
    ?>

    <?php wp_head(); ?>
</head>
<body>
    <header class="header <? if ( !$args['borderOff'] ) echo 'header--bordered'; ?>">
        <div class="navbar-wrap">
            <nav class="navbar">
                <div class="navbar__container container">
                        <div class="navbar__panel">
                            <button class="navbar__toggle jsMenuToggle"><span></span></button>
                            <a class="navbar__logo" href="/">
                                <span class="navbar__logo-wrapper navbar__logo-wrapper--1"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="" width="124"></span>
                                <span class="navbar__logo-wrapper navbar__logo-wrapper--2"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="" width="124"></span>
                            </a>
                        </div>
                        <?php
                        wp_nav_menu( [
                            'theme_location' => 'top',
                            'depth'          => 2,
                            'container'      => false,
                            'fallback_cb'    => false,
                            'echo'           => true,
                            'walker'         => new Polimer_Walker_Nav_Menu(),
                            'bem_block'      => 'nav',
                            'items_wrap'     => '<ul class="nav navbar__nav nav--header">%3$s</ul>',
                        ] );
                        ?>
                        <?php $tel = get_option('site_phone'); ?>
                        <div class="navbar__contact">
                            <a class="navbar__email" href="mailto:mailto:<?php echo get_option('site_email'); ?>"><?php echo get_option('site_email'); ?></a>
                            <a class="navbar__phone" href="tel:<?echo preg_replace('/[^0-9]/', '', $tel);?>"><?php echo $tel; ?></a>
                        </div>
                </div>
            </nav>
        </div>
    </header>