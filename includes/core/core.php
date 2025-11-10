<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Dashboard
{

	private static $instance = null;

	public function init()
	{
		$this->init_hooks();
	}

	public function init_hooks()
	{
		if (defined('CONSTANT_THEME')) {
			add_action('admin_enqueue_scripts', array($this, 'CONSTANT_ADMIN_dashboard_css_scripts'));
			add_action('admin_menu', array($this, '_themename_dashboard_menus'));
			add_action('admin_menu', array($this, '_themename_additional_links'), 50);
			add_action('wp_ajax__themename__integration', [$this, 'on_save_theme_integration']);
		}
	}

	public static function get_instance()
	{
		if (null == self::$instance) {
			self::$instance = new self;
		}
		return self::$instance;
	}

	public function CONSTANT_ADMIN_dashboard_css_scripts($hook_suffix)
	{
		wp_enqueue_style('theme_dashboard', CONSTANT_FRAMEWORK_FILE . '/core/assets/css/themedashboard.css', null, CONSTANT_VERSION);
		wp_enqueue_script('theme_dashboard', CONSTANT_FRAMEWORK_FILE . '/core/assets/js/themedashboard.js', array('jquery'), CONSTANT_VERSION, true);
		$localized_settings = [
			'ajax_url'  => admin_url('admin-ajax.php'),
			'nonce'  => wp_create_nonce("settings_nonce"),
		];
		wp_localize_script(
			'theme_dashboard',
			'themeDashboard',
			$localized_settings
		);
	}

	public function on_save_theme_integration()
	{

		if (!current_user_can('manage_options')) {
			return;
		}
		if (!wp_verify_nonce($_POST['nonce'], 'settings_nonce')) {
			die('-1');
		}

		if (!isset($_POST['fields'])) {
			return;
		}


		parse_str(sanitize_text_field($_POST['fields']), $settings);

		$new_settings = array(
			'mailchimp_api_key'         => sanitize_text_field($settings['mailchimp_api_key']),
		);

		_ThemeName_Options::update_option('integration', $new_settings);
		wp_send_json_success($settings);
	}
	public function _themename_dashboard_menus()
	{
		if (current_user_can('switch_themes')) {
			add_menu_page(_themename_get_string('admin_menu', 'admin_menu_page_title'), _themename_get_string('admin_menu', 'admin_menu_page'), 'edit_posts', 'saasiva', [$this, '_themename_dashboard_pages'], esc_url(CONSTANT_FRAMEWORK_FILE . '/core/assets/img/menu-logo.png'), '3.1');
			if (current_user_can('activate_plugins') && defined('PL_UPDATER_LOAD')) {
				add_submenu_page('saasiva', _themename_get_string('admin_menu', 'admin_menu_plugins_title'), _themename_get_string('admin_menu', 'admin_menu_plugins'), 'edit_posts', '_panelsubslug_plugins', [$this, '_themename_dashboard_pages'], 10);
			}
			if (defined('TH_UPDATER_LOAD')) {
				add_submenu_page('saasiva', _themename_get_string('admin_menu', 'admin_menu_update_title'), _themename_get_string('admin_menu', 'admin_menu_update'), 'edit_posts', '_panelsubslug_update_status', [$this, '_themename_dashboard_pages'], 10);
			}
			global $submenu;
//			$submenu['saasiva'][0][0] = _themename_get_string('admin_menu', 'admin_menu_welcome');
			if (
				isset($submenu['saasiva']) && in_array('saasiva', wp_list_pluck($submenu['saasiva'], 2))
			) {
				$submenu['saasiva'][0][0] = _themename_get_string('admin_menu', 'admin_menu_welcome');
			}
		}
	}

	public function _themename_dashboard_pages()
	{
		require_once(CONSTANT_FRAMEWORK . '/core/views/_welcome.php');
	}

	public function _themename_additional_links()
	{
		if (current_user_can('switch_themes')) {
			global $submenu;
			if (did_action('elementor/loaded') && function_exists('core_is_true')) {
				$submenu['saasiva'][30] = array('Widgets Settings', 'edit_posts', esc_url('admin.php?page=_panelsubslug_elementor'));
			}
			$submenu['saasiva'][40] = array('Setup Wizard', 'edit_posts', admin_url('themes.php?page=saasiva-setup'));
		}
	}
}
_ThemeName_Dashboard::get_instance()->init();
