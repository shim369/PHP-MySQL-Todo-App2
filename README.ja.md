# PHP × MySQL Todo App

[English](README.md) | **日本語**

素の PHP・MySQL(mysqli) で作った Todo アプリです。メッシュグラデーションと控えめなフィルムグレインを使った画面で、タスクの作成・閲覧・編集・完了切替・削除ができます。クエリにはプリペアドステートメントを使っています。

| | 技術 |
|---|---|
| サーバー | PHP / mysqli(プリペアドステートメント) |
| データベース | MySQL |
| 画面 | HTML / CSS / JavaScript |

## ページ

| ファイル | 内容 |
|---|---|
| `index.php` | タスクの一覧 |
| `create.php` | タスクを追加 |
| `edit.php?id=` | タスクを編集 |
| `toggle.php` | タスクの完了状態を切替 |
| `delete.php` | タスクを削除（POST） |
| `style.css` / `app.js` | デザインと一覧の検索・絞り込み・並び替え |

## 起動方法

データベースとテーブルを作ります。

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

すでに従来の `name`・`url`・`deadline` のテーブルがある場合は、事前にバックアップしたうえで一度だけ次の列を追加してください。

```sql
ALTER TABLE tasks
  ADD COLUMN category VARCHAR(32) NOT NULL DEFAULT 'Planning' AFTER name,
  ADD COLUMN priority ENUM('high', 'medium', 'low') NOT NULL DEFAULT 'medium' AFTER category,
  ADD COLUMN memo VARCHAR(140) NOT NULL DEFAULT '' AFTER url,
  ADD COLUMN completed TINYINT(1) NOT NULL DEFAULT 0 AFTER memo,
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
```

接続情報は環境変数(`DB_HOST`・`DB_USER`・`DB_PASSWORD`・`DB_NAME`・`DB_PORT`)から読みます。
省略すると `localhost`・`root`・空のパスワード・`phpcrud`・`3306` になります。

```bash
DB_PASSWORD=<MySQLのパスワード> php -S localhost:8000   # http://localhost:8000
```
