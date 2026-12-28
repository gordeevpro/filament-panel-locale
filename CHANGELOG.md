# Changelog

All notable changes to `gordeevpro/filament-panel-locale` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Added `SECURITY.md`, Dependabot configuration, and `CHANGELOG.md`.

### Changed

- Hardened GitHub Actions workflows, updated `actions/checkout` to `v7.0.1`, updated cover image, and switched `release.yml` to read notes from `CHANGELOG.md`.

### Fixed

- Teleported the panel locale dropdown out of the topbar `overflow-x-clip` container and bound submit items to the form via an explicit `id`/`form` attribute.

## [1.0.0] - 2026-12-17

### Added

- Initial standalone Filament 5 panel locale switcher (`gordeevpro/filament-panel-locale`).
- Bilingual documentation (`README.md`, `README.ru.md`), cover image, screenshots, Boosty funding metadata, and Apache-2.0 license with attribution notice.

[Unreleased]: https://github.com/gordeevpro/filament-panel-locale/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/gordeevpro/filament-panel-locale/releases/tag/v1.0.0
