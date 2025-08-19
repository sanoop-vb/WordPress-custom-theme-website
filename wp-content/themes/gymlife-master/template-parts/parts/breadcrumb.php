<?php $breadcrumb_image = get_field('breadcrumb_image', 'option');
$page_title = get_the_title();
$page_name = get_queried_object()->name;
$taxonomy_slug = get_queried_object()->taxonomy;
$taxonomy_object = get_taxonomy($taxonomy_slug);
$taxonomy_name = $taxonomy_object->labels->singular_name;
?>

<!-- Breadcrumb Section Begin -->

<?php $breadcrumb_image_url = $breadcrumb_image['url'] ?? get_template_directory_uri() . '/assets/img/breadcrumb-bg.jpg' ?>

<section class="breadcrumb-section set-bg" data-setbg="<?php echo esc_url($breadcrumb_image_url); ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb-text">
                    <?php if (is_archive()) : ?>
                        <?php if ($page_name) : ?>
                            <h2><?php echo ($page_name) ?> </h2>
                            <div class="bt-option">
                                <a href="<?php echo site_url() ?>">Home</a>
                                <span class="text-light"><?php echo esc_html($taxonomy_name) ?> > </span>
                                <span><?php echo ($page_name) ?></span>
                            </div>
                        <?php endif; ?>
                    <?php elseif (is_search()) : ?>
                        <div class="bt-option">
                            <a href="<?php echo site_url() ?>">Home</a>
                        </div>
                    <?php else :  ?>
                        <?php if ($page_title) : ?>
                            <h2><?php echo $page_title ?></h2>
                            <div class="bt-option">
                                <a href="<?php echo site_url() ?>">Home</a>
                                <span><?php echo $page_title ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->