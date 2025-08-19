<?php

if (! defined('ABSPATH')) {
    exit;
}
class Post_Notification
{
    public function __construct()
    {
        add_action('transition_post_status', array($this, 'send_post_notification'), 10, 3);
    }

    private function send_email($status, $post)
    {
        $recipients = explode(',', get_option('pnp_email_recipient'));
        $subject = get_option('pnp_email_subject');
        $message = get_option('pnp_email_message');
        $headers = array('Content-Type: text/html; charset=UTF-8');

        $subject = str_replace('{status}', $status, $subject);
        $message = str_replace('{status}', $status, $message);
        $message = str_replace('{title}', $post->post_title, $message);
        $message = str_replace('{link}', get_permalink($post->ID), $message);



        if ($status === 'deleted') {
            $message = "The post \"{$post->post_title}\" has been deleted.";
        } else {
            $message = str_replace('{link}', get_permalink($post->ID), $message);
        }

        if (!empty($recipients)) {
            foreach ($recipients as $recipient) {
                if (is_email($recipient)) {
                    wp_mail($recipient, $subject, $message, $headers);
                }
            }
        }
    }

    public function send_post_notification($new_status, $old_status, $post)
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if ($post->post_type != 'post') return;

        $post_id = $post->ID;

        if ($old_status != 'publish' && $new_status == 'publish') {
            $this->send_email('created', $post);
            set_transient('pnp_just_created_' . $post_id, 1, 10);
            return;
        }

        if (
            $old_status == 'publish' && $new_status == 'publish' &&
            !get_transient('pnp_just_created_' . $post_id) &&
            !get_transient('pnp_just_updated_' . $post_id) &&
            $post->post_modified != $post->post_date
        ) {
            $this->send_email('updated', $post);
            set_transient('pnp_just_updated_' . $post_id, 1, 10);
            return;
        }

        if ($post->post_status == 'trash') {
            $this->send_email('deleted', $post);
            return;
        }
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Post_Notification();
        }
        return $instance;
    }
}
Post_Notification::init();
