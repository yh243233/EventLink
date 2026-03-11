<?php

namespace App\Http\Requests\SpApi\EasyShip;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateScheduledPackagesRequest extends FormRequest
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
            'packages' => ['required', 'array', 'min:1'],

            'packages.*.scheduledPackageId' => ['required', 'array'],
            'packages.*.packageTimeSlot' => ['required', 'array'],

            'packages.*.scheduledPackageId.amazonOrderId' => ['required', 'string'],
            'packages.*.scheduledPackageId.packageId' => ['required', 'string'],

            'packages.*.packageTimeSlot.slotId' => ['required', 'string'],
            'packages.*.packageTimeSlot.startTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'packages.*.packageTimeSlot.endTime' => ['required', 'date_format:Y-m-d\TH:i:sP'],

            'packages.*.packageTimeSlot.handoverMethod' => ['nullable', 'in:PICKUP,DROPOFF'],
        ];
    }

    /**
     * カスタムエラーメッセージを定義
     */
    public function messages(): array
    {
        return [
            'packages.required' => ':attribute は必須です。',
            'packages.array' => ':attribute は配列でなければなりません。',
            'packages.min' => ':attribute は最低でも :min 件以上必要です。',

            'packages.*.scheduledPackageId.required' => '各注文の :attribute は必須です。',
            'packages.*.scheduledPackageId.array' => '各注文の :attribute は配列でなければなりません。',

            'packages.*.scheduledPackageId.amazonOrderId.required' => ':attribute は必須です。',
            'packages.*.scheduledPackageId.amazonOrderId.string' => ':attribute は文字列でなければなりません。',

            'packages.*.scheduledPackageId.packageId.required' => ':attribute は必須です。',
            'packages.*.scheduledPackageId.packageId.string' => ':attribute は文字列でなければなりません。',

            'packages.*.packageTimeSlot.required' => '各注文の :attribute は必須です。',
            'packages.*.packageTimeSlot.array' => '各注文の :attribute は配列でなければなりません。',

            'packages.*.packageTimeSlot.slotId.required' => ':attribute は必須です。',
            'packages.*.packageTimeSlot.slotId.string' => ':attribute は文字列でなければなりません。',

            'packages.*.packageTimeSlot.startTime.required' => ':attribute は必須です。',
            'packages.*.packageTimeSlot.startTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',

            'packages.*.packageTimeSlot.endTime.required' => ':attribute は必須です。',
            'packages.*.packageTimeSlot.endTime.date_format' => ':attribute は :date_format フォーマットで指定してください。',

            'packages.*.packageTimeSlot.handoverMethod.in' => ':attribute は :values のいずれかで指定してください。',

            'labelFormat.string' => ':attribute は文字列でなければなりません。',
            'labelFormat.in' => ':attribute は :values のいずれかで指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'packages' => 'パッケージ情報一覧',
            'packages.*.scheduledPackageId' => 'スケジュール済みパッケージ識別子',
            'packages.*.scheduledPackageId.amazonOrderId' => 'Amazon注文ID',
            'packages.*.scheduledPackageId.packageId' => 'パッケージID',

            'packages.*.packageTimeSlot' => 'パッケージタイムスロット情報',
            'packages.*.packageTimeSlot.slotId' => 'タイムスロットID',
            'packages.*.packageTimeSlot.startTime' => '開始日時',
            'packages.*.packageTimeSlot.endTime' => '終了日時',
            'packages.*.packageTimeSlot.handoverMethod' => '引き渡し方法',

            'labelFormat' => 'ラベル形式',
        ];
    }
}
