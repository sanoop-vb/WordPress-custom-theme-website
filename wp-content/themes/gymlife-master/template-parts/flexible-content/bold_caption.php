<?php $bold_caption =  get_sub_field('caption')?>

<?php if ($bold_caption) : ?>
<div class="blog-details-title">
    <h5><?php echo esc_html($bold_caption); ?></h5>
</div>
<?php endif; ?>