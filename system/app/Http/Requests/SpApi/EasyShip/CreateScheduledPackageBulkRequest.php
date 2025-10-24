<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateScheduledPackageBulkRequest extends FormRequest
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
            'orders' => ['required', 'array', 'min:1'],
            'orders.*.amazonOrderId' => ['required', 'string'],
            'orders.*.packageItems' => ['required', 'array', 'min:1'],
            'orders.*.packageItems.*.orderItemId' => ['required', 'string'],
            'orders.*.packageItems.*.serialNumbers' => ['nullable', 'array'],
            'orders.*.packageItems.*.serialNumbers.*' => ['string'],

            'orders.*.packageTimeSlot' => ['required', 'array'],
            'orders.*.packageTimeSlot.slotId' => ['required', 'string'],
            'orders.*.packageTimeSlot.startTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'orders.*.packageTimeSlot.endTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'orders.*.packageTimeSlot.handoverMethod' => ['required', 'in:PICKUP,DROPOFF'],

            'labelFormat' => ['required', 'string', 'in:PDF,ZPL'],
        ];
    }

    /**
     * カスタムエラーメッセージを定義
     */
    public function messages(): array
    {
        return [
            'orders.required' => ':attribute 配列を指定してください。',
            'orders.array' => ':attribute は配列である必要があります。',
            'orders.min' => ':attribute は最低:min件以上の注文情報を指定してください。',

            'orders.*.amazonOrderId.required' => ':attribute は必須です。',

            'orders.*.packageItems.required' => ':attribute 配列を指定してください。',
            'orders.*.packageItems.min' => ':attribute は最低:min件以上必要です。',

            'orders.*.packageItems.*.orderItemId.required' => ':attribute は必須です。',

            'orders.*.packageTimeSlot.required' => ':attribute 配列を指定してください。',
            'orders.*.packageTimeSlot.slotId.required' => ':attribute は必須です。',
            'orders.*.packageTimeSlot.startTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',
            'orders.*.packageTimeSlot.endTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',
            'orders.*.packageTimeSlot.handoverMethod.in' => ':attribute は PICKUP または DROPOFF のいずれかで指定してください。',

            'labelFormat.required' => ':attribute は必須です。',
            'labelFormat.in' => ':attribute は PDF または ZPL のいずれかで指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'orders' => '注文リスト',
            'orders.*.amazonOrderId' => 'Amazon 注文ID',
            'orders.*.packageItems' => 'パッケージアイテム一覧',
            'orders.*.packageItems.*.orderItemId' => '注文商品ID',
            'orders.*.packageItems.*.serialNumbers' => 'シリアル番号一覧',
            'orders.*.packageTimeSlot' => 'パッケージ時間枠',
            'orders.*.packageTimeSlot.slotId' => 'スロットID',
            'orders.*.packageTimeSlot.startTime' => 'スロット開始時刻',
            'orders.*.packageTimeSlot.endTime' => 'スロット終了時刻',
            'orders.*.packageTimeSlot.handoverMethod' => '引き渡し方法',
            'labelFormat' => 'ラベル形式',
        ];
    }
}
