# PHP × MySQL Todo App

[English](README.md) | **日本語**

素の PHP・MySQL(mysqli)・Bootstrap 5 で作った、シンプルな Todo アプリ(CRUD)です。
タスクごとに、名前・URL・期限を持ちます。クエリにはプリペアドステートメントを使っています。

| | 技術 |
|---|---|
| サーバー | PHP / mysqli(プリペアドステートメント) |
| データベース | MySQL |
| 画面 | Bootstrap 5 |

## ページ

| ファイル | 内容 |
|---|---|
| `index.php` | タスクの一覧 |
| `create.php` | タスクを追加 |
| `edit.php?id=` | タスクを編集 |
| `delete.php?id=` | タスクを削除 |

## 起動方法

データベースとテーブルを作ります。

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

接続情報は環境変数(`DB_HOST`・`DB_USER`・`DB_PASSWORD`・`DB_NAME`・`DB_PORT`)から読みます。
省略すると `localhost`・`root`・空のパスワード・`phpcrud`・`3306` になります。

```bash
DB_PASSWORD=<MySQLのパスワード> php -S localhost:8000   # http://localhost:8000
```
