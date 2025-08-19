<?php
$taxonomy = $args['taxonomy'];
$taxonomy_header = $args['taxonomy_header']; ?>

<?php $terms = get_terms(array(
    'taxonomy' => $taxonomy,
    'orderby' => 'count',
    'order' => 'DESC',
    'number' => 7,
    'hide_empty' => false
)); ?>
<?php if ($terms && !is_wp_error($terms)) : ?>
    <h5 class="title"><?php echo ($taxonomy_header) ?></h5>
    <?php if ($taxonomy === 'blog_tags') :  ?>
        <?php foreach ($terms as $term) :
            $term_link = get_term_link($term->term_id) ?>
            <a href="<?php echo esc_url($term_link) ?>"><?php echo esc_html($term->name) ?></a>
        <?php endforeach ?>
    <?php else :  ?>
        <ul>
            <?php foreach ($terms as $term) :
                $term_link = get_term_link($term->term_id) ?>
                <li><a href="<?php echo esc_url($term_link) ?>"><?php echo esc_html($term->name) ?><span><?php echo esc_html($term->count) ?></span></a></li>
            <?php endforeach ?>
        </ul>
    <?php endif; ?>
<?php endif ?>