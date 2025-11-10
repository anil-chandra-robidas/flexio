<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Required_Plugins
{
	static function api_plugins_list()
	{

		$latest_version = [];
		$pl_latest_version = _ThemeName_Options::get_option('plugin_pl_update_latest_version');
		if (!empty($pl_latest_version)) {
			$versions = json_decode($pl_latest_version, true);
			foreach ($versions as $version_id => $verinfo) {
				$plugin_type = "external";
				$required = 0;
				$force_activation = 0;
				$force_deactivation = 0;
				if (!empty($verinfo['required']) && $verinfo['required'] == 'yes') {
					$required = true;
				}
				if (!empty($verinfo['force_activation']) && $verinfo['force_activation'] == 'yes') {
					$force_activation = true;
				}
				if (
					!empty($verinfo['force_deactivation']) && $verinfo['force_deactivation'] == 'yes'
				) {
					$force_deactivation = true;
				}
				$plugin_name = !empty($verinfo['name']) ? $verinfo['name'] : 'Unname Plugins';
				$plugin_slug = !empty($verinfo['slug']) ? $verinfo['slug'] : '';
				$plugin_type = !empty($verinfo['type']) ? $verinfo['type'] : 'external';
				$plugin_img = !empty($verinfo['img']) ? $verinfo['img'] : '';
				if (!empty($verinfo['type']) && $verinfo['type'] == 'external') {
					$latest_version[] = [
						'name'               => $plugin_name,
						'slug'               => $plugin_slug,
						'source'             => $verinfo['source'],
						'version'            => $verinfo['version'],
						'required'           => $required,
						'force_activation'   => $force_deactivation,
						'force_deactivation' => $force_deactivation,
						'img'                => $plugin_img
					];
				} else {
					$latest_version[] = [
						'name'               => $plugin_name,
						'slug'               => $plugin_slug,
						'required'           => $required,
						'force_activation'   => $force_deactivation,
						'force_deactivation' => $force_deactivation,
						'img'                => $plugin_img
					];
				}
			}
		}
		return $latest_version;
	}
}
