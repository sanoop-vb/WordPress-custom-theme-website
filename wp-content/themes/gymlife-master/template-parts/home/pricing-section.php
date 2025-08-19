<?php
$pricing_section =  Home_Section::init();
$pricing_section_data = $pricing_section->get_data('pricing');

$pricing_header = $pricing_section_data['header'];
$pricing_description = $pricing_section_data['description'];
$pricing_details = $pricing_section_data['pricing_details'];
?>

<section class="pricing-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php if ($pricing_header || $pricing_description): ?>
                    <div class="section-title">
                        <span><?php echo esc_html($pricing_header); ?></span>
                        <h2><?php echo esc_html($pricing_description); ?></h2>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row justify-content-center">
            <?php if (!empty($pricing_details)): ?>
                <?php foreach ($pricing_details as $pricing_detail): ?>
                    <div class="col-lg-4 col-md-8">
                        <div class="ps-item">
                            <h3><?php echo esc_html($pricing_detail['duration']); ?></h3>
                            <?php if ($pricing_detail['price'] || $pricing_detail['type']): ?>
                                <div class="pi-price">
                                    <h2><?php echo esc_html($pricing_detail['price']); ?></h2>
                                    <span><?php echo esc_html($pricing_detail['type']); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($pricing_detail['offers'])): ?>
                                <ul>
                                    <?php foreach ($pricing_detail['offers'] as $offer): ?>
                                        <li><?php echo esc_html($offer); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($pricing_detail['enrollment_button']): ?>
                                <a href="<?php echo esc_url($pricing_detail['enrollment_button']['url']); ?>" class="primary-btn pricing-btn" target="<?php echo esc_attr($pricing_detail['enrollment_button']['target']); ?>"><?php echo esc_html($pricing_detail['enrollment_button']['title'] ?: 'Enroll now'); ?></a>
                            <?php endif; ?>
                            <?php if ($pricing_detail['link']): ?>
                                <a href="<?php echo esc_url($pricing_detail['link']['url']); ?>" class="thumb-icon" target="<?php echo esc_attr($pricing_detail['link']['target']); ?>"><i class="fa fa-picture-o"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>