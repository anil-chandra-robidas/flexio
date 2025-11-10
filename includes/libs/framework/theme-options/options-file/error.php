<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

//$options = _themename_get_all_pages();

$prefix = 'saasiva_framework';

CSF::createSection($prefix, array(
	'title'  => esc_html__('404 Page', '_themename'),
	'icon'   => 'fa fa-exclamation',
	'fields' => array(

		// Page Type
		array(
			'id' => 'error_page_type',
			'type' => 'button_set',
			'title' => esc_html__( 'Page Type', '_themename' ),
			'desc' => esc_html__( 'Select the type of page to display for 404 errors.', '_themename' ),
			'options' => array(
				'default' => esc_html__( 'Default', '_themename' ),
				'builder'  => esc_html__( 'Builder', '_themename' ),
			),
			'default' => 'default',
		),

		// Select the 404 page
		array(
			'id'      => 'error_page',
			'type'    => 'select',
			'title'   => esc_html__( '404 Page', '_themename' ),
			'desc'    => esc_html__( 'Select a page to use as the 404 page.', '_themename' ),
			'options' => _themename_get_all_pages(),
			'default' => '',
			'dependency' => array( 'error_page_type', '==', 'builder' ),

		),

		array(
			'id'        => 'error_image',
			'type'      => 'media',
			'title'     => esc_html__('Image', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'type'    => 'text',
			'title'   => esc_html__('Error Title', '_themename'),
			'id'      => 'error_title',
			'default' => esc_html__('404 Error', '_themename'),
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'type'    => 'textarea',
			'title'   => esc_html__('Description', '_themename'),
			'id'      => 'error_description',
			'default' => esc_html__('The page you’re looking for isn’t here. It may have moved or never existed. No worries - head home or explore the site!', '_themename'),
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'type'    => 'subheading',
			'content' => esc_html__(' Style', '_themename'),
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'id'                    => 'error_bg_image',
			'type'                  => 'background',
			'title'                 => esc_html__('Header Background', '_themename'),
			'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
			'output'                => '.error_page',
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
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'id'     => 'error-text',
			'type'   => 'color',
			'title'  => esc_html__('Error Text Color', '_themename'),
			'output' => '.error_page .error-page-content .error-text',
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'id'     => 'error-heading',
			'type'   => 'color',
			'title'  => esc_html__('Heading Color', '_themename'),
			'output' => '.error_page .error-page-content .error-title',
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

		array(
			'id'     => 'error-content',
			'type'   => 'color',
			'title'  => esc_html__('Content Color', '_themename'),
			'output' => '.error_page .error-page-content p',
			'dependency' => array( 'error_page_type', '==', 'default' ),
		),

	)
));