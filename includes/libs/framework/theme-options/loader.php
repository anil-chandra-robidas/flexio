<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
add_filter('csf_welcome_page', '__return_false');

if (!defined('CONSTANT_THEME_OPTIONS')) {
	define('CONSTANT_THEME_OPTIONS', CONSTANT_MODULES.'framework/theme-options/');
}

if (!defined('CONSTANT_THEME_OPTIONS_URL')) {
	define('CONSTANT_THEME_OPTIONS_URL', CONSTANT_MODULES_URL.'framework/theme-options/');
}


if (class_exists('CSF')) {
	$prefix = 'saasiva_framework';
	$args = array(
		'menu_title'         => 'Theme Options',
		'menu_slug'          => '_panelsubslug_options',
		'menu_type'          => 'submenu',
		'menu_parent'        => 'saasiva',
		'show_bar_menu'      => false,
		'show_in_customizer' => false,
		'show_reset_all'     => false, //Reset Button
		'show_search'        => true, //Search Field
		'framework_title'    => '_themename',
		'footer_text'        => __('All rights reserved by <a href="https://themecrave.com">ThemeCrave</a>', '_themename'),
		'theme'              => 'dark', // 'light' or 'dark'

	);
	CSF::createOptions($prefix, $args);
	require CONSTANT_THEME_OPTIONS.'options-file/general.php';
	require CONSTANT_THEME_OPTIONS.'options-file/header.php';
	require CONSTANT_THEME_OPTIONS.'options-file/footer.php';
	require CONSTANT_THEME_OPTIONS.'options-file/page-header.php';
	require CONSTANT_THEME_OPTIONS.'options-file/page.php';
	require CONSTANT_THEME_OPTIONS.'options-file/blog.php';
	require CONSTANT_THEME_OPTIONS.'options-file/blog-single.php';
	require CONSTANT_THEME_OPTIONS.'options-file/social-links.php';

	if (class_exists('WooCommerce')) {
		require CONSTANT_THEME_OPTIONS.'options-file/woocommerce.php';
	}
	require CONSTANT_THEME_OPTIONS.'options-file/error.php';
	require CONSTANT_THEME_OPTIONS.'options-file/custom_code.php';
	require CONSTANT_THEME_OPTIONS.'options-file/style.php';
	require CONSTANT_THEME_OPTIONS.'options-file/backup.php';
} else {
	add_action('admin_notices', function () {
		echo '<div class="error"><p>'.esc_html__('CSF Framework is not activated. Please install and activate it.', '_themename').'</p></div>';
	});
}

function _themename_options_enqueues()
{
	if (function_exists('get_current_screen')) {
		$screen = get_current_screen();
		if ($screen->base == 'theme-panel_page_panelsubslug_options') {
			wp_enqueue_style('bc-options', CONSTANT_THEME_OPTIONS_URL.'style.css', array(), CONSTANT_VERSION);
		}
		?>
		<?php
	}
}

//add_action('admin_enqueue_scripts', '_themename_options_enqueues');
