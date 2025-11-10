<?php
// Control core classes for avoid errors
if( class_exists( 'CSF' ) ) {

	//
	// Create a widget 1
	//
	CSF::createWidget( 'fc_social_links_widget', array(
		'title'       => __('Social Links', '_themename'),
		'classname'   => 'bc-widget-social-links',
		'description' => __('Place the Social Links widget in the sidebar.', '_themename'),
		'fields'      => array(

			array(
				'id'      => 'title',
				'type'    => 'text',
				'title'   => 'Title',
			),

			array(
				'id'      => 'show_social_links',
				'type'    => 'switcher',
				'title'   => __('Show Social Links', '_themename'),
			),
		)
	) );

	//
	// Front-end display of widget
	// Attention: This function named considering above widget base id.
	if (!function_exists('fc_social_links_widget')) {
		function fc_social_links_widget($args, $instance)
		{

			echo wp_kses_post($args['before_widget']);

			$socialLinks = saasiva_option('social_links');

			if (!empty($instance['title'])) {
				echo wp_kses_post($args['before_title']).apply_filters('widget_title', $instance['title']).wp_kses_post($args['after_title']);
			}

			if (isset($instance['show_social_links']) && $instance['show_social_links']) {
				if (is_array($socialLinks) && !empty($socialLinks)) {
					echo '<ul class="bc-footer-social-links">';
					foreach ($socialLinks as $link) {
						echo '<li title="'.esc_attr($link['name']).'">';
						echo '<a href="'.esc_url($link['url']).'" target="_blank" rel="noopener noreferrer">';
						echo '<i class="'.esc_attr($link['icon']).'"></i>';
						echo '</a>';
						echo '</li>';
					}
					echo '</ul>';
				}
			}

			echowp_kses_post($args['after_widget']);

		}
	}
}
