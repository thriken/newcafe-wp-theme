<?php
/**
 * 首页 / 博客主页
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-layout">
    <main class="newcafe-main" id="main">
        <?php if ( is_home() && ! is_paged() && ! empty( newcafe_option( 'carousel_enabled' ) ) ) : ?>
            <?php get_template_part( 'template-parts/carousel' ); ?>
        <?php endif; ?>

        <?php $home_ad = (string) newcafe_option( 'home_ad', '' ); ?>
        <?php if ( '' !== trim( $home_ad ) ) : ?>
            <div class="newcafe-banner newcafe-banner-home"><?php echo $home_ad; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
        <?php endif; ?>

        <?php
        $paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
        $query = new WP_Query( array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => max( 1, min( 50, (int) newcafe_option( 'posts_per_page', 10 ) ) ),
            'paged'               => $paged,
            'ignore_sticky_posts' => true,
            'orderby'             => 'date',
            'order'               => 'DESC',
        ) );
        set_query_var( 'newcafe_query', $query );
        set_query_var( 'newcafe_custom_query', true );
        get_template_part( 'template-parts/content', (string) newcafe_option( 'home_mode', 'card' ) === 'list' ? 'excerpt' : 'card' );
        ?>
    </main>
    <?php get_sidebar(); ?>
</div>
<?php
get_footer();
