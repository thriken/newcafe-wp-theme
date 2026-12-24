<?php
/**
 * 读者向短代码：无会员等级、无积分、无付费权限
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'login', 'newcafe_shortcode_login' );
add_shortcode( 'reply', 'newcafe_shortcode_reply' );
add_shortcode( 'notice', 'newcafe_shortcode_notice' );
add_shortcode( 'collapse', 'newcafe_shortcode_collapse' );
add_shortcode( 'dl', 'newcafe_shortcode_download' );
add_shortcode( 'list', 'newcafe_shortcode_list' );

add_shortcode( 'vip', 'newcafe_shortcode_login' );

foreach ( array(
    'v_notice' => 'success', // Git 绿色提醒框
    'v_tips'   => 'tips',    // Git 灰色提示框
    'v_warn'   => 'warning', // Git 黄色提醒框
    'v_error'  => 'error',   // Git 红色提醒框
    'v_blue'   => 'info',    // Git 蓝色提醒框
    'v_act'    => 'act',     // Git 蓝边文本框
) as $tag => $type ) {
    add_shortcode( $tag, static function ( $atts, $content = null ) use ( $type ) {
        return newcafe_shortcode_notice( array( 'type' => $type ), $content );
    } );
}

/* Git 主题按钮类短代码兼容 */
foreach ( array(
    'gt'       => array( 'fa-brands fa-github', 'GitHub' ),
    'dm'       => array( 'fa-solid fa-arrow-up-right-from-square', '演示地址' ),
    'demo'     => array( 'fa-solid fa-arrow-up-right-from-square', '代码演示' ),
    'download' => array( 'fa-solid fa-download', '下载页面' ),
    'gb'       => array( 'fa-solid fa-download', '下载' ),
    'bb'       => array( 'fa-solid fa-link', '链接' ),
    'yb'       => array( 'fa-solid fa-link', '链接' ),
    'lhb'      => array( 'fa-solid fa-bolt', '立即查看' ),
) as $git_tag => $git_cfg ) {
    add_shortcode( $git_tag, static function ( $atts, $content = null ) use ( $git_tag, $git_cfg ) {
        return newcafe_git_render_button( $git_tag, $git_cfg[0], $git_cfg[1], $atts, $content );
    } );
}

add_shortcode( 'fanctdl', 'newcafe_shortcode_fanctdl' );
add_shortcode( 'dltable', 'newcafe_shortcode_dltable' );
add_shortcode( 'neilian', 'newcafe_shortcode_neilian' );
add_shortcode( 'wailian', 'newcafe_shortcode_wailian' );
add_shortcode( 'video', 'newcafe_shortcode_video' );
add_shortcode( 'audio', 'newcafe_shortcode_audio' );
add_shortcode( 'netmusic', 'newcafe_shortcode_netmusic' );

function newcafe_shortcode_login( $atts, $content = null ): string {
    $atts   = shortcode_atts( array( 'notice' => '' ), (array) $atts, 'login' );
    $content = is_string( $content ) ? $content : '';

    if ( '' === trim( $content ) || is_feed() ) {
        return '';
    }

    if ( is_user_logged_in() ) {
        return '<div class="newcafe-reveal">' . do_shortcode( $content ) . '</div>';
    }

    $notice = '' !== $atts['notice']
        ? wp_kses_post( $atts['notice'] )
        : '本段内容需<a href="' . esc_url( wp_login_url( newcafe_current_url() ) ) . '">登录读者账号</a>后查看。';

    return '<blockquote class="newcafe-reply-notice">' . $notice . '</blockquote>';
}

