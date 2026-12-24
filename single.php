<?php
/**
 * 文章详情页
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-layout">
    <main class="newcafe-main" id="main">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php newcafe_breadcrumb(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'newcafe-article' ); ?>>
                <header class="newcafe-article-header">
                    <h1 class="newcafe-article-title"><?php the_title(); ?></h1>
                    <?php newcafe_article_meta(); ?>
                </header>

                <?php $ad_top = (string) newcafe_option( 'post_ad_top', '' ); ?>
                <?php if ( '' !== trim( $ad_top ) ) : ?>
                    <div class="newcafe-banner newcafe-banner-post-top"><?php echo $ad_top; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                <?php endif; ?>

                <?php $thumb = newcafe_thumbnail_html( get_the_ID(), 'newcafe_slide', true ); ?>
                <?php if ( '' !== $thumb ) : ?>
                    <div class="newcafe-article-thumb"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                <?php endif; ?>

                <div class="newcafe-article-content">
                    <?php
                    the_content();
                    wp_link_pages( array(
                        'before' => '<nav class="newcafe-page-links">' . '分页：',
                        'after'  => '</nav>',
                    ) );
                    ?>
                </div>

                <?php $tags = get_the_tag_list( '', ' ' ); ?>
                <?php if ( $tags ) : ?>
                    <div class="newcafe-article-tags"><i class="fa-solid fa-tags" aria-hidden="true"></i> <?php echo wp_kses_post( $tags ); ?></div>
                <?php endif; ?>

                <nav class="newcafe-article-nav" aria-label="上下篇">
                    <div class="prev"><?php previous_post_link( '← %link' ); ?></div>
                    <div class="next"><?php next_post_link( '%link →' ); ?></div>
                </nav>

                <?php get_template_part( 'template-parts/author-box' ); ?>
                <?php get_template_part( 'template-parts/donation' ); ?>
                <?php get_template_part( 'template-parts/related' ); ?>

                <?php $ad_bottom = (string) newcafe_option( 'post_ad_bottom', '' ); ?>
                <?php if ( '' !== trim( $ad_bottom ) ) : ?>
                    <div class="newcafe-banner newcafe-banner-post-bottom"><?php echo $ad_bottom; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                <?php endif; ?>
            </article>

            <?php
            if ( ! empty( newcafe_option( 'disable_comments' ) ) || ! comments_open() ) {
                echo '<p class="newcafe-comments-closed">评论已关闭。</p>';
            } else {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </main>
    <?php get_sidebar(); ?>
</div>
<?php
get_footer();
