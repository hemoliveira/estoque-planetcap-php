# Inventory Control System

Web-based inventory control system for retail store chains, built with procedural PHP + MySQL, with an ExtJS frontend.

> **Archived.** This project was originally developed about 15 years ago and was in active production use until recently. It has since been migrated to a modern codebase (Node.js/Express, Neon serverless Postgres, deployed on Vercel), kept in a private repository. This repository is kept for history and portfolio purposes only; part of the code is legacy and reflects decisions from a real production system, not a greenfield project.

## Features

- **Login and access profiles**: `LOJA` (store), `GERENTE` (manager), `SUPERVISOR`, `ADMINISTRADOR`, each with a different set of visible modules.
- **Store operations**: daily stock movement, product exchanges, write-off of damaged products.
- **Management (Manager)**: product intake, transfers between stores, stock counts.
- **Supervision**: supplier, category and product registration; reports on movements, intakes, transfers, counts and damaged goods.
- **Administration**: monthly summary reports (overall and per store), credit/debit card reports, user management and access history.

## Stack

- **Backend**: PHP + MySQLi (direct queries, no framework/ORM)
- **Frontend**: ExtJS (third-party library included under `js/` and `resources/`)
- **Database**: MySQL/MariaDB — schema in [`db_schema.sql`](./db_schema.sql), triggers in [`triggers/`](./triggers)

## Project structure

Each domain module (`produto`, `categoria`, `fornecedor`, `movimento`, `entrada`, `transferencia`, `contagem`, `danificado`, `troca`, `usuario`, `relatorio`...) is its own folder, usually with `list.php`, `new.php`, `edit.php` and `delete.php`.

```
config.php        # database connection (edit with your local credentials)
cabecalho.php      # shared header + session check
login.php / login-process.php / logout.php
index.php          # main menu, filtered by profile
db_schema.sql       # full database schema
triggers/           # SQL triggers used by the schema
include/            # shared PHP helpers (categories, suppliers, stores...)
js/, resources/     # third-party ExtJS library + assets
```

## Running locally

1. Spin up a local MySQL/MariaDB instance and import `db_schema.sql` (plus the scripts in `triggers/`).
2. Copy `config.php` and adjust `$dbserver`, `$username`, `$password` and `$dbname` for your local environment (**do not** commit real credentials).
3. Serve the folder with PHP's built-in server, e.g.:
   ```
   php -S localhost:8000
   ```
4. Create an `ADMINISTRADOR` user directly in the database (the password is stored as a hash — see below) and access `login.php`.

## Security notes

- Authentication uses `password_hash()` / `password_verify()`. Legacy plaintext passwords (if any remain from an older dataset) are automatically migrated to a hash on the first successful login.
- SQL queries are mostly built via string concatenation with `mysqli_real_escape_string()` instead of prepared statements — functional, but a known piece of technical debt from the original project.
- This is an internal system (not publicly exposed), so edge-case validation is more permissive than would be ideal for a public-facing application.

## License

Distributed under the MIT License — see [LICENSE](./LICENSE).
