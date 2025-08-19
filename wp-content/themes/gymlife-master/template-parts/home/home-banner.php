<?php
$hero_section =  Home_Section::init();
$banner_items = $hero_section->get_data('home-banner');
?>

<section class="hero-section">
    <div class="hs-slider owl-carousel">
        <?php if (!empty($banner_items)): ?>
            <?php foreach ($banner_items as $banner_fields): ?>
                <?php
                $banner_image_url = $banner_fields['banner_image']['url'] ?? get_template_directory_uri() . '/assets/img/hero/hero-1.jpg';
                ?>
                <div class="hs-item set-bg" data-setbg="<?php echo esc_url($banner_image_url) ?>">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6 offset-lg-6">
                                <?php if ($banner_fields['banner_caption'] || $banner_fields['primary_font_header'] || $banner_fields['secondary_font_header']) : ?>
                                    <div class="hi-text">
                                        <span><?php echo esc_html($banner_fields['banner_caption']) ?></span>
                                        <h1><?php echo esc_html($banner_fields['primary_font_header']) ?> <strong><?php echo esc_html($banner_fields['secondary_font_header']) ?></strong></h1>
                                        <?php if ($banner_fields['banner_button'] && $banner_fields['banner_button']['title']) : ?>
                                            <a href="<?php echo esc_url($banner_fields['banner_button']['url']) ?>" class="primary-btn"><?php echo esc_html($banner_fields['banner_button']['title']) ?></a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>