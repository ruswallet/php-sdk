# Contributing

Thanks for helping improve the RusWallet PHP SDK.

## Local setup

```bash
composer install
```

## Before opening a PR

Run the full check suite — CI runs the same on PHP 8.2, 8.3 and 8.4:

```bash
composer test       # PHPUnit
composer analyse    # PHPStan level 8
composer format     # PHP-CS-Fixer (autofix style)
```

## Conventions

- Branch from `main`; name branches `feat/…`, `fix/…`, or `chore/…`.
- Keep `declare(strict_types=1);` at the top of every PHP file.
- Public API changes require a `CHANGELOG.md` entry under `## [Unreleased]`.
- Add or update a test for every behavioural change.
- Keep commits focused; reference the related issue in the PR description.

## Releasing (maintainers)

See [PACKAGIST-DEPLOYMENT.md](PACKAGIST-DEPLOYMENT.md) → "Release flow going forward".
