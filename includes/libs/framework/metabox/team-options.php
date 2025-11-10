<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

  //
  // Set a unique slug-like ID
  $prefix = '_saasiva_team_options';

  //
  // Create a metabox
  CSF::createMetabox($prefix, array(
    'title'     => __('Team Options', '_themename'),
    'post_type' => 'team',
  ));

  //
  // Social Media Section
  CSF::createSection($prefix, array(
    'title'  => esc_html__('Social Media', '_themename'),
    'fields' => array(
      array(
        'id'      => 'team_social_media_list',
        'type'    => 'repeater',
        'title'   => __('Social Media', '_themename'),
        'fields'  => array(

          array(
            'id'      => 'social_name',
            'type'    => 'select',
            'title'   => __('Social Platform', '_themename'),
            'options' => array(
              'facebook'  => 'Facebook',
              'twitter'   => 'Twitter',
              'linkedin'  => 'LinkedIn',
              'instagram' => 'Instagram',
              'youtube'   => 'YouTube',
              'custom'    => 'Custom',
            ),
            'default' => 'facebook',
          ),

          array(
            'id'    => 'social_url',
            'type'  => 'text',
            'title' => __('Profile URL', '_themename'),
            'placeholder' => __('https://facebook.com/username', '_themename'),
          ),

          array(
            'id'    => 'social_icon',
            'type'  => 'icon',
            'title' => __('Icon', '_themename'),
            'desc'  => __('Choose an icon for the platform (optional)', '_themename'),
          ),

        ),
        'default' => array(
          array(
            'social_name' => 'facebook',
            'social_url'  => 'https://facebook.com/',
            'social_icon' => 'fab fa-facebook-f',
          ),
          array(
            'social_name' => 'twitter',
            'social_url'  => 'https://twitter.com/',
            'social_icon' => 'fab fa-twitter',
          ),
          array(
            'social_name' => 'linkedin',
            'social_url'  => 'https://linkedin.com/',
            'social_icon' => 'fab fa-linkedin-in',
          ),
        ),
      ),
    ),
  ));

  // Designation Section
  CSF::createSection($prefix, array(
    'title'  => esc_html__('Designation', '_themename'),
    'fields' => array(
      array(
        'id'    => 'team_designation',
        'type'  => 'text',
        'title' => __('Designation', '_themename'),
        'desc'  => __('Enter the team member designation (e.g., Developer, Designer)', '_themename'),
      ),
    ),
  ));
}
