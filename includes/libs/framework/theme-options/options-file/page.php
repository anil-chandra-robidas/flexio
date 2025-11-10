<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

CSF::createSection($prefix, array(
	'title'  => esc_html__('Page', '_themename'),
	'icon'   => 'fa fa-file-text-o',
	'fields' => array(

		array(
			'id'      => 'page_sidebar_layout',
			'type'    => 'image_select',
			'title'   => esc_html__('Layout', '_themename'),
			'subtitle' => esc_html__('Manages the position of the sidebar for page.', '_themename'),
			'radio'   => true,
			'options' => array(
				'left'       => CONSTANT_IMAGES.'/layout/left-sidebar.png',
				'no-sidebar' => CONSTANT_IMAGES.'/layout/no-sidebar.png',
				'right'      => CONSTANT_IMAGES.'/layout/right-sidebar.png',
			),
			'default' => 'no-sidebar',
		),


		array(
			'id'       => 'page_sidebar_def_width',
			'type'     => 'button_set',
			'title'    => esc_html__('Sidebar Width', '_themename'),
			'options'  => array(
				'9' => '25%',
				'8' => '33%',
			),
			'default'  => '8',
			'dependency' => array('page_sidebar_layout', '!=', 'no-sidebar'),
		),

		array(
			'id'       => 'page_sidebar_gap',
			'type'     => 'select',
			'title'    => esc_html__('Sidebar Side Gap', '_themename'),
			'options'  => array(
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
				'custom' => esc_html__('Custom', '_themename'),
			),
			'default'  => '15',
			'dependency' => array('page_sidebar_layout', '!=', 'no-sidebar'),
		),

		array(
			'id'      => 'page_sidebar_custom_gap',
			'type'    => 'text',
			'title'   => esc_html__('Custom Sidebar Gap', '_themename'),
			'default' => '15px',
			'dependency' => array('page_sidebar_gap', '==', 'custom'),
			'output'  => array(
				'margin-left' => '.page .sidebar',
				'margin-right' => '.page .sidebar'
			),
			'desc'    => esc_html__('Set custom sidebar gap in px or %', '_themename'),
			'related' => array('page_sidebar_gap','==', 'custom'),
		),

		// Container Type
		array(
			'id'      => 'page_container_type',
			'type'    => 'button_set',
			'title'   => esc_html__('Container Type', '_themename'),
			'options' => array(
				'container' => esc_html__('Container', '_themename'),
				'container-fluid' => esc_html__('Container Fluid', '_themename'),
			),
			'default' => 'container',
		),

		// Custom Container Width
		array(
			'id'       => 'page_container_custom_width',
			'type'     => 'text',
			'title'    => esc_html__('Custom Container Width', '_themename'),
			'default'  => '1320px',
			'dependency' => array('page_container_type', '==', 'custom'),
			'desc'     => esc_html__('Set custom container width in px or %', '_themename'),
			'output'   => array(
				'max-width' => '.page .container'
			),
		),

	)
));
