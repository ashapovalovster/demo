<?php
/**
 * Twenty Twenty-Four functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Polimer
 * @since Polimer 1.0
 */

// Отключаем emoji
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

add_action( 'wp_enqueue_scripts', 'evropolimer_enqueue_scripts' );
function evropolimer_enqueue_scripts() {
	wp_register_script( 'maps', 'https://api-maps.yandex.ru/2.1/?lang=ru_RU');
	wp_enqueue_script( 'maps' );
	wp_enqueue_script( 'jquery_plugin', get_template_directory_uri() . '/assets/js/jquery.min.js');
	wp_enqueue_script( 'lib', get_template_directory_uri() . '/assets/js/lib.js');
	wp_enqueue_script( 'swiper', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js');
	wp_enqueue_script( 'validate', get_template_directory_uri() . '/assets/js/just-validate.min.js');
	wp_enqueue_script( 'maskedinput', get_template_directory_uri() . '/assets/js/jquery.maskedinput.min.js');
	wp_enqueue_script( 'fancybox', get_template_directory_uri() . '/assets/js/jquery.fancybox.min.js');
	wp_enqueue_script( 'fancybox_settings', get_template_directory_uri() . '/assets/js/jquery.fancybox-settings.js');
	wp_enqueue_script( 'modal', get_template_directory_uri() . '/assets/js/modal.js');
	wp_enqueue_script( 'app', get_template_directory_uri() . '/assets/js/app.js');

	wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/main.css' );
	wp_enqueue_style( 'main-modal', get_template_directory_uri() . '/assets/css/modal.css' );
	wp_enqueue_style( 'custom-style', get_template_directory_uri() . '/assets/css/custom.css' );
}

function evropolimer_setup() {
	add_editor_style( 'editor-style.css' );
	add_theme_support('post-thumbnails');
	add_image_size( 'medium', 480, 270, true );
	add_image_size( 'product', 480, 480, true );
	register_nav_menus(array(
		'top' => 'Верхнее меню',    //Название месторасположения меню в шаблоне
		'bottom' => 'Нижнее меню',    //Название месторасположения меню в шаблоне
	));
}
add_action( 'after_setup_theme', 'evropolimer_setup' );

//меню
add_filter( 'wp_nav_menu_args', 'my_wp_nav_menu_args' );
function my_wp_nav_menu_args( $args='' ){
	$args['container'] = '';
	return $args;
}
require_once 'inc/settings/Polimer_Walker_Nav_Menu.php';

function create_news_posttype() {
	// Регистрация типа записи "Новости"
		function custom_post_type_products() {
			register_post_type('news',
				array(
					'labels' => array(
						'name' => __('Новости'),
						'singular_name' => __('Новость'),
						'view_item' => __( 'Смотреть новость', 'root' ),
								'add_new_item' => __( 'Добавить новую новость', 'root' ),
								'add_new' => __( 'Добавить новость', 'root' ),
								'edit_item' => __( 'Редактировать новость', 'root' ),
								'update_item' => __( 'Обновить новость', 'root' ),
								'search_items' => __( 'Искать новость', 'root' ),
					),
					'public' => true,
					'has_archive' => true,
					'rewrite' => array('slug' => 'news'),
					'supports' => array('title', 'editor', 'thumbnail'),
					'menu_icon'           => 'dashicons-calendar-alt',
				)
			);
		}
		add_action('init', 'custom_post_type_products');
}
add_action( 'init', 'create_news_posttype', 0 );

function add_excerpt_support_for_news() {
 add_post_type_support( 'news', 'excerpt' );
}
add_action( 'init', 'add_excerpt_support_for_news' );

/**
 * Добавляет страницу настройки темы в админку Вордпресса
 */
function mytheme_customize_register( $wp_customize ) {
	/*
	Добавляем секцию в настройки темы
	*/
	$wp_customize->add_section(
		// ID
		'data_site_section',
		// Arguments array
		array(
			'title' => 'Данные сайта',
			'capability' => 'edit_theme_options',
			'description' => "Тут можно указать данные сайта"
		)
	);
	/*
	Добавляем поле контактных данных
	*/
	$wp_customize->add_setting(
		// ID
		'site_email',
		// Arguments array
		array(
			'default' => '',
			'type' => 'option'
		)
	);
	$wp_customize->add_control(
		// ID
		'theme_contacttext_control',
		// Arguments array
		array(
			'type' => 'text',
			'label' => "Контактный email",
			'section' => 'data_site_section',
			// This last one must match setting ID from above
			'settings' => 'site_email'
		)
	);
	/*
	Добавляем поле телефона site_telephone
	*/
	$wp_customize->add_setting(
		// ID
		'site_phone',
		// Arguments array
		array(
			'default' => '',
			'type' => 'option'
		)
	);
	$wp_customize->add_control(
		// ID
		'site_phone_control',
		// Arguments array
		array(
			'type' => 'text',
			'label' => "Контактный телефон",
			'section' => 'data_site_section',
			// This last one must match setting ID from above
			'settings' => 'site_phone'
		)
	);
	/*
	Добавляем поле канала youtube site_youtube
	*/
	$wp_customize->add_setting(
		// ID
		'site_address',
		// Arguments array
		array(
			'default' => '',
			'type' => 'option'
		)
	);
	$wp_customize->add_control(
		// ID
		'site_address_control',
		// Arguments array
		array(
			'type' => 'text',
			'label' => "Адрес",
			'section' => 'data_site_section',
			// This last one must match setting ID from above
			'settings' => 'site_address'
		)
	);
	/*
	Добавляем поле канала youtube site_youtube
	*/
	$wp_customize->add_setting(
		// ID
		'site_youtube',
		// Arguments array
		array(
			'default' => '',
			'type' => 'option'
		)
	);
	$wp_customize->add_control(
		// ID
		'site_youtube_control',
		// Arguments array
		array(
			'type' => 'text',
			'label' => "Ссылка на канал rutube",
			'section' => 'data_site_section',
			// This last one must match setting ID from above
			'settings' => 'site_youtube'
		)
	);
}
add_action( 'customize_register', 'mytheme_customize_register' );

//галерея
add_filter('post_gallery','customFormatGallery',10,2);

function customFormatGallery($string,$attr){
	if( $attr['columns'] == 4 ):
		$output = '<div class="photos">';
		$posts = get_posts(array('include' => $attr['ids'], 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => 'ASC', 'orderby' => 'menu_order ID' ));

		foreach($posts as $imagePost){
			$output .= '<a class="photos__link" href="'. wp_get_attachment_image_src($imagePost->ID, 'full')[0] .'" data-fancybox="images" data-caption="'. $imagePost->post_excerpt.'"><img loading="lazy" decoding="async" src="'. wp_get_attachment_image_src($imagePost->ID, 'large')[0] .'" class="photos__img" /><span class="photos__descr">'. $imagePost->post_excerpt.'</span></a>';
		}

		$output .= "</div>";
	elseif( $attr['columns'] == 9 ):
		$output = '<div class="product-slider"><div class="swiper-wrapper">';
		$posts = get_posts(array('include' => $attr['ids'], 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => 'ASC', 'orderby' => 'menu_order ID' ));

		foreach($posts as $imagePost){
			$output .= '<div class="product-slider__item swiper-slide"><a class="product-slider__link" href="'. wp_get_attachment_image_src($imagePost->ID, 'full')[0] .'" data-fancybox="images" data-caption="'. $imagePost->post_excerpt.'"><img loading="lazy" decoding="async" class="product-slider__img" src="'. wp_get_attachment_image_src($imagePost->ID, 'medium')[0] .'" alt=""></a></div>';
		}

		$output .= "</div><div class=\"swiper-pagination\"></div></div>";
	else:
		$output = '<div class="trust">';
		$posts = get_posts(array('include' => $attr['ids'], 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => 'ASC', 'orderby' => 'menu_order ID' ));

		foreach($posts as $imagePost){
			$output .= '<div class="trust__item"><img loading="lazy" decoding="async" class="trust__img" src="'. wp_get_attachment_image_src($imagePost->ID, 'large')[0] .'" alt=""></div>';
		}

		$output .= "</div>";
	endif;

	return $output;
}

//acf в категориях
add_filter('acf/location/rule_types', 'acf_location_rules_types', 999);
function acf_location_rules_types($choices) {
  // create a new group for the rules called Terms
  // if it does not already exist
  if (!isset($choices['Terms'])) {
	$choices['Terms'] = array();
  }
  // create new rule type in the new group
  $choices['Terms']['category_id'] = 'Category Name';
  return $choices;
}

add_filter('acf/location/rule_values/category_id', 'acf_location_rules_values_category');
function acf_location_rules_values_category($choices) {
  // get terms and build choices
  $taxonomy = 'category';
  $args = array('hide_empty' => false);
  $terms = get_terms($taxonomy, $args);
  if (count($terms)) {
	foreach ($terms as $term) {
	  $choices[$term->term_id] = $term->name;
	}
  }
return $choices;
}

add_filter('acf/location/rule_match/category_id', 'acf_location_rules_match_category', 10, 3);
function acf_location_rules_match_category($match, $rule, $options) {
  if (!isset($_GET['tag_ID']) ||
	!isset($_GET['taxonomy']) ||
	$_GET['taxonomy'] != 'category') {
	  // bail early
	  return $match;
	}
	$term_id = $_GET['tag_ID'];
	$selected_term = $rule['value'];
	if ($rule['operator'] == '==') {
	  $match = ($selected_term == $term_id);
	} elseif ($rule['operator'] == '!=') {
	  $match = ($selected_term != $term_id);
  }
return $match;
}

// уровень вложенности категории
function getCategoryLvlById($category, $level = 0) {
	if ($category->category_parent == 0) {
		return $level;
	} else {
		$level++;
		$category = get_category($category->category_parent);
		return getCategoryLvlById($category, $level);
	}

}

// свой шаблон для подкатегорий
function wpd_subcategory_template( $template ) {
	$cat = get_queried_object();
	if ( isset( $cat ) && $cat->category_parent ) {
		$template = locate_template( 'subcategory.php' );
	}

	return $template;
}
add_filter( 'category_template', 'wpd_subcategory_template' );

// //хлебные крошки
require_once 'inc/settings/WP_Breadcrumbs.php';
function wp_breadcrumb( $sep = '', $l10n = array(), $args = array() ){
    $kb = new WP_Breadcrumbs;
    echo $kb->get_crumbs( $sep, $l10n, $args );
}


// добавить класс элементам меню
add_filter( 'wp_nav_menu_objects', 'css_for_nav' );
function css_for_nav( $items ){
	foreach( $items as $item ){
		$item->classes[] = 'footer__menu-item';
	}
	return $items;
}

// не оборачивать элементы формы
add_filter('wpcf7_autop_or_not', '__return_false');
add_filter('wpcf7_form_elements', function($content) {
	$content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);

	return $content;
});
function filter_wpcf7_response_output( $output ){
	// Replace Success CSS Class
	$output = str_replace( ' wpcf7-mail-sent-ok', ' alert alert-success', $output );
	return $output;
}

