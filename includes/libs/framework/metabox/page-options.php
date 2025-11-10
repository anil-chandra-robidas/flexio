<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
if (class_exists('CSF')) {
	$metakey = '_saasiva_page_options';
	$prefix = '_rat_';

	CSF::createMetabox($metakey, array(
		'title'              => __('Meta Settings', '_themename'),
		'post_type'          => ['page'],
		'data_type'          => 'serialize',
		'context'            => 'advanced',
		'priority'           => 'high',
		'theme'              => 'dark',
	));

	// Header Menu
	CSF::createSection($metakey, array(
		'title'  => esc_html__('Header', '_themename'),
		'icon'   => 'fa fa-home',
		'fields' => array(

			array(
				'id'       => $prefix.'header_type',
				'type'     => 'switcher',
				'title'    => __('Header Style', '_themename'),
				'text_on'  => __('Yes', '_themename'),
				'text_off' => __('No', '_themename'),
				'default'  => false
			),

			array(
				'id'       => $prefix.'is_show_header',
				'title'    => esc_html__('Show/Hide Header', '_themename'),
				'desc' => esc_html__('Show this option to display the header.', '_themename'),
				'type'     => 'switcher',
			),

			array(
				'id'         => $prefix.'header_layout',
				'type'       => 'select',
				'title'      => esc_html__('Header Style', '_themename'),
				'desc'       => esc_html__('Select header style', '_themename'),
				'options'    => array(
					'default' => __('Header Default', '_themename'),
					'canvas'  => __('Header Canvas', '_themename')
				),
				'dependency' => array($prefix.'header_type', '==', 'true'),
			),

			array(
				'id'         => $prefix.'transparent_menu',
				'type'       => 'switcher',
				'title'      => esc_html__('Transparent Menu', '_themename'),
				'default'    => true,
				'dependency' => array($prefix.'header_type|header_layout', '==', 'true|default'),
			),

			array(
				'id'         => 'header_color',
				'type'       => 'button_set',
				'title'      => __('Transparent Header Color', '_themename'),
				'options'    => array(
					'header_dark'  => __('Dark (For light background)', '_themename'),
					'header_light' => __('Light (For dark Background)', '_themename'),
				),
				'default'    => 'header_dark',
				'dependency' => array('header_type|transparent_menu', '==', 'true|true'),
			),

			array(
				'id'         => $prefix.'main_logo',
				'type'       => 'media',
				'title'      => esc_html__('Logo Upload', '_themename'),
				'add_title'  => esc_html__('Upload', '_themename'),
				'desc'       => esc_html__('Upload logo for Header', '_themename'),
				'dependency' => array($prefix.'header_type', '==', 'true'),
			),

			array(
				'id'         => $prefix.'retina_logo',
				'type'       => 'media',
				'title'      => esc_html__('Retina Logo Upload @2x', '_themename'),
				'add_title'  => esc_html__('Upload', '_themename'),
				'desc'       => esc_html__('Upload your Retina Logo. This should be your Logo in double size (If your logo is 100 x 20px, it should be 200 x 40px)',
					'_themename'),
				'dependency' => array($prefix.'header_type', '==', 'true'),
			),

			array(
				'id'         => $prefix.'sticky_logo',
				'type'       => 'media',
				'title'      => esc_html__('Sticky Logo', '_themename'),
				'desc'       => esc_html__('Upload logo for Header Sticky and Inner Page.', '_themename'),
				'add_title'  => esc_html__('Upload', '_themename'),
				'dependency' => array($prefix.'header_type', '==', 'true'),
			),

			array(
				'id'         => $prefix.'retina_logo_sticky',
				'type'       => 'media',
				'title'      => esc_html__('Sticky Retina Logo @2x', '_themename'),
				'desc'       => esc_html__('Upload Retina logo for Header Sticky.', '_themename'),
				'add_title'  => esc_html__('Upload', '_themename'),
				'dependency' => array($prefix.'header_type', '==', 'true'),
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Header Menu Style', '_themename'),
			),


			array(
				'id'     => 'meta_menu_color',
				'type'   => 'color',
				'title'  => esc_html__('Menu Text Color', '_themename'),
				'desc'   => esc_html__('You can change menu text color.', '_themename'),
				'output' => array(
					'color' => '.site-header:not(.showed) .site-main-menu > li > a, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li > a, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li.menu-item-has-children > a:after'
				),
				// 'output_important' => true
			),
			array(
				'id'        => 'meta_menu_color_hover',
				'type'      => 'color',
				'title'     => esc_html__('Menu Text Hover Color', '_themename'),
				'desc'      => esc_html__('You can change menu text hover color.', '_themename'),
				'add_title' => esc_html__('Upload', '_themename'),
				'output'    => array(
					'color' => '.site-header:not(.showed) .site-main-menu > li > a:hover, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li > a:hover, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li.menu-item-has-children > a:hover:after'
				),
			),
			array(
				'id'     => 'menu_color_dropdown',
				'type'   => 'color',
				'title'  => esc_html__('Menu Dropdown Color', '_themename'),
				'desc'   => esc_html__('You can change menu text color.', '_themename'),
				'output' => '.site-header .site-main-menu li .sub-menu li a, .menu-transperant .site-header .site-main-menu li .sub-menu li a, .site-header .site-main-menu li > a'
			),

			array(
				'id'     => 'menu_color_hover_dropdown',
				'type'   => 'color',
				'title'  => esc_html__('Menu Dropdown Hover Color', '_themename'),
				'desc'   => esc_html__('You can change menu text hover color.', '_themename'),
				'output' => array(
					'color' => '.site-header .site-main-menu li.menu-item-has-children .sub-menu li a:hover',
				)
			),

			// Bg Color
			array(
				'id'               => 'menu_bg_color',
				'type'             => 'color',
				'title'            => esc_html__('Menu Hover BG Color', '_themename'),
				'desc'             => esc_html__('You can change menu background color.', '_themename'),
				'output_important' => true,
				'output'           => [
					'background-color' => '.site-header .site-main-menu li.menu-item-has-children .sub-menu li a:hover',
				]
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Header Sticky Menu Style', '_themename'),
			),

			array(
				'id'               => 'sticky_menu_color',
				'type'             => 'color',
				'title'            => esc_html__('Menu Text Color', '_themename'),
				'desc'             => esc_html__('You can change menu text color.', '_themename'),
				'output_important' => true,
				'output'           => [
					'color' => '.site-header.showed .site-main-menu > li > a, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li > a, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li.menu-item-has-children > a:after'
				]
			),

			array(
				'id'               => 'sticky_menu_color_hover',
				'type'             => 'color',
				'output_important' => true,
				'title'            => esc_html__('Menu Text Hover Color', '_themename'),
				'desc'             => esc_html__('You can change menu text hover color.', '_themename'),
				'add_title'        => esc_html__('Upload', '_themename'),
				'output'           => [
					'color' => '.site-header.showed .site-main-menu > li > a:hover, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li > a:hover, .site-header.header_transparent.header_light:not(.showed) .site-main-menu > li.menu-item-has-children > a:hover:after, .site-header.showed .site-main-menu li.menu-item-has-children > a:hover:after'
				]
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Header Button Style', '_themename'),
			),

			// Nav Button On/Off
			array(
				'id'         => 'nav_button',
				'type'       => 'switcher',
				'title'      => esc_html__('Nav Button', '_themename'),
				'default'    => true,
				'dependency' => array('header_type', '==', 'true'),
			),

			// Button Style
			array(
				'id'         => 'button_color',
				'type'       => 'color',
				'title'      => esc_html__('Color', '_themename'),
				'des'        => esc_html__('Choose button color', '_themename'),
				'output'     => array(
					'color' => '.site-header:not(.showed)  .nav-right .nav-btn:hover, .site-header.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'button_bg_color',
				'type'       => 'color',
				'title'      => esc_html__('BG Color', '_themename'),
				'des'        => esc_html__('Choose button background color', '_themename'),
				'output'     => array(
					'background' => '.site-header:not(.showed) .nav-right .nav-btn:hover, .site-header.header_transparent.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn, .site-header.header_light:not(.showed) .nav-right .nav-btn',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'button_border',
				'type'       => 'border',
				'title'      => __('Border', '_themename'),
				'output'     => array('border-color' => '.site-header:not(.showed) .nav-right .nav-btn:hover, .site-header.header_transparent.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn, .site-header.header_light:not(.showed) .nav-right .nav-btn'),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'     => 'meta-btn-border-radius',
				'type'   => 'number',
				'title'  => __('Border Radius', '_themename'),
				'unit'   => 'px',
				'output' => [
					'border-radius' => '.site-header .nav-right .nav-btn, .site-header.header_light .nav-right .nav-btn',
				],
			),

			array(
				'id'         => 'button_hover_color',
				'type'       => 'color',
				'title'      => esc_html__('Color', '_themename'),
				'des'        => esc_html__('Choose button color', '_themename'),
				'output'     => array(
					'color' => '.site-header:not(.showed) .nav-right .nav-btn:hover, .site-header.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'button_hover_bg_color',
				'type'       => 'color',
				'title'      => esc_html__('Hover BG Color', '_themename'),
				'des'        => esc_html__('Choose button background color', '_themename'),
				'output'     => array(
					'background-color' => '.site-header:not(.showed) .nav-right .nav-btn:hover, .site-header.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'button_button_hover',
				'type'       => 'border',
				'title'      => __('Hover Border', '_themename'),
				'output'     => array('border-color' => '.site-header:not(.showed) .nav-right .nav-btn:hover, .site-header.header_light:not(.showed):not(.mobile-header) .nav-right .nav-btn:hover'),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__('Header Sticky Button Style', '_themename'),
			),

			array(
				'id'         => 'sticky_button_color',
				'type'       => 'color',
				'title'      => esc_html__('Color', '_themename'),
				'des'        => esc_html__('Choose button color', '_themename'),
				'output'     => array(
					'color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed:not(.mobile-header) .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'sticky_button_bg_color',
				'type'       => 'color',
				'title'      => esc_html__('BG Color', '_themename'),
				'des'        => esc_html__('Choose button background color', '_themename'),
				'output'     => array(
					'background-color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed:not(.mobile-header) .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'sticky__border',
				'type'       => 'color',
				'title'      => __('Border Color', '_themename'),
				'output'     => array('border-color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed:not(.mobile-header) .nav-right .nav-btn:hover'),
				'des'        => esc_html__('Choose button border color', '_themename'),
				'dependency' => array('header_type', '==', 'true'),
			),


			array(
				'id'         => 'sticky_button_hover_color',
				'type'       => 'color',
				'title'      => esc_html__('Hover Color', '_themename'),
				'des'        => esc_html__('Choose button color', '_themename'),
				'output'     => array(
					'color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'sticky_button_hover_bg_color',
				'type'       => 'color',
				'title'      => esc_html__('Hover BG Color', '_themename'),
				'des'        => esc_html__('Choose button background color', '_themename'),
				'output'     => array(
					'background-color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed .nav-right .nav-btn:hover',
				),
				'dependency' => array('header_type', '==', 'true'),
			),

			array(
				'id'         => 'sticky__hover_border',
				'type'       => 'color',
				'title'      => __('Hover Border Color', '_themename'),
				'output'     => array('border-color' => '.site-header.showed .nav-right .nav-btn:hover, .site-header.header_light.showed .nav-right .nav-btn:hover'),
				'des'        => esc_html__('Choose button border color', '_themename'),
				'dependency' => array('header_type', '==', 'true'),
			),

			// Burger Menu Style
			array(
				'type'    => 'subheading',
				'content' => esc_html__('Burger Menu Style', '_themename'),
			),

			array(
				'id'         => 'burger_color',
				'type'       => 'color',
				'title'      => esc_html__('Color', '_themename'),
				'des'        => esc_html__('Choose burger menu color', '_themename'),
				'output'     => array(
					'background' => '.site-header .bc-hamburger .bar',
				),
				'dependency' => array('header_type', '==', 'true'),
			),


		)
	));

	// Page Header
	CSF::createSection($metakey, array(
		'title'  => 'Page Header',
		'icon'   => 'fa fa-picture-o',
		'fields' => array(

			array(
				'id'      => $prefix.'page_header',
				'type'    => 'button_set',
				'title'   => esc_html__('Page Header Option', '_themename'),
				'options' => array(
					''         => esc_html__('Default', '_themename'),
					'enabled'  => esc_html__('Enabled', '_themename'),
					'disabled' => esc_html__('Disabled', '_themename'),
				),
				'default' => ''
			),


			array(
				'id'               => $prefix.'header_image',
				'type'             => 'background',
				'title'            => esc_html__('Header Image', '_themename'),
				'desc'             => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
				'dependency'       => array($prefix.'page_header', '==', 'enabled'),
				'output'           => '.page-header',
				'output_important' => true,
			),

			// Page Title (Type Button Set)
			array(
				'id'         => $prefix.'page_header_title_type',
				'type'       => 'button_set',
				'title'      => esc_html__('Page Title Type', '_themename'),
				'default'    => 'default',
				'options'    => array(
					'default' => esc_html__('Default', '_themename'),
					'custom'  => esc_html__('Custom', '_themename'),
				),
				'desc'       => esc_html__('Select the type of title to display in the page header.', '_themename'),
				'dependency' => array($prefix.'page_header', '==', 'enabled'),
			),

			array(
				'id'         => $prefix.'custom_page_title',
				'type'       => 'text',
				'title'      => esc_html__('Custom Title', '_themename'),
				'desc'       => esc_html__('Set custom title for the page header. Default: The post title.', '_themename'),
				'dependency' => array($prefix.'page_header_title_type', '==', 'custom'),
			),
			array(
				'id'         => 'custom_title_typography',
				'type'       => 'typography',
				'title'      => esc_html__('Title Typography', '_themename'),
				'output'     => '.page-banner .page-title',
				'dependency' => array($prefix.'page_header', '==', 'enabled'),
			),

			array(
				'id'         => 'custom_title_color',
				'type'       => 'color',
				'title'      => esc_html__('Title Color', '_themename'),
				'output'     => '.page-banner .page-title',
				'dependency' => array($prefix.'page_header', '==', 'enabled'),
			),

			array(
				'id'         => $prefix.'breadcrumbs',
				'type'       => 'switcher',
				'title'      => esc_html__('Header Breadcrumbs', '_themename'),
				'desc'       => esc_html__('Display breadcrumbs on the page header', '_themename'),
				'dependency' => array($prefix.'page_header', '==', 'enabled'),
				'default'    => true,
			),

		),
	));

	// Page Layouts
	CSF::createSection($metakey, array(
		'title'  => esc_html__('Layouts', '_themename'),
		'icon'   => 'fa fa-columns',
		'fields' => array(

			array(
				'id'      => $prefix.'page_sidebar_layout',
				'type'    => 'image_select',
				'title'   => esc_html__('Layout', '_themename'),
				'radio'   => true,
				'options' => array(
					''           => CONSTANT_IMAGES.'/layout/inherit.png',
					'left'       => CONSTANT_IMAGES.'/layout/left-sidebar.png',
					'no-sidebar' => CONSTANT_IMAGES.'/layout/no-sidebar.png',
					'right'      => CONSTANT_IMAGES.'/layout/right-sidebar.png',
				),
				'default' => '',
			),


			array(
				'id'         => $prefix.'page_sidebar_def_width',
				'type'       => 'button_set',
				'title'      => esc_html__('Sidebar Width', '_themename'),
				'options'    => array(
					'9' => '25%',
					'8' => '33%',
				),
				'default'    => '8',
				'dependency' => array('page_sidebar_layout|page_sidebar_layout', '!=', 'no-sidebar|default'),
			),

			array(
				'id'         => $prefix.'page_sidebar_gap',
				'type'       => 'select',
				'title'      => esc_html__('Sidebar Side Gap', '_themename'),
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
				'dependency' => array('page_sidebar_layout|page_sidebar_layout', '!=', 'no-sidebar|default'),
			),

			array(
				'id'         => $prefix.'page_sidebar_custom_gap',
				'type'       => 'text',
				'title'      => esc_html__('Custom Sidebar Gap', '_themename'),
				'default'    => '15px',
				'dependency' => array('page_sidebar_gap', '==', 'custom'),
				'output'     => array(
					'margin-left'  => '.page .sidebar',
					'margin-right' => '.page .sidebar'
				),
				'desc'       => esc_html__('Set custom sidebar gap in px or %', '_themename'),
				'related'    => array('page_sidebar_gap', '==', 'custom'),
			),

			// Container Type
			array(
				'id'      => $prefix.'page_container_type',
				'type'    => 'button_set',
				'title'   => esc_html__('Container Type', '_themename'),
				'options' => array(
					'default'         => esc_html__('Default', '_themename'),
					'container'       => esc_html__('Container', '_themename'),
					'container-fluid' => esc_html__('Container Fluid', '_themename'),
				),
				'default' => 'default',
			),

			// Custom Container Width
			array(
				'id'         => 'page_container_custom_width',
				'type'       => 'text',
				'title'      => esc_html__('Custom Container Width', '_themename'),
				'default'    => '1320px',
				'dependency' => array('page_container_type', '==', 'custom'),
				'desc'       => esc_html__('Set custom container width in px or %', '_themename'),
				'output'     => array(
					'max-width' => '.page .container'
				),
			),

		)

//		'fields' => array(
//			array(
//				'id'       => $prefix.'page_layouts',
//				'title'    => esc_html__('Page Layout', '_themename'),
//				'subtitle' => esc_html__('Choose page layout (It\'s working on default template or Default) (or) Leave it to aply theme default.',
//					'_themename'),
//				'default'  => 'default',
//				'options'  => array(
//					'default'       => 'Default',
//					'full_width'    => 'Full Width',
//					'left_sidebar'  => 'Left Sidebar',
//					'right_sidebar' => 'Right Sidebar',
//				),
//				'type'     => 'button_set',
//			),
//			array(
//				'id'       => $prefix.'page_main_container',
//				'title'    => __('Container', '_themename'),
//				'subtitle' => __('Choose a container class (or) Leave it to aply theme default.', '_themename'),
//				'default'  => 'container',
//				'options'  => array(
//					'container'       => 'Container',
//					'container-fluid' => 'Container Fliud',
//				),
//				'type'     => 'select',
//			),
//			array(
//				'id'       => $prefix.'page_main_col',
//				'title'    => __('Main Column', '_themename'),
//				'subtitle' => __('Choose a sidebar column number (or) Leave it to aply theme default.', '_themename'),
//				'default'  => '8',
//				'options'  => array(
//					'1'  => '1',
//					'2'  => '2',
//					'3'  => '3',
//					'4'  => '4',
//					'5'  => '5',
//					'6'  => '6',
//					'7'  => '7',
//					'8'  => '8',
//					'9'  => '9',
//					'10' => '10',
//					'11' => '11',
//					'12' => '12',
//				),
//				'type'     => 'select',
//			),
//			array(
//				'id'         => $prefix.'page_sidebar',
//				'title'      => esc_html__('Sidebar', '_themename'),
//				'subtitle'   => esc_html__('Choose sidebar (or) Leave it to aply theme default.', '_themename'),
//				'default'    => '',
//				'options'    => 'sidebars',
//				'type'       => 'select',
//				'dependency' => array($prefix.'page_layouts', 'any', 'left_sidebar,right_sidebar'),
//			),
//			array(
//				'id'         => $prefix.'page_sidebar_col',
//				'title'      => __('Sidebar Column', '_themename'),
//				'subtitle'   => __('Choose a sidebar column number (or) Leave it to aply theme default.', '_themename'),
//				'default'    => '4',
//				'options'    => array(
//					'1'  => '1',
//					'2'  => '2',
//					'3'  => '3',
//					'4'  => '4',
//					'5'  => '5',
//					'6'  => '6',
//					'7'  => '7',
//					'8'  => '8',
//					'9'  => '9',
//					'10' => '10',
//					'11' => '11',
//					'12' => '12',
//				),
//				'type'       => 'select',
//				'dependency' => array($prefix.'page_layouts', 'any', 'left_sidebar,right_sidebar'),
//			),
//		)
	));

	// Footer
	CSF::createSection($metakey, array(
		'title'  => esc_html__('Footer', '_themename'),
		'icon'   => 'fa fa-support',
		'fields' => array(

			array(
				'id'      => $prefix. 'footer_color',
				'type'    => 'button_set',
				'title'   => __('Switch Footer Dark or Light', '_themename'),
				'options' => array(
					'footer_dark'  => __('Dark', '_themename'),
					'footer_light' => __('Light', '_themename'),
				),
				'default' => 'footer_dark',
			),

			array(
				'id'      => $prefix. 'footer_social',
				'type'    => 'switcher',
				'title'   => esc_html__('Footer Social Show/Hide', '_themename'),
				'default' => true,
			),

			array(
				'id'          => $prefix. 'footer_padding_top',
				'type'        => 'spacing',
				'title'       => __('Padding Top/Bottom', '_themename'),
				'output'      => '.site-footer .footer-wrapper',
				'output_mode' => 'padding', //
				'left'        => false,
				'right'       => false,
				'default'     => array(
					'unit' => 'px',
				),
			),

			array(
				'id'    => $prefix. 'copyright_text',
				'type'  => 'textarea',
				'title' => esc_html__('Copyright Text', '_themename'),
			),

			array(
				'type'    => $prefix. 'subheading',
				'content' => esc_html__(' Footer Style', '_themename'),
			),

			array(
				'id'          => $prefix. 'footer_bg_color',
				'type'        => 'color',
				'title'       => esc_html__('Footer Background Color', '_themename'),
				'output'      => '.site-footer',
				'output_mode' => 'background',
			),

			array(
				'id'     => $prefix. 'footer-widget',
				'type'   => 'color',
				'title'  => esc_html__('Widget Title Color', '_themename'),
				'output' => '.site-footer .widget-title',
			),

			array(
				'id'                    => $prefix. 'footer_bg_image',
				'type'                  => 'background',
				'title'                 => esc_html__('Header Background', '_themename'),
				'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
				'output'                => '.site-footer',
				'background_gradient'   => true,
				'background_origin'     => true,
				'background_clip'       => true,
				'background_blend_mode' => true,
				'default'               => array(
					'background-gradient-direction' => 'to right',
					'background-size'               => 'cover',
					'background-position'           => 'center center',
					'background-repeat'             => 'no-repeat',
				),
			),

			array(
				'id'     => $prefix. 'footer-link',
				'type'   => 'color',
				'title'  => esc_html__('Link Color', '_themename'),
				'output' => '.site-footer .widget ul li a',
			),
			array(
				'id'     => $prefix. 'footer-link-hover',
				'type'   => 'color',
				'title'  => esc_html__('Link Color Hover', '_themename'),
				'output' => array(
					'background' => '.site-footer .widget_nav_menu .menu li a:after',
					'color'      => '.site-footer .widget ul li a:hover',
				)
			),

			array(
				'type'    => 'subheading',
				'content' => esc_html__(' Social Link', '_themename'),
			),

			array(
				'id'     => $prefix. 'footer-social-link',
				'type'   => 'color',
				'title'  => esc_html__('Icon Color', '_themename'),
				'output' => '.site-footer .widget .footer-social-link li a',
			),
			array(
				'id'     => $prefix.'footer-social-link-border',
				'type'   => 'color',
				'title'  => esc_html__('Border Color', '_themename'),
				'output' => array(
					'border-color' => '.site-footer .widget .footer-social-link li a'
				)
			),
			array(
				'id'     => $prefix. 'footer-link-hover-bg',
				'type'   => 'color',
				'title'  => esc_html__('Hover Background Color', '_themename'),
				'output' => array(
					'background'   => '.site-footer .widget .footer-social-link li a:hover',
					'border-color' => '.site-footer .widget .footer-social-link li a:hover'
				)
			),
			array(
				'id'               => $prefix. 'footer-link-hover-icon',
				'type'             => 'color',
				'title'            => esc_html__('Hover Icon Color', '_themename'),
				'output'           => '.site-footer .widget .footer-social-link li a:hover',
				'output_important' => true
			),
		)
	));

}
