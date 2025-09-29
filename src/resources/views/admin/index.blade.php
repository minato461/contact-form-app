@extends('layouts.app')

@section('title', '管理者画面')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<div class="admin__content">
    <h1 class="admin__heading">管理システム</h1>

    {{-- 1. 検索フォームを配置 --}}
    <div class="search__area">
        {{-- 氏名、性別、お問い合わせ種類、日付などで検索するフォーム --}}
    </div>

    {{-- 2. お問い合わせ一覧テーブル --}}
    <table class="contact-table">
        <thead>
            <tr>
                <th>お名前</th>
                <th>性別</th>
                <th>お問い合わせ種類</th>
                <th>メールアドレス</th>
                <th>詳細</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($contacts as $contact) でデータをループ表示 --}}
        </tbody>
    </table>
</div>

{{-- 詳細表示用のモーダル（ここでは省略） --}}
@endsection