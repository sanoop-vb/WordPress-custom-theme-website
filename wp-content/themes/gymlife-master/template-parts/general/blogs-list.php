<?php $blog_image = get_field('main_thumbnail');
$blog_title = get_the_title();
$blog_description = get_the_content();
$blog_author = get_the_author();
$posted_date = get_the_time('d/m/Y');
$Comments_count = get_comments_number(); ?>


<div class="blog-item">
    <?php if ($blog_image) : ?>
        <div class="bi-pic">
            <img src="<?php echo esc_url($blog_image['url']); ?>" alt="<?php echo esc_attr($blog_image['alt'] ?? bloginfo('name')); ?>">
        </div>
    <?php endif; ?>
    <div class="bi-text">
        <?php if ($blog_title) : ?>
            <h5><a href="<?php the_permalink() ?>"><?php echo ($blog_title); ?></a></h5>
        <?php endif; ?>
        <?php if ($blog_author || $posted_date || $Comments_count) : ?>
            <ul>
                <li><?php echo ($blog_author) ?></li>
                <li><?php echo ($posted_date) ?></li>
                <li><?php echo ($Comments_count ?: 'No'); ?> Comments</li>
            </ul>
        <?php endif; ?>
        <?php if ($blog_description) : ?>
            <p><?php echo (wp_trim_words($blog_description, 10) ); ?><a href="<?php the_permalink() ?>" class="nu gray">Read more...</a></p>
        <?php endif; ?>
    </div>
</div>