<?php
if (! defined('ABSPATH')) {
    exit;
}
require_once get_template_directory() . '/include/class-custom-comment-callback.php'; // Correct this path
class Ajax_Comment_Pagination
{
    private $comment_callback_instance;

    public function __construct()
    {
        add_action('wp_ajax_load_more_comments', array($this, 'load_more_comments'));
        add_action('wp_ajax_nopriv_load_more_comments', array($this, 'load_more_comments'));
        $this->comment_callback_instance = Comment_Callback::init();
    }

    public function load_more_comments()
    {
        $post_id = intval($_POST['post_id']);
        $offset = intval($_POST['offset']);
        $number = 2;

        $comments = get_comments(array(
            'post_id' => $post_id,
            'status'  => 'approve',
            'number'  => $number,
            'offset'  => $offset,
        ));

        if (empty($comments)) {

            echo '';
            wp_die();
        }

        wp_list_comments(array(
            'style'      => 'ul',
            'avatar_size' => 60,
            'callback'   => array($this->comment_callback_instance, 'custom_comment_callback'),
        ), $comments);

        wp_die();
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Ajax_Comment_Pagination();
        }
        return $instance;
    }
}
Ajax_Comment_Pagination::init();
