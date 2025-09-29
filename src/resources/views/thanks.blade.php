@extends('layouts.app')

@section('title', 'お問い合わせ完了')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
<div class="thanks__content">
    <h1 class="thanks__heading">お問い合わせありがとうございました</h1>
    <p class="thanks__message">
        内容を確認後、担当者よりご連絡させていただきます。
    </p>
    {{-- ホームなどへ戻るボタンを配置 --}}
    <a href="/" class="home-button">トップへ戻る</a>
</div>
@endsection