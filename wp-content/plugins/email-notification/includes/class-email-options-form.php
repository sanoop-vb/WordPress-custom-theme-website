<?php
if (! defined('ABSPATH')) {
    exit;
}
class Email_Options_Form
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'register_settings'));
    }

    public function pnp_options_page()
    {
         $users = get_users();
    $selected_emails = explode(',', get_option('pnp_email_recipient')); ?>

        <div class="wrap">
            <h1>Post Notification Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('pnp_settings_group'); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Recipient Email</th>
                        <td>
                        <select name="pnp_email_recipient[]" multiple class="regular-text">
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo esc_attr($user->user_email); ?>"
                                    <?php if (in_array($user->user_email, $selected_emails)) echo 'selected'; ?>>
                                    <?php echo esc_html($user->display_name . ' (' . $user->user_email . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Hold Ctrl (Windows) or Cmd (Mac) to select multiple recipients.</p>
                    </td>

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

    public function register_settings()
    {
        register_setting('pnp_settings_group', 'pnp_email_recipient');
        register_setting('pnp_settings_group', 'pnp_email_subject');
        register_setting('pnp_settings_group', 'pnp_email_message');

        add_filter('pre_update_option_pnp_email_recipient', function($value) {
        if (is_array($value)) {
            return implode(',', $value);
        }
        return $value;
    });


        if (!get_option('pnp_email_subject')) {
            update_option('pnp_email_subject', 'A post has been {status}');
        }
        if (!get_option('pnp_email_message')) {
            update_option('pnp_email_message', '{status} post: {title}. Check it out at <a href="{link}">{link}</a>');
        }
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Email_Options_Form();
        }
        return $instance;
    }
}
Email_Options_Form::init();
