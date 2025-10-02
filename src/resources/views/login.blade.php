<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="header">
        <div class="header__logo">FashionablyLate</div>
        {{-- ヘッダーの「register」ボタンをクリックすると登録ページへ遷移 --}}
        <a href="{{ route('register') }}" class="header__button">register</a>
    </header>

    <div class="auth-container">
        <h1 class="heading">Login</h1>

        <form action="{{ route('login') }}" method="post">
            @csrf

            {{-- メールアドレス (email) --}}
            <div class="form__group">
                <label class="form__label" for="email">メールアドレス</label>
                <div class="form__input-wrap">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="例: test@example.com" required autofocus class="form__input">
                    
                    @if ($errors->has('email'))
                        {{-- 形式エラーと入力必須エラーを区別 --}}
                        @if (str_contains($errors->first('email'), '形式') || str_contains($errors->first('email'), '@'))
                            <p class="error-message">メールアドレスは「ユーザー名@ドメイン」形式で入力してください</p>
                        @elseif (str_contains($errors->first('email'), '入力してください'))
                            <p class="error-message">メールアドレスを入力してください</p>
                        @else
                            {{-- ログイン失敗時などのエラーメッセージ --}}
                            <p class="error-message">{{ $errors->first('email') }}</p>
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
                <button class="button--auth" type="submit">ログイン</button>
            </div>
        </form>
    </div>
</body>
</html>