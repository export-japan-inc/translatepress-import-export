<?php
namespace TPExportImport;

class Exporter {
    public static function export() {
        global $wpdb;

        $tables = $wpdb->get_col("SHOW TABLES LIKE '{$wpdb->prefix}trp_%'");
        if (empty($tables)) {
            wp_redirect(admin_url('admin.php?page=tp-export-import&error=No TranslatePress tables found in the database.'));
            exit;
        }

        $filename = 'tp_translations_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=' . $filename);

        $fp = fopen('php://output', 'w');

        foreach ($tables as $table) {
            fputcsv($fp, ["Table: $table"]);
            $rows = $wpdb->get_results("SELECT * FROM $table", ARRAY_A);

            if (!empty($rows)) {
                fputcsv($fp, array_keys($rows[0])); // Write column headers
                foreach ($rows as $row) {
                    fputcsv($fp, $row); // Write row data
                }
            }
            fputcsv($fp, []); // Blank line between tables
        }

        fclose($fp);
        exit;
    }

}