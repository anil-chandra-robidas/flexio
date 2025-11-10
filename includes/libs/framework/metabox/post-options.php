<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

	$prefix = '_saasiva_post_options';

	CSF::createMetabox($prefix, array(
		'title'     => __('Post Options', '_themename'),
		'post_type' => 'post',
		'tabs_type' => 'vertical',  // Make sidebar vertical tabs
	));

	// post video 
	CSF::createSection($prefix, array(
		'title'  => esc_html__("Post Video", "_themename"),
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
