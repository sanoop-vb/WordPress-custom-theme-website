<?php get_header('meta') ?>
<?php get_header(); ?>

<?php
$instance = Track_Post_views::init();
$instance->track_post_views(get_the_ID());
$blog_author = get_the_author();
$posted_date = get_the_time('d/m/Y');
$Comments_count = get_comments_number(); ?>

<?php
$blog_details_fields = [
    'blog_banner_image' => get_field('blog_main_image'),
    'banner_title' => get_field('banner_title')
]
?>
<!-- Blog Details Hero Section Begin -->

<?php $banner_image_url = $blog_details_fields['blog_banner_image']['url'] ?? get_template_directory_uri() . '/assets/img/hero/hero-1.jpg' ?>
<section class="blog-details-hero set-bg" data-setbg="<?php echo esc_url($banner_image_url); ?>">
    <div class="container">
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message" style="color: red;">
                <?php echo esc_html($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-lg-8 p-0 m-auto">
                <?php if ($blog_details_fields['banner_title']) : ?>
                    <div class="bh-text">
                        <h3><?php echo $blog_details_fields['banner_title'] ?></h3>
                        <?php if ($blog_author || $posted_date || $Comments_count) : ?>
                            <ul>
                                <li><?php echo $blog_author; ?></li>
                                <li><?php echo $posted_date ?></li>
                                <li><?php echo ($Comments_count ?: 'NO'); ?> Comments</li>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Hero Section End -->

<!-- Blog Details Section Begin -->

<section class="blog-details-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 p-0 m-auto">
                <div class="blog-details-text">
                    <?php if (have_rows('content')): ?>
                        <?php while (have_rows('content')): the_row(); ?>
                            <?php $layout = get_row_layout();
                            get_template_part('template-parts/flexible-content/' . $layout); ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <div class="row">
                        <?php if (comments_open() || get_comments_number()) : ?>

                            <?php comments_template(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Section End -->
<?php get_template_part('template-parts/parts/get-in-touch') ?>

<?php get_footer(); ?>