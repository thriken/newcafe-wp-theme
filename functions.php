<?php
/**
 * newcafe 主题核心入口
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NEWCAFE_VERSION', '1.3.7' );

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/markdown.php';
require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/widgets.php';

add_action( 'after_setup_theme', 'newcafe_setup' );
add_action( 'wp_enqueue_scripts', 'newcafe_assets' );
add_action( 'widgets_init', 'newcafe_register_sidebars' );
add_action( 'pre_get_posts', 'newcafe_posts_per_page' );
add_filter( 'wp_nav_menu_objects', 'newcafe_filter_page_menu', 10, 2 );
add_filter( 'body_class', 'newcafe_body_classes' );
add_filter( 'excerpt_length', 'newcafe_excerpt_length' );
add_filter( 'excerpt_more', 'newcafe_excerpt_more' );
add_filter( 'pre_get_avatar', 'newcafe_local_avatar_html', 10, 3 );
add_filter( 'wp_allowed_protocols', 'newcafe_allowed_protocols' );
add_filter( 'the_content', 'newcafe_escape_pre_code', 7 );

function newcafe_setup(): void {
    load_theme_textdomain( 'newcafe', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'custom-logo', array(
        'height'      => 96,
        'width'       => 96,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );

    register_nav_menus( array(
        'nav'      => '主导航',
        'pagemenu' => '页面导航',
    ) );

    add_image_size( 'newcafe_card', 640, 420, true );
    add_image_size( 'newcafe_slide', 1200, 480, true );
    add_image_size( 'newcafe_thumb', 320, 220, true );
}

function newcafe_assets(): void {
    $ver = NEWCAFE_VERSION;

    wp_enqueue_style(
        'newcafe-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
        array(),
        '6.5.2'
    );

    wp_enqueue_style(
        'newcafe-prism-line-numbers',
        'https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.css',
        array(),
        '1.29.0'
    );

    wp_enqueue_style(
        'newcafe-prism',
        'https://cdnjs.cloudflare.com/ajax/libs/prism-themes/1.9.0/prism-vsc-dark-plus.min.css',
        array(),
        '1.9.0'
    );

    wp_enqueue_style( 'newcafe-main', get_template_directory_uri() . '/assets/css/main.css', array(), $ver );

    $custom_css = trim( (string) newcafe_option( 'custom_css', '' ) );
    if ( '' !== $custom_css ) {
        wp_add_inline_style( 'newcafe-main', $custom_css );
    }

    $prism_base = 'https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/';
    $prism_lang = array(
        'core'              => array( 'prism.min.js', array() ),
        'markup'            => array( 'components/prism-markup.min.js', array( 'newcafe-prism-core' ) ),
        'css'               => array( 'components/prism-css.min.js', array( 'newcafe-prism-core' ) ),
        'clike'             => array( 'components/prism-clike.min.js', array( 'newcafe-prism-core' ) ),
        'javascript'        => array( 'components/prism-javascript.min.js', array( 'newcafe-prism-clike' ) ),
        'markup-templating' => array( 'components/prism-markup-templating.min.js', array( 'newcafe-prism-markup' ) ),
        'php'               => array( 'components/prism-php.min.js', array( 'newcafe-prism-clike', 'newcafe-prism-markup-templating' ) ),
        'bash'              => array( 'components/prism-bash.min.js', array( 'newcafe-prism-core' ) ),
        'sql'               => array( 'components/prism-sql.min.js', array( 'newcafe-prism-core' ) ),
        'json'              => array( 'components/prism-json.min.js', array( 'newcafe-prism-core' ) ),
    );
    $prism_deps = array();
    foreach ( $prism_lang as $key => $item ) {
        $handle = 'newcafe-prism-' . $key;
        wp_enqueue_script( $handle, $prism_base . $item[0], $item[1], '1.29.0', true );
        $prism_deps[] = $handle;
    }
    wp_enqueue_script(
        'newcafe-prism-line-numbers',
        $prism_base . 'plugins/line-numbers/prism-line-numbers.min.js',
        array( 'newcafe-prism-core' ),
        '1.29.0',
        true
    );
    $prism_deps[] = 'newcafe-prism-line-numbers';

    // 由 main.js 在自动识别语言后再统一高亮，避免核心默认高亮抢跑
    wp_add_inline_script( 'newcafe-prism-core', 'window.Prism = window.Prism || {}; Prism.manual = true;', 'before' );

    wp_enqueue_script(
        'newcafe-main',
        get_template_directory_uri() . '/assets/js/main.js',
        $prism_deps,
        $ver,
        true
    );

    wp_localize_script( 'newcafe-main', 'NEWCAFE_CONFIG', array(
        'carouselAutoplay' => (bool) newcafe_option( 'carousel_autoplay', false ),
        'carouselDelay'    => (int) newcafe_option( 'carousel_delay', 5000 ),
    ) );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

function newcafe_register_sidebars(): void {
    $common = array(
        'before_widget' => '<section id="%1$s" class="newcafe-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="newcafe-widget-title">',
        'after_title'   => '</h2>',
    );

    register_sidebar( array_merge( $common, array(
        'name'        => '全站侧栏',
        'id'          => 'newcafe_site',
        'description' => '所有双栏页面最先显示。',
    ) ) );

    register_sidebar( array_merge( $common, array(
        'name'        => '首页/归档侧栏',
        'id'          => 'newcafe_archive',
        'description' => '首页、分类、标签、搜索、作者页显示。',
    ) ) );

    register_sidebar( array_merge( $common, array(
        'name'        => '文章页侧栏',
        'id'          => 'newcafe_single',
        'description' => '文章详情页显示。',
    ) ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array_merge( $common, array(
            'name'        => '页脚栏 ' . $i,
            'id'          => 'newcafe_footer_' . $i,
            'description' => '页脚区域，按启用数量自动显示 1~4 栏。',
        ) ) );
    }
}

function newcafe_body_classes( array $classes ): array {
    $options = newcafe_get_options();

    $classes[] = 'newcafe-theme';
    $classes[] = 'newcafe-style-' . sanitize_html_class( $options['style'] ?? 'light' );
    $classes[] = 'newcafe-columns-' . sanitize_html_class( $options['columns'] ?? 'two' );

    $sidebar_pos = sanitize_html_class( $options['sidebar_position'] ?? 'right' );
    $classes[] = 'newcafe-sidebar-' . $sidebar_pos;

    if ( is_front_page() || is_home() ) {
        $classes[] = 'newcafe-home-mode-' . sanitize_html_class( $options['home_mode'] ?? 'card' );
    }

    return $classes;
}

/** 页面导航中隐藏「微信登录」「投稿」入口 */
function newcafe_filter_page_menu( array $items, $args ): array {
    if ( ! is_object( $args ) || empty( $args->theme_location ) || 'pagemenu' !== $args->theme_location ) {
        return $items;
    }
    $hidden = array( 'weixin', 'push' );
    return array_values( array_filter( $items, static function ( $item ) use ( $hidden ) {
        if ( 'post_type' !== ( $item->type ?? '' ) || 'page' !== ( $item->object ?? '' ) ) {
            return true;
        }
        $slug = (string) get_post_field( 'post_name', (int) $item->object_id );
        return ! in_array( $slug, $hidden, true );
    } ) );
}

