<?php
/**
 * newcafe 主题设置页
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function newcafe_default_options(): array {
    return array(
        // 常规
        'logo_image'          => '',
        'announcement'        => '',
        'disable_comments'    => false,
        'comment_login'       => false,
        'show_sitemap'        => false,
        'icp_number'          => '',
        // 布局
        'columns'             => 'two',
        'posts_per_page'      => 10,
        'style'               => 'light',
        'sidebar_position'    => 'right',
        'home_mode'           => 'card',
        // 内容
        'carousel_enabled'    => true,
        'carousel_source'     => 'sticky',
        'carousel_count'      => 4,
        'carousel_autoplay'   => false,
        'carousel_delay'      => 5000,
        'related_count'       => 4,
        'excerpt_length'      => 120,
        'random_image_api'    => 'https://picsum.photos/seed/{id}/800/500',
        'random_image_mode'   => 'direct',
        'home_ad'             => '',
        'post_ad_top'         => '',
        'post_ad_bottom'      => '',
        // 社交与打赏
        'github'              => '',
        'bilibili'            => '',
        'weibo'               => '',
        'xiaohongshu'         => '',
        'douyin'              => '',
        'telegram'            => '',
        'tiktok'              => '',
        'donation_title'      => '请作者喝杯咖啡',
        'donation_desc'       => '如果文章对你有帮助，欢迎打赏支持。',
        'donation_qr'         => '',
        // 附件代码
        'stats_code'          => '',
        'custom_css'          => '',
        'footer_code'         => '',
    );
}

function newcafe_get_options(): array {
    $saved = get_option( 'newcafe_options', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }
    return array_merge( newcafe_default_options(), $saved );
}

function newcafe_option( string $key, $default = '' ) {
    $options = newcafe_get_options();
    return $options[ $key ] ?? $default;
}

function newcafe_settings_tabs(): array {
    return array(
        'general' => '常规',
        'layout'  => '布局',
        'content' => '内容',
        'social'  => '社交与打赏',
        'code'    => '附件代码',
        'guide'   => '主题说明',
    );
}

function newcafe_settings_fields(): array {
    return array(
        'general' => array(
            'logo_image'       => array( 'Logo 图片地址', 'url', '留空显示站点名称。' ),
            'announcement'     => array( '顶部公告栏', 'text', '留空不显示。' ),
            'disable_comments' => array( '关闭全站评论区', 'checkbox', '' ),
            'comment_login'    => array( '评论需登录后发表', 'checkbox', '' ),
            'show_sitemap'     => array( '显示 sitemap.xml 链接', 'checkbox', '勾选后在页脚底部信息中显示站点地图链接。' ),
            'icp_number'       => array( '备案号', 'text', '填入后显示在页脚底部信息中，如「豫ICP备xxxxxxxx号-1」。' ),
        ),
        'layout' => array(
            'columns'          => array( '内容列数', 'select', array( 'two' => '双栏', 'one' => '单栏' ) ),
            'posts_per_page'   => array( '每页文章数量', 'number', '首页、分类、标签、搜索等列表统一生效，1~50 篇。推荐 4 / 9 / 12 / 16 等可均匀排布的数量，首页卡片会自动匹配 2~4 列，余数居中。' ),
            'style'            => array( '站点风格', 'select', array( 'light' => '浅色', 'dark' => '深色', 'auto' => '跟随系统' ) ),
            'sidebar_position' => array( '侧栏位置', 'select', array( 'right' => '右侧', 'left' => '左侧', 'none' => '不显示' ) ),
            'home_mode'        => array( '首页列表模式', 'select', array( 'card' => '卡片', 'list' => '列表' ) ),
        ),
        'content' => array(
            'carousel_enabled'  => array( '开启首页轮播', 'checkbox', '' ),
            'carousel_source'   => array( '轮播内容来源', 'select', array( 'sticky' => '置顶文章', 'recent' => '最新文章' ) ),
            'carousel_count'    => array( '轮播数量', 'number', '' ),
            'carousel_autoplay' => array( '轮播自动播放', 'checkbox', '' ),
            'carousel_delay'    => array( '自动播放间隔(ms)', 'number', '' ),
            'related_count'     => array( '相关文章数量', 'number', '' ),
            'excerpt_length'    => array( '摘要字数', 'number', '' ),
            'random_image_api'  => array( '无特色图随机图 API', 'text', '留空关闭；支持 {id} 占位符，如 https://picsum.photos/seed/{id}/800/500。' ),
            'random_image_mode' => array( '随机图 API 类型', 'select', array( 'direct' => '图片直链（浏览器直连，推荐）', 'json' => 'JSON 接口（服务端解析并缓存）' ) ),
            'home_ad'           => array( '首页横幅广告/代码', 'textarea', '仅管理员可保存原始 HTML。' ),
            'post_ad_top'       => array( '文章标题下广告/代码', 'textarea', '' ),
            'post_ad_bottom'    => array( '文章底部广告/代码', 'textarea', '' ),
        ),
        'social' => array(
            'github'         => array( 'GitHub', 'url', '填入后显示图标。' ),
            'bilibili'       => array( '哔哩哔哩', 'url', '' ),
            'weibo'          => array( '微博', 'url', '' ),
            'xiaohongshu'    => array( '小红书', 'url', '' ),
            'douyin'         => array( '抖音', 'url', '' ),
            'telegram'       => array( 'Telegram', 'url', '' ),
            'tiktok'         => array( 'TikTok', 'url', '' ),
            'donation_title' => array( '打赏标题', 'text', '' ),
            'donation_desc'  => array( '打赏说明', 'textarea', '' ),
            'donation_qr'    => array( '打赏收款码图片地址', 'url', '仅展示图片，不涉及积分或付费权限。' ),
        ),
        'code' => array(
            'stats_code'  => array( '统计代码', 'textarea', '输出到页脚。仅未过滤 HTML 权限用户可保存原始代码。' ),
            'custom_css'  => array( '附加 CSS', 'textarea', '输出到前台样式末尾。' ),
            'footer_code' => array( '附加页脚代码', 'textarea', '输出在页脚右侧小块（可放统计图标等可见元素）。' ),
        ),
        'guide' => array(),
    );
}

function newcafe_sanitize_options( $input ): array {
    $defaults = newcafe_default_options();
    $saved    = get_option( 'newcafe_options', array() );
    $output   = $defaults;
    $input    = is_array( $input ) ? $input : array();
    $can_raw  = current_user_can( 'unfiltered_html' );

    // 设置页按 TAB 分页提交：先保留其他 TAB 已保存的值，避免保存某一页时清空其余配置。
    if ( is_array( $saved ) ) {
        foreach ( $defaults as $key => $default ) {
            if ( array_key_exists( $key, $saved ) ) {
                $output[ $key ] = $saved[ $key ];
            }
        }
    }

    foreach ( $defaults as $key => $default ) {
        if ( ! array_key_exists( $key, $input ) ) {
            continue;
        }

        if ( is_bool( $default ) ) {
            $output[ $key ] = ! empty( $input[ $key ] );
            continue;
        }

        $value = is_scalar( $input[ $key ] ) ? wp_unslash( (string) $input[ $key ] ) : '';

        if ( in_array( $key, array( 'stats_code', 'custom_css', 'footer_code', 'home_ad', 'post_ad_top', 'post_ad_bottom' ), true ) ) {
            $output[ $key ] = $can_raw ? $value : wp_kses_post( $value );
            continue;
        }

        if ( in_array( $key, array( 'columns', 'style', 'sidebar_position', 'home_mode', 'carousel_source', 'random_image_mode' ), true ) ) {
            $allowed = newcafe_settings_fields();
            foreach ( $allowed as $group ) {
                if ( isset( $group[ $key ][2] ) && is_array( $group[ $key ][2] ) && array_key_exists( $value, $group[ $key ][2] ) ) {
                    $output[ $key ] = $value;
                    break;
                }
            }
            continue;
        }

        if ( in_array( $key, array( 'carousel_count', 'carousel_delay', 'related_count', 'excerpt_length' ), true ) ) {
            $output[ $key ] = absint( $value );
            continue;
        }

        if ( 'posts_per_page' === $key ) {
            $num            = absint( $value );
            $output[ $key ] = $num > 0 ? min( 50, $num ) : 10;
            continue;
        }

        if ( in_array( $key, array( 'logo_image', 'donation_qr' ), true ) ) {
            $output[ $key ] = esc_url_raw( $value );
            continue;
        }

        $output[ $key ] = sanitize_text_field( $value );
    }

    return $output;
}

function newcafe_settings_init(): void {
    register_setting( 'newcafe_settings_group', 'newcafe_options', array(
        'type'              => 'array',
        'sanitize_callback' => 'newcafe_sanitize_options',
        'default'           => newcafe_default_options(),
    ) );

    $fields = newcafe_settings_fields();
    foreach ( newcafe_settings_tabs() as $tab => $title ) {
        $page    = 'newcafe_settings_' . $tab;
        $section = 'newcafe_section_' . $tab;
        add_settings_section( $section, $title, '__return_false', $page );

        foreach ( $fields[ $tab ] ?? array() as $key => $field ) {
            add_settings_field(
                'newcafe_field_' . $key,
                $field[0],
                'newcafe_render_field',
                $page,
                $section,
                array( 'key' => $key, 'type' => $field[1], 'desc' => $field[2], 'choices' => $field[2] )
            );
        }
    }
}
add_action( 'admin_init', 'newcafe_settings_init' );

function newcafe_render_field( array $args ): void {
    $key     = $args['key'];
    $type    = $args['type'];
    $value   = newcafe_option( $key );
    $name    = 'newcafe_options[' . $key . ']';
    $id      = 'newcafe_opt_' . $key;
    $choices = is_array( $args['choices'] ) ? $args['choices'] : array();

    switch ( $type ) {
        case 'checkbox':
            echo '<label><input type="hidden" name="' . esc_attr( $name ) . '" value="0">';
            echo '<input type="checkbox" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="1" ' . checked( ! empty( $value ), true, false ) . '>';
            echo ' 开启</label>';
            break;

        case 'select':
            echo '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '">';
            foreach ( $choices as $opt_val => $opt_label ) {
                echo '<option value="' . esc_attr( $opt_val ) . '" ' . selected( (string) $value, (string) $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
            }
            echo '</select>';
            break;

        case 'textarea':
            echo '<textarea name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" rows="6" class="large-text code">' . esc_textarea( (string) $value ) . '</textarea>';
            break;

        case 'number':
            echo '<input type="number" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $value ) . '" class="small-text">';
            break;

        case 'url':
        case 'text':
        default:
            echo '<input type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $value ) . '" class="regular-text">';
            break;
    }

    if ( ! empty( $args['desc'] ) && is_string( $args['desc'] ) ) {
        echo '<p class="description">' . esc_html( $args['desc'] ) . '</p>';
    }
}

function newcafe_settings_menu(): void {
    add_theme_page( 'newcafe 主题设置', '主题设置', 'manage_options', 'newcafe-settings', 'newcafe_settings_page' );
}
add_action( 'admin_menu', 'newcafe_settings_menu' );

function newcafe_settings_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $tabs = newcafe_settings_tabs();
    $tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
    if ( ! array_key_exists( $tab, $tabs ) ) {
        $tab = 'general';
    }
    ?>
    <div class="wrap">
        <h1>newcafe 主题设置</h1>
        <?php settings_errors(); ?>
        <h2 class="nav-tab-wrapper">
            <?php foreach ( $tabs as $key => $label ) : ?>
                <a href="<?php echo esc_url( add_query_arg( 'tab', $key, admin_url( 'themes.php?page=newcafe-settings' ) ) ); ?>"
                   class="nav-tab <?php echo $tab === $key ? 'nav-tab-active' : ''; ?>"><?php echo esc_html( $label ); ?></a>
            <?php endforeach; ?>
        </h2>
        <?php if ( 'guide' === $tab ) : ?>
            <?php newcafe_settings_guide_html(); ?>
        <?php else : ?>
            <form method="post" action="options.php">
                <?php settings_fields( 'newcafe_settings_group' ); ?>
                <table class="form-table" role="presentation">
                    <tbody>
                        <?php do_settings_fields( 'newcafe_settings_' . $tab, 'newcafe_section_' . $tab ); ?>
                    </tbody>
                </table>
                <?php submit_button(); ?>
            </form>
        <?php endif; ?>
    </div>
    <?php
}

function newcafe_settings_guide_html(): void {
    ?>
    <div class="newcafe-guide">
        <h2>主题简介</h2>
        <p><strong>newcafe <?php echo esc_html( NEWCAFE_VERSION ); ?></strong> 是基于 PHP 8.0+ 开发的 WordPress 经典主题，单作者发布，无会员等级、无积分、无付费权限。普通访客可直接阅读并评论；注册用户为「读者」角色，仅用于查看登录可见内容。</p>
        <p>全站头像使用本地生成的 SVG 首字母头像，不请求 Gravatar 或任何第三方头像服务；前端为原生 ES6 + CSS 变量，不依赖 jQuery 1.x 与构建工具。</p>

        <h2>权限模式</h2>
        <table class="widefat striped">
            <thead><tr><th style="width:140px">可见范围</th><th>短代码</th><th>判定方式</th></tr></thead>
            <tbody>
                <tr><td>所有人</td><td>不加短代码</td><td>直接显示</td></tr>
                <tr><td>登录读者</td><td><code>[login]...[/login]</code> 或 Git 旧写法 <code>[vip]...[/vip]</code></td><td>只要已登录 WordPress 账号即可查看</td></tr>
                <tr><td>回复后可见</td><td><code>[reply]...[/reply]</code></td><td>本文下有已审核的本人评论（登录用户按账号邮箱、访客按评论邮箱 Cookie）后刷新查看</td></tr>
            </tbody>
        </table>

        <h2>短代码速查</h2>
        <table class="widefat striped">
            <thead><tr><th style="width:180px">短代码</th><th style="width:220px">参数</th><th>说明</th></tr></thead>
            <tbody>
                <tr>
                    <td><code>[login]内容[/login]</code></td>
                    <td><code>notice</code>：未登录提示语</td>
                    <td>仅登录读者可见；未登录时显示登录引导。</td>
                </tr>
                <tr>
                    <td><code>[reply]内容[/reply]</code></td>
                    <td><code>notice</code>：未回复提示语</td>
                    <td>在本篇文章发表并通过审核的评论后可见。</td>
                </tr>
                <tr>
                    <td><code>[notice]内容[/notice]</code></td>
                    <td><code>type</code>：info / success / warning / error，默认 info</td>
                    <td>彩色提示框。兼容旧写法 <code>v_notice</code>、<code>v_tips</code>、<code>v_warn</code>、<code>v_error</code>、<code>v_blue</code>、<code>v_act</code>。</td>
                </tr>
                <tr>
                    <td><code>[collapse title="标题"]内容[/collapse]</code></td>
                    <td><code>title</code>：折叠标题，默认「展开查看」</td>
                    <td>原生 <code>&lt;details&gt;</code> 折叠面板，支持在内部嵌套其他短代码。</td>
                </tr>
                <tr>
                    <td><code>[dl url="地址" name="按钮文字" size="大小"]</code></td>
                    <td><code>url</code> / Git 旧写法 <code>href</code>；<code>name</code> 默认「立即下载」</td>
                    <td>下载按钮；兼容 Git 写法 <code>[dl href="地址"]按钮文字[/dl]</code>。</td>
                </tr>
                <tr>
                    <td><code>[list cat="分类ID" num="5"]</code></td>
                    <td><code>cat</code>：分类 ID；<code>num</code>：1~20；带内容时按行输出列表</td>
                    <td>无内容时按分类输出文章列表；兼容 Git 写法 <code>[list]每行一项[/list]</code>。</td>
                </tr>
            </tbody>
        </table>

        <h2>短代码示例</h2>
        <pre><code>[login]
这里的内容只有登录读者能看到。
[/login]

[reply notice="在下方留言后刷新本页即可查看。"]
回复本文后可见的内容。
[/reply]

[notice type="warning"]注意：请备份数据后再操作。[/notice]

[collapse title="点击查看安装步骤"]
1. 上传主题并启用；2. 到「主题设置」填写选项。
[/collapse]

[dl url="https://example.com/demo.zip" name="下载示例包" size="2.4 MB"]

[list cat="3" num="6"]</code></pre>

        <h2>Git 主题短代码兼容</h2>
        <p>旧文章中的 Git 主题短代码可直接沿用，无需逐篇改写；已兼容：提示框 <code>v_notice</code>（绿）、<code>v_tips</code>（灰）、<code>v_warn</code>（黄）、<code>v_error</code>（红）、<code>v_blue</code>（蓝）、<code>v_act</code>（蓝边框）；按钮 <code>dl</code>（支持 <code>href</code>）、<code>gt</code>、<code>dm</code>、<code>gb</code>、<code>bb</code>、<code>yb</code>、<code>lhb</code>、<code>demo</code>、<code>download</code>；隐藏内容 <code>reply</code>、<code>vip</code>；展开 <code>collapse</code>；列表 <code>list</code>；下载面板 <code>fanctdl</code>、<code>dltable</code>；文章卡片 <code>neilian</code>、<code>wailian</code>；媒体 <code>video</code>、<code>audio</code>、<code>netmusic</code>。</p>
        <p>按主题定位，以下付费/营销类短代码<strong>不再支持</strong>：<code>secret</code>（密码/微信关注查看）、<code>pax</code> / <code>pay</code> / <code>points_*</code>（付费与积分）、<code>phpcode</code>（执行上传目录 PHP 代码，存在安全风险）。<code>wailian</code> 仅生成外链卡片，不远程抓取目标网页标题以免阻塞页面。</p>

        <h2>侧栏与小工具</h2>
        <p>后台「外观 → 小工具」提供 3 个侧栏：<strong>全站侧栏</strong>（所有双栏页面最前）、<strong>首页/归档侧栏</strong>（首页、分类、标签、搜索、作者页）、<strong>文章页侧栏</strong>（仅文章页）。当主题设置中选择「单栏」或「不显示侧栏」时，侧栏不会输出。</p>
        <p>主题自带 5 个统一样式的小工具：<code>newcafe-广告位</code>、<code>newcafe-聚合文章</code>、<code>newcafe-最新评论</code>、<code>newcafe-标签云</code>、<code>newcafe-网站统计</code>（文章/评论/标签/页面/分类/友链数、建站日期与运行天数、最后更新）。建议全站侧栏放搜索与标签云，首页/归档侧栏放最新评论与分类目录，文章页侧栏保持精简（正文底部已有相关文章模块）。原生「分类目录」小工具已按主题样式美化。</p>
        <p>页脚另提供「页脚栏 1~4」4 个区域，放几个就自动显示几栏（1~4 栏），窄屏自动改为 2 栏 / 1 栏。</p>

        <h2>广告与代码注入</h2>
        <p>「内容」TAB 提供 3 处广告/代码位：首页横幅、文章标题下、文章底部；「附件代码」TAB 提供统计代码、附加 CSS、页脚代码。仅具备 <code>unfiltered_html</code> 权限的账号可保存原始 HTML。侧栏广告请按需使用 <code>newcafe-广告位</code> 小工具，避免与上述位置重复。</p>

        <h2>内置页面模板</h2>
        <p>新建页面时可在「页面属性 → 模板」选择：<strong>友情链接</strong>（读取后台「链接」列表，6 色晕色卡片）、<strong>文章归档</strong>（按月折叠的全部文章列表）、<strong>GO跳转页</strong>（访问 <code>/go?url=https://www.baidu.com</code> 显示过渡页，4 秒后自动跳转，仅允许 http/https 地址）。页面导航中已自动隐藏「微信登录」「投稿」入口。</p>

        <h2>常见问题</h2>
        <ul>
            <li><strong>轮播不显示？</strong>「内容」TAB 中轮播默认取置顶文章，若没有置顶文章会自动改用最新文章；也可手动切换来源或关闭轮播。</li>
            <li><strong>无特色图怎么办？</strong>「内容」TAB 的「无特色图随机图 API」默认使用 <code>https://picsum.photos/seed/{id}/800/500</code>，<code>{id}</code> 会替换为文章 ID，保证同文同图；留空则关闭，改回图标占位。JSON 接口需选「JSON 接口」类型并支持 url / imgurl / image 等字段。</li>
            <li><strong>[reply] 写了评论仍看不到？</strong>评论需先通过审核；访客需使用同一邮箱发表评论且保留浏览器 Cookie，登录后评论按账号邮箱判定。</li>
            <li><strong>每页显示几篇文章？</strong>「布局」TAB 的「每页文章数量」可设置 1~50 篇，首页、分类、标签、搜索、归档统一生效。</li>
            <li><strong>页脚如何显示 sitemap 和备案号？</strong>「常规」TAB 勾选「显示 sitemap.xml 链接」并填写备案号即可，底部信息固定附带 <code>theme by thriken@github</code>。sitemap 默认指向 <code>/sitemap.xml</code>，若站点使用 WordPress 原生站点地图，可用 <code>newcafe_sitemap_url</code> 过滤器改为 <code>/wp-sitemap.xml</code>。</li>
            <li><strong>改动样式后没生效？</strong>主题静态资源带版本号，普通刷新即可；若使用了 CDN 或缓存插件，请同时清理缓存。</li>
        </ul>
    </div>
    <?php
}

function newcafe_settings_admin_style(): void {
    ?>
    <style>
        .appearance_page_newcafe-settings .nav-tab-wrapper { margin: 18px 0 0; border-bottom: 1px solid #c3c4c7; }
        .appearance_page_newcafe-settings .nav-tab { background: #f0f0f1; border: 1px solid #c3c4c7; border-bottom: 0; margin: 0 4px 0 0; padding: 8px 16px; font-size: 14px; line-height: 1.5; color: #2c3338; text-decoration: none; }
        .appearance_page_newcafe-settings .nav-tab:hover { background: #fff; color: #2271b1; }
        .appearance_page_newcafe-settings .nav-tab-active { background: #fff; border-bottom: 1px solid #fff; color: #2271b1; font-weight: 600; }
        .appearance_page_newcafe-settings form { margin-top: 0; background: #fff; border: 1px solid #c3c4c7; border-top: 0; padding: 16px 20px 8px; max-width: 960px; }
        .appearance_page_newcafe-settings .form-table th { width: 220px; }
        .appearance_page_newcafe-settings .form-table textarea.code { width: 100%; max-width: 720px; }
        .appearance_page_newcafe-settings .newcafe-guide { margin-top: 0; background: #fff; border: 1px solid #c3c4c7; border-top: 0; padding: 8px 22px 22px; max-width: 960px; font-size: 14px; line-height: 1.7; }
        .appearance_page_newcafe-settings .newcafe-guide h2 { font-size: 16px; margin: 22px 0 10px; padding-bottom: 6px; border-bottom: 1px solid #dcdcde; }
        .appearance_page_newcafe-settings .newcafe-guide h2:first-child { margin-top: 10px; }
        .appearance_page_newcafe-settings .newcafe-guide code { background: #f0f0f1; padding: 2px 5px; border-radius: 3px; font-family: Consolas, Monaco, monospace; }
        .appearance_page_newcafe-settings .newcafe-guide pre { background: #1e1e1e; color: #e5e7eb; padding: 14px 18px; border-radius: 6px; overflow-x: auto; }
        .appearance_page_newcafe-settings .newcafe-guide pre code { background: transparent; color: inherit; padding: 0; }
        .appearance_page_newcafe-settings .newcafe-guide table { margin: 10px 0 16px; }
        .appearance_page_newcafe-settings .newcafe-guide td, .appearance_page_newcafe-settings .newcafe-guide th { padding: 9px 12px; }
    </style>
    <?php
}
add_action( 'admin_head-appearance_page_newcafe-settings', 'newcafe_settings_admin_style' );
