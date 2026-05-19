<?php
namespace TPExportImport;

class Activator {
    public static function activate() {
        if (!file_exists(TP_PLUGIN_BACKUP_DIR)) {
            if (!mkdir($concurrentDirectory = TP_PLUGIN_BACKUP_DIR, 0755, true) && !is_dir($concurrentDirectory)) {
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $concurrentDirectory));
            }
        }
    }
}