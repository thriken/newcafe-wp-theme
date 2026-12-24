<?php
/**
 * 相关文章
 *
 * @package newcafe
 */
$post_id = get_the_ID();
$num     = max( 1, min( 12, absint( newcafe_option( 'related_count', 4 ) ) ) );
$cats    = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );

if ( empty( $cats ) ) {
    return;
}

$related = new WP_Query( array(
    'post_type'           => 'post',
    'posts_per_page'      => $num,
    'post__not_in'        => array( $post_id ),
    'category__in'        => $cats,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
) );

if ( ! $related->have_posts() ) {
    return;
}
?>
<section class="newcafe-related" aria-label="相关文章">
    <h2 class="newcafe-section-title">相关文章</h2>
    <div class="newcafe-related-grid">
        <?php
        while ( $related->have_posts() ) :
            $related->the_post();
            ?>
            <article class="newcafe-related-item">
                <a class="newcafe-related-media" href="<?php the_permalink(); ?>">
                    <?php
                    $thumb = newcafe_thumbnail_html( get_the_ID(), 'newcafe_thumb' );
                    echo '' !== $thumb ? $thumb : '<span class="newcafe-card-placeholder"><i class="fa-solid fa-image" aria-hidden="true"></i></span>';
                    ?>
                </a>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <time><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</section>
<?php
wp_reset_postdata();
