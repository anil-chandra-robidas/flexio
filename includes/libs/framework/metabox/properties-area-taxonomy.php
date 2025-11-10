<?php
// Control core classes for avoid errors
if( class_exists( 'CSF' ) ) {

	//
	// Set a unique slug-like ID
	$prefix = 'properties_area_options';

	//
	// Create taxonomy options
	CSF::createTaxonomyOptions( $prefix, array(
		'taxonomy'  => 'properties_area',
		'data_type' => 'serialize', // The type of the database save options. `serialize` or `unserialize`
	) );

	//
	// Create a section
	CSF::createSection( $prefix, array(
		'fields' => array(

			// Icon Type
			array(
				'id'         => 'properties_area_icon_type',
				'type'       => 'select',
				'title'      => esc_html__( 'Icon Type', '_themename' ),
				'options'    => array(
					'font-icon' => esc_html__( 'Font Icon', '_themename' ),
					'image' => esc_html__( 'Image Icon', '_themename' ),
				)
			),

			// Icon
			array(
				'id'         => 'properties_area_icon',
				'type'       => 'icon',
				'title'      => esc_html__( 'Icon', '_themename' ),
				'default'    => 'fa fa-home',
				'dependency' => array(
					array( 'properties_area_icon_type', '==', 'font-icon' )
				)
			),

			// SVG Icon
			array(
				'id'         => 'properties_area_svg_icon',
				'type'       => 'media',
				'title'      => esc_html__( 'Image Icon', '_themename' ),
				'dependency' => array(
					array( 'properties_area_icon_type', '==', 'image' )
				)
			)

		)
	) );

}
