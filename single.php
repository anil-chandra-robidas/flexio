<?php
get_header();


$sidebar = _ThemeName_Theme_Helper::render_sidebars('single');
$row_class = $sidebar['row_class'];
$column = $sidebar['column'];
$sidebar_class = $sidebar['layout'] == 'none' ? 'no-sidebar' : '';

?>
<div class="blog-single-content-area">
	<div class="container <?php echo esc_attr($sidebar_class);  ?>">
		<div class="blog-single-wrapper">

            <?php if (get_post_type() == 'post') {
                get_template_part('template-parts/contents/post-single', 'header');
            } ?>

			<div class="row <?php echo apply_filters('tc_row_class', $row_class); ?>">
				<div class="col-lg-<?php echo apply_filters('tc_column_class', $column); ?>">
					<?php while (have_posts()) :
						the_post();
						get_template_part('template-parts/contents/post-single');

						if (_themename_option('single_post_nav')) {
							_ThemeName_Blog::saasiva_post_nav();
						}
					endwhile; // End of the loop.

					if (_themename_option('author_info')) {
						_ThemeName_Blog::get_post_author_info();
					}

					if (comments_open() || get_comments_number()) :
						comments_template();
					endif;

					?>
				</div><!-- /.col-md-8 -->
				<?php echo (isset($sidebar['content']) && ! empty($sidebar['content'])) ? $sidebar['content'] : ''; ?>
			</div><!-- /.row -->

		</div>
		<!-- /.blog-archive-wrapper -->
	</div><!-- /.container -->

	<?php
		get_template_part('template-parts/contents/post', 'related');
	?>
</div><!-- #blog-single-content-area -->
<?php

get_footer();
