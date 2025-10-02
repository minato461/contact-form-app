<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="header">
        <div class="header__logo">FashionablyLate</div>
        {{-- ヘッダーの「login」ボタンをクリックするとログインページへ遷移 --}}
        <a href="{{ route('login') }}" class="header__button">login</a>
    </header>

    <div class="auth-container">
        <h1 class="heading">Register</h1>

        <form action="{{ route('register') }}" method="post">
            @csrf

            {{-- お名前 (name) --}}
            <div class="form__group">
                <label class="form__label" for="name">お名前</label>
                <div class="form__input-wrap">
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="例: 山田 太郎" required autofocus class="form__input">
                    {{-- バリデーションエラーがあれば各項目の下にエラーメッセージを表示 --}}
                    @error('name') <p class="error-message">お名前を入力してください</p> @enderror
                </div>
            </div>

            {{-- メールアドレス (email) --}}
            <div class="form__group">
                <label class="form__label" for="email">メールアドレス</label>
                <div class="form__input-wrap">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="例: test@example.com" required class="form__input">

                    @if ($errors->has('email'))
                        {{-- 「ユーザー名@ドメイン」形式のエラーメッセージ判定 --}}
                        @if (str_contains($errors->first('email'), '形式') || str_contains($errors->first('email'), '@'))
                            <p class="error-message">メールアドレスは「ユーザー名@ドメイン」形式で入力してください</p>
                        @else
                            <p class="error-message">メールアドレスを入力してください</p>
                        @endif
                    @endif
                </div>
            </div>

            {{-- パスワード (password) --}}
            <div class="form__group">
                <label class="form__label" for="password">パスワード</label>
                <div class="form__input-wrap">
                    <input type="password" id="password" name="password" placeholder="例: coachtech1106" required class="form__input">
                    @error('password') <p class="error-message">パスワードを入力してください</p> @enderror
                </div>
            </div>

            <div class="form__button-wrap">
                <button class="button--auth" type="submit">登録</button>
            </div>
        </form>
    </div>
</body>
</html>