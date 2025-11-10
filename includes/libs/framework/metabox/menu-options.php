<?php


// Control core classes for Avoid errors
if( class_exists( 'CSF' ) ) {

	$mega_menu = get_mega_menu();

	// Mega Menu Profiles default options none


	// Set a unique slug-like ID
	$prefix = '_tc_menu_options';


	//
	// Create profile options
	CSF::createNavMenuOptions( $prefix, array(
		'data_type' => 'serialize', // The type of the database save options. `serialize` or `unserialize`
	) );

	// Create a section
	CSF::createSection( $prefix, array(
		'fields' => array(
			// Mega Menu
			array(
				'id'          => 'menu_item_megamenu',
				'type'        => 'select',
				'title'       => __('Mega Menu', '_themename'),
				'des'    => __('Select a mega menu profile for this menu item.', '_themename'),
				'placeholder' => __('Select a mega menu profile', '_themename'),
				'options'     => $mega_menu,
//				'default'     => 'none', // Default option
			),

			// Badge
			array(
				'id'          => 'menu_item_badge',
				'type'        => 'text',
				'title'       => __('Badge', '_themename'),
				'subtitle'    => __('Enter a badge text for the menu item.', '_themename'),
				'placeholder' => __('e.g. New', '_themename'),
			),

			// Badge Color
			array(
				'id'          => 'menu_item_color',
				'type'        => 'color',
				'title'       => __('Badge Color', '_themename'),
				'subtitle'    => __('Select a color for the badge.', '_themename'),
				'default'     => '#ff0000',
				'transparent' => false,
			),

			// Counter Number
			array(
				'id'          => 'menu_item_counter',
				'type'        => 'text',
				'title'       => __('Counter Number', '_themename'),
				'subtitle'    => __('Enter a counter number for the menu item.', '_themename'),
				'placeholder' => __('e.g. 99', '_themename'),
			),

			// Icon Type Image or Icon
			array(
				'id'          => 'menu_item_icon_type',
				'type'        => 'button_set',
				'title'       => __('Icon Type', '_themename'),
				'subtitle'    => __('Select the type of icon for the menu item.',
					'_themename'),
				'options'     => array(
					'image' => __('Image', '_themename'),
					'icon'  => __('Icon', '_themename'),
				),
				'default'     => 'icon',
			),

			// Svg Icon or Image Icon
			array(
				'id'          => 'image_icon',
				'type'        => 'media',
				'title'       => __('Icon', '_themename'),
				'subtitle'    => __('Upload an svg icon or image for the menu item.', '_themename'),
				'placeholder' => __('Upload an icon or image', '_themename'),
			),

			// Icon
			array(
				'id'          => 'menu_item_icon',
				'type'        => 'icon',
				'title'       => __('Icons', '_themename'),
				'subtitle'    => __('Select an icon for the menu item.', '_themename'),

			),


			// Icon Position
			array(
				'id'          => 'icon_position',
				'type'        => 'button_set',
				'title'       => __('Icon Position', '_themename'),
				'subtitle'    => __('Select the position of the icon.', '_themename'),
				'options'     => array(
					'left' => __('Before', '_themename'),
					'right'  => __('After', '_themename'),
				),
				'default'     => 'right',
			),


		)
	) );
}
