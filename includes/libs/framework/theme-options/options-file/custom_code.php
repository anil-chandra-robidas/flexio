<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}


$prefix = 'saasiva_framework';
// Create a section

CSF::createSection($prefix, array(
	'id'     => 'custom_code',
	'title'  => esc_html__('Custom Code', '_themename'),
	'icon'   => 'fa fa-code',
	'fields' => array(
		array(
			'id'       => 'custom_css',
			'type'     => 'code_editor',
			'title'    => __('Desktop', '_themename'),
			'subtitle' => __('Paste or write your CSS code here to create a style file. (or) Leave it empty to aply theme defauls.','_themename'),
			'settings' => array(
				'theme' => 'mbo',
				'mode'  => 'css',
			),
			'default'  => ""
		),
		array(
			'id'       => 'custom_css_min_width',
			'title'    => esc_html__('Min Width', '_themename'),
			'subtitle' => __('Enter minimum width of dsktop device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '1141px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_css_landscape',
			'type'     => 'code_editor',
			'title'    => __('Ipad Landscape', '_themename'),
			'subtitle' => __('Paste or write your CSS code here to create a style file. (or) Leave it empty to aply theme defauls.',
				'_themename'),
			'settings' => array(
				'theme' => 'mbo',
				'mode'  => 'css',
			),
			'default'  => ""
		),
		array(
			'id'       => 'custom_css_landscape_min_width',
			'title'    => esc_html__('Min Width', '_themename'),
			'subtitle' => __('Enter minimum width of landscape device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '1019px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_css_landscape_max_width',
			'title'    => esc_html__('Max Width', '_themename'),
			'subtitle' => __('Enter maximum width of landscape device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '1140px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_css_ipad_portrait',
			'type'     => 'code_editor',
			'title'    => __('Ipad Portrait', '_themename'),
			'subtitle' => __('Paste or write your CSS code here to create a style file. (or) Leave it empty to aply theme defauls.',
				'_themename'),
			'settings' => array(
				'theme' => 'mbo',
				'mode'  => 'css',
			),
			'default'  => ""
		),
		array(
			'id'       => 'custom_css_ipad_portrait_min_width',
			'title'    => esc_html__('Min Width', '_themename'),
			'subtitle' => __('Enter minimum width of portrait device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '768px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_css_ipad_portrait_max_width',
			'title'    => esc_html__('Max Width', '_themename'),
			'subtitle' => __('Enter maximum width of portrait device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '1018px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_css_phone',
			'type'     => 'code_editor',
			'title'    => __('PHONES', '_themename'),
			'subtitle' => __('Paste or write your CSS code here to create a style file. (or) Leave it empty to aply theme defauls.',
				'_themename'),
			'settings' => array(
				'theme' => 'mbo',
				'mode'  => 'css',
			),
			'default'  => ""
		),
		array(
			'id'       => 'custom_css_phone_max_width',
			'title'    => esc_html__('Max Width', '_themename'),
			'subtitle' => __('Enter maximum width of phone device (or) Leave it to apply theme default.', '_themename'),
			'default'  => '767px',
			'type'     => 'text',
		),
		array(
			'id'       => 'custom_js',
			'type'     => 'code_editor',
			'title'    => __('JS Code', '_themename'),
			'subtitle' => __('Paste or write your JS code here to create a js file. (or) Leave it empty to aply theme defauls.', '_themename'),
			'settings' => array(
				'theme' => 'monokai',
				'mode'  => 'javascript',
			),
			'compiler' => true,
			'validate' => array(
				'js'
			),
			'default'  => ""
		),
		array(
			'id'       => 'h_custom_js',
			'type'     => 'code_editor',
			'title'    => __('Header JS Code', '_themename'),
			'subtitle' => __('Paste or write your JS code here for header. (or) Leave it empty to aply theme defauls.', '_themename'),
			'settings' => array(
				'theme' => 'monokai',
				'mode'  => 'javascript',
			),
			'default'  => ""
		),

		array(
			'id'       => 'f_custom_js',
			'type'     => 'code_editor',
			'title'    => __('Footer JS Code', '_themename'),
			'subtitle' => __('Paste or write your JS code here for footer. (or) Leave it empty to aply theme defauls.', '_themename'),
			'settings' => array(
				'theme' => 'monokai',
				'mode'  => 'javascript',
			),
			'default'  => ""
		),
	)
));

