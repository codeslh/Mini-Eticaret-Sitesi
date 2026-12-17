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
            $table->id('order_id');
            $table->uuid('order_secret_id')->unique();
            $table->string('order_name',70);
            $table->string('order_gsm',20);
            $table->string('order_number',40)->unique();
            $table->text('order_address');
            $table->string('bill_name',100);
            $table->text('bill_address');
            $table->string('state_id');
            $table->string('order_mail',100);
            $table->string('user_id');
            $table->string('order_sepet_id');
            $table->string('address_checkbox');
            $table->decimal('order_total_price',10,2);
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
