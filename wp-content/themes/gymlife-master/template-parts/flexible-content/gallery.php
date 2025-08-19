<?php
$gallery_section = Home_Section::init();
$gallery_items = $gallery_section->get_data('blog-gallery');
?>
<?php if (!empty($gallery_items)): ?>
    <div class="blog-details-pic">
        <?php foreach ($gallery_items as $blog_image): ?>
            <?php if ($blog_image) : ?>
                <div class="blog-details-pic-item">
                    <img src="<?php echo esc_url($blog_image['url']) ?>" alt="<?php echo esc_html($blog_image['alt'] ?: 'blog-details-images'); ?>">
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>