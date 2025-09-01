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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Link to user (nullable for guest checkout)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Customer details
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('county');
            $table->string('town');
            $table->string('street_address');

            // Payment
            $table->enum('payment_method', ['mpesa', 'cod', 'bank']);
            $table->string('mpesa_code')->nullable(); // only for mpesa
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');

            // Totals
            $table->decimal('total', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
