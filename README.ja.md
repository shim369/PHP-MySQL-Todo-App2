# PHP × MySQL Todo App

[English](README.md) | **日本語**

素の PHP・MySQL(mysqli) で作った Todo アプリです。メッシュグラデーションと控えめなフィルムグレインを使った画面で、タスクの作成・閲覧・編集・完了切替・削除ができます。クエリにはプリペアドステートメントを使っています。

![TaskFlowの画面](docs/screenshot.png)

| | 技術 |
|---|---|
| サーバー | PHP / mysqli(プリペアドステートメント) |
| データベース | MySQL |
| 画面 | HTML / CSS / JavaScript |

## ディレクトリ構成

| ファイル | 内容 |
|---|---|
| `public/index.php` | タスクの一覧 |
| `public/create.php` | タスクを追加 |
| `public/edit.php` | タスクを編集 |
| `public/toggle.php` | タスクの完了状態を切替 |
| `public/delete.php` | タスクを削除（POST） |
| `public/assets/` | CSS・JavaScript |
| `public/router.php` | 開発サーバー用ルーター |
| `app/` | データベース接続と共通ヘッダー |
| `docs/` | スクリーンショット |
| `.env.example` | データベース接続設定のサンプル |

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

`.env.example` を `.env` にコピーし、接続情報を設定してください。`.env` はGitに追加されません。
設定はPHPのINI形式です。特殊文字を含む値はダブルクォートで囲んでください。`DB_SOCKET` は `DB_HOST=localhost` でUnixソケットを使用する場合に指定します。環境変数で同じ名前を指定すると `.env` より優先されます。

```bash
cp .env.example .env
# .env を編集
php -S 127.0.0.1:8000 -t public public/router.php   # http://localhost:8000
```

**安全上の注意:** Webサーバーのドキュメントルートは必ず `public/` に設定し、`.env` や `app/` を公開しないでください。PHPの開発サーバーでは上記のルーターを使用してください。Webサーバーの設定後は外部から `.env` を取得できないことを確認してください。
