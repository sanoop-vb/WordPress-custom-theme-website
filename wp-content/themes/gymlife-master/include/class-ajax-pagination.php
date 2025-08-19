<?php
if (! defined('ABSPATH')) {
    exit;
}
class Ajax_Pagination
{
    public function __construct()
    {
        add_action('wp_ajax_load_blog_posts_by_ajax', array($this, 'load_blog_posts_by_ajax'));
        add_action('wp_ajax_nopriv_load_blog_posts_by_ajax', array($this, 'load_blog_posts_by_ajax'));
    }

    public function load_blog_posts_by_ajax()
    {
        $paged = isset($_POST['page']) ? intval($_POST['page']) : '';
        $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field($_POST['taxonomy']) : '';
        $term = isset($_POST['term']) ? sanitize_text_field($_POST['term']) : '';
        $post_per_page = isset($_POST['postPerPage']) ? intval($_POST['postPerPage']) : '';
        $search_query = isset($_POST['s']) ? sanitize_text_field($_POST['s']) : '';
        $args = [
            'post_type' => 'post',
            'posts_per_page' => $post_per_page,
            'paged' => $paged,
            's' => $search_query,
        ]; ?>

        <?php if (!empty($taxonomy) && !empty($term)) :
            $args['tax_query'] = [
                [
                    'taxonomy' => $taxonomy,
                    'field'    => 'slug',
                    'terms'    => $term,
                ]
            ]; ?>
            <?php endif ?>;

            <?php $query = new WP_Query($args); ?>

            <?php
            if (!$query->have_posts()): ?>
                <h2 class="text-light">NO related posts</h2>
            <?php endif; ?>

            <?php
            while ($query->have_posts()) :
                $query->the_post(); ?>

                <?php get_template_part('template-parts/general/blogs-list') ?>
            <?php endwhile;
            ?>

            <?php get_template_part('template-parts/general/pagination-links', null, array(
                'paged' => $paged,
                'total_pages' => $query->max_num_pages,
            ));
            wp_die(); ?>
    <?php
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Ajax_Pagination();
        }
        return $instance;
    }
}

Ajax_Pagination::init();

    ?>