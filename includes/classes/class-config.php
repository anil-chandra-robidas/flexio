<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Config
{

	private static $instance = null;

	private static $dismissed_pointers;

	public function init() {}

	public function init_hooks() {}

	static function get_instance()
	{
		if (null == self::$instance) {
			self::$instance = new self;
		}
		return self::$instance;
	}

	static function _themename_localize_string()
	{
		return array(
			'general' => [
				'ok' => __('Ok', '_themename'),
				'not_ok' => __('Not Ok', '_themename'),
			],
			'admin_menu' => [
				'admin_menu_page' => __('Theme Panel', '_themename'),
				'admin_menu_page_title' => __('Theme Panel', '_themename'),
				'admin_menu_welcome' => __('Welcome', '_themename'),
				'admin_menu_system' => __('System Status', '_themename'),
				'admin_menu_system_title' => __('System Status', '_themename'),
				'admin_menu_demo' => __('Pre Build', '_themename'),
				'admin_menu_demo_title' => __('Pre Build Website', '_themename'),
				'admin_menu_active' => __('Active Theme', '_themename'),
				'admin_menu_active_title' => __('Active Theme', '_themename'),
				'admin_menu_doc' => __('Documentation', '_themename'),
				'admin_menu_support' => __('Support Center', '_themename'),
				'admin_menu_option' => __('Theme Option', '_themename'),
				'admin_menu_option_title' => __('Theme Option', '_themename'),
				'admin_menu_plugins' => __('Plugins', '_themename'),
				'admin_menu_plugins_title' => __('Plugins', '_themename'),
				'admin_menu_update' => __('Updates', '_themename'),
				'admin_menu_update_title' => __('Update Theme', '_themename'),
				'admin_menu_integration' => __('Integration', '_themename'),
				'admin_menu_integration_title' => __('Integration', '_themename'),
				'admin_menu_settings' => __('Settings', '_themename'),
				'admin_menu_settings_title' => __('Theme Settings', '_themename'),
				'admin_menu_img_clean' => __('Unused Image', '_themename'),
				'admin_menu_img_clean_title' => __('Remove Unused Images', '_themename'),
			],
			'wp' => [
				'system_themewpen' => __('WordPress Environment', '_themename'),
				'home_url' => __('Home URL', '_themename'),
				'site_url' => __('Site URL', '_themename'),
				'wp_version' => __('WP Version', '_themename'),
				'wp_db' => __('WP DB', '_themename'),
				'wp_db_prefix' => __('WP DB Prefix', '_themename'),
				'wp_multisite' => __('WP Multisite', '_themename'),
				'wp_memory_limit' => __('WP Memory Limit', '_themename'),
				'wp_memory_limit_status' => __('WP Memory Limit Status', '_themename'),
				'wp_debug' => __('WP Debug', '_themename'),
				'wp_db_version' => __('MySQL Version', '_themename'),
			],
			'php' => [
				'system_phpcong' => __('PHP Configuration', '_themename'),
				'system_server' => __('Server Software', '_themename'),
				'system_phpver' => __('PHP Version', '_themename'),
				'system_phpver_installed' => __('Installed PHP Version', '_themename'),
				'system_phpms' => __('PHP Post Maximum Size', '_themename'),
				'system_phptimelimit' => __('PHP Time Limit', '_themename'),
				'system_phptimelimit_full' => __('Maximum Execution Time Limit', '_themename'),
				'system_phpinputver' => __('PHP Max Input Vars', '_themename'),
				'system_phpiml' => __('PHP Memory Limit', '_themename'),
				'system_phpus' => __('PHP Upload Max Size', '_themename'),
				'system_phpextention' => __('PHP Extentions', '_themename'),
				'system_php_mbstring' => __('Mbstring', '_themename'),
				'system_php_gdlibrary' => __('GD library', '_themename'),
				'system_php_curl' => __('Curl', '_themename'),
				'system_php_session' => __('Session', '_themename'),
				'system_php_url_fopen' => __('URL Fopen', '_themename'),
				'system_php_openssl' => __('SSL', '_themename'),
			],
			'theme' => [
				'system_themeinfo' => __('Theme Information', '_themename'),
				'system_themename' => __('Theme Name', '_themename'),
				'system_themeversion' => __('Theme Version', '_themename'),
				'system_themedbversion' => __('Theme DB Version', '_themename'),
			],
			'options_tab' => [
				'tab_welcome' => __('Welcome', '_themename'),
				'tab_system_status' => __('System Status', '_themename'),
				'tab_plugins' => __('Plugins', '_themename'),
				'tab_theme_options' => __('Theme Options', '_themename'),
				'tab_demo' => __('Pre Build', '_themename'),
				'tab_active' => __('Active Theme', '_themename'),
				'tab_update_status' => __('Update', '_themename'),
				'tab_integration' => __('Integration', '_themename'),
				'tab_settings' => __('Settings', '_themename'),
				'tab_cleanup' => __('Unused Image', '_themename'),
			],
			'active_licence' => [
				'active_licence_title' => sprintf(__('Welcome to %s!', '_themename'), CONSTANT_THEME),
				'active_licence_subtitle' => sprintf(__('Thank you for purchasing %s. If you need help or have any suggestions, please contact us via Support Forum.', '_themename'), CONSTANT_THEME),
			]
		);
	}
	public function is_active($hook_suffix)
	{
		if (!$this->args['selector'] || !$this->args['description']) {
			return false;
		}

		if (!$this->args['active_callback']) {
			return true;
		}

		if (!call_user_func($this->args['active_callback'], $hook_suffix)) {
			return false;
		}

		// Populate dismissed pointers list only once.
		if (null === self::$dismissed_pointers) {
			// Use array_flip() for more performant lookup.
			self::$dismissed_pointers = array_flip(explode(',', (string) get_user_meta(get_current_user_id(), 'dismissed_wp_pointers', true)));
		}

		return !isset(self::$dismissed_pointers[$this->slug]);
	}
}
//_ThemeName_Config::get_instance()->init();