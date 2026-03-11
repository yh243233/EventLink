<?php
// database/migrations/2026_01_21_000001_create_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');
            $table->string('email')->unique();

            // SNSログイン専用ユーザーを許容するなら nullable にする
            $table->string('password')->nullable();

            $table->string('profile_image')->nullable();
            $table->text('bio')->nullable();

            // 仕様書で users に持たせる想定の拡張項目
            $table->string('social_provider')->nullable(); // e.g. google
            $table->string('social_id')->nullable();

            $table->timestamps();

            $table->index(['social_provider', 'social_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};