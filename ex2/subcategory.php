<?php get_header();
$cat_id = get_query_var('cat');

$child = get_category($cat_id);
$parent = $child->parent;
$parent_name = get_category($parent);
$parent_name = $parent_name->name;

$category = get_queried_object();
$parent_id = $category->parent;

$term_object = get_term($parent_id);
?>

<div class="section">
    <div class="container">
        <?php echo wp_breadcrumb(); ?>
        <h1 class="section__title">
            <?php if ($term_object && isset($term_object->slug) && $term_object->slug == 'catalog') { ?>
                <?php the_field('short_title', 'category_' . $cat_id); ?>
            <?php } else { ?>
                <?php
                $term = get_queried_object();

                if (get_field('long_title', $term)) {
                    the_field('long_title', $term);
                } elseiF(get_field('short_title', 'category_' . $parent_id)) {
                    the_field('short_title', 'category_' . $parent_id);
                ?>
                    <img class="section__title-logo" src="<?php the_field('logo', 'category_' . $cat_id); ?>" alt="<?php single_cat_title(); ?>">
                <?php } else {
                    $term = get_term( $cat_id, 'category' );
                    $parent_id = $term && ! is_wp_error( $term ) && ! empty( $term->parent ) ? (int) $term->parent : (int) $term->term_id;

                    single_cat_title();
                ?>
                    <img class="section__title-logo" src="<?php the_field('logo', 'category_' . $parent_id); ?>" alt="<?php single_cat_title(); ?>">
                <?php }
            } ?>
        </h1>
        <div class="catalog">
            <div class="catalog__side">
                <?php
                $arg_cat = array(
                    'orderby'      => 'name',
                    'order'        => 'ASC',
                    'hide_empty'   => 0,
                    'exclude'      => '',
                    'parent'       => $parent_id,
                    'taxonomy'     => 'category',
                );
                ?>
                <ul class="catalog__menu">
                    <?php $categories = get_categories($arg_cat); ?>
                    <?php if ($categories) :
                        foreach ($categories as $cat) :
                    ?>
                            <?php $additionalClass = ($cat->cat_ID == $cat_id ? 'catalog__menu-link--active' : ''); ?>
                            <li class="catalog__menu-item">
                                <a class="catalog__menu-link <?= esc_attr($additionalClass); ?>" href="<?= esc_url(get_category_link($cat->cat_ID)); ?>">
                                    <svg class="icn">
                                        <use xlink:href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/sprite/sprite.svg#toggle"></use>
                                    </svg>
                                    <?= esc_html($cat->name); ?>
                                </a>
                            </li>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </ul>

                <?php
                $katalogi = get_field('katalogi', 'category_' . $cat_id);

                if ($term_object && isset($term_object->slug) && $term_object->slug == 'catalog' && !empty($katalogi)) : ?>
                    <div class="catpdf">
                        <div class="catpdf__title">
                            <svg class="icn icn-pdf">
                                <use xlink:href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/sprite/sprite.svg#pdf"></use>
                            </svg>
                            Каталоги
                        </div>
                        <?php foreach ($katalogi as $value) : ?>
                            <?php if (!empty($value['url'])) : ?>
                                <a class="catpdf__link" href="<?php echo esc_url($value['url']); ?>" target="_blank">
                                    <?php echo esc_html($value['title']); ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
            <div class="catalog__body">
                <?php // если это 1 уровень вложенности каталога ?>
                <?php if ($term_object && isset($term_object->slug) && $term_object->slug == 'catalog') : ?>
                    <?php
                    $arg_cat = array(
                        'orderby'      => 'name',
                        'order'        => 'ASC',
                        'hide_empty'   => 0,
                        'exclude'      => '',
                        'parent'       => $cat_id,
                        'taxonomy'     => 'category',
                    );
                    $categories = get_categories($arg_cat);

                    if ($categories) {

                        $all_post_ids = [];
                        foreach ($categories as $cat) {
                            $query = new WP_Query(array(
                                'cat' => $cat->cat_ID,
                                'posts_per_page' => -1,
                                'fields' => 'ids'
                            ));
                            if ($query->have_posts()) {
                                $all_post_ids = array_merge($all_post_ids, $query->posts);
                            }
                            wp_reset_postdata();
                        }

                        $tags = $all_post_ids ? wp_get_object_terms($all_post_ids, 'post_tag') : [];

                        if (!empty($tags) && !is_wp_error($tags)) :
                            usort($tags, function ($a, $b) {
                                return strcmp(mb_strtolower($a->name), mb_strtolower($b->name));
                            });
                    ?>
                            <div class="group-list">
                                <?php foreach ($tags as $tag) : ?>
                                    <a class="group-list__item" href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                                        <?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif;

                        foreach ($categories as $cat) :

                            $child_categories = get_categories(array(
                                'parent' => $cat->cat_ID,
                                'hide_empty' => false,
                                'taxonomy' => 'category'
                            )); ?>

                            <div class="catalog__set">
                                <div class="manufacturer">
                                    <?php $post_id = 'category_' . $cat->cat_ID; ?>
                                    <img class="manufacturer__logo" src="<?php the_field('logo', $post_id); ?>" alt="<?= esc_attr($cat->name); ?>">
                                    <div class="manufacturer__info product__info"><?= wp_kses_post($cat->category_description); ?></div>
                                </div>

                                <?php if (!empty($child_categories)) { ?>
                                    <div class="products">
                                        <?php foreach ($child_categories as $term) : ?>
                                            <div class="products__item product">
                                                <img src="<?php the_field("thumbnail", $term)?>" alt="" class="product__image">
                                                <a class="product__link" href="<?php echo esc_url(get_term_link($term)); ?>">
                                                    <?php echo esc_html($term->name); ?>
                                                </a>
                                            </div>
                                        <?php endforeach;
                                        $term_id = $term && ! is_wp_error( $term ) ? (int) $term->term_id : 0;

                                        // Запрос постов текущей категории
                                        $posts_q = new WP_Query( [
                                          'posts_per_page' => -1,
                                          'no_found_rows'  => true,
                                          'tax_query'      => [
                                            [
                                              'taxonomy'         => 'category',
                                              'field'            => 'term_id',
                                              'terms'            => $cat->cat_ID,
                                              'include_children' => false, // ключевой параметр
                                            ],
                                          ],
                                        ] ); // Параметр 'cat' отбирает посты по ID категории
                                        if ($posts_q->have_posts()) : ?>
                                          <?php while ($posts_q->have_posts()) : $posts_q->the_post(); ?>
                                            <div class="products__item product">
                                              <?php the_post_thumbnail('product', array('class' => 'product__image')); ?>
                                              <a class="product__link" href="<?php the_permalink(); ?>">
                                                <?php if (get_field('short_title')) { ?>
                                                  <?php the_field('short_title'); ?>
                                                <?php } else { ?>
                                                  <?php the_title(); ?>
                                                <?php } ?>
                                              </a>
                                            </div>
                                          <?php endwhile; ?>
                                        <?php endif;
                                        wp_reset_postdata();
                                        ?>
                                    </div>

                                <?php } else { ?>
                                    <?php
                                    $posts = new WP_Query(array(
                                        'cat' => $cat->cat_ID,
                                        'orderby' => array(
                                            'title' => 'DESC',
                                        ),
                                        'posts_per_page' => -1
                                    ));

                                    if ($posts->have_posts()) : ?>
                                        <div class="products">
                                            <?php while ($posts->have_posts()) : $posts->the_post(); ?>
                                                <div class="products__item product">
                                                    <?php the_post_thumbnail('product', array('class' => 'product__image')); ?>
                                                    <a class="product__link" href="<?php the_permalink(); ?>">
                                                        <?php if (get_field('short_title')) { ?>
                                                            <?php the_field('short_title'); ?>
                                                        <?php } else { ?>
                                                            <?php the_title(); ?>
                                                        <?php } ?>
                                                    </a>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    <?php endif;
                                    wp_reset_postdata(); ?>
                                <?php } ?>
                            </div>
                    <?php
                        endforeach;
                    } ?>
                <?php else : ?>
                    <?php // если это глубже  1 уровня вложенности каталога ?>
                    <div class="catalog__set">
                        <?php
                        $child_categories = get_categories(array(
                            'parent' => $cat_id,
                            'hide_empty' => false,
                            'taxonomy' => 'category'
                        ));

                        $desc = category_description( (int) $cat_id );;
                        if ( ! empty( $desc ) ) : ?>
                          <div class="manufacturer__info product__info mt-0"><?= wp_kses_post( $desc ); ?></div>
                        <?php endif; ?>

                        <div class="products <?php echo empty( $desc ) ? ' products--single' : ''; ?>">
                            <?php if (!empty($child_categories)) { ?>

                              <?php foreach ($child_categories as $term) : ?>
                                  <div class="products__item product">
                                      <img src="<?php the_field("thumbnail", $term)?>" alt="" class="product__image">
                                      <a class="product__link" href="<?php echo esc_url(get_term_link($term)); ?>">
                                          <?php echo esc_html($term->name); ?>
                                      </a>
                                  </div>
                              <?php endforeach;

                              // Запрос постов текущей категории
                              $posts_q = new WP_Query( [
                                'posts_per_page' => -1,
                                'no_found_rows'  => true,
                                'tax_query'      => [
                                  [
                                    'taxonomy'         => 'category',
                                    'field'            => 'term_id',
                                    'terms'            => $cat_id,
                                    'include_children' => false, // ключевой параметр
                                  ],
                                ],
                              ] ); // Параметр 'cat' отбирает посты по ID категории
                              if ($posts_q->have_posts()) : ?>
                                <?php while ($posts_q->have_posts()) : $posts_q->the_post(); ?>
                                  <div class="products__item product">
                                    <?php the_post_thumbnail('product', array('class' => 'product__image')); ?>
                                    <a class="product__link" href="<?php the_permalink(); ?>">
                                      <?php if (get_field('short_title')) { ?>
                                        <?php the_field('short_title'); ?>
                                      <?php } else { ?>
                                        <?php the_title(); ?>
                                      <?php } ?>
                                    </a>
                                  </div>
                                <?php endwhile; ?>
                              <?php endif;
                              wp_reset_postdata();
                              ?>

                            <?php } else {
                                $posts = new WP_Query(array(
                                    'cat' => $cat_id,
                                    'orderby' => array(
                                        'title' => 'DESC',
                                    ),
                                    'posts_per_page' => -1
                                ));
                                if ($posts->have_posts()) : ?>
                                        <?php while ($posts->have_posts()) : $posts->the_post(); ?>
                                            <div class="products__item product">
                                                <?php the_post_thumbnail('product', array('class' => 'product__image')); ?>
                                                <a class="product__link" href="<?php the_permalink(); ?>">
                                                    <?php if (get_field('short_title')) { ?>
                                                        <?php the_field('short_title'); ?>
                                                    <?php } else { ?>
                                                        <?php the_title(); ?>
                                                    <?php } ?>
                                                </a>
                                            </div>
                                        <?php endwhile; ?>
                                <?php endif;
                                wp_reset_postdata(); ?>
                            <?php } ?>
                        </div>
                    </div>

                    <?php if (empty($child_categories)) { ?>
                      <?php get_template_part( 'inc/callback', null, array( 'type' => 'product' ) ); ?>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>