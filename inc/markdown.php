<?php
/**
 * Markdown 兼容层
 *
 * 1. 自动识别纯 Markdown 正文并解析为 HTML（不依赖第三方插件）。
 * 2. 修复旧文章里「已是 HTML 但残留 Markdown 片段」的内容（如列表、链接、粗体）。
 * 3. 内容中含 [markdown] 短代码时跳过，交给对应插件处理。
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 是否启用主题内置 Markdown 兼容，可用 newcafe_markdown_enabled 过滤器关闭。
 */
function newcafe_markdown_enabled(): bool {
    return (bool) apply_filters( 'newcafe_markdown_enabled', true );
}

function newcafe_has_markdown_shortcode( string $content ): bool {
    return false !== strpos( $content, '[markdown' ) || false !== stripos( $content, '<markdown' );
}

function newcafe_count_html_blocks( string $content ): int {
    return (int) preg_match_all(
        '#<\s*(?:p|div|ul|ol|li|h[1-6]|pre|table|blockquote|figure|section|article|nav|aside|header|footer)\b#i',
        $content
    );
}

/**
 * 粗略统计 Markdown 特征，用于判断正文是否为纯 Markdown。
 */
function newcafe_markdown_score( string $content ): int {
    $score = 0;
    if ( preg_match( '/^#{1,6}\s+\S/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/\*\*[^*\n]+\*\*/', $content ) ) {
        $score++;
    }
    if ( preg_match( '#\[[^\]\n]+\]\((?:https?:)?//[^)\s]+\)#i', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^\s*[-*+]\s+\S/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^\s*\d+[.)]\s+\S/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^```/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^>\s+\S/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^\|.+\|\s*$/m', $content ) ) {
        $score++;
    }
    if ( preg_match( '/^---+$/m', $content ) ) {
        $score++;
    }
    return $score;
}

function newcafe_is_markdown_content( string $content ): bool {
    if ( newcafe_count_html_blocks( $content ) >= 2 ) {
        return false;
    }
    return newcafe_markdown_score( $content ) >= 1;
}

function newcafe_get_parsedown() {
    if ( ! class_exists( 'Parsedown' ) ) {
        $file = get_template_directory() . '/inc/vendor/Parsedown.php';
        if ( is_readable( $file ) ) {
            require_once $file;
        }
    }
    if ( ! class_exists( 'Parsedown' ) ) {
        return null;
    }
    $parsedown = new Parsedown();
    $parsedown->setSafeMode( false );
    if ( method_exists( $parsedown, 'setBreaksEnabled' ) ) {
        $parsedown->setBreaksEnabled( true );
    }
    return $parsedown;
}

function newcafe_markdown_to_html( string $markdown ): string {
    $parsedown = newcafe_get_parsedown();
    if ( ! $parsedown ) {
        return $markdown;
    }
    return trim( $parsedown->text( $markdown ) );
}

/**
 * 把 <p> 内被 <br> 分隔的「- 项 / 1. 项」重建成真正的列表。
 */
function newcafe_rebuild_paragraph( string $inner ): string {
    $lines = preg_split( '#<br\s*/?>#i', $inner );
    if ( ! is_array( $lines ) || count( $lines ) < 2 ) {
        return '<p>' . $inner . '</p>';
    }

    $has_list = false;
    foreach ( $lines as $line ) {
        if ( preg_match( '/^\s*(?:[-*+]|&#8211;|&ndash;|–|\d+[.)])\s+\S/u', $line ) ) {
            $has_list = true;
            break;
        }
    }
    if ( ! $has_list ) {
        return '<p>' . $inner . '</p>';
    }

    $html      = '';
    $paragraph = array();
    $list_type = '';
    $list_items = array();

    $flush_paragraph = static function () use ( &$html, &$paragraph ) {
        if ( empty( $paragraph ) ) {
            return;
        }
        $html     .= '<p>' . implode( '<br />', $paragraph ) . '</p>';
        $paragraph = array();
    };

    $flush_list = static function () use ( &$html, &$list_type, &$list_items ) {
        if ( '' === $list_type || empty( $list_items ) ) {
            $list_type  = '';
            $list_items = array();
            return;
        }
        $html .= '<' . $list_type . '>';
        foreach ( $list_items as $item ) {
            $html .= '<li>' . $item . '</li>';
        }
        $html       .= '</' . $list_type . '>';
        $list_type   = '';
        $list_items  = array();
    };

    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( '' === $line ) {
            $flush_list();
            $flush_paragraph();
            continue;
        }
        if ( preg_match( '/^(?:[-*+]|&#8211;|&ndash;|–)\s+(.*)$/u', $line, $match ) ) {
            $flush_paragraph();
            if ( 'ul' !== $list_type ) {
                $flush_list();
                $list_type = 'ul';
            }
            $list_items[] = $match[1];
        } elseif ( preg_match( '/^\d+[.)]\s+(.*)$/u', $line, $match ) ) {
            $flush_paragraph();
            if ( 'ol' !== $list_type ) {
                $flush_list();
                $list_type = 'ol';
            }
            $list_items[] = $match[1];
        } else {
            $flush_list();
            $paragraph[] = $line;
        }
    }
    $flush_list();
    $flush_paragraph();

    return '' === trim( $html ) ? '<p>' . $inner . '</p>' : $html;
}

function newcafe_repair_legacy_markdown_chunk( string $chunk ): string {
    if ( '' === trim( $chunk ) ) {
        return $chunk;
    }

    // 去掉包住已有链接的方括号：[<a ...>文字</a>]
    $chunk = preg_replace( '#\[(<a\b[^>]*>.*?</a>)\]#is', '$1', $chunk );

    // 行内 Markdown 链接 [文字](url)
    $chunk = preg_replace_callback(
        '#\[([^\]\n]+)\]\((https?://[^\s)]+)\)#i',
        static function ( array $matches ): string {
            $url = esc_url( $matches[2] );
            if ( '' === $url ) {
                return $matches[0];
            }
            return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $matches[1] . '</a>';
        },
        $chunk
    );

    // 残留的 **粗体**
    $chunk = preg_replace( '/\*\*([^*\n]+)\*\*/u', '<strong>$1</strong>', $chunk );

    // 段落内的 - 列表 / 1. 列表
    $chunk = preg_replace_callback(
        '#<p\b[^>]*>(.*?)</p>#is',
        static function ( array $matches ): string {
            if ( false === stripos( $matches[1], '<br' ) ) {
                return $matches[0];
            }
            return newcafe_rebuild_paragraph( $matches[1] );
        },
        $chunk
    );

    return $chunk;
}

function newcafe_repair_legacy_markdown( string $content ): string {
    if ( false === strpos( $content, '<' ) ) {
        return $content;
    }

    $parts = preg_split(
        '#(<pre\b[^>]*>.*?</pre>|<code\b[^>]*>.*?</code>|<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)#is',
        $content,
        -1,
        PREG_SPLIT_DELIM_CAPTURE
    );
    if ( ! is_array( $parts ) ) {
        return $content;
    }

    foreach ( $parts as $index => $part ) {
        if ( 1 === $index % 2 ) {
            continue;
        }
        $parts[ $index ] = newcafe_repair_legacy_markdown_chunk( $part );
    }

    return implode( '', $parts );
}

function newcafe_apply_markdown( string $content ): string {
    if ( ! newcafe_markdown_enabled() || '' === trim( $content ) ) {
        return $content;
    }
    if ( newcafe_has_markdown_shortcode( $content ) ) {
        return $content;
    }
    if ( newcafe_is_markdown_content( $content ) ) {
        return newcafe_markdown_to_html( $content );
    }
    return newcafe_repair_legacy_markdown( $content );
}

add_filter( 'the_content', 'newcafe_apply_markdown', 8 );
add_filter( 'the_excerpt', 'newcafe_apply_markdown', 8 );
