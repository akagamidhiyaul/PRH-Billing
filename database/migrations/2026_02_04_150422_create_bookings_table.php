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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('cashier_name');
            $table->string('room_type');
            $table->string('room_number');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('nights');
            $table->integer('subtotal');
            $table->integer('discount_percent');
            $table->integer('discount_amount');
            $table->integer('tax'); // 21%
            $table->integer('total');
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
