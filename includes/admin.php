<?php
namespace AVQ;

if (!defined('ABSPATH')) exit;

// Admin column for vote counts
add_filter('manage_quiz_question_posts_columns', function($cols) {
    $cols['avq_votes'] = __('Votes', 'advanced-voting-quiz');
    return $cols;
});
add_action('manage_quiz_question_posts_custom_column', function($col, $post_id) {
    if ($col === 'avq_votes') {
        global $wpdb;
        $table = $wpdb->prefix . 'avq_votes';
        $count = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE question_id=%d", $post_id));
        echo intval($count);
    }
}, 10, 2);

// Simple settings page
add_action('admin_menu', function() {
    add_submenu_page('edit.php?post_type=quiz_question', __('AVQ Settings','advanced-voting-quiz'), __('AVQ Settings','advanced-voting-quiz'), 'manage_options', 'avq-settings', function() {
        ?>
        <div class="wrap"><h1>AVQ Settings</h1>
        <form method="post" action="options.php">
        <?php settings_fields('avq_settings'); do_settings_sections('avq_settings'); ?>
        <table class="form-table">
            <tr><th>Allow Guests</th><td><input type="checkbox" name="avq_allow_guests" value="1" <?php checked(get_option('avq_allow_guests','1'),'1'); ?> /></td></tr>
        </table>
        <?php submit_button(); ?>
        </form></div>
        <?php
    });
});

add_action('admin_init', function() {
    register_setting('avq_settings','avq_allow_guests');
});
