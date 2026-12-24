<?php
/**
 * 单作者信息卡（无 VIP、无积分、无 UM 依赖）
 *
 * @package newcafe
 */
?>
<section class="newcafe-author-box" aria-label="作者简介">
    <div class="newcafe-author-avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?></div>
    <div class="newcafe-author-info">
        <h2><?php echo esc_html( get_the_author() ); ?></h2>
        <p><?php echo esc_html( (string) get_the_author_meta( 'description' ) ); ?></p>
        <a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>">查看作者文章 →</a>
    </div>
</section>
