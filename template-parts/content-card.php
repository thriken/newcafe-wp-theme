<?php
/**
 * 卡片列表
 *
 * @package newcafe
 */
$custom = (bool) get_query_var( 'newcafe_custom_query', false );
$query  = $custom ? get_query_var( 'newcafe_query' ) : $GLOBALS['wp_query'];
if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
    echo '<p class="newcafe-empty">暂无文章。</p>';
    return;
}
?>
<div class="newcafe-card-grid" data-cols="<?php echo (int) newcafe_card_grid_columns( (int) $query->post_count ); ?>">
    <?php
    while ( $query->have_posts() ) :
        $query->the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'newcafe-card' ); ?>>
            <a class="newcafe-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                <?php
                $thumb = newcafe_thumbnail_html( get_the_ID(), 'newcafe_card' );
                echo '' !== $thumb ? $thumb : '<span class="newcafe-card-placeholder"><i class="fa-solid fa-image" aria-hidden="true"></i></span>';
                ?>
            </a>
            <div class="newcafe-card-body">
                <h2 class="newcafe-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p class="newcafe-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
                <?php newcafe_article_meta(); ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</div>
<?php
newcafe_pagination( $custom ? $query : null );
if ( $custom ) {
    wp_reset_postdata();
}
