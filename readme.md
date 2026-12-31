# newcafe WordPress 主题

> 版本：1.3.9　|　PHP 8.0+　|　WordPress 6.0+
> 作者：thriken（<https://github.com/thriken/newcafe-wp-theme>）
> 主题截图：`screenshot.png`（1200 × 900）

## 主题定位

面向**单作者技术博客**的经典主题，无会员等级、无积分、无付费权限：

- 普通访客可直接阅读文章、发表评论；
- 注册用户统一为「读者」角色，仅用于查看登录可见内容；
- 「回复后可见」通过本人已审核评论判定，不涉及任何付费门槛；
- 兼容旧 `Git` 主题文章中的短代码、表格与代码块，迁移时无需逐篇改写。

视觉采用 Material 风格 + 淡色径向晕色渐变，列表相邻文章 6 色晕色交替，正文主容器最大宽度 `1440px`，响应式适配桌面、平板与手机。

## 目录结构

```text
newcafe/
├── style.css                  # 主题声明文件
├── functions.php              # 核心入口：资源、侧栏、过滤器、查询控制
├── header.php / footer.php    # 页头与页脚
├── index.php / single.php / page.php / archive.php
├── category.php / tag.php / search.php / comments.php / 404.php
├── searchform.php             # 前台统一搜索表单
├── page-blank.php             # 页面模板：空白页面
├── pages/
│   ├── links.php              # 页面模板：友情链接
│   ├── archives.php           # 页面模板：文章归档
│   └── go.php                 # 页面模板：GO跳转页
├── template-parts/            # 轮播、卡片/列表内容、作者卡、相关文章、打赏
├── inc/
│   ├── settings.php           # 主题设置页与「主题说明」
│   ├── template-tags.php      # 社交图标、随机图、版权等模板辅助函数
│   ├── markdown.php           # Markdown 自动解析与旧文章残留修复
│   ├── vendor/Parsedown.php   # 内置 Markdown 解析器
│   ├── shortcodes.php         # 本机短代码与 Git 兼容层
│   └── widgets.php            # 4 个内置小工具
├── assets/css/main.css        # 主样式（含深色模式与响应式）
├── assets/js/main.js          # 原生 ES6 交互与代码语言识别
├── screenshot.png             # 后台主题列表预览图
└── readme.md                  # 本文件
```

## 安装与启用

1. 将整个 `newcafe` 目录放入 `wp-content/themes/`；
2. 后台「外观 → 主题」启用 **newcafe**；
3. 到「外观 → 主题设置」按需要填写选项；
4. 到「外观 → 菜单」配置「主导航」「页面导航」，在「外观 → 小工具」安排侧栏与页脚栏。

主题不依赖构建工具与 jQuery，前端仅从 CDN 加载 Font Awesome 6.5.2 与 Prism.js 1.29.0（主题需能访问 `cdnjs.cloudflare.com`，否则图标与代码高亮将不可用，但版面仍可正常显示）。

## 主题设置

「外观 → 主题设置」分为 6 个 TAB，按页独立保存，不会互相清空。

| TAB | 主要选项 |
| --- | --- |
| 常规 | Logo 图片、顶部公告栏、关闭全站评论区、评论需登录后发表、显示 sitemap.xml 链接、备案号 |
| 布局 | 内容列数（双栏/单栏）、每页文章数量（1~50）、站点风格（浅色/深色）、侧栏位置（右/左/不显示）、首页列表模式（卡片/列表） |
| 内容 | 首页轮播开关/来源/数量/自动播放、相关文章数量、摘要字数、无特色图随机图 API、随机图 API 类型、3 处广告/代码位 |
| 社交与打赏 | GitHub、哔哩哔哩、微博、小红书、抖音、Telegram、TikTok；打赏标题、说明、收款码图片 |
| 附件代码 | 统计代码、附加 CSS、附加页脚代码（仅具备 `unfiltered_html` 权限的账号可保存原始 HTML） |
| 主题说明 | 权限模式、短代码速查与示例、Git 兼容清单、侧栏与广告位、内置页面模板、FAQ |

