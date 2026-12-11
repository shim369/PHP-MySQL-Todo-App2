# PHP × MySQL Todo App

**English** | [日本語](README.ja.md)

A Todo app built with plain PHP and MySQL (mysqli). Its mesh-gradient and subtle film-grain interface supports creating, viewing, editing, completing and deleting tasks. Queries use prepared statements.

![TaskFlow screenshot](docs/screenshot.png)

| | Stack |
|---|---|
| Server | PHP / mysqli (prepared statements) |
| Database | MySQL |
| UI | HTML / CSS / JavaScript |

## Project structure

| File | Content |
|---|---|
| `public/index.php` | Task list |
| `public/create.php` | Add a task |
| `public/edit.php` | Edit a task |
| `public/toggle.php` | Toggle task completion |
| `public/delete.php` | Delete a task (POST) |
| `public/assets/` | CSS and JavaScript |
| `public/router.php` | Development server router |
| `app/` | Database connection and shared header |
| `docs/` | Screenshot |
| `.env.example` | Sample database configuration |

## Getting started

Create the database and table.

```sql
CREATE DATABASE phpcrud;
USE phpcrud;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  url VARCHAR(255) NULL,
  deadline DATE NULL,
  category VARCHAR(32) NOT NULL DEFAULT 'Planning',
  priority ENUM('high', 'medium', 'low') NOT NULL DEFAULT 'medium',
  memo VARCHAR(140) NOT NULL DEFAULT '',
  completed TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

For an existing table with the original `name`, `url` and `deadline` columns, back it up and run this one-time migration:

```sql
ALTER TABLE tasks
  ADD COLUMN category VARCHAR(32) NOT NULL DEFAULT 'Planning' AFTER name,
  ADD COLUMN priority ENUM('high', 'medium', 'low') NOT NULL DEFAULT 'medium' AFTER category,
  ADD COLUMN memo VARCHAR(140) NOT NULL DEFAULT '' AFTER url,
  ADD COLUMN completed TINYINT(1) NOT NULL DEFAULT 0 AFTER memo,
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
```

Copy `.env.example` to `.env` and set your database connection values. `.env` is excluded from Git.
The file uses PHP INI syntax; wrap values containing special characters in double quotes. Set `DB_SOCKET` when using a Unix socket with `DB_HOST=localhost`. Environment variables take precedence over values in `.env`.

```bash
cp .env.example .env
# Edit .env
php -S 127.0.0.1:8000 -t public public/router.php   # http://localhost:8000
```

**Security:** Always set the web server's document root to `public/`; never expose `.env` or `app/`. Use the router above with PHP's development server. Verify that `.env` cannot be downloaded after deployment.
