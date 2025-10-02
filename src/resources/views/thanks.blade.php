<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ完了</title>
    {{-- thanks.css を読み込む --}}
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
</head>
<body>
    <div class="thank-you__wrapper">
        {{-- 背景の大きな「Thank you」の透かし文字 --}}
        <div class="thank-you__bg-text">Thank you</div>

        <div class="thank-you__message">
            お問い合わせありがとうございました
        </div>

        {{-- HOMEボタン: お問い合わせ入力フォームへ遷移 --}}
        <a href="{{ route('contact.index') }}" class="home-button">HOME</a>
    </div>
</body>
</html>