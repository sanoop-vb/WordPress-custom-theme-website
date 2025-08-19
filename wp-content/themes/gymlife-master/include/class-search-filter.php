<?php
if (! defined('ABSPATH')) {
    exit;
}
class Search_Filter
{
    public function __construct()
    {
        add_action('pre_get_posts', array($this, 'SearchFilter'));
    }

    public function SearchFilter($query)
    {
        if ($query->is_search) {
            $query->set('post_type', 'post'); 
            $query->set('post_status', 'publish');
            $query->set('posts_per_page', 2);
        }
        return $query;
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Search_Filter();
        }
        return $instance;
    }
}
Search_Filter::init();
