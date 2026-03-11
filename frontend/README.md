# Core System UI (Remix + Docker)

このプロジェクトは、Remix フレームワークを使用したフロントエンドアプリケーションを Docker および Docker Compose で構築し、ローカルフォルダとコンテナを同期して開発・ホットリロードを行うためのテンプレートです。

---

## 📁 ディレクトリ構成

```
/ (リポジトリルート)
├─ app/                # Remix アプリケーションソース
├─ public/             # 静的ファイル
├─ ssl/                # SSL 証明書ファイル（rds-ca-2019-root.pem など）
├─ Dockerfile
├─ docker-compose.yml
├─ .env.example        # 環境変数テンプレート
├─ .gitignore
└─ .dockerignore
```

---

## ⚙️ 必要環境

* Docker
* Docker Compose
* Node.js（ローカルで開発サーバーを直接動かす場合）

---

## 🔧 セットアップ手順

1. リポジトリをクローン

   ```bash
   git clone <リポジトリURL>
   cd <プロジェクトフォルダ>
   ```
2. 環境変数ファイルの作成

   ```bash
   cp .env.example .env
   ```
3. `.env` を編集して各種値を設定

   ```env
   SESSION_SECRET=...
   AUTH_DB_HOST=...
   AUTH_DB_USERNAME=...
   AUTH_DB_PASSWORD=...
   AUTH_DB_DATABASE=...
   AUTH_DB_SSL_CERT=ssl/rds-ca-2019-root.pem
   ```

---

## 🚀 開発モード起動 (Docker Compose)

```bash
# ビルド＆起動
docker-compose down
docker-compose up -d --build

# 動作確認
http://localhost:40080 にアクセス
```

* ソースコードを修正するとコンテナ内の開発サーバーがホットリロードします。

---

## 🏭 本番モード起動 (Docker)

```bash
# イメージビルド
docker build -t core-system-ui:latest .

# コンテナ起動
docker run -d \
  --name core-system-ui \
  -p 40080:80 \
  core-system-ui:latest

# 動作確認
http://localhost:40080
```

---

## 📦 npm スクリプト

| コマンド            | 説明                   |
| --------------- | -------------------- |
| `npm run dev`   | 開発サーバー起動 (Remix dev) |
| `npm run build` | 本番用ビルド               |
| `npm run start` | PM2 で起動              |

---

## 🚫 .gitignore / .dockerignore

### .gitignore

```
node_modules/
build/
.env
.DS_Store
.vscode/
.idea/
```

### .dockerignore

```
.git
node_modules
env
build
.DS_Store
```

---

## 🐞 トラブルシューティング

* **環境変数が反映されない**: `.env` の配置場所と `docker-compose.yml` の `env_file:` 設定を確認してください。
* **自己署名証明書エラー**: Dockerfile 内で生成・登録した CA が `NODE_EXTRA_CA_CERTS` 環境変数で読み込まれているか確認。

---

## 📄 ライセンス

MIT
