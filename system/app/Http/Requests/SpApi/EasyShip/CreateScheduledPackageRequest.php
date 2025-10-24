<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateScheduledPackageRequest extends FormRequest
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

            'packageDetails' => ['required', 'array'],
            'packageDetails.packageItems' => ['required', 'array', 'min:1'],
            'packageDetails.packageItems.*.orderItemId' => ['required', 'string'],
            'packageDetails.packageItems.*.serialNumbers' => ['nullable', 'array'],
            'packageDetails.packageItems.*.serialNumbers.*' => ['string'],

            'packageDetails.packageTimeSlot' => ['required', 'array'],
            'packageDetails.packageTimeSlot.slotId' => ['required', 'string'],
            'packageDetails.packageTimeSlot.startTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'packageDetails.packageTimeSlot.endTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'packageDetails.packageTimeSlot.handoverMethod' => ['required', 'in:PICKUP,DROPOFF'],
        ];
    }

    /**
     * カスタムエラーメッセージを定義
     */
    public function messages(): array
    {
        return [
            'amazonOrderId.required' => ':attribute は必須です。',
            'amazonOrderId.string' => ':attributeは文字列で指定してください。',

            'packageDetails.required' => ':attribute は必須です。',
            'packageDetails.array' => ':attribute の形式が不正です。',

            'packageDetails.packageItems.required' => ':attribute は少なくとも:min件のパッケージアイテムを指定してください。',
            'packageDetails.packageItems.array' => ':attribute は配列で指定してください。',
            'packageDetails.packageItems.min' => ':attribute は:min件以上必要です。',
            'packageDetails.packageItems.*.orderItemId.required' => ':attribute は必須です。',
            'packageDetails.packageItems.*.orderItemId.string' => ':attribute は文字列で指定してください。',
            'packageDetails.packageItems.*.serialNumbers.array' => ':attribute は配列で指定してください。',
            'packageDetails.packageItems.*.serialNumbers.*.string' => ':attribute は文字列で指定してください。',

            'packageDetails.packageTimeSlot.required' => ':attribute は必須です。',
            'packageDetails.packageTimeSlot.array' => ':attribute の形式が不正です。',
            'packageDetails.packageTimeSlot.slotId.required' => ':attribute は必須です。',
            'packageDetails.packageTimeSlot.startTime.required' => ':attribute は必須です。',
            'packageDetails.packageTimeSlot.startTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',
            'packageDetails.packageTimeSlot.endTime.required' => ':attribute は必須です。',
            'packageDetails.packageTimeSlot.endTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',
            'packageDetails.packageTimeSlot.handoverMethod.required' => ':attribute は必須です。',
            'packageDetails.packageTimeSlot.handoverMethod.in' => ':attribute は PICKUP または DROPOFF で指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'amazonOrderId' => 'Amazon注文ID',
            'packageDetails' => 'パッケージ詳細',
            'packageDetails.packageItems' => 'パッケージアイテム一覧',
            'packageDetails.packageItems.*.orderItemId' => '注文商品ID',
            'packageDetails.packageItems.*.serialNumbers' => 'シリアル番号一覧',
            'packageDetails.packageItems.*.serialNumbers.*' => 'シリアル番号',

            'packageDetails.packageTimeSlot' => '時間枠情報',
            'packageDetails.packageTimeSlot.slotId' => 'スロットID',
            'packageDetails.packageTimeSlot.startTime' => '開始時刻',
            'packageDetails.packageTimeSlot.endTime' => '終了時刻',
            'packageDetails.packageTimeSlot.handoverMethod' => '引き渡し方法',
        ];
    }
}
