<?php
if (! defined('ABSPATH')) {
    exit;
}
class Taxonomies
{
    private const POST_TYPE = 'post';

    public function __construct()
    {
        add_action('init', array($this, 'add_taxonomy'));
    }

    public function add_taxonomy()
    {
        register_taxonomy(
            'blog_categories',
            self::POST_TYPE,
            array(
                'label' => __('Blog Categories'),
                'rewrite' => array('slug' => 'blog_categories'),
                'hierarchical' => true,
            )
        );
        register_taxonomy(
            'blog_tags',
            self::POST_TYPE,
            array(
                'label' => __('Blog Tags'),
                'rewrite' => array('slug' => 'blog_tags'),
                'public' => true
            )
        );
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Taxonomies();
        }
        return $instance;
    }
}
Taxonomies::init();


