<?php $reading_time = get_field('reading_time'); ?>
<?php $comments_number = get_comments_number(); ?>

<div class="fw-recent">
    <?php if (get_the_title()) : ?>
        <h6><a href="<?php the_permalink() ?>"><?php echo wp_trim_words(get_the_title(), 10); ?></a></h6>
        <?php else : ?>
            <h6><a href="<?php the_permalink() ?>">Untitled Post</a></h6>
    <?php endif; ?>
    <ul>
        <?php if ($reading_time) : ?>
            <li><?php echo esc_html($reading_time) ?> min read</li>
        <?php endif; ?>
        <?php if ($comments_number) : ?>
            <li><?php echo $comments_number; ?> Comments</li>
        <?php else : ?>
            <li>No Comments</li>
        <?php endif; ?>
    </ul>
</div>