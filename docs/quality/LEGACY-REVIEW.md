# Autoload legacy release and lifecycle review

Status: **NOT ADMITTED**. Review date: 2026-12-28. This is an engineering
assessment and retirement record, not a release or normative waiver.

## Source and publication scope

The last GitHub release is [v1.0.0](https://github.com/KaririCode-PHP/autoload/releases/tag/v1.0.0),
published 2024-04-18, source `e4a8fffd2c870bad767c66a6e4b985d5c8161f66`.
GitHub verified the historical annotated tag object
`05984070fc15a363a9cba2cb89bbdca158097e6b` as valid; this is not
proof of current admission. No stars or forks were reported in GitHub
metadata at review. The reviewed main revision `ce549bf1c38a3095e13f19b178407233a3399f18`
is ten commits ahead, with no open issues or pull requests at review.
Tree `66610aaec34a034ce8b0bfc48de963ddae3518b7`; archive SHA-256
`70d95ec2b5ff982ede093dc5cc1d3e877283752978348c6a0ea7f46a4c9c9dd5`.
Changes since the release include PSR-4 packaging, a public autoload
callback, cache-directory creation, tests, engineering migration and docs.

The Composer package is `kariri/autoload`, PHP ^8.3. A public Packagist
metadata request for that package returned HTTP 404. The review checked
the 78 non-archived organization repositories through their default-branch
root Composer manifests; 67 manifests were present. None declared
`kariri/autoload` or `kariricode/autoload` in require, require-dev,
suggest, replace, provide or conflict. Framework, CLI, Contract,
Dependency Injection, and Class Discovery declare Composer's PSR-4 maps.
GitHub organization code search returned no consumer matches; this is
not proof that external, private, nested or unindexed usage is absent.

## Current DevKit assessment

The historical [main CI](https://github.com/KaririCode-PHP/autoload/actions/runs/49826041369)
passed on its DevKit 1.3.1 pin. It cannot establish compliance with the
current Specification 4.10.3. Independently verified DevKit 1.14.2
(PHAR SHA-256 `e327eee05cedd853e5a043468ea4ba194b322067cb03e8df3648e28e92eba637`)
and PHP 8.4.29 measured the exact main source:

| Check | Result |
|---|---|
| `composer validate --strict` and locked runtime-only install | PASS |
| `kcode spec:check` | FAIL: 0 pass, 7 failures, 1 warning |
| `kcode docs:verify`, `docs:lint`, `docs:references` | PASS |
| `kcode docs:examples:run` | FAIL: 0/1; README refers to an absent application fixture |
| Current full quality, mutation, coverage, independent security | NOT_RUN |
| Current signed release and admission | BLOCKED |

The seven hard specification failures are missing ARFA and ASVS
declarations, inactive root configs, and absent committed PHPStan,
Psalm, coding-style and PHPUnit configurations. The specification
version is also not declared. There is no pinned `devkit.lock`,
current quality record or independent security receipt on the assessed
source. No equivalent historical verdict is substituted for G1–G6.

## Architecture and recommendation

Composer's generated autoloader already performs PSR-4 resolution for
modern ecosystem components. The historical static API and
process-global cache configuration do not satisfy the current prohibition
on mutable static state. The cache is executable PHP; its trust and
ownership boundaries are materially different from a data-only cache.
Current engineering admission would require a separate architecture
decision, validated trust-boundary design, current quality tooling,
complete negative tests, and a clear migration strategy for existing
static callers and the cache format. Raising the runtime PHP floor or
changing this public contract is a major compatibility decision.

## Maintainer decision

The maintainer approved discontinuing the package and preserving its
history on 2026-12-28. Prefer Composer's native PSR-4 autoloading for new
applications, and verify migration in any remaining consumer. This
documentation-only closure does not change the historical public API or
cache, does not create a new tag or release, and does not waive any
current gate. Preserve all historical commits, tags and published
releases. The repository is to be archived after the retirement
documentation is integrated and verified.

The retirement documentation uses the existing runtime without modifying
it. The admitted DevKit 1.14.2 documentation controls verified the
legacy local fixture; the separate current specification-verification
failures remain explicit, not converted into a release verdict.
