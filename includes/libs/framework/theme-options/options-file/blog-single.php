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
	$prefix = 'saasiva_framework';

	CSF::createSection($prefix, array(
		'id'          => 'single',
		'title'       => esc_html__('Blog Single', '_themename'),
		'icon'        => 'fa fa-newspaper-o',
		'description' => esc_html__('Blog Single Options', '_themename'),
	));

	// Layouts Section
	CSF::createSection($prefix, array(
		'parent' => 'single',
		'title'  => esc_html__('Layouts', '_themename'),
		'fields' => array(
			//			// Background Color
			//			array(
			//				'id'         => 'blog_background_color',
			//				'type'       => 'color',
			//				'title'      => esc_html__('Background Color', '_themename'),
			//				'output'     => array(
			//					'background-color' => 'body.single'
			//				),
			//				'dependency' => array('blog_single_enable_crave_background', '==', false),
			//			),

			array(
				'id'      => 'single_sidebar_layout',
				'type'    => 'image_select',
				'title'   => esc_html__('Layout', '_themename'),
				'desc'    => esc_html__('Manages the position of the sidebar for blog single page.', '_themename'),
				'radio'   => true,
				'options' => array(
					'left'       => CONSTANT_IMAGES . '/layout/left-sidebar.png',
					'no-sidebar' => CONSTANT_IMAGES . '/layout/no-sidebar.png',
					'right'      => CONSTANT_IMAGES . '/layout/right-sidebar.png',
				),
				'default' => 'right',
			),

			array(
				'id'         => 'single_sidebar_def_width',
				'type'       => 'button_set',
				'title'      => esc_html__('Sidebar Width', '_themename'),
				'options'    => array(
					'9' => '25%',
					'8' => '33%',
				),
				'default'    => '8',
				'dependency' => array('single_sidebar_layout', '!=', 'none'),
			),

			array(
				'id'         => 'single_sidebar_gap',
				'type'       => 'select',
				'title'      => esc_html__('Blog Sidebar Side Gap', '_themename'),
				'options'    => array(
					'def' => 'Default',
					'0'   => '0',
					'15'  => '15',
					'20'  => '20',
					'25'  => '25',
					'30'  => '30',
					'35'  => '35',
					'40'  => '40',
					'45'  => '45',
					'50'  => '50',
				),
				'default'    => '15',
				'dependency' => array('single_sidebar_layout', '!=', 'none'),
			),

			// Blog Post Image Size
			array(
				'id'      => 'blog_post_single_image_size',
				'type'    => 'select',
				'title'   => esc_html__('Feature Image Size for Post', '_themename'),
				'desc'    => esc_html__('Select the image size for the post feature image.', '_themename'),
				'options' => $sizes,
				'default' => 'fc_details_page',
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

			// Container Type
			array(
				'id'      => 'single_container_type',
				'type'    => 'button_set',
				'title'   => esc_html__('Container Type', '_themename'),
				'options' => array(
					'container'       => esc_html__('Container', '_themename'),
					'container-fluid' => esc_html__('Container Fluid', '_themename'),
					'custom'          => esc_html__('Custom', '_themename'),
				),
				'default' => 'container',
			),

			// Custom Container Width
			array(
				'id'         => 'single_container_custom_width',
				'type'       => 'text',
				'title'      => esc_html__('Custom Container Width', '_themename'),
				'default'    => '1320px',
				'dependency' => array('single_container_type', '==', 'custom'),
				'desc'       => esc_html__('Set custom container width in px or %', '_themename'),
				'output'     => array(
					'max-width' => '.page .container'
				),
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Meta Settings', '_themename'),
			),

			array(
				'id'      => 'blog_list_meta_author',
				'type'    => 'switcher',
				'title'   => esc_html__('Show Author Meta.', '_themename'),
				'default' => false,
			),

			array(
				'id'      => 'blog_list_meta_comments',
				'type'    => 'switcher',
				'title'   => esc_html__('Show Comments Meta', '_themename'),
				'default' => false,
			),

			array(
				'id'      => 'blog_list_meta_categories',
				'type'    => 'switcher',
				'title'   => esc_html__('Show Category', '_themename'),
				'default' => false,
			),

			array(
				'id'      => 'single_post_nav',
				'type'    => 'switcher',
				'title'   => esc_html__('Display the Post Navigation.', '_themename'),
				'default' => false,
			),

			// Show Tags
			array(
				'id'      => 'show_tags',
				'type'    => 'switcher',
				'title'   => esc_html__('Show Tags', '_themename'),
				'default' => true,
			),

			// Tags Title
			array(
				'id'         => 'tags_title',
				'type'       => 'text',
				'title'      => esc_html__('Tags Title', '_themename'),
				'default'    => esc_html__('Tags:', '_themename'),
				'dependency' => array('show_tags', '==', true),
			),

			// single_tags_link
			array(
				'id'         => 'single_tags_link',
				'type'       => 'button_set',
				'title'      => esc_html__('Single Tags Link', '_themename'),
				'type'       => 'switcher',
				'default'    => true,
				'dependency' => array('show_tags', '==', true),
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Social Share and Author Box Settings', '_themename'),
			),

			array(
				'id'      => 'author_info',
				'type'    => 'switcher',
				'title'   => esc_html__('Show Author Box', '_themename'),
				'default' => false
			),

			array(
				'id'      => 'share_post',
				'type'    => 'switcher',
				'title'   => esc_html__('Display the Social Share for blog single post.', '_themename'),
				'default' => false
			),

			// Social Share Title
			array(
				'id'         => 'share_post_title',
				'type'       => 'text',
				'title'      => esc_html__('Share Title', '_themename'),
				'default'    => esc_html__('Share on Social:', '_themename'),
				'dependency' => array('share_post', '==', true),
			),

			// Show Facebook
			array(
				'id'         => 'show_facebook',
				'type'       => 'switcher',
				'title'      => esc_html__('Facebook', '_themename'),
				'default'    => true,
				'dependency' => array('share_post', '==', true),
			),

			// Show Twitter
			array(
				'id'         => 'show_twitter',
				'type'       => 'switcher',
				'title'      => esc_html__('Twitter (X)', '_themename'),
				'default'    => true,
				'dependency' => array('share_post', '==', true),
			),

			// Show LinkedIn
			array(
				'id'         => 'show_linkedin',
				'type'       => 'switcher',
				'title'      => esc_html__('LinkedIn', '_themename'),
				'default'    => true,
				'dependency' => array('share_post', '==', true),
			),

			// Show Pinterest
			array(
				'id'         => 'show_pinterest',
				'type'       => 'switcher',
				'title'      => esc_html__('Pinterest', '_themename'),
				'default'    => true,
				'dependency' => array('share_post', '==', true),
			),

			// Show Email
			array(
				'id'         => 'show_email_share',
				'type'       => 'switcher',
				'title'      => esc_html__('Email', '_themename'),
				'default'    => true,
				'dependency' => array('share_post', '==', true),
			),
		)
	));


	// Related Posts Section
	CSF::createSection($prefix, array(
		'parent' => 'single',
		'title'  => esc_html__('Related Posts', '_themename'),
		'fields' => array(
			array(
				'id'      => 'rel_section_show',
				'title'   => esc_html__('Show/Hide Related', '_themename'),
				'desc'    => __('Show/Hide related section (or) Leave it to apply theme default.', '_themename'),
				'options' => array(
					'show' => 'Show',
					'hide' => 'Hide',
				),
				'default' => 'show',
				'type'    => 'button_set',
			),

			array(
				'id'         => 'rel_title',
				'title'      => esc_html__('Title', '_themename'),
				'desc'       => __('Type your title here (or) Leave it to apply theme default.', '_themename'),
				'default'    => 'Related Post',
				'type'       => 'text',
				'dependency' => array(
					array('rel_section_show', '==', 'show'),
				),
			),

			// Title Typography
			array(
				'id'               => 'rel_title_typography',
				'type'             => 'typography',
				'title'            => __('Typography', '_themename'),
				'desc'             => __('Set the title Typography and color', '_themename'),
				'color'            => true,
				'unit'             => 'px',
				'line_height_unit' => 'em',
				'output'           => '.related-post-wrapper .related-title',
				'dependency'       => array(
					array('rel_section_show', '==', 'show'),
				),
			),
			array(
				'id'      => 'rel_title_alignment',
				'type'    => 'button_set',
				'title'   => esc_html__('Alignment', '_themename'),
				'desc'    => esc_html__('Set alignment for the post title (or) Leave it to apply theme default.', '_themename'),
				'options' => array(
					'left'   => esc_html__('Left', '_themename'),
					'center' => esc_html__('Center', '_themename'),
					'right'  => esc_html__('Right', '_themename'),
				),
			),
			// Container Type
			array(
				'id'         => 'related_container_type',
				'type'       => 'button_set',
				'title'      => esc_html__('Container Type', '_themename'),
				'options'    => array(
					'container'       => esc_html__('Container', '_themename'),
					'container-fluid' => esc_html__('Container Fluid', '_themename'),
					'custom'          => esc_html__('Custom', '_themename'),
				),
				'default'    => 'container',
				'dependency' => array(
					array('rel_section_show', '==', 'show'),
				),
			),

			// Related Post Per Page
			array(
				'id'         => 'related_post_per_page',
				'type'       => 'number',
				'title'      => esc_html__('Post Per Page', '_themename'),
				'default'    => 3,
				'min'        => 1,
				'max'        => 10,
				'step'       => 1,
				'desc'       => esc_html__('Set the number of related posts to display.', '_themename'),
				'dependency' => array(
					array('rel_section_show', '==', 'show'),
				),
			),

			// Order
			array(
				'id'         => 'related_order',
				'type'       => 'select',
				'title'      => esc_html__('Order', '_themename'),
				'desc'       => esc_html__('Choose the order of related posts (or) Leave it to apply theme default.', '_themename'),
				'default'    => 'DESC',
				'options'    => array(
					'DESC' => 'Descending',
					'ASC'  => 'Ascending',
				),
				'dependency' => array('rel_section_show', '==', 'show'),
			),

			array(
				'id'      => 'rel_meta',
				'type'    => 'sorter',
				'title'   => 'Meta Order',
				'desc'    => __('Organize how you want the layout to appear (or) Leave it to apply theme default.', '_themename'),
				'default' => array(
					'enabled'  => array(
						'date' => 'Date',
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
			array(
				'type'    => 'subheading',
				'content' => __('Configure the slider settings below.', '_themename'),
			),

			array(
				'id'      => 'rel_slider_slidestoshow',
				'title'   => esc_html__('Slide To Show', '_themename'),
				'desc'    => __('Number of slides visible at once in the slider.', '_themename'),
				'default' => '2',
				'type'    => 'text',
			),

			array(
				'id'      => 'rel_slider_autoplay',
				'title'   => esc_html__('Autoplay', '_themename'),
				'desc'    => __('Enable autoplay for the slider.', '_themename'),
				'options' => array(
					'yes' => 'Yes',
					'no'  => 'No',
				),
				'default' => 'yes',
				'type'    => 'button_set',
			),

			array(
				'id'      => 'rel_slider_loop',
				'title'   => esc_html__('Loop', '_themename'),
				'desc'    => __('Enable looping for the slider.', '_themename'),
				'options' => array(
					'yes' => 'Yes',
					'no'  => 'No',
				),
				'default' => 'yes',
				'type'    => 'button_set',
			),

			array(
				'id'      => 'related_slider_arrows',
				'title'   => esc_html__('Navigation', '_themename'),
				'desc'    => __('Show navigation arrows for the slider.', '_themename'),
				'options' => array(
					'yes' => 'Yes',
					'no'  => 'No',
				),
				'default' => 'yes',
				'type'    => 'button_set',
			),
			array(
				'id'      => 'rel_slider_dots',
				'title'   => esc_html__('Pagination', '_themename'),
				'desc'    => __('Show pagination for the slider.', '_themename'),
				'options' => array(
					'yes' => 'Yes',
					'no'  => 'No',
				),
				'default' => 'no',
				'type'    => 'button_set',
			),
		)
	));

	// Style Section
	CSF::createSection($prefix, array(
		'parent' => 'single',
		'title'  => esc_html__('Style', '_themename'),
		'fields' => array(

			array(
				'id'    => 'content_style',
				'type'  => 'tabbed',
				'title' => 'Content Style',
				'tabs'  => array(
					array(
						'title'  => 'Title',
						'icon'   => 'fa fa-header',
						'fields' => array(
							array(
								'id'                 => 'single_title_typography',
								'type'               => 'typography',
								'title'              => __('Typography', '_themename'),
								'desc'               => __(
									'Pick a title typography option with each property (or) Leave it to apply theme default.',
									'_themename'
								),
								'color'              => true,
								'backup_font_family' => false,
								'font_variant'       => true,
								//								'word_spacing'       => true,
								'text_decoration'    => true,
								//								'custom_style'       => true,
								'unit'               => 'em',
								'line_height_unit'   => 'em',
								'output'             => '.single-post h1.single-post-title',
							),

							// Title Max Width

							array(
								'id'          => 'single_title_max_width',
								'type'        => 'slider',
								'min'     => 10,
								'max'     => 100,
								'step'    => 1,
								'unit'    => '%',
								'title'       => esc_html__('Max Width', '_themename'),
								'desc'   => esc_html__(
									'Set max width for the post title (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'max-width' => '.single-post h1.single-post-title',
								),
							),
							// Alignment
							array(
								'id'      => 'single_title_alignment',
								'type'    => 'button_set',
								'title'   => esc_html__('Alignment', '_themename'),
								'desc'    => esc_html__('Set alignment for the post title (or) Leave it to apply theme default.', '_themename'),
								'options' => array(
									'left'   => esc_html__('Left', '_themename'),
									'center' => esc_html__('Center', '_themename'),
									'right'  => esc_html__('Right', '_themename'),
								),
							),

							array(
								'id'          => 'single_title_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__('Set margin for the post title', '_themename'),
								'output'      => array(
									'margin' => '.single-post h1.single-post-title',
								),
							),

							array(
								'id'     => 'single_title_color',
								'type'   => 'color',
								'title'  => esc_html__('Color', '_themename'),
								'desc'   => esc_html__('Set color the ', '_themename'),
								'output' => array(
									'color' => '.single-post h1.single-post-title',
								),
							),
						)
					),

					array(
						'title'  => 'Content',
						'icon'   => 'fa fa-file-text',
						'fields' => array(
							array(
								'id'                 => 'single_content_typography',
								'type'               => 'typography',
								'title'              => __('Typography', '_themename'),
								'desc'               => __(
									'Pick a title typography option with each property (or) Leave it to apply theme default.',
									'_themename'
								),
								'color'              => false,
								'backup_font_family' => true,
								'font_variant'       => true,
								'word_spacing'       => true,
								'text_decoration'    => true,
								'custom_style'       => true,
								'unit'               => 'px',
								'line_height_unit'   => 'px',
							),
							array(
								'id'      => 'single_content_color',
								'title'   => __('Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'color'   => true,
								'hover'   => true,
								'active'  => false,
								'visited' => false,
								'focus'   => false,
								'type'    => 'link_color',
							),
							array(
								'id'          => 'single_content_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),
							array(
								'id'          => 'single_content_padding',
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
								'id'    => 'single_content_border',
								'type'  => 'border',
								'title' => esc_html__('Border', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),
							array(
								'id'    => 'single_content_border_hover_color',
								'type'  => 'color',
								'title' => esc_html__('Hover Border Color', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),
						)
					),

					array(
						'title'  => __('Meta', '_themename'),
						'icon'   => 'fa fa-folder',
						'fields' => array(
							array(
								'id'     => 'opt-typography-1',
								'type'   => 'typography',
								'title'  => 'Typography',
								'output' => '.single-post-meta li',
								'color'  => false,
							),
							array(
								'id'      => 'single_category_color',
								'title'   => __('Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => '.single-post-meta li, .single-post-meta li a, .single-post-meta .like-count',
							),

							array(
								'id'      => 'single_hover_category_color',
								'title'   => __('Hover Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => '.single-post-meta li a:hover, .single-post-meta li a:focus',
							),

							array(
								'id'      => 'single_category_icon_color',
								'title'   => __('Icon Color', '_themename'),
								'desc'    => __('Set the icon color', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => [
									'fill' => '.single-post-meta li .post-meta-icon svg path',
								],
							),

							array(
								'id'          => 'single_category_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),
							array(
								'id'          => 'single_category_padding',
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
								'id'    => 'single_category_border',
								'type'  => 'border',
								'title' => esc_html__('Border', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),
							array(
								'id'    => 'single_category_border_hover_color',
								'type'  => 'color',
								'title' => esc_html__('Hover Border Color', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),

							// Post Status Style
							array(
								'id'     => 'single_post_status_color',
								'title'  => __('Post Status Color', '_themename'),
								'desc'   => __('Set the icon color', '_themename'),
								'type'   => 'color',
								'output' => [
									'fill'       => '.post-single--author-meta-statistics-list li svg path',
									'background' => '.post-single--author-meta-statistics-list li .post-share-like-count-number'
								],
							),
						)
					),

					// Block Quote
					array(
						'title'  => 'Block Quote',
						'icon'   => 'fa fa-quote-left',
						'fields' => array(
							// Subheading


							array(
								'id'                 => 'single_blockquote_typography',
								'type'               => 'typography',
								'title'              => __('Typography', '_themename'),
								'desc'               => __(
									'Pick a title typography option with each property (or) Leave it to apply theme default.',
									'_themename'
								),
								'color'              => false,
								'backup_font_family' => true,
								'text_decoration'    => true,
								'custom_style'       => true,
								'unit'               => 'px',
								'line_height_unit'   => 'px',
								'output'             => array(
									'.blockquote p, .wp-block-quote p',
								),
							),

							array(
								'id'      => 'single_blockquote_color',
								'title'   => __('Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => array(
									'color'      => '.blockquote p, .wp-block-quote p',
									'background' => 'blockquote:after, .wp-block-quote:after',
								),
							),

							// Background
							array(
								'id'     => 'single_blockquote_background',
								'type'   => 'background',
								'title'  => esc_html__('Background', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the background they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'.blockquote, .wp-block-quote',
								),

							),

							array(
								'id'          => 'single_blockquote_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),

							array(
								'id'          => 'single_blockquote_padding',
								'type'        => 'spacing',
								'output_mode' => 'padding',
								'units'       => array('px'),
								'title'       => esc_html__('Padding', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
									'_themename'
								),
							),

						)
					),

					// Tags
					array(
						'title'  => 'Tags & Social Links',
						'icon'   => 'fa fa-tags',
						'fields' => array(

							array(
								'type'    => 'subheading',
								'content' => esc_html__('Tags Style', '_themename'),
							),
							array(
								'id'                 => 'single_tag_social_typography',
								'type'               => 'typography',
								'title'              => __('Heading Title Typography', '_themename'),
								'desc'               => __('Pick a heading typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'             => array(
									'.post-single .single-tagcloud .tag-title',
								),
							),

							array(
								'id'      => 'single_tag_social_color',
								'title'   => __('Heading Color', '_themename'),
								'desc'    => __('Pick a heading color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'color'   => true,
								'hover'   => true,
								'active'  => false,
								'visited' => false,
								'focus'   => false,
								'type'    => 'link_color',
								'output'  => array(
									'color' => '.post-single .single-tagcloud .tag-title',
								),
							),
							array(
								'id'     => 'single_tag_social_gap',
								'type'   => 'slider',
								'min'    => 0,
								'max'    => 100,
								'step'   => 1,
								'unit'   => 'px',
								'title'  => esc_html__('Gap', '_themename'),
								'desc'   => esc_html__('Allow your users to choose the gap they want between heading meta, social icon (or) Leave it to apply theme default.', '_themename'),
								'output_mode' => 'margin',
								'output' => array(
									'margin-bottom' => '.post-single .single-tagcloud .tag-title',
								),
							),
							array(
								'id'                 => 'single_tag_typography',
								'type'               => 'typography',
								'title'              => __('Typography', '_themename'),
								'desc'               => __('Pick a title typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'             => array(
									'.post-single .single-tagcloud a',
								),
							),
							array(
								'id'      => 'single_tag_color',
								'title'   => __('Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'color'   => true,
								'hover'   => true,
								'active'  => false,
								'visited' => false,
								'focus'   => false,
								'type'    => 'link_color',
								'output'  => array(
									'color' => '.post-single .single-tagcloud a',
								),
							),

							// Background
							array(
								'id'     => 'single_tag_background',
								'type'   => 'color',
								'title'  => esc_html__('Background', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the background they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'background-color' => '.post-single .single-tagcloud a',
								),
							),

							// Hover Background
							array(
								'id'      => 'single_tag_hover_background',
								'type'    => 'color',
								'title'   => esc_html__('Hover Background Color', '_themename'),
								'desc'    => esc_html__(
									'Allow your users to choose background hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'default' => '',
								'output'  => array(
									'background-color' => '.post-single .single-tagcloud a:hover, .post-single .single-tagcloud a:focus',
								),
							),

							array(
								'id'          => 'single_tag_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'margin' => '.post-single .single-tagcloud a',
								),
							),
							array(
								'id'          => 'single_tag_padding',
								'type'        => 'spacing',
								'output_mode' => 'padding',
								'units'       => array('px'),
								'title'       => esc_html__('Padding', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'padding' => '.post-single .single-tagcloud a',
								),
							),
							array(
								'id'     => 'single_tag_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border' => '.post-single .single-tagcloud a',
								),
							),

							// Border Radius
							array(
								'id'     => 'single_tag_border_radius',
								'type'   => 'slider',
								'min'    => 0,
								'max'    => 100,
								'step'   => 1,
								'unit'   => 'px',
								'title'  => esc_html__('Border Radius', '_themename'),
								'desc'   => esc_html__('Allow your users to choose the border radius they want (or) Leave it to apply theme default.', '_themename'),
								'output_mode' => 'border-radius',
								'output' => array(
									'border-radius' => '.post-single .single-tagcloud a',
								),
							),

							array(
								'id'     => 'single_tag_border_radius',
								'type'   => 'number',
								'title'  => __('Border Radius', '_themename'),
								'unit'   => 'px',
								'output' => [
									'border-radius' => '.post-single .single-tagcloud a',
								],
							),
							array(
								'id'     => 'single_tag_border_hover_color',
								'type'   => 'color',
								'title'  => esc_html__('Hover Border Color', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border-color' => '.post-single .single-tagcloud a:hover, .post-single .single-tagcloud a:focus',
								)
							),

							array(
								'type'    => 'subheading',
								'content' => esc_html__('Social Links', '_themename'),
							),
							array(
								'id'                 => 'single__social_typography',
								'type'               => 'typography',
								'title'              => __('Heading Title Typography', '_themename'),
								'desc'               => __('Pick a heading typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'             => array(
									'.post-single .tc-blog-share-link-wrapper .tag-title',
								),
							),

							array(
								'id'      => 'single__social_color',
								'title'   => __('Heading Color', '_themename'),
								'desc'    => __('Pick a heading color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'color'   => true,
								'hover'   => true,
								'active'  => false,
								'visited' => false,
								'focus'   => false,
								'type'    => 'link_color',
								'output'  => array(
									'color' => '.post-single .tc-blog-share-link-wrapper .tag-title',
								),
							),
							array(
								'id'     => 'single__social_gap',
								'type'   => 'slider',
								'min'    => 0,
								'max'    => 100,
								'step'   => 1,
								'unit'   => 'px',
								'title'  => esc_html__('Gap', '_themename'),
								'desc'   => esc_html__('Allow your users to choose the gap they want between heading meta, social icon (or) Leave it to apply theme default.', '_themename'),
								'output_mode' => 'margin',
								'output' => array(
									'margin-bottom' => '.post-single .tc-blog-share-link-wrapper .tag-title',
								),
							),
							// Color
							array(
								'id'      => 'single_social_links_color',
								'type'    => 'color',
								'title'   => esc_html__('Social Links Color', '_themename'),
								'desc'    => esc_html__('Set the color for social links.', '_themename'),
								'output'  => array(
									'color' => '.social-share-link li a',
								),
							),

							// Hover Color
							array(
								'id'      => 'single_social_links_hover_color',
								'type'    => 'color',
								'title'   => esc_html__('Social Links Hover Color', '_themename'),
								'desc'    => esc_html__('Set the hover color for social links.', '_themename'),
								'default' => '',
								'output'  => array(
									'color' => '.social-share-link li a:hover, .social-share-link li a:focus',
								)
							),
						)
					),
					array(
						'title'  => 'Meta Bar',
						'icon'   => 'fa fa-tags',
						'fields' => array(
							array(
								'id'      => 'meta_bar_bg',
								'type'    => 'color',
								'title'   => esc_html__('Background Color', '_themename'),
								'desc'    => esc_html__('Set the background color for the single post meta bar.', '_themename'),
								'output'  => array(
									'background-color' => '.meta-wrapper .single-post-meta',
								),
							),
							array(
								'id'          => 'meta_bar_padding',
								'type'        => 'spacing',
								'output_mode' => 'padding',
								'units'       => array('px'),
								'title'       => esc_html__('Padding', '_themename'),
								'desc'        => esc_html__('Set padding for the meta wrapper.', '_themename'),
								'output'      => array(
									'padding' => '.meta-wrapper .single-post-meta',
								),
							),
							array(
								'id'          => 'meta_bar_margin',
								'type'        => 'spacing',
								'output_mode' => 'margin',
								'units'       => array('px'),
								'title'       => esc_html__('Margin', '_themename'),
								'desc'        => esc_html__(
									'Allow your users to choose the margin they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => '.meta-wrapper'
							),
							array(
								'id'     => 'meta_bar_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__('Set border for meta bar.', '_themename'),
								'output' => array(
									'border' => '.meta-wrapper .single-post-meta',
								),
							),
							array(
								'id'          => 'meta_bar_border_radius',
								'type'        => 'slider',
								'title'       => esc_html__('Border Radius', '_themename'),
								'desc'        => esc_html__('Set border radius.', '_themename'),
								'min'         => 0,
								'max'         => 100,
								'step'        => 1,
								'units'       => 'px',
								'output_mode' => 'margin',
								'output'      => array(
									'border-radius' => '.meta-wrapper .single-post-meta',
								),
							),
						)
					),

					array(
						'title'  => __('Related', '_themename'),
						'icon'   => 'fa fa-folder',
						'fields' => array(
							array(
								'id'     => 'related_meta_typography',
								'type'   => 'typography',
								'title'  => 'Typography',
								'output' => '.single-post .bc-post-meta-item a',
								'color'  => false,
							),
							array(
								'id'      => 'single_related_category_color',
								'title'   => __('Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => '.single-post .bc-post-meta-item a',
							),

							array(
								'id'      => 'single_related_hover_category_color',
								'title'   => __('Hover Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => '.single-post .bc-post-meta-item a:focus',
							),

							array(
								'id'      => 'single_related_category_icon_color',
								'title'   => __('Icon Color', '_themename'),
								'desc'    => __('Set the icon color', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => [
									'fill' =>  '.bc-post-meta-item svg path',
								],
							),

							array(
								'id'    => 'single_related_category_border',
								'type'  => 'border',
								'title' => esc_html__('Border', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'  => [
									'border' => '.single-post .bc-post-meta-item a',
								],
							),
							array(
								'id'    => 'single_related_category_border_hover_color',
								'type'  => 'color',
								'title' => esc_html__('Hover Border Color', '_themename'),
								'desc'  => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'  => [
									'border-color' => '.single-post .bc-post-meta-item a:hover',
								],
							),
							// Background
							array(
								'id'     => 'single_related_meta_background',
								'type'   => 'color',
								'title'  => esc_html__('Background', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the background they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'background-color' => '.single-post .bc-post-meta-item a',
								),
							),

							// Hover Background
							array(
								'id'      => 'single_related_meta_background_hover',
								'type'    => 'color',
								'title'   => esc_html__('Hover Background Color', '_themename'),
								'desc'    => esc_html__(
									'Allow your users to choose background hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'default' => '',
								'output'  => array(
									'background-color' => '.single-post .bc-post-meta-item a:hover, .single-post .bc-post-meta-item a:hover:focus',
								),
							),
							array(
								'id'                 => 'single_rel_title_typography',
								'type'               => 'typography',
								'title'              => __('Post Title Typography', '_themename'),
								'desc'               => __(
									'Pick a title typography option with each property (or) Leave it to apply theme default.',
									'_themename'
								),
								'color'              => true,
								'backup_font_family' => false,
								'font_variant'       => true,
								//								'word_spacing'       => true,
								'text_decoration'    => true,
								//								'custom_style'       => true,
								'unit'               => 'em',
								'line_height_unit'   => 'em',
								'output'             => '.single-post .bc-post-item__entry-title a',
							),
							array(
								'id'      => 'single_rel_title_hover_color',
								'title'   => __('Hover Color', '_themename'),
								'desc'    => __('Pick a title color (or) Leave it to apply theme default.', '_themename'),
								'default' => '',
								'type'    => 'color',
								'output'  => '.single-post .bc-post-item__entry-title a:hover, .single-post .bc-post-item__entry-title a:focus',
							),
						)
					),
					// Comments Section
					array(
						'title'  => 'Others',
						'icon'   => 'fa fa-comments',
						'fields' => array(
							// Navigation Style
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Navigation Style', '_themename'),
							),


							// Navigation Background Color
							array(
								'id'      => 'single_post_nav_background_color',
								'type'    => 'color',
								'title'   => esc_html__('Navigation Background Color', '_themename'),
								'desc'    => esc_html__('Set the background color for the single post navigation.', '_themename'),
								'output'  => array(
									'background-color' => '.single-post-navigation > div',
								),
							),
							array(
								'id'     => 'single_post_nav_border_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__('Set the border for the single post navigation.', '_themename'),
								'output' => array(
									'border' => '.single-post-navigation > div',
								),
							),

							array(
								'id'          => 'single_post_nav_border_radius',
								'type'        => 'spacing',
								'output_mode' => 'border-radius',
								'units'       => array('px'),
								'title'       => esc_html__('Border Radius', '_themename'),
								'desc'        => esc_html__('Set the border radius for the single post navigation.', '_themename'),
								'output'      => array(
									'border-radius' => '.single-post-navigation > div',
								),
							),
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Navigation Arrow Style', '_themename'),
							),
							// Arrow Background Color
							array(
								'id'      => 'single_post_nav_arrow_background_color',
								'type'    => 'background',
								'title'   => esc_html__('Arrow Background', '_themename'),
								'desc'    => esc_html__('Set the background color for the single post navigation arrows.', '_themename'),
								'output'  => '.single-post-navigation .single-post-nav .post-nav-arrow',
							),

							// Arrow Color
							array(
								'id'      => 'single_post_nav_arrow_color',
								'type'    => 'color',
								'title'   => esc_html__('Arrow Color', '_themename'),
								'desc'    => esc_html__('Set the color for the single post navigation arrows.', '_themename'),
								'output'  => array(
									'stroke' => '.single-post-navigation .single-post-nav .post-nav-arrow svg path',
								),
							),

							array(
								'id'     => 'single_post_nav_arrow_border_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__('Set the border for the single post navigation arrow.', '_themename'),
								'output' => array(
									'border' => '.single-post-navigation .single-post-nav .post-nav-arrow',
								),
							),
							array(
								'id'          => 'single_post_nav_arrow_border_radius',
								'type'        => 'spacing',
								'output_mode' => 'border-radius',
								'units'       => array('px'),
								'title'       => esc_html__('Border Radius', '_themename'),
								'desc'        => esc_html__('Set the border radius for the single post navigation arrow.', '_themename'),
								'output'      => array(
									'border-radius' => '.single-post-navigation .single-post-nav .post-nav-arrow',
								),
							),
							// Title Typography
							array(
								'id'                 => 'input_field_typography',
								'type'               => 'typography',
								'title'              => __('Title Typography', '_themename'),
								'desc'               => __('Set the typography for the title.', '_themename'),
								'color'              => true,
								'unit'               => 'px',
								'line_height_unit'   => 'em',
								'output'             => '.single-post-navigation h4.post-title',
							),

							// color
							array(
								'id'      => 'single_post_nav_title_color',
								'type'    => 'link_color',
								'title'   => esc_html__('Title Color', '_themename'),
								'desc'    => esc_html__('Set the color for the single post navigation title.', '_themename'),
								'output'  => array(
									'color' => '.single-post-navigation h4.post-title',
								),
							),

							// Subtitle Color
							array(
								'id'                 => 'sub_title_typography',
								'type'               => 'typography',
								'title'              => __('Subtitle Typography', '_themename'),
								'desc'               => __('Set the typography for the subtitle.', '_themename'),
								'color'              => true,
								'unit'               => 'px',
								'line_height_unit'   => 'em',
								'output'             => '.single-post-navigation p.post-nav-title',
							),
							array(
								'id'      => 'single_post_nav_subtitle_color',
								'type'    => 'color',
								'title'   => esc_html__('Subtitle Color', '_themename'),
								'desc'    => esc_html__('Set the color for the single post navigation subtitle.', '_themename'),
								'output'  => array(
									'color' => '.single-post-navigation .post-nav-title',
								),
							),
							array(
								'id'      => 'single_post_nav_subtitle_hover_color',
								'type'    => 'color',
								'title'   => esc_html__('Subtitle Hover Color', '_themename'),
								'desc'    => esc_html__('Set the hover color for the single post navigation subtitle.', '_themename'),
								'output'  => array(
									'color' => '.single-post-navigation .single-post-nav:hover .post-nav-title',
								),
							),

							// Author Box Style
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Author Box Style', '_themename'),
							),

							// Background Color

							array(
								'id'      => 'single_author_box_background_color',
								'type'    => 'color',
								'title'   => esc_html__('Author Box Background Color', '_themename'),
								'desc'    => esc_html__('Set the background color for the author box.', '_themename'),
								'output'  => array(
									'background-color' => '.bc-author-box',
								),
							),
							array(
								'id'                 => 'single_author_box_name_typography',
								'type'               => 'typography',
								'title'              => __('Name Typography', '_themename'),
								'desc'               => __('Set the typography for the author name.', '_themename'),
								'color'              => true,
								'unit'               => 'px',
								'line_height_unit'   => 'em',
								'output'             => '.single-post .bc-author-box__name, .single-post .post-single--author-info .post-author .post-author-info .author-name',
							),
							// Name Color
							array(
								'id'      => 'single_author_box_name_color',
								'type'    => 'color',
								'title'   => esc_html__('Author Name Color', '_themename'),
								'desc'    => esc_html__('Set the color for the author name in the author box.', '_themename'),
								'output'  => array(
									'color' => '.bc-author-box__name, .post-single--author-info .post-author .post-author-info .author-name',
								),
							),
							array(
								'id'                 => 'single_author_box_designation_typography',
								'type'               => 'typography',
								'title'              => __('Designation Typography', '_themename'),
								'desc'               => __('Set the typography for the author designation.', '_themename'),
								'color'              => true,
								'unit'               => 'px',
								'line_height_unit'   => 'em',
								'output'             => '.single-post .bc-author-box__designation, .single-post .post-single--author-info .post-author .post-author-info .author-designation',
							),
							// Designation Color
							array(
								'id'      => 'single_author_box_designation_color',
								'type'    => 'color',
								'title'   => esc_html__('Author Designation Color', '_themename'),
								'desc'    => esc_html__('Set the color for the author designation in the author box.', '_themename'),
								'output'  => array(
									'color' => '.bc-author-box__designation, .post-single--author-info .post-author .post-author-info .author-designation',
								),
							),

							// Description Color
							array(
								'id'                 => 'single_author_box_description_typography',
								'type'               => 'typography',
								'title'              => __('Description Typography', '_themename'),
								'desc'               => __('Set the typography for the author description.', '_themename'),
								'color'              => true,
								'unit'               => 'px',
								'line_height_unit'   => 'em',
								'output'             => '.single-post .bc-author-box__description, .single-post .post-single--author-info .post-author .post-author-info .author-description',
							),
							array(
								'id'      => 'single_author_box_description_color',
								'type'    => 'color',
								'title'   => esc_html__('Author Description Color', '_themename'),
								'desc'    => esc_html__('Set the color for the author description in the author box.', '_themename'),
								'output'  => array(
									'color' => '.bc-author-box__description',
								),
							),
							array(
								'id'     => 'single_author_box_border_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__('Set the border for the single author box.', '_themename'),
								'output' => array(
									'border' => '.bc-author-box',
								),
							),
							array(
								'id'          => 'single_author_box_border_radius',
								'type'        => 'spacing',
								'output_mode' => 'border-radius',
								'units'       => array('px'),
								'title'       => esc_html__('Border Radius', '_themename'),
								'desc'        => esc_html__('Set the border radius for the single author box.', '_themename'),
								'output'      => array(
									'border-radius' => '.bc-author-box',
								),
							),
							array(
								'id'     => 'single_author_box_social_wrapper_border_border',
								'type'   => 'border',
								'title'  => esc_html__('Border', '_themename'),
								'desc'   => esc_html__('Set the border for the single author box social wrapper.', '_themename'),
								'output' => array(
									'border' => '.single-post .bc-author-box__social-wrapper',
								),
							),
							array(
								'id'          => 'single_author_box_social_wrapper_border_radius',
								'type'        => 'spacing',
								'output_mode' => 'border-radius',
								'units'       => array('px'),
								'title'       => esc_html__('Border Radius', '_themename'),
								'desc'        => esc_html__('Set the border radius for the single author box social wrapper.', '_themename'),
								'output'      => array(
									'border-radius' => '.single-post .bc-author-box__social-wrapper',
								),
							),
							array(
								'id'     => 'single_author_box_social_border_border',
								'type'   => 'border',
								'title'  => esc_html__('Social Border', '_themename'),
								'desc'   => esc_html__('Set the border for the single author box social icon.', '_themename'),
								'output' => array(
									'border' => '.single-post .bc-author-box__social-wrapper a',
								),
							),
							array(
								'id'          => 'single_author_box_social_border_radius',
								'type'        => 'spacing',
								'output_mode' => 'border-radius',
								'units'       => array('px'),
								'title'       => esc_html__('Social Border Radius', '_themename'),
								'desc'        => esc_html__('Set the border radius for the single author box social icon.', '_themename'),
								'output'      => array(
									'border-radius' => '.single-post .bc-author-box__social-wrapper a',
								),
							),
							array(
								'id'      => 'single_author_box_social_background_color',
								'type'    => 'color',
								'title'   => esc_html__('Social Background Color', '_themename'),
								'desc'    => esc_html__('Set the background color for the author box social wrapper.', '_themename'),
								'output'  => array(
									'background-color' => '.single-post .bc-author-box__social-wrapper',
								),
							),
							array(
								'id'      => 'single_author_box_social_shadow',
								'type'    => 'button_set',
								'title'   => esc_html__('Social Box Shadow', '_themename'),
								'desc'    => esc_html__('do you want to show/hide box shadow of social wrapper', '_themename'),
								'default'    => 'show',
								'options' => array(
									'show'   => esc_html__('Show', '_themename'),
									'hide' => esc_html__('Hide', '_themename'),
								),
							),
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Comments Form', '_themename'),
							),
							array(
								'id'                 => 'single_comment_reply_typography',
								'type'               => 'typography',
								'title'              => __('Title Typography', '_themename'),
								'desc'               => __('Pick a typography title with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-respond .comment-reply-title',
							),
							array(
								'id' => 'single_comment_title-color',
								'type' => 'color',
								'title' => esc_html__('Text Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-respond .comment-reply-title',
								],
							),
							array(
								'id'                 => 'single_comment_note_typography',
								'type'               => 'typography',
								'title'              => __('Sub Typography', '_themename'),
								'desc'               => __('Pick a typography sub title with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-respond .comment-notes, .single-post .comment-respond .logged-in-as, .single-post .comment-respond .comment-notes a, .single-post .comment-respond .logged-in-as a',
							),
							array(
								'id' => 'single_comment_subtitle-color',
								'type' => 'color',
								'title' => esc_html__('Sub Title Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-respond .comment-notes, .single-post .comment-respond .logged-in-as',
								],
							),
							array(
								'id' => 'single_comment_subtitle-hover-color',
								'type' => 'color',
								'title' => esc_html__('Sub Title Hover Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-respond .comment-notes:hover, .single-post .comment-respond .logged-in-as:hover, .single-post .comment-respond .comment-notes a:hover, .single-post .comment-respond .logged-in-as a:hover',
								],
							),
							array(
								'id' => 'single_comment_subtitle_link-color',
								'type' => 'color',
								'title' => esc_html__('Sub Title Link Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-respond .comment-notes a, .single-post .comment-respond .logged-in-as a',
								],
							),
							array(
								'id' => 'single_comment_subtitle_link-hover-color',
								'type' => 'color',
								'title' => esc_html__('Sub Title Link Hover Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-respond .comment-notes a:hover, .single-post .comment-respond .logged-in-as a:hover',
								],
							),
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Comments Reply', '_themename'),
							),
							array(
								'id'                 => 'single_comment_reply_name_typography',
								'type'               => 'typography',
								'title'              => __('Name Typography', '_themename'),
								'desc'               => __('Pick a typography name with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-list .comment .comment-body .comment_info .comment_author_says, .single-post .comment-list .comment .comment-body .comment_info .comment_author_says a',
							),
							array(
								'id' => 'single_comment_reply_name_color',
								'type' => 'color',
								'title' => esc_html__('Name Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment .comment-body .comment_info .comment_author_says, .single-post .comment-list .comment .comment-body .comment_info .comment_author_says a',
								],
							),
							array(
								'id'                 => 'single_comment_reply_date_typography',
								'type'               => 'typography',
								'title'              => __('Date Typography', '_themename'),
								'desc'               => __('Pick a typography date with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-list .comment-meta-wrapper .comment-meta',
							),
							array(
								'id' => 'single_comment_reply_date_color',
								'type' => 'color',
								'title' => esc_html__('Date Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment-meta-wrapper .comment-meta',
								],
							),
							array(
								'id' => 'single_comment_reply_date_hover_color',
								'type' => 'color',
								'title' => esc_html__('Date Hover Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment-meta-wrapper .comment-meta:hover',
								],
							),
							array(
								'id'                 => 'single_comment_reply_content_typography',
								'type'               => 'typography',
								'title'              => __('Content Typography', '_themename'),
								'desc'               => __('Pick a typography content with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-list .comment .comment-body .comment_content, .single-post .comment-list .comment .comment-body .comment_content p',
							),
							array(
								'id' => 'single_comment_reply_content_color',
								'type' => 'color',
								'title' => esc_html__('Content Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment .comment-body .comment_content, .single-post .comment-list .comment .comment-body .comment_content p',
								],
							),
							array(
								'id'                 => 'single_comment_reply_btn_typography',
								'type'               => 'typography',
								'title'              => __('Reply Button Typography', '_themename'),
								'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-list .comment .comment-body .comment-reply-link',
							),
							array(
								'id' => 'single_comment_reply_btn_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment .comment-body .comment-reply-link',
								],
							),
							array(
								'id' => 'single_comment_reply_btn_hover_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Hover Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-list .comment .comment-body .comment-reply-link:hover',
								],
							),
							array(
								'id' => 'single_comment_reply_btn_icon_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Icon Color', '_themename'),
								'output' => [
									'fill' => '.single-post .comment-list .comment .comment-body .comment-reply-link svg path',
								],
							),
							array(
								'id' => 'single_comment_reply_btn_icon_hover_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Icon Hover Color', '_themename'),
								'output' => [
									'fill' => '.single-post .comment-list .comment .comment-body .comment-reply-link:hover svg path',
								],
							),
							array(
								'id' => 'single_comment_reply_btn_bg_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-list .comment .comment-body .comment-reply-link',
								]
							),


							// Hover Background Color
							array(
								'id' => 'single_comment_reply_btn_bg_hover_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Hover Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-list .comment .comment-body .comment-reply-link:hover, .single-post .comment-list .comment .comment-body .comment-reply-link:focus',
								]
							),


							// Border
							array(
								'id' => 'single_comment_reply_btn_border',
								'type' => 'border',
								'title' => 'Reply Button Border',
								'output' => array(
									'border-color' => '.single-post .comment-list .comment .comment-body .comment-reply-link',
								),
							),

							// Hover Border Color
							array(
								'id' => 'single_comment_btn_hover_border_color',
								'type' => 'color',
								'title' => esc_html__('Reply Button Hover Border Color', '_themename'),
								'output' => [
									'border-color' => '.single-post .comment-list .comment .comment-body .comment-reply-link:hover, .single-post .comment-list .comment .comment-body .comment-reply-link:focus',
								]
							),

							// Border Radius
							array(
								'id' => 'single_comment_reply_btn_border_radius',
								'type' => 'spacing',
								'title' => esc_html__('Reply Button Border Radius', '_themename'),
								'output_mode' => 'border-radius',
								'output' => array(
									'border-radius' => '.single-post .comment-list .comment .comment-body .comment-reply-link'
								)
							),
							array(
								'id'          => 'single_comment_reply_btn_padding',
								'type'        => 'spacing',
								'title'       => __('Reply Button Padding', '_themename'),
								'output'      => '',
								'output_mode' => 'padding',
								'default'     => array(
									'unit' => 'px',
								),
								'output'      => '.single-post .comment-list .comment .comment-body .comment-reply-link',
							),
							array(
								'id'          => 'single_comment_reply_btn_margin',
								'type'        => 'spacing',
								'title'       => __('Reply Button Margin', '_themename'),
								'output'      => '',
								'output_mode' => 'margin',
								'output'      => '.single-post .comment-list .comment .comment-body .comment-reply-link',
								'default'     => array(
									'unit' => 'px',
								),
							),
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Comments Field', '_themename'),
							),
							array(
								'id'                 => 'single_comment_field_label_typography',
								'type'               => 'typography',
								'title'              => __('Label Typography', '_themename'),
								'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-wrapper .comment-form label',
							),
							array(
								'id' => 'single_comment_field_label_color',
								'type' => 'color',
								'title' => esc_html__('Label Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-wrapper .comment-form label',
								],
							),
							array(
								'id' => 'single_comment_field_typography',
								'type' => 'typography',
								'title' => __('Field Typography', '_themename'),
								'desc' => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color' => false,
								'backup_font_family' => false,
								'font_variant' => false,
								'word_spacing' => false,
								'custom_style' => false,
								'output' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
							),
							array(
								'id' => 'single_comment_field_color',
								'type' => 'color',
								'title' => esc_html__('Field Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								],
							),
							array(
								'id' => 'single_comment_field_hover_color',
								'type' => 'color',
								'title' => esc_html__('Field Hover Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):hover, .single-post .comment-wrapper .comment-form textarea:hover, .single-post .comment-wrapper .comment-form select:hover, .single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, .single-post .comment-wrapper .comment-form textarea:focus, .single-post .comment-wrapper .comment-form select:focus',
								],
							),
							array(
								'id'      => 'single_comment_field_placeholder_color',
								'type'    => 'color',
								'title'   => esc_html__('Field Placeholder Color', '_themename'),
								'desc'    => esc_html__('Set the placeholder color for the single post.', '_themename'),
								'output'  => array(
									'color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit])::placeholder, .single-post .comment-wrapper .comment-form textarea::placeholder, .single-post .comment-wrapper .comment-form select::placeholder',
								),
							),
							array(
								'id' => 'single_comment_field_bg_color',
								'type' => 'color',
								'title' => esc_html__('Field Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								]
							),

							array(
								'id' => 'single_comment_field_bg_hover_color',
								'type' => 'color',
								'title' => esc_html__('Field Hover/Focus Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):hover, .single-post .comment-wrapper .comment-form textarea:hover, .single-post .comment-wrapper .comment-form select:hover, .single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, .single-post .comment-wrapper .comment-form textarea:focus, .single-post .comment-wrapper .comment-form select:focus',
								]
							),
							array(
								'id'          => 'single_comment_field_width',
								'type'        => 'slider',
								'min'     => 10,
								'max'     => 100,
								'step'    => 1,
								'unit'    => '%',
								'title'       => esc_html__('Field Width', '_themename'),
								'desc'   => esc_html__(
									'Set comments form field width (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'width' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								),
							),
							array(
								'id'          => 'single_comment_field_height',
								'type'        => 'slider',
								'min'     => 50,
								'max'     => 500,
								'step'    => 1,
								'unit'    => 'px',
								'title'       => esc_html__('Field Height', '_themename'),
								'desc'   => esc_html__(
									'Set comments form field height (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'height' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form select',
								),
							),
							array(
								'id'          => 'single_comment_field_textarea_height',
								'type'        => 'slider',
								'min'     => 50,
								'max'     => 500,
								'step'    => 1,
								'unit'    => 'px',
								'title'       => esc_html__('Field Textarea Height', '_themename'),
								'desc'   => esc_html__(
									'Set comments form textarea height (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'height' => '.single-post .comment-wrapper .comment-form textarea',
								),
							),
							array(
								'id'     => 'single_comment_field_border',
								'type'   => 'border',
								'title'  => esc_html__('Field Border', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								),
							),
							array(
								'id'     => 'single_comment_field_border_hover_color',
								'type'   => 'color',
								'title'  => esc_html__('Field Border Hover Color', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border-color' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):hover, .single-post .comment-wrapper .comment-form select:hover, .single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, .single-post .comment-wrapper .comment-form textarea:focus, .single-post .comment-wrapper .comment-form select:focus',
								)
							),
							// Border Radius
							array(
								'id'     => 'single_comment_field_border_radius',
								'type'   => 'slider',
								'min'    => 0,
								'max'    => 100,
								'step'   => 1,
								'unit'   => 'px',
								'title'  => esc_html__('Field Border Radius', '_themename'),
								'desc'   => esc_html__('Allow your users to choose the border radius they want (or) Leave it to apply theme default.', '_themename'),
								'output_mode' => 'border-radius',
								'output' => array(
									'border-radius' => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								),
							),
							array(
								'id'      => 'single_comment_field_padding',
								'type'    => 'spacing',
								'title'   => esc_html__('Field Padding', '_themename'),
								'output'      => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								'output_mode' => 'padding',
							),
							array(
								'id'      => 'single_comment_field_margin',
								'type'    => 'spacing',
								'title'   => esc_html__('Field Margin', '_themename'),
								'output'      => '.single-post .comment-wrapper .comment-form input:not([type=checkbox]):not([type=radio]):not([type=submit]), .single-post .comment-wrapper .comment-form textarea, .single-post .comment-wrapper .comment-form select',
								'output_mode' => 'margin',
							),
							array(
								'id'                 => 'single_comment_field_cookie_typography',
								'type'               => 'typography',
								'title'              => __('Cookie Label Typography', '_themename'),
								'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label',
							),
							array(
								'id' => 'single_comment_field_cookie_color',
								'type' => 'color',
								'title' => esc_html__('Cookie Label Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label',
								],
							),
							// Background Color
							array(
								'id' => 'single_comment_field_checkbox_bg_color',
								'type' => 'color',
								'title' => esc_html__('Checkbox Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label:before',
								]
							),


							// Hover Background Color
							array(
								'id' => 'single_comment_field_checkbox_bg_color_hover',
								'type' => 'color',
								'title' => esc_html__('Checkbox Background Hover Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent:hover label:before, .single-post .comment-wrapper .comment-form .comment-form-cookies-consent:focus label:before',
								]
							),
							array(
								'id'          => 'single_comment_field_checkbox_width',
								'type'        => 'slider',
								'min'     => 50,
								'max'     => 500,
								'step'    => 1,
								'unit'    => 'px',
								'title'       => esc_html__('Field Checkbox Width', '_themename'),
								'desc'   => esc_html__(
									'Set comments form field cookie checkbox width (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'width' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label:before',
								),
							),
							array(
								'id'          => 'single_comment_field_checkbox_height',
								'type'        => 'slider',
								'min'     => 50,
								'max'     => 500,
								'step'    => 1,
								'unit'    => 'px',
								'title'       => esc_html__('Field Checkbox Height', '_themename'),
								'desc'   => esc_html__(
									'Set comments form field cookie checkbox height (or) Leave it to apply theme default.',
									'_themename'
								),
								'output'      => array(
									'height' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label:before',
								),
							),
							array(
								'id'     => 'single_comment_field_checkbox_border',
								'type'   => 'border',
								'title'  => esc_html__('Field Checkbox Border', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose the border they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label:before',
								),
							),
							array(
								'id'     => 'single_comment_field_checkbox_border_hover_color',
								'type'   => 'color',
								'title'  => esc_html__('Field Checkbox Border Hover Color', '_themename'),
								'desc'   => esc_html__(
									'Allow your users to choose border hover colour they want (or) Leave it to apply theme default.',
									'_themename'
								),
								'output' => array(
									'border-color' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent:hover label:before, .single-post .comment-wrapper .comment-form .comment-form-cookies-consent:focus label:before',
								)
							),
							array(
								'id' => 'single_comment_field_checkbox_color',
								'type' => 'color',
								'title' => esc_html__('Checkbox Active Color', '_themename'),
								'output' => [
									'accent-color' => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent #wp-comment-cookies-consent',
								],
							),
							array(
								'id'          => 'single_comment_field_checkbox_padding',
								'type'        => 'spacing',
								'output_mode' => 'padding',
								'units'       => array('px'),
								'title'       => esc_html__('Spacing', '_themename'),
								'desc'        => esc_html__('Set padding for the post wrapper', '_themename'),
								'output'      => '.single-post .comment-wrapper .comment-form .comment-form-cookies-consent label:not(:empty)',
							),
							array(
								'type'    => 'subheading',
								'content' => esc_html__('Comments Button', '_themename'),
							),
							array(
								'id'                 => 'single_comment_btn_typography',
								'type'               => 'typography',
								'title'              => __('Typography', '_themename'),
								'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
								'color'              => false,
								'backup_font_family' => false,
								'font_variant'       => false,
								'word_spacing'       => false,
								'custom_style'       => false,
								'output'           => '.single-post .comment-form #submit',
							),
							array(
								'id' => 'single_comment_btn-text-color',
								'type' => 'color',
								'title' => esc_html__('Text Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-form #submit',
								],
							),

							// Hover Text Color
							array(
								'id' => 'single_comment_btn-hover-text-color',
								'type' => 'color',
								'title' => esc_html__('Hover Text Color', '_themename'),
								'output' => [
									'color' => '.single-post .comment-form #submit:hover, .single-post .comment-form #submit:focus',
								],
							),
							array(
								'id' => 'single_comment_btn-icon-color',
								'type' => 'color',
								'title' => esc_html__('Icon Color', '_themename'),
								'output' => [
									'fill' => '.single-post .comment-form #submit svg path',
								],
							),
							array(
								'id' => 'single_comment_btn-hover-icon-color',
								'type' => 'color',
								'title' => esc_html__('Hover Icon Color', '_themename'),
								'output' => [
									'fill' => '.single-post .comment-form #submit:hover svg path, .single-post .comment-form #submit:focus svg path',
								],
							),

							// Background Color
							array(
								'id' => 'single_comment_btn-bg-color',
								'type' => 'color',
								'title' => esc_html__('Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-form #submit',
								]
							),


							// Hover Background Color
							array(
								'id' => 'single_comment_btn-hover-bg-color',
								'type' => 'color',
								'title' => esc_html__('Hover Background Color', '_themename'),
								'output' => [
									'background-color' => '.single-post .comment-form #submit:hover, .single-post .comment-form #submit:focus',
								]
							),


							// Border
							array(
								'id' => 'single_comment_btn-border',
								'type' => 'border',
								'title' => 'Border',
								'output' => array(
									'border-color' => '.single-post .comment-form #submit',
								),
							),

							// Hover Border Color
							array(
								'id' => 'single_comment_btn-hover-border-color',
								'type' => 'color',
								'title' => esc_html__('Hover Border Color', '_themename'),
								'output' => [
									'border-color' => '.single-post .comment-form #submit:hover, .single-post .comment-form #submit:focus',
								]
							),

							// Border Radius
							array(
								'id' => 'single_comment_btn_border_radius',
								'type' => 'spacing',
								'title' => esc_html__('Border Radius', '_themename'),
								'output_mode' => 'border-radius',
								'output' => array(
									'border-radius' => '.single-post .comment-form #submit'
								)
							),
							array(
								'id'          => 'single_comment_btn-padding',
								'type'        => 'spacing',
								'title'       => __('Padding', '_themename'),
								'output'      => '',
								'output_mode' => 'padding',
								'default'     => array(
									'unit' => 'px',
								),
								'output'      => '.single-post .comment-form #submit',
							),
							array(
								'id'          => 'single_comment_btn-margin',
								'type'        => 'spacing',
								'title'       => __('Margin', '_themename'),
								'output'      => '',
								'output_mode' => 'margin',
								'output'      => '.single-post .comment-form #submit',
								'default'     => array(
									'unit' => 'px',
								),
							),
						)
					),
				)
			),
			array(
				'id'          => 'single_wrapper_padding',
				'type'        => 'spacing',
				'output_mode' => 'padding',
				'units'       => array('px'),
				'title'       => esc_html__('Padding', '_themename'),
				'desc'        => esc_html__('Set padding for the post wrapper', '_themename'),
				'output'      => '.single-post .blog-single-content-area',
			),
			array(
				'id'          => 'single_container_max_width',
				'type'        => 'slider',
				'min'     => 1320,
				'max'     => 5000,
				'step'    => 1,
				'unit'    => 'px',
				'title'       => esc_html__('Container Max Width', '_themename'),
				'desc'   => esc_html__(
					'Set container max width for the single post container (or) Leave it to apply theme default.',
					'_themename'
				),
			),
			array(
				'id'          => 'single_container_padding',
				'type'        => 'spacing',
				'output_mode' => 'padding',
				'units'       => array('px'),
				'title'       => esc_html__('Padding', '_themename'),
				'desc'        => esc_html__('Set padding for the post container', '_themename'),
			),
		)
	));
}
