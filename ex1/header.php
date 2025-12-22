<html>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<title><?php bloginfo('name'); ?><?php wp_title( '|', true, 'left' ); ?></title>
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="mask-icon" href="/safari-pinned-tab.svg" color="#ffffff">
<meta name="msapplication-TileColor" content="#a81d42">
<meta name="theme-color" content="#ffffff">

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
<?php wp_head();  ?>
</head>
<body>
	<header class="header" id="header">
		<div class="container">
			<div class="header__content">
				<svg class="top__sandwich icn icn-menu">
					<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/sprite/sprite.svg#menu"></use>
				</svg>

				<a aria-current="page" href="/" class="header__logo">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg">
				</a>

				<?php
				wp_nav_menu( [
					'theme_location' => 'top',
					'depth'          => 3,
					'container'      => false,
					'fallback_cb'    => false,
					'echo'           => true,
					'walker'         => new Nav_Menu_Walker(),
					'bem_block'      => 'menu',
					'type'           => 'top',
					'items_wrap'     => '<ul class="menu menu--top">%3$s</ul>',
				] );
				?>

				<a href="/registration/" class="btn bnn--primary">Sign In</a>
			</div>
		</div>
	</header>

