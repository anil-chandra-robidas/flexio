<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}


CSF::createSection($prefix, array(
	'title'  => esc_html__('General', '_themename'),
	'icon'   => 'fa fa-building-o',
	'fields' => array(

		array(
			'id'    => 'preloader_switch',
			'type'  => 'switcher',
			'title' => esc_html__('Enable Preloader', '_themename'),
		),
		array(
			'id'         => 'preloader-type',
			'type'       => 'select',
			'title'      => esc_html__('Preloader type', '_themename'),
			'options'    => array(
				'text'   => esc_html__('Animated Text', '_themename'),
				'css'    => esc_html__('CSS', '_themename'),
				'images' => esc_html__('Media', '_themename')
			),
			'dependency' => array('preloader_switch', '==', true),
		),
		array(
			'id'         => 'preloader-images',
			'type'       => 'media',
			'title'      => esc_html__('Preloader Image', '_themename'),
			'add_title'  => esc_html__('Upload Your Image', '_themename'),
			'dependency' => array('preloader_switch|preloader-type', '==', 'true|images'),
		),
		array(
			'id'         => 'preloader',
			'type'       => 'select',
			'title'      => esc_html__('Preloader Style', '_themename'),
			'class'      => 'chosen',
			'dependency' => array('preloader_switch|preloader-type', '==', 'true|css'),
			'options'    => array(
				'ball-pulse-3'                 => esc_html__('Ball Pulse', '_themename'),
				'ball-grid-pulse-9'            => esc_html__('Ball Grid Pulse', '_themename'),
				'ball-clip-rotate-1'           => esc_html__('Ball Clip Rotate', '_themename'),
				'ball-clip-rotate-pulse-2'     => esc_html__('Ball Clip Rotate Pulse', '_themename'),
				'ball-clip-rotate-multiple-2'  => esc_html__('Ball Clip Rotate Multiple', '_themename'),
				'ball-pulse-rise-6'            => esc_html__('Ball Pulse Rise', '_themename'),
				'ball-pulse-sync-3'            => esc_html__('Ball Pulse Sync', '_themename'),
				'ball-beat-3'                  => esc_html__('Ball Beat', '_themename'),
				'ball-grid-beat-9'             => esc_html__('Ball Gird Beat', '_themename'),
				'ball-rotate-1'                => esc_html__('Ball Rotate', '_themename'),
				'ball-zig-zag-2'               => esc_html__('Ball Zig-Zag', '_themename'),
				'ball-zig-zag-deflect-2'       => esc_html__('Ball-Zig-Zag Deflect', '_themename'),
				'ball-triangle-path-3'         => esc_html__('Ball Triangle Path', '_themename'),
				'ball-scale-1'                 => esc_html__('Ball Scale', '_themename'),
				'ball-scale-ripple-1'          => esc_html__('Ball Scale Ripple', '_themename'),
				'ball-scale-multiple-3'        => esc_html__('Ball Scale Multiple', '_themename'),
				'ball-scale-ripple-multiple-3' => esc_html__('Ball Scale Ripple Multiple', '_themename'),
				'ball-spin-fade-loader-8'      => esc_html__('Ball Spin Fade Loader', '_themename'),
				'square-spin-1'                => esc_html__('Square Spin', '_themename'),
				'cube-transition-2'            => esc_html__('Cube Transition', '_themename'),
				'line-scale-5'                 => esc_html__('Line Scale', '_themename'),
				'line-scale-party-4'           => esc_html__('Line Scale Party', '_themename'),
				'line-scale-pulse-out-5'       => esc_html__('Line Scale Pulse Out', '_themename'),
				'line-scale-pulse-out-rapid-5' => esc_html__('Line Scale Pulse Out Rapid', '_themename'),
				'line-spin-fade-loader-8'      => esc_html__('Line Spin Fade Loader', '_themename'),
				'triangle-skew-spin-1'         => esc_html__('Triangle Skew Spin', '_themename'),
				'pacman-5'                     => esc_html__('Pacman', '_themename'),
				'semi-circle-spin-5'           => esc_html__('Semi Circle Spin', '_themename'),
			),
		),

		array(
			'id'         => 'preloader_text',
			'type'       => 'text',
			'title'      => esc_html__('Preloader Text', '_themename'),
			'default'    => esc_html__('LOADING', '_themename'),
			'dependency' => array('preloader_switch|preloader-type', '==', 'true|text'),
		),

		array(
			'id'         => 'preloader_color',
			'title'      => esc_html__('Preloader background', '_themename'),
			'type'       => 'color',
			'default'    => '#fff',
			'output'     => array(
				'background-color' => '#preloader',
			),
			'dependency' => array('preloader_switch', '==', 'true'),
		),

		array(
			'id'         => 'preloader_text_color',
			'title'      => esc_html__('Text Color', '_themename'),
			'type'       => 'color',
			'output'     => array('#preloader .loading span::after'),
			'dependency' => array('preloader_switch|preloader-type', '==', 'true|text'),
		),

		array(
			'id'      => 'smooth_scroll',
			'type'    => 'switcher',
			'title'   => esc_html__('Enable Enable/Disable Smooth Scroll', '_themename'),
			'default' => false
		),

		array(
			'id'    => 'back_to_top_switch',
			'type'  => 'switcher',
			'title' => esc_html__('Display Back To Top Button', '_themename'),
			'desc'  => esc_html__('Enable/Disable Back To Top Button', '_themename'),
		),

		// Button Style

		array(
			'id'         => 'back_button_color',
			'type'       => 'color',
			'title'      => esc_html__('Icon Color', '_themename'),
			'des'        => esc_html__('Choose button color', '_themename'),
			'output'     => array(
				'color' => '.bc-scroll-top-icon svg path, .bc-scroll-top-icon svg circle',
			),
			'dependency' => array('back_to_top_switch', '==', 'true'),
		),

		array(
			'id'         => 'button_bg_hover_color',
			'type'       => 'color',
			'title'      => esc_html__('Active Circle BG Color', '_themename'),
			'des'        => esc_html__('Choose button hover background color', '_themename'),
			'output'     => array(
				'stroke' => '.bc-scroll-top > svg.progress-circle path',
			),
			'dependency' => array('back_to_top_switch', '==', 'true'),
		),

	)
));


