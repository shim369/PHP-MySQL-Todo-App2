# PHP × MySQL Todo App

[English](README.md) | **日本語**

素の PHP・MySQL(mysqli) で作った Todo アプリです。メッシュグラデーションと控えめなフィルムグレインを使った画面で、タスクの作成・閲覧・編集・完了切替・削除ができます。クエリにはプリペアドステートメントを使っています。

![TaskFlowの画面](docs/screenshot.png)

| | 技術 |
|---|---|
| サーバー | PHP / mysqli(プリペアドステートメント) |
| データベース | MySQL |
| 画面 | HTML / CSS / JavaScript |

## 動作環境と初版からの変更

- PHP 8.0以上（`mysqli` と mysqlnd、セッションが必要）。構文確認はPHP 8.5で実施しています。
- MySQL 8系を想定しています。MySQL 8.4で結合動作を確認しています。
- 初版の名前・URL・期限に、カテゴリ・優先度・メモ・完了状態・作成日時を追加。Bootstrapの画面を刷新し、`public/` への公開領域分離と開発用ルーターを導入しました。
- 状態変更はPOSTとセッションのCSRFトークンを使用します。入力値はサーバー側で検証し、URLはHTTP(S)、期限はMySQLのDATE範囲に制限します。
- 一覧はキーワード・状態・カテゴリ・優先度で絞り込み、作成日時・優先度・期限で並び替えられます。12件ずつ表示し、サマリーは絞り込みに関係なく全タスクを集計します。

## 使い方

- タスク名は必須で80文字以内、メモは任意で140文字以内です。カテゴリと優先度は画面に表示された選択肢から指定します。
- 一覧の検索条件を選んで「適用」を押します。ページを移動しても条件は維持され、「クリア」で解除できます。検索は名前・メモ・カテゴリ・URLが対象です。
- チェックボックスで完了状態を変更できます。JavaScriptが無効な場合は、チェック後に表示される保存ボタンを押してください。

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
| `app/` | データベース接続、入力検証、共通ヘッダー |
| `tests/` | 入力検証のテスト |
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

入力検証のテストは `php tests/task_validation.php` で実行できます。

**安全上の注意:** このアプリにはユーザー認証がありません。公開環境で利用する場合は別途アクセス制御が必要です。Webサーバーのドキュメントルートは必ず `public/` に設定し、`.env` や `app/` を公開しないでください。PHPの開発サーバーでは上記のルーターを使用してください。Webサーバーの設定後は外部から `.env` を取得できないことを確認してください。
