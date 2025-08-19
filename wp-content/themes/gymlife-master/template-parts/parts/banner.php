<?php
$banner_fields = [
    'banner_image' => get_field('banner_image', 'option'),
    'button' => get_field('banner_button', 'option'),
    'banner_title' => get_field('banner_title', 'option'),
    'banner_caption' => get_field('banner_caption', 'option')
]  ?>


<!-- Banner Section Begin -->
<?php $banner_image_url = $banner_fields['banner_image']['url'] ?? get_template_directory_uri() . '/assets/img/banner-bg.jpg' ?>
<section class="banner-section set-bg" data-setbg="<?php echo esc_url($banner_image_url);  ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="bs-text">
                    <?php if ($banner_fields['banner_title']) : ?>
                        <h2><?php echo esc_html($banner_fields['banner_title']) ?></h2>
                    <?php endif; ?>
                    <?php if ($banner_fields['banner_caption']) : ?>
                        <div class="bt-tips"><?php echo esc_html($banner_fields['banner_caption']) ?></div>
                    <?php endif; ?>
                    <?php if ($banner_fields['button']) : ?>
                        <a href="<?php echo esc_url($banner_fields['button']['url']) ?>" class="primary-btn  btn-normal" target="<?php echo ($banner_fields['button']['target']); ?>"><?php echo esc_html($banner_fields['button']['title'] ?: 'Appointment') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Banner Section End -->