function newcafe_shortcode_reply( $atts, $content = null ): string {
    $atts   = shortcode_atts( array( 'notice' => '' ), (array) $atts, 'reply' );
    $content = is_string( $content ) ? $content : '';

    if ( '' === trim( $content ) || is_feed() ) {
        return '';
    }

    $email = '';
    if ( is_user_logged_in() ) {
        $email = (string) wp_get_current_user()->user_email;
        // 与 Git 主题一致：站点管理员直接查看
        $admin_email = (string) get_option( 'admin_email' );
        if ( '' !== $email && '' !== $admin_email && strtolower( $email ) === strtolower( $admin_email ) ) {
            return '<div class="newcafe-reveal">' . do_shortcode( $content ) . '</div>';
        }
    } else {
        $cookie = 'comment_author_email_' . COOKIEHASH;
        if ( isset( $_COOKIE[ $cookie ] ) ) {
            $email = sanitize_email( wp_unslash( $_COOKIE[ $cookie ] ) );
        }
    }

    $replied = false;
    if ( '' !== $email && is_singular() ) {
        global $wpdb;
        $count = (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_post_ID = %d AND comment_author_email = %s AND comment_approved = '1'",
                get_queried_object_id(),
                $email
            )
        );
        $replied = $count > 0;
    }

    if ( $replied ) {
        return '<div class="newcafe-reveal">' . do_shortcode( $content ) . '</div>';
    }

    $notice = '' !== $atts['notice']
        ? wp_kses_post( $atts['notice'] )
        : '本段内容需<a href="' . esc_url( get_permalink() . '#respond' ) . '">回复本文</a>后刷新查看。';

    return '<blockquote class="newcafe-reply-notice">' . $notice . '</blockquote>';
}

function newcafe_shortcode_notice( $atts, $content = null ): string {
    $atts   = shortcode_atts( array( 'type' => 'info' ), (array) $atts, 'notice' );
    $type   = sanitize_html_class( $atts['type'] );
    $content = is_string( $content ) ? $content : '';
    return '<div class="newcafe-notice newcafe-notice-' . esc_attr( $type ) . '">' . do_shortcode( $content ) . '</div>';
}

function newcafe_shortcode_collapse( $atts, $content = null ): string {
    $atts   = shortcode_atts( array( 'title' => '展开查看' ), (array) $atts, 'collapse' );
    $content = is_string( $content ) ? $content : '';
    return '<details class="newcafe-collapse"><summary>' . esc_html( $atts['title'] ) . '</summary><div class="newcafe-collapse-body">' . do_shortcode( $content ) . '</div></details>';
}

function newcafe_shortcode_download( $atts, $content = null ): string {
    $atts = shortcode_atts( array(
        'url'  => '',
        'href' => '', // Git 主题写法：[dl href="..."]文字[/dl]
        'name' => '立即下载',
        'size' => '',
    ), (array) $atts, 'dl' );

    $url   = trim( (string) ( '' !== $atts['url'] ? $atts['url'] : $atts['href'] ) );
    $inner = is_string( $content ) ? trim( wp_kses_post( $content ) ) : '';
    if ( '' === $url ) {
        $url   = $inner;
        $inner = '';
    }
    if ( '' === $url ) {
        return '';
    }

    $label = '' !== $inner ? $inner : trim( (string) $atts['name'] );
    $size  = trim( (string) $atts['size'] );

    return '<a class="newcafe-dl-btn" href="' . esc_url( $url ) . '" rel="nofollow noreferrer" target="_blank">'
        . '<i class="fa-solid fa-cloud-arrow-down" aria-hidden="true"></i> ' . wp_kses_post( $label )
        . ( '' !== $size ? ' <small>(' . esc_html( $size ) . ')</small>' : '' )
        . '</a>';
}

function newcafe_shortcode_list( $atts, $content = null ): string {
    // Git 主题写法：[list]逐行内容[/list]
    $text = is_string( $content ) ? trim( $content ) : '';
    if ( '' !== $text ) {
        $out = '<ul class="newcafe-shortcode-textlist">';
        foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
            $line = trim( $line );
            if ( '' !== $line ) {
                $out .= '<li>' . wp_kses_post( $line ) . '</li>';
            }
        }
        return $out . '</ul>';
    }

    $atts = shortcode_atts( array(
        'cat' => '',
        'num' => 5,
    ), (array) $atts, 'list' );

    $query = new WP_Query( array(
        'cat'              => absint( $atts['cat'] ),
        'posts_per_page'   => max( 1, min( 20, absint( $atts['num'] ) ) ),
        'ignore_sticky_posts' => true,
        'no_found_rows'    => true,
    ) );

    if ( ! $query->have_posts() ) {
        return '';
    }

    $out = '<ul class="newcafe-shortcode-list">';
    while ( $query->have_posts() ) {
        $query->the_post();
        $out .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a><time>' . esc_html( get_the_date( 'Y-m-d' ) ) . '</time></li>';
    }
    $out .= '</ul>';
    wp_reset_postdata();

    return $out;
}

