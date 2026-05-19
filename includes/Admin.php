<?php
namespace TPExportImport;

class Admin {
    public static function init() {
        add_action('admin_menu', [self::class, 'register_admin_menu']);
    }

    public static function register_admin_menu() {
        add_menu_page(
            'TranslatePress Export Import',
            'TP Export/Import',
            'manage_options',
            'tp-export-import',
            [self::class, 'admin_page'],
            'dashicons-migrate'
        );
    }

    public static function admin_page() {
        $message = isset($_GET['message']) ? sanitize_text_field($_GET['message']) : '';
        $error = isset($_GET['error']) ? sanitize_text_field($_GET['error']) : '';
        ?>
        <div class="wrap">
            <h1>TranslatePress Export/Import</h1>

            <?php if ($message): ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php echo esc_html($message); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php echo esc_html($error); ?></p>
                </div>
            <?php endif; ?>

            <form action="admin-post.php" method="post">
                <h2>Export Data</h2>
                <input type="hidden" name="action" value="tp_export">
                <button type="submit" class="button button-primary">Export Translations</button>
            </form>
            <hr>
            <form action="admin-post.php" method="post" enctype="multipart/form-data">
                <h2>Import Data</h2>
                <input type="hidden" name="action" value="tp_import">
                <input type="file" name="tp_csv_file" accept=".csv" required>
                <button type="submit" class="button button-primary">Import Translations</button>
            </form>
            <hr>
            <form action="admin-post.php" method="post">
                <h2>Rollback</h2>
                <input type="hidden" name="action" value="tp_rollback">
                <button type="submit" class="button button-secondary">Rollback Last Backup</button>
            </form>
        </div>
        <?php
    }
}

// Handle Rollback Request
add_action('admin_post_tp_rollback', function () {
    BackupManager::rollback();
});
add_action('admin_post_tp_export', function () {
    Exporter::export();
});

add_action('admin_post_tp_import', function () {
    if (isset($_FILES['tp_csv_file']) && !empty($_FILES['tp_csv_file']['tmp_name'])) {
        Importer::import($_FILES['tp_csv_file']['tmp_name']);
        wp_redirect(admin_url('admin.php?page=tp-export-import&import=success'));
        exit;
    } else {
        wp_die('No file uploaded or invalid file.');
    }
});