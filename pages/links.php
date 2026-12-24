<?php
/**
 * Template Name: 友情链接
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-pagewrapper">
    <?php if ( has_nav_menu( 'pagemenu' ) ) : ?>
        <aside class="newcafe-pagesidebar" aria-label="页面导航">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'pagemenu',
                'container'      => false,
                'menu_class'     => 'newcafe-pagemenu',
                'fallback_cb'    => false,
            ) );
            ?>
        </aside>
    <?php endif; ?>

    <main class="newcafe-pagecontent" id="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php newcafe_breadcrumb(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'newcafe-page' ); ?>>
                <header class="newcafe-page-header">
                    <h1><?php the_title(); ?></h1>
                </header>
                <?php if ( trim( (string) get_the_content() ) !== '' ) : ?>
                    <div class="newcafe-article-content"><?php the_content(); ?></div>
                <?php endif; ?>

                <?php
                $bookmarks = get_bookmarks( array( 'orderby' => 'name', 'order' => 'ASC' ) );
                if ( ! empty( $bookmarks ) ) :
                    ?>
                    <div class="newcafe-link-grid">
                        <?php foreach ( $bookmarks as $bm ) : ?>
                            <?php
                            $url    = esc_url( $bm->link_url );
                            $host   = wp_parse_url( $bm->link_url, PHP_URL_HOST );
                            $host   = is_string( $host ) ? $host : '';
                            $name   = '' !== trim( (string) $bm->link_name ) ? (string) $bm->link_name : $host;
                            $desc   = trim( (string) $bm->link_description );
                            $notes  = trim( (string) $bm->link_notes );
                            $initial = function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1, 'UTF-8' ) : substr( $name, 0, 1 );
                            ?>
                            <a class="newcafe-link-card" href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer">
                                <span class="newcafe-link-card-head">
                                    <span class="newcafe-link-card-avatar"><?php echo esc_html( $initial ); ?></span>
                                    <span class="newcafe-link-card-title"><?php echo esc_html( $name ); ?></span>
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                </span>
                                <span class="newcafe-link-card-body">
                                    <?php if ( '' !== $desc ) : ?>
                                        <span class="newcafe-link-card-desc"><?php echo esc_html( $desc ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( '' !== $notes ) : ?>
                                        <span class="newcafe-link-card-notes"><?php echo esc_html( $notes ); ?></span>
                                    <?php endif; ?>
                                    <span class="newcafe-link-card-url"><?php echo esc_html( $host ?: $bm->link_url ); ?></span>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="newcafe-empty">暂无友情链接，可在后台「链接」中添加。</p>
                <?php endif; ?>
            </article>

            <?php
            if ( empty( newcafe_option( 'disable_comments' ) ) && ( comments_open() || get_comments_number() ) ) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </main>
</div>
<?php
get_footer();
