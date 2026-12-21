# Release Checklist

## Code quality
- [ ] `composer lint` (PHPCS, WordPress Coding Standards) passes.
- [ ] `composer test` (PHPUnit) passes on supported PHP/WP matrix.
- [ ] `php -l` clean on all PHP files. (Verified for 1.0.0.)
- [ ] No `error_log`/`var_dump`/debug output left in.
- [ ] No hard-coded secrets; no committed logs.

## Security review
- [ ] Every state-changing action: capability + nonce verified.
- [ ] All output escaped; all input sanitized/validated.
- [ ] No raw tokens/passwords/cookies stored or exposed (DB, logs, JS, REST).
- [ ] Idle deadline cannot be bypassed by client timers or background requests.
- [ ] Username change preserves ID/roles/caps/ownership; no self-lockout.
- [ ] REST/Heartbeat/AJAX idle behavior verified.

## Functional QA
- [ ] Fresh install → activate → defaults seeded, log table created.
- [ ] Enable idle policy; confirm server logout after timeout.
- [ ] Warning dialog appears; "Stay logged in" extends; "Log out now" ends session.
- [ ] Multiple tabs behave predictably.
- [ ] Username change (self + other) works; sessions invalidated; admin not locked out.
- [ ] Reset-to-defaults restores safe config.
- [ ] `SAALSG_DISABLE` recovery works.
- [ ] Diagnostics reflect the real environment.
- [ ] Uninstall removes options, table, capability, cron (single + multisite).

## Metadata
- [ ] Version in plugin header, `SAALSG_VERSION`, `readme.txt` Stable tag, CHANGELOG all match.
- [ ] `Tested up to` current.
- [ ] Translations are served by translate.wordpress.org (no bundled `languages/` folder needed).
- [ ] `bin/build-zip.sh` run and the ZIP passes Plugin Check with no errors.

## GitHub
- [ ] README, LICENSE, CHANGELOG, SECURITY, CONTRIBUTING present.
- [ ] CI green on all matrix combinations.
- [ ] `.gitignore` excludes build artifacts and vendor.

## WordPress.org (prepare separately — do not claim approval)
- [ ] `readme.txt` validates against the readme validator.
- [ ] Assets (icon/banner/screenshots) prepared.
- [ ] Trunk/tag SVN layout prepared.
- [ ] Guidelines compliance reviewed.
