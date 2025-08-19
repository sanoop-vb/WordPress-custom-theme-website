<?php
$paged = $args['paged'];
$total = $args['total_pages']
?>

<div class="blog-pagination" id="pagination-container" data-paged="<?php echo $paged; ?>">
    <?php
    if ($total > 1) {
        $big = 999999999;
        echo paginate_links(array(
            'base' => str_replace($big, '%#%', get_pagenum_link($big)),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'prev_text'   => __('Previous'),
            'next_text' => __('Next'),
            'total' => $total,
        ));
    }
    wp_reset_postdata();
    ?>
</div>