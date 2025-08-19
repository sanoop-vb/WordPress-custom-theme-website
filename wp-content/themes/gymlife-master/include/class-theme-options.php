<?php
if (! defined('ABSPATH')) {
    exit;
}
class Theme_Options
{


    public function __construct()
    {
        add_action('after_setup_theme', array($this, 'acf_add_options_page'));
    }
    public function acf_add_options_page()
    {
        acf_add_options_page(array(
            'page_title'    => 'Theme General Settings',
            'menu_title'    => 'Theme Settings',
            'menu_slug'     => 'theme-general-settings',
            'capability'    => 'edit_posts',
            'redirect'      => false
        ));
    }
    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Theme_Options();
        }
        return $instance;
    }
}
Theme_Options::init();
