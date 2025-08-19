<?php
if (! defined('ABSPATH')) {
    exit;
}
class Query_arguments
{
    private const POST_TYPE = 'post';

    public function blog_query()
    {
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        return new WP_Query(array(
            'post_type' => self::POST_TYPE,
            'posts_per_page' => 2,
            'paged' => $paged
        ));
    }

    public function archive_query()
    {
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $term = get_queried_object();
        return new WP_Query(array(
            'posts_per_page' => 2,
            'paged' => $paged,
            'tax_query' => array(
                array(
                    'taxonomy' => $term->taxonomy,
                    'field'    => 'slug',
                    'terms'    => $term->slug,
                ),
            ),
        ));
    }

    public function featured_post_query()
    {
        return new WP_Query(array(
            'post_type' => self::POST_TYPE,
            'posts_per_page' => 4,
            'meta_query' => array(
                array(
                    'key'   => 'featured_post',
                    'value' => '1',
                )
            )

        ));
    }

    public function tips_and_guides()
    {
        return new WP_Query(array(
            'post_type' => self::POST_TYPE,
            'posts_per_page' => 2,
            'meta_query' => array(
                array(
                    'key'   => 'tips_and_guides',
                    'value' => '1',
                )
            )

        ));
    }


    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Query_arguments();
        }
        return $instance;
    }
}
Query_arguments::init();
