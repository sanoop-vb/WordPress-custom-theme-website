<?php
/**  
 * Template name:Home page
 */
?>

<?php get_header('meta') ?>
<?php get_header(); ?>

<!-- Hero Section Begin -->
<?php get_template_part('template-parts/home/home-banner') ?>
<!-- Hero Section End -->

<!-- ChoseUs Section Begin -->
<?php get_template_part('template-parts/parts/chose-us') ?>
<!-- ChoseUs Section End -->

<!-- Classes Section Begin -->
<?php get_template_part('template-parts/home/classes-section') ?>
<!-- Classes Section End -->

<!-- Banner Section Begin -->
<?php get_template_part('template-parts/parts/banner') ?>
<!-- Banner Section End -->

<!-- Pricing Section Begin -->
<?php get_template_part('template-parts/home/pricing-section') ?>
<!-- Pricing Section End -->

<!-- Gallery Section Begin -->
<?php get_template_part('template-parts/home/gallery-section') ?>
<!-- Gallery Section End -->

<!-- Team Section Begin -->
<?php get_template_part('template-parts/parts/team-section') ?>
<!-- Team Section End -->

<!-- Get In Touch Section Begin -->
<?php get_template_part('template-parts/parts/get-in-touch') ?>
<!-- Get In Touch Section End -->

<?php get_footer(); ?>