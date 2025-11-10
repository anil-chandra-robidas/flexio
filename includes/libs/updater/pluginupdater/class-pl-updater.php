<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class API_Plugins_Updater
{

	private static $instance = null;

	public function init()
	{
		$this->init_hooks();
	}

	public function init_hooks()
	{

		if (defined('PL_UPDATER_LOAD')) {
			if (is_admin()) {

				$user = get_userdata(get_current_user_id());
				if ($user instanceof WP_User && in_array('administrator', (array) $user->roles)) {
					$update_pl_slug = isset($_GET['page']) ? $_GET['page'] : '_panelsubslug_plugins';
					if ('_panelsubslug_plugins' == $update_pl_slug) {
						add_action('admin_init', [$this, 'api_plugins_version_check']);
						add_action('admin_init', [$this, 'api_plugins_updates']);
						add_filter('plugins_api', [$this, 'api_plugins_updates_filter'], 10, 3);
					}
				}
				// add_filter('plugin_row_meta', array($this, 'plugin_row_meta'), 10, 3);
				global $pagenow;
				if (isset($pagenow) && $pagenow == 'plugins.php') {

					// add_action('init', [__CLASS__, '_themename_add_plugins_page_notices']);
				}
			}
		}
	}


	public static function get_instance()
	{
		if (null == self::$instance) {
			self::$instance = new self;
		}
		return self::$instance;
	}

	public function api_plugins_version_check()
	{
		if (defined('PL_UPDATER_LOAD')) {

			set_transient('_themename_pl_updates_latest_version', '1', 3 * DAY_IN_SECONDS);

			$response = _ThemeName_Remote_HTTP::get_page(PL_UPDATER_API . 'wp-json/wp/v2/api_updateplugins?per_page=100');

			if (false !== $response) {

				$response_data = json_decode($response, true);
				$registered_plugin_data = !empty($response_data) ? $response_data : [];
				$latest_version = [];

				foreach ($registered_plugin_data as $index => $plugin_data) {

					if (isset($plugin_data['status']) && $plugin_data['status'] == 'publish' && !empty($plugin_data['title']) && !empty($plugin_data['type']) && $plugin_data['type'] == 'api_updateplugins') {

						$latest_version[$plugin_data['plugin_id']] = array(
							'type' 	=> isset($plugin_data['plugin_type']) ? $plugin_data['plugin_type'] : '',
							'name' 	=> isset($plugin_data['title']) && !empty($plugin_data['title']) ? $plugin_data['title']['rendered'] : 'Unname Plugin',
							'id' 	=> isset($plugin_data['plugin_id']) ? $plugin_data['plugin_id'] : '',
							'slug' 	=> isset($plugin_data['plugin_slug']) ? $plugin_data['plugin_slug'] : '',
							'plugin' 	=> isset($plugin_data['plugin_id']) ? $plugin_data['plugin_id'] : '',
							'version' 	=> isset($plugin_data['plugin_version']) ? $plugin_data['plugin_version'] : '',
							'url' 	=> isset($plugin_data['plugin_url']) ? $plugin_data['plugin_url'] : '',
							'source' 	=> isset($plugin_data['attachment_plugins']) ? $plugin_data['attachment_plugins'] : '',
							'required' 	=> isset($plugin_data['plugin_required']) ? $plugin_data['plugin_required'] : '',
							'force_activation' 	=> isset($plugin_data['plugin_force_activation']) ? $plugin_data['plugin_force_activation'] : '',
							'force_deactivation' 	=> isset($plugin_data['plugin_force_deactivation']) ? $plugin_data['plugin_force_deactivation'] : '',
							'author_name' 	=> isset($plugin_data['api_author_name']) ? $plugin_data['api_author_name'] : '',
							'homepage' 	=> isset($plugin_data['api_homepage']) ? $plugin_data['api_homepage'] : '',
							'requires' 	=> isset($plugin_data['api_requires']) ? $plugin_data['api_requires'] : '',
							'tested' 	=> isset($plugin_data['api_tested']) ? $plugin_data['api_tested'] : '',
							'banners' 	=> isset($plugin_data['api_banners']) ? $plugin_data['api_banners'] : '',
							'description' 	=> isset($plugin_data['api_description']) ? $plugin_data['api_description'] : '',
							'changelog' 	=> isset($plugin_data['api_changelog']) ? $plugin_data['api_changelog'] : '',
							'installs' 	=> isset($plugin_data['active_installs']) ? $plugin_data['active_installs'] : '',
							'php' 	=> isset($plugin_data['php_version']) ? $plugin_data['php_version'] : '',
							'img' 	=> isset($plugin_data['api_thumg']) ? $plugin_data['api_thumg'] : ''
						);
					}
				}
				if (!empty($latest_version)) {
					$_themename_latest_version = get_transient('_themename_pl_updates_latest_version');
					if (false !== $_themename_latest_version) {
						_ThemeName_Options::update_option('plugin_pl_update_latest_version', json_encode($latest_version));
					}
				}
				return $latest_version;
			}
		}
		return false;
	}
	public function api_plugins_updates()
	{
		$get_latest_version = _ThemeName_Options::get_option('plugin_pl_update_latest_version');
		if (!$get_latest_version) {
			return;
		}
		$updated_version = [];
		$registered_plugin_data = json_decode($get_latest_version, true);

		if (!empty($registered_plugin_data)) {
			foreach ($registered_plugin_data as $plugin_file => $plugin_data) {
				if ($plugin_data['type'] == "external") {
					$updated_version[$plugin_data['id']] = array(
						'id' 	=> isset($plugin_data['id']) ? $plugin_data['id'] : '',
						'name' 	=> isset($plugin_data['name']) ? $plugin_data['name'] : '',
						'slug' 	=> isset($plugin_data['slug']) ? $plugin_data['slug'] : '',
						'plugin' 	=> isset($plugin_data['plugin']) ? $plugin_data['plugin'] : '',
						'version' 	=> isset($plugin_data['version']) ? $plugin_data['version'] : '',
						'url' 	=> isset($plugin_data['url']) ? $plugin_data['url'] : '',
						'source' 	=> isset($plugin_data['source']) ? $plugin_data['source'] : '',
						'img' 	=> isset($plugin_data['img']) ? $plugin_data['img'] : '',
					);
				}
			}
			_ThemeName_Options::update_option('plugin_latest_version', json_encode($updated_version));
			return $updated_version;
		}
		return false;
	}
	public function _themename_check_plugins_update()
	{
		$_themename_latest_version = get_transient('_themename_pl_updates_latest_version');
		if (false !== $_themename_latest_version) {

			add_filter(
				'pre_set_site_transient_update_plugins',
				function ($transient) {

					$latest_version = _ThemeName_Options::get_option('plugin_latest_version');
					if (!$latest_version) {
						return;
					}
					if (!empty($latest_version)) {
						foreach ($latest_version as $plugin_file => $plugin_data) {
							$transient->response[$plugin_data['id']] = (object) array(
								'id'          => $plugin_data['id'],
								'slug'        => $plugin_data['slug'],
								'plugin'      => $plugin_data['id'],
								'new_version' => $plugin_data['version'],
								'url'         => $plugin_data['url'],
								'package'     => self::package_url($plugin_data['slug'], $plugin_data['version'], $plugin_data['source']),
							);
						}
					}
					return $transient;
				}
			);
			//delete_site_transient('_themename_pl_updates_latest_version');
			//delete_site_transient('update_plugins');
		}
	}

	public static function package_url($plugin_slug = false, $version = false, $plugin_url = false)
	{
		return add_query_arg(
			array(
				'action'   => 'get_plugin_update',
				'plugin'   => $plugin_slug,
				'version'  => $version,
				'site_url' => urlencode(self::_themename_pl_get_site_url()),
			),
			$plugin_url
		);
	}

	public static function _themename_pl_get_site_url()
	{
		$urlParts = parse_url(site_url('/'));

		$site_url = $urlParts['host'] . $urlParts['path'];

		$site_url = preg_replace('#^https?://#', '', rtrim($site_url));

		$site_url = str_replace('www.', '', $site_url);

		return $site_url;
	}


	public function api_plugins_updates_filter($_data, $_action = '', $_args = null)
	{

		if ('plugin_information' !== $_action) {
			return $_data;
		}

		if (!isset($_args->slug)) {
			return $_data;
		}
		$registered_plugin_data = false;

		$latest_version = _ThemeName_Options::get_option('plugin_pl_update_latest_version');
		$get_laetst_versions = json_decode($latest_version, true);
		if (!$latest_version) {
			return $_data;
		}

		foreach ($get_laetst_versions as $plugin_file => $plugin_data) {
			if ($plugin_data['type'] == "external" && $plugin_data['description'] != '') {
				if ($plugin_data['slug'] === $_args->slug) {
					$registered_plugin_data = $plugin_data;
					break;
				}
			}
		}

		if (!$registered_plugin_data) {
			return $_data;
		}

		$_data = (object) array(
			'name' => isset($registered_plugin_data['name']) ? $registered_plugin_data['name'] : '',
			'version' => isset($registered_plugin_data['version']) ? $registered_plugin_data['version'] : '',
			'slug' => isset($registered_plugin_data['slug']) ? $registered_plugin_data['slug'] : '',
			'download_link' => isset($registered_plugin_data['source']) ? $registered_plugin_data['source'] : '',
			'tested' => isset($registered_plugin_data['tested']) ? $registered_plugin_data['tested'] : '',
			'requires' => isset($registered_plugin_data['requires']) ? $registered_plugin_data['requires'] : '',
			'last_updated' => isset($registered_plugin_data['version']) ? $registered_plugin_data['version'] : '',
			'homepage' => isset($registered_plugin_data['homepage']) ? $registered_plugin_data['homepage'] : '',
			'active_installs' => isset($registered_plugin_data['installs']) ? $registered_plugin_data['installs'] : '',
			'requires_php' => isset($registered_plugin_data['php']) ? $registered_plugin_data['php'] : '5.6',
			'ratings' => false,
			'rating' => 100,
			'num_ratings' => 5,
			'reviews' => true,
			'sections' => array(
				'description' => isset($registered_plugin_data['description']) ? $registered_plugin_data['description'] : '',
				'changelog' => isset($registered_plugin_data['changelog']) ? $registered_plugin_data['changelog'] : '',
			),
			'banners' => array(
				'low' => isset($registered_plugin_data['banners']) ? $registered_plugin_data['banners'] : '',
				'high' => isset($registered_plugin_data['banners']) ? $registered_plugin_data['banners'] : ''
			),
			'img' => isset($registered_plugin_data['img']) ? $registered_plugin_data['img'] : '',
			'external' => true
		);

		return $_data;
	}
	public function plugin_row_meta($plugin_meta, $plugin_file, $plugin_data)
	{
		$_themename_latest_version = get_transient('_themename_pl_updates_latest_version');
		if (false !== $_themename_latest_version) {
			$latest_version = _ThemeName_Options::get_option('plugin_latest_version');
			if (!$latest_version) {
				return;
			}
			if (!empty($latest_version)) {
				$registered_plugin_data = json_decode($latest_version, true);
				if (array_key_exists($plugin_file, $registered_plugin_data) && empty($plugin_data['update'])) {
					$updateVersion = $registered_plugin_data[$plugin_file]['version'];
					$current_version = _themename_get_plugins_current_versions($registered_plugin_data[$plugin_file]['plugin']);
					$updateVersionLabel = $updateVersion > $current_version ? 'version ' . $updateVersion . ' details' : '';
					$plugin_meta['view-details'] = sprintf(
						'<a href="%s" class="thickbox open-plugin-details-modal bc-plugins-view" aria-label="%s" data-title="%s">%s</a>',
						esc_url(network_admin_url('plugin-install.php?tab=plugin-information&plugin=' . $registered_plugin_data[$plugin_file]['slug'] . '&TB_iframe=true&width=600&height=550')),
						esc_attr(sprintf(__('More information about %s', '_themename'), $registered_plugin_data[$plugin_file]['name'])),
						esc_attr($registered_plugin_data[$plugin_file]['name']),
						'View details'
					);
					// if (!empty($updateVersion) && $updateVersion > $current_version) {
					// 	$plugin_meta['view-details'] = sprintf(
					// 		'<a href="%s" style="color:#ffffff; background:rgb(255,0,237);padding: 0 5px;">%s</a>',
					// 		esc_url(network_admin_url('admin.php?page=_panelsubslug_plugins')),
					// 		'Update ' . esc_attr($updateVersion) . ' now'
					// 	);
					// }
				}
				return $plugin_meta;
			}
		}

		return false;
	}
}
API_Plugins_Updater::get_instance()->init();
