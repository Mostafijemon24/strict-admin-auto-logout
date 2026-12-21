# Contributing

Thanks for your interest in improving Strict Admin Auto-Logout & Security Guard.

## Development setup

```bash
composer install
```

## Coding standards

This project follows the WordPress Coding Standards.

```bash
composer lint       # phpcs
composer lint:fix   # phpcbf (auto-fix where possible)
```

- Unique prefixes: functions `saalsg_`, constants/classes `SAALSG_` / `SAALSG`.
- Text domain: `strict-admin-auto-logout-security-guard` (must match the WordPress.org slug).
- Build the WordPress.org ZIP with `bin/build-zip.sh` (writes `dist/strict-admin-auto-logout-security-guard.zip`).
- Guard files with `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
- Escape on output, sanitize on input, verify nonces and capabilities for every
  state-changing action.

## Tests

PHPUnit tests live in `tests/` and run against the WordPress test suite.

```bash
composer test
```

Please do not include fabricated or skipped-but-claimed test results in PRs.

## Pull requests

1. Open an issue describing the change first for anything non-trivial.
2. Keep PRs focused and small.
3. Update `CHANGELOG.md` and relevant `docs/`.
4. Never commit secrets, tokens, or real logs.

## Security issues

See [`SECURITY.md`](SECURITY.md). Report vulnerabilities privately.
