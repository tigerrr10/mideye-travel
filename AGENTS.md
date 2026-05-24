# AGENTS.md

## Cursor Cloud specific instructions

### Overview

MidEye Travel Agency is a vanilla PHP + MariaDB web application (no framework, no package manager, no build step). See `README.md` for full documentation.

### Services

| Service | How to start |
|---------|-------------|
| MariaDB | `sudo mkdir -p /run/mysqld && sudo chown mysql:mysql /run/mysqld && sudo mariadbd --user=mysql --datadir=/var/lib/mysql --socket=/run/mysqld/mysqld.sock --port=3306 &` |
| PHP dev server | `MIDYEYE_BASE_PATH="" php -S 0.0.0.0:8080 -t /workspace` |

The app is then accessible at `http://localhost:8080`.

### Database

- MariaDB 10.11, database: `mideye_travel`, user: `root` (no password)
- Schema + seed data: `sql/schema.sql` (skip the first 6 lines which contain `CREATE DATABASE` / `USE` / `SOURCE` directives)
- Import: `tail -n +7 /workspace/sql/schema.sql | mysql -u root mideye_travel`
- After starting MariaDB, you must fix socket directory permissions: `sudo chmod 755 /run/mysqld`

### Gotchas

- The `/run/mysqld` directory is created with `drwx------` by default; non-root PHP processes cannot connect unless you `chmod 755 /run/mysqld`.
- MariaDB root user must use `mysql_native_password` auth (not unix_socket) for the app to connect without sudo: `sudo mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING ''; FLUSH PRIVILEGES;"`
- `MIDYEYE_BASE_PATH=""` env var must be set when running from the workspace root (the app auto-detects base path but may fail from CLI/non-standard doc roots).

### Default credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@mideye.so | password |
| Demo | demo@mideye.so | password |

### Testing

There are no automated test suites in this project. Testing is manual via the browser. Key flows to verify:
- Login/logout
- Travel booking (search routes, book seat, payment)
- Cargo shipment creation and tracking
- Admin panel (`/admin/`)

### Linting

No linter configuration exists. You can use `php -l <file>` to syntax-check individual PHP files:
```
find /workspace -name "*.php" -exec php -l {} \; 2>&1 | grep -v "No syntax errors"
```
