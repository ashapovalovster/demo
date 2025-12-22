<footer class="footer">
        <div class="container">
            <div class="footer__body">
                <div class="footer__info">
                    <a class="footer__logo" href="/">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-white.png" alt="" width="124" height="30">
                    </a>
                    <p class="footer__suptitle">Позвоните нам по любому вопросу:</p>
                    <a class="footer__phone" href="tel:88002224061"><?php echo get_option('site_phone'); ?></a>
                    <address class="footer__address"><?php echo get_option('site_address'); ?></address>
                    <a class="footer__mail" href="mailto:mailto:<?php echo get_option('site_email'); ?>"><?php echo get_option('site_email'); ?></a>
                </div>

                <div class="footer__col">
                    <?
                    wp_nav_menu( [
                        'theme_location'  => 'bottom',
                        'menu'            => '',
                        'container'       => false,
                        'menu_class'      => 'footer__menu',
                        'echo'            => true,
                        'fallback_cb'     => 'wp_page_menu',
                        'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth'           => 1,
                    ] );
                    ?>
                    <div class="footer__social">
                        <a class="footer__icon" href="<?php echo get_option('site_youtube'); ?>" target="_blank">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/rutube.svg">
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer__copyright">
                ©&nbsp;2010-2024.&nbsp; Европолимер-Трейдинг.&nbsp;<br>Все права защищены.&nbsp;<a href="/personal-data/" target="_blank">Политика обработки персональных данных</a> и <a href="/user-agreement/" target="_blank">пользовательское соглашение</a>.
            </div>
        </div>
        </footer>
    <?php get_template_part( 'inc/sidebar' ); ?>
<?php $current_user = wp_get_current_user(); ?>
<?php if ( $current_user->user_login !== 'mongoose' ) { ?>
    <div class="popup popup--hidden">
        <div class="popup__text">
            <p>Данный сайт использует «cookies» и сведения об устройстве в целях повышения удобства пользования сайтом.</p>
            <p>Продолжая работу с сайтом, вы даете свое согласие на использование файлов «cookie», возможностью рассылки вам уведомлений и принимаете условия наших <a href="/personal-data/" target="_blank">Политики обработки персональных данных</a> и <a href="/user-agreement/" target="_blank">Пользовательского соглашения</a>. </p>
            <p>Если вы не хотите использовать файлы «cookies», измените настройки браузера или покиньте сайт.</p>
        </div>
        <div class="popup__btn">
            <span class="btn">Принимаю</span>
        </div>
    </div>
<?php } else { ?>
    <style>
        body {
          -ms-user-select: inherit;
          -moz-user-select: inherit;
          -webkit-user-select: inherit;
          user-select: inherit;
        }
    </style>
<?php } ?>
    <?php get_template_part( 'inc/scripts' ); ?>
    <?php wp_footer(); ?>
    </body>
</html>