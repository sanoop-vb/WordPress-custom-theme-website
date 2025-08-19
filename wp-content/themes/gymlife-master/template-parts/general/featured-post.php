<?php
$count = $args['count'];
$featured_posts = $args['featured_posts'];
$blog_page_id = $args['blog_page_id'];
?>

<h5 class="title"><?php echo esc_html(get_field('feature_post_header', $blog_page_id) ?: 'Featured posts') ?></h5>
<?php
$count = 0;
if ($featured_posts->have_posts()) :
    while ($featured_posts->have_posts()) :
        $featured_posts->the_post();
        $thumbnail = get_field('featured_post_thumbnail');
        $blog_posted_time = get_the_time('d/m/Y');
        $blog_title = get_the_title(); ?>
        <?php $thumbnail_url = $thumbnail['url'] ?? get_template_directory_uri() . '/assets/img/latest-2.jpg'  ?>
        <?php if ($count === 0): ?>
            <div class="latest-large set-bg" data-setbg="<?php echo esc_url($thumbnail_url); ?>">
                <div class="ll-text">
                    <h5><a href="<?php the_permalink() ?>"><?php echo (wp_trim_words($blog_title, 8) ?: 'click to read'); ?></a></h5>
                    <ul>
                        <li><?php echo ($blog_posted_time) ?></li>
                        <?php $Comments_count = get_comments_number(); ?>
                        <li><?php echo ($Comments_count ?: 'No'); ?> Comments</li>
                    </ul>
                </div>
            </div>
            <?php $count++ ?>
        <?php else : ?>
            <div class="latest-item">
                <div class="li-pic">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($thumbnail['alt'] ?: 'featured-post'); ?>">
                </div>
                <div class="li-text">
                    <h6><a href="<?php the_permalink() ?>"><?php echo (wp_trim_words($blog_title, 8) ?: 'Click to read'); ?></a></h6>
                    <span class="li-time"><?php echo ($blog_posted_time) ?></span>
                </div>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>