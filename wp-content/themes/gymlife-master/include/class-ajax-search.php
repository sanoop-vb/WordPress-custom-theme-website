<?php
if (! defined('ABSPATH')) {
    exit;
}
class Ajax_Search
{
    public function __construct()
    {
        add_action('wp_ajax_live_search', array($this, 'live_search_handler'));
        add_action('wp_ajax_nopriv_live_search', array($this, 'live_search_handler'));
    }

    public function live_search_handler()
    {
        $query = sanitize_text_field($_POST['query']);
        $args = array(
            's' => $query,
            'post_type' => 'post', // Change to your desired post type
            'posts_per_page' => 5,
        );

        $search_query = new WP_Query($args);

        if ($search_query->have_posts()) {
            echo '<ul class="live-search-results">';
            while ($search_query->have_posts()) {
                $search_query->the_post();
                echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No results found.</p>';
        }

        wp_die();
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Ajax_Search();
        }
        return $instance;
    }
}

Ajax_Search::init();
