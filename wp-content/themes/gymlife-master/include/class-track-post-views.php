<?php
if (! defined('ABSPATH')) {
    exit;
}

class Track_Post_views
{
    public function track_post_views($post_id)
    {
        $count_key = 'post_views_count';
        $count = get_post_meta($post_id, $count_key, true);
        if ($count == '') {
            $count = 0;
            delete_post_meta($post_id, $count_key);
            add_post_meta($post_id, $count_key, '0');
        } else {
            $count++;
            update_post_meta($post_id, $count_key, $count);
        }
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Track_Post_views();
        }
        return $instance;
    }
}

Track_Post_views::init();
