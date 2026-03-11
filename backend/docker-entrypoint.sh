#!/bin/bash
# ─────────────────────────────────────────────────────────────
# docker-entrypoint.sh
# ─────────────────────────────────────────────────────────────
set -e

cd /var/www/html

# 1) .env がなければコピー
if [ ! -f .env ]; then
  cp .env.example .env
fi

# 2) Composer install
composer install --no-dev --optimize-autoloader --no-interaction

# 3) APP_KEY 生成
php artisan key:generate --ansi --force

# 4) フロント資産ビルド
if [ -f package.json ]; then
  echo 'Installing Node dependencies…'
  npm install --no-audit --no-fund
  echo 'Building front-end assets…'
  npm run build
fi

# 5) DB 待ち
echo 'Waiting for MySQL…'
until bash -c "echo > /dev/tcp/${DB_HOST}/${DB_PORT}" 2>/dev/null; do
  echo 'MySQL is unavailable - sleeping…'
  sleep 2
done

# 6) spapi インストール
composer require highsidelabs/laravel-spapi --no-interaction --optimize-autoloader

# 7) spapi 設定ファイルを公開
php artisan vendor:publish --tag="spapi-config"

# 8) マイグレーション
php artisan migrate --force

# 9) ストレージリンク
php artisan storage:link

# 10) キャッシュ再生成
php artisan config:cache
php artisan route:cache

# 11) Apache 起動
exec apache2-foreground
