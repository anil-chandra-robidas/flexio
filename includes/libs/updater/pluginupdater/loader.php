<?php
if (!defined("PL_UPDATER_LOAD")) {
  define("PL_UPDATER_LOAD", 'plugin_updater_loading');
}

if (!defined('PL_UPDATER_VERSION')) {
  define('PL_UPDATER_VERSION', '1.0.0');
}

if (!defined('PL_UPDATER')) {
  define('PL_UPDATER', CONSTANT_MODULES . 'updater/pluginupdater/');
}

if (!defined('PL_UPDATER_URL')) {
  define('PL_UPDATER_URL', CONSTANT_MODULES_URL . 'updater/pluginupdater/');
}

if (!defined('PL_UPDATER_ASSETS')) {
  define('PL_UPDATER_ASSETS', PL_UPDATER_URL . 'assets/');
}

if (!defined('PL_UPDATER_CSS')) {
  define('PL_UPDATER_CSS', PL_UPDATER_ASSETS . 'css/');
}

if (!defined('PL_UPDATER_JS')) {
  define('PL_UPDATER_JS', PL_UPDATER_ASSETS . 'js/');
}

if (!defined('PL_UPDATER_IMG')) {
  define('PL_UPDATER_IMG', PL_UPDATER_ASSETS . 'images/');
}


if (!defined('PL_UPDATER_API')) {
  define('PL_UPDATER_API', 'https://api.themecrave.com/'); //https://api.themecrave.com/
}

function api_plugin_update_views()
{
  require_once(PL_UPDATER . 'view/_plugins_view.php');
}

require_once PL_UPDATER . 'class-plugins.php';
require_once PL_UPDATER . 'class-pl-updater.php';
