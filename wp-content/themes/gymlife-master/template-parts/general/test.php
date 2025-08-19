
<?php
/*
Plugin Name: Post Notification Plugin
Description: Sends an email notification when a post is created, updated, or deleted. Configurable from the admin settings.
Version: 1.1
Author: Your Name
License: GPL2
*/

// Add an options page to the WordPress admin
function pnp_add_admin_menu() {
    add_options_page(
        'Post Notification Settings',  // Page title
        'Post Notification',           // Menu title
        'manage_options',              // Capability required to access
        'post_notification_settings',  // Menu slug
        'pnp_options_page'             // Function that displays the settings page
    );
}
add_action('admin_menu', 'pnp_add_admin_menu');

// Register settings
function pnp_register_settings() {
    register_setting('pnp_settings_group', 'pnp_email_recipient');
    register_setting('pnp_settings_group', 'pnp_email_subject');
    register_setting('pnp_settings_group', 'pnp_email_message');

    // Optional: Set default values if they are not set
    if (!get_option('pnp_email_subject')) {
        update_option('pnp_email_subject', 'A post has been {status}');
    }
    if (!get_option('pnp_email_message')) {
        update_option('pnp_email_message', '{status} post: {title}. Check it out at <a href="{link}">{link}</a>');
    }
}
add_action('admin_init', 'pnp_register_settings');

