<?php get_header('meta') ?>
<?php get_header(); ?>

<!-- Breadcrumb Section Begin -->
<?php get_template_part('template-parts/parts/breadcrumb') ?>
<!-- Breadcrumb Section End -->

<?php
$page_id  = get_queried_object_id();
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
?>

<section class="blog-section spad">
    <div class="container">
        <div class="row" id="row-container">
            <div class="col-lg-8 p-0" id="post-container" data-search-query="<?php echo get_search_query(); ?>">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/general/blogs-list') ?>
                    <?php endwhile;
                    get_template_part('template-parts/general/pagination-links', null, array(
                        'paged' => $paged,
                        'total_pages' => $wp_query->max_num_pages,
                    ));
                    wp_reset_postdata(); ?>
                <?php else : ?>
                    <p class="no-results-message">No results found. Try a different search.</p>
                <?php endif; ?>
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