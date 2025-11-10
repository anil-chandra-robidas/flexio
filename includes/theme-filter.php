<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
/*
* Theme Options global functions
* @package _themename
 * @developer _themename Teams
 */
if (!function_exists('_themename_option')) {
	function _themename_option($option_key, $option_default = '')
	{
		$value = '';
		$options = get_option('saasiva_framework');
		$value = (isset($options[$option_key])) ? $options[$option_key] : $option_default;
		return $value;
	}
}


/**
 * Get the current post ID
 *
 * @return int
 */
if (!function_exists('_themename_meta_option')) {
	function _themename_meta_option($id, $meta_key, $meta_default = '', $option_key = '', $option_default = '')
	{
		$value = '';

		$meta = get_post_meta($id, '_saasiva_page_options', true);

		// Step 1: Get from meta
		$value = (isset($meta[$meta_key]) && null !== $meta[$meta_key]) ? $meta[$meta_key] : $meta_default;

		// Step 2: Fallback to theme option if meta is 'default' or empty
		if (($value === 'default' || $value === '') && !empty($option_key)) {
			if (is_array($option_key)) {
				// Support nested keys like ['page_header_layout', 'page_header']
				$option = _themename_option($option_key[0], []);
				$value = isset($option[$option_key[1]]) ? $option[$option_key[1]] : $option_default;
			} else {
				// Flat key
				$value = _themename_option($option_key, $option_default);
			}
		}

		return $value;
	}
}


/*
 * Get multi meta value
 * @param int $id Post ID
 * @param string $meta_key Meta key to retrieve
 */
if (!function_exists('_themename_get_multi_meta_value')) {
	function _themename_get_multi_meta_value($id, $meta_key, $meta_default = '', $meta_show_key = '', $meta_show_default = 'default', $themeoption_show_key = '', $themeoption_show_default = '', $option_key = '', $option_default = '')
	{

		$meta = get_post_meta($id, 'tc_metadata', true);
		$value = (isset($meta[$meta_key]) && null != $meta[$meta_key]) ? $meta[$meta_key] : $meta_default;
		if (('default' == $value || '' == $value) && !empty($option_key)) {
			$value = _themename_option($option_key, $option_default);
		}
		$showMeta = _themename_meta_option(_themename_get_the_id(), $meta_show_key, '');
		$showOption = _themename_option($themeoption_show_key, '');
		if (isset($meta_show_key) && !empty($meta_show_key) && isset($showOption) && !empty($showOption)) {
			if (('show' == $showMeta)) {
				if (('default' == $value || '' == $value || '[]' == $value) && !empty($option_key)) {
					$value = _themename_option($option_key, $option_default);
				} else {
					$value = $value;
				}
			} else {
				if (('hide' != $showMeta)) {
					$value = _themename_option($option_key, $option_default);
				}
			}
		}


		return $value;
	}
}