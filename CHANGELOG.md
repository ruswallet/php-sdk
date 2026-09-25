# Changelog

All notable changes to `ruswallet/sdk` are documented here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.3] - 2026-09-25

### Changed
- The default `baseUrl` is now `https://ruswallet.ru`, and requests go to
  `https://ruswallet.ru/api/v1/...` again. `https://api.ruswallet.ru` still answers, so clients
  that pass it explicitly keep working.

### Fixed
- `User-Agent` reports the real SDK version (it said `0.1.0` in every release).

## [0.1.2] - 2026-06-24

### Changed
- Requests used `v1/...` paths on `https://api.ruswallet.ru`. They work only through a rewrite on
  that host, which is why 0.1.3 returns to `api/v1/...`.

## [0.1.1] - 2026-06-21

### Fixed
- PHPStan level 8 now passes cleanly: typed the injected HTTP client as
  `GuzzleHttp\ClientInterface` (it uses Guzzle's `request()`), and added array value-type
  annotations to the DTO `jsonSerialize()` methods and `CreateApplicationResponse`.

## [0.1.0] - 2026-06-20

### Added
- `Client` with `createApplication()`, `getApplication()`, `listStatuses()`, `listPoints()`.
- Typed request/response DTOs: `CreateApplicationRequest`, `CreateApplicationResponse`,
  `Customer`, `Item`.
- Enums: `CreditType`, `ApplicationStatus`, `ItemType`.
- Exception hierarchy: `RusWalletException`, `AuthenticationException`,
  `ValidationException` (carries `->errors`), `ApiException`.
- Two-phase checkout support via `CreateApplicationResponse::redirectUrl()`.
- PSR-18 client injection for testability.

[Unreleased]: https://github.com/ruswallet/php-sdk/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/ruswallet/php-sdk/releases/tag/v0.1.0
