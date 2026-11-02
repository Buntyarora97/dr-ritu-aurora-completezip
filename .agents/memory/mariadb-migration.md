---
name: MariaDB migration column checks
description: MariaDB rejects bound placeholders in SHOW COLUMNS statements; use information_schema for prepared migration checks.
---

Use `information_schema.COLUMNS` with bound schema, table, and column values when checking whether a migration column exists. MariaDB rejects a prepared `SHOW COLUMNS ... LIKE ?` statement.

**Why:** The Replit development workflow uses MariaDB and the migration failed at startup when it used a placeholder with `SHOW COLUMNS`.

**How to apply:** Keep migration existence checks parameterized through `information_schema` rather than interpolating user-provided identifiers into `SHOW` statements.
