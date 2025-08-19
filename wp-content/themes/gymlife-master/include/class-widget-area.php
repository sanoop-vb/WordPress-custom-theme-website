<?php
if (! defined('ABSPATH')) {
    exit;
}
class Widget_Area
{

    public function __construct()
    {
        add_action('widgets_init', array($this, 'my_theme_widgets_init'));
    }

    public function my_theme_widgets_init()
    {
        register_sidebar(array(
            'id'          => 'widget-area',
            'name'        => 'Widget Area',
            'description' => 'A custom widget area.',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h5 class="title">',
            'after_title'  => '</h5>',
        ));
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Widget_Area();
        }
        return $instance;
    }
}
Widget_Area::init();
