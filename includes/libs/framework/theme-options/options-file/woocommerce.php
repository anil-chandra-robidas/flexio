<?php
CSF::createSection($prefix, array(
	'id' => 'woocommerce_section',
	'title'  => __('Woocommerce', '_themename'),
	'icon'  => 'fa fa-shopping-cart',
));

CSF::createSection($prefix, array(
	'parent' => 'woocommerce_section', // The slug id of the parent section
	'title'  => __('Archive', '_themename'),
	'fields' => array(

		// A Switcher field
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Page Header', '_themename'),
		),

		array(
			'type'       => 'text',
			'title'      => esc_html__('Page Title', '_themename'),
			'id'         => 'wc-page-title',
			'default'    => __('Shop', '_themename'),
		),

		// Banner Image
		array(
			'type' => 'media',
			'title' => esc_html__('Banner Image', '_themename'),
			'id' => 'wc-archive-banner-image',
			'add_title' => esc_html__('Upload', '_themename'),
			'desc' => esc_html__('Upload shop banner image', '_themename'),
		),



		array(
			'type'    => 'subheading',
			'content' => esc_html__('Page Layout', '_themename'),
		),

		array(
			'id'=>'archive_sidebar_layout',
			'type' => 'button_set',
			'class' => 'button_layout_shop',
			'title' => esc_html__('Layout Shop Page', 'gmart'),
			'options' => array(
				'sidebar' => esc_html__('Sidebar', 'gmart'),
				'filter_drawer' => esc_html__('Filter Drawer', 'gmart'),
				'filter_dropdown' => esc_html__('Filter Dropdown', 'gmart'),
			),
			'default' => 'sidebar',
		),

		// A text field
		array(
			'id'      => 'shop_sidebar_layout',
			'type'    => 'image_select',
			'title'   => esc_html__('Layout', '_themename'),
			'radio'   => true,
			'options' => array(
				'left'       => CONSTANT_IMAGES . '/layout/left-sidebar.png',
				'no-sidebar' => CONSTANT_IMAGES . '/layout/no-sidebar.png',
				'right'      => CONSTANT_IMAGES . '/layout/right-sidebar.png',
			),
			'default' => 'no-sidebar',
//			'dependency' => array('archive_sidebar_layout', '==', 'sidebar'),
		),



		array(
			'id'       => 'shop_column',
			'type'     => 'button_set',
			'title'    => __('Column', '_themename'),
			'multiple' => false,
			'options'  => array(
				'2'   => 'Two',
				'3'   => 'Three',
				'4' => 'Four',
			),
			'default'  => '4'
		),

		array(
			'type'    => 'subheading',
			'content' => esc_html__('Archive Style', '_themename'),
		),


		array(
			'id'       => 'product_style',
			'type'     => 'button_set',
			'title'    => __('Product Style', '_themename'),
			'multiple' => false,
			'options'  => array(
				'one'   => __('One', '_themename'),
				'two'   => __('Two', '_themename'),
			),
			'default'  => 'one'
		),

		array(
			'id'       => 'shop_sidebar_def_width',
			'type'     => 'button_set',
			'title'    => esc_html__('Shop Archive Sidebar Width', '_themename'),
			'options'  => array(
				'9' => '25%',
				'8' => '33%',
			),
			'default'  => '8',
			'required' => array('shop_sidebar_layout', '!=', 'none'),
		),

		array(
			'id'       => 'shop_sidebar_gap',
			'type'     => 'select',
			'title'    => esc_html__('Shop Archive Sidebar Side Gap', '_themename'),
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
				'75'  => '75',
				'85'  => '85',
				'100' => '100',
			),
			'default'  => '30',
			'required' => array('shop_sidebar_layout', '!=', 'none'),
		),

		array(
			'id'      => 'product_count',
			'type'    => 'number',
			'title'   => __('Product Per page', '_themename'),
			'default' => 12,
		),

		// Shop Pagination
		array(
			'id'       => 'product_pagination_style',
			'type'     => 'button_set',
			'title'    => __('Pagination Style', '_themename'),
			'multiple' => false,
			'options'  => array(
				'one'   => __('One', '_themename'),
				'two'   => __('Two', '_themename'),
			),
			'default'  => 'one'
		),

		array(
			'id'      => 'shop_paging',
			'type'    => 'select',
			'title'   => __('Pagination Type', '_themename'),
			'options' => array(
				'shop-pagination' => 'Pagination',
				'shop-loadmore'   => 'Load More',
				//					'shop-infinity'   => 'Infinite Scroll',
			),
			'default' => 'shop-pagination',
		),
	)
));

