<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EasyShipControllerTest extends TestCase
{
    /**
     * 複数注文の一括スケジュール登録
     */
    public function testCreateScheduledPackageBulk(): void
    {
        $response = $this->postJson('/api/easy-ship/schedule/bulk', [
            'orders' => [
                [
                    'amazonOrderId' => '503-7389624-1043017',
                    'packageItems' => [
                        [
                            'orderItemId' => 'A1B2C3D4E5',
                            'serialNumbers' => ['SN1234567890'],
                        ],
                    ],
                    'packageTimeSlot' => [
                        'slotId' => 'slot-1234',
                        'startTime' => '2025-06-09T16:00:00+09:00',
                        'endTime' => '2025-06-09T20:30:00+09:00',
                        'handoverMethod' => 'PICKUP',
                    ],
                ],
                [
                    'amazonOrderId' => '999-1111222-3333444',
                    'packageItems' => [
                        [
                            'orderItemId' => 'X1Y2Z3',
                            'serialNumbers' => ['SN0000111122'],
                        ],
                    ],
                    'packageTimeSlot' => [
                        'slotId' => 'slot-5678',
                        'startTime' => '2025-06-09T16:00:00+09:00',
                        'endTime' => '2025-06-09T20:30:00+09:00',
                        'handoverMethod' => 'DROPOFF',
                    ],
                ]
            ],
            'labelFormat' => 'PDF',
        ]);
        dd($response->getContent());
    }

    /**
     * パッケージを引き渡すためのタイムスロットを更新
     */
    public function testUpdateScheduledPackages(): void
    {
        $response = $this->postJson('/api/easy-ship/schedule/update', [
            'packages' => [
                [
                    'scheduledPackageId' => [
                        'amazonOrderId' => '503-7389624-1043017',
                        'packageId' => '36cba94d-1e95-621d-d585-4102c72c78c8',
                    ],
                    'packageTimeSlot' => [
                        'slotId' => 'slot-5678',
                        'startTime' => '2025-06-09T16:00:00+09:00',
                        'endTime' => '2025-06-09T20:30:00+09:00',
                        'handoverMethod' => 'PICKUP',
                    ],
                ],
            ],
        ]);
        dd($response->getContent());
    }

    /**
     * イージーシップ注文をスケジュールし、スケジュールされたパッケージ情報を返す
     */
    public function testCreateScheduledPackage(): void
    {
        $response = $this->postJson('/api/easy-ship/package/create', [
            'amazonOrderId' => '503-7389624-1043017',
            'packageDetails' => [
                'packageItems' => [
                    [
                        'orderItemId' => 'A1B2C3D4E5',
                        'serialNumbers' => ['SN1234567890'],
                    ],
                ],
                'packageTimeSlot' => [
                    'slotId' => 'slot-1234',
                    'startTime' => '2025-06-09T16:00:00+09:00',
                    'endTime' => '2025-06-09T20:30:00+09:00',
                    'handoverMethod' => 'PICKUP',
                ],
            ],
        ]);
        dd($response->getContent());
    }
}
