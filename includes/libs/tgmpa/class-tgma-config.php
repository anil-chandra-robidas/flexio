<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class _ThemeName_Tgmpa_Config
{

	private static $instance = null;
	protected static $utils = null;

	public function init()
	{
		$this->init_hooks();
	}

	public function init_hooks()
	{
		add_action('tgmpa_register', [$this, 'register_required_plugins']);
		//add_action( 'tgmpa_admin_menu_args', [$this, '_fprefix_tgmpa_admin_menu_args'] );
	}

	static function get_instance()
	{
		if (null == self::$instance) {
			self::$instance = new self;
		}
		return self::$instance;
	}
	function register_required_plugins()
	{
		$config = array(
			'domain' => '_themename',
			'default_path' => '',
			'parent_slug'  => 'themes.php',
			'menu' => '_fprefix_plugin',
			'has_notices' => false,
			'is_automatic' => false,
			'message' => '',
			'strings' => array(
				'page_title'                      => esc_html__('Install Required Plugins', '_themename'),
				'menu_title'                      => esc_html__('Install Plugins', '_themename'),
				'installing'                      => esc_html__('Installing Plugin: %s', '_themename'),
				'oops'                            => esc_html__('Something went wrong with the plugin API.', '_themename'),
				'notice_can_install_required'     => esc_html__('The theme requires the following plugin(s): %1$s.', '_themename'),
				'notice_can_install_recommended'  => esc_html__('The theme recommends the following plugin(s): %1$s.', '_themename'),
				'notice_cannot_install'           => esc_html__('Sorry, but you do not have the correct permissions to install the %s plugin(s). Contact the administrator of this site for help on getting the plugin installed.', '_themename'),
				'notice_can_activate_required'    => esc_html__('The following required plugin(s) is currently inactive: %1$s.', '_themename'),
				'notice_can_activate_recommended' => esc_html__('The following recommended plugin(s) is currently inactive: %1$s.', '_themename'),
				'notice_cannot_activate'          => esc_html__('Sorry, but you do not have the correct permissions to activate the %s plugin(s). Contact the administrator of this site for help on getting the plugin activated.', '_themename'),
				'notice_ask_to_update'            => esc_html__('The following plugin(s) needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', '_themename'),
				'notice_cannot_update'            => esc_html__('Sorry, but you do not have the correct permissions to update the %s plugin(s). Contact the administrator of this site for help on getting the plugin updated.', '_themename'),
				'install_link'                    => esc_html__('Go to plugin instalation', '_themename'),
				'activate_link'                   => esc_html__('Go to plugin activation panel', '_themename'),
				'return'                          => esc_html__('Return to _themename plugins panel', '_themename'),
				'plugin_activated'                => esc_html__('Plugin activated successfully.', '_themename'),
				'complete'                        => esc_html__('All plugins installed and activated successfully. %s', '_themename'),
				'nag_type'                        => esc_html__('updated', '_themename')
			)
		);

		tgmpa(_ThemeName_Required_Plugins::api_plugins_list(), $config);
	}
	public function _fprefix_tgmpa_admin_menu_args($args)
	{
		$args['parent_slug'] = '_themename';
		$args['position'] = 40;
		return $args;
	}
}
_ThemeName_Tgmpa_Config::get_instance()->init();