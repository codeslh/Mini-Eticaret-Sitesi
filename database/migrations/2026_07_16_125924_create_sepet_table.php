<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sepet', function (Blueprint $table) {
            $table->id('sepet_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('quest_id')->nullable();
            $table->string('product_id',20);
            $table->string('variation_id',20);
            $table->uuid('sepet_secret_id');
            $table->unsignedSmallInteger('sepet_sum')->default(1);
            $table->decimal('product_total_price', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sepet');
    }
};