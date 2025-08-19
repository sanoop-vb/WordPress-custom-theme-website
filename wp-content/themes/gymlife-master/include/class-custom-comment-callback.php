<?php
if (! defined('ABSPATH')) {
    exit;
}
class Comment_Callback
{
    public function custom_comment_callback($comment, $args, $depth)
    {
        $tag = ($args['style'] === 'div') ? 'div' : 'li'; ?>
        <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class(empty($args['has_children']) ? 'co-item' : 'co-item reply-comment reply-to-' . $comment->comment_parent); ?>>
            <div class="co-widget">
            </div>
            <div class="co-pic">
                <?php echo get_avatar($comment, $args['avatar_size']); ?>
                <h5><?php echo get_comment_author($comment); ?></h5>
            </div>
            <div class="co-text">
                <p><?php echo get_comment_text($comment); ?></p>
            </div>
    <?php
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Comment_Callback();
        }
        return $instance;
    }
}
Comment_Callback::init();
