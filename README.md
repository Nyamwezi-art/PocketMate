# PocketMate

A student-focused money management application for tracking transactions and working with budgets.

## Stack

- PHP
- MySQL
- HTML, CSS, JavaScript

## Local setup

1. Place the project folder in your local PHP server's web root.
2. Start the local database with `tools/database/start-mysql.cmd` and initialize an empty `pocketmate` database with the schema in `database/schema.sql`.
3. Confirm `config/db.php` matches your local MySQL settings (the included controls use port 3308 on XAMPP).
4. Open the project through your local web server.
