<?php
get_header();

$sidebar = _ThemeName_Theme_Helper::render_sidebars('blog');
$row_class = $sidebar['row_class'];
$column = $sidebar['column'];
$container_type = _themename_option('blog_container_type');
$container_class = '';
$container_class = in_array($container_type, ['container-fluid', 'container']) ? $container_type : 'container';
$blog_layout = _themename_option('blog_layout');
$blog_grid_col = _themename_option('blog_grid_column');
$blog_layout_class = '';

if (!empty($blog_layout) && $blog_layout == 'blog_grid') {
	$blog_layout_class = 'tc-blog-posts--grid blog--grid blog-grid';
} elseif (!empty($blog_layout) && $blog_layout == 'blog_masonary') {
	$blog_layout_class = 'tc-blog-posts--masonry';
} else {
	$blog_layout_class = 'tc-blog-posts--classic';
}

// Column Class
if (!empty($blog_grid_col) && $blog_layout == 'blog_grid') {
	$blog_layout_class .= ' column-'.esc_attr($blog_grid_col);
}

?>

    <div class="blog-content-area">
        <div class="<?php echo esc_attr($container_class); ?>">
            <div class="blog-archive-wrapper">
                <div class="row<?php echo apply_filters('tc_row_class', $row_class); ?>">
                    <div id='main-content' class="col-lg-<?php echo apply_filters('tc_column_class', $column); ?>">
						<?php
						if (have_posts()) {
							echo '<div class="tc-blog-posts '.esc_attr($blog_layout_class).'">';
							while (have_posts()) {
								the_post();
								if ($blog_layout == 'blog_grid') {
									get_template_part('template-parts/contents/archive/post', 'grid');
								} elseif ($blog_layout == 'blog_masonary') {
									get_template_part('template-parts/contents/archive/post', 'masonry');
								} else {
									get_template_part('template-parts/contents/archive/post', 'standard');
								}
							}
							echo '</div>';
						} else {
							get_template_part('template-parts/contents/content', 'none');
						}
						?>
						<?php _ThemeName_Blog::get_post_pagination(); ?>
                    </div>
					<?php echo (isset($sidebar['content']) && !empty($sidebar['content'])) ? $sidebar['content'] : ''; ?>
                </div>
            </div>
            <!-- /.blog-archive-wrapper -->
        </div><!-- /.container -->
    </div><!-- .content-area -->

<?php

get_footer();
