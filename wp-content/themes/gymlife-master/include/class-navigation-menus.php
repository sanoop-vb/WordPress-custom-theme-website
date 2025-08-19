<?php
if (! defined('ABSPATH')) {
    exit;
}
class Navigation_Menus
{
    public function __construct()
    {
        add_action('init', array($this, 'register_my_menus'));
    }

    public function register_my_menus()
    {
        register_nav_menus(
            array(
                'header-menu' => __('Header Menu'),
                'footer-useful-links' => __('Footer useful links'),
                'mobile-menu' => __('Mobile Menu'),
                'footer-support-menu' => __('Footer support menu')
            )
        );
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Navigation_Menus();
        }
        return $instance;
    }
}
Navigation_Menus::init();
