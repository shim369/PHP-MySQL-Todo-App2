# PHP × MySQL Todo App

**English** | [日本語](README.ja.md)

A Todo app built with plain PHP and MySQL (mysqli). Its mesh-gradient and subtle film-grain interface supports creating, viewing, editing, completing and deleting tasks. Queries use prepared statements.

| | Stack |
|---|---|
| Server | PHP / mysqli (prepared statements) |
| Database | MySQL |
| UI | HTML / CSS / JavaScript |

## Pages

| File | Content |
|---|---|
| `index.php` | Task list |
| `create.php` | Add a task |
| `edit.php?id=` | Edit a task |
| `toggle.php` | Toggle task completion |
| `delete.php` | Delete a task (POST) |
| `style.css` / `app.js` | Design and list filtering, search and sorting |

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

The connection settings are read from environment variables (`DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, `DB_PORT`).
They default to `localhost`, `root`, an empty password, `phpcrud` and `3306`.

```bash
DB_PASSWORD=<your MySQL password> php -S localhost:8000   # http://localhost:8000
```
