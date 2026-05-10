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

            $table->string('order_number')->unique();

            $table->string('idempotency_key')->unique();

            $table->string('status')->default('CREATED');

            $table->decimal('subtotal', 15, 2)->default(0);

            $table->decimal('shipping_cost', 15, 2)->default(0);

            $table->decimal('grand_total', 15, 2)->default(0);

            $table->string('customer_name');

            $table->string('customer_email');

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
