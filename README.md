# KaririCode Autoload

[![CI](https://github.com/KaririCode-PHP/autoload/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/autoload/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

PSR-4 autoloader that keeps the class map it builds in a cache file.

## Requirements

- PHP ^8.3

## Installation

The package is not on Packagist. Add the repository to `composer.json`, then
require it:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/autoload"}
]
```

```bash
composer require kariri/autoload:^1.0
```

## Usage

```php
use KaririCode\Autoload\Autoloader;

Autoloader::register(__DIR__ . '/var/autoload.cache.php');   // the class map is kept in this file
Autoloader::addNamespacePrefix('App', __DIR__ . '/src');

$controller = new App\Http\HomeController();                // loads src/Http/HomeController.php
```

A process that starts with the cache file reads it and does not write it again;
classes that are not in it still load through the prefixes.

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
[GitHub security advisories](https://github.com/KaririCode-PHP/autoload/security/advisories/new);
please do not open a public issue.

## Contributing

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/autoload/issues); pull
requests must pass the CI gates.

## License

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
