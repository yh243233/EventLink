<?php
// database/seeders/EventSeeder.php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->pluck('id')->all();

        $categories = ['tech', 'art', 'business', 'music', 'sports'];

        for ($i = 0; $i < 30; $i++) {
            $isPaid = fake()->boolean(35); // 35%を有料に
            $price = $isPaid ? fake()->randomFloat(2, 500, 8000) : 0;

            Event::create([
                'id' => (string) Str::uuid(),
                'user_id' => fake()->randomElement($users),
                'title' => fake()->sentence(3),
                'description' => fake()->paragraph(),
                'date_time' => fake()->dateTimeBetween('+1 days', '+2 months'),
                'location' => fake()->address(),
                'location_lat' => fake()->latitude(),
                'location_lng' => fake()->longitude(),
                'capacity' => fake()->numberBetween(10, 80),
                'status' => 'open',
                'category' => fake()->randomElement($categories),
                'price' => $price,
                'payment_status' => $isPaid ? 'pending' : 'paid', // 無料は paid 扱いにしておくと楽
            ]);
        }
    }
}