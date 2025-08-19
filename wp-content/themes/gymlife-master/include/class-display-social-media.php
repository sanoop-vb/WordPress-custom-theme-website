<?php

if (! defined('ABSPATH')) {
    exit;
}
class Display_Social_Medias
{
    public function display_social_medias()
    {
        if (have_rows('social_media', 'option')):
            while (have_rows('social_media', 'option')) : the_row(); ?>
                <a href="<?php echo esc_url(get_sub_field('social_link', 'option')) ?>"><i class="<?php echo esc_attr(get_sub_field('icon', 'option')) ?>"></i></a>
<?php endwhile;
        endif;
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Display_Social_Medias();
        }
        return $instance;
    }
}
Display_Social_Medias::init();
