<?php
namespace AVQ;

if (!defined('ABSPATH')) exit;

// REST routes for results and leaderboard
add_action('rest_api_init', function() {
    register_rest_route('quiz/v1', '/results/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => function($request) {
            $id = intval($request['id']);
            return AVQ\ajax::get_results($id);
        },
        'permission_callback' => '__return_true'
    ));

    register_rest_route('quiz/v1', '/leaderboard', array(
        'methods' => 'GET',
        'callback' => function() {
            global $wpdb;
            $table = $wpdb->prefix . 'avq_votes';
            // leaderboard: users by correct answers is not possible here, so we show top voters per question counts
            $rows = $wpdb->get_results("SELECT user_id, COUNT(*) as cnt FROM {$table} WHERE user_id IS NOT NULL GROUP BY user_id ORDER BY cnt DESC LIMIT 20");
            $data = array();
            foreach ($rows as $r) {
                $user = get_userdata($r->user_id);
                $data[] = array('user_id' => $r->user_id, 'display_name' => $user ? $user->display_name : 'User #'.$r->user_id, 'votes' => intval($r->cnt));
            }
            return $data;
        },
        'permission_callback' => '__return_true'
    ));
});
