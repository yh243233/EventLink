<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class GetScheduledPackageRequest extends FormRequest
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
        return [
            'amazonOrderId' => ['required', 'string'],
        ];
    }

    /**
     * カスタムエラーメッセージを定義
     */
    public function messages(): array
    {
        return [
            'amazonOrderId.required' => ':attributeは必須です。',
            'amazonOrderId.string' => ':attributeは文字列で指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'amazonOrderId' => 'Amazon注文ID',
        ];
    }
}
