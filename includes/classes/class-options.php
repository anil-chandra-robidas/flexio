<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Options
{
	static $_ThemeName_Options = NULL;
	private static $is_self_hooked = false;

	static function get($option_name, $default_value = '')
	{
		self::_themename_db();

		if (!empty(self::$_ThemeName_Options[$option_name])) {
			return self::$_ThemeName_Options[$option_name];
		} else {
			if (!empty($default_value)) {
				return $default_value;
			} else {
				return '';
			}
		}
	}

	static function update($option_name, $new_value)
	{
		self::$_ThemeName_Options[$option_name] = $new_value;
		self::save_option_key();
	}

	static function get_array($option_name, $default_value = array())
	{

		// check the default value to be array
		if (!is_array($default_value)) {
			_ThemeName_Notice::error(__FILE__, '_ThemeName_Options::get_array - $default_value is not an array!', $default_value);
			die;
		}

		self::_themename_db();

		// if we have a setting in the database and IT IS ARRAY
		if (!empty(self::$_ThemeName_Options[$option_name]) && is_array(self::$_ThemeName_Options[$option_name])) {
			return self::$_ThemeName_Options[$option_name];
		}

		// no setting or the setting is stored as a string
		return $default_value;
	}

	static function update_array($option_name, $new_value)
	{
		self::$_ThemeName_Options[$option_name] = $new_value;
		self::save_option_key();
	}

	static function get_option($optionName, $default_value = '')
	{
		return self::get($optionName, $default_value);
	}
	static function update_option($optionName, $newValue)
	{
		self::update($optionName, $newValue);
	}
	static function _themename_save_options()
	{
		update_option(CONSTANT_OPT_SETTINGS, self::$_ThemeName_Options);
	}
	static function save_option_key()
	{
		if (self::$is_self_hooked === false) {
			add_action('shutdown', array(__CLASS__, '_themename_save_options'));
			self::$is_self_hooked = true;
		}
	}
	static function &get_all_by_ref()
	{
		self::_themename_db();
		return self::$_ThemeName_Options;
	}
	static private function _themename_db()
	{
		if (is_null(self::$_ThemeName_Options)) {
			self::$_ThemeName_Options = get_option(CONSTANT_OPT_SETTINGS);
		}
	}
}
