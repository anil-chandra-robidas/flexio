<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (class_exists('CSF')) {
	$prefix = 'saasiva_framework';

	CSF::createSection($prefix, array(
		'id'    => 'footer',
		'title' => esc_html__('Footer', '_themename'),
		'icon'  => 'fa fa-fw fa-caret-square-o-down',
	));
	CSF::createSection($prefix, array(
		'parent' => 'footer',
		'title'  => esc_html__('Settings', '_themename'),
		'fields' => array(
			array(
				'id'       => 'is_show_footer',
				'title'    => esc_html__('Show/Hide Footer', '_themename'),
				'subtitle' => __('Enable this option to see footer (or) Leave it to apply theme default.', '_themename'),
				'options'  => array(
					'show' => 'Show',
					'hide' => 'Hide',
				),
				'default'  => 'show',
				'type'     => 'button_set',
			),

			// Switch Footer Dark Or Light Mode
			array(
				'id'      => 'footer_color',
				'type'    => 'button_set',
				'title'   => __('Switch Footer Dark or Light', '_themename'),
				'options' => array(
					'footer_dark'  => __('Dark', '_themename'),
					'footer_light' => __('Light', '_themename'),
				),
				'default' => 'footer_dark',
			),

			array(
				'id'         => 'is_show_copyright',
				'title'      => esc_html__('Show/Hide Copyright', '_themename'),
				'subtitle'   => __('Enable this option to see footer copyright text (or) Leave it to apply theme default.', '_themename'),
				'options'    => array(
					'show' => 'Show',
					'hide' => 'Hide',
				),
				'default'    => 'show',
				'type'       => 'button_set',
				'dependency' => array('is_show_footer', '==', 'show')
			),

			array(
				'id'    => 'footer_copyright',
				'type'  => 'wp_editor',
				'title' => esc_html__( 'Copyright Text', '_themename' ),
				'default' => '© [current_year] [site_title]  - [copyright] All rights reserved By [theme]',
				'tinymce'       => true,
				'quicktags'     => true,
				'height'        => '100px',
				'desc'          => esc_html__( 'You can use the following shortcodes: [current_year], [copyright], [site_title], [theme]', '_themename' ),
			),

//			array(
//				'id'            => 'footer_copyright',
//				'title'         => esc_html__('Copyright Text', '_themename'),
//				'subtitle'      => esc_html__('Enter footer copyright text (or) Leave it to aply theme default.', '_themename'),
//				'desc'          => '©[current_year] [copyright] All rights reserved [site_title] [theme] - [buy]',
//				'default'       => '©[current_year] [copyright] All rights reserved [site_title] [theme] - [buy]',
//				'tinymce'       => true,
//				'quicktags'     => true,
//				'media_buttons' => true,
//				'wpautop'       => true,
//				'height'        => '100px',
//				'type'          => 'wp_editor',
//				'dependency'    => array('is_show_copyright', '==', 'show')
//			),
		)
	));


	CSF::createSection($prefix, array(
		'parent' => 'footer',
		'title'  => esc_html__('Style', '_themename'),
		'fields' => array(
			array(
				'id'          => 'footer_bg_color',
				'type'        => 'color',
				'title'       => esc_html__('Footer Background Color', '_themename'),
				'output'      => '.site-footer',
				'output_mode' => 'background',
			),

			array(
				'id'     => 'footer-widget',
				'type'   => 'color',
				'title'  => esc_html__('Widget Title Color', '_themename'),
				'output' => '.site-footer .widget-title',
			),

			array(
				'id'                    => 'footer_bg_image',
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
				'id'     => 'footer-link',
				'type'   => 'color',
				'title'  => esc_html__('Link Color', '_themename'),
				'output' => '.site-footer .widget ul li a',
			),
			array(
				'id'     => 'footer-link-hover',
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
				'id'     => 'footer-social-link',
				'type'   => 'color',
				'title'  => esc_html__('Icon Color', '_themename'),
				'output' => '.site-footer .widget .footer-social-link li a',
			),
			array(
				'id'     => 'footer-social-link-border',
				'type'   => 'color',
				'title'  => esc_html__('Border Color', '_themename'),
				'output' => array(
					'border-color' => '.site-footer .widget .footer-social-link li a'
				)
			),
			array(
				'id'     => 'footer-link-hover-bg',
				'type'   => 'color',
				'title'  => esc_html__('Hover Background Color', '_themename'),
				'output' => array(
					'background'   => '.site-footer .widget .footer-social-link li a:hover',
					'border-color' => '.site-footer .widget .footer-social-link li a:hover'
				)
			),
			array(
				'id'               => 'footer-link-hover-icon',
				'type'             => 'color',
				'title'            => esc_html__('Hover Icon Color', '_themename'),
				'output'           => '.site-footer .widget .footer-social-link li a:hover',
				'output_important' => true
			),
		)
	));
}
