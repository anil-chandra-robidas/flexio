<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

function _themename_get_string($key1, $key2)
{
	return _ThemeName_Utils::_themename_get_string($key1, $key2);
}
function _themename_get_plugins_current_versions($slug)
{
	return _ThemeName_Utils::_themename_get_plugins_current_versions($slug);
}

function _themename_get_plugins_update_versions($slug)
{
	return _ThemeName_Utils::_themename_get_plugins_update_versions($slug);
}

function _themename_get_plugins_versions_icons($slug)
{
	return _ThemeName_Utils::_themename_get_plugins_versions_icons($slug);
}

function _themename_get_sidebar($sidebar_name, $default)
{
	return _ThemeName_Utils::_themename_get_sidebar($sidebar_name, $default);
}

function _themename_get_the_id()
{
	return _ThemeName_Utils::_themename_get_the_id();
}

function _themename_db_latest_version()
{
	return _ThemeName_Utils::_themename_db_latest_version();
}
function _themename_bodies_classes($classes)
{
	return _ThemeName_Utils::_themename_bodies_classes($classes);
}
add_filter('body_class', '_themename_bodies_classes');
function _themename_array_merge($a1, $a2)
{
	for ($i = 1; $i < func_num_args(); $i++) {
		$arg = func_get_arg($i);
		if (is_array($arg) && count($arg) > 0) {
			foreach ($arg as $k => $v) {
				$a1[$k] = $v;
			}
		}
	}
	return $a1;
}
function _themename_get_list_range($from = 1, $to = 2, $prepend_inherit = false)
{
	$list = array();
	for ($i = $from; $i <= $to; $i++) {
		$list[$i] = $i;
	}
	return $prepend_inherit
		? _themename_array_merge(array('inherit' => esc_html__('Inherit', '_themename')), $list)
		: $list;
}
