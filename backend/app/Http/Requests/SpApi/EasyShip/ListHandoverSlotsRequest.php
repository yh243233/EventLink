<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ListHandoverSlotsRequest extends FormRequest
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
            'length' => ['required', 'numeric'],
            'width' => ['required', 'numeric'],
            'height' => ['required', 'numeric'],
            'weight' => ['required', 'numeric', 'min:11'],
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

            'length.required' => ':attributeは必須です。',
            'length.numeric' => ':attributeは数値で指定してください。',

            'width.required' => ':attributeは必須です。',
            'width.numeric' => ':attributeは数値で指定してください。',

            'height.required' => ':attributeは必須です。',
            'height.numeric' => ':attributeは数値で指定してください。',

            'weight.required' => ':attributeは必須です。',
            'weight.numeric' => ':attributeは数値で指定してください。',
            'weight.min' => ':attributeは:min以上で指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'amazonOrderId' => 'Amazon注文ID',
            'length' => 'パッケージ長さ',
            'width' => 'パッケージ幅',
            'height' => 'パッケージ高さ',
            'weight' => 'パッケージ重量',
        ];
    }
}
