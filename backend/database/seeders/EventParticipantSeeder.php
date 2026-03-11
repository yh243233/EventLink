<?php
// database/seeders/EventParticipantSeeder.php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::query()->pluck('id')->all();

        $events = Event::query()->get(['id', 'capacity', 'user_id']);

        foreach ($events as $event) {
            // 主催者が参加者に混ざらないよう除外（好みでOK）
            $candidates = array_values(array_filter($userIds, fn($uid) => $uid !== $event->user_id));

            // 参加者数は 0〜capacity の範囲
            $count = fake()->numberBetween(0, $event->capacity);

            // 参加者を重複なしで選ぶ
            shuffle($candidates);
            $selected = array_slice($candidates, 0, min($count, count($candidates)));

            foreach ($selected as $uid) {
                EventParticipant::create([
                    'id' => (string) Str::uuid(),
                    'event_id' => $event->id,
                    'user_id' => $uid,
                    'status' => 'joined',
                    'joined_at' => now()->subDays(fake()->numberBetween(0, 10)),
                ]);
            }
        }
    }
}