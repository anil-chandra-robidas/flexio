<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * @class        _ThemeName_Enqueue_Script
 * @version      1.0
 * @category     Class
 * @author       ThemeCrave
 */
class _ThemeName_Enqueue_Script
{

	public $settings;
	protected static $instance = null;
	private $gtdu;
	private $use_minify;

	public static function instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function register_script()
	{
		$this->gtdu = get_template_directory_uri() . '/assets/';
		// Register action
		add_action('wp_enqueue_scripts', array($this, 'css_reg'));
		add_action('wp_enqueue_scripts', array($this, 'js_reg'));
		// Admin Enqueue
		add_action('admin_enqueue_scripts', array($this, 'admin_css_reg'));
		// Register custom JS on the footer
		add_action('wp_footer', array($this, '_themename_custom_js'), 100);
	}

	/* Register CSS */
	public function css_reg()
	{

		do_action('_themename_before_style');
		wp_enqueue_style('_themename-style_main', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
		wp_enqueue_style('bootstrap', $this->gtdu . 'vendors/bootstrap/css/bootstrap.min.css');
		wp_enqueue_style('swiper', $this->gtdu . 'vendors/swiper/swiper.min.css');
		//		wp_enqueue_style('feather', $this->gtdu . 'css/feather.css');
		wp_enqueue_style('fontawesome', $this->gtdu . 'vendors/fontawesome/css/all.min.css');
		wp_enqueue_style('swiper', $this->gtdu . 'css/swiper.min.css');

		// Font Include
		wp_enqueue_style(
			'google-fonts',
			'https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&display=swap',
			[],
			'1.0.0'
		);

		// Main CSS
		wp_enqueue_style(CONSTANT_THEME_PLANE . '-theme', $this->gtdu . 'css/app.css');

		// Custom CSS
		$custom_css = _themename_option('custom_css', '');

		if (!empty($custom_css)) {
			wp_add_inline_style('_themename-style', $custom_css);
		}

		// Single Post Title Alignment CSS
		$align = _themename_option('content_style');

		if (!empty($align['single_title_alignment']) && is_singular('post')) {
			if ($align['single_title_alignment'] === 'center') {
				wp_add_inline_style(
					'_themename-style_main',
					'.single-post h1.single-post-title { margin-left: auto; margin-right: auto; text-align: center; }'
				);
			} elseif ($align['single_title_alignment'] === 'right') {
				wp_add_inline_style('_themename-style_main', '.single-post h1.single-post-title { margin-left: auto; text-align: right; }');
			}
		}
		$relAlign = _themename_option('rel_title_alignment');
		if (!empty($relAlign) && is_singular('post')) {
			if ($relAlign === 'center') {
				wp_add_inline_style(
					'_themename-style_main',
					'.related-post-wrapper .related--header .related-title {text-align: center; }'
				);
			} elseif ($relAlign === 'right') {
				wp_add_inline_style('_themename-style_main', '.related-post-wrapper .related--header .related-title {text-align: right; }');
			} elseif ($relAlign === 'left') {
				wp_add_inline_style('_themename-style_main', '.related-post-wrapper .related--header .related-title {text-align: left; }');
			}
		}
		$singleContainerMaxWidth = _themename_option('single_container_max_width');

		if (!empty($singleContainerMaxWidth) && is_singular('post')) {
			wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-post .container { max-width: ' . esc_html($singleContainerMaxWidth) . 'px; } }');
		}
		$singleContainerPadding = _themename_option('single_container_padding');

		if (!empty($singleContainerPadding) && is_singular('post')) {
			if (isset($singleContainerPadding['top']) && !empty($singleContainerPadding['top'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-post .container { padding-top: ' . esc_html($singleContainerPadding['top']) . 'px; } }');
			}
			if (isset($singleContainerPadding['bottom']) && !empty($singleContainerPadding['bottom'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-post .container { padding-bottom: ' . esc_html($singleContainerPadding['bottom']) . 'px; } }');
			}
			if (isset($singleContainerPadding['right']) && !empty($singleContainerPadding['right'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-post .container { padding-right: ' . esc_html($singleContainerPadding['right']) . 'px; } }');
			}
			if (isset($singleContainerPadding['left']) && !empty($singleContainerPadding['left'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-post .container { padding-left: ' . esc_html($singleContainerPadding['left']) . 'px; } }');
			}
		}
		$content_style = _themename_option('content_style');
		if (isset($content_style['single_author_box_social_shadow']) && !empty($content_style['single_author_box_social_shadow']) && $content_style['single_author_box_social_shadow'] == 'hide') {
			wp_add_inline_style('_themename-style_main', '.single-post .bc-author-box__social-wrapper { box-shadow: none !important;}');
		}

		$singleProductContainerMaxWidth = _themename_option('single_product_container_max_width');
		if (!empty($singleProductContainerMaxWidth) && is_singular('product')) {
			wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-product .product .container { max-width: ' . esc_html($singleProductContainerMaxWidth) . 'px; } }');
		}
		$singleProductContainerPadding = _themename_option('single_product_container_padding');

		if (!empty($singleProductContainerPadding) && is_singular('product')) {
			if (isset($singleProductContainerPadding['top']) && !empty($singleProductContainerPadding['top'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-product .product .container { padding-top: ' . esc_html($singleProductContainerPadding['top']) . 'px; } }');
			}
			if (isset($singleProductContainerPadding['bottom']) && !empty($singleProductContainerPadding['bottom'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-product .product .container { padding-bottom: ' . esc_html($singleProductContainerPadding['bottom']) . 'px; } }');
			}
			if (isset($singleProductContainerPadding['right']) && !empty($singleProductContainerPadding['right'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-product .product .container { padding-right: ' . esc_html($singleProductContainerPadding['right']) . 'px; } }');
			}
			if (isset($singleProductContainerPadding['left']) && !empty($singleProductContainerPadding['left'])) {
				wp_add_inline_style('_themename-style_main', '@media (min-width: 1200px) {.single-product .product .container { padding-left: ' . esc_html($singleProductContainerPadding['left']) . 'px; } }');
			}
		}
		if (is_rtl()) {
			wp_enqueue_style(
				'_themename-rtl-style',
				get_parent_theme_file_uri('css/app-rtl.css'),
				array(),
				wp_get_theme()->get('Version'),
				'all'
			);
		}

		do_action('_themename_after_style');
	}

	/* Register Admin CSS */
	public function admin_css_reg()
	{
		wp_enqueue_style('feather-icons', $this->gtdu . 'css/feather.css');
	}

	/* Register JS */
	public function js_reg()
	{
		$smooth_scroll = _themename_option('smooth_scroll');

		wp_enqueue_script('bootstrap', $this->gtdu . 'vendors/bootstrap/js/bootstrap.min.js', array(), '5.3.1', true);
		wp_enqueue_script('swiper', $this->gtdu . 'vendors/swiper/swiper.min.js', array(), '6.8.4', true);
		wp_enqueue_script('header', $this->gtdu . 'js/navigation-menu.js', array('jquery'), '3.1.12', true);
		wp_enqueue_script('post-like', $this->gtdu . 'js/post-like.js', array('jquery'), '3.1.12', true);
		wp_enqueue_script('_themename-theme', $this->gtdu . 'js/app.js', array('jquery'), false, true);


		if ($smooth_scroll) {
			// Include Gsap for Blog archive and detail page
			if (is_singular('post') || is_home() || is_archive()) {
				wp_enqueue_script('gsap', $this->gtdu . 'vendors/gsap/gsap.min.js', array(), '3.11.5', true);
				wp_enqueue_script('ScrollTrigger', $this->gtdu . 'vendors/gsap/ScrollTrigger.min.js', array('gsap'), '3.11.5', true);
			}
			wp_enqueue_script('lenis', $this->gtdu . 'js/lenis.js', array('jquery'), '1.0.0', true);
		}

		// Localize scripts
		wp_localize_script('ajax-portfolio', 'tc_ajax_portfolio', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('_themename_nonce')
		]);

		$scripts_vars = [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('_themename_nonce'),
		];

		wp_localize_script('post-like', 'fc_ajax_obj', $scripts_vars);

		//Comment Reply
		if (is_singular() && comments_open() && get_option('thread_comments')) {
			wp_enqueue_script('comment-reply');
		}
	}

	function _themename_custom_js()
	{
		// Custom JS
		$custom_js = _themename_option('custom_js', '');

		if (!empty($custom_js)) {
			wp_add_inline_script('_themename-theme', $custom_js);
		}
	}
}

if (!function_exists('_themename_enqueue_script')) {
	function _themename_enqueue_script()
	{
		return _ThemeName_Enqueue_Script::instance();
	}
}

_themename_enqueue_script()->register_script();
