<?php

// Set a unique slug-like ID
$prefix = '_tc_product_options';

//
// Create a metabox
CSF::createMetabox($prefix, array(
	'title'     => 'Product Options',
	'post_type' => 'product',
));

// Marque Text Slider
CSF::createSection($prefix, array(
	'title'  => 'Marque Text Slider',
	'fields' => array(

		array(
			'id'        => 'marque-text-list',
			'type'      => 'repeater',
			'title'     => 'Repeater',
			'fields'    => array(

				array(
					'id'    => 'marque_text',
					'type'  => 'text',
					'title' => __('Text', '_themename'),
				),
			),
			'default'   => array(
				array(
					'marque_text' => 'Free Delivery on orders over $200',
				),

				array(
					'marque_text' => 'Free Delivery on orders over $200',
				),
				array(
					'marque_text' => ' Free Delivery on orders over $200',
				),
				array(
					'marque_text' => ' Free Delivery on orders over $200',
				),
				array(
					'marque_text' => ' Free Delivery on orders over $200',
				),
			)
		),


	)
));

//
// Description Tab Content
CSF::createSection($prefix, array(
	'title'  => 'Description Tab Slider',
	'fields' => array(
		array(
			'id'        => 'image_slider',
			'type'      => 'repeater',
			'title'     => 'Repeater',
			'fields'    => array(

				array(
					'id'    => 'slider_image',
					'type'  => 'media',
					'title' => __('Slider Image', '_themename'),
				),


			),

		),

	)
));

// Shipping & Returns Tab Content
CSF::createSection($prefix, array(
	'title'  => 'Shipping & Returns Tab Content',
	'fields' => array(
		array(
			'id'    => 'shipping_returns_tab_content',
			'type'  => 'wp_editor',
			'title' => __('Shipping & Returns Tab Content', '_themename'),
		),
	)
));
