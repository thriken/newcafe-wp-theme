<?php
/**
 * 精简小工具：广告 / 聚合文章 / 最新评论 / 标签云 / 网站统计
 *
 * @package newcafe
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'widgets_init', 'newcafe_register_widgets' );
function newcafe_register_widgets(): void {
    register_widget( 'Newcafe_Ad_Widget' );
    register_widget( 'Newcafe_Posts_Widget' );
    register_widget( 'Newcafe_Comments_Widget' );
    register_widget( 'Newcafe_Tags_Widget' );
    register_widget( 'Newcafe_Stats_Widget' );
}

class Newcafe_Ad_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'newcafe_ad', 'newcafe-广告位', array( 'description' => '自定义广告或 HTML 代码。' ) );
    }

    public function widget( $args, $instance ) {
        $code = isset( $instance['code'] ) ? (string) $instance['code'] : '';
        if ( '' === trim( $code ) ) {
            return;
        }
        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', isset( $instance['title'] ) ? (string) $instance['title'] : '' );
        if ( '' !== $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        echo '<div class="newcafe-widget-ad">' . ( current_user_can( 'unfiltered_html' ) ? $code : wp_kses_post( $code ) ) . '</div>';
        echo $args['after_widget'];
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
            'code'  => current_user_can( 'unfiltered_html' ) ? (string) ( $new_instance['code'] ?? '' ) : wp_kses_post( (string) ( $new_instance['code'] ?? '' ) ),
        );
    }

    public function form( $instance ) {
        $title = esc_attr( $instance['title'] ?? '' );
        $code  = esc_textarea( $instance['code'] ?? '' );
        echo '<p><label>标题<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . $title . '"></label></p>';
        echo '<p><label>广告代码<textarea class="widefat" rows="5" name="' . esc_attr( $this->get_field_name( 'code' ) ) . '">' . $code . '</textarea></label></p>';
    }
}

class Newcafe_Posts_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'newcafe_posts', 'newcafe-聚合文章', array( 'description' => '按分类显示文章列表。' ) );
    }

    public function widget( $args, $instance ) {
        $query = new WP_Query( array(
            'cat'                 => absint( $instance['cat'] ?? 0 ),
            'posts_per_page'      => max( 1, min( 20, absint( $instance['num'] ?? 5 ) ) ),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        ) );
        if ( ! $query->have_posts() ) {
            return;
        }

        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', isset( $instance['title'] ) ? (string) $instance['title'] : '最新文章' );
        if ( '' !== $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        echo '<ul class="newcafe-widget-posts">';
        while ( $query->have_posts() ) {
            $query->the_post();
            echo '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a><time>' . esc_html( get_the_date( 'Y-m-d' ) ) . '</time></li>';
        }
        echo '</ul>';
        echo $args['after_widget'];
        wp_reset_postdata();
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
            'cat'   => absint( $new_instance['cat'] ?? 0 ),
            'num'   => absint( $new_instance['num'] ?? 5 ),
        );
    }

    public function form( $instance ) {
        $title = esc_attr( $instance['title'] ?? '最新文章' );
        $cat   = esc_attr( $instance['cat'] ?? '' );
        $num   = esc_attr( $instance['num'] ?? 5 );
        echo '<p><label>标题<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . $title . '"></label></p>';
        echo '<p><label>分类 ID<input class="tiny-text" name="' . esc_attr( $this->get_field_name( 'cat' ) ) . '" value="' . $cat . '"></label></p>';
        echo '<p><label>数量<input class="tiny-text" name="' . esc_attr( $this->get_field_name( 'num' ) ) . '" value="' . $num . '"></label></p>';
    }
}

class Newcafe_Comments_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'newcafe_comments', 'newcafe-最新评论', array( 'description' => '显示最近的评论。' ) );
    }

    public function widget( $args, $instance ) {
        $num      = max( 1, min( 20, absint( $instance['num'] ?? 5 ) ) );
        $comments = get_comments( array( 'number' => $num, 'status' => 'approve' ) );
        if ( empty( $comments ) ) {
            return;
        }

        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', isset( $instance['title'] ) ? (string) $instance['title'] : '最新评论' );
        if ( '' !== $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        echo '<ul class="newcafe-widget-comments">';
        foreach ( $comments as $comment ) {
            echo '<li>' . get_avatar( $comment, 36 ) . '<div><strong>' . esc_html( $comment->comment_author ) . '</strong>';
            echo '<a href="' . esc_url( get_comment_link( $comment ) ) . '">' . esc_html( wp_trim_words( $comment->comment_content, 24 ) ) . '</a></div></li>';
        }
        echo '</ul>';
        echo $args['after_widget'];
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
            'num'   => absint( $new_instance['num'] ?? 5 ),
        );
    }

    public function form( $instance ) {
        echo '<p><label>标题<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $instance['title'] ?? '最新评论' ) . '"></label></p>';
        echo '<p><label>数量<input class="tiny-text" name="' . esc_attr( $this->get_field_name( 'num' ) ) . '" value="' . esc_attr( $instance['num'] ?? 5 ) . '"></label></p>';
    }
}

class Newcafe_Tags_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'newcafe_tags', 'newcafe-标签云', array( 'description' => '显示文章标签。' ) );
    }

    public function widget( $args, $instance ) {
        $tags = get_tags( array( 'number' => max( 1, min( 50, absint( $instance['num'] ?? 20 ) ) ) ) );
        if ( empty( $tags ) ) {
            return;
        }

        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', isset( $instance['title'] ) ? (string) $instance['title'] : '标签云' );
        if ( '' !== $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        echo '<div class="newcafe-tag-cloud">';
        foreach ( $tags as $tag ) {
            echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a>';
        }
        echo '</div>';
        echo $args['after_widget'];
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
            'num'   => absint( $new_instance['num'] ?? 20 ),
        );
    }

    public function form( $instance ) {
        echo '<p><label>标题<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $instance['title'] ?? '标签云' ) . '"></label></p>';
        echo '<p><label>数量<input class="tiny-text" name="' . esc_attr( $this->get_field_name( 'num' ) ) . '" value="' . esc_attr( $instance['num'] ?? 20 ) . '"></label></p>';
    }
}

class Newcafe_Stats_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct( 'newcafe_stats', 'newcafe-网站统计', array( 'description' => '显示文章、评论、标签、页面、分类、友链等站点统计。' ) );
    }

    public function widget( $args, $instance ) {
        global $wpdb;

        $title         = isset( $instance['title'] ) ? (string) $instance['title'] : '网站统计';
        $establish     = $this->sanitize_establish_time( $instance['establish_time'] ?? '' );
        $post_counts   = wp_count_posts( 'post' );
        $page_counts   = wp_count_posts( 'page' );
        $comments      = wp_count_comments();
        $tag_counts    = wp_count_terms( array( 'taxonomy' => 'post_tag', 'hide_empty' => false ) );
        $cat_counts    = wp_count_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
        $link_count    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->links} WHERE link_visible = 'Y'" );
        $last_modified = $wpdb->get_var( "SELECT MAX(post_modified) FROM {$wpdb->posts} WHERE post_type IN ('post','page') AND post_status IN ('publish','private')" );
        $days          = max( 0, (int) floor( ( time() - (int) strtotime( $establish ) ) / DAY_IN_SECONDS ) );

        $stats = array(
            '文章总数' => (int) $post_counts->publish . ' 篇',
            '评论数目' => (int) $comments->approved . ' 条',
            '建站日期' => $establish,
            '运行天数' => $days . ' 天',
            '标签总数' => ( is_wp_error( $tag_counts ) ? 0 : (int) $tag_counts ) . ' 个',
            '页面总数' => (int) $page_counts->publish . ' 个',
            '分类总数' => ( is_wp_error( $cat_counts ) ? 0 : (int) $cat_counts ) . ' 个',
            '友链总数' => $link_count . ' 个',
            '最后更新' => $last_modified ? mysql2date( 'Y-m-d', $last_modified ) : '—',
        );
        if ( get_option( 'users_can_register' ) ) {
            $stats['用户总数'] = count( get_users( array( 'fields' => 'ID' ) ) ) . ' 个';
        }

        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', $title );
        if ( '' !== $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        echo '<dl class="newcafe-site-stats">';
        foreach ( $stats as $label => $value ) {
            echo '<div class="newcafe-stat"><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
        }
        echo '</dl>';
        echo $args['after_widget'];
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title'          => sanitize_text_field( $new_instance['title'] ?? '' ),
            'establish_time' => $this->sanitize_establish_time( $new_instance['establish_time'] ?? '' ),
        );
    }

    public function form( $instance ) {
        echo '<p><label>标题<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $instance['title'] ?? '网站统计' ) . '"></label></p>';
        echo '<p><label>建站日期<input class="widefat" name="' . esc_attr( $this->get_field_name( 'establish_time' ) ) . '" value="' . esc_attr( $instance['establish_time'] ?? '2014-08-01' ) . '" placeholder="YYYY-MM-DD"></label></p>';
    }

    private function sanitize_establish_time( $value ): string {
        $value = substr( trim( sanitize_text_field( (string) $value ) ), 0, 10 );
        if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) || false === strtotime( $value ) ) {
            return '2014-08-01';
        }
        return $value;
    }
}