// Woocommerce Single Setting
CSF::createSection($prefix, array(
	'parent' => 'woocommerce_section', // The slug id of the parent section
	'title'  => __('Single', '_themename'),
	'fields' => array(

		// Return Policy
		array(
			'id'      => 'show_return_policy',
			'type'    => 'switcher',
			'title'   => esc_html__('Show Return Policy', '_themename'),
			'default' => false
		),

		// Return Policy Text
		array(
			'id'      => 'wc_return_policy_text',
			'type'    => 'text',
			'title'   => esc_html__('Return Policy Text', '_themename'),
			'default' => esc_html__('You have 15 days return facility.', '_themename'),
			'dependency' => array('show_return_policy', '==', true),
		),

		// Delivery Time
		array(
			'id'      => 'show_delivery_time',
			'type'    => 'switcher',
			'title'   => esc_html__('Show Delivery Time', '_themename'),
			'default' => false
		),

		// Delivery Time
		array(
			'id'      => 'wc_delivery_time_text',
			'type'    => 'text',
			'title'   => esc_html__('Delivery Time Text', '_themename'),
			'default' => esc_html__('Delivers in: 3-7 Working Days', '_themename'),
			'dependency' => array('show_delivery_time', '==', true),
		),

		// Show Payment Accept Image switcher
		array(
			'id'      => 'show_payment_methods_logo',
			'type'    => 'switcher',
			'title'   => esc_html__('Show Payment Accept Image', '_themename'),
			'default' => false
		),

		// Payment Method Accept Name
		array(
			'id'      => 'payment_title',
			'type'    => 'text',
			'title'   => esc_html__('Payment Title', '_themename'),
			'default' => esc_html__('We accept Credit/Debit card, Apple pay, Gpay, PayPal and more..', '_themename'),
			'dependency' => array('show_payment_methods_logo', '==', true),
			'desc'    => esc_html__('Enter your payment name', '_themename'),
		),


		// Payment Accept Image
		array(
			'id'        => 'payment_methods_logo',
			'type'      => 'media',
			'title'     => esc_html__('Payment Logo', '_themename'),
			'add_title' => esc_html__('Upload', '_themename'),
			'desc'      => esc_html__('Upload your payment logo', '_themename'),
			'dependency' => array('show_payment_methods_logo', '==', true),
		),
		// Return Policy
		array(
			'id'      => 'show_gallery_icon',
			'type'    => 'switcher',
			'title'   => esc_html__('Show Gallery Arrow', '_themename'),
			'default' => false
		),
		// Return Policy
		array(
			'id'      => 'show_tab_content_heading',
			'type'    => 'switcher',
			'title'   => esc_html__('Show Tab Content Heading', '_themename'),
			'default' => false
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Related Product Setting', '_themename'),
		),

		array(
			'id'      => 'wc_single_related_post',
			'type'    => 'switcher',
			'title'   => esc_html__('Related Post Show/Hide', '_themename'),
			'default' => false
		),
		array(
			'id'       => 'related_column',
			'type'     => 'button_set',
			'title'    => __('Column', '_themename'),
			'multiple' => false,
			'options'  => array(
				'2'   => 'Two',
				'3'   => 'Three',
				'4' => 'Four',
			),
			'default'  => '4',
			'dependency' => array('wc_single_related_post', '==', true),
		),
		array(
			'type'       => 'text',
			'title'      => esc_html__('Related Post Tittle', '_themename'),
			'id'         => 'wc_related_title',
			'default'    => __('You Might Also Like', '_themename'),
			'dependency' => array('wc_single_related_post', '==', true),
		),

		array(
			'id'      => 'related_product_count',
			'type'    => 'number',
			'title'   => __('Related product Per Page', '_themename'),
			'default' => 4,
			'dependency' => array('wc_single_related_post', '==', true),
		),


	)
));

