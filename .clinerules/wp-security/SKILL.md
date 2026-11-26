---
description: Apply secure coding practices to WordPress themes and plugins.
alwaysApply: true
---

# wp-security

- [ ] Protect forms and AJAX actions with nonces; verify each nonce server-side.
- [ ] Check authorization with `current_user_can()` before privileged operations.
- [ ] Sanitize and validate input with appropriate `sanitize_*` functions; escape output with context-appropriate `esc_*` functions.
- [ ] Use `wp_kses()` or an appropriate variant when allowing limited HTML.
- [ ] Use `$wpdb->prepare()` for database queries containing variable data.
- [ ] Keep secrets out of source code; use `wp-config.php` or environment configuration.
- [ ] Use secure cookies and security headers; keep implementations compatible with Content Security Policy (CSP).
- [ ] Disable XML-RPC when the site does not need it.
- [ ] Limit login attempts using a maintained, suitable control.
- [ ] Define and follow a prompt WordPress, theme, plugin, and dependency update policy.
- [ ] Enforce HTTPS everywhere, including admin and authenticated flows.
