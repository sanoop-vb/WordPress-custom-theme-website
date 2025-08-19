<?php $quote_image = get_sub_field('quote_image') ?>
<?php $quote_field = [
    'quote_image' => get_sub_field('quote_image'),
    'description' => get_sub_field('description'),
    'name' => get_sub_field('name')
] ?>
<?php if ($quote_field['description']) : ?>
    <div class="blog-details-quote">
        <?php if ($quote_field['quote_image']) : ?>
            <div class="quote-icon">
                <img src="<?php echo esc_url($quote_image['url']); ?>" alt="<?php echo esc_html($quote_image['alt'] ?: 'quote-images') ;?>">
            </div>
        <?php endif; ?>
        <h5><?php echo esc_html($quote_field['description']); ?></h5>
        <span><?php echo esc_html($quote_field['name']); ?></span>
    </div>
<?php endif; ?>