<?php
namespace AVQ;

if (!defined('ABSPATH')) exit;

// Register custom post type for quiz questions
add_action('init', function() {
    $labels = array(
        'name' => __('Quiz Questions', 'advanced-voting-quiz'),
        'singular_name' => __('Quiz Question', 'advanced-voting-quiz'),
    );
    register_post_type('quiz_question', array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => false,
        'show_in_rest' => true,
        'supports' => array('title','editor'),
    ));
});

// Add meta box for choices and end time & hide flag
add_action('add_meta_boxes', function() {
    add_meta_box('avq_choices_box', __('Choices & Settings', 'advanced-voting-quiz'), function($post) {
        wp_nonce_field('avq_save_choices', 'avq_choices_nonce');
        $choices = get_post_meta($post->ID, 'avq_choices', true);
        $choices = $choices ? json_decode($choices, true) : array('Option 1', 'Option 2');
        $ends_at = get_post_meta($post->ID, 'avq_ends_at', true);
        $hide = get_post_meta($post->ID, 'avq_hide', true);
        ?>
        <p><label><?php _e('Choices (one per line)', 'advanced-voting-quiz'); ?></label></p>
        <textarea name="avq_choices_text" rows="6" style="width:100%;"><?php echo esc_textarea(implode("\n", $choices)); ?></textarea>
        <p><label><?php _e('Voting ends at (YYYY-MM-DD HH:MM) - optional', 'advanced-voting-quiz'); ?></label></p>
        <input type="text" name="avq_ends_at" value="<?php echo esc_attr($ends_at); ?>" style="width:100%;" />
        <p><label><input type="checkbox" name="avq_hide" value="1" <?php checked($hide, '1'); ?> /> <?php _e('Hide question (no voting)', 'advanced-voting-quiz'); ?></label></p>
        <?php
    }, 'quiz_question', 'normal', 'high');
});

// Save meta
add_action('save_post', function($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['avq_choices_nonce']) || !wp_verify_nonce($_POST['avq_choices_nonce'], 'avq_save_choices')) return;
    if (get_post_type($post_id) !== 'quiz_question') return;

    $text = sanitize_textarea_field($_POST['avq_choices_text'] ?? '');
    $lines = array_values(array_filter(array_map('trim', explode("\n", $text))));
    if (!$lines) $lines = array('Option 1','Option 2');
    update_post_meta($post_id, 'avq_choices', wp_json_encode($lines));

    $ends_at = sanitize_text_field($_POST['avq_ends_at'] ?? '');
    update_post_meta($post_id, 'avq_ends_at', $ends_at);

    $hide = isset($_POST['avq_hide']) && $_POST['avq_hide'] ? '1' : '0';
    update_post_meta($post_id, 'avq_hide', $hide);
});
