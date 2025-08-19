<?php
if (! defined('ABSPATH')) {
	exit;
}
class My_Widget extends WP_Widget
{
	public function __construct()
	{
		parent::__construct(
			'most_viewed_posts_widget',
			'Most viewed post Widget',
			array('description' => __('widget for displaying most viewed posts', 'gymlife-master'))
		);

		add_action('widgets_init', array($this, 'register_popular_post_widget'));
	}

	public function widget($args, $instance)
	{
		$arguments = array(
			'meta_key' => 'post_views_count',
			'orderby' => 'meta_value_num',
			'order' => 'DESC',
			'posts_per_page' => $instance['number_of_posts']
		);
		$query = new WP_Query($arguments);
		if ($query->have_posts()) { ?>
			<?php echo $args['before_widget'];
			if (!empty($instance['title'])) : ?>
				<?php echo $args['before_title'] . $instance['title'] . $args['after_title']; ?>
			<?php endif ?>
			<?php while ($query->have_posts()) :
				$query->the_post(); ?>
				<?php $thumbnail = get_field('featured_post_thumbnail'); ?>
				<div class="latest-item">
					<?php $thumbnail_url = $thumbnail['url'] ?? get_template_directory_uri() . '/assets/img/latest-2.jpg'  ?>
					<div class="li-pic">
						<img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($thumbnail['alt'] ?: 'featured-post'); ?>">
					</div>
					<div class="li-text">
						<h6><a href="<?php the_permalink() ?>"><?php echo (wp_trim_words(get_the_title(), 8) ?: 'Click to read'); ?></a></h6>
						<span class="li-time"><?php echo (get_the_time('d/m/Y')) ?></span>
					</div>
				</div>
		<?php
			endwhile;
			echo $args['after_widget'];
		}
	}

	public function form($instance)
	{
		$title = isset($instance['title']) ? $instance['title'] : __('New title', 'gymlife-master');
		$number_of_posts = isset($instance['number_of_posts']) ? $instance['number_of_posts'] : 5;
		?>
		<p>
			<label for="<?php echo $this->get_field_name('title'); ?>"><?php _e('Title:'); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_name('number_of_posts'); ?>"><?php _e('Number of Posts:', 'gymlife-master'); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id('number_of_posts'); ?>" name="<?php echo $this->get_field_name('number_of_posts'); ?>" type="number" value="<?php echo esc_attr($number_of_posts); ?>" min="1" />
		</p>
<?php
	}

	public function update($new_instance, $old_instance)
	{
		$instance = array();

		$instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';


		$number_of_posts = (!empty($new_instance['number_of_posts'])) ? intval($new_instance['number_of_posts']) : 5;
		$instance['number_of_posts'] = ($number_of_posts > 5) ? 5 : $number_of_posts;

		return $instance;
	}

	public function register_popular_post_widget()
	{
		register_widget('My_Widget');
	}

	public static function init()
	{
		static $instance = false;
		if (!$instance) {
			$instance = new My_Widget();
		}
		return $instance;
	}
}
My_Widget::init();