add_filter( 'wpcf7_form_response_output', 'filter_wpcf7_response_output', 10, 1 );

//оборачиваем таблицы в контенте
function pb_table_render_block($block_content, $block) {
    if ($block['blockName'] == 'core/table') {
        $block_content = str_replace('<table', '<div class="table-wrapper"><table', $block_content);
        $block_content = str_replace('</table>', '</table></div>', $block_content);
    }
    return $block_content;
}
add_filter('render_block', 'pb_table_render_block', 10, 2);

add_filter( 'wp_mail_smtp_custom_options' , function( $phpmailer ){
    $phpmailer->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    return $phpmailer;
});

define( 'DISALLOW_FILE_EDIT', true );

function remove_yoast_canonical_for_news_pagination() {
    if ( is_post_type_archive('news') && is_paged() ) {
        add_filter( 'wpseo_canonical', '__return_false' );
    }
}
add_action( 'wp', 'remove_yoast_canonical_for_news_pagination' );

// 1. Добавляем поле "Длинное название" при создании тега
add_action( 'post_tag_add_form_fields', 'add_long_name_field_to_tag' );
function add_long_name_field_to_tag( $taxonomy ) {
    ?>
    <div class="form-field term-long-name-wrap">
        <label for="long_name">Длинное название</label>
        <input name="long_name" id="long_name" type="text" value="" size="40">
        <p class="description">Введите длинное название для этого тега.</p>
    </div>
    <?php
}

