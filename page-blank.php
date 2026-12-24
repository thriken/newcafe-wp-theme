<?php
/**
 * Template Name: 空白页面
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-pageblank">
    <main id="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'newcafe-page' ); ?>>
                <div class="newcafe-article-content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    </main>
</div>
<?php
get_footer();
