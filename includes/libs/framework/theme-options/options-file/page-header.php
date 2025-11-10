<?php
CSF::createSection($prefix, array(
	'title'  => esc_html__('Page Header', '_themename'),
	'icon'   => 'fa fa-picture-o',
	'fields' => array(

		array(
			'type'    => 'subheading',
			'content' => esc_html__(' Page Header Settings', '_themename'),
		),

		array(
			'id'            => 'page_header_layout',
			'type'          => 'tabbed',
			'title'         => __('Page Header Settings', '_themename'),
			'tabs'          => array(
				array(
					'title'     => 'Blog',
					'fields'    => array(

						array(
							'id'      => 'blog_header',
							'type'    => 'switcher',
							'title'   => esc_html__('Page Header Enable', '_themename'),
							'default' => true,
						),

						// Breadcrumbs
						array(
							'id'      => 'blog_breadcrumbs',
							'type'    => 'switcher',
							'title'   => esc_html__('Breadcrumbs Enable', '_themename'),
							'default' => true,
						),

						array(
							'id'     => 'header-background',
							'type'   => 'color',
							'title'  => 'Background Color',
							'output' => [
								'background' => '.page-header.page-header--blog',
							]
						),

						array(
							'id'      => 'blog_banner_height',
							'type'    => 'slider',
							'title'   => __('Banner Height', '_themename'),
							'min'     => 250,
							'max'     => 600,
							'step'    => 1,
							'unit'    => 'px',
							'output'  => [
								'min-height' => '.page-header.page-header--blog',
							]
						),

						array(
							'id'    => 'blog_archive_title',
							'type'  => 'text',
							'title' => esc_html__('Archive Page Title', '_themename'),
							'desc'  => esc_html__('Set the default title for the page header', '_themename'),
						),

						array(
							'id'    => 'blog_title',
							'type'  => 'text',
							'title' => esc_html__('Details Page Title', '_themename'),
							'desc'  => esc_html__('Set the default title for the page header', '_themename'),
						),


						array(
							'id'     => 'blog_custom_title_typography',
							'type'   => 'typography',
							'title'  => esc_html__('Title Typography', '_themename'),
							'output' => array(
								'color' => '.page-banner:not(.page-header--page) .page-title-wrapper .page-title',
							),
						),
						array(
							'id'                    => 'blog_page_header_image',
							'type'                  => 'background',
							'title'                 => esc_html__('Header Background', '_themename'),
							'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
							'output'                => '.page-header.page-header--blog',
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
					)
				),
				array(
					'title'     => __('Page', '_themename'),
					'fields'    => array(

//						array(
//							'id'      => 'page_header',
//							'type'    => 'switcher',
//							'title'   => esc_html__('Page Header Enable', '_themename'),
//							'default' => true,
//						),

					// Show/Hide Page Header button set field
						array(
							'id'      => 'page_header',
							'type'    => 'button_set',
							'title'   => esc_html__('Page Header Enable', '_themename'),
							'default' => 'enabled',
							'options' => array(
								'enabled'  => esc_html__('Enabled', '_themename'),
								'disabled' => esc_html__('Disabled', '_themename'),
							),
						),

						// Breadcrumbs
						array(
							'id'      => 'page_breadcrumbs',
							'type'    => 'switcher',
							'title'   => esc_html__('Breadcrumbs Enable', '_themename'),
							'default' => true,
						),

						array(
							'id'     => 'page_header_background-page',
							'type'   => 'color',
							'title'  => 'Background Color',
							'output' => [
								'background' => '.page-header--page.page-header',
							]
						),

						array(
							'id'      => 'page_banner_height',
							'type'    => 'slider',
							'title'   => __('Banner Height', '_themename'),
							'min'     => 250,
							'max'     => 600,
							'step'    => 1,
							'unit'    => 'px',
							'output'  => [
								'min-height' => '.page-header--page.page-header',
							]
						),

						// Page Title (Type Button Set)
						 array(
							'id' => 'page_header_title_type',
							'type' => 'button_set',
							'title' => esc_html__('Page Title Type', '_themename'),
							'default' => 'default',
							'options' => array(
								'default' => esc_html__('Default', '_themename'),
								'custom'  => esc_html__('Custom', '_themename'),
							),
							'desc' => esc_html__('Select the type of title to display in the page header.', '_themename'),
						),

						array(
							'id'    => 'custom_page_title',
							'type'  => 'text',
							'title' => esc_html__('Custom Title', '_themename'),
							'desc'  => esc_html__('Set the default title for the page header', '_themename'),
							'dependency' => array('page_header_title_type', '==', 'custom')
						),

						array(
							'id'     => 'page_title_typography',
							'type'   => 'typography',
							'title'  => esc_html__('Title Typography', '_themename'),
							'output' => array(
								'color' => '.page-header--page.page-header .page-header_title',
							),
						),


						// Title Color
						array(
							'id'     => 'page_title_color',
							'type'   => 'color',
							'title'  => esc_html__('Title Color', '_themename'),
							'output' => array(
								'color' => '.page-header--page.page-header .page-header_title',
							),
						),

						// Font Size
						array(
							'id'     => 'page_title_font_size',
							'type'   => 'number',
							'title'  => esc_html__('Title Font Size', '_themename'),
							'unit'   => 'px',
							'output' => array(
								'font-size' => '.page-header--page.page-header .page-header_title',
							),
						),

						array(
							'id'                    => 'page_header_page_image',
							'type'                  => 'background',
							'title'                 => esc_html__('Header Background', '_themename'),
							'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
							'output'                => '.page-header.page-header--page',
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
					)
				),
				array(
					'title'     => __('Search', '_themename'),
					'fields'    => array(

						array(
							'id'      => 'search_header',
							'type'    => 'switcher',
							'title'   => esc_html__('Page Header Enable', '_themename'),
							'default' => true,
						),

						array(
							'id'      => 'search_breadcrumbs',
							'type'    => 'switcher',
							'title'   => esc_html__('Breadcrumbs Enable', '_themename'),
							'default' => true,
						),

						array(
							'id'     => 'search_header_background_page',
							'type'   => 'color',
							'title'  => 'Background Color',
							'output' => [
								'background' => '.page-header--search.page-header',
							]
						),

						array(
							'id'      => 'search_page_banner_height',
							'type'    => 'slider',
							'title'   => __('Banner Height', '_themename'),
							'min'     => 250,
							'max'     => 600,
							'step'    => 1,
							'unit'    => 'px',
							'output'  => [
								'min-height' => '.page-header--search.page-header',
							]
						),

						array(
							'id'    => 'search_page_title',
							'type'  => 'text',
							'title' => esc_html__('Default Title', '_themename'),
							'desc'  => esc_html__('Set the default title for the page header', '_themename'),
						),
						array(
							'id'     => 'search_page_title_typography',
							'type'   => 'typography',
							'title'  => esc_html__('Title Typography', '_themename'),
							'output' => array(
								'color' => '.page-header--search.page-header .page-header_title',
							),
						),


						// Title Color
						array(
							'id'     => 'search_page_title_color',
							'type'   => 'color',
							'title'  => esc_html__('Title Color', '_themename'),
							'output' => array(
								'color' => '.page-header--search.page-header .page-header_title',
							),
						),

						// Font Size
						array(
							'id'     => 'search_page_title_font_size',
							'type'   => 'number',
							'title'  => esc_html__('Title Font Size', '_themename'),
							'unit'   => 'px',
							'output' => array(
								'font-size' => '.page-header--search.page-header .page-header_title',
							),
						),

						array(
							'id'                    => 'search_page_header_page_image',
							'type'                  => 'background',
							'title'                 => esc_html__('Header Background', '_themename'),
							'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
							'output'                => '.page-header-page.page-header',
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
					)
				),
				array(
					'title'     => __('404', '_themename'),
					'fields'    => array(

						array(
							'id'      => 'error_header',
							'type'    => 'switcher',
							'title'   => esc_html__('Page Header Enable', '_themename'),
							'default' => false,
						),

						array(
							'id'     => 'error_header_background_page',
							'type'   => 'color',
							'title'  => 'Background Color',
							'output' => [
								'background' => '.page-header.page-header--error',
							]
						),

						array(
							'id'      => 'error_page_banner_height',
							'type'    => 'slider',
							'title'   => __('Banner Height', '_themename'),
							'min'     => 250,
							'max'     => 600,
							'step'    => 1,
							'unit'    => 'px',
							'output'  => [
								'min-height' => '.page-header.page-header--error',
							]
						),

						array(
							'id'    => 'error_page_title',
							'type'  => 'text',
							'title' => esc_html__('Default Title', '_themename'),
							'desc'  => esc_html__('Set the default title for the page header', '_themename'),
						),
						array(
							'id'     => 'error_page_title_typography',
							'type'   => 'typography',
							'title'  => esc_html__('Title Typography', '_themename'),
							'output' => array(
								'color' => '.page-header.page-header--error .page-header_title',
							),
						),


						// Title Color
						array(
							'id'     => 'error_page_title_color',
							'type'   => 'color',
							'title'  => esc_html__('Title Color', '_themename'),
							'output' => array(
								'color' => '.page-header.page-header--error .page-header_title',
							),
						),

						// Font Size
						array(
							'id'     => 'error_page_title_font_size',
							'type'   => 'number',
							'title'  => esc_html__('Title Font Size', '_themename'),
							'unit'   => 'px',
							'output' => array(
								'font-size' => '.page-header.page-header--error .page-header_title',
							),
						),

						array(
							'id'                    => 'error_page_header_page_image',
							'type'                  => 'background',
							'title'                 => esc_html__('Header Background', '_themename'),
							'desc'                  => esc_html__('Default: Featured image, if fail will get image from global settings.', '_themename'),
							'output'                => '.page-header.page-header--error',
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
					)
				),
			)
		),
	)
));