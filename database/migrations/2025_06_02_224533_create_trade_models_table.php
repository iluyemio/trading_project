<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trade_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('trade_id')->unique();
            $table->decimal('amount', 10, 2);
            $table->string('trade_stake'); // Stop Loss, Take Profit
            $table->decimal('trade_value', 10, 4);
            $table->string('trade_pair');
            $table->string('trade_interval');
            $table->string('profit')->nullable();
            $table->enum('trade_type', ['Buy', 'Sell']);
            $table->string('trade_leverage');
            $table->enum('status', ['pending', 'completed', 'cancelled', 'expired'])->default('pending');
            $table->timestamp('entry_time')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'created_at']);
            $table->index('trade_id');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_models');
    }
};
