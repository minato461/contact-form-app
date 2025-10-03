@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
@endsection

@section('content')
    <div class="content">
        <h1 class="heading">Admin</h1>

        <div class="search-form-container">
            <form class="search-form" method="get" action="{{ route('admin.index') }}">

                <div class="search-item search-item--wide">
                    <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}" class="search-item__input">
                </div>

                <div class="search-item">
                    <select name="gender" class="search-item__select">
                        <option value="" {{ request('gender') == '' ? 'selected' : '' }}>性別</option>
                        <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>全て</option>
                        <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>男性</option>
                        <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>女性</option>
                        <option value="4" {{ request('gender') == '4' ? 'selected' : '' }}>その他</option>
                    </select>
                </div>

                <div class="search-item">
                    <select name="category_id" class="search-item__select">
                        <option value="" {{ request('category_id') == '' ? 'selected' : '' }}>お問い合わせの種類</option>
                        <option value="1" {{ request('category_id') == '1' ? 'selected' : '' }}>商品に関するお問い合わせ</option>
                        <option value="2" {{ request('category_id') == '2' ? 'selected' : '' }}>予約に関するお問い合わせ</option>
                    </select>
                </div>

                <div class="search-item">
                    <input type="date" name="date" value="{{ request('date') }}" class="search-item__input">
                </div>

                <div class="search-button-group">
                    <button type="submit" class="button--search">検索</button>
                    <button type="button" class="button--reset" onclick="window.location='{{ route('admin.index') }}'">リセット</button>
                </div>
            </form>
        </div>

        <div class="utility-row">
            <a href="/" class="button--export">エクスポート</a>

            <div class="pagination-links">
                <ul class="pagination">
                    <li><a href="#">&lt;</a></li>
                    <li class="active"><span>1</span></li>
                    <li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>
                    <li><a href="#">&gt;</a></li>
                </ul>
            </div>
        </div>

        <div class="contact-list">
            <table class="contact-table">
                <thead>
                    <tr>
                        <th>お名前</th>
                        <th>性別</th>
                        <th>メールアドレス</th>
                        <th>お問い合わせの種類</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (isset($contacts) ? $contacts : [] as $contact)
                    <tr>
                        <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>
                        <td>{{ $contact->gender_text }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->category->content ?? 'カテゴリ不明' }}</td>
                        <td><a href="{{ route('admin.detail', ['id' => $contact->id]) }}" class="button--detail">詳細</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if (!isset($contacts) || $contacts->isEmpty())
                <p class="empty-message">現在、表示できるお問い合わせはありません。</p>
            @endif
        </div>
    </div>
@endsection