// Settings page HTML
function pnp_options_page() {
    ?>
    <div class="wrap">
        <h1>Post Notification Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('pnp_settings_group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Recipient Email</th>
                    <td><input type="email" name="pnp_email_recipient" value="<?php echo esc_attr(get_option('pnp_email_recipient')); ?>" class="regular-text" /></td>
                </tr>

                <tr valign="top">
                    <th scope="row">Email Subject</th>
                    <td><input type="text" name="pnp_email_subject" value="<?php echo esc_attr(get_option('pnp_email_subject')); ?>" class="regular-text" /></td>
                </tr>

                <tr valign="top">
                    <th scope="row">Email Message</th>
                    <td>
                        <textarea name="pnp_email_message" rows="5" class="large-text"><?php echo esc_textarea(get_option('pnp_email_message')); ?></textarea>
                        <p class="description">Use {status}, {title}, and {link} placeholders in the message. For example: "New post created: {title}. View it here: {link}".</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Send email notification when a post is created, updated, or deleted
function send_post_notification($post_id) {
    // Don't send an email if the post is being autosaved
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // Get the post object
    $post = get_post($post_id);

    // Make sure we're only sending notifications for posts
    if ($post->post_type != 'post') return;

    // Get settings from the admin
    $recipient = get_option('pnp_email_recipient');
    $subject = get_option('pnp_email_subject');
    $message = get_option('pnp_email_message');

    // Prepare dynamic content for the email
    $status = '';
    if (isset($_POST['post_status']) && $_POST['post_status'] == 'publish') {
        if (get_post_status($post_id) == 'publish') {
            $status = 'created or updated';  // Post is created or updated
        }
    } elseif ($post->post_status == 'trash') {
        $status = 'deleted';  // Post is deleted
    }

    // If no status is found, don't send an email
    if (empty($status)) return;

    // Replace placeholders in the subject and message
    $subject = str_replace('{status}', $status, $subject);
    $message = str_replace('{status}', $status, $message);
    $message = str_replace('{title}', $post->post_title, $message);
    $message = str_replace('{link}', get_permalink($post_id), $message);

    // Send the email
    if (!empty($recipient)) {
        wp_mail($recipient, $subject, $message);
    }
}

// Hook into 'save_post' to handle both creation and update
add_action('save_post', 'send_post_notification', 10, 3);

// Hook into 'before_delete_post' to handle post deletion
add_action('before_delete_post', 'send_post_notification');





if (! defined('ABSPATH')) {
    exit;
}

class Post_Notification
{

    public function __construct()
    {
        // Hook into 'save_post' action to send notifications for new posts and updates
        // The 'save_post' hook passes $post_id, $post_object, and $update (boolean: true for update, false for new)
        add_action('save_post', array($this, 'send_post_notification'), 10, 3);
        // Hook into 'before_delete_post' action to send notifications for deleted posts
        // The 'before_delete_post' hook only passes $post_id
        add_action('before_delete_post', array($this, 'send_post_notification'));
    }

    /**
     * Sends an email notification when a post is created, updated, or deleted.
     *
     * @param int      $post_id The ID of the post.
     * @param WP_Post|null $post_object The post object (passed by 'save_post', null for 'before_delete_post').
     * @param bool|null $update True if an existing post is being updated, false if a new post is being created (null for 'before_delete_post').
     */
    public function send_post_notification($post_id, $post_object = null, $update = null)
    {
        // Don't send an email if the post is being autosaved
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Don't send an email for post revisions
        if (wp_is_post_revision($post_id)) {
            return;
        }

        // Get the post object if it's not already passed (e.g., for 'before_delete_post')
        if (is_null($post_object)) {
            $post_object = get_post($post_id);
        }

        // Ensure post object is valid
        if (!$post_object || is_wp_error($post_object)) {
            return;
        }

        // Make sure we're only sending notifications for the 'post' post type
        if ($post_object->post_type !== 'post') {
            return;
        }

        $action_type = '';

        // Determine the action type: 'deleted', 'created', or 'updated'
        if ($post_object->post_status === 'trash') {
            // Post is being moved to trash (deleted)
            $action_type = 'deleted';
        } elseif (isset($_POST['post_status']) && $_POST['post_status'] === 'publish') {
            // This condition ensures we only send emails when a post is published or updated while published.
            // If the post is being created and published for the first time
            if ($update === false) {
                $action_type = 'created';
            }
            // If an existing post is being updated (and its status is 'publish')
            elseif ($update === true) {
                $action_type = 'updated';
            }
        }

        // If no specific action type is determined (e.g., post saved as draft, pending, etc.), return
        if (empty($action_type)) {
            return;
        }

        // Get email recipients (common for all notification types)
        $recipients = explode(',', get_option('pnp_email_recipient', ''));
        $subject    = '';
        $message    = '';

        // Set subject and message based on the determined action type
        switch ($action_type) {
            case 'created':
                // Default subject and message for new posts
                $subject = get_option('pnp_new_post_subject', 'New Post Published: {title}');
                $message = get_option('pnp_new_post_message', 'A new post titled "{title}" has been published. You can view it here: {link}');
                break;
            case 'updated':
                // Default subject and message for updated posts
                $subject = get_option('pnp_update_post_subject', 'Post Updated: {title}');
                $message = get_option('pnp_update_post_message', 'The post titled "{title}" has been updated. You can view the changes here: {link}');
                break;
            case 'deleted':
                // Default subject and message for deleted posts
                $subject = get_option('pnp_deleted_post_subject', 'Post Deleted: {title}');
                $message = get_option('pnp_deleted_post_message', 'The post titled "{title}" has been deleted.');
                break;
            default:
                // Fallback, though 'empty($action_type)' check above should handle this
                return;
        }

        // Replace dynamic placeholders in the subject and message
        $subject = str_replace('{title}', $post_object->post_title, $subject);
        $message = str_replace('{title}', $post_object->post_title, $message);

        // The link placeholder is only relevant for created and updated posts
        if ($action_type !== 'deleted') {
            $message = str_replace('{link}', get_permalink($post_id), $message);
        } else {
            // Remove the link placeholder if the post is deleted
            $message = str_replace(' You can view it here: {link}', '', $message);
            $message = str_replace(' You can view the changes here: {link}', '', $message);
        }


        // Set email headers for HTML content
        $headers = array('Content-Type: text/html; charset=UTF-8');

        // Send the email to all recipients
        if (!empty($recipients)) {
            foreach ($recipients as $recipient) {
                // Trim whitespace from recipient email address
                $recipient = trim($recipient);
                if (is_email($recipient)) { // Validate email address before sending
                    wp_mail($recipient, $subject, $message, $headers);
                }
            }
        }
    }

    /**
     * Initializes the Post_Notification class as a singleton.
     *
     * @return Post_Notification The single instance of the class.
     */
    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Post_Notification();
        }
        return $instance;
    }
}

// Initialize the plugin
Post_Notification::init();

// Looking to send emails in production? Check out our Email API/SMTP product!
function mailtrap($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host = 'sandbox.smtp.mailtrap.io';
    $phpmailer->SMTPAuth = true;
    $phpmailer->Port = 2525;
    $phpmailer->Username = '0ee72f70bc1a1a';
    $phpmailer->Password = '6a1bdca33deb4a';
  }
  
  add_action('phpmailer_init', 'mailtrap');