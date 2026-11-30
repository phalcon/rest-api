# Changelog

All notable changes are documented here. The format is based on [Keep a Changelog][keep_a_changelog] and this project adheres to [Semantic Versioning][semantic_versioning].

## [5.1.1](https://github.com/phalcon/rest-api/releases/tag/v5.1.1) (2026-11-30)

### Added

- The CI runs the tests on PHP 8.5 and 8.6

### Changed

- The development requirements for `phalcon/phalcon`, `phalcon/phql` and `phalcon/ide-stubs` are now `^6.0`, `^1.0` and `^5.24` (the stable releases)

### Fixed

- The CI loads the Phalcon extension one time. PHP does not show "Module phalcon is already loaded" anymore


[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html
