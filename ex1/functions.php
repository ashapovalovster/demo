<?php
add_action( 'wp_enqueue_scripts', 'vivica_enqueue_scripts' );
function vivica_enqueue_scripts() {
	$d = DateTime::createFromFormat(
	  'd-m-Y H:i:s',
	  '22-09-2008 00:00:00',
	  new DateTimeZone('EST')
	);

	// if (is_front_page() || is_home()) {
	// 	wp_enqueue_script( 'lottie-player', 'https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js');
	// }
	wp_enqueue_script( 'jquery_plugin', get_template_directory_uri() . '/assets/js/jquery.min.js');
	wp_enqueue_script( 'slick_plugin', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js');
	wp_enqueue_script( 'main-script', get_template_directory_uri() . '/assets/js/main.js?v=' . $d->getTimestamp());
	//wp_enqueue_script( 'custom', get_stylesheet_directory_uri() . '/assets/js/custom.js?v=' . $d->getTimestamp());

	wp_enqueue_style( 'slick-style', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css' );
	wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/main.css?v=' . $d->getTimestamp() );
  if ( is_page_template( 'pages/poster.php' ) ) {
		wp_enqueue_style( 'scheme-style', get_template_directory_uri() . '/assets/css/scheme.css', array(), '1.0' );
	}
	if (is_page('fixes-lab')) {
			// Удаляем основной файл стилей темы
			wp_dequeue_style('main-style');
			wp_dequeue_script('main-script');
	}
}

function vivica_setup() {
	add_theme_support('post-thumbnails');
	add_image_size( 'vivica-large', 1038, 529, true );
	add_image_size( 'vivica-brochure', 529, 529, true );
	add_image_size( 'vivica-small', 484, 308, true );
	add_image_size( 'vivica-small-brochure', 484, 484, true );
	register_nav_menus(array(
		'top' => 'Верхнее меню',    //Название месторасположения меню в шаблоне
		'bottom' => 'Нижнее меню',    //Название месторасположения меню в шаблоне
	));
}
add_action( 'after_setup_theme', 'vivica_setup' );

function wpbeginner_remove_version() {
	return '';
}
add_filter('the_generator', 'wpbeginner_remove_version');

// Отключаем редирект на страницах тегов
function disable_tag_redirect( $redirect_url ) {
  if ( is_tag() ) {
    return false;
  }
  return $redirect_url;
}
add_filter( 'redirect_canonical', 'disable_tag_redirect' );

// --- off wp-json START ---
// Отключение XML-RPC (безопасно для headless)
add_filter('xmlrpc_enabled', '__return_false'); // [web:77][web:80][web:83][web:89]

// add_filter('rest_enabled', '__return_false');
// remove_action('init', 'rest_api_init');
// remove_action('rest_api_init', 'rest_api_default_filters', 10, 1);
// remove_action('parse_request', 'rest_api_loaded');
// remove_filter('rest_authentication_errors', 'rest_cookie_check_errors', 100);

remove_action('wp_head', 'rest_output_link_wp_head', 10, 0);
remove_action('template_redirect', 'rest_output_link_header', 11, 0);
remove_action('xmlrpc_rsd_apis', 'rest_output_rsd');

// События cookie-статуса REST лучше не трогать, оставьте их включенными:
// remove_action('auth_cookie_malformed', 'rest_cookie_collect_status');
// remove_action('auth_cookie_expired', 'rest_cookie_collect_status');
// remove_action('auth_cookie_bad_username', 'rest_cookie_collect_status');
// remove_action('auth_cookie_bad_hash', 'rest_cookie_collect_status');
// remove_action('auth_cookie_valid', 'rest_cookie_collect_status');

/*
 oEmbed: можно отключить REST-маршрут и автодетект, если не используется в контенте.
 Это не ломает основной REST API для ваших данных.
*/
remove_action('rest_api_init', 'wp_oembed_register_route');
remove_filter('rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10, 4);

// Рекомендуется дополнительно:
add_filter('rest_jsonp_enabled', '__return_false'); // отключить JSONP-обёртку (безопаснее)


remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
// --- off wp-json END ---

// --- off rss-feed START ---
function wpplugins_disable_feed() {
	wp_redirect( get_option( 'siteurl' ) );
}
add_action( 'do_feed', 'wpplugins_disable_feed', 1 );
add_action( 'do_feed_rdf', 'wpplugins_disable_feed', 1 );
add_action( 'do_feed_rss', 'wpplugins_disable_feed', 1 );
add_action( 'do_feed_rss2', 'wpplugins_disable_feed', 1 );
add_action( 'do_feed_atom', 'wpplugins_disable_feed', 1 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'rsd_link' );
// --- off rss-feed END ---

function new_excerpt_more( $more ) {
	return '';
}
add_filter('excerpt_more', 'new_excerpt_more');

add_filter( 'get_the_excerpt', 'filter_fix_464', 9, 2 );
function filter_fix_464( $excerpt, $post ) {
	setup_postdata( $post );
	return $excerpt;
}
add_action( 'after_setup_theme', 'my_theme_add_editor_styles' );
function my_theme_add_editor_styles() {
	add_editor_style( 'editor-style.css' );
}

function wpb_mce_buttons_2($buttons) {
	array_unshift($buttons, 'styleselect');
	return $buttons;
}
add_filter('mce_buttons_2', 'wpb_mce_buttons_2');

function my_mce_before_init_insert_formats( $init_array ) {
// Определяем массив style_formats
	$style_formats = array(
		// Каждый дочерний элемент  - формат со своими собственными настройками
		array(
			'title' => 'Cite',
			'block' => 'blockquote',
			'classes' => 'blockquote',
			'wrapper' => true,
		),
		array(
			'title' => 'Red cite',
			'block' => 'blockquote',
			'classes' => 'blockquote blockquote--secondary',
			'wrapper' => true,
		),
		array(
			'title' => 'Inset',
			'block' => 'div',
			'classes' => 'inset',
			'wrapper' => true,
		),
		array(
			'title' => 'Inset Bordered',
			'block' => 'div',
			'classes' => 'inset inset--bordered',
			'wrapper' => true,
		),
		array(
			'title' => 'Inset BIG',
			'block' => 'div',
			'classes' => 'inset inset--big',
			'wrapper' => true,
		),
		array(
			'title' => 'Inset Bordered BIG',
			'block' => 'div',
			'classes' => 'inset inset--bordered inset--big',
			'wrapper' => true,
		),
		array(
			'title' => 'Red inset',
			'block' => 'div',
			'classes' => 'inset inset--secondary',
			'wrapper' => true,
		),
		array(
			'title' => 'Red inset Bordered',
			'block' => 'div',
			'classes' => 'inset inset--secondary inset--bordered',
			'wrapper' => true,
		),
		array(
			'title' => 'Red inset BIG',
			'block' => 'div',
			'classes' => 'inset inset--big inset--secondary',
			'wrapper' => true,
		),
		array(
			'title' => 'Red inset Bordered BIG',
			'block' => 'div',
			'classes' => 'inset inset--big inset--secondary inset--bordered',
			'wrapper' => true,
		),
		array(
			'title' => 'Signature',
			'block' => 'div',
			'classes' => 'issue__note',
			'wrapper' => true,
		),
	);
	// Вставляем массив, JSON ENCODED, в 'style_formats'
	$init_array['style_formats'] = json_encode( $style_formats );
	return $init_array;
}
// Прикрепляем вызов к 'tiny_mce_before_init'
add_filter( 'tiny_mce_before_init', 'my_mce_before_init_insert_formats' );

//условный тег проверки на дочерность start
function is_subcategory ($catid) {
	$currentcat = get_category($catid);
	if ($currentcat->parent) {
		return true;
	} else {
		return false;
	}
}

//убираем category из url
function true_remove_category_from_category($cat_url) {
	$cat_url = str_replace('/category', '', $cat_url);
	return $cat_url;
}
add_filter('category_link', 'true_remove_category_from_category', 1, 1);

// loadmore posts
function blog_scripts() {
	// Register the script
	wp_register_script( 'custom-script', get_stylesheet_directory_uri(). '/assets/js/loadmore.js', array('jquery'), false, true );

	// Localize the script with new data
	$script_data_array = array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'security' => wp_create_nonce( 'load_more_posts' ),
	);
	wp_localize_script( 'custom-script', 'blog', $script_data_array );

	// Enqueued script with localized data.
	wp_enqueue_script( 'custom-script' );
}
add_action( 'wp_enqueue_scripts', 'blog_scripts' );

function load_posts_by_ajax_callback() {
	check_ajax_referer('load_more_posts', 'security');
	$args = array(
		"cat"  => $_POST['cat'],
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => get_option( 'posts_per_page' ),
		'orderby' => 'date',
		'order' => 'DESC',
		'paged' => $_POST['page'],
		"tag" => $_POST['tag'] ?? '',
	);
	$blog_posts = new WP_Query( $args );

	if ( $blog_posts->have_posts() ) :
		while ( $blog_posts->have_posts() ) : $blog_posts->the_post();
			get_template_part( 'inc/card' );
		endwhile;
		wp_reset_postdata();
	endif;
	wp_die();
}
add_action('wp_ajax_load_posts_by_ajax', 'load_posts_by_ajax_callback');
add_action('wp_ajax_nopriv_load_posts_by_ajax', 'load_posts_by_ajax_callback');

function load_search_by_ajax_callback() {
	check_ajax_referer('load_more_posts', 'security');
	$args = array(
		'post_type'      => 'post',
		'posts_per_page' => get_option( 'posts_per_page' ),
		'orderby' => 'date',
		'order' => 'DESC',
		'paged' => $_POST['page'], // страница пагинации
		's' =>  $_POST['search']
	);
	$blog_posts = new WP_Query( $args );

	if ( $blog_posts->have_posts() ) :
		while ( $blog_posts->have_posts() ) : $blog_posts->the_post();
			get_template_part( 'inc/card-search' );
		endwhile;
		wp_reset_postdata();
	endif;
	wp_die();
}
add_action('wp_ajax_load_search_by_ajax', 'load_search_by_ajax_callback');
add_action('wp_ajax_nopriv_load_search_by_ajax', 'load_search_by_ajax_callback');

require_once get_template_directory() . '/functions/Category_Walker.php';
require_once get_template_directory() . '/functions/Nav_Menu_Walker.php';
require_once get_template_directory() . '/functions/menu.php';

function get_category_tags($cat) {
	$url_tag = $_GET['tag'] ?? '';
	$out = '<div class="chips chips--rounded">';
	$out .= '<a href="' . get_category_link($cat) . '" class="chips__item chips__item--rounded' . ($url_tag == '' ? ' chips__item--active' : '') . '">All</a>';
	global $wpdb;
	$tags = $wpdb->get_results
	("
		SELECT DISTINCT terms2.term_id as tag_id, terms2.name as tag_name, terms2.slug as tag_slug, t2.count as posts_count, null as tag_link
		FROM
			wp_posts as p1
			LEFT JOIN wp_term_relationships as r1 ON p1.ID = r1.object_ID
			LEFT JOIN wp_term_taxonomy as t1 ON r1.term_taxonomy_id = t1.term_taxonomy_id
			LEFT JOIN wp_terms as terms1 ON t1.term_id = terms1.term_id,
			wp_posts as p2
			LEFT JOIN wp_term_relationships as r2 ON p2.ID = r2.object_ID
			LEFT JOIN wp_term_taxonomy as t2 ON r2.term_taxonomy_id = t2.term_taxonomy_id
			LEFT JOIN wp_terms as terms2 ON t2.term_id = terms2.term_id
		WHERE
			t1.taxonomy = 'category' AND p1.post_status = 'publish' AND terms1.term_id IN (". $cat .") AND
			t2.taxonomy = 'post_tag' AND p2.post_status = 'publish'
			AND p1.ID = p2.ID
		ORDER by posts_count
	");

	foreach($tags as $tag)
		//var_dump($tags);
		if($tag->posts_count > 1):
			$out .= '<a class="chips__item chips__item--rounded' . ($url_tag == $tag->tag_slug ? ' chips__item--active' : '') . ' "href="?tag=' . $tag->tag_slug . '">'. $tag->tag_name .'</a>';
		endif;
	$out .= '</div>';

	return $out;
}

//форма поиска
add_filter( 'get_search_form', 'my_search_form' );
function my_search_form( $form ) {

	$form = '
	<form class="search" role="search" method="get" id="searchform" action="' . home_url( '/' ) . '" >
		<input class="search__field" type="text" value="' . get_search_query() . '" name="s" id="s" placeholder="Search" />
		<button class="search__button" id="searchsubmit">
			<svg class="icn icn-search"><use xlink:href="' . get_template_directory_uri() . '/assets/sprite/sprite.svg#search"></use></svg>
		</button>
	</form>';

	return $form;
}

add_filter( 'navigation_markup_template', 'my_custom_pagination_template', 10, 2 );

function my_custom_pagination_template( $template, $class ) {
  if ( ! is_single() ) {
	$template = '
	  <nav class="pagination %1$s" role="navigation" aria-label="Pagination">
		<h2 class="screen-reader-text">%2$s</h2>
		<div class="nav-links">
		  %3$s
		</div>
	  </nav>
	';
	$template = str_replace( '<a class="next page-numbers', '<a class="pagination__link  pagination__link--arrow pagination__link--next', $template );
	$template = str_replace( '<span', '<span class="pagination__link pagination__link--current"', $template );
  }

  return $template;
}

function get_posts_per_page( $catId ) {
	return ($catId == get_category_by_slug('brochures')->term_id ? 1 : 3);
}

//считаем просмотры постов
function getPostViews($postID){
	$count_key = 'post_views_count';
	$count = get_post_meta($postID, $count_key, true);

	if($count==''){
		delete_post_meta($postID, $count_key);
		add_post_meta($postID, $count_key, '0');
		return "0";
	}
	return $count;
}

function setPostViews($postID) {
	$count_key = 'post_views_count';
	$count = get_post_meta($postID, $count_key, true);
	if($count==''){
		$count = 0;
		delete_post_meta($postID, $count_key);
		add_post_meta($postID, $count_key, '0');
	}else{
		$count++;
		update_post_meta($postID, $count_key, $count);
	}
}

add_filter( 'wp_get_nav_menu_items', 'gowp_nav_remove_empty_terms', 10, 3 );
function gowp_nav_remove_empty_terms ( $items, $menu, $args ) {
	global $wpdb;
	$empty = $wpdb->get_col( "SELECT term_taxonomy_id FROM $wpdb->term_taxonomy WHERE count = 0" );
	foreach ( $items as $key => $item ) {
		if ( ( 'taxonomy' == $item->type ) && ( in_array( $item->object_id, $empty ) ) ) {
			unset( $items[$key] );
		}
	}
	return $items;
}

// REST API и VUE
add_action('rest_api_init', function () {
    register_rest_route('wp/v2', '/cached-pages', [
        'methods' => 'GET',
        'callback' => 'get_cached_pages_with_acf',
        'permission_callback' => '__return_true'
    ]);
});

function get_cached_pages_with_acf($request) {
    $cache_key = 'pages_' . md5(serialize($request->get_params()));
    $cached = wp_cache_get($cache_key);

    // Если есть кеш и не просили принудительно обновить
    if ($cached !== false && !$request->get_param('nocache')) {
        return rest_ensure_response($cached);
    }

    $args = [
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
    ];

    $slug = $request->get_param('slug');
    $no_acf = $request->get_param('acf_off');
    if ($slug) {
        $args['name'] = sanitize_title($slug);
    }

    $pages = get_posts($args);
    $result = [];

    foreach ($pages as $page) {
    $page_data = [
        'page_title'   => $page->post_title,
        'page_content' => apply_filters('the_content', $page->post_content)
    ];

    if (!$no_acf) {
        if (function_exists('get_fields')) {
            $acf_fields = get_fields($page->ID);
            if ($acf_fields) {
                $page_data = array_merge($page_data, normalize_acf_recursive($acf_fields));
            }
        }
    }

    $result[] = $page_data;
}

    // Кэшируем результат (1 час)
    wp_cache_set($cache_key, $result, '', 3600);

    return rest_ensure_response($result);
}

/**
 * Проверяет, является ли массив ассоциативным (т.е. объектом/группой), а не списком.
 */
function is_assoc_array($arr) {
    if (!is_array($arr)) return false;
    // Пустой массив считаем ассоциативным? тут логичнее считать пустой как ассоциативный (нет числовых индексов)
    if (array() === $arr) return false;
    return array_keys($arr) !== range(0, count($arr) - 1);
}

/**
 * Рекурсивно нормализует ACF-поля:
 * - если это ассоциативный массив -> перебираем ключи и рекурсивно обрабатываем значения (Group, layout и пр.)
 * - если это числовой список -> считаем это repeater / список и рекурсивно обрабатываем каждый элемент
 * - иначе возвращаем значение как есть
 */
function normalize_acf_recursive($value) {
    // Примитивы — возвращаем как есть
    if (!is_array($value)) {
        return $value;
    }

    // Пустой массив — возвращаем пустой массив
    if (empty($value)) {
        return $value;
    }

    // Если ассоциативный массив (Group, объект с полями)
    if (is_assoc_array($value)) {
        $out = [];
        foreach ($value as $k => $v) {
            // В ACF у некоторых полей (например image) значение может быть массив с ключами 'ID', 'url' и т.д.
            // Такие массивы тоже обрабатываем рекурсивно — это безопасно.
            $out[$k] = normalize_acf_recursive($v);
        }
        return $out;
    }

    // Иначе — это последовательный массив (похоже на repeater / список)
    $out_list = [];
    foreach ($value as $item) {
        $out_list[] = normalize_acf_recursive($item);
    }
    return $out_list;
}

// vue-скрипты должны грузится как модули
function add_module_type($tag, $handle) {
    if (strpos($handle, 'vue-') === 0)
        $tag = str_replace('type="text/javascript"', 'type="module"', $tag);
    return $tag;
}
add_filter('script_loader_tag', 'add_module_type', 10, 2);

function load_vue_form_bundle($handle, $path, $depends=[]) {
    if (defined('WP_VUE_DEBUG') && WP_VUE_DEBUG === true)
        $path = home_url() . '/src' . $path;
    else
        $path = get_theme_file_uri() . '/assets/js/vue' . $path;

    wp_enqueue_script($handle, $path, $depends, null, true);
}

function show_vue_form($params) {

    $allowed_files = ['contact', 'subscribe', 'trial', 'partnership', 'career', 'price', 'doctor', 'company', 'laboratory'];
    $params = shortcode_atts(['file' => ''], $params, 'vue_form');

    if (empty($params['file']))
        return '<div>missing required parameter: file</div>';

    $filename = sanitize_key($params['file']);
    if (!in_array( $filename, $allowed_files, true))
        return '<div>invalid form name</div>';

    $script_path = sprintf( '/forms/%s.js', $filename );

    load_vue_form_bundle('vue-form-common', '/common.js');
    load_vue_form_bundle('vue-form-' . $filename, $script_path, 'vue-form-common'); // vite/src/*

    return '<div id="'. $filename . '-form"></div>';
}
add_shortcode('vue_form', 'show_vue_form');

add_action( 'before_get_footer', function( $data ) {
    // Сохраняем данные в глобальную переменную
    $GLOBALS['enable_demo_form'] = $data;
}, 10, 1 );