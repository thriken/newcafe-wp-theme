<?php
/**
 * 404 页面
 *
 * @package newcafe
 */
get_header();
?>
<div class="newcafe-container newcafe-404">
    <div class="newcafe-404-card">
        <span class="newcafe-404-code">404</span>
        <h1>页面走丢了</h1>
        <p>你访问的页面不存在或已删除。</p>
        <p><a class="newcafe-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">返回首页</a></p>
    </div>
</div>
<?php
get_footer();
