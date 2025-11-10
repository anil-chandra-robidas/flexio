<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

  //
  // Set a unique slug-like ID
  $prefix = '_saasiva_properties_options';

  //
  // Create a metabox
  CSF::createMetabox($prefix, array(
    'title'     => __('Item Options', '_themename'),
    'post_type' => 'properties',
    'data_type'          => 'unserialize',
  ));


  CSF::createSection($prefix, array(
    'title'  => esc_html__('Basic Information', '_themename'),
    'fields' => array(
      array(
        'id'    => 'feet_label',
        'type'  => 'text',
        'title' => __('Feet Label', '_themename'),
        'desc' => __('Enter feet label of this properties.', '_themename'),
        'default' => 'Sq Ft',
      ),

      array(
        'id'    => 'feet_number',
        'type'  => 'number',
        'title' => __('Feet', '_themename'),
        'desc' => __('How many feet (only digits) of this properties.', '_themename'),
        'default' => 480,
      ),
      array(
        'id'    => 'feet_icon',
        'type'  => 'icon',
        'title' => __('Feet Icon', '_themename'),
        'desc' => __('Choose feet icon of this properties.', '_themename'),
        'default' => 'far fa-check-square'
      ),
      array(
        'id'    => 'bathroom_label',
        'type'  => 'text',
        'title' => __('Bathroom Label', '_themename'),
        'desc' => __('Enter bathrooms label of this properties.', '_themename'),
        'default' => 'Bathrooms',
      ),
      array(
        'id'      => 'bathroom_number',
        'type'    => 'select',
        'title' => __('Bathroom Number', '_themename'),
        'desc' => __('How many bathroom (only digits) of this properties.', '_themename'),
        'default' => 2,
        'options' => _themename_get_list_range(0, 100),
      ),
      array(
        'id'    => 'bathroom_icon',
        'type'  => 'icon',
        'title' => __('Bathroom Icon', '_themename'),
        'desc' => __('Choose bathroom icon of this properties.', '_themename'),
        'default' => 'fas fa-toilet'
      ),
      array(
        'id'    => 'bedroom_label',
        'type'  => 'text',
        'title' => __('Bedroom Label', '_themename'),
        'desc' => __('Enter bedroom label of this properties.', '_themename'),
        'default' => 'Bedrooms',
      ),
      array(
        'id'      => 'bedroom_number',
        'type'    => 'select',
        'title' => wp_kses_data(__('Bedroom Number', '_themename')),
        'desc' => __('How many bedroom (only digits) of this properties', '_themename'),
        'default' => 2,
        'options' => _themename_get_list_range(0, 100),
      ),
      array(
        'id'    => 'bedroom_icon',
        'type'  => 'icon',
        'title' => __('Bedroom Icon', '_themename'),
        'desc' => __('Choose bedroom icon of this properties.', '_themename'),
        'default' => 'fas fa-bed'
      ),

      array(
        'id'      => 'garage_number',
        'type'    => 'text',
        'title' => __('Garage size', '_themename'),
        'desc' => __('Garage size. E.g. "2 auto" or "200 SqFt" or "45 m^2"', '_themename'),
        'default' => '200 SqFt',
      ),
      array(
        'id'    => 'garage_icon',
        'type'  => 'icon',
        'title' => __('Garage Icon', '_themename'),
        'desc' => __('Choose garage icon of this properties.', '_themename'),
        'default' => 'fas fa-parking'
      ),
      array(
        'id'      => 'availability_number',
        'type'    => 'text',
        'title' => __('Total Availability', '_themename'),
        'desc' => __('Availability total. E.g. "66 Available" or "200 Available" or "45 Available"', '_themename'),
        'default' => '66 Available',
      ),
      array(
        'id'    => 'availability_icon',
        'type'  => 'icon',
        'title' => __('Availability Icon', '_themename'),
        'desc' => __('Choose availability icon of this properties.', '_themename'),
        'default' => ''
      ),
      array(
        'id'    => 'property_price',
        'type'  => 'number',
        'title' => __('Price', '_themename'),
        'desc' => __('Enter the price of this properties.', '_themename'),
        'default' => 100,
      ),

    ),
  ));

  // CSF::createSection($prefix, array(
  //   'title'  => esc_html__('Price', '_themename'),
  //   'fields' => array(
  //     array(
  //       'id'    => 'properties_price',
  //       'type'  => 'number',
  //       'title' => 'Price',
  //     ),
  //   )
  // ));
}
