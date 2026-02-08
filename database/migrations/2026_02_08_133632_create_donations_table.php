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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            // Relasi ke program sedekah
            $table->foreignId('program_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Data donatur
            $table->string('donor_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('message')->nullable();

            // Nominal donasi
            $table->bigInteger('amount');

            // Payment Gateway
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('snap_token')->nullable(); // untuk Midtrans Snap

            // Status transaksi
            $table->enum('status', ['pending', 'success', 'failed', 'expired'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
