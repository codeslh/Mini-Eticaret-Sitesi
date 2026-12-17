<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id('category_id');
            $table->uuid('category_secret_id')->unique();
            $table->string('category_name', 100)->unique();
        });

        DB::table('categories')->insert([
            ['category_id' => 1, 'category_secret_id' => Str::random(16), 'category_name' => 'Ceket'],
            ['category_id' => 2, 'category_secret_id' => Str::random(16), 'category_name' => 'Pantolon'],
            ['category_id' => 3, 'category_secret_id' => Str::random(16), 'category_name' => 'Ayakkabı'],
            ['category_id' => 4, 'category_secret_id' => Str::random(16), 'category_name' => 'T-Shirt'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
