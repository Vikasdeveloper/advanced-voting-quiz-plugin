<?php
namespace AVQ;

if (!defined('ABSPATH')) exit;

// AJAX handler for voting (both logged-in and guest via IP)
add_action('wp_ajax_avq_vote', function() {
    AVQ\ajax::handle_vote();
});
add_action('wp_ajax_nopriv_avq_vote', function() {
    AVQ\ajax::handle_vote();
});

class ajax {
    public static function handle_vote() {
        if (!isset($_POST['question_id']) || !isset($_POST['choice'])) {
            wp_send_json_error('Missing parameters', 400);
        }

        $question_id = intval($_POST['question_id']);
        $choice = intval($_POST['choice']);
        $nonce = $_POST['nonce'] ?? '';

        if (!wp_verify_nonce($nonce, 'avq_nonce')) {
            wp_send_json_error('Invalid nonce', 403);
        }

        $post = get_post($question_id);
        if (!$post || $post->post_type !== 'quiz_question') {
            wp_send_json_error('Invalid question', 404);
        }

        $hide = get_post_meta($question_id, 'avq_hide', true);
        if ($hide === '1') {
            wp_send_json_error('Voting disabled', 403);
        }

        $ends_at = get_post_meta($question_id, 'avq_ends_at', true);
        if ($ends_at && strtotime($ends_at) <= time()) {
            wp_send_json_error('Voting finished', 403);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'avq_votes';

        $user_id = get_current_user_id() ?: null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        // Prevent multiple votes: if logged in, check user_id; otherwise check ip for that question
        if ($user_id) {
            $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE question_id=%d AND user_id=%d", $question_id, $user_id));
            if ($exists) wp_send_json_error('Already voted', 409);
        } else {
            $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE question_id=%d AND ip=%s", $question_id, $ip));
            if ($exists) wp_send_json_error('Already voted (IP)', 409);
        }

        // Record vote
        $inserted = $wpdb->insert($table, array(
            'question_id' => $question_id,
            'user_id' => $user_id,
            'ip' => $ip,
            'choice_index' => $choice,
            'created_at' => current_time('mysql', 1)
        ), array('%d','%d','%s','%d','%s'));

        if (!$inserted) wp_send_json_error('DB error', 500);

        // Return new results
        $results = self::get_results($question_id);
        wp_send_json_success($results);
    }

    public static function get_results($question_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'avq_votes';
        $total = (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE question_id=%d", $question_id));
        $choices = get_post_meta($question_id, 'avq_choices', true);
        $choices = $choices ? json_decode($choices, true) : array();

        $counts = array_fill(0, max(1, count($choices)), 0);
        if ($total > 0) {
            $rows = $wpdb->get_results($wpdb->prepare("SELECT choice_index, COUNT(*) as cnt FROM {$table} WHERE question_id=%d GROUP BY choice_index", $question_id));
            foreach ($rows as $r) {
                $idx = intval($r->choice_index);
                $counts[$idx] = intval($r->cnt);
            }
        }
        $percent = array();
        foreach ($counts as $c) {
            $percent[] = $total ? round(($c / $total) * 100, 2) : 0;
        }

        return array('total' => $total, 'counts' => $counts, 'percent' => $percent, 'choices' => $choices);
    }
}
