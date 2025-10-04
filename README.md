# laravel-docker-template

# アプリケーション名
FashionablyLate（お問い合わせ管理システム）

## 環境構築
本アプリケーションはDockerを使用して構築・実行されます。

リポジトリのクローンと移動:
ローカル環境にリポジトリをクローンし、プロジェクトディレクトリへ移動します。

git clone git@github.com:minato461/contact-form-app.git
cd contact-form-app

Docker環境のビルドと起動:
Docker Composeを使用してコンテナをビルドし、バックグラウンドで起動します。

docker-compose up -d --build

PHPコンテナへのアクセス:
必要な設定とデータベース操作のため、アプリケーションコンテナ（app）へ入ります。

docker-compose exec app bash

依存関係のインストールと設定:
コンテナ内で以下のコマンドを実行し、環境をセットアップします。

# Composerパッケージのインストール
composer install

# 環境設定ファイル（.env）の準備とキー生成
cp .env.example .env
php artisan key:generate

# データベースのマイグレーション（テーブル作成）
php artisan migrate

# シーディング（管理者アカウントなどの初期データ投入）
php artisan db:seed

コンテナから退出:
すべての作業が完了したら、コンテナから抜けます。

exit

## 使用技術(実行環境)
言語/フレームワーク: PHP (Laravel 8.x)

データベース: MySQL

コンテナ技術: Docker, Docker Compose

フロントエンド: Blade, HTML, CSS

## ER図
./images

## URL
開発環境：http://localhost/

【管理者ログイン情報】

メールアドレス: admin@test.com

パスワード: password