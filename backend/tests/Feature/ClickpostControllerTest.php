<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ClickpostControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function testGenerateCsvDownloadUrl(): void
    {
        // リクエスト用のデータ
        $deliveries = [
            [
                'postalCode' => '123-4567', // 有効な郵便番号
                'name' => '山田 太郎', // 氏名
                'address01' => '大阪府', //住所01（都道府県）
                'address02' => '吹田市長野東16-20', // 住所02
                'address03' => '〇〇ハイツ長野東101 長野東101', // 住所03
                'address04' => '', // 住所04
                'content' => 'お菓子', // 内容品
            ],
            [
                'postalCode' => '123-4567', // 有効な郵便番号
                'name' => '安田 太郎', // 氏名
                'address01' => '大阪府', //住所01（都道府県）
                'address02' => '吹田市長野東16-20', // 住所02
                'address03' => '〇〇ハイツ長野東102', // 住所03
                'address04' => '', // 住所04
                'content' => 'お菓子', // 内容品
            ],
            [
                'postalCode' => '123-4567', // 有効な郵便番号
                'name' => '森本 太郎', // 氏名
                'address01' => '大阪府', //住所01（都道府県）
                'address02' => '吹田市長野東16-20', // 住所02
                'address03' => '〇〇ハイツ長野東103', // 住所03
                'address04' => '', // 住所04
                'content' => 'お菓子', // 内容品
            ],
            [
                'postalCode' => '123-4567', // 有効な郵便番号
                'name' => '田中 太郎', // 氏名
                'address01' => '大阪府', //住所01（都道府県）
                'address02' => '吹田市長野東16-20', // 住所02
                'address03' => '〇〇ハイツ長野東104', // 住所03
                'address04' => '', // 住所04
                'content' => 'お菓子', // 内容品
            ],
            [
                'postalCode' => '123-4567', // 有効な郵便番号
                'name' => '岡村 太郎', // 氏名
                'address01' => '大阪府', //住所01（都道府県）
                'address02' => '吹田市長野東16-20', // 住所02
                'address03' => '〇〇ハイツ長野東105', // 住所03
                'address04' => '', // 住所04
                'content' => '', // 内容品
            ],
        ];

        // 実際に POST リクエストを投げる
        $response = $this->postJson('/api/clickpost/csv', $deliveries);
        $content = $response->getContent();

        if (json_validate($content)) {
            dd(json_decode($content));
        } else {
            dd($content);
        }
    }
}
