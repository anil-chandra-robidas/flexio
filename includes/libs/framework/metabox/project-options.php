<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

    $prefix = '_saasiva_project_options';

    CSF::createMetabox($prefix, array(
        'title'     => __('Project Options', '_themename'),
        'post_type' => 'project',
        'tabs_type' => 'vertical',  // Make sidebar vertical tabs
    ));

    // Project Content Blocks
    CSF::createSection($prefix, array(
        'id'    => 'project_content_blocks_tab',
        'title' => 'Project Content Blocks',
        'fields' => array(
            array(
                'id'     => 'project_content_blocks',
                'type'   => 'repeater',
                'title'  => 'Project Content Blocks',
                'fields' => array(
                    array(
                        'id'    => 'block_heading',
                        'type'  => 'text',
                        'title' => 'Heading',
                        'default' => 'Tech Stack:',
                    ),
                    array(
                        'id'    => 'block_text',
                        'type'  => 'textarea',
                        'title' => 'Text',
                        'default' => 'Next.js, GraphQL, MongoDB, Tailwind, Vercel, Node.js',
                    ),
                ),
                'default' => array(
                    array(
                        'block_heading' => 'Problem:',
                        'block_text'    => 'Traditional CMS platforms were bloated and inflexible, leading to bottlenecks in high-frequency publishing workflows.',
                    ),
                    array(
                        'block_heading' => 'Tech Stack:',
                        'block_text'    => 'Next.js, GraphQL, MongoDB, Tailwind, Vercel, Node.js',
                    ),

                ),
            ),
        )
    ));

    // Project Share URLs
    CSF::createSection($prefix, array(
        'id'    => 'project_share_urls_tab',
        'title' => 'Project Share URLs',
        'fields' => array(
            array(
                'id'     => 'project_share_link',
                'type'   => 'repeater',
                'title'  => 'Project Share URL',
                'fields' => array(
                    array(
                        'id'    => 'platform_name',
                        'type'  => 'text',
                        'title' => 'Platform Name',
                        'default' => 'Github',
                    ),
                    array(
                        'id'    => 'platform_url',
                        'type'  => 'text',
                        'title' => 'Platform URL',
                        'default' => 'https://example.com/',
                    ),
                ),
                'default' => array(
                    array(
                        'platform_name' => 'Live Demo',
                        'platform_url'  => 'https://example.com/',
                    ),
                    array(
                        'platform_name' => 'Case Study',
                        'platform_url'  => 'https://example.com/',
                    ),
                    array(
                        'platform_name' => 'GitHub Repo',
                        'platform_url'  => 'https://example.com/',
                    ),
                ),
            ),
            array(
                'id'    => 'video_url',
                'type'  => 'text',
                'title' => __('Video URL', '_themename'),
                'default' => 'https://www.youtube.com/watch?v=XHOmBV4js_E',
            ),
        )
    ));

    // Project Logo 
    CSF::createSection($prefix, array(
        'title'  => esc_html__("Project Logo", "_themename"),
        'fields' => array(
            array(
                'id'    => 'project_logo',
                'type'  => 'media',
                'title' => __('Upload Project Logo', '_themename'),
            ),

            // Project Info Repeater
            array(
                'id'    => 'project_info',
                'type'  => 'repeater',
                'title' => __('Project Info', '_themename'),
                'fields' => array(
                    array(
                        'id'    => 'title',
                        'type'  => 'text',
                        'title' => __('Info Title', '_themename'),
                    ),
                    array(
                        'id'    => 'value',
                        'type'  => 'text',
                        'title' => __('Info Value', '_themename'),
                    ),
                ),
                'default' => array(
                    array(
                        'title'  => 'Client',
                        'value'  => 'Europa Agency',
                    ),
                    array(
                        'title'  => 'Date',
                        'value'  => '2024',
                    ),
                    array(
                        'title'  => 'Industry',
                        'value'  => 'Marketing & Advertising',
                    ),
                    array(
                        'title'  => 'Services',
                        'value'  => 'Frontend Development',
                    ),
                ),
            ),
        )
    ));

    CSF::createSection($prefix, array(
        'title' => esc_html__("Project Video", "_themename"),
        'fields' => array(
            array(
                'id' => 'external_video_url',
                'type' => 'text',
                'title' => esc_html__('Video URL', '_themename'),
                'desc' => esc_html__('Enter Video URL(Youtube and Vimeo) (or) Leave it to aply theme default.', '_themename'),
            ),
        )
    ));
}
