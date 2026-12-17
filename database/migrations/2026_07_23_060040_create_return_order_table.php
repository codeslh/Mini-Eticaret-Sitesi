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
       Schema::create('return_order', function (Blueprint $table) {

            $table->id('return_id');

            $table->uuid('return_secret_id')->unique();

            $table->string('return_number',40);

            $table->string('type_id');

            $table->string('basket_id');

            $table->string('state_id');

            $table->text('return_description');

            $table->string('user_id');

            $table->timestamps();

        }); 
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_return_order');
    }
};
