<?php
namespace TPExportImport;
class BackupManager {
    public static function create_backup($backup_file) {
        global $wpdb;

        $tables = $wpdb->get_col("SHOW TABLES LIKE '{$wpdb->prefix}trp_%'");
        $sql = "";

        foreach ($tables as $table) {
            $rows = $wpdb->get_results("SELECT * FROM $table", ARRAY_A);

            $sql .= "DROP TABLE IF EXISTS $table;\n";
            $create_table = $wpdb->get_row("SHOW CREATE TABLE $table", ARRAY_N);
            $sql .= $create_table[1] . ";\n\n";

            foreach ($rows as $row) {
                $sql .= "INSERT INTO $table VALUES(";
                $sql .= implode(", ", array_map(fn($value) => $wpdb->_real_escape($value), $row));
                $sql .= ");\n";
            }
        }

        file_put_contents($backup_file, $sql);
    }

    public static function restore_backup($backup_file) {
        global $wpdb;

        if (file_exists($backup_file)) {
            $commands = file_get_contents($backup_file);
            $wpdb->query($commands);
        } else {
            wp_redirect(admin_url('admin.php?page=tp-export-import&error=Backup file not found. Rollback failed.'));
            exit;
        }
    }

    public static function rollback() {
        $backup_files = glob(TP_PLUGIN_BACKUP_DIR . '/tp_backup_*.sql');
        if (empty($backup_files)) {
            wp_redirect(admin_url('admin.php?page=tp-export-import&error=No backup files found for rollback.'));
            exit;
        }

        usort($backup_files, function ($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $latest_backup = $backup_files[0];
        self::restore_backup($latest_backup);

        wp_redirect(admin_url('admin.php?page=tp-export-import&message=Rollback successful.'));
        exit;
    }
}