### 页脚底部信息

- 版权行**硬编码**为 `Copyright © $year $sitename`，年份自动更新，站点名取自「设置 → 常规 → 站点标题」；
- 勾选「显示 sitemap.xml 链接」后显示 `Sitemap.xml`，默认指向 `/sitemap.xml`，可用 `newcafe_sitemap_url` 过滤器改地址（例如改为 `/wp-sitemap.xml`）；
- 填写备案号后显示并链接到 `https://beian.miit.gov.cn/`；
- 固定附带 `Theme By Thriken@github`（链接到主题仓库）；
- 统计代码与附加页脚代码位置保持不变。

### 社交图标展示范围

7 个社交地址统一输出在**页脚右侧**（`.newcafe-footer-top`）的独立小块中；「附加页脚代码」「统计代码」也各占一个小块，启用即显示，纯脚本块不占位；留空的不输出，可通过 `newcafe_footer_blocks` 过滤器追加自定义小块。GO 跳转页是独立过渡页，不加载页脚。打赏模块只在文章页正文底部展示，且需填写收款码图片地址。

### 无特色图随机图

留空「无特色图随机图 API」即关闭；默认 `https://picsum.photos/seed/{id}/800/500`，`{id}` 替换为文章 ID 保证同文同图。

- **图片直链**（默认）：浏览器直接加载，不经过服务器；
- **JSON 接口**：服务端解析 `url` / `image` / `img` / `imgurl` / `image_url` / `pic` / `photo` / `src` 字段，结果缓存 30 分钟，失败时 30 分钟退避。

## 菜单、侧栏与小工具

- 导航菜单：`nav`（主导航，桌面端位于页头第二行左对齐，支持二级下拉与透明桥接区防误关；窄屏折叠为汉堡菜单）、`pagemenu`（页面导航，自动隐藏别名为 `weixin`、`push` 的页面）。
- 侧栏：`全站侧栏`、`首页/归档侧栏`、`文章页侧栏`，按页面组合显示。
- 页脚区：`页脚栏 1~4`，放几个小工具就自动显示 1~4 栏，窄屏降为 2 栏 / 1 栏。
- 内置小工具：`newcafe-广告位`、`newcafe-聚合文章`、`newcafe-最新评论`、`newcafe-标签云`、`newcafe-网站统计`（文章总数、评论数、建站日期、运行天数、标签数、页面数、分类数、友链总数、最后更新，可在小工具里设置标题与建站日期）。原生「分类目录」「友链」「日历」「搜索」等小工具也已按主题样式适配。

## 内置页面模板

新建页面时可在「页面属性 → 模板」选择：

- **友情链接**：读取后台「外观 → 链接」列表，6 色晕色卡片展示名称、域名、描述与备注；
- **文章归档**：按 `Y-m` 分组显示全部已发布文章，默认展开最近 2 个月，支持折叠；
- **GO跳转页**：访问 `/go?url=https://www.baidu.com`，显示 4 秒过渡页（倒计时、进度条、目标域名、立即跳转/返回首页）后自动跳转；仅允许 `http/https` 地址，非法或缺失参数 3 秒回首页；
- **空白页面**：无侧栏的纯内容页。

## 短代码

### 权限与常用短代码

| 短代码 | 参数 | 说明 |
| --- | --- | --- |
| `[login]...[/login]` | `notice` | 登录读者可见；未登录显示登录引导 |
| `[reply]...[/reply]` | `notice` | 本文下有已审核的本人评论后可见；站点管理员邮箱直接显示 |
| `[notice type="info"]...[/notice]` | `type`：`info` / `success` / `tips` / `warning` / `error` / `act` | 彩色提示框 |
| `[collapse title="标题"]...[/collapse]` | `title` | 原生 `<details>` 折叠面板，支持嵌套短代码 |
| `[dl url="..." name="..." size="..."]` | `url` / `href`、`name`、`size` | 下载按钮；兼容 `[dl href="地址"]文字[/dl]` |
| `[list cat="分类ID" num="5"]` | `cat`、`num` | 无内容时输出分类文章列表；有内容时按行输出 Git 风格列表 |

