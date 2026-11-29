# Changelog

All notable changes to `filament-sensible-defaults` will be documented in this file.

## 3.1.2 - 2026-11-29

### Fixed

- `translate_labels` no longer crashes when a label matches a lang group file name (e.g. `'validation'`, or `'Site'` next to `lang/<locale>/site.php` on a case-insensitive filesystem). The label is kept as-is instead of resolving to the whole group array (#43, #44).

## 3.1.1 - 2026-10-24

### What's Changed

* docs: add Buy Me a Coffee sponsor link by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/2
* chore: add GitHub Sponsors to FUNDING.yml by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/5
* ci: standardize update-changelog workflow (3.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/11
* ci: standardize dependabot config by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/12
* ci: standardize tests workflow (3.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/15
* ci: standardize tests workflow (3.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/18
* ci: auto-merge dependabot github-actions minor/patch by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/21
* ci: let the Pint workflow push its fixes by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/24
* build(deps): Bump shivammathur/setup-php from 2.37.2 to 2.40.0 in the actions-deps group by @dependabot[bot] in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/26
* perf: register sensible defaults without autoloading Filament classes (3.x) by @jeffersongoncalves in https://github.com/jeffersongoncalves/filament-sensible-defaults/pull/31

**Full Changelog**: https://github.com/jeffersongoncalves/filament-sensible-defaults/compare/3.1.0...3.1.1

## 3.1.0 - 2026-08-28

**Full Changelog**: https://github.com/jeffersongoncalves/filament-sensible-defaults/compare/3.0.1...3.1.0

## 3.0.1 - 2026-06-23

Default currency changed to USD.

## 3.0.0 - 2026-06-23

Filament v5 support (branch 3.x). Requires filament/filament ^5.0, PHP ^8.3, Laravel ^12|^13.

## 1.0.1 - 2026-06-20

Fix: run the test suite with --no-coverage in CI so PHPUnit no longer aborts (coverage: none runner + <coverage> report config). No code changes; the package remains PHP 8.3+/Filament v5 compatible.

## 1.0.0 - 2026-06-20

- Initial release