function newcafe_posts_per_page( WP_Query $query ): void {
    if ( is_admin() || ! $query->is_main_query() || $query->is_singular() ) {
        return;
    }
    $num = absint( newcafe_option( 'posts_per_page', 10 ) );
    if ( $num < 1 ) {
        $num = 10;
    }
    $query->set( 'posts_per_page', $num );
}

function newcafe_excerpt_length( int $length ): int {
    return absint( newcafe_option( 'excerpt_length', 120 ) );
}

function newcafe_excerpt_more( string $more ): string {
    return '…';
}

/**
 * 根据当前页卡片数量动态选择列数（2~4 列）：
 * 优先减少尾行空缺；余数由 CSS 自动居中。
 * 例：4→4，9→3，10→4，12→4，16→4。
 */
function newcafe_card_grid_columns( int $count ): int {
    if ( $count < 1 ) {
        return 4;
    }
    if ( $count <= 4 ) {
        return $count;
    }
    $penalty4 = 0 === $count % 4 ? 0 : 4 - ( $count % 4 );
    $penalty3 = 0 === $count % 3 ? 0 : 3 - ( $count % 3 );
    // 4 列与 3 列尾行空缺相差不超过 1 时优先 4 列，减少行数
    return $penalty4 <= $penalty3 + 1 ? 4 : 3;
}

