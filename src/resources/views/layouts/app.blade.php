<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Contact Form App')</title> 

    {{-- 共通CSSの読み込み --}}
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    
    {{-- 各ページ専用のCSSを読み込むためのプレースホルダー --}}
    @yield('css')
</head>
<body>
    {{-- ヘッダー（全てのページに表示される共通部分） --}}
    <header>
        <nav>
            {{-- 管理画面へのリンクやログアウトボタンなどを配置 --}}
        </nav>
    </header>

    {{-- メインコンテンツの表示領域 --}}
    <main>
        {{-- ここに各ページ（index, confirm, thanksなど）の内容が入る --}}
        @yield('content')
    </main>
    
    {{-- フッター（必要な場合） --}}
    <footer>
        {{-- コピーライトなど --}}
    </footer>
</body>
</html>