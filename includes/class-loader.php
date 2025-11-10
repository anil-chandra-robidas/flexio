<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

final class Theme_Loader
{

    public static $instance = null;

    public static function get_instance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
            do_action('tc/loaded');
        }
        return self::$instance;
    }
    public function _themename_theme_load_check()
    {
        if (defined('CONSTANT_THEME')) {
            $this->_themename_theme_register_autoloader();
            add_action('after_setup_theme', [__CLASS__, '_themename_theme_setup']);
        }
    }
    public static function _themename_theme_setup()
    {

        $active_time = time();
        $_themename_version = _ThemeName_Options::get_option('_themename_version');
        $_themename_time = _ThemeName_Options::get_option('_themename_installed_time');
        $_themename_success = _ThemeName_Options::get_option('theme_success');
        if (!$_themename_version) {
            _ThemeName_Options::update('_themename_version', CONSTANT_VERSION);
        } else {
            if ($_themename_version != CONSTANT_VERSION) {
                _ThemeName_Options::update_option('_themename_version', CONSTANT_VERSION);
            }
        }
        if (!$_themename_time) {
            _ThemeName_Options::update('_themename_installed_time', $active_time);
        } else {
            _ThemeName_Options::update('_themename_installed_time', $active_time);
        }

        if (!$_themename_success) {
            _ThemeName_Options::update('theme_success', 'unsuccess');
        }
    }
    private function _themename_theme_hooks()
    {
        $this->_themename_theme_load_check();
    }
    private function __construct()
    {
        $this->_themename_theme_hooks();
    }
    private function _themename_theme_register_autoloader()
    {
        require_once CONSTANT_FRAMEWORK . '/classes/loader.php';
	    require_once CONSTANT_FRAMEWORK . '/core/loader.php';
	    require_once CONSTANT_FRAMEWORK . '/libs/loader.php';
	    require_once CONSTANT_FRAMEWORK . '/mega-menu/mega-menu-walker.php';
	    require_once CONSTANT_FRAMEWORK . '/classes/theme-helper.php';
	    require_once CONSTANT_FRAMEWORK . '/classes/walker-comment.php';
	    require_once CONSTANT_FRAMEWORK . '/customizer.php';
	    require_once CONSTANT_FRAMEWORK . '/theme-filter.php';
	    require_once CONSTANT_FRAMEWORK . '/theme-actions.php';
    }
}

if (defined("CONSTANT_THEME")) {
    Theme_Loader::get_instance();
}