/** 允许旧文章中的磁力链在短代码输出中保留 */
function newcafe_allowed_protocols( array $protocols ): array {
    if ( ! in_array( 'magnet', $protocols, true ) ) {
        $protocols[] = 'magnet';
    }
    return $protocols;
}

/**
 * 兼容旧文章里未转义的 <pre> 代码块：
 * 早期编辑器把 HTML/PHP 源码直接写进 <pre>，浏览器会把标签当成真实 DOM 解析。
 * 在 wpautop / do_shortcode 之前把 <pre> 内部转义为可见源码，避免逐篇改库。
 */
function newcafe_escape_pre_code( string $content ): string {
    if ( false === strpos( $content, '<pre' ) ) {
        return $content;
    }

    return preg_replace_callback(
        '#<pre\b([^>]*)>(.*?)</pre>#is',
        static function ( array $matches ): string {
            $attrs = $matches[1];
            $body  = $matches[2];
            $open  = '';
            $close = '';

            if ( preg_match( '#^\s*(<code\b[^>]*>)(.*)(</code>)\s*$#is', $body, $code ) ) {
                $open = $code[1];
                $body = $code[2];
                $close = $code[3];
            }

            // 已正确转义过的代码块避免二次转义
            if ( preg_match( '/&lt;|&gt;/', $body ) && ! preg_match( '/<\s*[a-zA-Z\/\!?]/', $body ) ) {
                return '<pre' . $attrs . '>' . $open . $body . $close . '</pre>';
            }

            return '<pre' . $attrs . '>' . $open . esc_html( $body ) . $close . '</pre>';
        },
        $content
    );
}

/**
 * 全站禁用 Gravatar：用本地生成的内嵌 SVG 头像替代，避免任何 secure.gravatar.com 请求。
 * 同时覆盖前台作者卡、评论区与 WordPress 管理栏头像。
 */
function newcafe_local_avatar_html( $avatar, $id_or_email, $args = array() ): string {
    $size = isset( $args['size'] ) ? absint( $args['size'] ) : 48;
    if ( $size < 16 ) {
        $size = 48;
    }

    $name = '';
    $seed = '';

    if ( is_object( $id_or_email ) && isset( $id_or_email->comment_author ) ) {
        $name = (string) $id_or_email->comment_author;
        $seed = (string) ( $id_or_email->comment_author_email ?? $name );
    } elseif ( is_numeric( $id_or_email ) ) {
        $user = get_userdata( (int) $id_or_email );
        if ( $user ) {
            $name = (string) $user->display_name;
            $seed = (string) $user->user_email;
        }
    } elseif ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
        $user = get_user_by( 'email', $id_or_email );
        $name = $user ? (string) $user->display_name : (string) strtok( $id_or_email, '@' );
        $seed = $id_or_email;
    } elseif ( is_scalar( $id_or_email ) ) {
        $seed = (string) $id_or_email;
    }

    $chars = $name !== '' ? preg_split( '//u', trim( $name ), -1, PREG_SPLIT_NO_EMPTY ) : false;
    $initial = is_array( $chars ) && ! empty( $chars[0] ) ? $chars[0] : '?';
    $initial = htmlspecialchars( $initial, ENT_XML1 | ENT_QUOTES, 'UTF-8' );

    $palette = array( '#1565c0', '#00838f', '#2e7d32', '#ef6c00', '#c62828', '#6a1b9a', '#37474f', '#ad1457' );
    $index   = abs( crc32( $seed !== '' ? $seed : $name ) ) % count( $palette );
    $color   = $palette[ $index ];
    $font    = max( 12, (int) round( $size * 0.46 ) );
    $radius  = (int) round( $size / 2 );

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '">'
        . '<rect width="100%" height="100%" rx="' . $radius . '" fill="' . $color . '"/>'
        . '<text x="50%" y="52%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="sans-serif" font-size="' . $font . '" font-weight="600">' . $initial . '</text>'
        . '</svg>';

    $alt = $name !== '' ? $name : '头像';
    return '<img src="data:image/svg+xml;base64,' . base64_encode( $svg ) . '" alt="' . esc_attr( $alt ) . '" width="' . $size . '" height="' . $size . '" class="avatar avatar-' . $size . ' photo newcafe-local-avatar" loading="lazy" decoding="async">';
}
