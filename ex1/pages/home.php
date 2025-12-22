<?php
/**
 * The template for displaying all single posts
 * Template Name: Main page
 * @package WordPress
 * @subpackage vivica-minimal
 */
get_header(); ?>

<div class="container">
	<div class="section section--top">
		<div class="cover grid">
			<?php if( have_rows('cover') ): ?>
				<?php while( have_rows('cover') ): the_row(); ?>
					<div class="cover__info">
						<div class="cover__title"><?php the_sub_field('title'); ?></div>
						<div class="cover__subtitle"><?php the_sub_field('subtitle'); ?></div>
						<div class="cover__text"><?php the_sub_field('text'); ?></div>
						<a class="btn btn--big btn--icon cover__button" href="<?php the_sub_field('button_link'); ?>">
							<?php the_sub_field('button_text'); ?>
							<span class="btn__icon">
								<svg class="icn icn-arrow-right">
									<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/sprite/sprite.svg#arrow-right"></use>
								</svg>
							</span>
						</a>
					</div>
				<?php endwhile; ?>
			<?php endif;?>

			<?php if( have_rows('slider') ): ?>
				<div class="cover__slider slider swiper swiper--home">
					<div class="swiper-wrapper">
						<?php while( have_rows('slider') ): the_row(); ?>
							<div class="slider__item slide swiper-slide slider__item--home">
								<img class="slide__image" src="<?php the_sub_field('image'); ?>" alt="" loading="lazy">
								<div class="slide__title"><?php the_sub_field('title'); ?></div>
							</div>
						<?php endwhile; ?>
					</div>
					<div class="swiper-pagination"></div>
				</div>
			<?php endif;?>

			<?php if( have_rows('plates') ): ?>
				<div class="cover__plates">
					<?php while( have_rows('plates') ): the_row(); ?>
						<div class="plate">
							<a class="plate__title" href="<?php the_sub_field('link'); ?>"><?php the_sub_field('title'); ?></a>
							<div class="plate__description"><?php the_sub_field('text'); ?></div>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif;?>
		</div>
	</div>


	<?php if( get_field('slogan') ):
		$data = [
			'text' => get_field('slogan'),
			'img_on' => true
		];
		get_template_part('inc/quote', null, $data);
	endif; ?>


	<?php if( have_rows('headaches') ): ?>
		<?php while( have_rows('headaches') ): the_row(); ?>
			<div class="section section--no-bg">
				<div class="grid grid--3">
					<div class="tile tile--headaches grid__item--headaches grid__item--2">
						<div class="tile__title"><?php the_sub_field('title'); ?></div>
						<div class="tile__description"><?php the_sub_field('description'); ?></div>
					</div>
					<?php if( have_rows('items') ): ?>
						<?php while ( have_rows('items') ) : the_row(); ?>
							<div class="tile grid__item--headaches">
								<div class="tile__icon">
									<img src="<?php the_sub_field('icon'); ?>" alt="">
								</div>
								<div class="tile__title">
									<?php the_sub_field('title'); ?>
								</div>
								<div class="tile__description">
									<?php the_sub_field('description'); ?>
								</div>
							</div>
							<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<?php if( have_rows('note') ): ?>
					<div class="note">
					<?php while ( have_rows('note') ) : the_row(); ?>
						<div class="note__item"><?php the_sub_field('note'); ?></div>
					<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endwhile;?>
	<?php endif;?>

	<?php if( get_field('slogan_headaches') ): ?>
		<?php
		$data = [
			'text' => get_field('slogan_headaches'),
			'data_modal_id' => 'map',
			'button_link' => true,
			'button_type' => 'outline',
			'button_text' => 'View Platform Map'
		];
		get_template_part('inc/quote', null, $data);

		$modal_data = [
			'id' => 'map',
			'type' => 'static',
			'title' => 'Platform Map',
			'content' => '<p>Broad functionality allows for the automation of modern diagnostic laboratory tasks and interaction at each stage of the laboratory cycle.</p><lottie-player background="transparent" speed="1" style="width: 1312px; height: 2128px;" loop autoplay></lottie-player>'
		];
		get_template_part('inc/modal', null, $modal_data);
		?>
	<?php endif;?>

	<?php if( have_rows('we') ): ?>
		<div class="section section--no-bg grid">
			<?php while( have_rows('we') ): the_row(); ?>
				<div class="card" style="background-image: url(<?php the_sub_field('image'); ?>);">
					<div class="card__text">
						<?php the_sub_field('text'); ?>
					</div>
					<a class="btn btn--big btn--interactive card__button" href="#request">
						<span class="btn__text">Request A Demo</span>
						<span class="btn__icon">
							<svg class="icn icn-arrow-right">
								<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/sprite/sprite.svg#arrow-right"></use>
							</svg>
						</span>
					</a>

				</div>
			<?php endwhile;?>
		</div>
	<?php endif;?>

	<?php get_template_part('inc/manages');
		if( get_field('slogan_manages') ):
		$data = [
			'text' => get_field('slogan_manages')
		];
		get_template_part('inc/quote', null, $data);
	endif;?>
</div>
<?php get_footer(); ?>