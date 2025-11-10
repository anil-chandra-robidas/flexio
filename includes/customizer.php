<?php

function _themename_customize_register($wp_customize)
{
	$wp_customize->get_setting('blogname')->transport          = 'postMessage';
	$wp_customize->get_setting('blogdescription')->transport   = 'postMessage';
	$wp_customize->get_setting('header_textcolor')->transport  = 'postMessage';

	$wp_customize->selective_refresh->add_partial('blogname', array(
		'selector' => '.site-title a',
		'render_callback' => '_themename_customize_partial_blogname',
	));

	$wp_customize->selective_refresh->add_partial('blogdescription', array(
		'selector' => '.site-description',
		'render_callback' => '_themename_customize_partial_blogdescription',
	));


	$wp_customize->add_section('_themename_header_options', array(
		'title'    => esc_html__('Header Settings', '_themename'),
		'priority' => 45,
	));


	$wp_customize->add_setting('header_menu_search', array(
		'default'			=> true,
		'transport'         => 'postMessage',
		'sanitize_callback'	=> '_themename_sanitize_checkbox'
	));

	$column_classes = [
		'col-lg-1' => '1/12',
		'col-lg-2' => '2/12',
		'col-lg-3' => '3/12',
		'col-lg-4' => '4/12',
		'col-lg-5' => '5/12',
		'col-lg-6' => '6/12',
		'col-lg-7' => '7/12',
		'col-lg-8' => '8/12',
		'col-lg-9' => '9/12',
		'col-lg-10' => '10/12',
		'col-lg-11' => '11/12',
		'col-lg-12' => '12/12'
	];
	$wp_customize->add_panel('_themename_footer_settings', array(
		'title' => esc_html__('Footer Settings', '_themename'),
		'description' => esc_html__('Manage your footer widget position sizes and Copyright information.', '_themename'),
		'priority' => 160,
	));

	for ($i = 1; $i < 6; $i++) {
		$wp_customize->add_section('_themename_widget_area_' . $i, array(
			'title' => 'Widget Area - ' . $i,
			'panel' => '_themename_footer_settings',
		));
		$wp_customize->add_setting('_themename_widget_area_' . $i . '_display', array(
			'default'			=> true,
			'transport'         => 'postMessage',
			'sanitize_callback' => '_themename_sanitize_checkbox',
		));
		$wp_customize->add_control('_themename_widget_area_' . $i . '_display', array(
			'label'       => esc_html__('Display on site', '_themename'),
			'section'     => '_themename_widget_area_' . $i,
			'type'        => 'checkbox',
		));
		$wp_customize->add_setting('_themename_widget_area_' . $i . '_column', array(
			'default'           => 'col-lg-3',
			'transport' 		=> 'postMessage',
			'sanitize_callback' => '_themename_sanitize_widget_columns',
		));
		$wp_customize->add_control('_themename_widget_area_' . $i . '_column', array(
			'label'       => esc_html__('Set Widget Column', '_themename'),
			'section'     => '_themename_widget_area_' . $i,
			'type'        => 'select',
			'choices'     => $column_classes
		));
	}
}
add_action('customize_register', '_themename_customize_register');

function _themename_sanitize_widget_columns($input)
{
	$valid = array(
		'col-lg-1',
		'col-lg-2',
		'col-lg-3',
		'col-lg-4',
		'col-lg-5',
		'col-lg-6',
		'col-lg-7',
		'col-lg-8',
		'col-lg-9',
		'col-lg-10',
		'col-lg-11',
		'col-lg-12'
	);

	if (in_array($input, $valid)) {
		return $input;
	}

	return 'col-lg-3';
}


function _themename_sanitize_checkbox($input)
{
	return ($input === true) ? true : false;
}

function _themename_customize_partial_blogname()
{
	bloginfo('name');
}


function _themename_customize_partial_blogdescription()
{
	bloginfo('description');
}

function _themename_customize_preview_js()
{
	wp_enqueue_script(
		'_themename-customize-preview',
		get_parent_theme_file_uri('/assets/js/customizer.js'),
		array('customize-preview', 'jquery'),
		'1.0',
		true
	);
}
add_action('customize_preview_init', '_themename_customize_preview_js');
