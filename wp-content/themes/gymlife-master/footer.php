<?php
$instance = Query_arguments::init();
$blogs = $instance->tips_and_guides();
$copyright_url = get_field('copyright_url', 'option');
$copyright_description = get_field('copyright_description', 'option');
$social_media = Display_Social_Medias::init(); ?>


<!-- Footer Section Begin -->
<section class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="fs-about">
                    <div class="fa-logo">
                        <?php $logo = get_field('footer_logo', 'option') ?>
                        <a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($logo['url']); ?>" alt="<?php bloginfo('name') ?>"></a>
                    </div>
                    <p><?php echo esc_html(get_field('footer_description', 'option')); ?></p>
                    <div class="fa-social">
                        <?php $social_media->display_social_medias(); ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6">
                <div class="fs-widget">
                    <?php if (has_nav_menu('footer-useful-links')) : ?>
                        <h4><?php echo wp_get_nav_menu_name('footer-useful-links') ?></h4>
                        <ul>
                            <?php wp_nav_menu(array('theme_location' => 'footer-useful-links')); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-sm-6">
                <div class="fs-widget">
                    <?php if (has_nav_menu('footer-support-menu')) : ?>
                        <h4><?php echo wp_get_nav_menu_name('footer-support-menu') ?></h4>
                        <ul>
                            <?php wp_nav_menu(array('theme_location' => 'footer-support-menu')); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="fs-widget">
                    <?php if ($blogs->have_posts()): ?>
                        <h4><?php echo esc_html(get_field('footer_option_heading', 'option')); ?></h4>
                        <?php while ($blogs->have_posts()) :
                            $blogs->the_post(); ?>
                            <?php get_template_part('template-parts/general/tips-and-guides') ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="copyright-text">
                    <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        Copyright &copy;<script>
                            document.write(new Date().getFullYear());
                        </script>
                        <?php if ($copyright_description) : ?>
                            <?php echo esc_html($copyright_description); ?>
                        <?php endif; ?>
                        <i class="fa fa-heart" aria-hidden="true"></i> by
                        <?php if ($copyright_url) : ?>
                            <a href="<?php echo esc_url($copyright_url['url']); ?>" target="<?php echo ($copyright_url['target'] ?: '_blank'); ?>"><?php echo esc_html(get_field('copyright_url_header', 'option')); ?></a>
                        <?php endif; ?>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer Section End -->
<?php wp_footer(); ?>
</body>

</html>