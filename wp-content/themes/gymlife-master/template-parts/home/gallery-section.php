<?php
$gallery_section = Home_Section::init();
$gallery_items = $gallery_section->get_data('gallery');
?>

<div class="gallery-section">
    <div class="gallery">
        <div class="grid-sizer"></div>
        <?php if (!empty($gallery_items)): ?>
            <?php $count = 1; ?>
            <?php foreach ($gallery_items as $gallery_image): ?>
                <?php if ($gallery_image): ?>
                    <div class="<?php echo ($count === 1 || $count === 6) ? 'gs-item grid-wide set-bg' : 'gs-item set-bg'; ?>" data-setbg="<?php echo esc_url($gallery_image['url']); ?>">
                        <a href="<?php echo esc_url($gallery_image['url']); ?>" class="thumb-icon image-popup">
                            <i class="fa fa-picture-o"></i>
                        </a>
                    </div>
                    <?php $count++; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