// 2. Добавляем поле при редактировании тега
add_action( 'post_tag_edit_form_fields', 'edit_long_name_field_in_tag', 10, 2 );
function edit_long_name_field_in_tag( $term, $taxonomy ) {
    $long_name = get_term_meta( $term->term_id, 'long_name', true );
    ?>
    <tr class="form-field term-long-name-wrap">
        <th scope="row"><label for="long_name">Длинное название</label></th>
        <td>
            <input name="long_name" id="long_name" type="text" value="<?php echo esc_attr( $long_name ); ?>" size="40">
            <p class="description">Введите длинное название для этого тега.</p>
        </td>
    </tr>
    <?php
}

// 3. Сохраняем значение поля при создании и редактировании тега
add_action( 'created_post_tag', 'save_long_name_field' );
add_action( 'edited_post_tag', 'save_long_name_field' );
function save_long_name_field( $term_id ) {
    if ( isset( $_POST['long_name'] ) ) {
        update_term_meta( $term_id, 'long_name', sanitize_text_field( $_POST['long_name'] ) );
    }
}

// 1) Поле чекбокса на экране "Добавить тег"
add_action( 'post_tag_add_form_fields', function( $taxonomy ) {
    ?>
    <div class="form-field term-show-specs-wrap">
        <label for="show_specs">
            <input type="checkbox" name="show_specs" id="show_specs" value="1">
            Выводить характеристики
        </label>
        <p class="description">Включите, чтобы показывать блок характеристик для записей с этим тегом.</p>
    </div>
    <?php
} );

