<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class _themename_theme_updater
{

	private static $instance = null;

	public function init()
	{
		$this->init_hooks();
	}

	public function init_hooks()
	{

		if (defined('TH_UPDATER_LOAD')) {
			if (is_admin()) {
				$user = get_userdata(get_current_user_id());
				if ($user instanceof WP_User && in_array('administrator', (array) $user->roles)) {
					add_action('admin_init', [$this, '_themename_check_theme_version']);
					$update_slug = isset($_GET['page']) ? $_GET['page'] : '_panelsubslug_update_status';
					if ('_panelsubslug_update_status' == $update_slug) {
						//add_action('admin_init', [__CLASS__, '_themename_theme_version_check']);
					}
				}

				add_action('admin_enqueue_scripts', [$this, '_themename_updater_enqueue_scripts']);
				add_action('wp_ajax__themename_change_theme_version', [$this, 'on_change_theme_version']);
				add_action('wp_ajax_nopriv__themename_change_theme_version', [$this, 'on_change_theme_version']);

				add_action('wp_ajax__themename_check_latest_version', [$this, 'on_check_theme_latest_version']);
				add_action('wp_ajax_nopriv__themename_check_latest_version', [$this, 'on_check_theme_latest_version']);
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

	function _themename_updater_enqueue_scripts()
	{
		wp_enqueue_style('_themename_theme_update', TH_UPDATER_CSS . 'updater.css', null, TH_UPDATER_VERSION);
		wp_enqueue_script('_themename_theme_update', TH_UPDATER_JS . 'updater.js', array('jquery'), TH_UPDATER_VERSION, true);
		$localized_settings_configure = [
			'ajax_url'  => admin_url('admin-ajax.php?_themename_theme_name=' . CONSTANT_THEME . '&v=' . CONSTANT_VERSION),
			'_themename_nonce'  => wp_create_nonce("bc-update"),
		];
		wp_localize_script(
			'_themename_theme_update',
			'updateSetting',
			$localized_settings_configure
		);
	}

	public function on_change_theme_version()
	{
		$version = $_POST['version'];
		$url = $_POST['url'];

		$reply = array();

		if (!isset($version) || !isset($url)) {
			$reply['errors'][] = 'Invalid data';
		} else {

			set_transient('_themename_update_theme_to_version_' . CONSTANT_THEME, 1, 10);

			$version = str_replace([CONSTANT_THEME, '-', ' '], '', $version);

			_ThemeName_Options::update_option('theme_update_to_version', json_encode(array($version => $url)));

			add_filter('pre_set_site_transient_update_themes', function ($transient) {

				$theme_slug = get_option('stylesheet');
				$to_version = _ThemeName_Options::get_option('theme_update_to_version');

				if (!empty($to_version)) {
					$args = array();
					$to_version = json_decode($to_version, true);
					$to_version_keys = array_keys($to_version);
					if (is_array($to_version_keys) && count($to_version_keys)) {
						$to_version_serial = $to_version_keys[0];
						$to_version_url = $to_version[$to_version_serial];

						$transient->response[$theme_slug] = array(
							'theme'       => $theme_slug,
							'new_version' => $to_version_serial,
							'url' => THEME_UPDATER_API . CONSTANT_THEME,
							'clear_destination' => true,
							'package'     => add_query_arg($args, $to_version_url),
						);
					}
				}

				return $transient;
			});
			delete_site_transient('update_themes');
		}

		die(json_encode($reply));
	}

	public static function _themename_theme_version_check()
	{

		set_transient('_themename_update_theme_' . CONSTANT_THEME, '1', 3 * DAY_IN_SECONDS);

		_ThemeName_Options::update_option('theme_update_latest_version', '');
		_ThemeName_Options::update_option('theme_update_versions', '');

		$response = _ThemeName_Remote_HTTP::get_page(THEME_UPDATER_API . 'wp-json/wp/v2/media?search=.zip');

		if (false !== $response) {
			$zip_resources = json_decode($response, true);
			$latest_version = [];
			$versions = [];

			usort($zip_resources, function ($val_1, $val_2) {
				$val_1 = trim(str_replace([CONSTANT_THEME, " "], "", $val_1['title']['rendered']));
				$val_2 = trim(str_replace([CONSTANT_THEME, " "], "", $val_2['title']['rendered']));
				return version_compare($val_2, $val_1);
			});

			foreach ($zip_resources as $index => $zip_resource) {
				if (!empty($zip_resource['title']['rendered']) && !empty($zip_resource['source_url']) && false !== strpos($zip_resource['title']['rendered'], CONSTANT_THEME)) {
					$current_version = trim(str_replace([CONSTANT_THEME, " "], "", $zip_resource['title']['rendered']));

					if (0 === $index) {
						$latest_version = array(
							$current_version => $zip_resource['source_url']
						);
					}
					$versions[] = array(
						$current_version => $zip_resource['source_url']
					);
				}
			}
			if (!empty($versions)) {
				_ThemeName_Options::update_option('theme_update_latest_version', json_encode($latest_version));
				_ThemeName_Options::update_option('theme_update_versions', json_encode($versions));

				if (!empty($latest_version) && is_array($latest_version) && count($latest_version)) {
					$latest_version_keys = array_keys($latest_version);
					if (is_array($latest_version_keys) && count($latest_version_keys)) {
						$latest_version_serial = $latest_version_keys[0];

						if (1 == version_compare($latest_version_serial, CONSTANT_VERSION)) {

							set_transient('_themename_update_theme_latest_version_' . CONSTANT_THEME, 1);

							add_filter('pre_set_site_transient_update_themes', function ($transient) {

								$latest_version = _ThemeName_Options::get_option('theme_update_latest_version');
								if (!empty($latest_version)) {
									$args = array();
									$latest_version = json_decode($latest_version, true);

									$latest_version_keys = array_keys($latest_version);
									if (is_array($latest_version_keys) && count($latest_version_keys)) {
										$latest_version_serial = $latest_version_keys[0];
										$latest_version_url = $latest_version[$latest_version_serial];
										$theme_slug = get_template();

										$transient->response[$theme_slug] = array(
											'theme' => $theme_slug,
											'new_version' => $latest_version_serial,
											'url' => THEME_UPDATER_API . CONSTANT_THEME,
											'clear_destination' => true,
											'package' => add_query_arg($args, $latest_version_url),
										);
									}
								}

								return $transient;
							});
							delete_site_transient('update_themes');
						} elseif (0 == version_compare($latest_version_serial, CONSTANT_VERSION)) {
							// clear flag to update theme to the latest version when updating theme and Composer via FTP
							delete_transient('_themename_update_theme_latest_version_' . CONSTANT_THEME);
						}
					}
				}
			}
			return $versions;
		}

		return false;
	}

	public function _themename_check_theme_version()
	{
		if (is_admin()) {
			$value = get_transient('_themename_update_theme_' . CONSTANT_THEME);
			if (false === $value) {
				self::_themename_theme_version_check();
			} else {
				$_themename_theme_update_to_version = get_transient('_themename_update_theme_to_version_' . CONSTANT_THEME);
				if (
					false !== $_themename_theme_update_to_version
				) {
					$theme_update_to_version = _ThemeName_Options::get_option('theme_update_to_version');

					if (!empty($theme_update_to_version)) {

						add_filter('pre_set_site_transient_update_themes', function ($transient) {

							$theme_slug = get_option('stylesheet');
							$to_version = _ThemeName_Options::get_option('theme_update_to_version');

							if (!empty($to_version)) {
								$args = array();
								$to_version = json_decode($to_version, true);
								$to_version_keys = array_keys($to_version);
								if (is_array($to_version_keys) && count($to_version_keys)) {
									$to_version_serial = $to_version_keys[0];
									$to_version_url = $to_version[$to_version_serial];

									$transient->response[$theme_slug] = array(
										'theme'       => $theme_slug,
										'new_version' => $to_version_serial,
										'url' => THEME_UPDATER_API . CONSTANT_THEME,
										'clear_destination' => true,
										'package'     => add_query_arg($args, $to_version_url),
									);
								}
							}

							return $transient;
						});
						delete_site_transient('update_themes');
					}
				} else {

					$_themename_theme_update_latest_version = get_transient('_themename_update_theme_latest_version_' . CONSTANT_THEME);

					if (false !== $_themename_theme_update_latest_version) {

						add_filter('pre_set_site_transient_update_themes', function ($transient) {

							$latest_version = _ThemeName_Options::get_option('theme_update_latest_version');
							if (!empty($latest_version)) {
								$args = array();
								$latest_version = json_decode($latest_version, true);

								$latest_version_keys = array_keys($latest_version);
								if (is_array($latest_version_keys) && count($latest_version_keys)) {
									$latest_version_serial = $latest_version_keys[0];
									$latest_version_url = $latest_version[$latest_version_serial];
									$theme_slug = get_template();

									$transient->response[$theme_slug] = array(
										'theme' => $theme_slug,
										'new_version' => $latest_version_serial,
										'url' => THEME_UPDATER_API . CONSTANT_THEME,
										'clear_destination' => true,
										'package' => add_query_arg($args, $latest_version_url),
									);
								}
							}

							return $transient;
						});
						delete_site_transient('update_themes');
					}
				}
			}
		}
	}
	public function on_check_theme_latest_version()
	{
		self::_themename_theme_version_check();
		wp_send_json(true);
		die();
	}
}
_themename_theme_updater::get_instance()->init();
