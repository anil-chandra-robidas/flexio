
<div class="post-single--header">
	<h1 class="single-post-title"><?php echo the_title(); ?></h1>

	<div class="meta-wrapper">
		<ul class="single-post-meta">
			<li>
                <span class="post-meta-icon">
                    <?php echo themecrave_get_svg('triangle') ?>
                </span>

				<?php _ThemeName_Blog::get_post_entry_cat(); ?>
			</li>
			<li>
				<span class="post-meta-icon"><?php echo themecrave_get_svg('calendar') ?></span>
				<?php _ThemeName_Blog::saasiva_posted_on(); ?>
			</li>
			<li>
				<?php
				$post_id = get_the_ID();
				$like_count = get_post_meta($post_id, '_like_count', true);
				$like_count = $like_count ? $like_count : 0;
				?>
				<button class="post-like-toggle-btn" data-postid="<?php echo esc_attr($post_id); ?>">
					<span class="post-meta-icon"><?php echo themecrave_get_svg('heart') ?></span><span class="like-count"><?php echo esc_html($like_count); ?></span>
				</button>
			</li>

			<li>
				<span class="post-meta-icon"><?php echo themecrave_get_svg('eye') ?></span>
				<?php echo _ThemeName_Blog::post_view_count(get_the_ID()); ?>
			</li>

			<li>
				<span class="post-meta-icon"><?php echo themecrave_get_svg('clock') ?></span>
				<?php echo _ThemeName_Blog::post_read_time(get_the_ID()); ?>
			</li>
		</ul><!-- .entry-meta -->
	</div>
	<!-- /.meta-wrapper -->
</div>
<div class="post-single--author-info-meta">
	<div class="post-single--author-info">
		<?php _ThemeName_Blog::posted_author_avatar(); ?>
	</div>

	<div class="post-single--author-meta-statistics">
		<ul class="post-single--author-meta-statistics-list">
			<li>
                <span class="post-meta-icon">
                    <?php echo themecrave_get_svg('bookmark') ?>
                </span>
			</li>

			<li class="post-share-like-count">
                <span class="post-meta-icon">
                    <?php echo themecrave_get_svg('share') ?>
                </span>
                <span class="post-share-like-count-number">1.9K</span>
			</li>

			<li class="post-share-like-count">
                <span class="post-meta-icon">
                    <?php echo themecrave_get_svg('heart') ?>
                </span>
				<span class="post-share-like-count-number"><?php echo esc_html($like_count); ?></span>
			</li>
		</ul>
	</div>

</div>
