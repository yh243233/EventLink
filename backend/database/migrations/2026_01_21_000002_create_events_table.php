<?php
// database/migrations/2026_01_21_000002_create_events_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // 主催者
            $table->uuid('user_id');

            $table->string('title');
            $table->text('description')->nullable();

            // 仕様書の date_time 相当
            $table->dateTime('date_time');

            // 住所文字列 + Map連携で lat/lng
            $table->string('location');
            $table->decimal('location_lat', 10, 7)->nullable();
            $table->decimal('location_lng', 10, 7)->nullable();

            $table->unsignedInteger('capacity');
            $table->enum('status', ['open', 'closed'])->default('open');

            $table->string('category');

            // 有料イベント
            $table->decimal('price', 8, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'refunded', 'failed'])->default('pending');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->index(['date_time']);
            $table->index(['status']);
            $table->index(['category']);
            $table->index(['location_lat', 'location_lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};