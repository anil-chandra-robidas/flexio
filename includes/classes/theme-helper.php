<?php
if (!defined('ABSPATH')) {
	exit;
}

if (!class_exists('_ThemeName_Theme_Helper')) {
	class _ThemeName_Theme_Helper
	{

		/**
		 * Constructor
		 */
		function __construct()
		{
			add_action('wp_body_open', array($this, 'saasiva_preloader_markup'), 1);
		}

		/**
		 * Utility methods
		 * ---------------
		 */
		//Add breadcrumbs
		public static function saasiva_breadcrumb()
		{
			global $post;
			$saasiva_opt = get_option('saasiva_opt');
			$brseparator = '<span class="separator"><i class="feather-chevron-right"></i> </span>';
			if (!is_home()) {
				echo '<div class="breadcrumbs">';
				echo '<a href="';
				echo esc_url(home_url('/'));
				echo '">';
				echo esc_html__('Home', '_themename');
				echo '</a>' . $brseparator;
				if (is_category() || is_single()) {
					$categories = get_the_category();
					if (count($categories) > 0) {
						echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '">' . esc_html($categories[0]->name) . '</a>';
					}
					if (is_single()) {
						if (count($categories) > 0) {
							echo '' . $brseparator;
						}
						the_title();
					}
				} elseif (is_page()) {
					if ($post->post_parent) {
						$anc = get_post_ancestors($post->ID);
						$title = get_the_title();
						foreach ($anc as $ancestor) {
							$output = '<a href="' . get_permalink($ancestor) . '" title="' . get_the_title($ancestor) . '">' . get_the_title($ancestor) . '</a>' . $brseparator;
						}
						echo wp_kses($output, array(
							'a'    => array(
								'href'  => array(),
								'title' => array()
							),
							'span' => array(
								'class' => array()
							)
						));
						echo '<span title="' . $title . '">' . $title . '</span>';
					} else {
						echo '<span>' . get_the_title() . '</span>';
					}
				} elseif (is_tag()) {
					single_tag_title();
				} elseif (is_day()) {
					printf(esc_html__('Archive for: %s', '_themename'), '<span>' . get_the_date() . '</span>');
				} elseif (is_month()) {
					printf(
						esc_html__('Archive for: %s', '_themename'),
						'<span>' . get_the_date(_x('F Y', 'monthly archives date format', '_themename')) . '</span>'
					);
				} elseif (is_year()) {
					printf(
						esc_html__('Archive for: %s', '_themename'),
						'<span>' . get_the_date(_x('Y', 'yearly archives date format', '_themename')) . '</span>'
					);
				} elseif (is_author()) {
					echo "<span>" . esc_html__('Archive for', '_themename');
					echo '</span>';
				} elseif (isset($_GET['paged']) && !empty($_GET['paged'])) {
					echo "<span>" . esc_html__('Blog Archives', '_themename');
					echo '</span>';
				} elseif (is_search()) {
					echo "<span>" . esc_html__('Search Results', '_themename');
					echo '</span>';
				} elseif (is_post_type_archive('fc_travel')) {
					echo "<span>" . esc_html__('Travel', '_themename');
				}
				echo '</div>';
			} else {
				echo '<div class="breadcrumbs">';
				echo '<a href="';
				echo esc_url(home_url('/'));
				echo '">';
				echo esc_html__('Home', '_themename');
				echo '</a>' . $brseparator;
				if (isset($saasiva_opt['blog_header_text']) && $saasiva_opt['blog_header_text'] != "") {
					echo esc_html($saasiva_opt['blog_header_text']);
				} else {
					echo esc_html__('Blog', '_themename');
				}
				echo '</div>';
			}
		}

		/**
		 * Render Sidebars
		 * @param  string  $args
		 * @return array
		 */
		public static function render_sidebars($args = 'blog')
		{
			$output = [];
			$prefix = '_rat_';


//			$layout = _themename_option($args . '_sidebar_layout', 'right');
//			$layout = _themename_meta_option(_themename_get_the_id(),  $prefix . $args . '_sidebar_layout', 'right', $args . '_sidebar_layout', 'right');
//
			if ( is_single() || is_archive() || is_home() || is_search()) {
				// For single post
				$layout = _themename_option($args . '_sidebar_layout', 'right');
				$sidebar_width = _themename_option($args . '_sidebar_def_width', '8');
				$sidebar_gap = _themename_option($args . '_sidebar_gap', '45');

			} elseif ( is_page() ) {
				$layout = _themename_meta_option(_themename_get_the_id(),  $prefix . 'page_sidebar_layout', 'right', 'page_sidebar_layout', 'right');
				$sidebar_width = _themename_meta_option(_themename_get_the_id(),  $prefix . $args . '_sidebar_def_width', '8', $args . '_sidebar_def_width', '8');
				$sidebar_gap = _themename_meta_option(_themename_get_the_id(),  $prefix . $args . '_sidebar_gap', '45', $args . '_sidebar_gap', '45');
			}

			$sidebar = 'sidebar_main-sidebar';
			$sidebar_class = $sidebar_style = '';

			if (isset($sidebar_gap) && $sidebar_gap != 'def' && $layout != 'default') {
				$layout_pos = $layout == 'left' ? 'right' : 'left';
				$sidebar_style = 'style="padding-' . $layout_pos . ': ' . $sidebar_gap . 'px;"';
			}


			$column = 12;

			if ($layout == 'left' || $layout == 'right') {
				$column = (int) $sidebar_width;
			} else {
				$sidebar = '';
			}

            if ( class_exists( 'WooCommerce' ) ) {
                if ( is_cart() || is_checkout() || is_single( 'product' ) ) {
                    $sidebar = '';
                }
            }

            if ( CONSTANT_WOOCOMMERCE_IS_ACTIVE && (is_shop() || is_product_category() || is_product_tag() || (is_tax() && is_woocommerce() ) )) {
                $sidebar = 'shop_products';
            }

            if ( is_single() ) {
                if ( function_exists( 'is_product' ) && is_product() ) {
                    $sidebar = '';
                }
            }

			// Woocommerce product single page sidebar with check Woocommerce plugin active
//			if ((function_exists('is_product') && is_product()) && (class_exists('WooCommerce'))) {
//				$sidebar = '';
//			}


			if (!is_active_sidebar($sidebar)) {
				$column = 12;
				$sidebar = '';
				$layout = 'none';
			}

			$output['column'] = $column;
			$output['row_class'] = $layout != 'none' ? ' sidebar_' . esc_attr($layout) : '';
			$output['layout'] = $layout;
			$output['content'] = '';

			if ($layout == 'left' || $layout == 'right') {
				$output['content'] .= '<div class="sidebar-container ' . $sidebar_class . 'col-lg-' . (12 - (int) $column) . '" ' . $sidebar_style . '>';
				if (is_active_sidebar($sidebar)) {

					$output['content'] .= "<aside class='sidebar'>";

					ob_start();
					dynamic_sidebar($sidebar);
					$output['content'] .= ob_get_clean();
					$output['content'] .= "</aside>";
				}
				$output['content'] .= "</div>";
			}

			return $output;
		}


		/**
		 * Preloader
		 * @return void
		 */
		public function saasiva_preloader_markup()
		{
			$preloader_switch = _themename_option('preloader_switch');
			$preloader_opt = _themename_option('preloader');
			$preloader_type = _themename_option('preloader-type');
			$preloader_img = _themename_option('preloader-images');
			$preloader_text = _themename_option('preloader_text');

			if ($preloader_switch) : ?>
				<div id="preloader">
					<?php if ($preloader_type == 'text') :
						$preloader_text = !empty($preloader_text) ? strtoupper($preloader_text) : strtoupper(get_bloginfo('name'));
						$preloader_text = str_split($preloader_text);
					?>
						<div class="page-loading-wrapper">
							<div class="loading loading07">
								<?php if (is_array($preloader_text)) {
									foreach ($preloader_text as $single) { ?>
										<span data-text="<?php echo esc_attr($single) ?>" class="letters-loading">
											<?php echo esc_html($single) ?>
										</span>
								<?php
									}
								}
								?>
							</div>
						</div>
						<?php elseif ($preloader_type == 'css') :
						if (!empty($preloader_opt)) :
							$style_name = substr($preloader_opt, 0, -2);
							$style_div = substr($preloader_opt, -1);
						?>
							<div id="loader">
								<div class="loader-inner <?php echo esc_attr($style_name); ?>">
									<?php for ($div = 0; $div < $style_div; $div++) : ?>
										<div></div>
									<?php endfor; ?>
								</div>
							</div><!-- /#loader -->
						<?php endif; ?>
					<?php elseif ($preloader_type == 'preloader-img') : ?>
						<?php $img = wp_get_attachment_image_src($preloader_img, 'full', true); ?>

						<img class="pr" src="<?php echo esc_url($img[0]); ?>" width="<?php echo esc_attr($img[1]); ?>" height="<?php echo
																																																										esc_attr($img[2]); ?>" alt="<?php get_bloginfo('name'); ?>" />
					<?php endif; ?>
				</div><!-- /#preloader -->
			<?php endif;
		}

		/**
		 * Render HTML
		 * @param  string  $args
		 * @return string
		 */
		public static function render_html($args)
		{
			return isset($args) ? $args : '';
		}

		/**
		 * Render Logo
		 * @return void
		 */
		public static function branding_logo()
		{

			$logo_main = _themename_option('main_logo');
			$sticky = _themename_option('sticky_logo');
			$retina_logo = _themename_option('retina_logo');
			$retina_sticky = _themename_option('retina_logo_sticky');
			$is_sticky_header = _themename_option('header_sticky');
			$transparent_logo = _themename_option('transparent_main_logo');
			$transparent_menu = _themename_option('transparent_menu');

			// Logo Callback
			$logo = !empty($logo_main['url']) ? $logo_main['url'] : '';
			$logo_contrast = !empty($sticky['url']) ? $sticky['url'] : '';
			$transparent_logo = !empty($transparent_logo['url']) ? $transparent_logo['url'] : '';
			$retina_logo = !empty($retina_logo['url']) ? $retina_logo['url'] : '';
			$retina_logo_sticky = !empty($retina_sticky['url']) ? $retina_sticky['url'] : '';

			// Logo Meta Callback
			$meta = get_post_meta(get_the_ID(), '_saasiva_page_options', true);

			$meta_true = isset($meta['meta_header_type']) ? $meta['meta_header_type'] : '0';

			if ($meta_true) {
				$logo = !empty($meta['meta_main_logo']['url']) ? $meta['meta_main_logo']['url'] : $logo;
				$logo_contrast = !empty($meta['meta_sticky_logo']['url']) ? $meta['meta_sticky_logo']['url'] : $logo_contrast;
				$retina_logo = !empty($meta['retina_logo']['url']) ? $meta['retina_logo']['url'] : $retina_logo;
				$retina_logo_sticky = !empty($meta['retina_logo_sticky']['url']) ? $meta['retina_logo_sticky']['url'] : $retina_logo_sticky;
			}

			?>

			<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
				<?php if (!empty($logo)) { ?>
					<img <?php if (!empty($retina_logo)) {
									echo 'srcset="' . esc_attr($retina_logo) . ' 2x"';
								} ?> src="<?php echo esc_url($logo); ?>" alt="<?php esc_attr(bloginfo('name')); ?>" class="main-logo" />

					<?php if ($logo_contrast !== '' && $is_sticky_header == true): ?>
						<img <?php if (!empty($retina_logo_sticky)) {
										echo 'srcset="' . esc_attr($retina_logo_sticky) . ' 2x"';
									} ?> src="<?php echo esc_url($logo_contrast); ?>"
							alt="<?php esc_attr(bloginfo('name')); ?>" class="logo-sticky">
					<?php endif; ?>

				<?php } elseif ($transparent_menu == true && $transparent_logo !== '') { ?>
					<img <?php if (!empty($retina_logo)) {
									echo 'srcset="' . esc_attr($retina_logo) . ' 2x"';
								} ?> src="<?php echo esc_url($transparent_logo); ?>" alt="<?php esc_attr(bloginfo('name')); ?>"
						class="main-logo transparent-logo" />

					<?php if ($logo_contrast !== '' && $is_sticky_header == true): ?>
						<img <?php if (!empty($retina_logo_sticky)) {
										echo 'srcset="' . esc_attr($retina_logo_sticky) . ' 2x"';
									} ?> src="<?php echo esc_url($logo_contrast); ?>"
							alt="<?php esc_attr(bloginfo('name')); ?>" class="logo-sticky">
					<?php endif; ?>

				<?php } else { ?>
					<h3><?php bloginfo('name'); ?></h3>
				<?php } ?>
			</a>
		<?php
		}

		public static function highlight_bracketed_text($title)
		{
			preg_match_all('/\[([^\]]*)\]/', $title, $matches);
			foreach ($matches[0] as $key => $value) {
				$title = str_replace($value, '<span class="highlight">' . $matches[1][$key] . '</span>', $title);
			}
			return $title;
		}
	}
	new _ThemeName_Theme_Helper();
}
