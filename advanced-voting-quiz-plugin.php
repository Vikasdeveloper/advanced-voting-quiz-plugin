<?php
/**
 * Plugin Name: Advanced Voting & Quiz Plugin
 * Description: A lightweight, secure voting/quiz plugin with AJAX voting, REST endpoints, leaderboard, and admin settings.
 * Version: 1.0.0
 * Author: Vikas Rana
 * Text Domain: advanced-voting-quiz
 */

if (!defined('ABSPATH')) exit;

define('AVQ_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AVQ_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AVQ_PLUGIN_FILE', __FILE__);

require_once AVQ_PLUGIN_DIR . 'includes/cpt.php';
require_once AVQ_PLUGIN_DIR . 'includes/install.php';
require_once AVQ_PLUGIN_DIR . 'includes/ajax.php';
require_once AVQ_PLUGIN_DIR . 'includes/rest.php';
require_once AVQ_PLUGIN_DIR . 'includes/admin.php';

// Enqueue assets
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('avq-frontend', AVQ_PLUGIN_URL . 'assets/js/avq-frontend.js', array('jquery'), '1.0.0', true);
    wp_localize_script('avq-frontend', 'avq', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'rest_url' => esc_url_raw(rest_url('quiz/v1')),
        'nonce' => wp_create_nonce('wp_rest'),
    ));
    wp_enqueue_style('avq-style', AVQ_PLUGIN_URL . 'assets/css/avq-style.css');
});

// Shortcode to display quiz
add_shortcode('avq_quiz', function($atts) {
    $atts = shortcode_atts(array('id' => 0), $atts, 'avq_quiz');
    $post_id = intval($atts['id']);
    if (!$post_id) return '<p>No question specified.</p>';
    if (get_post_type($post_id) !== 'quiz_question') return '<p>Invalid question ID.</p>';

    $choices = get_post_meta($post_id, 'avq_choices', true);
    if (!$choices) return '<p>No choices configured.</p>';
    $choices = json_decode($choices, true);

    $html = '<div class="avq-quiz" data-qid="'.esc_attr($post_id).'">';
    $html .= '<h3>'.esc_html(get_the_title($post_id)).'</h3>';
    $html .= '<ul class="avq-choices">';
    foreach ($choices as $index => $choice) {
        $html .= '<li><button class="avq-choice" data-choice="'.esc_attr($index).'">'.esc_html($choice).'</button></li>';
    }
    $html .= '</ul>';
    $html .= '<div class="avq-result" style="display:none;"></div>';
    $html .= '</div>';
    return $html;
});

// Activation/deactivation hooks
register_activation_hook(__FILE__, '\AVQ\install::activate');
register_uninstall_hook(__FILE__, '\AVQ\install::uninstall');
