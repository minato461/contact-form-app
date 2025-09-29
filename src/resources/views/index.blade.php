@extends('layouts.app')

@section('title', 'お問い合わせ入力')

{{-- index.cssを読み込む --}}
@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="contact-form__content">
    <h1 class="contact-form__heading">お問い合わせ</h1>

    <form class="form" action="{{ route('contact.confirm') }}" method="post">
        @csrf {{-- CSRF対策トークンを忘れずに --}}

        {{-- 1. お問い合わせ種類 (Category_id) --}}
        <div class="form__group">
            <label class="form__label">お問い合わせ種類 <span class="required">※</span></label>
            <div class="form__input">
                <select name="category_id">
                    <option value="" disabled selected>選択してください</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->content }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('category_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form__group">
            <div class="form__input--name">
                <input type="text" name="last_name" placeholder="例: 山田" value="{{ old('last_name') }}">
                <input type="text" name="first_name" placeholder="例: 太郎" value="{{ old('first_name') }}">
            </div>
            @error('last_name') <p class="error-message">{{ $message }}</p> @enderror
            @error('first_name') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        {{-- 2. 氏名 (first_name, last_name) --}}
        <div class="form__group">
            <label class="form__label">お名前 <span class="required">※</span></label>
            <div class="form__input--name">
                <input type="text" name="last_name" placeholder="例: 山田">
                <input type="text" name="first_name" placeholder="例: 太郎">
            </div>
            {{-- @error('last_name') / @error('first_name') エラーメッセージを表示 @enderror --}}
        </div>

        {{-- 3. 性別 (gender) --}}
        <div class="form__group">
            <label class="form__label">性別 <span class="required">※</span></label>
            <div class="form__input--radio">
                <input type="radio" name="gender" value="1" checked> 男性
                <input type="radio" name="gender" value="2"> 女性
                <input type="radio" name="gender" value="3"> その他
            </div>
        </div>
        
        {{-- ... その他のカラム（email, tel, address, building, detail）のフォーム要素を記述 ... --}}

        <div class="form__button">
            <button class="button" type="submit">確認</button>
        </div>
    </form>
</div>
@endsection