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
        Schema::create('order_basket', function (Blueprint $table) {
            $table->id('basket_id');
            $table->uuid('basket_secret_id')->unique();
            $table->string('order_number',40);
            $table->string('basket_number',40);
            $table->string('user_id');
            $table->unsignedSmallInteger('prod_piece')->default(1);

            $table->string('product_name',255);
            $table->string('product_photo',255);
            $table->decimal('product_price', 10, 2);
            $table->decimal('product_total_price', 10, 2);
            $table->unsignedSmallInteger('product_sum')->default(1);
            $table->text('product_description');
            $table->string('product_category',100);
            $table->string('product_variation',100);
            $table->uuid('product_secret_id')->unique();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_basket');
    }
};
