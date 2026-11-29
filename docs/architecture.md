# Architecture

Reviewed 29 November 2026 at `4ed20518e0f6`.

A PHP/MySQL academic wellness-record system with user check-ins, history, summary reports and administrator content management.

## Component and data flow

```mermaid
flowchart LR
  B["Browser forms"] --> P["PHP pages and session checks"] --> F["Validation and queries"] --> D["MySQL"]
  D --> R["Dashboard and reports"]
```

- [index.php](../index.php) — Entry page.
- [page](../page) — User screens.
- [admin](../admin) — Administrative screens.
- [includes/functions.php](../includes/functions.php) — Validation, queries and derived values.
- [database/db.sql](../database/db.sql) — Schema and initial setup.
- [database/db_connect.php](../database/db_connect.php) — Connection configuration.

## Runtime and dependencies

PHP, MySQL, HTML, CSS, sessions.

An Apache/PHP/MySQL stack such as an existing XAMPP installation is sufficient for a local demonstration. The repository name need not match the old README's sleep-mood-tracker-php folder; use the actual served directory. Seed only a disposable database.

## Boundaries and limitations

- Completed academic classification reflects the implemented coursework modules, not production readiness.
- No CSRF token check appears in the inspected check-in POST handler.
- User login does not regenerate the session ID in the inspected handler.
- Wellness feedback is application logic, not validated medical advice.

See [security](security.md) for trust boundaries and [design decisions](design-decisions.md) for trade-offs.
