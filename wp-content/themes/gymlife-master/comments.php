<?php
$instance = Comment_Callback::init();
?>

<div class="col-lg-6">
    <div class="comment-option">
        <h5 class="co-title">Comment</h5>
        <?php
        $comments = get_comments(array(
            'post_id' => get_the_ID(),
            'status'  => 'approve',
        ));
        ?>
        <?php if ($comments): ?>
            <ul class="comment-list" class="comment-list">
                <?php
                wp_list_comments(array(
                    'style'      => 'ul',
                    'avatar_size' => 60,
                    'callback'   => array($instance, 'custom_comment_callback'),
                    'per_page'    => 2,
                ), $comments);
                ?>
            </ul>
            <div>
<<<<<<< HEAD
            <button id="load-more-comments" class="btn btn-primary" data-post-id="<?php echo get_the_ID(); ?>" data-offset="2">
            Load More Comments
        </button>
=======
                <button id="load-more-comments" class="btn btn-primary" data-post-id="<?php echo get_the_ID(); ?>" data-offset="2">
                    Load More Comments
                </button>
>>>>>>> 50285176e771d7a3375f4e60dc0d6cf9fbdb6507
            </div>
        <?php else: ?>
            <p>No comments yet.</p>
        <?php endif; ?>
    </div>
</div>

<div class="col-lg-6">
    <div class="leave-comment">
        <h5>Leave a comment</h5>
        <form id="custom-comment-form" method="post" >
            <input type="text" name="comment_author" placeholder="Your Name" required>
            <input type="email" name="comment_author_email" placeholder="Your Email" required>
            <input type="text" name="comment_website" placeholder="website" required>
            <textarea name="comment_content" placeholder="Your Comment" required ></textarea>
            <input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>">
            <button type="submit" id="submit-comment">Submit Comment</button>
        </form>
    </div>
</div>