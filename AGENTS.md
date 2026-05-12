# AGENTS.md

## Cursor Cloud specific instructions

### Overview

This is **TechStore**, a PHP + MySQL e-commerce application (LAMP stack). There is no build system, no package manager, no test framework, and no bundler — raw PHP files served directly.

### Services

| Service | How to start | Default port/access |
|---------|-------------|-------------------|
| PHP dev server | `php -S 0.0.0.0:8080 -t /workspace` | http://localhost:8080 |
| MySQL | `sudo service mysql start` | socket at `/var/run/mysqld/mysqld.sock` |

### Database

- Database name: `ecommerce` (schema in `sample_database.sql`)
- Connection config: `includes/db.php` — uses `root` with empty password on `localhost`
- Seed/reset: `sudo mysql < /workspace/sample_database.sql`

### Gotchas

- After starting MySQL, you may need to fix socket directory permissions: `sudo chmod 755 /var/run/mysqld/`
- The PHP dev server must be started **after** MySQL is running, since `index.php` immediately queries the database on load.
- Admin panel is at `/admin/login.php` with hardcoded credentials `admin` / `admin`.
- Product images are expected in `/workspace/uploads/`; the directory must exist for product image uploads to work.
- There are no automated tests, no linter, and no build step in this project.
- External assets (Font Awesome, Google Fonts) are loaded via CDN — pages will render without them but will lack icons and custom fonts.
