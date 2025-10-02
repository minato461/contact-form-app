<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Detail</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="header">
        <div class="header__logo">FashionablyLate</div>
        <div class="header__right">
            <a href="{{ route('admin.index') }}" class="header__button">一覧に戻る</a>
        </div>
    </header>

    <div class="content content--detail">
        <h1 class="heading">お問い合わせ詳細</h1>

        @if (isset($contact))
        <div class="detail-card">
            {{-- データ表示 --}}
            <div class="detail-row"><div class="detail-label">お名前</div><div class="detail-value">{{ $contact->last_name }} {{ $contact->first_name }}</div></div>
            <div class="detail-row"><div class="detail-label">性別</div><div class="detail-value">{{ $contact->gender_text }}</div></div>
            <div class="detail-row"><div class="detail-label">メールアドレス</div><div class="detail-value">{{ $contact->email }}</div></div>
            <div class="detail-row"><div class="detail-label">電話番号</div><div class="detail-value">{{ $contact->tel }}</div></div>
            <div class="detail-row"><div class="detail-label">住所</div><div class="detail-value">{{ $contact->address }}</div></div>
            <div class="detail-row"><div class="detail-label">建物名</div><div class="detail-value">{{ $contact->building || 'なし' }}</div></div>
            <div class="detail-row"><div class="detail-label">お問い合わせの種類</div><div class="detail-value">{{ $contact->category->content ?? '不明' }}</div></div>
            <div class="detail-row"><div class="detail-label">お問い合わせ内容</div><div class="detail-value detail-value--multiline">{{ nl2br(e($contact->detail)) }}</div></div>

            {{-- 削除ボタン --}}
            <form method="POST" action="{{ route('admin.delete', ['id' => $contact->id]) }}" class="detail-delete-form"> 
                @csrf
                @method('DELETE')
                <button type="submit" class="button--delete-detail">削除</button>
            </form>
        </div>
        @else
            <p class="empty-message">指定されたお問い合わせが見つかりませんでした。</p>
        @endif
    </div>
</body>
</html>