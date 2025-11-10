<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

    //
    // Set a unique slug-like ID
    $prefix = '_saasiva_service_options';

    //
    // Create a metabox
    CSF::createMetabox($prefix, array(
        'title'     => __('Service Options', '_themename'),
        'post_type' => 'service',
    ));


    // Service List
    CSF::createSection($prefix, array(
        'title'  => esc_html__('Lists', '_themename'),
        'fields' => array(
            array(
                'id'        => 'service_text_list',
                'type'      => 'repeater',
                'title'     => 'Service List',
                'fields'    => array(

                    array(
                        'id'    => 'service_text',
                        'type'  => 'text',
                        'title' => __('Text', '_themename'),
                    ),


                ),
                // Comment reason after remove data from backend and save but this data automatically generate
                // 'default'   => array(
                //     array(
                //         'service_text' => 'UX flows and wireframes',
                //     ),

                //     array(
                //         'service_text' => 'UI systems & scalable components',
                //     ),
                //     array(
                //         'service_text' => 'Mobile-first and desktop app layouts',
                //     ),
                //     array(
                //         'service_text' => 'Handoff-ready files for developers',
                //     ),
                // )
            ),
        )
    ));
    CSF::createSection($prefix, array(
        'title'  => esc_html__('Media', '_themename'),
        'fields' => array(
            array(
                'id'    => 'service_brand_logo',
                'type'  => 'media',
                'title' => 'Brand Logo',
            ),
        )
    ));
}
