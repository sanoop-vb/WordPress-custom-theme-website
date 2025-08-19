<?php $author_image = get_sub_field('profile_picture'); ?>
<?php $author_details_field  = [
    'author_image' => get_sub_field('profile_picture'),
    'author_name' => get_sub_field('name'),
    'description' => get_sub_field('description')
] ?>
<?php if ($author_details_field['author_image'] || $author_details_field['author_name']) : ?>
    <div class="blog-details-author">
        <?php if ($author_details_field['author_image']) : ?>
            <div class="ba-pic">
                <img src="<?php echo esc_url($author_details_field['author_image']['url']); ?>" alt="<?php echo esc_attr($author_details_fields['author_image']['alt'] ?: 'Author-image'); ?>">
            </div>
        <?php endif; ?>
        <?php if ($author_details_field['author_name'] || $author_details_field['description']) ?>
        <div class="ba-text">
            <h5><?php echo esc_html($author_details_field['author_name']); ?></h5>
            <p><?php echo esc_html($author_details_field['description']); ?></p>

        </div>
    </div>
<?php endif; ?>