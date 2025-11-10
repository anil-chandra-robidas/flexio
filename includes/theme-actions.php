<?php
/**
 * Return to Top Button
 *
 * @package _themename
 * @developer _themename Teams
 */
function _themename_return_to_top()
{
	$backtotop = _themename_option('back_to_top_switch');
	if (!$backtotop) {
		return;
	}
	?>
	<div class="bc-scroll-top progress-done">
		<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
			<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
			      style="transition: stroke-dashoffset 10ms linear 0s;
                        stroke-dasharray: 307.919px, 307.919px;
                        stroke-dashoffset: 71.1186px;"></path>
		</svg>
		<div class="bc-scroll-top-icon">
			<svg
				xmlns="http://www.w3.org/2000/svg"
				aria-hidden="true"
				role="img"
				width="1em"
				height="1em"
				viewBox="0 0 24 24"
				data-icon="mdi:arrow-up"
				class="iconify iconify--mdi">
				<path
					fill="currentColor"
					d="M13 20h-2V8l-5.5 5.5l-1.42-1.42L12 4.16l7.92 7.92l-1.42 1.42L13 8v12Z"></path>
			</svg>
		</div>
	</div>
	<?php
}

add_action('_themename_after_page_content', '_themename_return_to_top');
add_action('tc_footer_after', '_themename_return_to_top');


/**
 * Add custom classes to the body element.
 *
 * @param array $classes Existing body classes.
 * @return array Modified body classes.
 */
function _themename_body_classes($classes)
{
	// Adds a class of hfeed to non-singular pages.
	if (! is_singular()) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if (! is_active_sidebar('main-sidebar')) {
		$classes[] = 'no-sidebar';
	}

	// Canvas Header Layout
	$header_layout = _themename_option('header_layout', 'default');
	$blog_crave_bg = _themename_option('blog_enable_crave_background', false);
	$blog_single_crave_bg = _themename_option('blog_single_enable_crave_background', false);
	$shop_crave_bg = _themename_option('shop_enable_crave_background', false);
	$meta  = get_post_meta(get_the_ID(), '_saasiva_page_options',  true);

	$meta_header_type = isset($meta['meta_header_type']) ? $meta['meta_header_type'] : '';

	if ($meta_header_type) {
		$layout = $meta['meta_header_layout'];
	} else {
		$layout = $header_layout;
	}


	if (
		($blog_crave_bg && is_home() && !is_front_page()) || ($blog_single_crave_bg && is_singular()) ||
		($shop_crave_bg && CONSTANT_WOOCOMMERCE_IS_ACTIVE && (is_shop() || is_singular('product') || is_product_category() || is_product_tag()))
	) {
		$classes[] = 'crave-bg';
	}


	return $classes;
}
add_filter('body_class', '_themename_body_classes');


function _themename_admin_body_classes()
{
	$screen = get_current_screen();
	$classes = ' ranbir-applications ';
	$latest_db_version = '';
	$latest_version = _ThemeName_Options::get_option('theme_update_latest_version');

	if (!empty($latest_version)) {
		$latest_version = json_decode($latest_version, true);

		$latest_version_keys = array_keys($latest_version);
		if (is_array($latest_version_keys) && count($latest_version_keys)) {
			$latest_db_version = true;
		}
	}

	if ($latest_db_version) {
		$classes .= ' bc-update-theme ';
	}
	if ($screen && $screen->id === 'page') {
		$classes .= ' tc-page-metabox ';
	}
	if ($screen && $screen->id === 'post') {
		$classes .= ' tc-post-metabox ';
	}

	wp_update_plugins();

	$_themename_tgma_obj = TGM_Plugin_Activation::$instance;
	$_themename_tgma_plugins = $_themename_tgma_obj->plugins;
	if (!empty($_themename_tgma_plugins)) {
		foreach ($_themename_tgma_plugins as $_key => $_themename_tgmp_plugin) {
			$current_version = _themename_get_plugins_current_versions($_themename_tgmp_plugin['file_path']);
			$update_version = $_themename_tgmp_plugin['version'];
			if (!empty($update_version)) {
				if (version_compare($current_version, $update_version, '<')) {
					$classes .= ' bc-update-plugins';
					break;
				}
			}
		}
	}
	return $classes;
}

add_filter('admin_body_class', '_themename_admin_body_classes');

function get_mega_menu(): array
{
	$profiles = array();

	// Define the default option
	$profiles[''] = __('None', '_themename');

	$mega_menus = get_posts(array(
		'post_type' => 'themecrave-template',
		'posts_per_page' => -1,
		'meta_query' => array(
			array(
				'key'       => 'template_type',
				'value'     => 'mega-menu',
				'compare'   => '='
			)
		)
	));

	if ($mega_menus) {
		foreach ($mega_menus as $menu) {
			$profiles[$menu->ID] = $menu->post_title;
		}
	}

	return $profiles;

}

