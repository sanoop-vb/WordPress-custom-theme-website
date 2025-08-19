<?php $terms = get_the_terms(get_the_ID(), 'blog_tags'); ?>

<div class="blog-details-tag-share">
    <?php if ($terms && !is_wp_error($terms)) : ?>
        <div class="tags">
            <?php foreach ($terms as $term) : ?>
                <?php $term_link = get_term_link($term->term_id) ?>
                <a href="<?php echo esc_url($term_link) ?>"><?php echo esc_html($term->name) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>