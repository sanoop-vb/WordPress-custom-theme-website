<?php
if (! defined('ABSPATH')) {
    exit;
}
class Custom_Comment
{
    public function __construct()
    {
        add_action('wp_ajax_handle_custom_comment_form_submission', array($this, 'handle_custom_comment_form_submission'));
        add_action('wp_ajax_nopriv_handle_custom_comment_form_submission', array($this, 'handle_custom_comment_form_submission'));
    }

    public function handle_custom_comment_form_submission()
    {


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {


            $comment_post_ID = $_POST['comment_post_ID'];
            $comment_author = sanitize_text_field($_POST['comment_author']);
            $comment_author_email = sanitize_email($_POST['comment_author_email']);
            $comment_content = sanitize_textarea_field($_POST['comment_content']);
            $comment_website = esc_url($_POST['comment_website']);

            if (empty($comment_author) || empty($comment_author_email) || empty($comment_content) || empty($comment_website)) {
                echo json_encode(['status' => 'error', 'message' => 'please fill all the fields']);
                wp_die();
            }

            $comment_data = [
                'comment_post_ID'      => intval($comment_post_ID),
                'comment_author'       => ($comment_author),
                'comment_author_email' => $comment_author_email,
                'comment_content'      =>  $comment_content,
                'comment_website'     => esc_url($comment_website),
                'comment_type'         => '',
                'comment_approved'     => 0,
                'user_id'              => get_current_user_id(),
            ];
            

            // Validate word count
            

            if (!filter_var($comment_author_email, FILTER_VALIDATE_EMAIL)) {
                echo (['status' => 'error', 'message' => "invalid emial address"]);
                wp_die();
            }

            $word_length = strlen($comment_content);
            if ($word_length > 50) {
                echo json_encode(['status' => 'error', 'message' => "comment cannot exceed more than 50 characters"]);
                wp_die();
            }

            $comment_id = wp_insert_comment($comment_data);
            if (isset($_POST['comment_website'])) {
                update_comment_meta($comment_id, 'comment_website', $comment_website);
            }
            echo json_encode(['status' => 'success', 'message' => "Comment posted successfully"]);
            wp_die();
        }
    }
    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Custom_Comment();
        }
        return $instance;
    }
}
Custom_Comment::init();
