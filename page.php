<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage Saasiva
 * @since 1.0
 * @version 1.0
 */

get_header();
the_post();

$sidebar = _ThemeName_Theme_Helper::render_sidebars('page');
$row_class = $sidebar['row_class'];
$column = $sidebar['column'];
$container_type = _themename_meta_option(_themename_get_the_id(), '_rat_page_container_type', 'container', 'page_container_type', 'container');

$container_class = '';
$container_class = in_array($container_type, ['container-fluid', 'container']) ? $container_type : 'container';

?>
<div class="content-area">
    <div class="<?php echo esc_attr($container_class); ?>">
        <div class="row <?php echo apply_filters('tc_row_class', $row_class); ?>">
            <div id='main-content' class="col-lg-<?php echo apply_filters('tc_column_class', $column); ?>">
                <?php
                the_content(esc_html__('Read more!', '_themename'));
                wp_link_pages(array('before' => '<div class="page-links">' . esc_html__('Pages', '_themename') . ': ', 'after' => '</div>'));

                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) : ?>
                    <div class="comment-wrapper">
                        <?php comments_template(); ?>
                    </div>
                    <!-- /.comment-wrapper -->
                <?php endif; ?>
            </div>
            <?php
            echo (isset($sidebar['content']) && !empty($sidebar['content'])) ? $sidebar['content'] : '';
            ?>
        </div>
    </div>
</div>
<?php
get_footer();
