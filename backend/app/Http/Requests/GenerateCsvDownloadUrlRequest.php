<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class GenerateCsvDownloadUrlRequest extends FormRequest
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
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * フォームリクエストに渡ってきた “ルートの配列” を
     * deliveries キーにラップしてバリデーションさせるためのメソッド
     *
     * @return array
     */
    public function validationData(): array
    {
        return [
            'deliveries' => $this->all(),
        ];
    }

    /**
     * attribute 名を取得するヘルパー（attributes() のキーと対応していれば日本語化されます）
     */
    protected function getAttributeName(string $attribute): string
    {
        // 数字部分（.0. や .1. など）をワイルドカードに置き換える
        $generic = preg_replace('/\.\d+\./', '.*.', $attribute);

        // attributes() の定義と突き合わせてあれば日本語名を返す
        if (isset($this->attributes()[$generic])) {
            return $this->attributes()[$generic];
        }

        // マッチしなければそのまま返す
        return $attribute;
    }

    /**
     * バリデーションルール：指定された半角最大文字幅を超えていないかチェックします。
     *
     * mb_strwidth() を使って文字列の幅を計算し、
     * 「全角＝2、半角＝1」でカウントした合計が $maxHalfWidth を超える場合はエラーとします。
     *
     * @param string   $attribute     フィールド名（バリデーションエラー時に表示されるキー）
     * @param mixed    $value         チェック対象の文字列
     * @param callable $fail          バリデーション失敗時に呼び出すコールバック（メッセージを引数にとる）
     * @param int      $maxHalfWidth  「半角何文字まで許容するか」を示す値（全角はこの半分の文字数として計算されます）
     *
     * @return void
     */
    public function maxHalfWidthRule($attribute, $value, $fail, $maxHalfWidth): void
    {
        // mb_strwidth() は「全角＝2、半角＝1」として文字の幅を返す
        $stringWidth = mb_strwidth($value, 'UTF-8');

        // 全角として換算したときの最大文字数（小数は切り捨て）
        $maxFullWidth = (int) floor($maxHalfWidth / 2);

        // 幅が許容値を超える場合はバリデーションエラーを返す
        if ($stringWidth > $maxHalfWidth) {
            $fail($this->getAttributeName($attribute) . " は全角{$maxFullWidth}文字・半角{$maxHalfWidth}文字以内で入力してください。");
        }
    }

    /**
     * このリクエストに適用されるバリデーションルールを取得します
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'deliveries' => ['required', 'array', 'max:40'],
            'deliveries.*.postalCode' => ['required', 'string', 'regex:/^\d{3}-?\d{4}$/'],
            'deliveries.*.name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 40);
                },
            ],
            'deliveries.*.address01' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 40);
                },
            ],
            'deliveries.*.address02' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 40);
                },
            ],
            'deliveries.*.address03' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 40);
                },
            ],
            'deliveries.*.address04' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 40);
                },
            ],
            'deliveries.*.content' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $this->maxHalfWidthRule($attribute, $value, $fail, 30);
                },
            ],
        ];
    }

    /**
     * カスタムエラーメッセージを定義
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'deliveries.required' => '発送先リストは必須です。',
            'deliveries.array' => '発送先リストは配列形式で送信してください。',
            'deliveries.max' => '一度に指定できる発送先は :max 件以下です。',

            'deliveries.*.postalCode.required' => ':attribute は必須です。',
            'deliveries.*.postalCode.string' => ':attribute は文字列で指定してください。',
            'deliveries.*.postalCode.regex' => ':attribute は「123-4567」または「1234567」の形式で指定してください。',

            'deliveries.*.name.required' => ':attribute は必須です。',
            'deliveries.*.name.string' => ':attribute は文字列で指定してください。',

            'deliveries.*.address01.required' => ':attribute は必須です。',
            'deliveries.*.address01.string' => ':attribute は文字列で指定してください。',

            'deliveries.*.address02.required' => ':attribute は必須です。',
            'deliveries.*.address02.string' => ':attribute は文字列で指定してください。',

            'deliveries.*.address03.string' => ':attribute は文字列で指定してください。',

            'deliveries.*.address04.string' => ':attribute は文字列で指定してください。',

            'deliveries.*.content.required' => ':attribute は必須です。',
            'deliveries.*.content.string' => ':attribute は文字列で指定してください。',
        ];
    }

    /**
     * フィールドの表示名を定義（バリデーションエラーで :attribute を置換）
     */
    public function attributes(): array
    {
        return [
            'deliveries' => '発送先リスト',
            'deliveries.*.postalCode' => 'お届け先郵便番号',
            'deliveries.*.name' => 'お届け先氏名',
            'deliveries.*.address01' => 'お届け先住所1',
            'deliveries.*.address02' => 'お届け先住所2',
            'deliveries.*.address03' => 'お届け先住所3',
            'deliveries.*.address04' => 'お届け先住所4',
            'deliveries.*.content' => '内容品',
        ];
    }
}
