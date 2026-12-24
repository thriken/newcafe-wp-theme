<?php
/**
 * 评论模板
 *
 * @package newcafe
 */
if ( post_password_required() ) {
    return;
}
?>
<section id="comments" class="newcafe-comments" aria-label="评论区">
    <?php if ( have_comments() ) : ?>
        <h2 class="newcafe-comments-title"><?php echo esc_html( get_comments_number() . ' 条评论' ); ?></h2>
        <ol class="newcafe-comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
                'callback'    => 'newcafe_comment',
            ) );
            ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() ) : ?>
        <p class="newcafe-comments-closed">评论已关闭。</p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'          => '发表评论',
        'label_submit'         => '提交评论',
        'comment_notes_before' => '<p class="comment-notes">你的邮箱不会被公开。</p>',
        'comment_field'        => '<p class="comment-form-comment"><label for="comment">评论内容</label><textarea id="comment" name="comment" cols="45" rows="5" required></textarea></p>',
    ) );
    ?>
</section>