CSF::createSection($prefix, array(
	'parent' => 'woocommerce_section', // The slug id of the parent section
	'title'  => __('Style', '_themename'),
	'fields' => array(
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Shop Page', '_themename'),
		),

		array(
			'id'      => 'shop_background_color',
			'type'    => 'color',
			'title'   => esc_html__('Product Listing Page Background Color', '_themename'),
			'default' => '#EDF0F5',
			'output'  => array(
				'background-color' => 'body.post-type-archive-product'
			),
		),

		array(
			'id'          => 'shop_content_area',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want of content area (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => '.bc-main-shop-page .content-area',
			),
		),
		array(
			'id'          => 'shop_headder_area',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want of header area (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => '.bc-main-shop-page .woocommerce-products-header',
			),
		),
		array(
			'id'          => 'shop_headder_area_margin',
			'type'        => 'spacing',
			'output_mode' => 'margin',
			'units'       => array('px'),
			'title'       => esc_html__('Margin', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the margin they want of header area (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'margin' => '.bc-main-shop-page .woocommerce-products-header',
			),
		),
		array(
			'id'          => 'shop_grid_padding',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want of content grid (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => '.bc-main-shop-page .products',
			),
		),
		array(
			'id'          => 'shop_column_gap',
			'type'        => 'slider',
			'min'     => 0,
			'max'     => 10000,
			'step'    => 1,
			'unit'    => 'px',
			'title'       => esc_html__('Column Gap', '_themename'),
			'desc'   => esc_html__(
				'Set column gap for the post title (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'column-gap' => '.bc-main-shop-page .products',
			),
		),
		array(
			'id'          => 'shop_row_gap',
			'type'        => 'slider',
			'min'     => 0,
			'max'     => 10000,
			'step'    => 1,
			'unit'    => 'px',
			'title'       => esc_html__('Row Gap', '_themename'),
			'desc'   => esc_html__(
				'Set row gap for the post title (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'row-gap' => '.bc-main-shop-page .products',
			),
		),
		array(
			'id'          => 'shop_product_border_radius',
			'type'        => 'slider',
			'title'       => esc_html__('Border Radius', '_themename'),
			'desc'        => esc_html__('Set border radius.', '_themename'),
			'min'         => 0,
			'max'         => 100,
			'step'        => 1,
			'units'       => 'px',
			'output_mode' => 'margin',
			'output'      => array(
				'border-radius' => '.woocommerce .products .bc-product-item',
			),
		),

		array(
			'type'    => 'subheading',
			'content' => esc_html__('Product Page Heading', '_themename'),
		),
		array(
			'id' => 'product_page_heading_typography',
			'type' => 'typography',
			'title' => __('Typography', '_themename'),
			'desc' => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color' => false,
			'backup_font_family' => false,
			'font_variant' => false,
			'word_spacing' => false,
			'custom_style' => false,
			'output' => array(
				'.woocommerce-shop.woocommerce .woocommerce-products-header__title',
			),
		),
		array(
			'id' => 'product_page_heading_text_color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .woocommerce-products-header__title',
			],
		),

		// Hover Text Color
		array(
			'id' => 'product_page_heading_hover_text_color',
			'type' => 'color',
			'title' => esc_html__('Hover Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .woocommerce-products-header__title:hover',
			],
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Product Page Button', '_themename'),
		),
		array(
			'id' => 'product_page_buttona_typography',
			'type' => 'typography',
			'title' => __('Typography', '_themename'),
			'desc' => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color' => false,
			'backup_font_family' => false,
			'font_variant' => false,
			'word_spacing' => false,
			'custom_style' => false,
			'output' => array(
				'.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			),
		),
		array(
			'id' => 'product_page_button-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			],
		),

		// Hover Text Color
		array(
			'id' => 'product_page_button-hover-text-color',
			'type' => 'color',
			'title' => esc_html__('Hover Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button:hover, .single-product.woocommerce .bc-product-item .add_to_cart_button:hover',
			],
		),
		array(
			'id' => 'product_page_button-icon-color',
			'type' => 'color',
			'title' => esc_html__('Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button .cart-icon svg path, .single-product.woocommerce .bc-product-item .add_to_cart_button .cart-icon svg path',
			],
		),
		array(
			'id' => 'product_page_button-hover-icon-color',
			'type' => 'color',
			'title' => esc_html__('Hover Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button:hover .cart-icon svg path, .single-product.woocommerce .bc-product-item .add_to_cart_button:hover .cart-icon svg path',
			],
		),

		// Background Color
		array(
			'id' => 'product_page_button-bg-color',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			]
		),


		// Hover Background Color
		array(
			'id' => 'product_page_button-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Hover Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button:hover, .single-product.woocommerce .bc-product-item .add_to_cart_button:hover',
			]
		),


		// Border
		array(
			'id' => 'product_page_button-border',
			'type' => 'border',
			'title' => 'Border',
			'output' => array(
				'border-color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			),
		),

		// Hover Border Color
		array(
			'id' => 'product_page_button-hover-border-color',
			'type' => 'color',
			'title' => esc_html__('Hover Border Color', '_themename'),
			'output' => [
				'border-color' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button:hover, .single-product.woocommerce .bc-product-item .add_to_cart_button:hover',
			]
		),

		// Border Radius
		array(
			'id' => 'product_page_button_border_radius',
			'type' => 'spacing',
			'title' => esc_html__('Border Radius', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button'
			)
		),
		array(
			'id' => 'product_page_button-padding',
			'type' => 'spacing',
			'title' => __('Padding', '_themename'),
			'output' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			'output_mode' => 'padding',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'id' => 'product_page_button-margin',
			'type' => 'spacing',
			'title' => __('Margin', '_themename'),
			'output' => '.woocommerce-shop.woocommerce .bc-product-item .add_to_cart_button, .single-product.woocommerce .bc-product-item .add_to_cart_button',
			'output_mode' => 'margin',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Wishlist Button', '_themename'),
		),
		array(
			'id' => 'product_page_wishlist_buttona_typography',
			'type' => 'typography',
			'title' => __('Typography', '_themename'),
			'desc' => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color' => false,
			'backup_font_family' => false,
			'font_variant' => false,
			'word_spacing' => false,
			'custom_style' => false,
			'output' => array(
				'.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			),
		),
		array(
			'id' => 'product_page_wishlist_button-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			],
		),

		// Hover Text Color
		array(
			'id' => 'product_page_wishlist_button-hover-text-color',
			'type' => 'color',
			'title' => esc_html__('Hover Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button:hover, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button:hover',
			],
		),
		array(
			'id' => 'product_page_wishlist_button-icon-color',
			'type' => 'color',
			'title' => esc_html__('Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button svg path, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button svg path',
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			],
		),
		array(
			'id' => 'product_page_wishlist_button-hover-icon-color',
			'type' => 'color',
			'title' => esc_html__('Hover Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button:hover svg path, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button:hover svg path',
				'color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button:hover, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button:hover',
			],
		),

		// Background Color
		array(
			'id' => 'product_page_wishlist_button-bg-color',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			]
		),


		// Hover Background Color
		array(
			'id' => 'product_page_wishlist_button-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Hover Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button:hover, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button:hover',
			]
		),


		// Border
		array(
			'id' => 'product_page_wishlist_button-border',
			'type' => 'border',
			'title' => 'Border',
			'output' => array(
				'border-color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			),
		),

		// Hover Border Color
		array(
			'id' => 'product_page_wishlist_button-hover-border-color',
			'type' => 'color',
			'title' => esc_html__('Hover Border Color', '_themename'),
			'output' => [
				'border-color' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button:hover, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button:hover',
			]
		),

		// Border Radius
		array(
			'id' => 'product_page_wishlist_button_border_radius',
			'type' => 'spacing',
			'title' => esc_html__('Border Radius', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button'
			)
		),
		array(
			'id' => 'product_page_wishlist_button-padding',
			'type' => 'spacing',
			'title' => __('Padding', '_themename'),
			'output' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			'output_mode' => 'padding',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'id' => 'product_page_wishlist_button-margin',
			'type' => 'spacing',
			'title' => __('Margin', '_themename'),
			'output' => '.woocommerce-shop.woocommerce .bc-product-item .yith-wcwl-add-to-wishlist-button, .woocommerce.single-product .bc-product-item .yith-wcwl-add-to-wishlist-button',
			'output_mode' => 'margin',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Product Single Page Style', '_themename'),
		),

		// Product Single Page Background Color
		array(
			'id'      => 'single_product_background_color',
			'type'    => 'color',
			'title'   => esc_html__('Single Product Page Background Color', '_themename'),
			'default' => '#EDF0F5',
			'output'  => array(
				'background-color' => 'body.single-product'
			),
		),

		// Product Single Page Padding
		array(
			'id'          => 'single_product_content_area',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want of content area (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => 'body.single-product .content-area',
			),
		),
		array(
			'id'          => 'single_product_container_max_width',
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
			'id'          => 'single_product_container_padding',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__('Set padding for the post container', '_themename'),
		),
		// Marquee Section BG Color
		array(
			'id'      => 'product_marquee_bg_color',
			'type'    => 'color',
			'title'   => esc_html__('Product Marquee Section Background Color', '_themename'),
			'output'  => array(
				'background-color' => '.single-product .product .bc-text-marque'
			)
		),

		array(
			'id'      => 'product_marquee_text_color',
			'type'    => 'color',
			'title'   => esc_html__('Product Marquee Section Text Color', '_themename'),
			'output'  => array(
				'color' => '.single-product .product .bc-text-marque .marquee__text-part'
			)
		),

		array(
			'id'      => 'product_marquee_separator_icon_color',
			'type'    => 'color',
			'title'   => esc_html__('Product Marquee Separator Icon', '_themename'),
			'output'  => array(
				'fill' => '.single-product .product .bc-text-marque .marquee__text-part .arrow svg path'
			)
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Title', '_themename'),
		),
		array(
			'id'                 => 'pro_single_title_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a title typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.single-product .product .summary .product_title',
			),
		),

		array(
			'id'      => 'pro_single_title_color',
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
				'color' => '.single-product .product .summary .product_title',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Price', '_themename'),
		),
		array(
			'id'                 => 'pro_single_title__price_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a title typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.single-product.woocommerce:where(body:not(.woocommerce-uses-block-theme)) div.product p.price',
			),
		),

		array(
			'id'      => 'pro_single_title__price_color',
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
				'color' => '.single-product.woocommerce:where(body:not(.woocommerce-uses-block-theme)) div.product p.price',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Description', '_themename'),
		),

		array(
			'id'                 => 'pro_single_desc_title_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a description typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.single-product .product .summary .woocommerce-product-details__short-description .short-description__title',
			),
		),

		array(
			'id'      => 'pro_single_desc_title_color',
			'title'   => __('Color', '_themename'),
			'desc'    => __('Pick a description heading color (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'color'   => true,
			'hover'   => true,
			'active'  => false,
			'visited' => false,
			'focus'   => false,
			'type'    => 'link_color',
			'output'  => array(
				'color' => '.single-product .product .summary .woocommerce-product-details__short-description .short-description__title',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Quantity', '_themename'),
		),
		array(
			'id'                 => 'pro_single_quantity_title_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a quantity heading typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.single-product .product .summary .quantity-wrapper .quantity-wrapper__title',
			),
		),

		array(
			'id'      => 'pro_single_quantity_title_color',
			'title'   => __('Color', '_themename'),
			'desc'    => __('Pick a quantity heading color (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'color'   => true,
			'hover'   => true,
			'active'  => false,
			'visited' => false,
			'focus'   => false,
			'type'    => 'link_color',
			'output'  => array(
				'color' => '.single-product .product .summary .quantity-wrapper .quantity-wrapper__title',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Quantity Button', '_themename'),
		),
		array(
			'id' => 'pro_qty_single_buttona_typography',
			'type' => 'typography',
			'title' => __('Typography', '_themename'),
			'desc' => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color' => false,
			'backup_font_family' => false,
			'font_variant' => false,
			'word_spacing' => false,
			'custom_style' => false,
			'output' => array(
				'.single-product .product .summary .quantity-wrapper .quantity input.qty',
			),
		),
		array(
			'id' => 'pro_qty_single_button-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.single-product .product .summary .quantity-wrapper .quantity input.qty',
			],
		),

		// Hover Text Color
		array(
			'id' => 'pro_qty_single_button-hover-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Hover Color', '_themename'),
			'output' => [
				'color' => '.single-product .product .summary .quantity-wrapper .quantity:hover input.qty',
			],
		),
		array(
			'id' => 'pro_qty_single_button-icon-color',
			'type' => 'color',
			'title' => esc_html__('Icon Color', '_themename'),
			'output' => [
				'color' => '.single-product .product .summary .quantity-wrapper .quantity .minus-button, .single-product .product .summary .quantity-wrapper .quantity .plus-button',
			],
		),
		array(
			'id' => 'pro_qty_single_button-hover-icon-color',
			'type' => 'color',
			'title' => esc_html__('Hover Icon Color', '_themename'),
			'output' => [
				'color' => '.single-product .product .summary .quantity-wrapper .quantity:hover .minus-button, .single-product .product .summary .quantity-wrapper .quantity:hover .plus-button',
			],
		),

		// Background Color
		array(
			'id' => 'pro_qty_single_button-bg-color',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'output' => [
				'background-color' => '.single-product .product .summary .quantity-wrapper .quantity',
			]
		),


		// Hover Background Color
		array(
			'id' => 'pro_qty_single_button-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Hover Background Color', '_themename'),
			'output' => [
				'background-color' => '.single-product .product .summary .quantity-wrapper .quantity:hover',
			]
		),


		// Border
		array(
			'id' => 'pro_qty_single_button-border',
			'type' => 'border',
			'title' => 'Border',
			'output' => array(
				'border-color' => '.single-product .product .summary .quantity-wrapper .quantity',
			),
		),

		// Hover Border Color
		array(
			'id' => 'pro_qty_single_button-hover-border-color',
			'type' => 'color',
			'title' => esc_html__('Hover Border Color', '_themename'),
			'output' => [
				'border-color' => '.single-product .product .summary .quantity-wrapper .quantity:hover',
			]
		),

		// Border Radius
		array(
			'id' => 'pro_qty_single_button_border_radius',
			'type' => 'spacing',
			'title' => esc_html__('Border Radius', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.single-product .product .summary .quantity-wrapper .quantity'
			)
		),
		array(
			'id' => 'pro_qty_single_button-padding',
			'type' => 'spacing',
			'title' => __('Padding', '_themename'),
			'output' => '.single-product .product .summary .quantity-wrapper .quantity',
			'output_mode' => 'padding',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'id' => 'pro_qty_single_button-margin',
			'type' => 'spacing',
			'title' => __('Margin', '_themename'),
			'output' => '.single-product .product .summary .quantity-wrapper .quantity',
			'output_mode' => 'margin',
			'default' => array(
				'unit' => 'px',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Product Slider', '_themename'),
		),
		array(
			'id' => 'pro_single_thumb_slider',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'desc'    => __('Pick a Bg color for product slider arrow (or) Leave it to apply theme default.', '_themename'),
			'output' => [
				'background-color' => '.single-product .product .flex-direction-nav a.flex-next::after, .single-product .product .flex-direction-nav a.flex-prev::before',
			]
		),
		array(
			'id' => 'pro_single_thumb_slider_hover',
			'type' => 'color',
			'title' => esc_html__('Background Hover Color', '_themename'),
			'desc'    => __('Pick a Bg hover color for product slider arrow (or) Leave it to apply theme default.', '_themename'),
			'output' => [
				'background-color' => '.single-product .product .flex-direction-nav a.flex-next:hover::after, .single-product .product .flex-direction-nav a.flex-prev:hover::before',
			]
		),
		array(
			'id'      => 'pro_single_slider_icon_slider',
			'title'   => __('Icon Color', '_themename'),
			'desc'    => __('Pick a icon color for product slider arrow icon (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'color' => '.single-product .product .flex-direction-nav a.flex-next::after, .single-product .product .flex-direction-nav a.flex-prev::before',
			),
		),
		array(
			'id'      => 'pro_single_slider_icon_hover_slider',
			'title'   => __('Icon Hover Color', '_themename'),
			'desc'    => __('Pick a icon color for product slider arrow icon (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'color' => '.single-product .product .flex-direction-nav a.flex-next:hover::after, .single-product .product .flex-direction-nav a.flex-prev:hover::before',
			),
		),
		array(
			'id'          => 'pro_single_slider_arrow_padding',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => '.single-product .product .flex-direction-nav a.flex-next::after, .single-product .product .flex-direction-nav a.flex-prev::before',
			),
		),
		array(
			'id'     => 'pro_single_slider_arrow_border',
			'type'   => 'border',
			'title'  => esc_html__('Border', '_themename'),
			'desc'   => esc_html__(
				'Allow your users to choose the border they want (or) Leave it to apply theme default.',
				'_themename'
			),
			'output' => array(
				'border' => '.single-product .product .flex-direction-nav a.flex-next::after, .single-product .product .flex-direction-nav a.flex-prev::before',
			),
		),

		// Border Radius
		array(
			'id'     => 'pro_single_slider_arrow_border_radius',
			'type'   => 'slider',
			'min'    => 0,
			'max'    => 100,
			'step'   => 1,
			'unit'   => 'px',
			'title'  => esc_html__('Border Radius', '_themename'),
			'desc'   => esc_html__('Allow your users to choose the border radius they want (or) Leave it to apply theme default.', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.single-product .product .flex-direction-nav a.flex-next::after, .single-product .product .flex-direction-nav a.flex-prev::before',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Tab Slider', '_themename'),
		),
		array(
			'id'      => 'pro_single_tab_slider',
			'title'   => __('BG Color', '_themename'),
			'desc'    => __('Pick a Bg color for product tab slider arrow (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'background-color' => '.product-des-prev, .product-des-next',
			),
		),
		array(
			'id'      => 'pro_single_tab_hover_slider',
			'title'   => __('BG Hover Color', '_themename'),
			'desc'    => __('Pick a Bg color for product tab slider arrow (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'background-color' => '.product-des-prev:hover, .product-des-next:hover',
			),
		),
		array(
			'id'      => 'pro_single_tab_slider_icon_slider',
			'title'   => __('Icon Color', '_themename'),
			'desc'    => __('Pick a icon color for product tab slider arrow icon (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'color' => '.product-des-prev, .product-des-next',
			),
		),


		array(
			'id'      => 'pro_single_tab_hover_slider_icon_slider',
			'title'   => __('Icon Hover Color', '_themename'),
			'desc'    => __('Pick a icon color for product tab slider arrow icon (or) Leave it to apply theme default.', '_themename'),
			'default' => '',
			'type'    => 'color',
			'output'  => array(
				'color' => '.product-des-prev:hover, .product-des-next:hover',
			),
		),
		array(
			'id'          => 'pro_single_tab_arrow_padding',
			'type'        => 'spacing',
			'output_mode' => 'padding',
			'units'       => array('px'),
			'title'       => esc_html__('Padding', '_themename'),
			'desc'        => esc_html__(
				'Allow your users to choose the padding they want (or) Leave it to apply theme default.',
				'_themename'
			),
			'output'      => array(
				'padding' => '.product-des-prev, .product-des-next',
			),
		),
		array(
			'id'     => 'pro_single_tab_arrow_border',
			'type'   => 'border',
			'title'  => esc_html__('Border', '_themename'),
			'desc'   => esc_html__(
				'Allow your users to choose the border they want (or) Leave it to apply theme default.',
				'_themename'
			),
			'output' => array(
				'border' => '.product-des-prev, .product-des-next',
			),
		),

		// Border Radius
		array(
			'id'     => 'pro_single_tab_arrow_border_radius',
			'type'   => 'slider',
			'min'    => 0,
			'max'    => 100,
			'step'   => 1,
			'unit'   => 'px',
			'title'  => esc_html__('Border Radius', '_themename'),
			'desc'   => esc_html__('Allow your users to choose the border radius they want (or) Leave it to apply theme default.', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.product-des-prev, .product-des-next',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Cart Button', '_themename'),
		),
		array(
			'id'                 => 'pro_single_buttona_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.single-product .product .cart .single_add_to_cart_button, button:not(.from_btn, .post-like-toggle-btn), .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt, .single-product .product .cart .single_add_to_cart_button .cart-icon svg path',
			),
		),
		array(
			'id' => 'pro_single_button-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button, button:not(.from_btn, .post-like-toggle-btn), .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt',
			],
		),

		// Hover Text Color
		array(
			'id' => 'pro_single_button-hover-text-color',
			'type' => 'color',
			'title' => esc_html__('Hover Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button:hover, .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt:hover',
			],
		),
		array(
			'id' => 'pro_single_button-icon-color',
			'type' => 'color',
			'title' => esc_html__('Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce.single-product .product .cart .single_add_to_cart_button .cart-icon svg path',
			],
		),
		array(
			'id' => 'pro_single_button-hover-icon-color',
			'type' => 'color',
			'title' => esc_html__('Hover Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce.single-product .product .cart .single_add_to_cart_button:hover .cart-icon svg path',
			],
		),

		// Background Color
		array(
			'id' => 'pro_single_button-bg-color',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button',
			]
		),


		// Hover Background Color
		array(
			'id' => 'pro_single_button-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Hover Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button:hover, .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt:hover',
			]
		),


		// Border
		array(
			'id' => 'pro_single_button-border',
			'type' => 'border',
			'title' => 'Border',
			'output' => array(
				'border-color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button',
			),
		),

		// Hover Border Color
		array(
			'id' => 'pro_single_button-hover-border-color',
			'type' => 'color',
			'title' => esc_html__('Hover Border Color', '_themename'),
			'output' => [
				'border-color' => '.woocommerce.single-product .product .cart .single_add_to_cart_button:hover',
			]
		),

		// Border Radius
		array(
			'id' => 'pro_single_button_border_radius',
			'type' => 'spacing',
			'title' => esc_html__('Border Radius', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.woocommerce.single-product .product .cart .single_add_to_cart_button'
			)
		),
		array(
			'id'          => 'pro_single_button-padding',
			'type'        => 'spacing',
			'title'       => __('Padding', '_themename'),
			'output'      => '.woocommerce.single-product .product .cart .single_add_to_cart_button',
			'output_mode' => 'padding',
			'default'     => array(
				'unit' => 'px',
			),
		),
		array(
			'id'          => 'pro_single_button-margin',
			'type'        => 'spacing',
			'title'       => __('Margin', '_themename'),
			'output'      => '.single-product .product .cart .single_add_to_cart_button',
			'output_mode' => 'margin',
			'default'     => array(
				'unit' => 'px',
			),
		),
		array(
			'type'    => 'subheading',
			'content' => esc_html__('Wishlist Button', '_themename'),
		),
		array(
			'id'                 => 'pro_single_wishlist_buttona_typography',
			'type'               => 'typography',
			'title'              => __('Typography', '_themename'),
			'desc'               => __('Pick a typography option with each property (or) Leave it to apply theme default.', '_themename'),
			'color'              => false,
			'backup_font_family' => false,
			'font_variant'       => false,
			'word_spacing'       => false,
			'custom_style'       => false,
			'output'             => array(
				'.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			),
		),
		array(
			'id' => 'pro_single_wishlist_button-text-color',
			'type' => 'color',
			'title' => esc_html__('Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			],
		),

		// Hover Text Color
		array(
			'id' => 'pro_single_wishlist_button-hover-text-color',
			'type' => 'color',
			'title' => esc_html__('Hover Text Color', '_themename'),
			'output' => [
				'color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button:hover',
			],
		),
		array(
			'id' => 'pro_single_wishlist_button-icon-color',
			'type' => 'color',
			'title' => esc_html__('Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button svg path',
				'color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			],
		),
		array(
			'id' => 'pro_single_wishlist_button-hover-icon-color',
			'type' => 'color',
			'title' => esc_html__('Hover Icon Color', '_themename'),
			'output' => [
				'fill' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button:hover svg path',
				'color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button:hover',
			],
		),

		// Background Color
		array(
			'id' => 'pro_single_wishlist_button-bg-color',
			'type' => 'color',
			'title' => esc_html__('Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			]
		),


		// Hover Background Color
		array(
			'id' => 'pro_single_wishlist_button-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Hover Background Color', '_themename'),
			'output' => [
				'background-color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button:hover',
			]
		),


		// Border
		array(
			'id' => 'pro_single_wishlist_button-border',
			'type' => 'border',
			'title' => 'Border',
			'output' => array(
				'border-color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			),
		),

		// Hover Border Color
		array(
			'id' => 'pro_single_wishlist_button-hover-border-color',
			'type' => 'color',
			'title' => esc_html__('Hover Border Color', '_themename'),
			'output' => [
				'border-color' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button:hover',
			]
		),

		// Border Radius
		array(
			'id' => 'pro_single_wishlist_button_border_radius',
			'type' => 'spacing',
			'title' => esc_html__('Border Radius', '_themename'),
			'output_mode' => 'border-radius',
			'output' => array(
				'border-radius' => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button'
			)
		),
		array(
			'id'          => 'pro_single_wishlist_button-padding',
			'type'        => 'spacing',
			'title'       => __('Padding', '_themename'),
			'output'      => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			'output_mode' => 'padding',
			'default'     => array(
				'unit' => 'px',
			),
		),
		array(
			'id'          => 'pro_single_wishlist_button-margin',
			'type'        => 'spacing',
			'title'       => __('Margin', '_themename'),
			'output'      => '.woocommerce.single-product .yith-wcwl-add-to-wishlist-button',
			'output_mode' => 'margin',
			'default'     => array(
				'unit' => 'px',
			),
		),
	)
));
