<?php
/**
 * 默认页面模板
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
                <?php $thumb = newcafe_thumbnail_html( get_the_ID(), 'newcafe_slide', true ); ?>
                <?php if ( '' !== $thumb ) : ?>
                    <div class="newcafe-article-thumb"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                <?php endif; ?>
                <div class="newcafe-article-content"><?php the_content(); ?></div>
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
