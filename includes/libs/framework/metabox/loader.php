<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
add_filter('csf_welcome_page', '__return_false');

if (!defined('CONSTANT_METABOX')) {
	define('CONSTANT_METABOX', CONSTANT_MODULES . 'framework/metabox/');
}

if (!defined('CONSTANT_METABOX_URL')) {
	define('CONSTANT_METABOX_URL', CONSTANT_MODULES_URL . 'framework/metabox/');
}

// Control core classes for avoid errors
if (class_exists('CSF')) {
	require CONSTANT_METABOX . 'menu-options.php';
	require CONSTANT_METABOX . 'page-options.php';
	require CONSTANT_METABOX . 'post-options.php';
	require CONSTANT_METABOX . 'product-options.php';
	require CONSTANT_METABOX . 'project-options.php';
	require CONSTANT_METABOX . 'service-options.php';
	require CONSTANT_METABOX . 'video-options.php';
	require CONSTANT_METABOX . 'team-options.php';
	require CONSTANT_METABOX . 'properties-options.php';
	require CONSTANT_METABOX . 'archive-template-option.php';
	require CONSTANT_METABOX . 'properties-area-taxonomy.php';
}

add_action('admin_enqueue_scripts', '_themename_metabox_enqueue');
function _themename_metabox_enqueue($hook_suffix)
{
	global $current_screen;
	if ($current_screen && isset($current_screen->post_type)) {
		$post_type = $current_screen->post_type;
		if ($post_type === 'properties') {
			wp_enqueue_style('bc-properties-metabox', CONSTANT_METABOX_URL . '/assets/propertise-style.css');
		}
	}
}