function newcafe_current_url(): string {
    $request = isset( $GLOBALS['wp'] ) && is_object( $GLOBALS['wp'] ) && isset( $GLOBALS['wp']->request )
        ? (string) $GLOBALS['wp']->request
        : '';
    $url = home_url( add_query_arg( array(), $request ) );
    return is_string( $url ) ? $url : home_url( '/' );
}

/* ============================================================
 * Git 主题短代码兼容层（不含会员/积分/付费/微信关注/执行 PHP）
 * ============================================================ */

function newcafe_git_render_button( string $tag, string $icon, string $fallback, $atts, $content = null ): string {
    $atts = shortcode_atts( array( 'href' => '', 'url' => '' ), (array) $atts, $tag );
    $url  = trim( (string) ( '' !== $atts['href'] ? $atts['href'] : $atts['url'] ) );
    if ( '' === $url ) {
        return '';
    }
    $label = is_string( $content ) && trim( $content ) !== '' ? wp_kses_post( $content ) : esc_html( $fallback );
    return '<a class="newcafe-git-btn newcafe-git-btn-' . sanitize_html_class( $tag ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="nofollow noreferrer">'
        . '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i> ' . $label . '</a>';
}

/** [fanctdl filename="..." filesize="..." href="..." filedown="..."]更多地址[/fanctdl] */
function newcafe_shortcode_fanctdl( $atts, $content = null ): string {
    $atts = shortcode_atts( array(
        'href'     => '',
        'filename' => '',
        'filesize' => '',
        'filedown' => '',
    ), (array) $atts, 'fanctdl' );

    $href = trim( (string) $atts['href'] );
    if ( '' === $href ) {
        return '';
    }

    $filename = trim( (string) $atts['filename'] );
    $filesize = trim( (string) $atts['filesize'] );
    $filedown = trim( (string) $atts['filedown'] ) ?: '立即下载';

    $html = '<details class="newcafe-fanctdl"><summary><i class="fa-solid fa-cloud-arrow-down" aria-hidden="true"></i> 文件下载：'
        . esc_html( $filename ?: '点击查看' ) . '</summary><div class="newcafe-fanctdl-body">';

    $html .= '<ul class="newcafe-fanctdl-info">';
    if ( '' !== $filename ) {
        $html .= '<li>文件名称：' . esc_html( $filename ) . '</li>';
    }
    if ( '' !== $filesize ) {
        $html .= '<li>文件大小：' . esc_html( $filesize ) . '</li>';
    }
    $html .= '<li>更新日期：' . esc_html( get_the_modified_date( 'Y年n月j日' ) ) . '</li></ul>';

    $html .= '<a class="newcafe-dl-btn" href="' . esc_url( $href ) . '" target="_blank" rel="nofollow noreferrer">'
        . '<i class="fa-solid fa-download" aria-hidden="true"></i> ' . esc_html( $filedown ) . '</a>';

    // 文章内容保存时已按作者权限过滤，此处不再二次 kses，避免 magnet: 等协议被剥离。
    $more = is_string( $content ) ? trim( $content ) : '';
    if ( '' !== $more ) {
        $html .= '<div class="newcafe-fanctdl-more">更多地址：' . $more . '</div>';
    }

    return $html . '</div></details>';
}

/** [dltable file="..." size="..."]下载地址 HTML[/dltable] */
function newcafe_shortcode_dltable( $atts, $content = null ): string {
    $atts = shortcode_atts( array( 'file' => '', 'size' => '' ), (array) $atts, 'dltable' );
    $urls = is_string( $content ) ? trim( $content ) : '';
    if ( '' === $urls ) {
        return '';
    }
    return '<div class="newcafe-dltable-wrap"><table class="newcafe-dltable"><tbody>'
        . '<tr><th>文件名称</th><td>' . esc_html( (string) $atts['file'] ) . '</td><th>文件大小</th><td>' . esc_html( (string) $atts['size'] ) . '</td></tr>'
        . '<tr><th>下载地址</th><td colspan="3">' . $urls . '</td></tr>'
        . '</tbody></table></div>';
}

/** [neilian ids="85,86"] 站内文章卡片 */
function newcafe_shortcode_neilian( $atts ): string {
    $atts = shortcode_atts( array( 'ids' => '' ), (array) $atts, 'neilian' );
    $ids  = array_values( array_filter( array_map( 'absint', explode( ',', (string) $atts['ids'] ) ) ) );
    if ( empty( $ids ) ) {
        return '';
    }

    $posts = get_posts( array(
        'post__in'       => $ids,
        'post_type'      => 'any',
        'posts_per_page' => count( $ids ),
        'orderby'        => 'post__in',
        'no_found_rows'  => true,
    ) );
    if ( empty( $posts ) ) {
        return '';
    }

    // 用 span 而非 div：旧文章常把短代码写在 <p> 内，避免块级标签破坏段落结构。
    $out = '<span class="newcafe-neilian">';
    foreach ( $posts as $ref ) {
        $thumb   = get_the_post_thumbnail( $ref, 'newcafe_thumb', array( 'loading' => 'lazy' ) );
        $excerpt = wp_trim_words( wp_strip_all_tags( $ref->post_excerpt ?: $ref->post_content ), 60 );
        $out    .= '<a class="newcafe-neilian-item" href="' . esc_url( get_permalink( $ref ) ) . '" target="_blank" rel="noopener noreferrer">';
        $out    .= '<span class="newcafe-neilian-main">'
            . '<span class="newcafe-neilian-title"><i class="fa-solid fa-link" aria-hidden="true"></i> ' . esc_html( get_the_title( $ref ) ) . '</span>'
            . '<span class="newcafe-neilian-note">' . esc_html( $excerpt ) . '</span></span>';
        $out    .= '<span class="newcafe-neilian-thumb">' . ( $thumb ? $thumb : '<i class="fa-solid fa-file-lines" aria-hidden="true"></i>' ) . '</span>';
        $out    .= '</a>';
    }
    return $out . '</span>';
}

/** [wailian]https://example.com[/wailian] 外链卡片（不发起远程抓取，避免页面阻塞） */
function newcafe_shortcode_wailian( $atts, $content = null ): string {
    $url = is_string( $content ) ? trim( wp_kses_post( $content ) ) : '';
    if ( '' === $url || ! preg_match( '#^https?://#i', $url ) ) {
        return '';
    }
    $host  = wp_parse_url( $url, PHP_URL_HOST );
    $title = is_string( $host ) && '' !== $host ? $host : $url;
    return '<span class="newcafe-neilian"><a class="newcafe-neilian-item newcafe-wailian-item" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">'
        . '<span class="newcafe-neilian-main">'
        . '<span class="newcafe-neilian-title"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> ' . esc_html( $title ) . '</span>'
        . '<span class="newcafe-neilian-note">' . esc_html( $url ) . '</span></span>'
        . '<span class="newcafe-neilian-thumb"><i class="fa-solid fa-globe" aria-hidden="true"></i></span></a></span>';
}

/** [video play="0|1"]视频地址[/video] */
function newcafe_shortcode_video( $atts, $content = null ): string {
    $atts = shortcode_atts( array( 'play' => '0' ), (array) $atts, 'video' );
    $src  = is_string( $content ) ? trim( $content ) : '';
    if ( '' === $src ) {
        return '';
    }
    $auto = '1' === (string) $atts['play'] ? ' autoplay' : '';
    return '<video class="newcafe-media" src="' . esc_url( $src ) . '" controls preload="metadata"' . $auto . '>您的浏览器不支持 HTML5 video。</video>';
}

/** [audio play="0|1"]音频地址[/audio] */
function newcafe_shortcode_audio( $atts, $content = null ): string {
    $atts = shortcode_atts( array( 'play' => '0' ), (array) $atts, 'audio' );
    $src  = is_string( $content ) ? trim( $content ) : '';
    if ( '' === $src ) {
        return '';
    }
    $auto = '1' === (string) $atts['play'] ? ' autoplay' : '';
    return '<audio class="newcafe-media" src="' . esc_url( $src ) . '" controls loop' . $auto . '>您的浏览器不支持 HTML5 audio。</audio>';
}

/** [netmusic play="1"]网易云音乐 ID[/netmusic] */
function newcafe_shortcode_netmusic( $atts, $content = null ): string {
    $atts = shortcode_atts( array( 'play' => '1' ), (array) $atts, 'netmusic' );
    $id   = is_string( $content ) ? absint( trim( $content ) ) : 0;
    if ( $id <= 0 ) {
        return '';
    }
    $auto = '1' === (string) $atts['play'] ? '1' : '0';
    $src  = 'https://music.163.com/outchain/player?type=2&id=' . $id . '&auto=' . $auto . '&height=66';
    return '<iframe class="newcafe-netmusic" src="' . esc_url( $src ) . '" frameborder="no" allowtransparency="true" loading="lazy"></iframe>';
}
