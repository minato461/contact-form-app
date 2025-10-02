@php
    // ContactController::confirm()から$contact（入力データ）と$category（Categoryモデル）が渡されている前提
    // 性別を文字列に変換
    $genderText = $contact['gender'] == 1 ? '男性' :
    ($contact['gender'] == 2 ? '女性' : 'その他');
@endphp
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>確認</title>
    {{-- 外部CSSファイルを読み込む --}}
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>
    <header class="header">
        <div class="header__logo">FashionablyLate</div>
    </header>

    <div class="content">
        <h1 class="heading">お問い合わせ内容確認</h1>

        {{-- データを保存（/thanks）するためにPOST送信 --}}
        <form class="form" action="{{ route('contact.store') }}" method="post">
            @csrf

            <table class="confirm-table">
                {{-- 1. お問い合わせの種類 --}}
                <tr>
                    <th>お問い合わせの種類</th>
                    <td>
                        {{ $category->content }}
                        <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
                    </td>
                </tr>
                {{-- 2. お名前 --}}
                <tr>
                    <th>お名前</th>
                    <td>
                        {{ $contact['last_name'] }} {{ $contact['first_name'] }}
                        <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
                        <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
                    </td>
                </tr>
                {{-- 3. 性別 --}}
                <tr>
                    <th>性別</th>
                    <td>
                        {{ $genderText }}
                        <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
                    </td>
                </tr>
                {{-- 4. メールアドレス --}}
                <tr>
                    <th>メールアドレス</th>
                    <td>
                        {{ $contact['email'] }}
                        <input type="hidden" name="email" value="{{ $contact['email'] }}">
                    </td>
                </tr>
                {{-- 5. 電話番号 --}}
                <tr>
                    <th>電話番号</th>
                    <td>
                        {{ $contact['tel'] }}
                        <input type="hidden" name="tel" value="{{ $contact['tel'] }}">
                    </td>
                </tr>
                {{-- 6. 住所 --}}
                <tr>
                    <th>住所</th>
                    <td>
                        {{ $contact['address'] }}
                        <input type="hidden" name="address" value="{{ $contact['address'] }}">
                    </td>
                </tr>
                {{-- 7. 建物名 (任意) --}}
                <tr>
                    <th>建物名</th>
                    <td>
                        {{ $contact['building'] ?? '（未入力）' }}
                        <input type="hidden" name="building" value="{{ $contact['building'] }}">
                    </td>
                </tr>
                {{-- 8. お問い合わせ内容 --}}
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
                {{-- 修正ボタン: GETリクエストで入力画面に戻る --}}
                <a href="{{ route('contact.index') }}" class="back__button">修正</a>
            </div>
        </form>
    </div>
</body>
</html>