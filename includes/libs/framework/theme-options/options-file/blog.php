<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$sizes = _ThemeName_Blog::get_image_sizes();
// Add Custom Size to the sizes array
$sizes['custom'] = esc_html__('Custom', '_themename');

if (class_exists('CSF')) {

	// Blog Options
	CSF::createSection($prefix, array(
		'id'    => 'blog',
		'title' => esc_html__('Blog', '_themename'),
		'icon'  => 'fa fa-file-text-o',
	));

	CSF::createSection($prefix, array(
		'parent' => 'blog',
		'title'  => esc_html__('Layouts', '_themename'),
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Layout', '_themename'),
			),

			array(
				'id'         => 'blog_sidebar_layout',
				'type'       => 'image_select',
				'title'      => esc_html__('Layout', '_themename'),
				'desc'       => esc_html__('Manages the position of the sidebar for blog page.', '_themename'),
				'radio'      => true,
				'options'    => array(
					'left'       => CONSTANT_IMAGES . '/layout/left-sidebar.png',
					'no-sidebar' => CONSTANT_IMAGES . '/layout/no-sidebar.png',
					'right'      => CONSTANT_IMAGES . '/layout/right-sidebar.png',
				),
				'default'    => 'right',
				'dependency' => array('blog_preset_layout', '==', 'default'),
			),

			array(
				'id'         => 'blog_sidebar_def_width',
				'type'       => 'button_set',
				'title'      => esc_html__('Blog Archive Sidebar Width', '_themename'),
				'options'    => array(
					'9' => '25%',
					'8' => '33%',
				),
				'default'    => '8',
				'dependency' => array('blog_sidebar_layout', '!=', 'no-sidebar'),
			),

			array(
				'id'         => 'blog_sidebar_gap',
				'type'       => 'select',
				'title'      => esc_html__('Blog Archive Sidebar Sidebar Gap', '_themename'),
				'options'    => array(
					'def'    => 'Default',
					'0'      => '0',
					'15'     => '15',
					'20'     => '20',
					'25'     => '25',
					'30'     => '30',
					'35'     => '35',
					'40'     => '40',
					'45'     => '45',
					'50'     => '50',
					'custom' => esc_html__('Custom', '_themename'),
				),
				'default'    => '15',
				'dependency' => array('blog_sidebar_layout', '!=', 'none'),
			),

			array(
				'id'         => 'blog_sidebar_custom_gap',
				'type'       => 'text',
				'title'      => esc_html__('Custom Sidebar Gap', '_themename'),
				'default'    => '15px',
				'dependency' => array('blog_sidebar_gap', '==', 'custom'),
				'output'     => array(
					'margin-left'  => '.blog .sidebar',
					'margin-right' => '.blog .sidebar'
				),
				'desc'       => esc_html__('Set custom sidebar gap in px or %', '_themename'),
				'related'    => array('blog_sidebar_gap', '==', 'custom'),
			),

			array(
				'id'      => 'blog_container_type',
				'type'    => 'button_set',
				'title'   => esc_html__('Container Type', '_themename'),
				'options' => array(
					'container'       => esc_html__('Container', '_themename'),
					'container-fluid' => esc_html__('Container Fluid', '_themename'),
				),
				'default' => 'container',
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Blog Type', '_themename'),
			),

			// Select
			array(
				'id'      => 'blog_preset_layout',
				'type'    => 'select',
				'title'   => esc_html__('Select Blog Layout', '_themename'),
				'options' => array(
					'default'           => esc_html__('Default', '_themename'),
					'elementor_builder' => esc_html__('Elementor Builder', '_themename')
				),
				'default' => 'default',
			),


			array(
				'id'         => 'blog_layout',
				'type'       => 'image_select',
				'title'      => esc_html__('Select Blog Style', '_themename'),
				'desc'       => esc_html__('Choose between a Grid or List layout for displaying blog posts.', '_themename'),
				'radio'      => true,
				'options'    => array(
					'blog_grid'    => CONSTANT_IMAGES . '/layout/grid.png',
					'blog_masonry' => CONSTANT_IMAGES . '/layout/masonry.png',
					'blog_classic' => CONSTANT_IMAGES . '/layout/list.png',
				),
				'default'    => 'blog_grid',
				'dependency' => array('blog_preset_layout', '==', 'default'),
			),

			// Blog Style
			array(
				'id'         => 'blog_preset_style',
				'type'       => 'select',
				'title'      => esc_html__('Select Blog Grid Style', '_themename'),
				'desc'       => esc_html__('Choose a post style for your blog page.', '_themename'),
				'options'    => array(
					'1'  => esc_html__('Style 1', '_themename'),
					'5'  => esc_html__('Style 2', '_themename'),
					'7'  => esc_html__('Style 3', '_themename'),
					'8'  => esc_html__('Style 4', '_themename'),
					'9'  => esc_html__('Style 5', '_themename'),
					'10' => esc_html__('Style 6', '_themename'),
					'12' => esc_html__('Style 12', '_themename'),
				),
				'dependency' => array(
					'blog_layout',
					'!=',
					'blog_classic'
				),
			),

			array(
				'id'      => 'blog_list_style',
				'type'    => 'select',
				'title'   => esc_html__('Select Blog List Style', '_themename'),
				'desc'    => esc_html__('Choose a post style for your blog page.', '_themename'),
				'options' => array(
					'2' => esc_html__('Style 1', '_themename'),
					'3' => esc_html__('Style 2', '_themename'),
					'4' => esc_html__('Style 3', '_themename'),
				),
				'dependency' => array(
					'blog_layout',
					'==',
					'blog_classic'
				),
			),

			array(
				'id'         => 'blog_grid_column',
				'type'       => 'image_select',
				'title'      => esc_html__('Columns', '_themename'),
				'desc'       => esc_html__('Display number of post per row', '_themename'),
				'radio'      => true,
				'options'    => array(
					'6' => CONSTANT_IMAGES . '/layout/2cols.png',
					'4' => CONSTANT_IMAGES . '/layout/3cols.png',
					'3' => CONSTANT_IMAGES . '/layout/4cols.png',
				),
				'default'    => '6',
				'dependency' => array('blog_layout', '!=', 'blog_classic'),
			),

			// Column Gap Horizontal // Slider Control
			array(
				'id'         => 'column_gap_horizontal',
				'type'       => 'slider',
				'title'      => esc_html__('Column Gap Horizontal', '_themename'),
				'default'    => 30,
				'min'        => 0,
				'output'     => array(
					'column-gap' => '.tc-blog-posts--grid',
				),
				'dependency' => array('blog_layout', '!=', 'blog_classic'),
			),

			// Column Gap Vertical // Slider Control
			array(
				'id'      => 'column_gap_vertical',
				'type'    => 'slider',
				'title'   => esc_html__('Column Gap Vertical', '_themename'),
				'default' => 78,
				'min'     => 0,
				'output'  => array(
					'row-gap' => '.tc-blog-posts--grid, .tc-blog-posts--masonry, .tc-blog-posts--classic',
				),
			),

			array(
				'id'       => 'blog_equal_height',
				'title'    => esc_html__('Equal Box Height', '_themename'),
				'desc'     => esc_html__(
					'Enable this option to ensure equal box heights. (Please ensure that all featured images have the same height for optimal results.)',
					'_themename'
				),
				'default'  => false,
				'text_on'  => 'Yes',
				'text_off' => 'No',
				'type'     => 'switcher',
			),

			array(
				'id'         => 'blog_equal_selector',
				'title'      => esc_html__('Equal Selector', '_themename'),
				'desc'       => esc_html__(
					'Select a blog layout for equal height boxes, or leave it blank to apply the theme\'s default settings.',
					'_themename'
				),
				'default'    => '.blog-content',
				'options'    => array(
					'.blog-content'                    => 'Only Content',
					'.bc-post-item__feature-image img' => 'Only Image',
					'.blog-item'                       => 'Image + Content',
				),
				'type'       => 'select',
				'dependency' => array('blog_equal_height', '==', true)
			),
		)
	));

	// Settings
	CSF::createSection($prefix, array(
		'parent' => 'blog',
		'title'  => esc_html__('Settings', '_themename'),
		'fields' => array(
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Blog Post Settings', '_themename'),
			),

			// Meta Wrapper BG Color
			array(
				'id'         => 'blog_meta_wrapper_bg_color',
				'type'       => 'color',
				'title'      => esc_html__('Background Color for Meta Wrapper', '_themename'),
				'default'    => '#f5f5f5',
				'output'     => array(
					'background-color' => '.bc-post-item__feature-image .bc-post-item__meta, .bc-post-item__feature-image .bc-post-item__meta:before, .bc-post-item__feature-image .bc-post-item__meta:after'
				),
				'dependency' => array(
					'blog_preset_style',
					'==',
					'1'
				),
			),

			// Enable Dark Mode
			array(
				'id'         => 'blog_enable_dark_mode',
				'type'       => 'switcher',
				'title'      => esc_html__('Enable Dark Mode', '_themename'),
				'default'    => false,
				'desc'       => esc_html__('Enable dark mode for blog posts.', '_themename'),
				'dependency' => array(
					'blog_preset_style',
					'==',
					'1'
				),
			),

			// Blog Post Image Size
			array(
				'id'      => 'blog_post_image_size',
				'type'    => 'select',
				'title'   => esc_html__('Feature Image Size for Post', '_themename'),
				'desc'    => esc_html__('Select the image size for the post feature image.', '_themename'),
				'options' => $sizes,
				'default' => 'fc_blog_grid',
			),

			// Custom Image Size
			array(
				'id'         => 'blog_custom_image_size',
				'type'       => 'text',
				'title'      => esc_html__('Custom Image Size', '_themename'),
				'default'    => '800x600',
				'dependency' => array('blog_post_image_size', '==', 'custom'),
				'desc'       => esc_html__('Set custom image size in width x height format (e.g., 800x600).', '_themename'),
				'output'     => array(
					'width' => '.blog .post-image img'
				),
			),

			array(
				'id'      => 'blog_title_tag',
				'title'   => __('Title Tag', '_themename'),
				'desc'    => __('Choose the HTML tag to use for the blog post title.', '_themename'),
				'default' => 'h3',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				),
				'type'    => 'select',
			),

			array(
				'id'    => 'blog_title_word_limit',
				'title' => esc_html__('Title Word limit', '_themename'),
				'desc'  => __('Specify the maximum number of words for the blog title.', '_themename'),
				'type'  => 'text',
			),

			// Content Settings

			// Content Show
			array(
				'id'    => 'fc_blog_content_show',
				'title' => __('Content Show', '_themename'),
				'desc'  => __('Toggle to display the blog content.', '_themename'),
				'type'  => 'switcher',
			),

			array(
				'id'         => 'blog_content_word_limit',
				'title'      => esc_html__('Content Word Limit', '_themename'),
				'desc'       => __('Specify the maximum number of words for the blog content.', '_themename'),
				'default'    => '15',
				'type'       => 'text',
				'dependency' => array(
					'fc_blog_content_show',
					'==',
					true
				)
			),

			// Show Read More Button
			array(
				'id'       => 'blog_show_button',
				'title'    => esc_html__('Show Read More Button', '_themename'),
				'desc'     => __('Toggle to show or hide the "Read More" button.', '_themename'),
				'default'  => true,
				'text_on'  => 'On',
				'text_off' => 'Off',
				'type'     => 'switcher',
			),

			// Button Text
			array(
				'id'         => 'blog_button_text',
				'title'      => esc_html__('Button Text', '_themename'),
				'desc'       => __('Set the text for the "Read More" button.', '_themename'),
				'default'    => 'Read More',
				'type'       => 'text',
				'dependency' => array(
					'blog_show_button',
					'==',
					true
				)
			),

			// Meta Settings
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Meta Settings', '_themename'),
			),

			// Meta Style
			array(
				'id'      => 'blog_meta_style',
				'type'    => 'select',
				'title'   => __('Meta Style', '_themename'),
				'desc'    => __('Select the style for displaying post meta information.', '_themename'),
				'default' => 'box',
				'options' => array(
					'box'         => __('Box', '_themename'),
					'inline'      => __('Inline', '_themename'),
					'inline-icon' => __('Inline With Icon', '_themename'),
				),
			),

			array(
				'id'      => 'blog_meta',
				'type'    => 'sorter',
				'title'   => 'Meta Order',
				'desc'    => __(
					'Define your desired layout configuration, or allow the system to apply the theme\'s default layout automatically.',
					'_themename'
				),
				'default' => array(
					'enabled'  => array(
						'category' => 'Category',
						'date'     => 'Date',
					),
					'disabled' => array(
						'author_avatar'   => 'Author Avatar',
						'author'          => 'Author Name',
						'author_username' => 'Author Username',
						'comment'         => 'Comment',
						'ago_time'        => 'Update Time'
					)
				),
			),
		)
	));

	// Style & Animation
	CSF::createSection(
		$prefix,
		array(
			'parent' => 'blog',
			'title'  => esc_html__('Style & Animation', '_themename'),
			'fields' => array(

				array(
					'id'    => 'style_tab',
					'type'  => 'tabbed',
					'title' => esc_html__('Style & Animation', '_themename'),
					'tabs'  => array(
						array(
							'title'  => esc_html__('Title', '_themename'),
							'icon'   => 'fa fa-header',
							'fields' => array(
								array(
									'id'                 => 'blogtitle_h_typography',
									'type'               => 'typography',
									'title'              => __('Typography', '_themename'),
									'desc'               => __(
										'Pick a title typography option with each property (or) Leave it to apply theme default.',
										'_themename'
									),
									'backup_font_family' => true,
									'font_variant'       => false,
									'word_spacing'       => true,
									'text_decoration'    => true,
									'color'              => false,
									'custom_style'       => false,
									'unit'               => 'px',
									'line_height_unit'   => 'em',
									'output'             => '.bc-post-item .bc-post-item__entry-title'
								),
								array(
									'id'     => 'blogtitle_h_color',
									'type'   => 'link_color',
									'title'  => __('Hover Color', '_themename'),
									'desc'   => __('Choose title hover color (or) Leave it empty to apply theme defauls.', '_themename'),
									'output' => '.bc-post-item .bc-post-item__entry-title a',
								),
								array(
									'id'          => 'blog_title_margin',
									'type'        => 'spacing',
									'output_mode' => 'margin',
									'units'       => array('px'),
									'title'       => esc_html__('Margin', '_themename'),
									'desc'        => esc_html__(
										'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
										'_themename'
									),
									'output'      => '.bc-post-item .bc-post-item__entry-title'
								),
							)
						),

						array(
							'title'  => esc_html__('Content', '_themename'),
							'icon'   => 'fa fa-pencil',
							'fields' => array(
								array(
									'id'                 => 'blogcontent_h_typography',
									'type'               => 'typography',
									'title'              => __('Typography', '_themename'),
									'desc'               => __(
										'Pick a content typography option with each property (or) Leave it to apply theme default.',
										'_themename'
									),
									'backup_font_family' => false,
									'font_variant'       => true,
									'word_spacing'       => false,
									'text_decoration'    => false,
									'custom_style'       => false,
									'unit'               => 'px',
									'line_height_unit'   => 'px',
									'output'             => '.bc-post-item .bc-post-item__excerpt',

								),

								array(
									'id'          => 'blog_content_margin',
									'type'        => 'spacing',
									'output_mode' => 'margin',
									'units'       => array('px'),
									'title'       => esc_html__('Margin', '_themename'),
									'desc'        => esc_html__(
										'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
										'_themename'
									),
									'output'      => '.bc-post-item .bc-post-item__excerpt',
								),

								array(
									'id'          => 'blog_content_padding',
									'type'        => 'spacing',
									'output_mode' => 'padding',
									'units'       => array('px'),
									'title'       => esc_html__('Padding', '_themename'),
									'desc'        => esc_html__(
										'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
										'_themename'
									),
									'output'      => '.bc-post-item__blog-content',
								),
							)
						),

						array(
							'title'  => esc_html__('Meta', '_themename'),
							'icon'   => 'fa fa-gear',
							'fields' => array(
								array(
									'id'                 => 'blog_meta_h_typography',
									'type'               => 'typography',
									'title'              => __('Typography', '_themename'),
									'desc'               => __('Pick a meta typography option with each property.', '_themename'),
									'backup_font_family' => true,
									'font_variant'       => true,
									'word_spacing'       => true,
									'text_decoration'    => true,
									'custom_style'       => false,
									'color'              => false,
									'unit'               => 'px',
									'line_height_unit'   => 'px',
									'output'             => '.bc-post-item .bc-post-meta-item a, .bc-post-item .bc-post-meta-item span',
								),

								array(
									'id'     => 'blog_meta_color',
									'type'   => 'color',
									'title'  => __('Color', '_themename'),
									'output' => '.bc-post-item  .bc-post-meta-item a, .bc-post-item  .bc-post-meta-item span',
								),

								array(
									'id'     => 'blog_meta_hover_color',
									'type'   => 'color',
									'title'  => __('Hover Color', '_themename'),
									'output' => '.bc-post-item .bc-post-meta-item a:hover',
								),

								// Border Color
								array(
									'id'    => 'blog_meta_border_color',
									'type'  => 'color',
									'title' => esc_html__('Border Color', '_themename'),
									'desc'  => esc_html__('Allow your users to choose the border color they want.', '_themename'),
									'output' => [
										'border-color' => '.bc-post-item .bc-post-meta-item a, .bc-post-item .bc-post-meta-item span',
									]
								),

							)
						),


						array(
							'title'  => esc_html__('Button', '_themename'),
							'icon'   => 'fa fa-hand-o-right',
							'fields' => array(
								array(
									'id'                 => 'blogbutton_typography',
									'type'               => 'typography',
									'title'              => __('Typography', '_themename'),
									'desc' => __('Set the button typography for blog post buttons.', '_themename'),
									'backup_font_family' => true,
									'font_variant'       => true,
									'word_spacing'       => true,
									'text_decoration'    => true,
									'custom_style'       => true,
									'unit'               => 'px',
									'line_height_unit'   => 'px',
								),
								array(
									'id'    => 'blogbutton_h_color',
									'type'  => 'color',
									'title' => __('Hover Color', '_themename'),
									'desc'  => __('Set the hover color for the blog post title.', '_themename'),
								),
								array(
									'id'                    => 'blog_button_background',
									'type'                  => 'background',
									'background_gradient'   => true,
									'background_origin'     => true,
									'background_clip'       => true,
									'background_blend_mode' => true,
									'title'                 => __('Background', '_themename'),
									'desc' => __('Set the button background for blog post buttons.', '_themename')
								),
								array(
									'id'    => 'blog_button_hover_background',
									'type'  => 'color',
									'title' => __('Hover Background Color', '_themename'),
									'desc'  => __('Set the hover background color for the blog post button.', '_themename'),
								),
								array(
									'id'          => 'blog_button_margin',
									'title'       => __('Margin', '_themename'),
									'type'        => 'spacing',
									'output_mode' => 'margin',
									'units'       => array('px'),
									'desc' => __('Set the margin for the blog post button.', '_themename'),
								),

								array(
									'id'          => 'blog_button_padding',
									'type'        => 'spacing',
									'output_mode' => 'padding',
									'units'       => array('px'),
									'title'       => esc_html__('Padding', '_themename'),
									'desc'        => esc_html__(
										'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
										'_themename'
									),
								),
								array(
									'id'    => 'blog_button_border',
									'type'  => 'border',
									'title' => esc_html__('Border', '_themename'),
									'desc'  => esc_html__(
										'Allow your users to choose the border they want (or) Leave it to apply theme default.',
										'_themename'
									),
								),
								array(
									'id'    => 'blog_button_border_hover_color',
									'type'  => 'color',
									'title' => esc_html__('Hover Border Color', '_themename'),
									'desc' => esc_html__('Set the border for the blog post button.', '_themename'),
								),
								array(
									'id'    => 'blog_button_border_radius',
									'type'  => 'spacing',
									'units' => array('px', '%', 'em', 'rem'),
									'title' => esc_html__('Border Radius', '_themename'),
									'desc' => esc_html__('Set the border radius for the blog post button.', '_themename'),
								),
							)
						),

						array(
							'title'  => esc_html__('Pagination', '_themename'),
							'icon'   => 'fa fa-list-ol',
							'fields' => array(

								// Pagination Typography
								array(
									'id'                 => 'blog_pagination_typography',
									'type'               => 'typography',
									'title'              => __('Typography', '_themename'),
									'desc' => esc_html__('Set the typography for blog pagination.', '_themename'),
									// Disable some options
									'backup_font_family' => false,
									'font_variant'       => false,
									'word_spacing'       => false,
									'text_decoration'    => false,
									'custom_style'       => false,
									'unit'               => 'px',
									'text_transform' => false,
									'letter_spacing' => false,
									'text_align'    => false,
									// Text align disable
									'line_height'   => false,
									'output'             => '.bc-pagination a, .bc-pagination span, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), 
									.woocommerce nav.woocommerce-pagination ul li span, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), 
									.woocommerce nav.woocommerce-pagination ul li span, .woocommerce nav.woocommerce-pagination ul li a.prev, .woocommerce nav.woocommerce-pagination ul li a.next',
								),

								// Hover Color
								array(
									'id'    => 'blog_pagination_hover_color',
									'type'  => 'color',
									'title' => esc_html__('Hover Color', '_themename'),
									'desc'  => esc_html__('Set the hover color for blog pagination buttons.', '_themename'),
									'output' => [
										'color' => '.bc-pagination a:hover, .bc-pagination span.current',
									]
								),

								// Next & Previous Hover Color
								array(
									'id'    => 'blog_pagination_next_prev_hover_color',
									'type'  => 'color',
									'title' => esc_html__('Next & Previous Hover Color', '_themename'),
									'desc'  => esc_html__('Set the hover color for blog pagination next & previous buttons.', '_themename'),
									'output' => [
										'color' => '#post-pagination .page-numbers li a.next:hover, #post-pagination .page-numbers li a.prev:hover, #post-pagination .page-numbers li span.next:hover, #post-pagination .page-numbers li span.prev:hover, .woocommerce nav.woocommerce-pagination ul li a.next:hover, .woocommerce nav.woocommerce-pagination ul li a.prev:hover',
									]
								),

								// Pagination Height/Width
								array(
									'id'          => 'blog_pagination_height_width',
									'type'        => 'spacing',
									'output_mode' => 'height-width',
									'units'       => array('px', 'em', 'rem'),
									'title'       => esc_html__('Height & Width', '_themename'),
									'desc'        => esc_html__('Set the height and width for blog pagination buttons.', '_themename'),
									'output'      => '.bc-pagination a, .bc-pagination span',
								),

								// Border Color
								array(
									'id'    => 'blog_pagination_border_color',
									'type'  => 'color',
									'title' => esc_html__('Border Color', '_themename'),
									'desc'  => esc_html__('Set the border color for blog pagination buttons.', '_themename'),
									'output' => [
										'border-color' => '.bc-pagination a, .bc-pagination span, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), .woocommerce nav.woocommerce-pagination ul li span, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), .woocommerce nav.woocommerce-pagination ul li span',
									]
								),

								// Hover Border Color
								array(
									'id'    => 'blog_pagination_border_hover_color',
									'type'  => 'color',
									'title' => esc_html__('Hover & Active Border Color', '_themename'),
									'desc'  => esc_html__('Set the hover border color for blog pagination buttons.', '_themename'),
									'output' => [
										'border-color' => ' #post-pagination .page-numbers li a.current, #post-pagination .page-numbers li span.current, #post-pagination .page-numbers li a:hover, #post-pagination .page-numbers li a .current, #post-pagination .page-numbers li span:hover, #post-pagination .page-numbers li span .current, 
										.woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev).current, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev):hover, .woocommerce nav.woocommerce-pagination ul li span.current, .woocommerce nav.woocommerce-pagination ul li span:hover',
									]
								),

								// Background Color
								array(
									'id'    => 'blog_pagination_background_color',
									'type'  => 'color',
									'title' => esc_html__('Active Background Color', '_themename'),
									'desc'  => esc_html__('Set the background color for blog pagination buttons.', '_themename'),
									'output' => [
										'background-color' => '#post-pagination .page-numbers li span.current, #post-pagination .page-numbers li a:hover, #post-pagination .page-numbers li a .current, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev).current, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev):hover, .woocommerce nav.woocommerce-pagination ul li span.current, .woocommerce nav.woocommerce-pagination ul li span:hover',
									]
								),

								// Border Radius
								array(
									'id'    => 'blog_pagination_border_radius',
									'type'  => 'spacing',
									'units' => array('px', '%', 'em', 'rem'),
									'title' => esc_html__('Border Radius', '_themename'),
									'desc'  => esc_html__('Set the border radius for blog pagination buttons.', '_themename'),
									'output_mode' => 'border-radius',
									'output' => '.woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), .woocommerce nav.woocommerce-pagination ul li span, .woocommerce nav.woocommerce-pagination ul li a.page-numbers:not(.next, .prev), .woocommerce nav.woocommerce-pagination ul li span',

								),
							)
						),

						//Posts widget
						array(
							'title'  => esc_html__('Sidebar', '_themename'),
							'icon'   => 'fa fa-columns',
							'fields' => array(

								array(
									'type'  => 'subheading',
									'title' => __('Sidebar Style', '_themename'),
								),
								array(
									'id'    => 'widget_wrapper_bg',
									'type'  => 'color',
									'title' => esc_html__('Background Color', '_themename'),
									'desc'  => esc_html__('Set the background color for blog pagination buttons.', '_themename'),
									'output' => [
										'background-color' => '.sidebar .widget',
									]
								),
								// Widger Wrapper Padding
								array(
									'id'          => 'widget_wrapper_padding',
									'type'        => 'spacing',
									'output_mode' => 'padding',
									'units'       => array('px'),
									'title'       => esc_html__('Padding', '_themename'),
									'desc'        => esc_html__('Set padding for the widget.', '_themename'),
									'output'      => array(
										'padding' => '.sidebar .widget',
									),
								),

								// Border
								array(
									'id'     => 'widget_border',
									'type'   => 'border',
									'title'  => esc_html__('Border', '_themename'),
									'desc'   => esc_html__('Set border for widget.', '_themename'),
									'output' => array(
										'border' => '.sidebar .widget',
									),
								),

								// Border Radius
								//								array(
								//									'id'    => 'widget_border_radius',
								//									'type'  => 'spacing',
								//									'units' => array('px', '%', 'em', 'rem'),
								//									'title' => esc_html__('Border Radius', '_themename'),
								//									'desc'  => esc_html__('Set border radius for widget.','_themename'),
								//									'output' => array(
								//										'border-radius' => '.sidebar .widget',
								//									),
								//								),

								array(
									'id'          => 'widget_border_radius',
									'type'        => 'slider',
									'title'       => esc_html__('Border Radius', '_themename'),
									'desc'        => esc_html__('Set bottom spacing for the widget.', '_themename'),
									'min'         => 0,
									'max'         => 100,
									'step'        => 1,
									'units'       => 'px',
									'output_mode' => 'margin',
									'output'      => array(
										'border-radius' => '.sidebar .widget, .post-single .feature-image img',
									),
								),

								// Margin Bottom Slider field
								array(
									'id'          => 'widget_margin_bottom',
									'type'        => 'slider',
									'title'       => esc_html__('Bottom Spacing', '_themename'),
									'desc'        => esc_html__('Set bottom spacing for the widget.', '_themename'),
									'min'         => 0,
									'max'         => 100,
									'step'        => 1,
									'units'       => 'px',
									'output_mode' => 'margin',
									'output'      => array(
										'margin-bottom' => '.widget:not(:last-child)',
									),
								),

								array(
									'type'  => 'subheading',
									'title' => __('Widget Title', '_themename'),
								),

								// Widget Title Typography
								array(
									'id'      => 'widget_title_typography',
									'type'    => 'typography',
									'title'   => esc_html__('Typography', '_themename'),
									'output'  => '.widget .widget-title, .widget h2, .widget h3, .widget h4, .widget h5, .widget h6, .wp-block-search .wp-block-search__label',
									'default' => array(
										'unit' => 'px',
										'type' => 'google',
									),
								),

								// Color
								array(
									'id'     => 'widget_title_color',
									'type'   => 'color',
									'title'  => __('Color', '_themename'),
									'output' => array(
										'color' => '.widget .widget-title, .widget h2, .widget h3, .widget h4, .widget h5, .widget h6',
									),
								),

								// Margin bottom Slider field
								array(
									'id'          => 'widget_title_margin_bottom_slider',
									'type'        => 'slider',
									'title'       => esc_html__('Margin Bottom', '_themename'),
									'desc'        => esc_html__('Set margin bottom for the widget title.', '_themename'),
									'default'     => 30,
									'min'         => 0,
									'max'         => 100,
									'step'        => 1,
									'units'       => 'px',
									'output_mode' => 'margin',
									'output'      => array(
										'margin-bottom' => '.widget .widget-title, .widget h2, .widget h3, .widget h4, .widget h5, .widget h6',
									),
								),

								array(
									'type'  => 'subheading',
									'title' => __('Search Form', '_themename'),
								),

								// Border
								array(
									'id'     => 'search_border',
									'type'   => 'border',
									'title'  => esc_html__('Border', '_themename'),
									'desc'   => esc_html__(
										'Allow your users to choose the border they want (or) Leave it to apply theme default.',
										'_themename'
									),
									'output' => array(
										'border' => '.widget_block .wp-block-search__no-button .wp-block-search__inside-wrapper input[type=search]',
									),
								),

								// Focus Border Color
								array(
									'id'      => 'search_focus_border_color',
									'type'    => 'color',
									'title'   => __('Focus Border Color', '_themename'),
									'desc'    => __('Choose search focus border color (or) Leave it empty to apply theme defaults.', '_themename'),
									'default' => '',
									'output'  => array(
										'border-color' => '.widget_block .wp-block-search__no-button .wp-block-search__inside-wrapper input[type=search]:focus',
									),
								),

								// Background Color
								array(
									'id'               => 'search_background_color',
									'type'             => 'color',
									'title'            => __('Background Color', '_themename'),
									'desc'             => __(
										'Choose search background color (or) Leave it empty to apply theme defaults.',
										'_themename'
									),
									'default'          => '',
									'output'           => array(
										'background-color' => '.wp-block-search input[type=search]',
									),
									'output_important' => true,
								),

								// Icon Color
								array(
									'id'      => 'search_icon_color',
									'type'    => 'color',
									'title'   => __('Icon Color', '_themename'),
									'desc'    => __('Choose search icon color (or) Leave it empty to apply theme defaults.', '_themename'),
									'default' => '',
									'output'  => array(
										'color' => '.widget_block .wp-block-search__no-button .wp-block-search__inside-wrapper:before',
									),
								),

								array(
									'type'  => 'subheading',
									'title' => __('Recent Post', '_themename'),
								),

								// Typography
								array(
									'id'      => 'title_typography',
									'type'    => 'typography',
									'title'   => esc_html__('Title', '_themename'),
									'output'  => '.bc-recent-post .bc-recent-post__title',
									'color'   => false,
									'default' => array(
										'unit' => 'px',
										'type' => 'google',
									),
								),

								array(
									'id'     => 'title_color',
									'type'   => 'link_color',
									'title'  => __('Title Color', '_themename'),
									'color'  => true,
									'hover'  => true,
									'focus'  => true,
									'output' => array(
										'color' => '.bc-recent-post .bc-recent-post__title a',
									),
								),

								// Typography
								array(
									'id'      => 'meta_typography',
									'type'    => 'typography',
									'title'   => esc_html__('Meta', '_themename'),
									'output'  => '.bc-recent-post .bc-recent-post__date',
									'default' => array(
										'unit' => 'px',
										'type' => 'google',
									),
								),
								array(
									'id'     => 'meta_borders',
									'type'   => 'border',
									'title'  => 'Meta Border',
									'output' => array(
										'border-color' => '.bc-recent-post .bc-recent-post__date',
									),
								),

								array(
									'id'     => 'meta_border_color',
									'type'   => 'color',
									'title'  => __('Meta Border Color', '_themename'),
									'output' => array(
										'border-color' => '.bc-recent-post .bc-recent-post__date',
									),
								),

								array(
									'id'      => 'meta_borders_radius',
									'type'    => 'spacing',
									'title'   => esc_html__('Meta Border Radius', '_themename'),
									'output_mode' => 'border-radius',
									'output'  => array(
										'border-radius' => '.bc-recent-post .bc-recent-post__date'
									)
								),
								array(
									'id'      => 'meta_thumbs_borders_radius',
									'type'    => 'spacing',
									'title'   => esc_html__('Meta Thumbnail Border Radius', '_themename'),
									'output_mode' => 'border-radius',
									'output'  => array(
										'border-radius' => '.bc-recent-post .bc-recent-post__thumbnail'
									)
								),

								// Meta Padding
								array(
									'id'          => 'meta_padding',
									'type'        => 'spacing',
									'output_mode' => 'padding',
									'units'       => array('px'),
									'title'       => esc_html__('Meta Padding', '_themename'),
									'desc'        => esc_html__('Set padding for the meta wrapper.', '_themename'),
									'output'      => array(
										'padding' => '.bc-recent-post .bc-recent-post__date',
									),
								),

								// Category Styling
								array(
									'type'  => 'subheading',
									'title' => __('Category and Archive List Style', '_themename'),
								),

								// Category Typography
								array(
									'id'      => 'category_typography',
									'type'    => 'typography',
									'title'   => esc_html__('Typography', '_themename'),
									'output'  => '.widget ul li a',
									'default' => array(
										'unit' => 'px',
										'type' => 'google',
									),
								),

								// Category Color
								array(
									'id'               => 'category_color',
									'type'             => 'link_color',
									'title'            => esc_html__('Color', '_themename'),
									'output'           => array(
										'color' => '.widget ul li a, .wp-block-latest-comments__comment .wp-block-latest-comments__comment-meta a',
									),
									'output_important' => true,
								),

							)

						),
					)
				),
			)
		)
	);
}
