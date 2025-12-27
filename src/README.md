# Laravel Contact Form（Docker）

Laravel + Docker Compose で構築した **お問い合わせフォーム** です。  
ユーザー向けフォームと、**ログイン必須の管理画面**を備えています。

## 主な機能

### お問い合わせフォーム
- 入力 → 確認 → 送信 → 完了
- バリデーション（FormRequest）
- DB保存

### 管理画面（ログイン必須）
- お問い合わせ一覧
- キーワード検索（名前 / メール / 内容）
- ページネーション
- Laravel Breeze 認証

### その他
- Docker Compose 開発環境
- Seeder / Factory（contacts 30件）
- Tailwind CSS（Breeze）

## 使用技術
- Laravel 12 / PHP 8.3
- MySQL 8.0
- Docker / Docker Compose
- Laravel Breeze
- Tailwind CSS / Vite

## セットアップ手順

### 1. クローン
```bash
git clone https://github.com/＜あなたのGitHubユーザー名＞/contact-form-docker.git
cd contact-form-docker
