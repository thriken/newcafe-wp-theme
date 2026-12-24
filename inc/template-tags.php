<?php
/**
 * 模板辅助函数
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function newcafe_social_map(): array {
    return array(
        'github'      => array( 'GitHub', 'fa-brands fa-github' ),
        'bilibili'    => array( '哔哩哔哩', 'fa-solid fa-play' ),
        'weibo'       => array( '微博', 'fa-brands fa-weibo' ),
        'xiaohongshu' => array( '小红书', 'fa-solid fa-book-open' ),
        'douyin'      => array( '抖音', 'fa-solid fa-music' ),
        'telegram'    => array( 'Telegram', 'fa-brands fa-telegram' ),
        'tiktok'      => array( 'TikTok', 'fa-brands fa-tiktok' ),
    );
}

function newcafe_social_links_html(): string {
    $html = '';
    foreach ( newcafe_social_map() as $key => $item ) {
        $url = trim( (string) newcafe_option( $key, '' ) );
        if ( '' === $url ) {
            continue;
        }
        $html .= '<a class="newcafe-social-link" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr( $item[0] ) . '" aria-label="' . esc_attr( $item[0] ) . '">';
        $html .= '<i class="' . esc_attr( $item[1] ) . '" aria-hidden="true"></i>';
        $html .= '</a>';
    }
    return $html ? '<div class="newcafe-social-links">' . $html . '</div>' : '';
}

function newcafe_extract_random_image_url( $data ): string {
    if ( is_string( $data ) ) {
        $url = trim( $data );
        return wp_http_validate_url( $url ) ? esc_url_raw( $url ) : '';
    }
    if ( ! is_array( $data ) ) {
        return '';
    }
    foreach ( array( 'url', 'image', 'img', 'imgurl', 'image_url', 'pic', 'photo', 'src' ) as $key ) {
        if ( isset( $data[ $key ] ) && is_string( $data[ $key ] ) ) {
            $url = newcafe_extract_random_image_url( $data[ $key ] );
            if ( '' !== $url ) {
                return $url;
            }
        }
    }
    foreach ( array( 'data', 'result', 'response' ) as $container ) {
        if ( isset( $data[ $container ] ) && is_array( $data[ $container ] ) ) {
            $url = newcafe_extract_random_image_url( $data[ $container ] );
            if ( '' !== $url ) {
                return $url;
            }
        }
    }
    return '';
}

/** 无特色图时从在线随机图 API 取图；{id} 替换为文章 ID，保证同文同图 */
function newcafe_random_image_url( int $post_id = 0 ): string {
    $post_id = absint( $post_id ?: get_the_ID() );
    $api     = trim( (string) newcafe_option( 'random_image_api', '' ) );
    if ( '' === $api || ! $post_id ) {
        return '';
    }
    $api = str_replace( '{id}', (string) $post_id, $api );
    if ( ! wp_http_validate_url( $api ) ) {
        return '';
    }

    $mode = (string) newcafe_option( 'random_image_mode', 'direct' );
    if ( 'json' !== $mode ) {
        return esc_url_raw( $api );
    }

    $cache_key = 'newcafe_random_image_' . $post_id;
    $cached    = get_transient( $cache_key );
    if ( is_string( $cached ) ) {
        return '' !== $cached ? $cached : '';
    }
    if ( get_transient( 'newcafe_random_image_down' ) ) {
        return '';
    }

    $response = wp_remote_get( $api, array(
        'timeout'     => 3,
        'redirection' => 3,
        'headers'     => array( 'Accept' => 'application/json,image/*,*/*;q=0.8' ),
    ) );
    if ( is_wp_error( $response ) || (int) wp_remote_retrieve_response_code( $response ) >= 300 ) {
        set_transient( $cache_key, '', 10 * MINUTE_IN_SECONDS );
        return '';
    }

    $content_type = strtolower( (string) wp_remote_retrieve_header( $response, 'content-type' ) );
    if ( 0 === strpos( $content_type, 'image/' ) ) {
        $url = esc_url_raw( $api );
    } else {
        $body = trim( (string) wp_remote_retrieve_body( $response ) );
        $url  = newcafe_extract_random_image_url( $body );
        if ( '' === $url ) {
            $json = json_decode( $body, true );
            if ( is_array( $json ) ) {
                $url = newcafe_extract_random_image_url( $json );
            }
        }
    }

    if ( '' === $url ) {
        set_transient( 'newcafe_random_image_down', 1, 30 * MINUTE_IN_SECONDS );
        return '';
    }
    set_transient( $cache_key, $url, 30 * MINUTE_IN_SECONDS );
    return $url;
}

