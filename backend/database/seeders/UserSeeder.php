<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 固定ユーザー（動作確認に便利）
        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Taro Organizer',
            'email' => 'taro@example.com',
            'password' => Hash::make('password'),
            'profile_image' => null,
            'bio' => '主催者サンプルユーザー',
            'social_provider' => null,
            'social_id' => null,
        ]);

        // ダミーユーザー（20人）
        for ($i = 0; $i < 20; $i++) {
            User::create([
                'id' => (string) Str::uuid(),
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'profile_image' => null,
                'bio' => fake()->sentence(),
                'social_provider' => null,
                'social_id' => null,
            ]);
        }
    }
}