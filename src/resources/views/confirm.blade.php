@extends('layouts.app')

@section('title', 'お問い合わせ内容確認')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<div class="confirm__content">
    <h1 class="confirm__heading">お問い合わせ内容確認</h1>

    <form class="form" action="{{ route('contact.store') }}" method="post">
        @csrf
        <table>
            <tr>
                <th>お問い合わせ種類</th>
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
                    {{
                        $contact['gender'] == 1 ? '男性' :
                        ($contact['gender'] == 2 ? '女性' : 'その他')
                    }}
                    <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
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