function newcafe_thumbnail_html( int $post_id = 0, string $size = 'newcafe_card', bool $eager = false ): string {
    $post_id = absint( $post_id ?: get_the_ID() );
    $attr    = array(
        'loading'  => $eager ? 'eager' : 'lazy',
        'decoding' => 'async',
    );

    if ( has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail( $post_id, $size, $attr );
    }

    $random = newcafe_random_image_url( $post_id );
    if ( '' === $random ) {
        return '';
    }

    return '<img src="' . esc_url( $random ) . '" alt="' . esc_attr( $post_id ? get_the_title( $post_id ) : '' ) . '" loading="' . $attr['loading'] . '" decoding="async" class="newcafe-random-thumb">';
}

function newcafe_article_meta(): void {
    $cats = get_the_category_list( '、' );
    ?>
    <div class="newcafe-meta">
        <?php if ( $cats ) : ?>
            <span class="newcafe-meta-cat"><i class="fa-solid fa-folder-open" aria-hidden="true"></i> <?php echo wp_kses_post( $cats ); ?></span>
        <?php endif; ?>
        <span><i class="fa-regular fa-clock" aria-hidden="true"></i> <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
        <span><i class="fa-regular fa-comment" aria-hidden="true"></i> <?php echo esc_html( (string) get_comments_number() ); ?></span>
    </div>
    <?php
}

function newcafe_breadcrumb(): void {
    if ( is_front_page() ) {
        return;
    }
    echo '<nav class="newcafe-breadcrumb" aria-label="面包屑"><a href="' . esc_url( home_url( '/' ) ) . '">首页</a>';
    if ( is_singular() ) {
        echo ' <span class="sep">/</span> ' . wp_kses_post( get_the_category_list( ' / ' ) );
        echo ' <span class="sep">/</span> <span>' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_category() || is_tag() ) {
        echo ' <span class="sep">/</span> <span>' . esc_html( single_cat_title( '', false ) ?: single_tag_title( '', false ) ) . '</span>';
    } elseif ( is_search() ) {
        echo ' <span class="sep">/</span> <span>搜索：' . esc_html( get_search_query() ) . '</span>';
    } elseif ( is_archive() ) {
        echo ' <span class="sep">/</span> <span>' . esc_html( get_the_archive_title() ) . '</span>';
    }
    echo '</nav>';
}

function newcafe_pagination( ?WP_Query $query = null ): void {
    $max_pages = $query ? (int) $query->max_num_pages : (int) $GLOBALS['wp_query']->max_num_pages;
    if ( $max_pages <= 1 ) {
        return;
    }
    echo '<nav class="newcafe-pagination" aria-label="分页导航">';
    echo paginate_links( array(
        'total'   => $max_pages,
        'current' => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ),
        'prev_text' => '« 上一页',
        'next_text' => '下一页 »',
        'type'    => 'list',
    ) );
    echo '</nav>';
}

function newcafe_donation_html(): void {
    $qr = trim( (string) newcafe_option( 'donation_qr', '' ) );
    if ( '' === $qr ) {
        return;
    }
    $title = (string) newcafe_option( 'donation_title', '请作者喝杯咖啡' );
    $desc  = (string) newcafe_option( 'donation_desc', '' );
    ?>
    <section class="newcafe-donation" aria-label="打赏支持">
        <h2 class="newcafe-donation-title"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i> <?php echo esc_html( $title ); ?></h2>
        <?php if ( '' !== $desc ) : ?>
            <p class="newcafe-donation-desc"><?php echo esc_html( $desc ); ?></p>
        <?php endif; ?>
        <img src="<?php echo esc_url( $qr ); ?>" alt="打赏收款码" loading="lazy" decoding="async">
    </section>
    <?php
}

function newcafe_comment( WP_Comment $comment, array $args, int $depth ): void {
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'newcafe-comment' ); ?>>
        <article class="newcafe-comment-body">
            <div class="newcafe-comment-avatar"><?php echo get_avatar( $comment, 48 ); ?></div>
            <div class="newcafe-comment-main">
                <div class="newcafe-comment-head">
                    <strong><?php echo esc_html( get_comment_author() ); ?></strong>
                    <?php if ( (int) $comment->user_id === 1 ) : ?>
                        <span class="newcafe-author-badge">作者</span>
                    <?php endif; ?>
                    <time><?php echo esc_html( get_comment_date() . ' ' . get_comment_time() ); ?></time>
                </div>
                <div class="newcafe-comment-text">
                    <?php if ( '0' === $comment->comment_approved ) : ?>
                        <p class="newcafe-comment-pending">您的评论正在等待审核。</p>
                    <?php else : ?>
                        <?php comment_text(); ?>
                    <?php endif; ?>
                </div>
                <div class="newcafe-comment-actions">
                    <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
                    <?php edit_comment_link( '编辑' ); ?>
                </div>
            </div>
        </article>
    <?php
}
