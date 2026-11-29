# Sleep and mood tracker

A PHP/MySQL academic wellness-record system with user check-ins, history, summary reports and administrator content management.

**Status:** Completed academic project. Source reviewed on 29 November 2026 at `4ed20518e0f6`. This status does not imply production readiness.

[Architecture](docs/architecture.md) · [Development log](docs/development-log.md) · [Design decisions](docs/design-decisions.md) · [Security](docs/security.md) · [Earlier project reference](docs/project-reference.md)

## What is implemented

| Location | Responsibility |
|---|---|
| [index.php](index.php) | Entry page |
| [page](page) | User screens |
| [admin](admin) | Administrative screens |
| [includes/functions.php](includes/functions.php) | Validation, queries and derived values |
| [database/db.sql](database/db.sql) | Schema and initial setup |
| [database/db_connect.php](database/db_connect.php) | Connection configuration |

**Stack:** PHP, MySQL, HTML, CSS, sessions.

## Setup and run

Commands below start in the repository root unless an explicit directory change is shown.

An Apache/PHP/MySQL stack such as an existing XAMPP installation is sufficient for a local demonstration. The repository name need not match the old README's sleep-mood-tracker-php folder; use the actual served directory. Seed only a disposable database.

```powershell
# Import database/db.sql into a local MySQL instance.
# Configure database/db_connect.php with local-only settings.
php -S 127.0.0.1:8000 -t .
# Open http://127.0.0.1:8000 with MySQL running and mysqli available.
```

## Verification

No automated test suite is tracked. Manual checks should cover registration, owner-scoped edits, invalid dates, overnight sleep intervals and admin-only pages.

Runtime tests were not rerun for this repository during the documentation audit. Commands and source paths were checked against the snapshot; environment-dependent behavior remains unverified.

## Known limitations

- Completed academic classification reflects the implemented coursework modules, not production readiness.
- No CSRF token check appears in the inspected check-in POST handler.
- User login does not regenerate the session ID in the inspected handler.
- Wellness feedback is application logic, not validated medical advice.

## Proposed next step

Add CSRF/session protections and a small test set for ownership and overnight-duration calculations.

## License

No project license file is present at the repository root in this snapshot. No new license has been selected; retain all existing third-party notices.
