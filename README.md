# タイトル：COACHTECH お問い合わせフォーム(確認テスト)

## 1,概要

### 1-1,プロジェクトの目的

### ユーザがからの問い合わせを管理者が管理できる環境を整備すること

### 1-2,実装した機能

### 画面///////////////////////////////////////////////////////////////

- お問い合わせフォーム入力ページ GET /
- お問い合わせフォーム確認ページ POST /contacts/confirm
- サンクスページ GET /thanks
- 管理画面 GET /admin
- お問い合わせ詳細ページ GET /admin/contacts/{contact}
- タグ編集ページ GET /admin/tags/{tag}/edit
- ログイン画面 GET /login
- 管理者登録画面 GET /register

### API////////////////////////////////////////////////////////////////

- APIお問い合わせ一覧（検索・ページネーション付き） GET /api/v1/contacts
- APIお問い合わせ詳細（カテゴリ・タグ含む） GET /api/v1/contacts/{contact}
- APIお問い合わせ新規作成 POST /api/v1/contacts
- APIお問い合わせ更新 PUT /api/v1/contacts/{contact}
- APIお問い合わせ削除 DELETE /api/v1/contacts/{contact}

## 2. ER図（Mermaid記法）

```mermaid
erDiagram
    categories {
        bigint_unsigned id PK
        varchar content
        timestamp created_at
        timestamp updated_at
    }
    contacts {
        bigint_unsigned id PK
        bigint_unsigned category_id FK
        varchar first_name
        varchar last_name
        tinyint gender
        varchar email
        varchar tel
        varchar address
        varchar building
        varchar detail
        timestamp created_at
        timestamp updated_at
    }
    contact_tag {
        bigint_unsigned id PK
        bigint_unsigned contact_id FK
        bigint_unsigned tag_id FK
        timestamp created_at
        timestamp updated_at
    }
    tags {
        bigint_unsigned id PK
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    users {
        bigint_unsigned id PK
        varchar name
        varchar email
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    categories ||--o{ contacts : ""
    contacts ||--o{ contact_tag : ""
    tags ||--o{ contact_tag : ""
```

## 3,環境構築手順

### 3-1. `.env` ファイルの作成と設定

`.env.example` をコピーして `.env` ファイルを作成します。

```bash
cp .env.example .env
```

`.env` を開き、データベースの接続情報が以下の設定になっていることを確認してください（異なる場合は修正してください）。

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

---

### 3-2. Composer パッケージのインストール

Docker コンテナを使用して依存パッケージ（Laravel Sail を含む）をインストールします。

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
  laravelsail/php82-composer:latest \
  composer install
```

---

### 3-3. コンテナの起動（Laravel Sail）

Sail をバックグラウンドで起動します（初回はイメージの取得・ビルドに数分かかる場合があります）。

```bash
./vendor/bin/sail up -d
```

※以降 `./vendor/bin/sail` を `sail` と省略して実行したい場合は、お使いのシェルに合わせてエイリアスを設定してください。

```bash
# zsh の場合
echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.zshrc

# bash の場合
echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc

# 設定を反映
exec $SHELL
```

※以下では `sail` コマンドを使用して記載しています（エイリアス未設定の場合は `./vendor/bin/sail` に読み替えてください）。

---

### 3-4. アプリケーションキーの生成

Laravel のアプリケーションキーを生成します。

```bash
sail artisan key:generate
```

---

### 3-5. データベースのマイグレーションと初期データの投入

テーブルの作成および初期データ（シーダー）を投入します。

```bash
sail artisan migrate --seed
```

---

### 3-6. フロントエンド環境（Vite / Tailwind CSS）のセットアップ

Node.js の依存パッケージをインストールし、フロントエンドのアセットをビルドします。

```bash
sail npm install
sail npm run build
```

※開発中にホットリロードを有効にして作業する場合は、`sail npm run build` の代わりに以下を実行してください。

```bash
sail npm run dev
```

###

## 4,使用技術

- OS（Dockerが動作する任意のOS）: -
- PHP : 8.2
- Laravel : 10.x
- DB : MySQL 8.0
- Webサーバー : Nginx
- フロントエンド : Vite, Tailwind CSS ^3.4.0
- 開発ツール : Docker, Laravel Sail, phpMyAdmin

## 5,開発環境URL

### http://localhost

###

## 6、作成者

飯山　まさかｚ

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###

###
