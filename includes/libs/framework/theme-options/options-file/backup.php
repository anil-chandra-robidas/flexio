<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}


CSF::createSection($prefix, array(
	'id'     => 'backups',
	'title'  => esc_html__('Backups', '_themename'),
	'icon'   => 'fa fa-database',
	'fields' => array(
		array(
			'type' => 'backup',
		),
	)
));

