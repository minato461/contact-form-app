<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function prepareForValidation()
    {
        // tel, tel2, tel3をハイフンなしで結合
        $combinedTel = $this->tel . $this->tel2 . $this->tel3;

        $this->merge([
            // 元々のバリデーション対象である 'tel' を結合後の値で上書き
            'tel' => $combinedTel,

            // tel2とtel3はバリデーション後に不要なので、リクエストデータから除外しても良いが、
            // 今回は index.blade.php で old() 保持のために使用していないため、そのままにしておく
        ]);
    }

    public function rules()
    {
        return [
            'category_id' => ['required'],
            'last_name' => ['required'],
            'first_name' => ['required'],
            'gender' => ['required'],
            'email' => ['required', 'email'],
            'tel' => ['required', 'numeric', 'digits_between:10,11'],
            'address' => ['required'],
            'building' => ['nullable'],
            'detail' => ['required', 'max:120'],
        ];
    }
    public function messages()
    {
        return [
            'category_id.required' => 'お問い合わせの種類を選択してください',
            'last_name.required' => '姓を入力してください',
            'first_name.required' => '名を入力してください',
            'gender.required' => '性別を選択してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスはメール形式で入力してください',
            'tel.required' => '電話番号を入力してください',
            'address.required' => '住所を入力してください',
            'detail.required' => 'お問い合わせ内容を入力してください',
            'detail.max' => 'お問合せ内容は120文字以内で入力してください',
        ];
    }
}
