<?php
namespace AVQ;

if (!defined('ABSPATH')) exit;

class install {
    public static function activate() {
        global $wpdb;
        $table = $wpdb->prefix . 'avq_votes';
        $charset = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            question_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NULL,
            ip VARCHAR(45) NULL,
            choice_index INT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) {$charset};";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public static function uninstall() {
        global $wpdb;
        $table = $wpdb->prefix . 'avq_votes';
        $wpdb->query("DROP TABLE IF EXISTS {$table}"); // careful: removes data
    }
}
