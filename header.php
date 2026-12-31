<?php
/**
 * 全站页头
 *
 * @package newcafe
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<script>
(function () {
    var body = document.body;
    if (!body) { return; }
    var saved = null;
    try { saved = window.localStorage.getItem('newcafe-color-scheme'); } catch (e) {}
    var auto = body.classList.contains('newcafe-style-auto');
    var dark = body.classList.contains('newcafe-style-dark');
    if (saved === 'dark' || saved === 'light') {
        dark = saved === 'dark';
    } else if (auto && window.matchMedia) {
        dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        body.dataset.colorSchemeAuto = '1';
    }
    body.classList.toggle('newcafe-style-dark', dark);
    body.classList.toggle('newcafe-style-light', !dark);
    body.classList.remove('newcafe-style-auto');
})();
</script>
<?php wp_body_open(); ?>

<header class="newcafe-header" id="header">
    <div class="newcafe-container newcafe-header-inner">
        <div class="newcafe-brand">
            <button class="newcafe-menu-toggle" type="button" aria-label="展开菜单" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="newcafe-brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php bloginfo( 'name' ); ?>
                </a>
            <?php endif; ?>
            <?php $desc = get_bloginfo( 'description', 'display' ); ?>
            <?php if ( $desc ) : ?>
                <span class="newcafe-brand-desc" title="<?php echo esc_attr( $desc ); ?>"><?php echo esc_html( $desc ); ?></span>
            <?php endif; ?>
        </div>

        <nav class="newcafe-nav" id="nav-header" aria-label="主导航">
            <?php
            if ( has_nav_menu( 'nav' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'nav',
                    'container'      => false,
                    'menu_class'     => 'newcafe-menu',
                    'fallback_cb'    => false,
                ) );
            } else {
                echo '<ul class="newcafe-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">首页</a></li></ul>';
            }
            ?>
        </nav>

        <div class="newcafe-header-actions">
            <button class="newcafe-theme-toggle" type="button" aria-label="切换明暗主题" title="切换明暗主题" aria-pressed="false">
                <i class="fa-solid fa-moon newcafe-theme-icon-moon" aria-hidden="true"></i>
                <i class="fa-solid fa-sun newcafe-theme-icon-sun" aria-hidden="true"></i>
            </button>
            <button class="newcafe-search-toggle" type="button" aria-label="搜索">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <div class="newcafe-user-area">
                <?php if ( is_user_logged_in() ) : ?>
                    <span class="newcafe-user-name"><?php echo esc_html( wp_get_current_user()->display_name ); ?></span>
                    <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">退出</a>
                <?php else : ?>
                    <a href="<?php echo esc_url( wp_login_url( newcafe_current_url() ) ); ?>">登录</a>
                    <?php if ( get_option( 'users_can_register' ) ) : ?>
                        <a href="<?php echo esc_url( wp_registration_url() ); ?>">注册</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="newcafe-search-bar" hidden>
        <div class="newcafe-container"><?php get_search_form(); ?></div>
    </div>

    <?php $announcement = trim( (string) newcafe_option( 'announcement', '' ) ); ?>
    <?php if ( '' !== $announcement ) : ?>
        <div class="newcafe-speedbar">
            <div class="newcafe-container"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i> <?php echo esc_html( $announcement ); ?></div>
        </div>
    <?php endif; ?>
</header>
