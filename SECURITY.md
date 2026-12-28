# Security Policy — legacy kariri/autoload

This historical package is not admitted under the current KaririCode
Specification. No ASVS level or security gate verdict is asserted by
this document. The maintainer discontinued the package on 2026-12-28;
no supported new release or security maintenance is promised. New
applications should use Composer's maintained PSR-4 autoloading.

## Trust boundary

The caller controls the namespace mappings, source directories and the
generated cache. Only use trusted application configuration and
owner-controlled filesystem locations. The legacy cache format is
executable PHP, not a data interchange format; do not accept or reuse
cache files from untrusted origins. No guarantee for concurrent writers
or long-running worker isolation has been established by this review.

## Reporting

Report suspected vulnerabilities privately to the maintainer through
[GitHub Security Advisories](https://github.com/KaririCode-PHP/autoload/security/advisories/new).
Do not put credentials, production data or sensitive environment
details in a public issue. The assessment does not promise a service
level or a new supported release.

See [the legacy review](docs/quality/LEGACY-REVIEW.md) for scope and
outstanding admission requirements.
