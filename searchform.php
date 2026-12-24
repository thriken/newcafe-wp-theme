<?php
/**
 * 全站搜索表单：页头展开栏与侧栏搜索小工具共用
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$newcafe_search_id = wp_unique_id( 'newcafe-search-' );
?>
<form role="search" method="get" class="newcafe-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr( $newcafe_search_id ); ?>">搜索</label>
    <span class="newcafe-search-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
    <input type="search" id="<?php echo esc_attr( $newcafe_search_id ); ?>" class="newcafe-search-input" placeholder="搜索文章、源码、教程…" value="<?php echo esc_attr( is_search() ? get_search_query() : '' ); ?>" name="s" autocomplete="off">
    <button type="submit" class="newcafe-search-submit">搜索</button>
</form>
