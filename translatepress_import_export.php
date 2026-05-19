<?php
/*
Plugin Name: TranslatePress Export Import
Description: Export and import TranslatePress translations with backup and rollback functionality.
Author: Export Japan Inc.
Author URI: mailto:infosys@export-japan.co.jp
Version: 1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: translatepress-import-export

TranslatePress Export Import is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by the Free
Software Foundation, either version 2 of the License, or (at your option) any
later version.
*/

use TPExportImport\Main;
use TPExportImport\Activator;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Define plugin constants
define('TP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TP_PLUGIN_BACKUP_DIR', WP_CONTENT_DIR . '/tp_backups');

// Autoload Classes
spl_autoload_register(function ($class) {
    $prefix = 'TPExportImport\\';
    $base_dir = TP_PLUGIN_DIR . 'includes/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Plugin activation hook
register_activation_hook(__FILE__, [Activator::class, 'activate']);

// Initialize Plugin
add_action('plugins_loaded', [Main::class, 'init']);
