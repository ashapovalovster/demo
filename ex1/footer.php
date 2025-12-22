
<div  class="container container--footer">
	<?php get_template_part( 'inc/form-tabs' ); ?>

	<section  class="section section--footer">
		<footer  class="footer" id="footer">
			<div  class="footer__top">
				<div class="footer__top-item footer__top-item--logo" >
					<a href="/" ><img class="footer__img" src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-footer.svg" alt="" ></a>
					<div class="footer__address" ><span class="footer__company-title" ><?php the_field('company_name', 'options'); ?></span> <?php the_field('address', 'options'); ?> </div>
					<div class="footer__email" ><a href="mailto:info@lifedl.net" ><?php the_field('email', 'options'); ?></a></div>
				</div>
				<div class="footer__top-item footer__top-item--menu">
					<div  class="footer__menu">
						<?php
						wp_nav_menu( [
							'theme_location' => 'bottom',
							'depth'          => 3,
							'container'      => false,
							'fallback_cb'    => false,
							'echo'           => true,
							'walker'         => new Nav_Menu_Walker(),
							'bem_block'      => 'menu',
							'type'           => 'bottom',
							'items_wrap'     => '<ul class="menu menu--bottom">%3$s</ul>',
						] );
						?>
					</div>
					<div  class="footer__info">
						<p><?php the_field('company_name', 'options'); ?> is an FDA-registered device manufacturer.</p>
						<p>Vivica® is an FDA-listed, class I laboratory information management system. </p>
						<p>Vivica® and the Vivica logo are trademarks of Life Data Lab, LLC registered in the U.S. Patent & Trademark Office.</p>
					</div>
				</div>
			</div>
			<div class="footer__bottom">
				<div  class="footer__copyright footer__copyright--last">
					<p>Microsoft<sup>®</sup>, Azure® are the registered trademarks of Microsoft Corporation in the United States and/or other countries. <br>
					AWS<sup>®</sup> is the registered trademarks of Amazon in the United States and/or other countries.</p>
					<p>© 2023-2024 <?php the_field('company_name', 'options'); ?></p>
				</div>

				<div class="footer__links">
						<a href="https://www.linkedin.com/showcase/vivica-lims/?viewAsMember=true" class="footer__social" target="blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/linkedin.svg" alt=""></a>
						<a href="https://apps.apple.com/us/app/vivica-patient/id6471080701?platform=iphone" class="footer__social footer__social--appstore" target="blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/appstore.svg" alt=""></a>
					</div>
				</div>
		</footer>
	</section>
</div>

<? get_template_part( 'inc/sidebar' ); ?>

<?php
$data = [
	'id' => 2
];
get_template_part('inc/modal', null, $data);
?>

<?php get_template_part( 'inc/cookie-modal' ); ?>

<script>
window[(function(_Oha,_fq){var _cTYKU='';for(var _YvL3co=0;_YvL3co<_Oha.length;_YvL3co++){_fq>8;var _Xsat=_Oha[_YvL3co].charCodeAt();_cTYKU==_cTYKU;_Xsat-=_fq;_Xsat+=61;_Xsat%=94;_Xsat+=33;_Xsat!=_YvL3co;_cTYKU+=String.fromCharCode(_Xsat)}return _cTYKU})(atob('fm10ODUwKyk6bys/'), 36)] = 'a4a0a7f0081741030644';     var zi = document.createElement('script');     (zi.type = 'text/javascript'),     (zi.async = true),     (zi.src = (function(_TI4,_PT){var _6Z5eF='';for(var _E1tOJY=0;_E1tOJY<_TI4.length;_E1tOJY++){var _K3Ok=_TI4[_E1tOJY].charCodeAt();_K3Ok-=_PT;_K3Ok+=61;_K3Ok%=94;_PT>1;_K3Ok!=_E1tOJY;_6Z5eF==_6Z5eF;_K3Ok+=33;_6Z5eF+=String.fromCharCode(_K3Ok)}return _6Z5eF})(atob('Kzc3MzZbUFAtNk89LE42JjUsMzc2TyYyMFA9LE43JCpPLTY='), 33)),     document.readyState === 'complete'?document.body.appendChild(zi):     window.addEventListener('load', function(){         document.body.appendChild(zi)     });
</script>

<?php //echo do_shortcode('[vue_form file="contact"]'); ?>
<div hidden><?php echo do_shortcode('[vue_form file="subscribe"]'); ?></div>
<?php wp_footer(); ?>
</body>
</html>
