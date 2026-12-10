# タイトル：COACHTECH お問い合わせフォーム(確認テスト)

## 1,概要

### 1-1,プロジェクトの目的

### - ユーザからのお問い合わせを受けることができる体制を整備すること。

### - APIにて照会、削除、更新などもできる環境を整備すること。

### 1-2,実装した機能

### 画面

| 画面名                         | メソッド | パス                        |
| :----------------------------- | :------- | :-------------------------- |
| お問い合わせフォーム入力ページ | `GET`    | `/`                         |
| お問い合わせフォーム確認ページ | `POST`   | `/contacts/confirm`         |
| サンクスページ                | `GET`    | `/thanks`                   |
| 管理画面                       | `GET`    | `/admin`                    |
| お問い合わせ詳細ページ         | `GET`    | `/admin/contacts/{contact}` |
| タグ編集ページ                 | `GET`    | `/admin/tags/{tag}/edit`    |
| ログイン画面                   | `GET`    | `/login`                    |
| 管理者登録画面                 | `GET`    | `/register`                 |

### ※管理画面の検索機能について：「名前、メール検索」は部分一致、「性別」と「お問い合わせの種類」は選択、「年月日は作成日」(seedデータを使用する場合はseedした年月日)を入力してください。4つの項目を全て入力した上で検索ボタン押下にて検索できます。　　
　　　

### API

| No    | 機能                                              | メソッド | エンドポイント               | 設定例 |
| :---- | :------------------------------------------------ | :------- | :--------------------------- |:---------------------
| 1     | APIお問い合わせ一覧（検索・ページネーション付き） | `GET`    | `/api/v1/contacts`           | http://localhost/api/v1/contacts?keyword=青山&gender=1&category_id=3&date=2026-12-10 |
| 2     | APIお問い合わせ詳細（カテゴリ・タグ含む）         | `GET`    | `/api/v1/contacts/{contact}` | /api/v1/contacts/1 |
| 3     | APIお問い合わせ新規作成                           | `POST`   | `/api/v1/contacts`           | 
| 4     | APIお問い合わせ更新                               | `PUT`    | `/api/v1/contacts/{contact}` | /api/v1/contacts/1 |
| 5     | APIお問い合わせ削除                               | `DELETE` | `/api/v1/contacts/{contact}` | /api/v1/contacts/1 |

#### ※No1,APIお問い合わせ一覧のクエリパラメタの設定例
?パラメタ名=値としてパスの最後に設定し、複数のパラメタを設定する場合は&をつけてください。

```
http://localhost/api/v1/contacts?keyword=青山&gender=1&category_id=3&date=2026-12-10
```

管理画面と異なり、一部のパラメタのみでも検索します。

| パラメタ | 値 | 
| :-------| :-- |
| keyword | 姓名、メールアドレスの一部で部分一致検索 |
| gender | 1=男性、2=女性、3=その他 |
| category_id | 1=商品のお届けについて、 2=商品の交換について、3=商品トラブル、4=ショップへのお問い合わせ、5=その他 |
| created_at | 2026-12-10 など西暦から始まる日付 |


#### ※No3と4,APIお問い合わせ更新(hedersにAccept=application/jsonを設定してください。)  

wev入力画面同様にbuilding(建物名)とcategory_id(タグ)は省略可能です。

リクエストbodyの設定方法
```requestBodySyntax
{
    "first_name": 文字列で255文字まで,
    "last_name": 文字列で255文字まで,
    "gender": 数値で1～3の間で入力,
    "email": 文字列で255文字まで、メールアドレスの型であること,
    "tel": 10～11桁の数値,
    "address": 文字列で255文字まで,
    "building": 文字列で255文字までで空白可,
    "tag_ids": 複数タグをつける場合は[1,3]のように配列形式とする。未設定可,
    "category_id": カテゴリIDの中で選択すること。seed時は1～5のどれか,
    "detail": 文字列で255文字まで,
}
```

設定例
```requestBodyExample
{
    "first_name": "テスト名",
    "last_name": "テスト姓",
    "gender": 3,
    "email": "testTest@example.com",
    "tel": "00133339999",
    "address": "福岡県博多区",
    "building": "skyビル",
    "tag_ids": [1,3],
    "category_id": 4,
    "detail": "問い合わせ内容変更"
}
```


## 2. ER図

| テーブル名  | 使用用途                                                       |
| :---------- | :------------------------------------------------------------- |
| users       | 管理者ユーザを登録するテーブル                                 |
| contacts    | お問い合わせの内容を管理                                       |
| contact_tag | お問い合わせの内容を管理とタグを結びつける中間テーブル         |
| tags        | お問い合わせの内容の中で選択できるタグのマスタ                 |
| categories  | お問い合わせの内容の中で選択する、「お問い合わせ種類」のマスタ |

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

## 3,環境構築手順(以下は全てプロジェクトフォルダの直下にて操作をお願いいたします)

### 3-1. `.env` ファイルの作成と設定

`.env.example` をコピーして `.env` ファイルを作成します。

```bash
cp .env.example .env
```

`.env` を開き、データベースの接続情報が以下の設定に変更して保存してください。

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
初期データとして下記が登録されます。

| テーブル名  | 使用用途 |
| :---------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------- |
| users       | 管理者として1件、name: Test User, email: test@example.com, password: passwordを登録、管理者ログオンに使用します。　|
| contacts    | 20件のお問い合わせダミーデータを作成。1件ごとにカテゴリはcategoriesテーブルからランダムに選択、タグは1～3の範囲をランダムに選択して登録します。 |
| contact_tag | お問い合わせの内容を管理とタグを結びつける中間データ |
| tags        | 固定データ「商品のお届けについて」「商品の交換について」「商品トラブル」「ショップへのお問い合わせ」「その他」を登録 |
| categories  | お問い合わせ入力画面においてお問い合わせの種類の選択肢となるマスタで固定データ「商品のお届けについて」「商品の交換について」「商品トラブル」「ショップへのお問い合わせ」を登録 |

```bash
sail artisan migrate --seed　#ダミーデータの新規登録
sail artisan migrate:fresh --seed　#ダミーデータでリセットする場合はfreshをつけて実行してください(追加したデータは消えるので注意して行ってください)
```


---

### 3-6. フロントエンド環境（Vite / Tailwind CSS）のセットアップ

本アプリのCSSはTailwind CSSを使用します。
Node.js の依存パッケージをインストールしてビルドを行ってください。

```bash
sail npm install
sail npm run build
```

インストール後ターミナルで下記を実行してください。
実行したままの状態で各ページにアクセスすることで、正しくデザインが適用されます。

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

飯山　雅和
