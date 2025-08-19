<?php
$chose_us_section =  Home_Section::init();
$chose_us_data = $chose_us_section->get_data('chose-us');

$chose_us_main_header = $chose_us_data['chose_us_main_header'];
$chose_us_caption = $chose_us_data['chose_us_caption'];
$chose_us_options = $chose_us_data['chose_us_options']; ?>

<!-- ChoseUs Section Begin -->
<section class="choseus-section spad">
    <div class="container">
        <div class="row">
            <?php if ($chose_us_main_header || $chose_us_caption) : ?>
                <div class="col-lg-12">
                    <div class="section-title">
                        <span><?php echo esc_html($chose_us_main_header); ?></span>
                        <h2><?php echo esc_html($chose_us_caption); ?></h2>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="row">
            <?php if (!empty($chose_us_options)): ?>
                <?php foreach ($chose_us_options as $option): ?>
                    <?php if ($option['chose_us_option_header'] || $option['chose_us_description']) : ?>
                        <div class="col-lg-3 col-sm-6">
                            <div class="cs-item">
                                <span class="<?php echo esc_attr($option['chose_us_icon'] ?? 'flaticon-002-dumbell') ?>"></span>
                                <h4><?php echo esc_html($option['chose_us_option_header']) ?></h4>
                                <p><?php echo esc_html($option['chose_us_description']) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- ChoseUs Section End -->