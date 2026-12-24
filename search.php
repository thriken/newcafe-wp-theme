<?php
/**
 * 搜索结果
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-layout">
    <main class="newcafe-main" id="main">
        <header class="newcafe-archive-header">
            <h1>搜索：<?php echo esc_html( get_search_query() ); ?></h1>
            <?php if ( ! have_posts() ) : ?>
                <p>没有找到相关内容，试试其他关键词。</p>
            <?php endif; ?>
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
