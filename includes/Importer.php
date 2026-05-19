<?php
namespace TPExportImport;

class Importer {
    public static function import($file_path) {
        global $wpdb;

        $backup_file = TP_PLUGIN_BACKUP_DIR . '/tp_backup_' . date('Y-m-d_H-i-s') . '.sql';
        BackupManager::create_backup($backup_file);

        $file = fopen($file_path, 'r');
        $current_table = '';
        $columns = [];

        try {
            while (($line = fgetcsv($file)) !== false) {
                if (strpos($line[0], 'Table:') === 0) {
                    $current_table = trim(str_replace('Table:', '', $line[0]));
                    if (strpos($current_table, $wpdb->prefix) !== 0) {
                        $current_table = $wpdb->prefix . $current_table;
                    }
                    $columns = [];
                } elseif (empty($columns)) {
                    $columns = $line;
                } else {
                    // Skip if columns and line counts do not match
                    if (count($columns) !== count($line)) {
                        continue;
                    }
                    $data = array_combine($columns, $line);
                    $wpdb->replace($current_table, $data);
                }
            }
            fclose($file);
            wp_redirect(admin_url('admin.php?page=tp-export-import&message=Data imported successfully.'));
            exit;
        } catch (Exception $e) {
            fclose($file);
            BackupManager::restore_backup($backup_file);
            wp_redirect(admin_url('admin.php?page=tp-export-import&error=' . urlencode('Error during import: ' . $e->getMessage())));
            exit;
        }
    }
}