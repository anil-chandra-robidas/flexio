<?php

/**
 * @package _themename
 * @developer _themename Teams
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (!defined('IMPORTER_DIR')) {
	define('IMPORTER_DIR', CONSTANT_MODULES . 'importer/');
}

if (!defined('IMPORTER_DIR_URL')) {
	define('IMPORTER_DIR_URL', CONSTANT_MODULES_URL . 'importer/');
}
require_once IMPORTER_DIR . 'vendor/autoload.php';

if (! class_exists('\WP_Importer')) {
	require ABSPATH . '/wp-admin/includes/class-wp-importer.php';
}
require_once IMPORTER_DIR . 'importer/WPImporterLogger.php';
require_once IMPORTER_DIR . 'importer/WPImporterLoggerCLI.php';
require_once IMPORTER_DIR . 'importer/WXRImportInfo.php';
require_once IMPORTER_DIR . 'importer/WXRImporter.php';
require_once IMPORTER_DIR . 'importer/Importer.php';
require_once IMPORTER_DIR . 'class-merlin.php';
require_once IMPORTER_DIR . 'merlin-filters.php';

$wizard = new Merlin(

	$config = array(
		'directory'            => 'libs/importer',
		// Location / directory where Merlin WP is placed in your theme.
		'merlin_url'           => 'saasiva-setup',
		// The wp-admin page slug where Merlin WP loads.
		'parent_slug'          => '_themename',
		// The wp-admin parent page slug for the admin menu item.
		'capability'           => 'manage_options',
		// The capability required for this menu to be displayed to the user.
		'child_action_btn_url' => 'https://codex.wordpress.org/child_themes',
		// URL for the 'child-action-link'.
		'dev_mode'             => true,
		// Enable development mode for testing.
		'license_step'         => true,
		// EDD license activation step.
		'license_required'     => false,
		// Require the license activation step.
		'license_help_url'     => '',
		// URL for the 'license-tooltip'.
		'edd_remote_api_url'   => '',
		// EDD_Theme_Updater_Admin remote_api_url.
		'edd_item_name'        => '_themename',
		// EDD_Theme_Updater_Admin item_name.
		'edd_theme_slug'       => '_themename',
		// EDD_Theme_Updater_Admin item_slug.
		'ready_big_button_url' => home_url('/'),
		// Link for the big button on the ready step.
	),
	$strings = array(
		'admin-menu'          => esc_html__('Setup Wizard', '_themename'),

		/* translators: 1: Title Tag 2: Theme Name 3: Closing Title Tag */
		'title%s%s%s%s'       => esc_html__('%1$s%2$s Themes &lsaquo; Theme Setup: %3$s%4$s', '_themename'),
		'return-to-dashboard' => esc_html__('Return to the dashboard', '_themename'),
		'ignore'              => esc_html__('Disable this wizard', '_themename'),

		'btn-skip'                 => esc_html__('Skip', '_themename'),
		'btn-next'                 => esc_html__('Next', '_themename'),
		'btn-start'                => esc_html__('Start', '_themename'),
		'btn-no'                   => esc_html__('Cancel', '_themename'),
		'btn-plugins-install'      => esc_html__('Install', '_themename'),
		'btn-child-install'        => esc_html__('Install', '_themename'),
		'btn-content-install'      => esc_html__('Install', '_themename'),
		'btn-import'               => esc_html__('Import', '_themename'),
		'btn-license-activate'     => esc_html__('Activate', '_themename'),
		'btn-license-skip'         => esc_html__('Later', '_themename'),

		/* translators: Theme Name */
		'license-header'         => esc_html__('Activate Theme', '_themename'),
		'license-header2'         => esc_html__('Activate Your Theme', '_themename'),
		'license-header%s'         => esc_html__('Activate %s', '_themename'),
		/* translators: Theme Name */
		'license-header-success%s' => esc_html__('%s is Activated', '_themename'),
		/* translators: Theme Name */
		'license%s'                => esc_html__('Enter your license key to enable remote updates and theme support.', '_themename'),
		'license-label'            => esc_html__('License key', '_themename'),
		'license-success%s'        => esc_html__('The theme is already registered, so you can go to the next step!', '_themename'),
		'license-json-success%s'   => esc_html__('Your theme is activated! Remote updates and theme support are enabled.', '_themename'),
		'license-tooltip'          => esc_html__('Need help?', '_themename'),

		/* translators: Theme Name */
		'welcome-header%s'         => esc_html__('Welcome to %s', '_themename'),
		'welcome-header-success%s' => esc_html__('Hi. Welcome back', '_themename'),
		'welcome%s'                => esc_html__('This wizard will set up your theme, install plugins, and import content. It is optional & should take only a few minutes.', '_themename'),
		'welcome-success%s'        => esc_html__('You may have already run this theme setup wizard. If you would like to proceed anyway, click on the "Start" button below.', '_themename'),

		'child-header'         => esc_html__('Install Child Theme', '_themename'),
		'child-header-success' => esc_html__('You\'re good to go!', '_themename'),
		'child'                => esc_html__('Let\'s build & activate a child theme so you may easily make theme changes.', '_themename'),
		'child-success%s'      => esc_html__('Your child theme has already been installed and is now activated, if it wasn\'t already.', '_themename'),
		'child-action-link'    => esc_html__('Learn about child themes', '_themename'),
		'child-json-success%s' => esc_html__('Awesome. Your child theme has already been installed and is now activated.', '_themename'),
		'child-json-already%s' => esc_html__('Awesome. Your child theme has been created and is now activated.', '_themename'),

		'plugins-header'         => esc_html__('Install Plugins', '_themename'),
		'plugins-header-success' => esc_html__('You\'re up to speed!', '_themename'),
		'plugins'                => esc_html__('Let\'s install some essential WordPress plugins to get your site up to speed.', '_themename'),
		'plugins-success%s'      => esc_html__('The required WordPress plugins are all installed and up to date. Press "Next" to continue the setup wizard.', '_themename'),
		'plugins-action-link'    => esc_html__('Advanced', '_themename'),

		'import-header'      => esc_html__('Import Content', '_themename'),
		'import'             => esc_html__('Let\'s import content to your website, to help you get familiar with the theme.', '_themename'),
		'import-action-link' => esc_html__('Advanced', '_themename'),

		'ready-header'      => esc_html__('You\'re Ready!', '_themename'),

		/* translators: Theme Author */
		'ready%s'           => esc_html__('Your theme has been all set up. Enjoy your new theme by %s.', '_themename'),
		'ready-action-link' => esc_html__('Extras', '_themename'),
		'ready-big-button'  => esc_html__('View your website', '_themename'),
		'ready-link-1'      => sprintf('<a href="%1$s" target="_blank">%2$s</a>', 'https://themeforest.net/user/gptheme/', esc_html__('5 Star For Project Genesis', '_themename')),
		'ready-link-2'      => sprintf('<a href="%1$s" target="_blank">%2$s</a>', 'https://gptheme.com/support', esc_html__('Get GP Theme Support', '_themename')),
	)
);
