# KaririCode Autoload

> **Discontinued — preserved for historical reference.** The maintainer
> retired this package on 2026-12-28. No further releases or maintenance
> are planned. Existing commits, tags and release history are retained.
> Use Composer's native PSR-4 autoloading for new work.

[![Historical CI](https://github.com/KaririCode-PHP/autoload/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/autoload/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

PSR-4-style autoloader that keeps the class map it builds in a cache file.

Version 1.0.0 is a historical release. The newer development source
was not admitted under the current KaririCode Specification or DevKit.
No replacement KaririCode package is required: modern components use
Composer's own autoloader. See the
[legacy scope review and retirement decision](docs/quality/LEGACY-REVIEW.md).

## Migration to Composer

Map each application namespace to its source directory in the
application's existing `composer.json`:

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

Regenerate Composer's own autoload map from the project root:

```bash
composer dump-autoload
```

Use the existing application bootstrap:

```php
// illustrative — run inside your Composer application
require __DIR__ . '/vendor/autoload.php';
```

Remove the legacy registration and its namespace mappings only after
checking the application no longer depends on their behavior. Test the
migration with the application's actual dependencies. Composer's
[PSR-4 autoloading](https://getcomposer.org/doc/04-schema.md#psr-4)
and [autoload optimization](https://getcomposer.org/doc/articles/autoloader-optimization.md)
documentation describe the maintained alternative.

## Historical requirements

- PHP ^8.3

## Historical installation

The historical package is not published on Packagist. The following
1.x installation mechanism is retained only to help existing consumers
identify their old configuration; do not add it to a new project. The
unreleased development source is not an update to v1.0.0.

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/autoload"}
]
```

```bash
composer require kariri/autoload:^1.0
```

## Historical usage

```php
use KaririCode\Autoload\Autoloader;

// A local fixture owned by this example; no application source is needed.
$directory = sys_get_temp_dir() . '/kariri-autoload-example-' . bin2hex(random_bytes(8));
mkdir($directory, 0700);
$file = $directory . '/HomeController.php';
$cache = $directory . '/autoload.cache.php';
try {
    file_put_contents($file, '<?php namespace AutoloadExample; final class HomeController {}');
    Autoloader::register($cache);
    Autoloader::addNamespacePrefix('AutoloadExample', $directory);
    assert(class_exists('AutoloadExample\\HomeController'));
    assert(is_file($cache));
} finally {
    Autoloader::unregister();
    if (is_file($cache)) {
        unlink($cache);
    }
    unlink($file);
    rmdir($directory);
}
```

A process that starts with the cache file reads it and does not write it again;
classes that are not in it still load through the prefixes.

## Limits

- Configure only trusted namespace mappings, directories and cache paths.
  The historical cache format is executable PHP, not an input-data
  format; never distribute or consume a cache from an untrusted origin.
- The public static API is process-global and has no independent
  per-instance lifecycle. Registration and teardown deserve separate
  review in long-running workers.
- This is not a replacement for Composer's dependency resolution or
  generated autoload maps. It is not currently admitted under
  Specification 4.10.3; the known gaps are in the
  [legacy scope review](docs/quality/LEGACY-REVIEW.md).

## Conformance

The historical component declares PHP ^8.3, without ARFA or ASVS levels.
The current DevKit assessment reports hard specification failures; see
[LEGACY-REVIEW](docs/quality/LEGACY-REVIEW.md). A passing historical CI
does not establish contemporary admission.

## Compatibility

The 1.x public static entry points remain historical. Retirement changes
no runtime or public signature. No new version or compatibility guarantee
is made.

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer and Rector into `.kcode/` (git-ignored) the first time a command needs them.

The historical CI pins DevKit 1.3.1. Do not infer current specification
compliance from that pin. For a current, separate assessment, use the
maintainer-approved signed DevKit asset and verify its tag, checksum
and provenance per Specification §32.2, then inspect its catalog:

```bash
composer install --no-interaction --no-scripts --no-plugins
kcode --help --json
kcode --no-docker spec:check
kcode --no-docker docs:verify
kcode --no-docker docs:examples:run
```

The legacy project lacks current locked engineering configuration; the
assessment is not an adoption claim.

## Security

See [SECURITY.md](SECURITY.md) for the legacy trust boundary. Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/autoload/security/advisories/new);
please do not open a public issue.

## Contributing

Development has ended. Existing issues, pull requests, commits and
releases remain available for reference. New contributions and feature
requests are not being accepted.

## License

[MIT](LICENSE) © Walmir Silva / KaririCode Framework
