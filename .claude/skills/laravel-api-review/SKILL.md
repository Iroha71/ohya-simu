---
name: laravel-api-review
description: "LaravelアプリケーションをAPIサーバーの観点でレビューする。セキュリティ・認証・バリデーション・レスポンス形式・パフォーマンス・API設計・エラーハンドリングを網羅的に確認する。ユーザーがレビューを依頼したとき、またはコントローラー・ルート・モデルなどAPIに関わるコードを変更したときに使用する。"
---

# Laravel APIレビュー

## 概要

`laravel-api-reviewer` SubAgentを使ってLaravel APIサーバーのコードを包括的にレビューします。

## 実行手順

1. `laravel-api-reviewer` SubAgentにレビューを委譲する
2. SubAgentが以下を自動的に確認する：
   - `routes/api.php`
   - `app/Http/Controllers/`
   - `app/Http/Requests/`
   - `app/Http/Resources/`
   - `app/Http/Middleware/`
   - `app/Models/`
   - `bootstrap/app.php`
3. レビュー結果を重大度別（🔴重大・🟡警告・🔵改善提案）に整理して報告する

## SubAgentへの指示

以下のプロンプトでSubAgentを起動してください：

```
このLaravel 12アプリケーションをAPIサーバーの観点でレビューしてください。
routes/api.php、app/Http/Controllers/、app/Http/Requests/、app/Models/、bootstrap/app.php を確認し、
セキュリティ・認証・バリデーション・レスポンス形式・パフォーマンス・API設計・エラーハンドリングの
観点から問題点と改善提案を報告してください。
```

## 注意事項

- レビューのみ行い、コードは変更しない（ユーザーが修正を依頼した場合を除く）
- 問題箇所にはファイルパスと行番号を明示する
- 改善提案にはコード例を示す
