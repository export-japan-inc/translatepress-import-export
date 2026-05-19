# Security Policy

## Supported Versions

Security fixes are provided for the latest released version of TranslatePress Export Import.

| Version | Supported |
| --- | --- |
| Latest | Yes |
| Older versions | No |

## Reporting a Vulnerability

Please do not open a public issue for suspected security vulnerabilities.

Report vulnerabilities privately by using GitHub private vulnerability reporting if it is enabled for this repository. If that is not available, contact the maintainers at:

`infosys@export-japan.co.jp`

Please include:

- A clear description of the issue.
- Steps to reproduce the issue.
- Impact and affected versions, if known.
- Any proof-of-concept details needed to verify the issue.

Do not include production credentials, private data, or database dumps.

## Response Expectations

We aim to acknowledge valid security reports within 5 business days. After validation, we will coordinate a fix and release timeline before public disclosure.

## Scope

In scope:

- Vulnerabilities in this plugin's export, import, backup, rollback, and admin flows.
- Authentication, authorization, nonce, capability, file handling, CSV parsing, or database safety issues related to this plugin.

Out of scope:

- Issues in WordPress core, TranslatePress, PHP, web servers, or hosting configuration unless this plugin directly introduces the risk.
- Social engineering or physical attacks.
- Reports that require access to private systems without authorization.
