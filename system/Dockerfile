# ─────────────────────────────────────────────────────────────
# Dockerfile
# ─────────────────────────────────────────────────────────────
FROM php:8.3-apache

# 1) OS パッケージ＆PHP 拡張のインストール
RUN apt-get update \
 && apt-get install -y \
      libpng-dev \
      libjpeg62-turbo-dev \
      libfreetype6-dev \
      libonig-dev \
      libxml2-dev \
      libzip-dev \
      zip \
      unzip \
      vim \
      curl \
      gnupg \
      pkg-config \                     
 && curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
 && apt-get install -y nodejs \
 \
 # GD を freetype/jpeg サポート付きでビルド
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 \
 # PHP 拡張をまとめてインストール
 && docker-php-ext-install \
      pdo_mysql \
      mbstring \
      exif \
      pcntl \
      bcmath \
      gd \
      zip \
 \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

# 2) Composer を公式イメージからコピー
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3) 作業ディレクトリ
WORKDIR /var/www/html

# 4) Apache 設定（public をドキュメントルート、mod_rewrite ON）
RUN a2enmod rewrite \
 && sed -i 's#/var/www/html#/var/www/html/public#g' /etc/apache2/sites-available/000-default.conf \
 && printf "\n<Directory /var/www/html/public>\n  AllowOverride All\n  Require all granted\n</Directory>\n" \
     >> /etc/apache2/apache2.conf

# 5) 権限設定
RUN mkdir -p storage bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

# 6) エントリポイントスクリプトをコピー＆実行権限付与
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# 8) PHP 設定ファイルをコピー
COPY ./php/php.ini /usr/local/etc/php/php.ini

# 9) ポート公開＆デフォルトコマンド
EXPOSE 80
ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
