<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}


CSF::createSection($prefix, array(
	'id'    => 'header_section',
	'title' => esc_html__('Header', '_themename'),
	'icon'  => 'fa fa-home',
));

CSF::createSection(
	$prefix,
	array(
		'parent' => 'header_section', // The slug id of the parent section
		'title'  => __('Settings', '_themename'),
		'fields' => array(

			array(
				'type' => 'subheading',
				'content' => esc_html__('Header Settings', '_themename'),
			),

			array(
				'id'       => 'is_show_header',
				'title'    => esc_html__('Show/Hide Header', '_themename'),
				'desc' => esc_html__('Show this option to display the header.', '_themename'),
				'type'     => 'switcher',
				'default'  => true,
			),

			// Header Style
			array(
				'id'         => 'header_layout',
				'type'       => 'select',
				'title'      => esc_html__('Header Style', '_themename'),
				'desc'       => esc_html__('Select header style', '_themename'),
				'options'    => array(
					'default' => __('Header Default', '_themename'),
					'canvas'  => __('Header Canvas', '_themename')
				),
				'dependency' => array('header_layout', '==', 'default')

			),

			array(
				'id'         => 'header_sticky',
				'type'       => 'switcher',
				'title'      => esc_html__('Enable Header Sticky', '_themename'),
				'default'    => false,
				'dependency' => array('header_layout', '==', 'default')
			),

			array(
				'id'         => 'transparent_menu',
				'type'       => 'switcher',
				'title'      => esc_html__('Transparent Menu', '_themename'),
				'default'    => false,
				'desc'       => esc_html__('Enable transparent menu', '_themename'),
				'dependency' => array('header_layout', '==', 'default'),
			),

			array(
				'id'         => 'header_color',
				'type'       => 'button_set',
				'title'      => __('Transparent Header Color', '_themename'),
				'options'    => array(
					'header_dark'  => __('Dark (For light background)', '_themename'),
					'header_light' => __('Light (For dark Background)', '_themename'),
				),
				'default'    => 'header_light',
				'dependency' => array('transparent_menu', '==', 'true'),
			),

			array(
				'type'       => 'text',
				'title'      => esc_html__('Responsive Menu', '_themename'),
				'id'         => 'mobile_resolution',
				'default'    => '992',
				'desc'       => esc_html__('Responsive Menu Resolution', '_themename'),
				'dependency' => array('header_layout', '==', 'default'),
			),

			array(
				'type'       => 'heading',
				'content'    => esc_html__('Header Nav Right', '_themename'),
				'dependency' => array('header_layout', '==', 'default'),
			),

			array(
				'id'      => 'header_search',
				'type'    => 'switcher',
				'title'   => esc_html__('Search On/Off', '_themename'),
				'default' => false,
			),

			// Canvas Menu
			array(
				'id'      => 'canvas_menu',
				'type'    => 'switcher',
				'title'   => esc_html__('Canvas Menu On/Off', '_themename'),
				'default' => false,
			),

			array(
				'id'      => 'nav_btn',
				'type'    => 'switcher',
				'title'   => esc_html__('Button On/Off', '_themename'),
				'default' => false,
			),

			array(
				'id'         => 'button_label',
				'type'       => 'text',
				'title'      => esc_html__('Button Label', '_themename'),
				'default'    => __('Let’s Chat', '_themename'),
				'dependency' => array('nav_btn', '==', 'true'),
			),

			array(
				'id'         => 'button_link',
				'type'       => 'text',
				'title'      => esc_html__('Button Link', '_themename'),
				'default'    => '#',
				'dependency' => array('nav_btn', '==', 'true'),
			),

			// Button Style
			array(
				'id'     => 'button_color',
				'type'   => 'color',
				'title'  => esc_html__('Button Color', '_themename'),
				'des'    => esc_html__('Choose button color', '_themename'),
				'output' => array(
					'color' => '.site-header .bc-btn',
				)
			),

			array(
				'id'     => 'button_bg_color',
				'type'   => 'color',
				'title'  => esc_html__('Button BG Color', '_themename'),
				'des'    => esc_html__('Choose button background color', '_themename'),
				'output' => array(
					'background-color' => '.site-header .bc-btn',
				)
			),

			array(
				'id'     => 'button_border',
				'type'   => 'border',
				'title'  => __('Button Border', '_themename'),
				'output' => array('.site-header .bc-btn'),
			),

			array(
				'id'     => 'btn-border-radius',
				'type'   => 'number',
				'title'  => __('Button Border Radius', '_themename'),
				'unit'   => 'px',
				'output' => [
					'border-radius' => '.site-header .bc-btn',
				],
			),

			array(
				'id'     => 'button_hover_color',
				'type'   => 'color',
				'title'  => esc_html__('Button Hover Color', '_themename'),
				'des'    => esc_html__('Choose button color', '_themename'),
				'output' => array(
					'color' => '.site-header .bc-btn:hover',
				)
			),

			array(
				'id'     => 'button_hover_bg_color',
				'type'   => 'color',
				'title'  => esc_html__('Button Hover BG Color', '_themename'),
				'des'    => esc_html__('Choose button background color', '_themename'),
				'output' => array(
					'background-color' => '.site-header .bc-btn:hover',
				)
			),

			array(
				'id'     => 'button_button_hover',
				'type'   => 'border',
				'title'  => __('Button Hover Border', '_themename'),
				'output' => array('.site-header .bc-btn:hover'),
			),

			// Header Nav menu style
			array(
				'type'    => 'heading',
				'content' => esc_html__('Header Menu Style', '_themename'),
			),

			// Header BG Color
			array(
				'id'     => 'header_bg_color',
				'type'   => 'color',
				'title'  => esc_html__('Header Background Color', '_themename'),
				'desc'   => esc_html__('You can change header background color.', '_themename'),
				'output' => array(
					'background-color' => '.site-header:not(.mobile-header):not(.showed)',
				)
			),

			array(
				'id'     => 'menu_color',
				'type'   => 'color',
				'title'  => esc_html__('Menu Text Color', '_themename'),
				'desc'   => esc_html__('You can change menu text color.', '_themename'),
				'output' => array(
					'color' => '
					.site-header:not(.mobile-header):not(.showed) .site-main-menu > li > a',

				)
			),

			array(
				'id'     => 'menu_color_hover',
				'type'   => 'color',
				'title'  => esc_html__('Menu Text Hover Color', '_themename'),
				'desc'   => esc_html__('You can change menu text hover color.', '_themename'),
				'output' => array(
					'color' => '.site-header:not(.mobile-header):not(.showed) .site-main-menu > li > a:hover, .site-header .site-main-menu > li.current-menu-item > a',

				)
			),
			array(
				'id'     => 'menu_color_dropdown',
				'type'   => 'color',
				'title'  => esc_html__('Menu Dropdown Text Color', '_themename'),
				'desc'   => esc_html__('You can change menu text color.', '_themename'),
				'output' => '.site-header:not(.mobile-header) .site-main-menu li.menu-item-has-children .sub-menu li a:not(.bc-btn-link)'
			),

			array(
				'id'               => 'menu_color_hover_dropdown',
				'type'             => 'color',
				'title'            => esc_html__('Menu Dropdown Text Hover Color', '_themename'),
				'desc'             => esc_html__('You can change menu text hover color.', '_themename'),
				'output'           => array(
					'color' => '.site-header:not(.mobile-header) .site-main-menu li.menu-item-has-children .sub-menu li a:not(.bc-btn-link):hover',
				),
				'output_important' => true
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Header Sticky Menu Style', '_themename'),
			),

			// Sticky Header BG Color
			array(
				'id'     => 'sticky_header_bg_color',
				'type'   => 'color',
				'title'  => esc_html__('Sticky Header Background Color', '_themename'),
				'desc'   => esc_html__('You can change sticky header background color.', '_themename'),
				'output' => array(
					'background-color' => '.site-header.header-fixed.showed, .site-header.mobile-header.showed',
				)
			),

			array(
				'id'     => 'sticky_menu_color',
				'type'   => 'color',
				'title'  => esc_html__('Menu Text Color', '_themename'),
				'desc'   => esc_html__('You can change menu text color.', '_themename'),
				'output' => '.site-header.header-fixed.showed .site-main-menu li a, .site-header.mobile-header.showed .site-main-menu li a'
			),

			array(
				'id'        => 'sticky_menu_color_hover',
				'type'      => 'color',
				'title'     => esc_html__('Menu Text Hover Color', '_themename'),
				'desc'      => esc_html__('You can change menu text hover color.', '_themename'),
				'add_title' => esc_html__('Upload', '_themename'),
				'output'    => array(
					'color' => '.site-header.header-fixed.showed .site-main-menu li a:hover, .site-header.mobile-header.showed .site-main-menu li a:hover',
				)
			),

			array(
				'id'         => 'burger_color',
				'type'       => 'color',
				'title'      => esc_html__('Color', '_themename'),
				'des'        => esc_html__('Choose burger menu color', '_themename'),
				'output'     => array(
					'background' => '.site-header .bc-hamburger .bar',
				),
				'dependency' => array('meta_header_type', '==', 'true'),
			),
		),

	)
);

