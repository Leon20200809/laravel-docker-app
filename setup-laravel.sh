#!/bin/bash

# Laravel Docker環境 初期構築スクリプト
# ===============================
# このスクリプトは以下の処理を一括で行います：
# - Laravelプロジェクト用フォルダ作成
# - 必要なファイル(Dockerfile, docker-compose.yml, .env, src/)を生成
# - Dockerコンテナ起動
# - Laravel本体インストール

# -------------------------------
echo "\n🚧 プロジェクトセットアップ開始...\n"

# 1. プロジェクト名の取得
read -p "🔧 プロジェクト名を入力してください: " PROJECT

mkdir -p $PROJECT/src
cd $PROJECT || exit 1

# 2. Dockerfile 作成
echo "📝 Dockerfile 作成中..."
cat <<EOF > Dockerfile
FROM php:8.2-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    zip unzip curl git libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

EXPOSE 9000
EOF

# 3. docker-compose.yml 作成
echo "📝 docker-compose.yml 作成中..."
cat <<EOF > docker-compose.yml
services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    working_dir: /var/www
    volumes:
      - ./src:/var/www
    ports:
      - "9000:9000"
      - "8010:8010"
    depends_on:
      - db

  db:
    image: mysql:8.0
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: laravel
      MYSQL_USER: user
      MYSQL_PASSWORD: secret
    ports:
      - "3306:3306"

  phpmyadmin:
    image: phpmyadmin
    restart: always
    ports:
      - "8080:80"
    environment:
      PMA_HOST: db
      MYSQL_ROOT_PASSWORD: root
EOF

# 4. 空の .env 作成
touch .env

# 5. Docker起動
echo "🐳 Dockerコンテナを起動中..."
docker compose up -d --build

# 6. Laravelインストール
echo "🎁 Laravelをインストール中..."
docker compose exec app composer create-project laravel/laravel .

# 7. 権限設定
docker compose exec app chmod -R 777 storage bootstrap/cache

# 8. Laravelサーバー起動
echo "🚀 Laravelサーバーを起動中..."
echo "\n🌐 http://localhost:8010 を開いてLaravelを確認してください\n"
docker compose exec app php artisan serve --host=0.0.0.0 --port=8010
