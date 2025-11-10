<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

    //
    // Set a unique slug-like ID
    $prefix = '_saasiva_video_options';

    //
    // Create a metabox
    CSF::createMetabox($prefix, array(
        'title'     => __('Video Options', '_themename'),
        'post_type' => 'video',
    ));

    //
    // Create a section
    CSF::createSection($prefix, array(
        'fields' => array(
            array(
                'id'    => 'video_url',
                'type'  => 'text',
                'title' => 'Video URL',
                'desc'  => 'Enter the URL of the video (YouTube, Vimeo, etc.)',
            ),
        )
    ));
}
