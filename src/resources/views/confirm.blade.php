@php
    $genderText = $contact['gender'] == 1 ? '男性' :
    ($contact['gender'] == 2 ? '女性' : 'その他');
@endphp
@extends('layouts.app')

@section('title', 'Confirm')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection

@section('content')
    <div class="content">
        <h1 class="heading">お問い合わせ内容確認</h1>

        <form class="form" action="{{ route('contact.store') }}" method="post">
            @csrf

            <table class="confirm-table">
                <tr>
                    <th>お問い合わせの種類</th>
                    <td>
                        {{ $category->content }}
                        <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
                    </td>
                </tr>
                <tr>
                    <th>お名前</th>
                    <td>
                        {{ $contact['last_name'] }} {{ $contact['first_name'] }}
                        <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
                        <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
                    </td>
                </tr>
                <tr>
                    <th>性別</th>
                    <td>
                        {{ $genderText }}
                        <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
                    </td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td>
                        {{ $contact['email'] }}
                        <input type="hidden" name="email" value="{{ $contact['email'] }}">
                    </td>
                </tr>
                <tr>
                    <th>電話番号</th>
                    <td>
                        {{ $contact['tel'] }}
                        <input type="hidden" name="tel" value="{{ $contact['tel'] }}">
                    </td>
                </tr>
                <tr>
                    <th>住所</th>
                    <td>
                        {{ $contact['address'] }}
                        <input type="hidden" name="address" value="{{ $contact['address'] }}">
                    </td>
                </tr>
                <tr>
                    <th>建物名</th>
                    <td>
                        {{ $contact['building'] ?? '（未入力）' }}
                        <input type="hidden" name="building" value="{{ $contact['building'] }}">
                    </td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td>
                        {{ $contact['detail'] }}
                        <input type="hidden" name="detail" value="{{ $contact['detail'] }}">
                    </td>
                </tr>
            </table>

            <div class="form__button">
                <button class="button" type="submit">送信</button>
                <a href="{{ route('contact.index') }}" class="back__button">修正</a>
            </div>
        </form>
    </div>
@endsection