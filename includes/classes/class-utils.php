<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Utils
{
	static function _themename_get_string($key1, $key2)
	{
		$string = _ThemeName_Config::_themename_localize_string();
		return $string[$key1][$key2];
	}
	static function _themename_get_plugins_current_versions($slug)
	{
		$plugin_updates = get_site_transient('update_plugins');
		$version = '';
		if (!empty($plugin_updates)) {
			$version = isset($plugin_updates->checked[$slug]) ? $plugin_updates->checked[$slug] : '';
		}
		return $version;
	}

	static function _themename_get_plugins_update_versions($slug)
	{
		$plugin_updates = get_site_transient('update_plugins');
		$up_version = '';
		if (!empty($plugin_updates)) {
			$up_version = isset($plugin_updates->response[$slug]->new_version) ? $plugin_updates->response[$slug]->new_version : '';
		}
		return $up_version;
	}

	static function _themename_get_plugins_versions_icons($slug)
	{
		$plugin_updates = get_site_transient('update_plugins');
		$icon = '';
		if (!empty($plugin_updates)) {
			$icon = isset($plugin_updates->no_update[$slug]->icons) ? isset($plugin_updates->no_update[$slug]->icons['2x']) ? $plugin_updates->no_update[$slug]->icons['2x'] : '' : '';
		}
		return $icon;
	}

	static function _themename_get_sidebar($sidebar_name, $default)
	{
		echo '<div class="blog-sidebar">';
		if (is_active_sidebar($sidebar_name)) {
			dynamic_sidebar($sidebar_name);
		} elseif ($sidebar_name == 0) {

			if (is_active_sidebar($default)) {
				dynamic_sidebar($default);
			} else {
				echo '<p class="sidebar-info">' . esc_html__(
					'Please select a sidebar from theme option (or) Leave empty to aply theme default.',
					'_themename'
				) . '</p>';
			}
		}
		echo '</div>';
	}
	static function _themename_get_the_id()
	{
		if (is_home() || is_archive() || is_search() || is_404()) {
			$id = get_option('page_for_posts');
			return $id;
		} else {
			global $wp_query;

			// $id = (0 == get_the_ID() || NULL == get_the_ID()) ? $wp_query->post->ID : get_the_ID();
			$id = (0 == get_the_ID() || null == get_the_ID()) ? get_the_ID() : get_the_ID();
			return $id;
		}
	}
	static function _themename_th_animate_animation()
	{
		return array(
			'no-animation'       => esc_html('No Animation', '_themename'),
			'flash'              => esc_html('flash', '_themename'),
			'pulse'              => esc_html('pulse', '_themename'),
			'rubberBand'         => esc_html('rubberBand', '_themename'),
			'shake'              => esc_html('shake', '_themename'),
			'swing'              => esc_html('swing', '_themename'),
			'tada'               => esc_html('tada', '_themename'),
			'wobble'             => esc_html('wobble', '_themename'),
			'jello'              => esc_html('jello', '_themename'),
			'bounceIn'           => esc_html('bounceIn', '_themename'),
			'bounceInDown'       => esc_html('bounceInDown', '_themename'),
			'bounceInUp'         => esc_html('bounceInUp', '_themename'),
			'bounceOut'          => esc_html('bounceOut', '_themename'),
			'bounceOutDown'      => esc_html('bounceOutDown', '_themename'),
			'bounceOutLeft'      => esc_html('bounceOutLeft', '_themename'),
			'bounceOutRight'     => esc_html('bounceOutRight', '_themename'),
			'bounceOutUp'        => esc_html('bounceOutUp', '_themename'),
			'fadeIn'             => esc_html('fadeIn', '_themename'),
			'fadeInDown'         => esc_html('fadeInDown', '_themename'),
			'fadeInDownBig'      => esc_html('fadeInDownBig', '_themename'),
			'fadeInLeft'         => esc_html('fadeInLeft', '_themename'),
			'fadeInLeftBig'      => esc_html('fadeInLeftBig', '_themename'),
			'fadeInRightBig'     => esc_html('fadeInRightBig', '_themename'),
			'fadeInUp'           => esc_html('fadeInUp', '_themename'),
			'fadeInUpBig'        => esc_html('fadeInUpBig', '_themename'),
			'fadeOut'            => esc_html('fadeOut', '_themename'),
			'fadeOutDown'        => esc_html('fadeOutDown', '_themename'),
			'fadeOutDownBig'     => esc_html('fadeOutDownBig', '_themename'),
			'fadeOutLeft'        => esc_html('fadeOutLeft', '_themename'),
			'fadeOutLeftBig'     => esc_html('fadeOutLeftBig', '_themename'),
			'fadeOutRightBig'    => esc_html('fadeOutRightBig', '_themename'),
			'fadeOutUp'          => esc_html('fadeOutUp', '_themename'),
			'fadeOutUpBig'       => esc_html('fadeOutUpBig', '_themename'),
			'flip'               => esc_html('flip', '_themename'),
			'flipInX'            => esc_html('flipInX', '_themename'),
			'flipInY'            => esc_html('flipInY', '_themename'),
			'flipOutX'           => esc_html('flipOutX', '_themename'),
			'flipOutY'           => esc_html('flipOutY', '_themename'),
			'fadeOutDown'        => esc_html('fadeOutDown', '_themename'),
			'lightSpeedIn'       => esc_html('lightSpeedIn', '_themename'),
			'lightSpeedOut'      => esc_html('lightSpeedOut', '_themename'),
			'rotateIn'           => esc_html('rotateIn', '_themename'),
			'rotateInDownLeft'   => esc_html('rotateInDownLeft', '_themename'),
			'rotateInDownRight'  => esc_html('rotateInDownRight', '_themename'),
			'rotateInUpLeft'     => esc_html('rotateInUpLeft', '_themename'),
			'rotateInUpRight'    => esc_html('rotateInUpRight', '_themename'),
			'rotateOut'          => esc_html('rotateOut', '_themename'),
			'rotateOutDownLeft'  => esc_html('rotateOutDownLeft', '_themename'),
			'rotateOutDownRight' => esc_html('rotateOutDownRight', '_themename'),
			'rotateOutUpLeft'    => esc_html('rotateOutUpLeft', '_themename'),
			'rotateOutUpRight'   => esc_html('rotateOutUpRight', '_themename'),
			'slideInUp'          => esc_html('slideInUp', '_themename'),
			'slideInDown'        => esc_html('slideInDown', '_themename'),
			'slideInLeft'        => esc_html('slideInLeft', '_themename'),
			'slideInRight'       => esc_html('slideInRight', '_themename'),
			'slideOutUp'         => esc_html('slideOutUp', '_themename'),
			'slideOutDown'       => esc_html('slideOutDown', '_themename'),
			'slideOutLeft'       => esc_html('slideOutLeft', '_themename'),
			'slideOutRight'      => esc_html('slideOutRight', '_themename'),
			'zoomIn'             => esc_html('zoomIn', '_themename'),
			'zoomInDown'         => esc_html('zoomInDown', '_themename'),
			'zoomInLeft'         => esc_html('zoomInLeft', '_themename'),
			'zoomInRight'        => esc_html('zoomInRight', '_themename'),
			'zoomInUp'           => esc_html('zoomInUp', '_themename'),
			'zoomOut'            => esc_html('zoomOut', '_themename'),
			'zoomOutDown'        => esc_html('zoomOutDown', '_themename'),
			'zoomOutLeft'        => esc_html('zoomOutLeft', '_themename'),
			'zoomOutUp'          => esc_html('zoomOutUp', '_themename'),
			'hinge'              => esc_html('hinge', '_themename'),
			'rollIn'             => esc_html('rollIn', '_themename'),
			'rollOut'            => esc_html('rollOut', '_themename')
		);
	}

	static function _themename_db_latest_version()
	{
		$latest_db_version = '';
		$latest_version = _ThemeName_Options::get_option('theme_update_latest_version');
		if (!empty($latest_version)) {
			$latest_version = json_decode($latest_version, true);

			$latest_version_keys = array_keys($latest_version);
			if (is_array($latest_version_keys) && count($latest_version_keys)) {
				$latest_db_version = $latest_version_keys[0];
			}
		}
		echo '<span class="theme_update_version">' . $latest_db_version . '</span>';
	}
	static function _themename_bodies_classes($classes)
	{
		$id = get_the_id();
		$current_theme = 'bc-theme--' . _themename_option('current_theme_style');
		$classes[] = $current_theme;
		if (is_multi_author()) {
			$classes[] = 'group-blog';
		}
		if (class_exists('WooCommerce')) {
			if (is_shop()) {
				$shop_page_id = wc_get_page_id('shop');
				$classes[] = 'bc-main-shop-page';
				$classes[] = 'bc-main-shop-page-' . $shop_page_id;
			} elseif (is_product_category()) {
				$classes[] = 'bc-main-shop-category';
			} elseif (is_cart()) {
				$classes[] = 'bc-main-shop-cart';
			} elseif (is_checkout()) {
				$classes[] = 'bc-main-shop-checkout';
			} elseif (is_product()) {
				$classes[] = 'bc-main-shop-single';
			} elseif (is_account_page()) {
				$classes[] = 'bc-main-shop-account';
			}
		}
		if (is_home() || is_singular('post') || is_archive() || is_search()) {
			if (is_singular('post')) {
				$classes[] = 'bc-blog-single';
			} else if (is_page() || is_singular()) {
				$classes[] = 'bc-page';
			}
		}
		if (is_single() || is_page()) {
			global $post;
			$slug = sanitize_html_class($post->post_name);
			$classes[] = $slug;
		}
		return $classes;
	}
}
