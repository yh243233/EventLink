<?php
// database/migrations/2026_01_21_000004_create_tickets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('event_id');
            $table->uuid('user_id');

            $table->decimal('amount', 8, 2);
            $table->string('currency', 3)->default('JPY');

            $table->string('provider')->default('stripe'); // stripe / paypal 等
            $table->string('payment_intent_id')->nullable(); // stripe payment_intent など

            $table->enum('status', ['pending', 'paid', 'refunded', 'failed'])->default('pending');
            $table->dateTime('paid_at')->nullable();

            $table->timestamps();

            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->index(['event_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['provider', 'payment_intent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};