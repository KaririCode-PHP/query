# KaririCode Query

[![CI](https://github.com/KaririCode-PHP/query/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/query/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Attribute-driven query builder with MySQL, PostgreSQL and SQLite dialects, in early development.

[Português](README.pt-br.md)

## Status

Archived on 2026-12-07. The package never had a release and is not on
Packagist. [kariricode/database](https://github.com/KaririCode-PHP/database)
covers the same ground: driver-agnostic connections, SQL platforms for MySQL,
MariaDB, PostgreSQL and SQLite, and a query builder.
[`tests/application.php`](tests/application.php) sketches the use this
package intended.

## Requirements

- PHP ^8.3
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.7
- [kariricode/exception](https://github.com/KaririCode-PHP/exception) ^1.0
- [kariricode/logging](https://github.com/KaririCode-PHP/logging) ^1.1

## Installation

The package is not on Packagist. Add the repository to `composer.json`, then
require it:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/query"}
]
```

```bash
composer require kariricode/query:dev-main
```

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer and Rector into `.kcode/` (git-ignored) the first time a command needs them.

Install `kcode` once (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

From the repository root:

```bash
composer install          # runtime dependencies only
kcode init                # generate .kcode/ and install the toolchain (first run)
kcode test                # PHPUnit (--coverage, --suite=Unit, any PHPUnit option)
kcode analyse             # PHPStan, then Psalm
kcode cs:fix              # apply the code style (--check reports only)
kcode quality             # the CI gate: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # the same gate inside the kcode PHP container
```

Project overrides go in `devkit.php` (`kcode init --config` writes a template); run `kcode init` after editing it. `kcode clean --all` removes `.kcode/`.

## Security

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/query/security/advisories/new);
please do not open a public issue.

## Contributing

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/query/issues); pull requests
must pass the CI gates.

## License

[MIT](LICENSE) © KaririCode Framework
