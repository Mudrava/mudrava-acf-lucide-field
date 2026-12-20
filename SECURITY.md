# Security Policy

## Supported Versions

Currently, the latest release and the previous minor line receive security updates.

| Version | Supported          |
| ------- | ------------------ |
| 1.10.x  | :white_check_mark: |
| 1.9.x   | :white_check_mark: |
| < 1.9   | :x:                |

## Reporting a Vulnerability

We take the security of this plugin seriously. If you discover a vulnerability, please do NOT open a public issue.

Instead, please email us at **security@mudrava.com** with the details of the vulnerability, explaining the steps to reproduce it. We will reply as soon as possible, give an estimate on when the fix will be available, and keep you informed of the progress.

## Security Posture

- Bundled icon markup passes through a strict element and attribute allowlist at build time (`data/allowed-svg.json`) and again through `wp_kses()` at runtime. Custom SVG uploads and stored files use a recursive DOM allowlist that removes dangerous elements and URL or expression paint values.
- The REST icon catalog (`wp-json/mudrava-lucide/v1/icons`) and symbol batch route (`wp-json/mudrava-lucide/v1/icons/symbols`) default to logged-in users and can be widened or tightened via the `mudrava_lucide_field_icons_permission` filter.
- All output is escaped at render time (`esc_html`, `esc_attr`, `esc_url`); stored values are sanitized on save (`update_value`) and validated on save (`validate_value`). Non scalar request values are rejected safely.
- The plugin stores custom icon files and manifest metadata, but no credentials or secret options. Runtime icon rendering makes no external HTTP requests. Build and upstream update tools can make requests only when explicitly run by a maintainer.

Thank you for helping keep the WordPress community secure.
