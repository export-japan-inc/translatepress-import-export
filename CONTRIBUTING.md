# Contributing

Thank you for helping improve TranslatePress Export Import. Anyone can use, study, modify, share, and contribute to this project under the GPLv2-or-later license.

## How to Contribute

You can contribute by:

- Reporting bugs with clear steps to reproduce.
- Suggesting improvements or new features.
- Improving documentation.
- Submitting pull requests with fixes or enhancements.

## Reporting Issues

When opening an issue, please include:

- WordPress version.
- PHP version.
- TranslatePress version.
- Plugin version.
- Steps to reproduce the issue.
- Expected result and actual result.
- Relevant error messages or screenshots, if available.

Do not include credentials, private keys, database dumps, or other sensitive data.

## Pull Request Workflow

1. Fork the repository.
2. Create a focused branch from `main`.
3. Make the smallest practical change that solves the issue.
4. Follow the existing project structure and WordPress coding conventions.
5. Test the affected export, import, backup, and rollback behavior when relevant.
6. Open a pull request with a clear summary and test notes.

## Coding Guidelines

- Keep changes focused and easy to review.
- Follow WordPress PHP Coding Standards where practical.
- Reuse existing classes and helpers before adding new abstractions.
- Keep database operations safe and reversible.
- Do not add code that clears, truncates, or resets database tables without explicit approval.
- Escape output and validate input when adding user-facing or admin-facing behavior.

## Licensing of Contributions

By submitting a contribution, you agree that your contribution is licensed under the same license as this project: GPLv2 or later.

This project uses the inbound-equals-outbound model, meaning contributions are accepted under the same terms used to distribute the project.

## Local Development

1. Install WordPress locally.
2. Install and activate TranslatePress.
3. Place this plugin in `wp-content/plugins/translatepress-import-export-tool`.
4. Activate **TranslatePress Export Import** from the WordPress admin plugins screen.
5. Test changes through the **TP Export/Import** admin menu.

## Security

If you find a security issue, please report it privately to the maintainers before publishing details publicly.
