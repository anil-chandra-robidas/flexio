<?php
CSF::createSection($prefix, array(
	'title'  => esc_html__('Social Link', '_themename'),
	'icon'   => 'fa fa-globe',
	'desc'   => esc_html__('This social profiles will display in your whole site.', '_themename'),
	'fields' => array(

		array(
			'id'           => 'social_links',
			'type'         => 'group',
			'title'        => esc_html__('Social links', '_themename'),
			'desc'         => esc_html__('This social profiles will display in your whole site.', '_themename'),
			'button_title' => esc_html__('Add New', '_themename'),
			'fields'       => array(

				array(
					'id'    => 'name',
					'type'  => 'text',
					'title' => esc_html__('Name', '_themename'),
				),
				array(
					'id'    => 'url',
					'type'  => 'text',
					'title' => esc_html__('Url', '_themename')
				),
				array(
					'id'    => 'icon',
					'type'  => 'icon',
					'title' => esc_html__('Icon', '_themename')
				)

			),

			'default' => array(
				array(
					'name' => esc_html__('Facebook', '_themename'),
					'url'  => esc_url('http://facebook.com'),
					'icon' => 'fab fa-facebook-f'
				),

				array(
					'name' => esc_html__('Twitter', '_themename'),
					'url'  => esc_url('http://twitter.com'),
					'icon' => 'fab fa-twitter'
				),

				array(
					'name' => esc_html__('Dribbble', '_themename'),
					'url'  => esc_url('http://dribbble.com'),
					'icon' => 'fab fa-dribbble'
				)

			),
			array(
				'type'    => 'notice',
				'class'   => 'info',
				'content' => esc_html__('This social profiles will display in your whole site.', '_themename'),
			),
		),
	)
));