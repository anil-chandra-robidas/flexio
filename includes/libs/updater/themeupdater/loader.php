<?php
if (!defined("TH_UPDATER_LOAD")) {
  define("TH_UPDATER_LOAD", 'theme_updater_loading');
}

if (!defined('TH_UPDATER_VERSION')) {
  define('TH_UPDATER_VERSION', '1.0.0');
}

if (!defined('TH_UPDATER_PATH')) {
  define('TH_UPDATER_PATH', CONSTANT_MODULES . 'updater/themeupdater/');
}

if (!defined('TH_UPDATER_PATH_URL')) {
  define('TH_UPDATER_PATH_URL', CONSTANT_MODULES_URL . 'updater/themeupdater/');
}

if (!defined('TH_UPDATER_ASSETS')) {
  define('TH_UPDATER_ASSETS', TH_UPDATER_PATH_URL . 'assets/');
}

if (!defined('TH_UPDATER_CSS')) {
  define('TH_UPDATER_CSS', TH_UPDATER_ASSETS . 'css/');
}

if (!defined('TH_UPDATER_JS')) {
  define('TH_UPDATER_JS', TH_UPDATER_ASSETS . 'js/');
}

if (!defined('TH_UPDATER_IMG')) {
  define('TH_UPDATER_IMG', TH_UPDATER_ASSETS . 'images/');
}

if (!defined('THEME_UPDATER_API')) {
  define('THEME_UPDATER_API', 'https://api.themecrave.com/'); //https://api.themecrave.com/
}

function _themename_update_views()
{
  require_once(TH_UPDATER_PATH . 'view/_update-status.php');
}
/**
 * Disable automate update
 */
add_filter('auto_update_theme', function ($update, $item) {
  if (!empty($item) && is_object($item) && !empty($item->theme) && ('_themename' === $item->theme)) {
    return false;
  }
  return $update;
}, 999, 2);
add_action(
  'upgrader_process_complete',
  function ($upgrader, $data) {

    if ($data['action'] == 'update' && $data['type'] == 'theme') {

      // clear flag to update theme
      delete_transient('_themename_update_theme_' . CONSTANT_THEME);

      // clear flag to update theme to latest version
      delete_transient('_themename_update_theme_latest_version_' . CONSTANT_THEME);

      // clear flag to update theme to specific version
      delete_transient('_themename_update_theme_to_version_' . CONSTANT_THEME);

      // clear flag to update to a specific version
      _ThemeName_Options::update_option('theme_update_to_version', '');
      ob_start();
?>

    <script>
      window.onload = (event) => {
        setTimeout(function() {
          jQuery('.plugins-install').trigger('click');
        }, 1000);
      }
    </script>

    <?php
      echo ob_get_clean();
    }
  },
  10,
  2
);

add_action('current_screen', function () {
  $current_screen = get_current_screen();

  if ('update-core' === $current_screen->id && isset($_REQUEST['update_theme'])) {

    add_action('admin_head', function () {

      $theme_name = $_REQUEST['update_theme'];

      ob_start();
    ?>

      <script>
        jQuery(window).ready(function() {
          'use strict';

          var $formUpgradeThemes = jQuery('form[name="upgrade-themes"]');
          if ($formUpgradeThemes.length) {
            var $input = $formUpgradeThemes.find('input[type="checkbox"][value="<?php echo esc_js($theme_name) ?>"]');
            if ($input.length) {
              $input.attr('checked', true);
              $formUpgradeThemes.submit();
            }
          }
        });
      </script>

<?php
      echo ob_get_clean();
    });
  }
});

require_once TH_UPDATER_PATH . 'class-theme-updater.php';
