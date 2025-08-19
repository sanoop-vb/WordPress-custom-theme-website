<?php

if (! defined('ABSPATH')) {
    exit;
}
class Enqueue_Files
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_files'));
    }

    public function enqueue_files()
    {
        wp_enqueue_style('main-style-files', get_theme_file_uri('/assets/css/style.css'));
        wp_enqueue_style('font-awesome', get_theme_file_uri('/assets/css/font-awesome.min.css'));
        wp_enqueue_style('flaticon-files', get_theme_file_uri('/assets/css/flaticon.css'));
        wp_enqueue_style('carousel-files', get_theme_file_uri('/assets/css/owl.carousel.min.css'));
        wp_enqueue_style('barfiller-files', get_theme_file_uri('/assets/css/barfiller.css'));
        wp_enqueue_style('magnific-popup-files', get_theme_file_uri('/assets/css/magnific-popup.css'));
        wp_enqueue_style('slicknav-files', get_theme_file_uri('/assets/css/slicknav.min.css'));
        wp_enqueue_style('bootstrap-files', get_theme_file_uri('/assets/css/bootstrap.min.css'));
        wp_enqueue_style('custom-font', '//fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap');
        wp_enqueue_style('custom-google-font', '//fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap');
        wp_enqueue_style('toast-message-style', '//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css');
        wp_enqueue_style('icomoon-style', get_theme_file_uri('assets/fonts/icomoon/style.css'));

        wp_enqueue_script('jquery-js', get_template_directory_uri() . '/assets/js/jquery-3.3.1.min.js', array('jquery'), '1.0', true);
        wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '1.0', true);
        wp_enqueue_script('popup-js', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), '1.0', true);
        wp_enqueue_script('masonry-js', get_template_directory_uri() . '/assets/js/masonry.pkgd.min.js', array('jquery'), '1.0', true);
        wp_enqueue_script('barfiller-js', get_template_directory_uri() . '/assets/js/jquery.barfiller.js', array('jquery'), '1.0', true);
        wp_enqueue_script('slicknav-js', get_template_directory_uri() . '/assets/js/jquery.slicknav.js', array('jquery'), '1.0', true);
        wp_enqueue_script('carousel-js', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '1.0', true);
        wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true);
        wp_enqueue_script('ajax-pagination', get_template_directory_uri() . '/assets/js/ajax-pagination.js', ['jquery'], null, true);
        wp_enqueue_script('ajax-comment-pagination', get_template_directory_uri() . '/assets/js/ajax-comment-pagination.js', ['jquery'], null, true);
        wp_enqueue_script('ajax-comment-form', get_template_directory_uri() . '/assets/js/ajax-comment-form.js', ['jquery'], null, true);
        wp_enqueue_script('toast-message', get_template_directory_uri() . '/assets/js/toast-message.js', ['jquery'], null, true);
        wp_enqueue_script('ajax-search', get_template_directory_uri() . '/assets/js/ajax-search.js', ['jquery'], null, true);

        wp_localize_script('ajax-pagination', 'ajaxpagination', [
            'ajaxurl' => admin_url('admin-ajax.php')
        ]);
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Enqueue_Files();
        }
        return $instance;
    }
}
Enqueue_Files::init();
