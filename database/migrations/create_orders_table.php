<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('customer_name', 100);
            $table->string('email', 150);
            $table->text('address');

            $table->string('province_code', 20);
            $table->string('province_name', 100);

            $table->string('city_code', 20);
            $table->string('city_name', 100);

            $table->unsignedInteger('quantity');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};