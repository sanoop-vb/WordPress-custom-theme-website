<?php

/**  
 * Template name:Blog
 */
?>
<?php get_header('meta') ?>
<?php get_header(); ?>

<!-- Breadcrumb Section Begin -->
<?php get_template_part('template-parts/parts/breadcrumb') ?>
<!-- Breadcrumb Section End -->

<?php
$page_id  = get_queried_object_id();
$instance = Query_arguments::init();
$blogs = $instance->blog_query();
$featured_posts = $instance->featured_post_query();
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

?>

<section class="blog-section spad">
    <div class="container">
        <div class="row" id="row-container">
            <div class="col-lg-8 p-0" id="post-container">
                <?php
                if (!$blogs->have_posts()): ?>
                    <h2 class="text-light">NO related posts</h2>
                <?php endif;
                while ($blogs->have_posts()) :
                    $blogs->the_post(); ?>
                    <?php get_template_part('template-parts/general/blogs-list') ?>
                <?php endwhile; ?>
                <?php get_template_part('template-parts/general/pagination-links', null, array(
                    'paged' => $paged,
                    'total_pages' => $blogs->max_num_pages,
                )) ?>
            </div>
            <div class="col-lg-4 col-md-8 p-0">
                <div class="sidebar-option">
                    <div class="so-latest">
                        <?php get_template_part('template-parts/general/popular-posts') ?>
                    </div>
                    <div class="so-categories">
                        <?php get_template_part('template-parts/general/taxonomy-listing', null, array(
                            'page_id' => $page_id,
                            'taxonomy' => 'blog_categories',
                            'taxonomy_header' =>  esc_html(get_field('categories_header', $page_id))
                        )) ?>
                    </div>
                    <div class="so-latest">
                        <?php get_template_part('template-parts/general/featured-post', null, [
                            'count' => $count,
                            'featured_posts' => $featured_posts,
                        ]); ?>
                    </div>
                    <div class="so-tags">
                        <?php get_template_part('template-parts/general/taxonomy-listing', null, array(
                            'page_id' => $page_id,
                            'taxonomy' => 'blog_tags',
                            'taxonomy_header' =>  esc_html(get_field('tags_header', $page_id))
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Blog Section End -->
<!-- Get In Touch Section Begin -->
<?php get_template_part('template-parts/parts/get-in-touch') ?>
<!-- Get In Touch Section End -->
<?php get_footer(); ?>