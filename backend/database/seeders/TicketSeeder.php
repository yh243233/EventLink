<?php
// database/seeders/TicketSeeder.php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        // 有料イベント（price > 0）を対象にする
        $paidEvents = Event::query()
            ->where('price', '>', 0)
            ->get(['id', 'price']);

        foreach ($paidEvents as $event) {
            // そのイベントの参加者だけチケットを作る（joined のみ）
            $participants = EventParticipant::query()
                ->where('event_id', $event->id)
                ->where('status', 'joined')
                ->pluck('user_id')
                ->all();

            foreach ($participants as $userId) {
                // 参加者全員が購入した想定が嫌なら確率で絞ってもOK
                if (!fake()->boolean(85)) {
                    continue;
                }

                $status = fake()->randomElement(['paid', 'paid', 'paid', 'failed', 'refunded']); // paid多め
                $paidAt = $status === 'paid' ? now()->subDays(fake()->numberBetween(0, 7)) : null;

                Ticket::create([
                    'id' => (string) Str::uuid(),
                    'event_id' => $event->id,
                    'user_id' => $userId,
                    'amount' => $event->price,
                    'currency' => 'JPY',
                    'provider' => 'stripe',
                    'payment_intent_id' => 'pi_' . Str::random(24),
                    'status' => $status,
                    'paid_at' => $paidAt,
                ]);
            }

            // イベント側の支払い状態をざっくり更新（例：paidが1件でもあれば paid）
            $hasPaid = Ticket::query()
                ->where('event_id', $event->id)
                ->where('status', 'paid')
                ->exists();

            if ($hasPaid) {
                $event->update(['payment_status' => 'paid']);
            }
        }
    }
}