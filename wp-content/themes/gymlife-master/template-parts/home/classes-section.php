<?php

$class_section =  Home_Section::init();;
$class_section_data = $class_section->get_data('class');

$class_header = $class_section_data['header'];
$class_description = $class_section_data['description'];
$class_details = $class_section_data['details']; ?>

<section class="classes-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php if ($class_header || $class_description): ?>
                    <div class="section-title">
                        <span><?php echo esc_html($class_header); ?></span>
                        <h2><?php echo esc_html($class_description); ?></h2>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <?php if (!empty($class_details)): ?>
                <?php foreach ($class_details as $index => $class_detail): ?>
                    <?php if ($class_detail['class_image'] && ($class_detail['class_name'] || $class_detail['class_description'])): ?>
                        <div class="<?php echo ($index < 3) ? 'col-lg-4 col-md-6' : 'col-lg-6 col-md-6' ?>">
                            <div class="class-item">
                                <div class="ci-pic">
                                    <img src="<?php echo esc_url($class_detail['class_image']['url']); ?>" alt="<?php echo esc_attr($class_detail['class_image']['alt'] ?: 'Gymlife-class-image'); ?>">
                                </div>
                                <div class="ci-text">
                                    <span><?php echo esc_html($class_detail['class_name']); ?></span>
                                    <h5><?php echo esc_html($class_detail['class_description']); ?></h5>
                                    <?php if ($class_detail['class_link']): ?>
                                        <a href="<?php echo esc_url($class_detail['class_link']['url']); ?>"><i class="fa fa-angle-right"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>