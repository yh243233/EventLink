<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateShippingLabelRequest extends FormRequest
{
    /**
     * バリデーション失敗時に JSON 422 を返す
     */
    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'message' => '入力に誤りがあります。',
            'errors'  => $validator->errors(),
        ], 422);
        throw new HttpResponseException($response);
    }

    /**
     * このリクエストを実行する権限があるかを判定します
     *
     * @return bool 権限がある場合は true、ない場合は false
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * このリクエストに適用されるバリデーションルールを取得します
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * カスタムエラーメッセージを定義
     */
    public function messages(): array
    {
        return [];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [];
    }
}