// 2) Поле чекбокса на экране "Редактировать тег"
add_action( 'post_tag_edit_form_fields', function( $term, $taxonomy ) {
    $show_specs = get_term_meta( $term->term_id, 'show_specs', true ); // '1' или '' [web:102]
    ?>
    <tr class="form-field term-show-specs-wrap">
        <th scope="row"><label for="show_specs">Выводить характеристики</label></th>
        <td>
            <label>
                <input type="hidden" name="show_specs" value="0">
                <input type="checkbox" name="show_specs" id="show_specs" value="1" <?php checked( $show_specs, '1' ); ?>>
                Включить
            </label>
            <p class="description">По умолчанию выключено.</p>
        </td>
    </tr>
    <?php
}, 10, 2 );

// 3) Сохранение значения при создании/редактировании тега
add_action( 'created_post_tag', function( $term_id ) {
    // При создании чекбокс может не прийти — считаем выключенным
    $val = isset( $_POST['show_specs'] ) && $_POST['show_specs'] === '1' ? '1' : '0';
    update_term_meta( $term_id, 'show_specs', $val ); // хранится как '1'/'0' [web:102]
} );

add_action( 'edited_post_tag', function( $term_id ) {
    $val = isset( $_POST['show_specs'] ) && $_POST['show_specs'] === '1' ? '1' : '0';
    update_term_meta( $term_id, 'show_specs', $val ); // перезапись при редактировании [web:102]
} );

// 4) Вспомогательная функция для фронта: вернуть true/false
function tag_show_specs( $term_id ) {
    return get_term_meta( $term_id, 'show_specs', true ) === '1'; // булево для удобства [web:102]
}


//каким шаблоном отображается страница
add_filter('template_include', function($template){
  $current_user = wp_get_current_user();
  if ( $current_user->user_login === 'mongoose' ) {
    error_log('Current template: ' . $template);
    // или вывести в футере:
    add_action('wp_footer', function() use ($template){
      echo '<div style="position:fixed;bottom:0;left:0;background:#000;color:#0f0;padding:6px 8px;z-index:99999;font:12px/1.4 monospace">'
         . esc_html($template) . '</div>';
    });
  }
  return $template;
}, 999);