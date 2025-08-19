<?php
if (! defined('ABSPATH')) {
    exit;
}
class Home_Section
{
    public function get_data($section)
    {
        switch ($section) {
            case 'class':
                return self::get_class_section_data();

            case 'pricing':
                return self::get_pricing_section_data();

            case 'gallery':
                return self::get_gallery_data();

            case 'home-banner':
                return self::get_banner_data();

            case 'chose-us':
                return self::get_chose_us_data();

            case 'team':
                return self::get_team_section_data();

            case 'blog-gallery':
                return self::get_blog_gallery_data();

            default:
                return [];
        }
    }

    private function get_class_section_data()
    {
        $class_data = [
            'header' => get_field('class_header'),
            'description' => get_field('class_description'),
            'details' => [],
        ];

        if (have_rows('class_details')) {
            while (have_rows('class_details')) {
                the_row();

                $class_data['details'][] = [
                    'class_image' => get_sub_field('class_image'),
                    'class_name' => get_sub_field('class_name'),
                    'class_description' => get_sub_field('class_description'),
                    'class_link' => get_sub_field('class_link'),
                ];
            }
        }

        return $class_data;
    }

    private function get_pricing_section_data()
    {
        $pricing_data = [
            'header' => get_field('pricing_header'),
            'description' => get_field('pricing_description'),
            'pricing_details' => [],
        ];

        if (have_rows('pricing_details')) {
            while (have_rows('pricing_details')) {
                the_row();
                $pricing_data['pricing_details'][] = [
                    'duration' => get_sub_field('duration'),
                    'price' => get_sub_field('price'),
                    'type' => get_sub_field('type'),
                    'enrollment_button' => get_sub_field('enrollment_button'),
                    'link' => get_sub_field('offer_link'),
                    'offers' => $this->get_offers(),
                ];
            }
        }

        return $pricing_data;
    }

    private function get_offers()
    {
        $offers = [];
        if (have_rows('offers')) {
            while (have_rows('offers')) {
                the_row();
                $offers[] = get_sub_field('offers_list');
            }
        }
        return $offers;
    }

    private function get_banner_data()
    {
        $banner_data = [];

        if (have_rows('home_banner')) {
            while (have_rows('home_banner')) {
                the_row();
                $banner_fields = [
                    'banner_image' => get_sub_field('banner_image'),
                    'banner_caption' => get_sub_field('banner_caption'),
                    'primary_font_header' => get_sub_field('primary_font_header'),
                    'secondary_font_header' => get_sub_field('secondary_font_header'),
                    'banner_button' => get_sub_field('banner_button')
                ];

                $banner_data[] = $banner_fields;
            }
        }

        return $banner_data;
    }

    private function get_gallery_data()
    {
        $gallery_data = [];
        if (have_rows('gallery')) {
            while (have_rows('gallery')) {
                the_row();
                $gallery_data[] = get_sub_field('images');
            }
        }
        return $gallery_data;
    }

    private function get_chose_us_data()
    {
        $chose_us_data = [
            'chose_us_main_header' => get_field('chose_us_main_header', 'option'),
            'chose_us_caption' =>  get_field('chose_us_caption', 'option'),
            'chose_us_options' => [],
        ];

        if (have_rows('chose_us', 'option')) {
            while (have_rows('chose_us', 'option')) {
                the_row();
                $chose_us_data['chose_us_options'][] = [
                    'chose_us_icon' => get_sub_field('chose_us_icon', 'option'),
                    'chose_us_option_header' => get_sub_field('chose_us_option_header', 'option'),
                    'chose_us_description' => get_sub_field('chose_us_description', 'option'),
                ];
            }
        }
        return $chose_us_data;
    }

    public static function init()
    {
        static $instance = false;
        if (! $instance) {
            $instance = new Home_Section();
        }
        return $instance;
    }

    public function get_team_section_data()
    {
        $team_data = [
            'appointment_button' => get_field('appointment_button', 'option'),
            'team_title' => get_field('team_title', 'option'),
            'team_caption' => get_field('team_caption', 'option'),
            'team_profiles' => [],
        ];

        if (have_rows('team_profile', 'option')) {
            while (have_rows('team_profile', 'option')) {
                the_row();
                $team_data['team_profiles'][] = [
                    'image' => get_sub_field('image', 'option'),
                    'name' => get_sub_field('name', 'option'),
                    'role' => get_sub_field('role', 'option'),
                ];
            }
        }

        return $team_data;
    }

    private function get_blog_gallery_data()
    {
        $gallery_data = [];
        if (have_rows('blog_images')) {
            while (have_rows('blog_images')) {
                the_row();
                $gallery_data[] = get_sub_field('image');
            }
        }
        return $gallery_data;
    }
}
Home_Section::init();
