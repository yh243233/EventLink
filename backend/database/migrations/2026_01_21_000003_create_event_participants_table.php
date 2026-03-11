<?php
// database/migrations/2026_01_21_000003_create_event_participants_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_participants', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('event_id');
            $table->uuid('user_id');

            // 拡張用：参加/キャンセル/待機など
            $table->enum('status', ['joined', 'cancelled', 'waiting'])->default('joined');

            $table->dateTime('joined_at');

            // 今回は timestamps は不要（joined_at を持つので）
            // $table->timestamps();

            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // 同一イベントに同一ユーザーが重複参加しない
            $table->unique(['event_id', 'user_id']);

            $table->index(['event_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_participants');
    }
};