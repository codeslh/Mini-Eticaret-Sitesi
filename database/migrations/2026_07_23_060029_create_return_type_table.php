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
        Schema::create('return_type', function (Blueprint $table) {
            $table->id('type_id');
            $table->uuid('type_secret_id')->unique();
            $table->string('type_name',60);
        });

    DB::table('return_type')->insert([
        ['type_id' => 1, 'type_secret_id' => Str::random(16), 'type_name' => 'İade'],
        ['type_id' => 2, 'type_secret_id' => Str::random(16), 'type_name' => 'Değişim'],
    ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_return_type');
    }
};
