<?php $get_in_touch_fields = [
    'address_icon' => get_field('address_icon', 'option'),
    'address' => get_field('address', 'option'),
    'contact_icon' => get_field('contact_icon', 'option'),
    'primary_number' => get_field('primary_number', 'option'),
    'secondary_number' => get_field('secondary_number', 'option'),
    'email_icon' => get_field('email_icon', 'option'),
    'email' => get_field('email', 'option'),
] ?>


<!-- Get In Touch Section Begin -->
<div class="gettouch-section">
    <div class="container">
        <div class="row">
            <?php if ($get_in_touch_fields['address']): ?>
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="<?php echo esc_attr($get_in_touch_fields['address_icon']) ?>"></i>
                        <p><?php echo esc_html($get_in_touch_fields['address']); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($get_in_touch_fields['primary_number'] || $get_in_touch_fields['secondary_number']): ?>
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="<?php echo esc_attr($get_in_touch_fields['contact_icon']) ?>"></i>
                        <ul>
                            <li><?php echo esc_html($get_in_touch_fields['primary_number']); ?></li>
                            <li><?php echo esc_html($get_in_touch_fields['secondary_number']); ?></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($get_in_touch_fields['email']): ?>
            <div class="col-md-4">
                <div class="gt-text email">
                    <i class="<?php echo esc_attr($get_in_touch_fields['email_icon']) ?>"></i>
                    <p><?php echo esc_html($get_in_touch_fields['email']); ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Get In Touch Section End -->