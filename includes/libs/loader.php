<?php
require_once CONSTANT_MODULES . 'updater/themeupdater/loader.php';
require_once CONSTANT_MODULES . 'updater/pluginupdater/loader.php';

add_action('after_setup_theme', 'load_theme_options');
function load_theme_options()
{
	require_once CONSTANT_MODULES . 'framework/theme-options/loader.php';
	require_once CONSTANT_MODULES . 'framework/metabox/loader.php';
	require_once CONSTANT_MODULES . '/tgmpa/class-tgm-plugin-activation.php';
	require_once CONSTANT_MODULES . '/tgmpa/class-tgma-config.php';
	require_once CONSTANT_MODULES . 'importer/loader.php';
}
