<?php
/**
 * 全站页脚
 *
 * @package newcafe
 */
?>
<footer class="newcafe-footer" id="footer">
    <div class="newcafe-container">
        <?php
        $footer_areas = array( 'newcafe_footer_1', 'newcafe_footer_2', 'newcafe_footer_3', 'newcafe_footer_4' );
        $active_areas = array_values( array_filter( $footer_areas, 'is_active_sidebar' ) );
        $cols         = max( 1, min( 4, count( $active_areas ) ) );
        if ( ! empty( $active_areas ) ) :
            ?>
            <div class="newcafe-footer-widgets newcafe-footer-cols-<?php echo esc_attr( (string) $cols ); ?>">
                <?php foreach ( $active_areas as $area ) : ?>
                    <div class="newcafe-footer-col"><?php dynamic_sidebar( $area ); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="newcafe-footer-top">
            <div class="newcafe-footer-info">

                <?php
                $newcafe_year     = gmdate( 'Y' );
                $newcafe_sitename = get_bloginfo( 'name' );
                ?>
                <p>Copyright &copy; <?php echo esc_html( $newcafe_year . ' ' . $newcafe_sitename ); ?></p>
                <?php
                $newcafe_footer_meta = array();
                if ( ! empty( newcafe_option( 'show_sitemap', false ) ) ) {
                    $newcafe_sitemap_url = apply_filters( 'newcafe_sitemap_url', home_url( '/sitemap.xml' ) );
                    $newcafe_footer_meta[] = '<a href="' . esc_url( $newcafe_sitemap_url ) . '" target="_blank" rel="noopener noreferrer">Sitemap.xml</a>';
                }
                $newcafe_icp = trim( (string) newcafe_option( 'icp_number', '' ) );
                if ( '' !== $newcafe_icp ) {
                    $newcafe_footer_meta[] = '<a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener noreferrer">' . esc_html( $newcafe_icp ) . '</a>';
                }
                $newcafe_footer_meta[] = 'Theme By <a href="https://github.com/thriken/newcafe-wp-theme" target="_blank" rel="noopener noreferrer"> Thriken@github</a>';
                ?>
                <div class="newcafe-footer-meta">
                    <?php echo implode( '<span class="newcafe-footer-sep" aria-hidden="true">·</span>', $newcafe_footer_meta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
            </div>
            <?php
            $newcafe_footer_blocks = array();
            $newcafe_social_html  = newcafe_social_links_html();
            if ( '' !== $newcafe_social_html ) {
                $newcafe_footer_blocks['social'] = $newcafe_social_html;
            }
            $newcafe_footer_code = trim( (string) newcafe_option( 'footer_code', '' ) );
            if ( '' !== $newcafe_footer_code ) {
                $newcafe_footer_blocks['custom'] = $newcafe_footer_code;
            }
            $newcafe_stats_code = trim( (string) newcafe_option( 'stats_code', '' ) );
            if ( '' !== $newcafe_stats_code ) {
                $newcafe_footer_blocks['stats'] = $newcafe_stats_code;
            }
            $newcafe_footer_blocks = apply_filters( 'newcafe_footer_blocks', $newcafe_footer_blocks );
            $newcafe_is_script_only = static function ( string $html ): bool {
                $visible = preg_replace(
                    '#<script\b[^>]*>.*?</script>|<noscript\b[^>]*>.*?</noscript>|<style\b[^>]*>.*?</style>|<!--.*?-->#is',
                    '',
                    $html
                );
                return '' === trim( (string) $visible );
            };
            if ( ! empty( $newcafe_footer_blocks ) ) :
                ?>
                <div class="newcafe-footer-blocks">
                    <?php foreach ( $newcafe_footer_blocks as $newcafe_block_key => $newcafe_block_html ) : ?>
                        <?php
                        $newcafe_block_classes = 'newcafe-footer-block newcafe-footer-block-' . sanitize_html_class( (string) $newcafe_block_key );
                        if ( $newcafe_is_script_only( (string) $newcafe_block_html ) ) {
                            $newcafe_block_classes .= ' newcafe-footer-block-scriptonly';
                        }
                        ?>
                        <div class="<?php echo esc_attr( $newcafe_block_classes ); ?>">
                            <?php echo $newcafe_block_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>

<button class="newcafe-back-top" type="button" aria-label="返回顶部" hidden>
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

<div class="newcafe-lightbox" hidden role="dialog" aria-modal="true" aria-label="图片预览">
    <button class="newcafe-lightbox-close" type="button" aria-label="关闭"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <img src="" alt="">
</div>

<?php wp_footer(); ?>
</body>
</html>
