<?php
/**
 * 侧栏：全站侧栏 + 上下文侧栏
 *
 * @package newcafe
 */
if ( 'none' === (string) newcafe_option( 'sidebar_position', 'right' ) || 'one' === (string) newcafe_option( 'columns', 'two' ) ) {
    return;
}
?>
<aside class="newcafe-sidebar" id="sidebar" aria-label="侧栏">
    <?php if ( is_active_sidebar( 'newcafe_site' ) ) : ?>
        <?php dynamic_sidebar( 'newcafe_site' ); ?>
    <?php endif; ?>

    <?php if ( is_single() ) : ?>
        <?php if ( is_active_sidebar( 'newcafe_single' ) ) : ?>
            <?php dynamic_sidebar( 'newcafe_single' ); ?>
        <?php endif; ?>
    <?php elseif ( is_active_sidebar( 'newcafe_archive' ) ) : ?>
        <?php dynamic_sidebar( 'newcafe_archive' ); ?>
    <?php endif; ?>
</aside>
