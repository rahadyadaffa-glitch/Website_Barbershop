<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('group_id')->nullable()->index();
            $table->tinyInteger('service_order')->nullable();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->foreignId('barber_id')->constrained('users');
            $table->foreignId('service_id')->constrained('services');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedBigInteger('total_price');
            $table->enum('status', ['booked','processing','paid','cancelled'])->default('booked');
            $table->string('order_id')->unique()->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['barber_id', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
