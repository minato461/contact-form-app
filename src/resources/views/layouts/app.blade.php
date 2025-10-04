<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'FashionablyLate')</title>

    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    @if(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'register')
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
    @endif
    @yield('css')
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
                FashionablyLate
            </a>

            <nav class="header__nav">
                @auth
                    @if(Auth::user()->is_admin ?? false)
                        <a href="{{ route('admin.index') }}" class="header__link">管理画面</a>
                    @endif
                    <form action="{{ route('logout') }}" method="post" class="header__form">
                        @csrf
                        <button type="submit" class="header__button">ログアウト</button>
                    </form>
                @else
                    @if(Route::currentRouteName() != 'register')
                        <a href="{{ route('register') }}" class="header__link">Register</a>
                    @endif
                    @if(Route::currentRouteName() != 'login')
                        <a href="{{ route('login') }}" class="header__link">Login</a>
                    @endif
                @endauth
            </nav>

        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>

</html>