CSF::createSection($prefix, array(
	'parent' => 'header_section', // The slug id of the parent section
	'title'  => __('Logo', '_themename'),
	'fields' => array(

		array(
			'id'        => 'main_logo',
			'type'      => 'media',
			'title'     => esc_html__('Logo', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__('Upload your Logo for the header', '_themename'),
		),

		array(
			'id'        => 'transparent_main_logo',
			'type'      => 'media',
			'title'     => esc_html__('Transparent Header Logo', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__('Upload your Logo for the header', '_themename'),
		),

		array(
			'id'        => 'retina_logo',
			'type'      => 'media',
			'title'     => esc_html__('Retina Logo Upload @2x', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__(
				'Upload your Retina Logo. This should be your Logo in double size (If your logo is 100 x 20px, it should be 200 x 40px)',
				'_themename'
			),
		),

		array(
			'id'        => 'sticky_logo',
			'type'      => 'media',
			'title'     => esc_html__('Sticky Logo', '_themename'),
			'desc'      => esc_html__('Upload logo for Header Sticky and Inner Page.', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
		),

		array(
			'id'        => 'retina_logo_sticky',
			'type'      => 'media',
			'title'     => esc_html__('Sticky Retina Logo @2x', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__(
				'Upload Retina logo for sticky header. This should be your Logo in double size (If your logo is 100 x 20px, it should be 200 x 40px)',
				'_themename'
			),
		),

		array(
			'type'    => 'heading',
			'content' => esc_html__('Mobile Logo', '_themename'),
		),

		array(
			'id'        => 'mobile_logo',
			'type'      => 'media',
			'title'     => esc_html__('Mobile Logo', '_themename'),
			'desc'      => esc_html__('Upload logo for mobile menu.', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
		),

		array(
			'id'        => 'mobile_retina_logo',
			'type'      => 'media',
			'title'     => esc_html__('Mobile Retina Logo @2x', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__(
				'Upload Retina logo for  mobile menu. This should be your Logo in double size (If your logo is 100 x 20px, it should be 200 x 40px)',
				'_themename'
			),
		),
	),

));



//if (class_exists('CSF')) {
//	$prefix = 'tc-options';
//	$sizes = _themename_get_image_sizes();
//	// Create a section
//	CSF::createSection($prefix, array(
//		'id'    => 'header',
//		'title' => esc_html__('Header', '_themename'),
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'header',
//		'title'  => esc_html__('Layouts', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_show_header',
//				'title'    => esc_html__('Show/Hide Header', '_themename'),
//				'subtitle' => esc_html__('Enable to show header (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'show',
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'type'     => 'button_set',
//			),
//			array(
//				'id'         => 'header_version',
//				'title'      => __('Header Version', '_themename'),
//				'subtitle'   => __('Choose a header version (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'version-2',
//				'options'    => array(
//					'version-1' => 'Version 1',
//					'version-2' => 'Version 2',
//					'version-3' => 'Version 3',
//				),
//				'type'       => 'select',
//				'dependency' => array('is_show_header', '==', 'show'),
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'header',
//		'title'  => esc_html__('Search', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_show_h_search',
//				'title'    => esc_html__('Show/Hide Search', '_themename'),
//				'subtitle' => esc_html__('Enable to show header search (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'show',
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'type'     => 'button_set',
//			),
//			array(
//				'id'       => 'is_show_h_ajax',
//				'title'    => esc_html__('Enable Ajax', '_themename'),
//				'subtitle' => esc_html__('Enable to ajax (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'enable',
//				'options'  => array(
//					'enable'  => 'Enable',
//					'disable' => 'Disable',
//				),
//				'type'     => 'button_set',
//			),
//			array(
//				'id'       => 'is_show_h_thumb',
//				'title'    => esc_html__('Enable Thumbnail', '_themename'),
//				'subtitle' => esc_html__('Enable to show thumbnail (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'enable',
//				'options'  => array(
//					'enable'  => 'Enable',
//					'disable' => 'Disable',
//				),
//				'type'     => 'button_set',
//			),
//			array(
//				'id'         => 'h_search_placeholder',
//				'title'      => esc_html__('Placeholder', '_themename'),
//				'subtitle'   => __('Type placeholder text (or) Leave it to apply theme default.', '_themename'),
//				'default'    => 'Search For...',
//				'type'       => 'text',
//				'dependency' => array('is_show_h_search', '==', 'show'),
//			),
//			array(
//				'id'         => 'h_search_not_found',
//				'title'      => esc_html__('Not Found', '_themename'),
//				'subtitle'   => __('Type not found text (or) Leave it to apply theme default.', '_themename'),
//				'default'    => 'We did not find any results for the search',
//				'type'       => 'text',
//				'dependency' => array('is_show_h_search', '==', 'show'),
//			),
//			array(
//				'id'         => 'h_search_item',
//				'title'      => esc_html__('Display Item', '_themename'),
//				'subtitle'   => __('Type your number (How many item do you want to display) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => '5',
//				'type'       => 'text',
//				'dependency' => array('is_show_h_search', '==', 'show'),
//			),
//			array(
//				'id'         => 'h_search_icon',
//				'title'      => esc_html__('Search Icon Class', '_themename'),
//				'subtitle'   => __('Enter search icon class like (fa fa-search) (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'icon-arrow-right',
//				'type'       => 'text',
//				'dependency' => array('is_show_h_search', '==', 'show'),
//			),
//			array(
//				'id'         => 'h_search_btn',
//				'title'      => esc_html__('See All Button Text', '_themename'),
//				'subtitle'   => __('Enter see all button text like (See all...) (or) Leave it to aply theme default.', '_themename'),
//				'default'    => '',
//				'type'       => 'text',
//				'dependency' => array('is_show_h_search', '==', 'show'),
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'header',
//		'title'  => esc_html__('User', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_show_h_user',
//				'title'    => esc_html__('Show/Hide User', '_themename'),
//				'subtitle' => esc_html__('Enable to show header user (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'show',
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'type'     => 'button_set',
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'header',
//		'title'  => esc_html__('Menu Style', '_themename'),
//		'fields' => array(
//			array(
//				'id'                 => 'h_menu_typography',
//				'type'               => 'typography',
//				'title'              => __('Fonts', '_themename'),
//				'subtitle'           => __('Pick a menu typography option with each property (or) Leave it to aply theme default.', '_themename'),
//				'backup_font_family' => true,
//				'font_variant'       => true,
//				'word_spacing'       => true,
//				'text_decoration'    => true,
//				'custom_style'       => true,
//				'color'              => false,
//				'unit'               => 'px',
//				'line_height_unit'   => 'px',
//				'preview_text'       => '1 2 3 4 5 6 7 8 9 0 ('.CONSTANT_THEME.') A B C D E F G H I J K L M N O P Q R S T U V W X Y Z a b c d e f g h i j k l m n o p q r s t u v w x y z',
//			),
//
//			array(
//				'id'       => 'h_menu_colors',
//				'title'    => __('Menu Color', '_themename'),
//				'subtitle' => __('Pick a menu color (or) Leave it to aply theme default.', '_themename'),
//				'default'  => '',
//				'color'    => true,
//				'hover'    => true,
//				'active'   => true,
//				'visited'  => false,
//				'focus'    => true,
//				'type'     => 'link_color',
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'header',
//		'title'  => esc_html__('Header Style', '_themename'),
//		'fields' => array(
//			array(
//				'id'                    => 'header_bg_type_bg',
//				'type'                  => 'background',
//				'background_gradient'   => true,
//				'background_origin'     => true,
//				'background_clip'       => true,
//				'background_blend_mode' => true,
//				'title'                 => __('Background', '_themename'),
//				'subtitle'              => __('Pick a header background with each property (or) Leave it to aply theme default.', '_themename'),
//			),
//			array(
//				'id'                    => 'header_fixed_bg_type_bg',
//				'type'                  => 'background',
//				'background_gradient'   => true,
//				'background_origin'     => true,
//				'background_clip'       => true,
//				'background_blend_mode' => true,
//				'title'                 => __('Sticky Background', '_themename'),
//				'subtitle'              => __('Pick a header background with each property (or) Leave it to aply theme default.', '_themename'),
//			),
//		)
//	));
//	// CSF::createSection($prefix, array(
//	//   'parent'      => 'header',
//	//   'title'  => esc_html__('Sticky Style', '_themename'),
//	//   'fields'    => array(
//	//     array(
//	//       'id'        => 'header_fixed_bg_type',
//	//       'title'     => esc_html__('Background Type', '_themename'),
//	//       'subtitle'  => __('Choose fixed header background type (or) Leave it to aply theme default.', '_themename'),
//	//       'options' => array(
//	//         'default' => esc_html__('Default', '_themename'),
//	//         'color' => esc_html__('Color', '_themename'),
//	//         'gradient' => esc_html__('Gradient', '_themename'),
//	//         'image' => esc_html__('Image', '_themename'),
//	//       ),
//	//       'default'   => 'default',
//	//       'type'      => 'button_set',
//	//     ),
//	//     array(
//	//       'id'       => 'h_fixed_bg_color',
//	//       'title'    => __('Background Color', '_themename'),
//	//       'subtitle' => __('Pick a fixed header background color (or) Leave it to aply theme default.', '_themename'),
//	//       'default'  => '',
//	//       'validate' => array(
//	//         'color'
//	//       ),
//	//       'type'     => 'color',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'color'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'       => 'h_fixed_bg_gra_color',
//	//       'title'    => __('Color', '_themename'),
//	//       'subtitle' => __('Pick a fixed header gradient color (or) Leave it to aply theme default.', '_themename'),
//	//       'default'  => '',
//	//       'validate' => array(
//	//         'color'
//	//       ),
//	//       'type'     => 'color',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_gra_color_location',
//	//       'title'     => __('Location', '_themename'),
//	//       'subtitle'  => __('Set location (%) (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '0',
//	//       "min"       => 0,
//	//       "step"      => 1,
//	//       "max"       => 100,
//	//       'type'      => 'slider',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'       => 'h_fixed_bg_gra_second_color',
//	//       'title'    => __('Second Color', '_themename'),
//	//       'subtitle' => __('Pick a fixed header gradient second color (or) Leave it to aply theme default.', '_themename'),
//	//       'default'  => '',
//	//       'validate' => array(
//	//         'color'
//	//       ),
//	//       'type'     => 'color',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_gra_second_color_location',
//	//       'title'     => __('Location', '_themename'),
//	//       'subtitle'  => __('Set location (%) (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '0',
//	//       "min"       => 0,
//	//       "step"      => 1,
//	//       "max"       => 100,
//	//       'type'      => 'slider',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_gra_type',
//	//       'title'     => __('Type', '_themename'),
//	//       'subtitle'  => __('Set gradient type (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '',
//	//       'options'   => [
//	//         ''    => 'Default',
//	//         'linear'    => 'Linear',
//	//         'radial'    => 'Radial'
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_gra_angle',
//	//       'title'     => __('Angle', '_themename'),
//	//       'subtitle'  => __('Set angle (deg) (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '0',
//	//       "min"       => 0,
//	//       "step"      => 1,
//	//       "max"       => 360,
//	//       'type'      => 'slider',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//         array('h_fixed_bg_gra_type', '==', 'linear'),
//	//       ),
//	//     ),
//
//	//     array(
//	//       'id'        => 'h_fixed_bg_gra_radial_position',
//	//       'title'     => __('Position', '_themename'),
//	//       'subtitle'  => __('Set gradient radial position (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => 'center center',
//	//       'options'   => [
//	//         'center center'    => 'Center Center',
//	//         'center left'    => 'Center Left',
//	//         'center right'    => 'Center Right',
//	//         'top center'    => 'Top Center',
//	//         'top left'    => 'Top Left',
//	//         'top right'    => 'Top Right',
//	//         'bottom center'    => 'Bottom Center',
//	//         'bottom left'    => 'Bottom Left',
//	//         'bottom right'    => 'Bottom Right',
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'gradient'),
//	//         array('h_fixed_bg_gra_type', '==', 'radial'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'       => 'h_fixed_bg_img_color',
//	//       'title'    => __('Background Color', '_themename'),
//	//       'subtitle' => __('Pick a fixed header background color (or) Leave it to aply theme default.', '_themename'),
//	//       'default'  => '',
//	//       'validate' => array(
//	//         'color'
//	//       ),
//	//       'type'     => 'color',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'    => 'h_fixed_bg_img',
//	//       'title' => esc_html__('Upload Image', '_themename'),
//	//       'subtitle' => esc_html__('Choose a image for fixed header background (or) Leave it to apply theme default.', '_themename'),
//	//       'default'  => array(
//	//         'url' => '',
//	//       ),
//	//       'type'  => 'media',
//	//       'url'      => false,
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_position',
//	//       'title'     => __('Position', '_themename'),
//	//       'subtitle'  => __('Set background image position (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => 'default',
//	//       'options'   => [
//	//         'default'    => 'Default',
//	//         'center center'    => 'Center Center',
//	//         'center left'    => 'Center Left',
//	//         'center right'    => 'Center Right',
//	//         'top center'    => 'Top Center',
//	//         'top left'    => 'Top Left',
//	//         'top right'    => 'Top Right',
//	//         'bottom center'    => 'Bottom Center',
//	//         'bottom left'    => 'Bottom Left',
//	//         'bottom right'    => 'Bottom Right',
//	//         'custom'    => 'Custom',
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_position_x',
//	//       'title'     => __('X Position', '_themename'),
//	//       'subtitle'  => __('Set x position (px) (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '0',
//	//       "min"       => -800,
//	//       "step"      => 1,
//	//       "max"       => 800,
//	//       'type'      => 'slider',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//         array('h_fixed_bg_img_position', '==', 'custom'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_position_y',
//	//       'title'     => __('Y Position', '_themename'),
//	//       'subtitle'  => __('Set y position (px) (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => '0',
//	//       "min"       => -800,
//	//       "step"      => 1,
//	//       "max"       => 800,
//	//       'type'      => 'slider',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//         array('h_fixed_bg_img_position', '==', 'custom'),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_attachment',
//	//       'title'     => __('Attachment', '_themename'),
//	//       'subtitle'  => __('Set background image attachment (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => 'default',
//	//       'options'   => [
//	//         'default'    => 'Default',
//	//         'scroll'    => 'Scroll',
//	//         'fixed'    => 'Fixed',
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_repeat',
//	//       'title'     => __('Repeat', '_themename'),
//	//       'subtitle'  => __('Set background image repeat (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => 'default',
//	//       'options'   => [
//	//         'default'    => 'Default',
//	//         'no-repeat'    => 'No Repeat',
//	//         'repeat'    => 'Repeat',
//	//         'repeat-x'    => 'Repeat X',
//	//         'repeat-y'    => 'Repeat Y',
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//       ),
//	//     ),
//	//     array(
//	//       'id'        => 'h_fixed_bg_img_size',
//	//       'title'     => __('Size', '_themename'),
//	//       'subtitle'  => __('Set background image size (or) Leave it to aply theme default.', '_themename'),
//	//       "default"   => 'default',
//	//       'options'   => [
//	//         'default'    => 'Default',
//	//         'auto'    => 'Auto',
//	//         'cover'    => 'Cover',
//	//         'contain'    => 'Contain',
//	//         'initial'    => 'Initial',
//	//       ],
//	//       'type'      => 'select',
//	//       'dependency' => array(
//	//         array('header_fixed_bg_type', '==', 'image'),
//	//         array('h_fixed_bg_img', '!=', ''),
//	//       ),
//	//     ),
//	//   )
//	// ));
//}