示例：

```text
[login]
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
```

### Git 主题兼容清单

旧文章中的 Git 短代码可直接沿用：

- 隐藏内容：`vip`（等同 `[login]`）；
- 提示框：`v_notice`（绿）、`v_tips`（灰）、`v_warn`（黄）、`v_error`（红）、`v_blue`（蓝）、`v_act`（蓝边框）；
- 按钮：`gt`、`dm`、`demo`、`download`、`gb`、`bb`、`yb`、`lhb`，以及 `[dl href="..."]`；
- 下载面板：`fanctdl`、`dltable`（含 `<table class="table table-bordered tdd">` 与 `magnet:` 磁力链）；
- 文章卡片：`neilian`、`wailian`（`<span>` 结构，避免破坏旧文章 `<p>` 段落）；
- 媒体：`video`、`audio`、`netmusic`；
- 列表：`[list]每行一项[/list]`。

按「无会员/无付费」定位，**不支持** `secret`（密码/微信关注查看）、`pax` / `pay` / `points_*`（付费与积分）、`phpcode`（执行上传目录 PHP，存在安全风险）。

## 旧文章兼容与代码高亮

- **明暗模式**：页头提供切换按钮（日/月图标），选择保存在浏览器 `localStorage`；「站点风格」可设浅色、深色或跟随系统，首屏内联脚本避免闪白；
- **卡片网格**：按当前页文章数量动态匹配 2~4 列（如 4→4 列、9→3 列 3+3+3、12→4 列、16→4 列；10 篇为 4+4+2），尾行不足时自动居中；
- **Markdown**：`inc/markdown.php` 自动识别纯 Markdown 正文并用内置 Parsedown 解析；旧文章里残留的 `- 列表`、`[文字](链接)`、`**粗体**` 会按需修复；含 `[markdown]` 短代码时仍交给对应插件；
- **代码块保护**：`the_content` 优先级 7 将 `<pre>` 中未转义的 HTML/PHP 源码转义为可见文本，已转义内容不会二次转义；
- **语言识别**：`Prism.manual = true`，`assets/js/main.js` 自动识别 `php`、`markup`、`css`、`javascript`、`bash`、`sql`、`json`（含无 `<?php` 的 PHP 片段判定），再调用 `Prism.highlightAll()`；
- **行号**：旧写法 `prettyprint linenums` 自动映射为 Prism `line-numbers`，宽行在代码块内部横向滚动，页面本身不出现横向滚动条；
- **头像**：通过 `pre_get_avatar` 全站输出本地生成的 SVG 首字母头像，前台作者卡、评论区与 WP 管理栏均不请求 Gravatar。

## 常见问题

- **轮播不显示？** 默认取置顶文章，无置顶时自动改用最新文章；也可在「内容」TAB 切换来源或关闭。
- **改动样式没生效？** 静态资源带 `NEWCAFE_VERSION` 版本号，普通刷新即可；使用 CDN 或缓存插件时请同时清理缓存。
- **sitemap 链接 404？** 默认指向 `/sitemap.xml`；若站点使用 WordPress 原生站点地图，可添加过滤器：

  ```php
  add_filter( 'newcafe_sitemap_url', static fn() => home_url( '/wp-sitemap.xml' ) );
  ```

- **磁力链被剥离？** 主题已把 `magnet` 加入 `wp_allowed_protocols`，且下载面板内容不二次 `wp_kses_post()`。

## 许可

GNU General Public License v2 or later（详见 `style.css` 头部声明）。
