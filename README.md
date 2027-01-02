# Certify LMS

マルチ資格対応の資格学習プラットフォームです。受講生は資格ごとの教材で学習し、演習問題・模擬試験で理解度を確かめながら、コーチの面談サポートを受けて資格取得を目指せます。

> プロジェクト構造・ドメインモデル・コードの読み進め方は [ONBOARDING.md](./ONBOARDING.md) を参照してください。

## 主な機能

| ロール | 機能 |
|---|---|
| 受講生（student） | 教材閲覧 / 演習問題・苦手分野ドリル / 模擬試験（分野別ヒートマップ・合格可能性スコア）/ 面談予約 / チャット / 学習時間・進捗・ストリーク管理 / 修了証の受領 |
| コーチ（coach） | 教材・演習問題・模試の管理 / 担当受講生の進捗フォロー / 面談対応・面談メモ / チャット |
| 管理者（admin） | ユーザー招待・管理 / 資格・資格分類マスタ管理 / 資格へのコーチ割当 / 面談回数の付与 / 全体ダッシュボード |

## 動作環境

- Docker Desktop / Docker Compose
- 開発環境は Laravel Sail で構築します（PHP コンテナ・MySQL・Mailpit・phpMyAdmin を起動）

## 環境構築手順

### 1. リポジトリの clone

```bash
git clone <このリポジトリの URL>
cd <リポジトリ名>
```

### 2. 環境変数ファイルの作成

```bash
cp .env.example .env
```

`.env.example` は Sail 向けに設定済みのため、コピーするだけでローカル開発を始められます（外部サービス連携のキーは後述）。

### 3. 依存パッケージのインストール（初回のみ）

`vendor/` がまだ無いため、初回のみ Docker 経由で Composer を実行します。

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Sail エイリアスの設定（推奨）

```bash
alias sail='./vendor/bin/sail'
```

以降のコマンドはこのエイリアス前提で記載します（未設定の場合は `./vendor/bin/sail` に読み替えてください）。

### 5. コンテナの起動

```bash
sail up -d
```

### 6. アプリケーションの初期化

```bash
sail artisan key:generate
sail artisan storage:link
sail artisan migrate:fresh --seed
```

`storage:link` は教材画像・プロフィール画像の配信に必要です。`migrate:fresh --seed` でテーブル作成とデモデータ投入が行われます（いつでも再実行してデータを初期状態に戻せます）。

### 7. フロントエンドのビルド

```bash
sail npm install
sail npm run build
```

Blade / CSS / JS を編集しながら開発する場合は、`build` の代わりに `sail npm run dev` を起動したままにしてください（Vite のホットリロードが効きます）。

### 8. 動作確認

http://localhost:8000 にアクセスし、下記の[ログインアカウント](#ログインアカウント)でログインできればセットアップ完了です。

## 開発環境 URL

| 用途 | URL |
|---|---|
| アプリケーション | http://localhost:8000 |
| phpMyAdmin（DB 確認） | http://localhost:8080 |
| Mailpit（メール確認） | http://localhost:8025 |

アプリケーションが送信するメール（招待メールなど）はすべて Mailpit に届きます。実際のメールは送信されません。

## ログインアカウント

`migrate:fresh --seed` 後、以下の固定アカウントが使えます（パスワードはすべて `password`）。

| ロール | メールアドレス | 備考 |
|---|---|---|
| 管理者 | admin@certify-lms.test | 全機能にアクセス可能 |
| コーチ | coach@certify-lms.test | IT 系資格の担当 |
| コーチ | coach2@certify-lms.test | ビジネス系資格の担当 |
| 受講生 | student@certify-lms.test | 受講中の資格・学習履歴・面談などのデモデータ付き |

このほか、ライフサイクル（招待中 / 受講中 / 卒業 / 退会）を網羅したデモユーザーが投入されます。

> 本サービスは**招待制**です。公開の会員登録画面はありません。新規ユーザーを作るには、管理者でログイン → ユーザー管理から招待 → Mailpit で招待メールの URL を開く → オンボーディング登録、という流れになります。

## テスト

```bash
sail artisan test                  # 全テスト実行
sail artisan test --filter=Xxx    # クラス名・メソッド名で絞り込み
```

## コード整形

Laravel Pint を使用しています。コミット前に実行してください。

```bash
sail bin pint --dirty    # 変更ファイルのみ整形
sail bin pint --test     # 整形漏れの確認（CI 相当のチェック）
```

## 使用技術

- PHP 8.5 / Laravel 10
- MySQL 8.4
- Laravel Fortify（認証）/ Laravel Sanctum（API 認証）
- Blade + Tailwind CSS + Vite（JavaScript は素の JS、フレームワーク不使用）
- PHPUnit / Laravel Pint
- league/commonmark（教材本文の Markdown レンダリング）
- Pusher（チャットのリアルタイム配信）
- Docker（Laravel Sail）

## 環境変数

`.env.example` をコピーするだけで、すべての機能がローカルで動作します（メールは Mailpit に配信されます）。

