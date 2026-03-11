FROM node:current-slim

# 1) 必要パッケージ＋CA登録ツール
RUN apt-get update \
 && apt-get install -y procps vim openssl ca-certificates \
 && rm -rf /var/lib/apt/lists/*

# 2) 自己署名CAの生成・登録
RUN openssl genrsa -out /tmp/corporate-ca.key 4096 \
 && openssl req -x509 -new -nodes \
      -key /tmp/corporate-ca.key \
      -sha256 \
      -days 3650 \
      -out /usr/local/share/ca-certificates/corporate-ca.crt \
      -subj "/C=JP/ST=Tokyo/L=Chiyoda/O=YourCompany/OU=IT Department/CN=YourCompany Root CA" \
 && update-ca-certificates \
 && rm /tmp/corporate-ca.key

# 3) Node が追加CAを参照するように
ENV NODE_EXTRA_CA_CERTS=/etc/ssl/certs/ca-certificates.crt

# 4) 作業ディレクトリ
WORKDIR /app

# 5) package.json の依存だけ先にインストール
COPY package*.json ./
RUN npm install

# 6) アプリを丸ごとコピー（.env は Compose で渡すのでここでは不要）
COPY . .

# 7) ビルド（本番用・任意）
RUN npm run build

# 8) PM2 インストール
RUN npm install -g pm2

# 9) 起動コマンドは Compose 側で指定
CMD ["pm2-runtime", "start", "pm2.config.cjs"]