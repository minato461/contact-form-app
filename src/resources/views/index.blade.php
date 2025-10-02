@php
    // ContactControllerから$categories, $contactDataが渡されている前提
    
    // ★修正箇所: $getValue関数を定義し、old() > $contactData の順で値を決定
    $getValue = function($fieldName, $contactData) use ($errors) {
        if ($errors->any() && old($fieldName) !== null) {
            return old($fieldName); // バリデーションエラー時はold()を優先
        }
        if (isset($contactData[$fieldName])) {
            return $contactData[$fieldName]; // 修正時はセッション値を優先
        }
        return '';
    };

    // ★修正箇所: 電話番号の分割ロジック
    $combinedTel = $getValue('tel', $contactData);
    $telParts = [
        'tel' => '',  // 最初の項目
        'tel2' => '', // 2番目の項目
        'tel3' => ''  // 3番目の項目
    ];
    
    // 結合後の電話番号を分割し、パーツに格納
    if ($combinedTel) {
        if (strlen($combinedTel) == 10) { 
            $telParts['tel'] = substr($combinedTel, 0, 3);
            $telParts['tel2'] = substr($combinedTel, 3, 3);
            $telParts['tel3'] = substr($combinedTel, 6, 4);
        } else if (strlen($combinedTel) == 11) {
            $telParts['tel'] = substr($combinedTel, 0, 3);
            $telParts['tel2'] = substr($combinedTel, 3, 4);
            $telParts['tel3'] = substr($combinedTel, 7, 4);
        }
    }
    
    // バリデーションエラー時はold()（分割値）を優先
    $telParts['tel'] = old('tel', $telParts['tel']);
    $telParts['tel2'] = old('tel2', $telParts['tel2']);
    $telParts['tel3'] = old('tel3', $telParts['tel3']);

@endphp
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    {{-- 外部CSSファイルを読み込む --}}
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>
    <header class="header">
        <div class="header__logo">FashionablyLate</div>
    </header>

    <div class="content">
        <h1 class="heading">Contact</h1>

        <form class="form" action="{{ route('contact.confirm') }}" method="post">
            @csrf

            {{-- 1. お名前 (last_name, first_name) ※ --}}
            <div class="form__group">
                <label class="form__label">お名前 <span class="required">※</span></label>
                <div class="form__input form__input--split">
                    <div>
                        <input type="text" name="last_name" placeholder="例: 山田" value="{{ $getValue('last_name', $contactData) }}">
                        @error('last_name') <p class="error-message">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input type="text" name="first_name" placeholder="例: 太郎" value="{{ $getValue('first_name', $contactData) }}">
                        @error('first_name') <p class="error-message">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- 2. 性別 (gender) ※ --}}
            <div class="form__group">
                <label class="form__label">性別 <span class="required">※</span></label>
                <div class="form__input form__input--radio">
                    @php 
                        // ★修正箇所
                        $genderValue = $getValue('gender', $contactData) ?: '1'; 
                    @endphp
                    <label>
                        <input type="radio" name="gender" value="1"
                            {{ $genderValue == '1' ? 'checked' : '' }}> 男性
                    </label>
                    <label>
                        <input type="radio" name="gender" value="2"
                            {{ $genderValue == '2' ? 'checked' : '' }}> 女性
                    </label>
                    <label>
                        <input type="radio" name="gender" value="3"
                            {{ $genderValue == '3' ? 'checked' : '' }}> その他
                    </label>
                    @error('gender') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 3. メールアドレス (email) ※ --}}
            <div class="form__group">
                <label class="form__label">メールアドレス <span class="required">※</span></label>
                <div class="form__input">
                    <input type="email" name="email" placeholder="例: test@example.com" value="{{ $getValue('email', $contactData) }}">
                    @error('email') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 4. 電話番号 (tel) ※ --}}
            <div class="form__group">
                <label class="form__label">電話番号 <span class="required">※</span></label>
                <div class="form__input form__input--tel">
                    {{-- ★修正箇所: $telParts を使用 --}}
                    <input type="text" name="tel" placeholder="090" value="{{ $telParts['tel'] }}">
                    <span>-</span>
                    <input type="text" name="tel2" placeholder="1234" value="{{ $telParts['tel2'] }}">
                    <span>-</span>
                    <input type="text" name="tel3" placeholder="5678" value="{{ $telParts['tel3'] }}">
                    
                    @error('tel') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>
            
            {{-- 5. 住所 (address) ※ --}}
            <div class="form__group">
                <label class="form__label">住所 <span class="required">※</span></label>
                <div class="form__input">
                    <input type="text" name="address" placeholder="例: 東京都渋谷区代々木" value="{{ $getValue('address', $contactData) }}">
                    @error('address') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 6. 建物名 (building) --}}
            <div class="form__group">
                <label class="form__label">建物名</label>
                <div class="form__input">
                    <input type="text" name="building" placeholder="例: 千駄ヶ谷マンション101" value="{{ $getValue('building', $contactData) }}">
                    @error('building') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 7. お問い合わせの種類 (category_id) ※ --}}
            <div class="form__group">
                <label class="form__label">お問い合わせの種類 <span class="required">※</span></label>
                <div class="form__input">
                    @php 
                        // ★修正箇所
                        $categoryValue = $getValue('category_id', $contactData); 
                    @endphp
                    <select name="category_id">
                        <option value="" disabled {{ $categoryValue == '' ? 'selected' : '' }}>選択してください</option>
                        @if (isset($categories))
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $categoryValue == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->content }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('category_id') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 8. お問い合わせ内容 (detail) ※ --}}
            <div class="form__group">
                <label class="form__label">お問い合わせ内容 <span class="required">※</span></label>
                <div class="form__input">
                    <textarea name="detail" placeholder="お問い合わせ内容をご記入ください">{{ $getValue('detail', $contactData) }}</textarea>
                    @error('detail') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form__button">
                <button class="button" type="submit">確認画面</button>
            </div>
        </form>
    </div>
</body>
</html>