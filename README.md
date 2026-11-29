# PHP × MySQL Todo App

**English** | [日本語](README.ja.md)

A simple Todo app (CRUD) built with plain PHP, MySQL (mysqli) and Bootstrap 5.
Each task has a name, a URL and a deadline. Queries use prepared statements.

| | Stack |
|---|---|
| Server | PHP / mysqli (prepared statements) |
| Database | MySQL |
| UI | Bootstrap 5 |

## Pages

| File | Content |
|---|---|
| `index.php` | Task list |
| `create.php` | Add a task |
| `edit.php?id=` | Edit a task |
| `delete.php?id=` | Delete a task |

## Getting started

Create the database and table.

```sql
CREATE DATABASE phpcrud;
USE phpcrud;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  url VARCHAR(255),
  deadline DATE
);
```

The connection settings are read from environment variables (`DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, `DB_PORT`).
They default to `localhost`, `root`, an empty password, `phpcrud` and `3306`.

```bash
DB_PASSWORD=<your MySQL password> php -S localhost:8000   # http://localhost:8000
```
