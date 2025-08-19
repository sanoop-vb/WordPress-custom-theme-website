<?php $blog_description = get_sub_field('description') ?>

<?php if ($blog_description) : ?>
    <div class="blog-details-title">
        <p><?php echo esc_html($blog_description); ?></p>
    </div>
<?php endif; ?>