- `PUSHER_*` — チャットのリアルタイム配信に使用します。有効にする場合は Pusher のキーを取得して設定し、`BROADCAST_DRIVER=pusher` に変更してください。未設定（既定の `BROADCAST_DRIVER=log`）でもメッセージの送受信自体は動作し、相手画面へのリアルタイム反映のみ行われません

新しい環境変数やセットアップ手順を追加した場合は、`.env.example` と本 README に追記し、チームの誰でも環境を再現できる状態を保ってください。

## Google Calendarとの連携

Google Cloud APIsへアクセス->「コンソール」->「プロジェクト作成」

### 1.プロジェクトを作成
### 2.作成したプロジェクトを選択して、APIを作成
### 3.Google Calendar APIを選択
### 4.認証情報を作成
### 5.OAuth同意画面()を設定
### 6.OAuthクライアントID(承認済みリダイレクトURI：http://localhost:8000/settings/google-calendar/callback)
### 7.サービスアカウントの作成
### 8.サービスアカウントと共有アカウントを連携
 1,作成したサービスアカウントのメールアドレスをコピー<br>
 2,サービスアカウントを共有するユーザーに追加<br>
### 9.キー情報の設定とダウンロード
 keyの作成後ダウンロードする
### 10. composerをインストール
 sail composer require google/apiclient
### 11. .env に設定する(GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRETはダウンロードしたものGOOGLE_REDIRECT_URIはOAuthクライアントIDで設定したURI)
### 12.config/services.phpに設定
 'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

### 参考
https://zenn.dev/morikuma/articles/53ffb6301bc61a

## geminiとの連携

### 1,APIのインストール
1,Google AI Studioにアクセス<br>
2,Get API keyをクリック<br>
3,プロジェクトを作成し、APIキーを作成してコピーする<br>

### 2,パッケージのインストール
・sail composer google-gemini-php/laravel<br>
・sail artisan gemini:install<br>

### 3,laravelでの設定
・.envにGEMINI_API_KEY= 設定(keyはプロジェクト作成時のAPIキー)<br>
・.envにAI_CHAT_ENABLED=trueを設定(falseでAI機能を使用不可)<br>

### 参考
https://zenn.dev/dainaka/scraps/71196f3dcb6d95

## stripeとの連携

### 1,stripeの設定
1, stripeでアカウントの作成
2, 新規でサンドボックスを作成
3, 公開キーとシークレットキーを作成その後、その二つを自分のlaravelの.envに記載

### 2,Webhookの設定
1, Stripe CLIをインストール<br>
curl -fsSL https://cli.stripe.com/install.sh | sh<br>
source ~/.bashrc<br>
stripe --version<br>
2, コマンドラインで stripe login を実行して CLI を設定
3, イベントのスコープとタイプに応じて、stripe listen を実行し、ローカルホストがシミュレートされたイベントを受信できるようにする<br>
stripe listen --events checkout.session.completed --forward-to http://localhost:8000/webhooks/stripe<br>
4, 実行後、whsec_から始まるコードを.envのSTRIPE_WEBHOOK_SECRET=に貼り付ける<br>

*面談パック購入時stripe listen --events checkout.session.completed --forward-to http://localhost:8000/webhooks/stripeを入力した状態で購入しなければ、webhookが機能しないため、データ作成がなされない<br>

### 参考
・https://qiita.com/Lana0342/items/88109d0aa86cbbe7e503<br>
・https://docs.stripe.com/webhooks?locale=ja-JP&snapshot-or-thin=snapshot<br>
・https://zenn.dev/ai_generation/articles/ffa94906eec8a3<br>

## PDF出力

### 1,パッケージのインストール
sail composer require barryvdh/laravel-dompdf<br>

### 2,config/dompdf.phpの実装
sail artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"<br>

### 3,config/dompdf.phpの設定変更
'options' => [<br>
    'font_dir' => storage_path('fonts'), <br>'font_cache' => storage_path('fonts'),<br> 'default_font' => 'ipaexg',<br>
    ],<br>

### 4,フォント用ディレクトリの設定
1,mkdir storage/fontsでstorage/fontsを作成<br>
2,https://moji.or.jp/ipafont/ipaex00401/からIPAexゴシック(Ver.004.01)をダウンロード<br>
3,解凍したファイルからipaexgを作成したstorage/fontに入れる<br>

### ダウンロードした修了証のPDFはadobeで開くのがおすすめ

### 参考
https://biz.addisteria.com/laravel_dompdf/<br>
https://reffect.co.jp/laravel/how_to_create_pdf_in_laravel<br>

## メール配信の非同期化

### 1, .envの設定変更(自身で設定が必要)
QUEUE_CONNECTION=database<br>

### 2, jobs tableの作成
sail artisan queue:table<br>

### 3, failed_jobs tableの作成
sail artisan queue:failed-table<br>

### 参考
https://reffect.co.jp/laravel/laravel-job-queue-easy-setup<br>


