# Changelog

All notable changes to `filament-sensible-defaults` will be documented in this file.

## 2.1.2 - 2026-11-29

### Fixed

- `translate_labels` no longer crashes when a label matches a lang group file name (e.g. `'validation'`, or `'Site'` next to `lang/<locale>/site.php` on a case-insensitive filesystem). The label is kept as-is instead of resolving to the whole group array (#43, #45).

## 2.1.1 - 2026-10-24

### What's Changed

* docs: add Buy Me a Coffee sponsor link by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/4
* chore: add Buy Me a Coffee to FUNDING.yml by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/7
* ci: standardize update-changelog workflow (2.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/10
* ci: standardize tests workflow (2.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/14
* ci: standardize tests workflow (2.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/17
* ci: auto-merge dependabot github-actions minor/patch by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/20
* ci: let the Pint workflow push its fixes by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/23
* build(deps): Bump shivammathur/setup-php from 2.37.2 to 2.40.0 in the actions-deps group by @dependabot[bot] in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/25
* perf: register sensible defaults without autoloading Filament classes (2.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/30

**Full Changelog**: https://github.com/jeffersongoncalves/filament-sensible-defaults/compare/2.1.0...2.1.1

## 2.1.0 - 2026-08-28

**Full Changelog**: https://github.com/jeffersongoncalves/filament-sensible-defaults/compare/2.0.1...2.1.0

## 2.0.1 - 2026-06-23

Default currency changed to USD.

## 2.0.0 - 2026-06-23

Filament v4 support (branch 2.x). Requires filament/filament ^4.0, PHP ^8.2|^8.3|^8.4, Laravel ^11|^12.

## 1.0.1 - 2026-06-20

Fix: run the test suite with --no-coverage in CI so PHPUnit no longer aborts (coverage: none runner + <coverage> report config). No code changes; the package remains PHP 8.3+/Filament v5 compatible.

## 1.0.0 - 2026-06-20

- Initial release
