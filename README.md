
# TranslatePress Export Import Plugin

## Description
The **TranslatePress Export Import** plugin enables exporting and importing TranslatePress translation tables. It also provides a robust backup and rollback mechanism to ensure data integrity during import operations.

## Features
- Export all TranslatePress translation tables as a CSV file.
- Import translation data from a CSV file.
- Automatically backup the database before every import.
- Rollback to the latest backup if errors occur during import.
- User-friendly admin interface with professional notifications for success and errors.

## Installation
1. Download the plugin and upload it to your WordPress site's `wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.

## Usage
### Export Translations
1. Navigate to **TP Export/Import** in the WordPress admin menu.
2. Click on the **Export Translations** button to download a CSV file containing all TranslatePress data.

### Import Translations
1. Navigate to **TP Export/Import** in the WordPress admin menu.
2. Select a CSV file with translation data in the **Import Data** section.
3. Click the **Import Translations** button.

### Rollback
1. Navigate to **TP Export/Import** in the WordPress admin menu.
2. Click the **Rollback Last Backup** button to restore the last database backup.

## Error Handling
- Displays professional error messages for issues such as missing files or database problems.
- Automatically rolls back changes if an error occurs during the import process.

## Contributing
Contributions are welcome from anyone. You can report bugs, suggest features, improve documentation, or submit pull requests.

Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

## License
This project is free software licensed under the **GNU General Public License v2.0 or later**.

You may use, modify, redistribute, and contribute to this project under the terms of the [LICENSE](LICENSE) file.

## Changelog
### 1.1
- Added professional admin notices for success and error messages.
- Improved error handling and logging during export and import operations.

## Author
**Export Japan Inc. / System Team**

Email: [infosys@export-japan.co.jp](mailto:infosys@export-japan.co.jp)
