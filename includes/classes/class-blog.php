<?php

if (!class_exists('_ThemeName_Blog')) {

	class _ThemeName_Blog
	{
		public static function get_post_metas($post_id)
		{
			$blog_meta = _themename_option('blog_meta', true);
			$blog_meta_style = _themename_option('blog_meta_style', 'box');
			if ($blog_meta) {
				$blog_meta_layout = $blog_meta['enabled'];
				if ($blog_meta_layout):
					?>
                    <div class="bc-post-item__meta bc-post-item__meta--style-<?php echo esc_attr($blog_meta_style); ?>">
						<?php
						foreach ($blog_meta_layout as $key => $value) {

							switch ($key) {
								case 'category':
                                    $categories = get_the_category($post_id);
                                    if (!empty($categories)) {
                                        echo '<div class="bc-post-meta-item bc-post-meta-item--category">';
                                        foreach ($categories as $category) {
                                            echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="bc-post-meta-category">' . esc_html($category->name) . '</a> ';
                                        }
                                        echo '</div>';
                                    }
									break;

								case 'date':
									// Display the post date
									echo '<div class="bc-post-meta-item bc-post-meta-item--date"><span>'. get_the_time(get_option('date_format')) .'</span></div>';
									break;

								case 'author':
									// Display the author's name
									echo '<div class="bc-post-meta-item bc-post-meta-item--author"><span>'. get_the_author() .'</span></div>';
									break;

								case 'author_avatar':
									// Get the author avatar
									echo '<div class="bc-post-meta-item bc-post-meta-item--author-avatar"><span>'. get_avatar(get_the_author_meta('ID'), 20, '', get_the_author_meta('display_name')) .'</span></div>';
									break;

								case 'comment':
									// Display the number of comments
									echo '<div class="bc-post-meta-item bc-post-meta-item--comment"><span>'. get_comments_number_text('0 Comments', '1 Comment', '% Comments') .'</span></div>';
									break;

								case 'ago_time':
									// Display the time since the post was published
									echo '<div class="bc-post-meta-item bc-post-meta-item--ago-time"><span>'. human_time_diff(get_the_time('U'), current_time('timestamp')) .' ago</span></div>';
									break;
							}
						}
						?>
                    </div>
				<?php
				endif;
			}
		}

		public static function get_post_entry_cat()
		{
			// Hide category and tag text for pages.
			if ('post' === get_post_type()) {
				/* translators: used between list items, there is a space after the comma */
				$categories_list = get_the_category_list(esc_html__(' ', '_themename'));
				if ($categories_list) {
					/* translators: 1: list of categories. */
					printf(esc_html__(' %1$s', '_themename'), $categories_list); // WPCS: XSS OK.
				}
			}
		}

		/**
		 * Post Author
		 * @return void
		 * @since saasiva 1.0
		 */
		public static function posted_author_avatar()
		{
			global $post;
				$author_url = esc_url(get_author_posts_url(get_the_author_meta('ID')));
				$avatar = get_avatar(get_the_author_meta('ID'), 64);
				$display_name = get_the_author_meta('display_name');
				$designation = get_the_author_meta('designation');

				echo '<a class="url fn n post-author" href="' . $author_url . '">';
				echo wp_kses($avatar, true) . '<span class="post-author-info">';
				if ($display_name) {
				    echo '<span class="author-name">' . esc_html($display_name) . '</span>';
				}
				if ($designation) {
				    echo '<span class="author-designation">' . esc_html($designation) . '</span>';
				}
				echo '</span></a>';
		}

		/**
		 * Post View Count
		 * @param  int  $id
		 * @return string
		 */
		public static function post_view_count($id)
		{
			$post_id = get_the_ID();
			$count_key = 'post_views_count';
			$count = get_post_meta($post_id, $count_key, true);

			if ($count == '') {
				$count = 0;
				delete_post_meta($post_id, $count_key);
				add_post_meta($post_id, $count_key, '0');
			} else {
				$count++;
				update_post_meta($post_id, $count_key, $count);
			}

			$display_count = $count > 1000 ? round($count / 1000, 1) . 'K' : $count . ' Views';

			return '<span class="post_view_count">' . esc_html($display_count) . '</span></span>';
		}

		public function _themename_set_post_views($post_id = null)
		{
			if (is_null($post_id)) {
				return;
			}
			$countKey = 'post_views_count';
			$count = get_post_meta($post_id, $countKey, true);
			if ($count == '') {
				$count = 0;
				delete_post_meta($post_id, $countKey);
				add_post_meta($post_id, $countKey, '0');
			} else {
				$count++;
				update_post_meta($post_id, $countKey, $count);
			}
			return $count;
		}

		public static function get_socials_share()
		{
			$img_url = '';
			if (has_post_thumbnail() && wp_get_attachment_image_src(get_post_thumbnail_id(), false)) {
				$img_url = wp_get_attachment_image_src(get_post_thumbnail_id(), false);
			}
			$title = _themename_option('share_post_title', true);
			$show_facebook = _themename_option('show_facebook', true);
			$show_x = false;
			$show_pinterest = _themename_option('show_pinterest', true);
			$show_linkedin = _themename_option('show_linkedin', true);
			$show_youtube = _themename_option('show_youtube', true);
			$show__ins = _themename_option('show_ins', true);
			$show_email_share = _themename_option('show_email_share', true);

			?>
            <div class="tc-blog-share-link-wrapper">
                <div class="tag-title"><?php echo esc_html($title); ?></div>
                <ul class="social-share-link">
					<?php if ($show_facebook) : ?>
                        <li>
                            <a class="fb-social pxl-social-item" title="<?php echo esc_attr__('Facebook', '_themename'); ?>" target="_blank"
                               href="http://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
					<?php endif; ?>
					<?php if ($show__ins) : ?>
                        <li>
                            <a class="insta-social pxl-social-item" title="<?php echo esc_attr__('Instagram', '_themename'); ?>" target="_blank"
                               href="https://www.instagram.com/?url=<?php the_permalink(); ?>">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
					<?php endif; ?>
					<?php if ($show_linkedin) : ?>
                        <li>
                            <a class="lin-social pxl-social-item" title="<?php echo esc_attr__('LinkedIn', '_themename'); ?>" target="_blank"
                               href="http://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php the_title(); ?>%20">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </li>
					<?php endif; ?>
					<?php if ($show_pinterest) : ?>
                        <li>
                            <a class="pin-social pxl-social-item" title="<?php echo esc_attr__('Pinterest', '_themename'); ?>" target="_blank"
                               href="http://pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>&media=<?php echo esc_url($img_url[0]); ?>&description=<?php the_title(); ?>%20">
                                <i class="fa-brands fa-pinterest-p"></i>
                            </a>
                        </li>
					<?php endif; ?>

					<?php if ($show_youtube) : ?>
                        <li>
                            <a class="pin-social pxl-social-item" title="<?php echo esc_attr__('Youtube', '_themename'); ?>" target="_blank"
                               href="http://pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>&media=<?php echo esc_url($img_url[0]); ?>&description=<?php the_title(); ?>%20">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </li>
					<?php endif; ?>
					<?php if ($show_x) : ?>
                        <li>
                            <a class="tw-social pxl-social-item" title="<?php echo esc_attr__('X', '_themename'); ?>" target="_blank"
                               href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>%20">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </li>
					<?php endif; ?>

			        <?php if ($show_email_share) : ?>
                        <li>
                            <a href="mailto:?subject=Behind the Lens: My Journey Capturing Stories Through Portrait and …&amp;body=https://saasiva.test/behind-the-lens-my-journey-capturing-stories-through-portrait-and/" class="share_post share_email">
                                <i class="fa-regular fa-envelope"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
			<?php
		}

		public static function saasiva_post_nav() : void
		{
			$next_post = get_next_post();
			$pre_post = get_previous_post();


			if (!$next_post && !$pre_post) {
				return;
			}

			echo '<div class="single-post-navigation">';

			if (!empty($pre_post)) :
				echo '<div class="post-previous">';
				?>
                <a href="<?php echo get_the_permalink($pre_post->ID); ?>" class="single-post-nav">
                            <span class="post-nav-arrow">
                                <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 13L1 7L7 1" stroke="#ED0202" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                    <div class="post-nav-wrapper">
                        <p class="post-nav-title"><?php esc_html_e('Previous article', '_themename') ?></p>
                        <h4 class="post-title"><?php echo get_the_title($pre_post->ID) ?></h4>
                    </div>
                </a>
				<?php
				echo '</div>';
			endif;

			if (!empty($next_post)) :
				echo '<div class="post-next">';
				?>
                <a href="<?php echo get_the_permalink($next_post->ID); ?>" class="single-post-nav">

                    <div class="post-nav-wrapper">
                        <p class="post-nav-title"><?php esc_html_e('Next article', '_themename') ?></p>
                        <h4 class="post-title"><?php echo get_the_title($next_post->ID) ?></h4>
                    </div>

                    <span class="post-nav-arrow">
                                <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 13L7 7L1 1" stroke="#ED0202" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                </a>
				<?php
				echo '</div>';
			endif;
			echo '</div>';
		}

		/*
		 * Post Date
		 * @since saasiva 1.0
		 * @return void
		 */
		public static function saasiva_posted_on()
		{
			$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

			if (get_the_time('U') !== get_the_modified_time('U')) {
				$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>
		                <time class="updated" datetime="%3$s">%4$s</time>';
			}

			$time_string = sprintf(
				$time_string,
				esc_attr(get_the_date(DATE_W3C)),
				esc_html(get_the_date('M j, Y')),
				esc_attr(get_the_modified_date(DATE_W3C)),
				esc_html(get_the_modified_date('M j, Y'))
			);

			$posted_on = sprintf(
				'<a href="%s" rel="bookmark">%s</a>',
				esc_url(get_permalink()),
				$time_string
			);

			echo '<span class="posted-on">' . $time_string . '</span>'; // WPCS: XSS OK.

		}

		/**
		 * Post Pagination
		 * @param  boolean  $nav_query
		 * @return void
		 * @since saasiva 1.0
		 */
		public static function get_post_pagination($nav_query = false)
		{

			global $wp_query, $wp_rewrite;

			// Don't print empty markup if there's only one page.
			if ($GLOBALS['wp_query']->max_num_pages < 2) {
				return;
			}

			// Prepare variables
			$query = $nav_query ? $nav_query : $wp_query;
			$max = $query->max_num_pages;
			$current_page = max(1, get_query_var('paged'));
			$big = 999999;
			?>
            <nav id="post-pagination">
				<?php
				echo '' . paginate_links(array(
						'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
						'format'    => '?paged=%#%',
						'current'   => $current_page,
						'total'     => $max,
						'type'      => 'list',
						'prev_text' => '<i class="feather-chevron-left"></i>',
						'next_text' => '<i class="feather-chevron-right"></i>'
					)) . ' ';
				?>
            </nav><!-- .page-nav -->
			<?php
		}

		/**
		 * Post Read Time
		 * @param  int  $post_id
		 */
		public static function post_read_time($post_id)
		{
			$words = str_word_count(strip_tags(get_post_field('post_content', $post_id)));

			$read_time = ceil($words / 200);
			$read_time = $read_time > 1 ? $read_time . ' ' . __('min read', '_themename') : $read_time . ' ' . __('min read', '_themename');

			return '<span class="post-read-time">' . esc_html($read_time) . '</span>';
		}

		public static function get_post_author_info()
		{
			$user_email = get_the_author_meta('user_email');
			$user_avatar = get_avatar($user_email, 120);
			$user_first = get_the_author_meta('first_name');
			$user_last = get_the_author_meta('last_name');
			$user_description = get_the_author_meta('description');
			$designation = get_the_author_meta('designation');

			$avatar_html = $user_avatar ? '<div class="bc-author-box__avatar">' . $user_avatar . '</div>' : '';
			$name_html = ($user_first || $user_last) ? '<h5 class="bc-author-box__name">' . trim($user_first . ' ' . $user_last) . '</h5>' . (!empty($designation) ? '<span class="bc-author-box__designation">' . $designation . '</span>' : '') : '';
			$description = $user_description ? '<div class="bc-author-box__description">' . $user_description . '</div>' : '';

			$social_array = array(
				'facebook-f'  => get_the_author_meta('facebook'),
				'x-twitter'   => get_the_author_meta('twitter'),
				'linkedin-in' => get_the_author_meta('linkedin'),
				'instagram'   => get_the_author_meta('instagram'),
				'tiktok'      => get_the_author_meta('tiktok'),
				'youtube'     => get_the_author_meta('youtube'),
			);
			$social_html = '';
			foreach ($social_array as $key => $value) {
				$social_html .= !empty($value) ? '<a href="' . esc_url($value) . '" class="bc-author-box__social-link ' . esc_attr($key) . '" target="_blank"><i class="fab fa-' . esc_attr($key) . '"></i></a>' : '';
			}
			$social_html = !empty($social_html) ? '<div class="bc-author-box__social-wrapper">' . $social_html . '</div>' : '';

			if ((bool) $name_html || (bool) $description || (bool) $social_html) {
				echo '<div class="bc-author-box">' . $avatar_html . '<div class="bc-author-box__content">' . $name_html . $description . $social_html . '</div></div>';
			}
		}

        /**
         * Get all image sizes registered in WordPress
         *
         * @return array
         */
//		public static function get_all_image_sizes()
//		{
//			global $_wp_additional_image_sizes;
//
//			$default_image_sizes = ['thumbnail', 'medium', 'medium_large', 'large'];
//
//			$image_sizes = [];
//
//			foreach ($default_image_sizes as $size) {
//				$image_sizes[$size] = [
//					'width' => (int) get_option($size . '_size_w'),
//					'height' => (int) get_option($size . '_size_h'),
//					'crop' => (bool) get_option($size . '_crop'),
//				];
//			}
//
//			if ($_wp_additional_image_sizes) {
//				$image_sizes = array_merge($image_sizes, $_wp_additional_image_sizes);
//			}
//			return apply_filters('image_size_names_choose', $image_sizes);
//		}

		public static function get_all_image_sizes() {
			global $_wp_additional_image_sizes;

			$sizes = [];
			$all_sizes = get_intermediate_image_sizes();

			foreach ($all_sizes as $size) {
				if (isset($_wp_additional_image_sizes[$size])) {
					$sizes[$size] = [
						'width'  => $_wp_additional_image_sizes[$size]['width'],
						'height' => $_wp_additional_image_sizes[$size]['height'],
						'crop'   => $_wp_additional_image_sizes[$size]['crop'],
					];
				} else {
					// For default sizes like 'thumbnail', 'medium', etc.
					$sizes[$size] = [
						'width'  => (int) get_option("{$size}_size_w"),
						'height' => (int) get_option("{$size}_size_h"),
						'crop'   => (bool) get_option("{$size}_crop"),
					];
				}
			}

			return apply_filters('image_size_names_choose', $sizes);
		}


		/**
         * Get all image sizes with their attributes
         *
         * @return array
         */
		public static function get_image_sizes()
		{
			$wp_image_sizes = self::get_all_image_sizes();
			$image_sizes = [];

			foreach ($wp_image_sizes as $size_key => $size_attributes) {
				$control_title = ucwords(str_replace('_', ' ', $size_key));
				if (is_array($size_attributes)) {
					$control_title .= sprintf(' - %d x %d', $size_attributes['width'], $size_attributes['height']);
				}
				$image_sizes[$size_key] = $control_title;
			}
			$image_sizes['full'] = _x('Full', 'Image Size Control', '_themename');
			return $image_sizes;
		}

        public static function get_post_tags()
        {
            $show_tags = _themename_option('show_tags', false);
            $tags_title = _themename_option('tags_title', 'Tags : ');
            $single_tags_link = _themename_option('single_tags_link', true);

            if ($show_tags) {
                $posttags = get_the_tags();

                if ($posttags) {
                    ?>
                    <div class="single-tagcloud">
                        <?php
                        echo '<span class="tag-title">' . esc_html($tags_title) . '</span>';
                        foreach ($posttags as $tag) :
                            if ($single_tags_link) : ?>
                                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" rel="tag" class="article-tag"> <?php echo esc_html($tag->name); ?></a>
                            <?php else: ?>
                                <span rel="tag" class="article-tag"> <?php echo esc_html($tag->name); ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php
                }
            }
        }

		public static function trim_words($text, $length)
		{
			if ($length && str_word_count($text) > $length) {
				$text = explode(' ', $text, $length + 1);
				unset($text[$length]);
				$text = implode(' ', $text) . '...';
			}

			return $text ;
		}
	}
}