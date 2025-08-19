<?php

/*
 * Plugin Name: Email Notification
 * Description: This is a plugin for sending custom email notifications when a post is created, updated, or deleted.
 * Version: 1.0
 * Author: Sanoop
 */

if (!defined('ABSPATH')) {
    exit;
}

// --- WP Mail SMTP dependency check on activation ---
register_activation_hook(__FILE__, 'email_notification_check_wp_mail_smtp');

function email_notification_check_wp_mail_smtp() {
    if (!function_exists('is_plugin_active')) {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }
    $wp_mail_smtp_plugin = 'wp-mail-smtp/wp_mail_smtp.php';
    if (!is_plugin_active($wp_mail_smtp_plugin)) {
        // Set an option to show an admin notice
        update_option('email_notification_smtp_missing', 1);
        // Deactivate this plugin
        deactivate_plugins(plugin_basename(__FILE__));
    }
}

// --- WP Mail SMTP dependency check on every admin load ---
add_action('admin_init', function() {
    if (!function_exists('is_plugin_active')) {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }
    $wp_mail_smtp_plugin = 'wp-mail-smtp/wp_mail_smtp.php';
    if (!is_plugin_active($wp_mail_smtp_plugin)) {
        // Show admin notice
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error"><p><strong>Email Notification:</strong> WP Mail SMTP plugin must be installed and activated for this plugin to work.</p></div>';
        });
        // Deactivate this plugin automatically
        deactivate_plugins(plugin_basename(__FILE__));
    }
});

// Show admin notice if WP Mail SMTP was missing on activation
add_action('admin_notices', function() {
    if (get_option('email_notification_smtp_missing')) {
        echo '<div class="notice notice-error"><p><strong>Email Notification:</strong> WP Mail SMTP plugin must be installed and activated before using this plugin.</p></div>';
        delete_option('email_notification_smtp_missing');
    }
});

include_once(plugin_dir_path(__FILE__) . '/includes/class-email-options-form.php');
include_once(plugin_dir_path(__FILE__) . '/includes/class-post-notification.php');

class Email_notifier
{
    private $instance;
    public function __construct()
    {
        add_action('admin_menu', array($this, 'pnp_add_admin_menu'));
        $this->instance = Email_Options_Form::init();
    }

    public function pnp_add_admin_menu()
    {
        add_options_page(
            'Post Notification Settings',
            'Post Notification',
            'manage_options',
            'post_notification_settings',
            array($this->instance, 'pnp_options_page'),
        );
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Email_notifier();
        }
        return $instance;
    }
}
Email_notifier::init();