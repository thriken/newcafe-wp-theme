<?php
/**
 * Template Name: GO跳转页
 * 用法：/go?url=https://www.baidu.com —— 显示过渡页，4 秒后自动跳转。
 *
 * @package newcafe
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$raw = isset( $_GET['url'] ) ? trim( (string) wp_unslash( $_GET['url'] ) ) : '';
if ( '' === $raw && isset( $_SERVER['QUERY_STRING'] ) ) {
    $query = sanitize_text_field( wp_unslash( $_SERVER['QUERY_STRING'] ) );
    if ( preg_match( '/^(?:url=)?(https?:\/\/[^\s&]+)/i', $query, $m ) ) {
        $raw = $m[1];
    }
}

$invalid = false;
$target  = '';
if ( '' === $raw ) {
    $invalid = true;
} else {
    $parsed = wp_parse_url( $raw );
    $scheme = is_array( $parsed ) && isset( $parsed['scheme'] ) ? strtolower( $parsed['scheme'] ) : '';
    if ( in_array( $scheme, array( 'http', 'https' ), true ) && ! empty( $parsed['host'] ) ) {
        $target = esc_url_raw( $raw );
    } else {
        $invalid = true;
    }
}

$home  = home_url( '/' );
$url   = $invalid ? $home : $target;
$delay = $invalid ? 3 : 4;
$host  = $invalid ? '' : (string) ( wp_parse_url( $url, PHP_URL_HOST ) ?: $url );
$title = $invalid ? '链接参数无效' : '正在前往目标网站';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="<?php echo esc_attr( (string) $delay ); ?>;url=<?php echo esc_url( $url ); ?>">
    <title><?php echo esc_html( $title ); ?> - <?php bloginfo( 'name' ); ?></title>
    <style>
        :root { --primary: #1565c0; --cyan: #00acc1; --accent: #e65100; --amber: #f9a825; --text: #1f2937; --muted: #6b7280; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            font: 16px/1.7 -apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang SC", "Microsoft YaHei", sans-serif;
            color: var(--text);
            background-color: #f4f6f9;
            background-image:
                radial-gradient(ellipse 55% 45% at 12% 10%, rgba(21,101,192,.09), transparent 70%),
                radial-gradient(ellipse 55% 45% at 88% 20%, rgba(230,81,0,.08), transparent 70%),
                radial-gradient(ellipse 60% 50% at 20% 88%, rgba(0,137,123,.08), transparent 70%),
                radial-gradient(ellipse 55% 45% at 86% 90%, rgba(123,31,162,.08), transparent 70%);
            background-attachment: fixed;
        }
        .go-card { width: min(100%, 460px); text-align: center; background: #fff; border-radius: 16px;
            padding: 36px 32px 30px; box-shadow: 0 12px 36px rgba(15,23,42,.10); position: relative; overflow: hidden; }
        .go-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #1565c0, #00acc1, #43a047, #f9a825, #e65100, #7b1fa2); }
        .go-spinner { width: 56px; height: 56px; margin: 0 auto 20px; border-radius: 50%;
            border: 4px solid #e6eef8; border-top-color: var(--primary); border-right-color: var(--cyan);
            animation: goSpin .9s linear infinite; }
        @keyframes goSpin { to { transform: rotate(360deg); } }
        .go-site { font-size: .82rem; color: var(--muted); letter-spacing: .04em; }
        .go-title { margin: 6px 0 10px; font-size: 1.35rem; font-weight: 700; }
        .go-host { display: inline-block; max-width: 100%; padding: 5px 14px; border-radius: 999px;
            background: #f0f5ff; color: var(--primary); font-size: .9rem; word-break: break-all; }
        .go-tip { margin: 16px 0 20px; color: var(--muted); font-size: .92rem; }
        .go-count { color: var(--accent); font-weight: 700; font-size: 1.15rem; }
        .go-bar { height: 5px; border-radius: 999px; background: #eef2f8; overflow: hidden; margin-bottom: 22px; }
        .go-bar span { display: block; height: 100%; width: 0; border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--cyan), var(--accent)); transition: width 1s linear; }
        .go-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .go-btn { display: inline-block; padding: 9px 20px; border: 0; border-radius: 999px; font-size: .9rem;
            font-weight: 600; text-decoration: none; cursor: pointer; }
        .go-btn-primary { background: linear-gradient(135deg, #1565c0, #00acc1); color: #fff; }
        .go-btn-primary:hover { color: #fff; opacity: .9; }
        .go-btn-ghost { background: #f0f2f6; color: var(--muted); }
        .go-btn-ghost:hover { color: var(--text); }
    </style>
</head>
<body>
    <div class="go-card">
        <div class="go-spinner" aria-hidden="true"></div>
        <div class="go-site"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
        <h1 class="go-title"><?php echo esc_html( $title ); ?></h1>
        <?php if ( ! $invalid ) : ?>
            <div class="go-host"><?php echo esc_html( $host ); ?></div>
            <p class="go-tip"><span class="go-count" id="go-count"><?php echo esc_html( (string) $delay ); ?></span> 秒后自动跳转，如未跳转请点击下方按钮</p>
        <?php else : ?>
            <p class="go-tip">请检查链接地址，<span class="go-count" id="go-count"><?php echo esc_html( (string) $delay ); ?></span> 秒后返回首页</p>
        <?php endif; ?>
        <div class="go-bar"><span id="go-bar"></span></div>
        <div class="go-actions">
            <?php if ( ! $invalid ) : ?>
                <a class="go-btn go-btn-primary" href="<?php echo esc_url( $url ); ?>" rel="noopener noreferrer">立即跳转</a>
            <?php endif; ?>
            <a class="go-btn go-btn-ghost" href="<?php echo esc_url( $home ); ?>">返回首页</a>
        </div>
    </div>
    <script>
        (function () {
            var total = <?php echo (int) $delay; ?>;
            var left = total;
            var count = document.getElementById('go-count');
            var bar = document.getElementById('go-bar');
            if (bar) bar.style.width = '0%';
            var timer = setInterval(function () {
                left -= 1;
                if (count) count.textContent = String(Math.max(left, 0));
                if (bar) bar.style.width = Math.round((total - Math.max(left, 0)) / total * 100) + '%';
                if (left <= 0) clearInterval(timer);
            }, 1000);
        })();
    </script>
</body>
</html>
