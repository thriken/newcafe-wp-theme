<?php
/**
 * 分类归档
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-layout">
    <main class="newcafe-main" id="main">
        <header class="newcafe-archive-header">
            <h1><?php single_cat_title( '分类：' ); ?></h1>
            <?php the_archive_description( '<div class="newcafe-archive-desc">', '</div>' ); ?>
        </header>
        <?php
        set_query_var( 'newcafe_custom_query', false );
        get_template_part( 'template-parts/content', (string) newcafe_option( 'home_mode', 'card' ) === 'list' ? 'excerpt' : 'card' );
        ?>
    </main>
    <?php get_sidebar(); ?>
</div>
<?php
get_footer();
