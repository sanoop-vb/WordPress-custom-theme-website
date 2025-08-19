<?php
$team_section =  Home_Section::init();
$team_data = $team_section->get_data('team');

$team_title = $team_data['team_title'];
$team_caption = $team_data['team_caption'];
$appointement_button = $team_data['appointment_button'];
$team_profile = $team_data['team_profiles']
?>

<section class="team-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="team-title">
                    <?php if ($team_title || $team_caption) : ?>
                        <div class="section-title">
                            <span><?php echo esc_html($team_title); ?></span>
                            <h2><?php echo esc_html($team_caption); ?></h2>
                        </div>
                    <?php endif; ?>
                    <?php if ($team_data['appointment_button']) : ?>
                        <a href="<?php echo esc_url($team_data['appointment_button']['url']); ?>" class="primary-btn btn-normal appoinment-btn" target="<?php echo esc_attr($team_data['appointment_button']['target']); ?>">
                            <?php echo esc_html($team_data['appointment_button']['title'] ?: 'Appointment'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if (!empty($team_profile)): ?>
                <div class="ts-slider owl-carousel">
                    <?php foreach ($team_profile as $profile) : ?>
                        <?php if ($profile['image']) : ?>
                            <div class="col-lg-4">
                                <div class="ts-item set-bg" data-setbg="<?php echo esc_url($profile['image']['url']); ?>">
                                    <?php if ($profile['name'] || $profile['role']) : ?>
                                        <div class="ts_text">
                                            <h4><?php echo esc_html($profile['name']); ?></h4>
                                            <span><?php echo esc_html($profile['role']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Team Section End -->