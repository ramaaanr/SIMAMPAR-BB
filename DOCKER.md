# Running SIMAMPAR-BB with Docker

The Docker configuration lives at the repository root, outside the `project/` application directory.

## Runtime

- PHP: `8.2.12` with Apache
- MariaDB: `10.4.32`
- PHP extensions: `mysqli`, `pdo_mysql`, and `gd`
- Database: `magang-semester7`

## Start

1. Install Docker Engine and the Docker Compose plugin.
2. (Recommended) Copy `.env.example` to `.env` and change the local database passwords.
3. From the repository root, run:

   ```bash
   docker compose up -d --build
   ```

4. Open [http://localhost:8080](http://localhost:8080). To use another host port, set `APP_PORT` in `.env`.

The MariaDB container imports `project/magang-semester7.sql` automatically when its data directory is initialized for the first time. The import is not repeated on every restart.

## Useful commands

```bash
# Check container status
docker compose ps

# Follow application and database logs
docker compose logs -f app db

# Open a MariaDB client inside the database container
docker compose exec db mariadb -u simampar -p magang-semester7

# Stop containers; keep database and uploaded files
docker compose down

# Rebuild the PHP image after changing application source
docker compose up -d --build
```

Uploaded images and documents are persisted in the `app_images` and `app_documents` named volumes. Database files are persisted in `db_data`.

To completely reset the local instance and re-import the SQL dump, run `docker compose down -v` before starting again. **This removes the database and both upload volumes**, so back up anything you need first.

## Database configuration

The application reads these environment variables in `project/setting/koneksi.php` and `project/setting/db.php`:

- `DB_HOST` (Compose sets this to `db`)
- `DB_PORT` (default `3306`)
- `DB_NAME` (default `magang-semester7`)
- `DB_USER`
- `DB_PASSWORD`

The defaults in Compose are only intended for a local development environment. Set private values in `.env`; do not commit that file or reuse the local defaults on a public server.

The SQL dump contains preloaded user and application data. Review the seeded accounts and change credentials before exposing the application to other users.

## Compatibility and security note

These versions reproduce the versions recorded in the repository's SQL dump. MariaDB 10.4 reached end of maintenance in June 2024, and PHP 8.2 security support is scheduled to end on December 31, 2026. Keep this stack limited to compatibility testing/local development and plan an upgrade before production deployment.

References:
- [MariaDB 10.4 maintenance lifecycle](https://mariadb.com/docs/release-notes/community-server/old-releases/10.4/what-is-mariadb-104)
- [PHP supported versions](https://www.php.net/supported-versions.php)
