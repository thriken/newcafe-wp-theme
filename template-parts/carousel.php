<?php
/**
 * 首页统一轮播：置顶文章 / 最新文章
 *
 * @package newcafe
 */
$count  = max( 1, min( 8, absint( newcafe_option( 'carousel_count', 4 ) ) ) );
$source = (string) newcafe_option( 'carousel_source', 'sticky' );
$sticky = get_option( 'sticky_posts' );

if ( 'sticky' === $source && empty( $sticky ) ) {
    $source = 'recent';
}

$args = array(
    'post_type'           => 'post',
    'posts_per_page'      => $count,
    'ignore_sticky_posts' => 'sticky' !== $source,
    'no_found_rows'       => true,
);
if ( 'sticky' === $source ) {
    $args['post__in'] = array_map( 'absint', (array) $sticky );
    $args['orderby']  = 'post__in';
}

$carousel = new WP_Query( $args );
if ( ! $carousel->have_posts() ) {
    return;
}
?>
<section class="newcafe-carousel" aria-label="推荐文章轮播">
    <div class="newcafe-carousel-track">
        <?php
        $index = 0;
        while ( $carousel->have_posts() ) :
            $carousel->the_post();
            $thumb = newcafe_thumbnail_html( get_the_ID(), 'newcafe_slide', 0 === $index );
            ?>
            <div class="newcafe-slide <?php echo 0 === $index ? 'is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $index ); ?>">
                <?php if ( '' !== $thumb ) : ?>
                    <a class="newcafe-slide-media" href="<?php the_permalink(); ?>"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                <?php endif; ?>
                <div class="newcafe-slide-caption">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
                </div>
            </div>
            <?php
            $index++;
        endwhile;
        ?>
    </div>
    <?php if ( $index > 1 ) : ?>
        <button class="newcafe-carousel-prev" type="button" aria-label="上一张"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
        <button class="newcafe-carousel-next" type="button" aria-label="下一张"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
        <div class="newcafe-carousel-dots" aria-label="轮播导航">
            <?php for ( $i = 0; $i < $index; $i++ ) : ?>
                <button type="button" class="newcafe-carousel-dot <?php echo 0 === $i ? 'is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $i ); ?>" aria-label="第 <?php echo esc_attr( (string) ( $i + 1 ) ); ?> 张"></button>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>
<?php
wp_reset_postdata();
