# Design decisions

## Evidence and interpretation

Observed design uses server-rendered pages and shared PHP helpers, keeping deployment simple. Retrospective trade-off: low dependency overhead but validation and authorization must be consistently applied across every handler.

## Source anchors

- [index.php](../index.php) — Entry page.
- [page](../page) — User screens.
- [admin](../admin) — Administrative screens.
- [includes/functions.php](../includes/functions.php) — Validation, queries and derived values.
- [database/db.sql](../database/db.sql) — Schema and initial setup.
- [database/db_connect.php](../database/db_connect.php) — Connection configuration.

## Trade-offs visible in the implementation

- Completed academic classification reflects the implemented coursework modules, not production readiness.
- No CSRF token check appears in the inspected check-in POST handler.
- User login does not regenerate the session ID in the inspected handler.
- Wellness feedback is application logic, not validated medical advice.

## Proposed improvement

Add CSRF/session protections and a small test set for ownership and overnight-duration calculations.

This proposal is retrospective reviewer analysis, not an accepted roadmap or an implemented feature. No record proving a comparison with unspecified alternative technologies was found in the reviewed material. Existing project guides remain the source for any explicitly documented original rationale.