//if (class_exists('CSF')) {
//	$prefix = 'tc-options';
//	$sizes = _themename_get_image_sizes();
//	// Create a section
//	CSF::createSection($prefix, array(
//		'id'    => 'general',
//		'title' => esc_html__('General', '_themename'),
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Settings', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_logo_show',
//				'title'    => esc_html__('Show/Hide Logo', '_themename'),
//				'subtitle' => __('Enable this option to see header logo (or) Leave it to apply theme default.', '_themename'),
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'  => 'show',
//				'type'     => 'button_set',
//			),
//
//			array(
//				'id'         => 'h_logo',
//				'title'      => esc_html__('Upload Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for header (version-1) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h2_logo',
//				'title'      => esc_html__('Upload Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for header (version-2) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h3_logo',
//				'title'      => esc_html__('Upload Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for header (version-3) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_logo_url',
//				'title'      => esc_html__('Logo URL', '_themename'),
//				'subtitle'   => esc_html__('Enter logo url (or) Leave it to aply theme default.', '_themename'),
//				'default'    => home_url(),
//				'type'       => 'text',
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_r_logo',
//				'title'      => esc_html__('Upload Retina Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a retina logo for header (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_s_logo',
//				'title'      => esc_html__('Upload Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for header (version-1) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_s2_logo',
//				'title'      => esc_html__('Upload Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for header (version-2) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_s3_logo',
//				'title'      => esc_html__('Upload Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for header (version-3) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'h_s_r_logo',
//				'title'      => esc_html__('Upload Sticky Retina Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky retina logo for header (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm_logo',
//				'title'      => esc_html__('Upload Mobile Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for mobile header (version-1) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm2_logo',
//				'title'      => esc_html__('Upload Mobile Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for mobile header (version-2) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm3_logo',
//				'title'      => esc_html__('Upload Mobile Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a logo for mobile header (version-3) (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm_logo_url',
//				'title'      => esc_html__('Mobile Logo URL', '_themename'),
//				'subtitle'   => esc_html__('Enter mobile logo url (or) Leave it to aply theme default.', '_themename'),
//				'default'    => home_url(),
//				'type'       => 'text',
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm_r_logo',
//				'title'      => esc_html__('Upload Mobile Retina Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a retina logo for mobile header (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm_s_logo',
//				'title'      => esc_html__('Upload Mobile Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for mobile header (version-1) (or) Leave it to apply theme default.',
//					'_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm2_s_logo',
//				'title'      => esc_html__('Upload Mobile Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for mobile header (version-2) (or) Leave it to apply theme default.',
//					'_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm3_s_logo',
//				'title'      => esc_html__('Upload Mobile Sticky Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky logo for mobile header (version-3) (or) Leave it to apply theme default.',
//					'_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//			array(
//				'id'         => 'm_s_r_logo',
//				'title'      => esc_html__('Upload Mobile Sticky Retina Logo', '_themename'),
//				'subtitle'   => esc_html__('Choose a sticky retina logo for mobile header (or) Leave it to apply theme default.', '_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('is_logo_show', '==', 'show')
//			),
//
//			array(
//				'id'       => 'fav_icon',
//				'title'    => esc_html__('Fav Icon', '_themename'),
//				'subtitle' => esc_html__('Upload a 16px x 16px Png/Gif image that will represent your website favicon.', '_themename'),
//				'default'  => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/favicon.png',
//				),
//				'type'     => 'media',
//			),
//			array(
//				'id'       => 'h_aple_touch_icon',
//				'title'    => esc_html__('Upload Apple Touch Icon', '_themename'),
//				'subtitle' => esc_html__('Choose a apple touch icon (or) Leave it to apply theme default.', '_themename'),
//				'desc'     => esc_html__('Size: 57x57 for old iphones, 152x152 for ipad, 180x180 for iphone retina, 167x167 for ipad retina',
//					'_themename'),
//				'default'  => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/logo.png',
//				),
//				'type'     => 'media',
//				'url'      => false,
//			),
//			array(
//				'id'       => 'h_win_image',
//				'title'    => esc_html__('Upload Win Image', '_themename'),
//				'subtitle' => esc_html__('Choose a win image (or) Leave it to apply theme default.', '_themename'),
//				'default'  => '',
//				'type'     => 'media',
//				'url'      => false,
//			),
//			array(
//				'id'       => 'enable_placeholder',
//				'title'    => esc_html__('Enable Placeholder', '_themename'),
//				'subtitle' => __('Enable placeholder (or) Leave it to apply theme default.', '_themename'),
//				'default'  => true,
//				'text_on'  => __('On', '_themename'),
//				'text_off' => __('Off', '_themename'),
//				'type'     => 'switcher',
//			),
//			array(
//				'id'         => 'placeholder',
//				'title'      => esc_html__('Upload Placeholder Image', '_themename'),
//				'subtitle'   => esc_html__('Choose a placeholder image for empty post image(1366x900) (or) Leave it to apply theme default.',
//					'_themename'),
//				'default'    => array(
//					'url' => CONSTANT_IMAGES_DEFAULT.'/placeholder.jpg'
//				),
//				'type'       => 'media',
//				'url'        => false,
//				'dependency' => array('enable_placeholder', '==', true)
//			),
//			array(
//				'id'         => 'placeholder_alt',
//				'title'      => esc_html__('Placeholder Alt', '_themename'),
//				'subtitle'   => __('Type placeholder alt (or) Leave it to apply theme default.', '_themename'),
//				'default'    => 'Ratli',
//				'type'       => 'text',
//				'dependency' => array('enable_placeholder', '==', true)
//			),
//			array(
//				'id'       => 'is_responsive_mobile',
//				'title'    => esc_html__('Enable Responsive', '_themename'),
//				'subtitle' => __('Enable this option to enable responsive (or) Leave it to apply theme default.', '_themename'),
//				'default'  => true,
//				'text_on'  => __('On', '_themename'),
//				'text_off' => __('Off', '_themename'),
//				'type'     => 'switcher',
//			),
//			array(
//				'id'       => 'h_theme_color',
//				'type'     => 'color',
//				'title'    => __('Theme Color', '_themename'),
//				'subtitle' => __('Choose theme color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'  => ""
//			),
//		)
//	));
//
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Wrapper', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'main_layout',
//				'title'    => __('Main Layout', '_themename'),
//				'subtitle' => __('Choose content type (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'default_layout',
//				'options'  => array(
//					'default_layout' => 'Default',
//					'custom_layout'  => 'Custom Layout',
//				),
//				'type'     => 'select',
//			),
//			array(
//				'id'         => 'media_queres',
//				'type'       => 'repeater',
//				'title'      => esc_html__('Media Query', '_themename'),
//				'dependency' => array('main_layout', '==', 'custom_layout'),
//				'fields'     => array(
//					array(
//						'id'      => 'media_query_name',
//						'type'    => 'text',
//						'default' => '640',
//						'title'   => esc_html__('Label', '_themename'),
//					),
//					array(
//						'id'      => 'media_query_type',
//						'title'   => esc_html__('Select Media Query', '_themename'),
//						'type'    => 'select',
//						'default' => 'min-width',
//						'options' => array(
//							'min-width' => esc_html__('Min Width', '_themename'),
//							'max-width' => esc_html__('Max Width', '_themename'),
//						),
//					),
//
//					array(
//						'id'       => 'media_query_width',
//						'title'    => esc_html__('Width', '_themename'),
//						'type'     => 'text',
//						'default'  => '640',
//						'validate' => array(
//							'numeric'
//						),
//					),
//					array(
//						'id'      => 'media_query_units',
//						'title'   => esc_html__('Select Unit', '_themename'),
//						'type'    => 'select',
//						'default' => 'px',
//						'options' => array(
//							'%'   => esc_html__('%', '_themename'),
//							'px'  => esc_html__('px', '_themename'),
//							'em'  => esc_html__('em', '_themename'),
//							'rem' => esc_html__('rem', '_themename'),
//						),
//					),
//					array(
//						'id'       => 'media_query_container_width',
//						'title'    => esc_html__('Container Width', '_themename'),
//						'type'     => 'text',
//						'default'  => '640',
//						'validate' => array(
//							'numeric'
//						),
//					),
//					array(
//						'id'       => 'media_query_el_container_width',
//						'title'    => esc_html__('Elementor Container Width', '_themename'),
//						'type'     => 'text',
//						'default'  => '640',
//						'validate' => array(
//							'numeric'
//						),
//					),
//					array(
//						'id'      => 'media_query_container_units',
//						'title'   => esc_html__('Container Unit', '_themename'),
//						'type'    => 'select',
//						'default' => 'px',
//						'options' => array(
//							'%'   => esc_html__('%', '_themename'),
//							'px'  => esc_html__('px', '_themename'),
//							'em'  => esc_html__('em', '_themename'),
//							'rem' => esc_html__('rem', '_themename'),
//						),
//					),
//				)
//			)
//		)
//	));
//
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Preloader', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_preloader_show',
//				'title'    => esc_html__('Show/Hide Preloader', '_themename'),
//				'subtitle' => __('Enable this option to see preloader (or) Leave it to apply theme default.', '_themename'),
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'  => 'show',
//				'type'     => 'button_set',
//			),
//			array(
//				'id'         => 'preloader_layout',
//				'title'      => __('Preloader Style', '_themename'),
//				'subtitle'   => __('Choose a preloader style (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'pre_version1',
//				'options'    => array(
//					'pre_version1' => 'Style 1',
//					'pre_version2' => 'Style 2',
//					'pre_version3' => 'Style 3',
//					'pre_version4' => 'Style 4',
//				),
//				'type'       => 'select',
//				'dependency' => array('is_preloader_show', '==', 'show')
//			),
//			array(
//				'id'         => 'preloader_big_loading',
//				'title'      => esc_html__('Show/Hide Text', '_themename'),
//				'subtitle'   => __('Enable this option to see big loading text (or) Leave it to apply theme default.', '_themename'),
//				'options'    => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'    => 'show',
//				'type'       => 'button_set',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_text',
//				'title'      => esc_html__('Text', '_themename'),
//				'subtitle'   => esc_html__('Enter preloader big text (or) Leave it to aply theme default.', '_themename'),
//				'default'    => CONSTANT_THEME,
//				'type'       => 'text',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_big_loading', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_big_color',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose big title color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_big_loading', '==', 'show'),
//					array('preloader_text', '!=', ''),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_small_loading',
//				'title'      => esc_html__('Show/Hide Loading', '_themename'),
//				'subtitle'   => __('Enable this option to see small loading text (or) Leave it to apply theme default.', '_themename'),
//				'options'    => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'    => 'show',
//				'type'       => 'button_set',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_small_text',
//				'title'      => esc_html__('Loading', '_themename'),
//				'subtitle'   => esc_html__('Enter preloader small loading text (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'Loading',
//				'type'       => 'text',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_small_loading', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_small_color',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose small loading color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_small_loading', '==', 'show'),
//					array('preloader_small_text', '!=', ''),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//
//			array(
//				'id'         => 'preloader_spinner',
//				'title'      => esc_html__('Show/Hide Spinner', '_themename'),
//				'subtitle'   => __('Enable this option to see spinner (or) Leave it to apply theme default.', '_themename'),
//				'options'    => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'    => 'show',
//				'type'       => 'button_set',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//
//			array(
//				'id'         => 'preloader_spinner_color',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose spinner color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_spinner', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_spinner_color2',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose spinner color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'desc'       => __('Set rgba color.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version2'),
//				]
//			),
//			array(
//				'id'         => 'preloader_circle_color',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose circle color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'desc'       => __('Set rgba color.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version3'),
//				]
//			),
//			array(
//				'id'         => 'preloader_spinner_color4',
//				'title'      => __('Color', '_themename'),
//				'subtitle'   => __('Choose spinner color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '==', 'pre_version4'),
//				]
//			),
//			array(
//				'id'         => 'preloader_bg_color',
//				'title'      => __('Background Color', '_themename'),
//				'subtitle'   => __('Choose background color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '!=', 'pre_version1'),
//				]
//			),
//			array(
//				'id'         => 'preloader_bg_color_before',
//				'title'      => __('Background Color', '_themename'),
//				'subtitle'   => __('Choose background secondary color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_preloader_show', '==', 'show'),
//					array('preloader_layout', '!=', 'pre_version1'),
//				]
//			),
//		)
//	));
//
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('BackToTop', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_gototop_show',
//				'title'    => esc_html__('Show/Hide Go To Top Button', '_themename'),
//				'subtitle' => __('Enable this option to see go to top button (or) Leave it to apply theme default.', '_themename'),
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'  => 'show',
//				'type'     => 'button_set',
//			),
//
//			array(
//				'id'         => 'gototop_icon_type',
//				'title'      => esc_html__('Icon Type', '_themename'),
//				'subtitle'   => __('Choose icon type (or) Leave it to apply theme default.', '_themename'),
//				'default'    => 'custom',
//				'options'    => array(
//					'icon'   => 'Icon',
//					'custom' => 'Custom'
//				),
//				'type'       => 'button_set',
//				'dependency' => array('is_gototop_show', '==', 'show')
//			),
//			array(
//				'id'         => 'gototop_icon',
//				'title'      => esc_html__('Icon', '_themename'),
//				'subtitle'   => esc_html__('Enter go to top button icon (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'fa fa-chevron-up',
//				'type'       => 'icon',
//				'dependency' => array(
//					array('is_gototop_show', '==', 'show'),
//					array('gototop_icon_type', '==', 'icon'),
//				),
//			),
//			array(
//				'id'         => 'gototop_icon_custom',
//				'title'      => esc_html__('Icon', '_themename'),
//				'subtitle'   => esc_html__('Enter go to top button icon (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'fa fa-chevron-up',
//				'type'       => 'text',
//				'class'      => 'gototopicon',
//				'dependency' => array(
//					array('is_gototop_show', '==', 'show'),
//					array('gototop_icon_type', '==', 'custom'),
//				),
//			),
//			array(
//				'id'         => 'gototop_icon_color',
//				'title'      => __('Icon Color', '_themename'),
//				'subtitle'   => __('Choose icon color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_gototop_show', '==', 'show'),
//				]
//			),
//			array(
//				'id'         => 'gototop_icon_hover_color',
//				'title'      => __('Icon Hover Color', '_themename'),
//				'subtitle'   => __('Choose icon hover color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_gototop_show', '==', 'show'),
//				]
//			),
//			array(
//				'id'         => 'gototop_bg_color',
//				'title'      => __('Background Color', '_themename'),
//				'subtitle'   => __('Choose background color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_gototop_show', '==', 'show'),
//				]
//			),
//			array(
//				'id'         => 'gototop_bg_hover_color',
//				'title'      => __('Background Hover Color', '_themename'),
//				'subtitle'   => __('Choose background hover color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_gototop_show', '==', 'show'),
//				]
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Cursor', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'is_cursor_show',
//				'title'    => esc_html__('Show/Hide Cursor', '_themename'),
//				'subtitle' => __('Enable this option to see cursor (or) Leave it to apply theme default.', '_themename'),
//				'options'  => array(
//					'show' => 'Show',
//					'hide' => 'Hide',
//				),
//				'default'  => 'show',
//				'type'     => 'button_set',
//			),
//			array(
//				'id'         => 'cursor_style',
//				'title'      => __('Cursor Style', '_themename'),
//				'subtitle'   => __('Choose a cursor style (or) Leave it to aply theme default.', '_themename'),
//				'default'    => 'cursor_style_one',
//				'options'    => array(
//					'cursor_default'   => 'Default',
//					'cursor_style_one' => 'Style One',
//					'cursor_style_two' => 'Style Two',
//				),
//				'type'       => 'select',
//				'dependency' => array('is_cursor_show', '==', 'show')
//			),
//			array(
//				'id'         => 'cursor_dot_color',
//				'title'      => __('Dot Color', '_themename'),
//				'subtitle'   => __('Choose dot color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_cursor_show', '==', 'show'),
//					array('cursor_style', '!=', 'cursor_default'),
//				]
//			),
//			array(
//				'id'         => 'cursor_border_color',
//				'title'      => __('Border Color', '_themename'),
//				'subtitle'   => __('Choose border color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_cursor_show', '==', 'show'),
//					array('cursor_style', '!=', 'cursor_default'),
//				]
//			),
//			array(
//				'id'         => 'cursor_hover_color',
//				'title'      => __('Hover Color', '_themename'),
//				'subtitle'   => __('Choose hover color (or) Leave it empty to aply theme defauls.', '_themename'),
//				'default'    => "",
//				'type'       => 'color',
//				'dependency' => [
//					array('is_cursor_show', '==', 'show'),
//					array('cursor_style', '!=', 'cursor_default'),
//				]
//			),
//		)
//
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Scripts', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'enable_font4',
//				'title'    => esc_html__('Enable fontawesome 4', '_themename'),
//				'subtitle' => __('Enable fontawesome 4 (or) Leave it to apply theme default.', '_themename'),
//				'default'  => true,
//				'text_on'  => 'Enable',
//				'text_off' => 'Disable',
//				'type'     => 'switcher',
//			),
//			array(
//				'id'       => 'enable_font6',
//				'title'    => esc_html__('Enable fontawesome 6', '_themename'),
//				'subtitle' => __('Enable fontawesome 6 (or) Leave it to apply theme default.', '_themename'),
//				'default'  => true,
//				'text_on'  => 'Enable',
//				'text_off' => 'Disable',
//				'type'     => 'switcher',
//			),
//			array(
//				'id'       => 'enable_fon_shims',
//				'title'    => esc_html__('Enable fontawesome shims', '_themename'),
//				'subtitle' => __('Enable fontawesome shims (or) Leave it to apply theme default.', '_themename'),
//				'default'  => false,
//				'text_on'  => 'Enable',
//				'text_off' => 'Disable',
//				'type'     => 'switcher',
//			),
//		)
//	));
//
//	CSF::createSection($prefix, array(
//		'parent' => 'general',
//		'title'  => esc_html__('Featured Image', '_themename'),
//		'fields' => array(
//			array(
//				'id'       => 'featured_type',
//				'title'    => __('Select Type', '_themename'),
//				'subtitle' => __('Select image size type (or) leave it empty to aply theme default', '_themename'),
//				'default'  => 'custom',
//				'options'  => array(
//					'default' => 'Default',
//					'custom'  => 'Custom',
//				),
//				'type'     => 'select',
//			),
//			array(
//				'id'          => 'custom_featured',
//				'title'       => __('Image Size', '_themename'),
//				'subtitle'    => __('Select image size (or) leave it empty to aply theme default', '_themename'),
//				'placeholder' => __('Select a size', '_themename'),
//				'default'     => 'full',
//				'options'     => $sizes,
//				'type'        => 'select',
//				'dependency'  => array('featured_type', '==', 'custom')
//			),
//		)
//	));
//}
