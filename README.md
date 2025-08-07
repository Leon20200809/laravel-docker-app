# Laravel Docker Practice Template

自分のパソコンに DockerDesktop をインストールすれば、Laravel アプリの練習環境を簡単に構築できます。  
このテンプレートは Laravel + Docker + Nginx の構成で、開発〜実行環境をローカルに再現します。

---

## 🚀 セットアップ手順

### ① このリポジトリをクローン

```bash
git clone https://github.com/yourname/laravel-docker-project.git
cd laravel-docker-project
```

### ② `.env` の準備

```bash
cp .env.example .env
```

必要に応じて `.env` の内容を編集してください（DB名など）。

---

### ③ Dockerで起動

```bash
docker compose up -d --build
```

初回ビルドには数分かかります。

---

### ④ Laravel 初期設定

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

---

## ✅ アクセスURL

```
http://localhost:8000
```

---

## 📁 構成概要

```
laravel-docker-project/
├── src/                 # Laravelアプリ本体
├── nginx/               # Nginx設定（default.conf）
├── docker-compose.yml   # Docker起動定義
├── Dockerfile           # PHP+Laravelコンテナビルド用
├── .env.example         # 環境設定のひな形
├── .gitignore           # 秘密・ゴミファイル除外
└── README.md            # ←このファイル
```

---

## 🧠 補足

- `src/` ディレクトリは Laravel プロジェクトそのものです。
- `.env` ファイルは Git に含まれていません。必要に応じて用意してください。
- 本番用では `.env.production` を使うなどして環境を切り分けましょう。

---

## 🗡 このテンプレは何のために？

- Laravel + Docker の学習・練習用
- 環境構築に迷わない開発ベース
- GitHubでの実績公開にも最適

---

> ※ ライセンスは現時点で設定していません。再配布・再利用をご希望の場合はご連絡ください。
