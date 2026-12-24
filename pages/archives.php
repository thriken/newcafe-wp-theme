<?php
/**
 * Template Name: 文章归档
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
                $posts = get_posts( array(
                    'post_type'      => 'post',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                    'no_found_rows'  => true,
                ) );

                if ( ! empty( $posts ) ) :
                    $groups = array();
                    foreach ( $posts as $p ) {
                        $key = mysql2date( 'Y-m', $p->post_date );
                        if ( ! isset( $groups[ $key ] ) ) {
                            $groups[ $key ] = array(
                                'label' => mysql2date( 'Y 年 n 月', $p->post_date ),
                                'items' => array(),
                            );
                        }
                        $groups[ $key ]['items'][] = $p;
                    }
                    ?>
                    <div class="newcafe-archives">
                        <?php $index = 0; foreach ( $groups as $key => $group ) : $index++; ?>
                            <details class="newcafe-archive-group" <?php echo $index <= 2 ? 'open' : ''; ?>>
                                <summary>
                                    <span class="newcafe-archive-label"><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?php echo esc_html( $group['label'] ); ?></span>
                                    <span class="newcafe-archive-count"><?php echo count( $group['items'] ); ?> 篇</span>
                                </summary>
                                <ul class="newcafe-archive-list">
                                    <?php foreach ( $group['items'] as $p ) : ?>
                                        <li>
                                            <time datetime="<?php echo esc_attr( mysql2date( 'Y-m-d', $p->post_date ) ); ?>"><?php echo esc_html( mysql2date( 'm-d', $p->post_date ) ); ?></time>
                                            <a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a>
                                            <span class="newcafe-archive-comments"><i class="fa-regular fa-comment" aria-hidden="true"></i> <?php echo esc_html( (string) get_comments_number( $p ) ); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="newcafe-empty">暂无已发布文章。</p>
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
