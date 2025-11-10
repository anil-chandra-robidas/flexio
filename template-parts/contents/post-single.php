<?php

$image_size = _themename_option('blog_post_single_image_size', 'full');

?>

<article <?php post_class("post-single"); ?> id="post-<?php echo esc_attr(get_the_ID()); ?>">

	<?php if (has_post_thumbnail()) : ?>
		<div class="bc-post-single__feature-image feature-image">
			<?php the_post_thumbnail($image_size, ['class' => 'bc-post-item__thumbnail', 'alt' => get_the_title()]); ?>
			<?php
			$meta = get_post_meta(get_the_ID(), '_saasiva_post_options', true);

			$external_url = isset($meta['external_video_url']) ? $meta['external_video_url'] : '';

			if (!empty($external_url)):
			?>

				<a class="youtube-logo fresco" href="<?php echo esc_url($external_url); ?>">

				</a>
			<?php endif; ?>
		</div>
		<!-- /.bc-post-item__feature-image -->
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();
		?>
	</div>

	<div class="entry-footer">
		<?php _ThemeName_Blog::get_post_tags(); ?>
		<?php _ThemeName_Blog::get_socials_share(); ?>
	</div>


</article>