<?php
if (! defined('ABSPATH')) {
	exit;
}
/**
 * _ThemeName Theme Support
 *
 *
 * @class        _ThemeName_Theme_Support
 * @version      1.0
 * @category     Class
 * @author       ThemeCrave
 */

if (! class_exists('_ThemeName_Theme_Support')) {
	class _ThemeName_Theme_Support
	{

		/**
		 * @var _ThemeName_Theme_Support
		 */
		private static $instance = null;

		/**
		 * Get instance of this class
		 *
		 * @return _ThemeName_Theme_Support
		 */
		public static function get_instance()
		{
			if (null == self::$instance) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct()
		{
			//Register Nav Menu
			add_action('init', array($this, '_themename_register_nav_menus'));
			//Add translation file
			add_action('init', array($this, '_themename_enqueue_translation_files'));
			//Add widget support
			add_action('widgets_init', array($this, '_themename_sidebar_register'));

			add_action('after_setup_theme', array($this, '_themename_setup'));
			add_action('after_setup_theme', array($this, '_themename_content_width'));

			add_theme_support('align-wide');
			add_theme_support('wp-block-styles');
			add_theme_support("responsive-embeds");
			add_theme_support('editor-styles');
			add_editor_style('style-editor.css');
		}


		/**
		 * Theme Support
		 */
		function _themename_setup()
		{

			if (function_exists('add_theme_support')) {
				add_theme_support('post-thumbnails');
				set_post_thumbnail_size(770, 465, array('center', 'center')); // Hard crop center center

				add_theme_support('automatic-feed-links');
				add_theme_support('revisions');
				add_theme_support('title-tag');
				add_theme_support('post-formats', array('gallery', 'video', 'quote', 'audio', 'link'));
				add_theme_support('html5', array(
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption'
				));


				// Set up the WordPress core custom background feature.
				add_theme_support('custom-background', apply_filters('_themename_custom_background_args', array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)));

				/**
				 * Add support for core custom logo.
				 *
				 * @link https://codex.wordpress.org/Theme_Logo
				 */
				add_theme_support('custom-logo', array(
					'height'      => 50,
					'width'       => 200,
					'flex-width'  => true,
					'flex-height' => true,
				));

				add_theme_support("custom-header", [
					'default-image'          => '',
					'width'                  => 1920,
					'height'                 => 1080,
					'default-text-color'     => '000',
					'header-text'            => false,
				]);

				//Image Size
				add_image_size('fc_blog_grid', 424, 311, true);
				add_image_size('fc_blog_list', 400, 400, true);
				add_image_size('fc_details_page', 870, 490, true);
				add_image_size('bc_team', 306, 500, true);
				add_image_size('bc_team_single', 533, 800, true);
				add_image_size('bc_blog_real_estate', 419, 660, true);
				add_image_size('bc_blog_real_estate_single', 869, 489, true);
				add_image_size('bc_properties', 419, 550, true);
				add_image_size('bc_properties_single', 942, 700, true);
			}
		}


		/**
		 * Register Navigation Menus
		 */
		public function _themename_register_nav_menus()
		{
			register_nav_menus(
				array(
					'primary' => esc_html__('Primary Menu', '_themename'),
				)
			);
		}

		/**
		 * Load translation files
		 */
		public function _themename_enqueue_translation_files()
		{
			load_theme_textdomain('_themename', get_template_directory() . '/languages/');
		}

		/**
		 * Register Sidebars
		 */
		public function _themename_sidebar_register()
		{
			// Default wrapper for widget and title
			$wrapper_before = '<div id="%1$s" class="widget saasiva_widget %2$s">';
			$wrapper_after = '</div>';
			$title_before = '<h3 class="widget-title">';
			$title_after = '</h3>';

			register_sidebar(array(
				'name'          => esc_html__('Sidebar Main', '_themename'),
				'id'            => "sidebar_main-sidebar",
				'description'   => esc_html__('Add widget here to appear it in sidebar.', '_themename'),
				'before_widget' => $wrapper_before,
				'after_widget'  => $wrapper_after,
				'before_title'  => $title_before,
				'after_title'   => $title_after,
			));


			/*  Footer Widget Area */
			$footer_columns = array(
				array(
					'name' => esc_html__('Footer Column 1', '_themename'),
					'id'   => 'footer_column_1'
				),
				array(
					'name' => esc_html__('Footer Column 2', '_themename'),
					'id'   => 'footer_column_2'
				),
				array(
					'name' => esc_html__('Footer Column 3', '_themename'),
					'id'   => 'footer_column_3'
				),
				array(
					'name' => esc_html__('Footer Column 4', '_themename'),
					'id'   => 'footer_column_4'
				),
				array(
					'name' => esc_html__('Footer Column 5', '_themename'),
					'id'   => 'footer_column_5'
				),
			);

			foreach ($footer_columns as $key => $footer_column) {
				register_sidebar(array(
					'name'          => $footer_column['name'],
					'id'            => $footer_column['id'],
					'description'   => esc_html__('This area will display in footer like a column. Add widget here to appear it in footer column.', '_themename'),
					'before_widget' => $wrapper_before,
					'after_widget'  => $wrapper_after,
					'before_title'  => $title_before,
					'after_title'   => $title_after,
				));
			}

			// WooCommerce Sidebar
			if (class_exists('WooCommerce')) {
				register_sidebar(array(
					'name'          => esc_html__('Shop Products', '_themename'),
					'id'            => 'shop_products',
					'description'   => esc_html__('Add widgets here to appear in your sidebar on shop page.', '_themename'),
					'before_widget' => $wrapper_before,
					'after_widget'  => $wrapper_after,
					'before_title'  => $title_before,
					'after_title'   => $title_after,
				));
			}
		}

		/**
		 * Set the content width in pixels, based on the theme's design and stylesheet.
		 *
		 * Priority 0 to make it available to lower priority callbacks.
		 *
		 * @global int $content_width
		 */
		function _themename_content_width()
		{
			// This variable is intended to be overruled from themes.
			// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
			$GLOBALS['content_width'] = apply_filters('_themename_content_width', 1352);
		}
	}

	new _ThemeName_Theme_Support();
}
