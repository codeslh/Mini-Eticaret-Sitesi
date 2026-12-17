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
        Schema::create('order_state', function (Blueprint $table) {
            $table->id('state_id');
            $table->string('state_name',50);
            $table->uuid('state_secret_id')->unique();
        });

        DB::table('order_state')->insert([
            ['state_id' => 1, 'state_secret_id' => Str::random(16), 'state_name' => 'Beklemede'],
            ['state_id' => 2, 'state_secret_id' => Str::random(16), 'state_name' => 'Onaylandı'],
            ['state_id' => 3, 'state_secret_id' => Str::random(16), 'state_name' => 'Kargoda'],
            ['state_id' => 4, 'state_secret_id' => Str::random(16), 'state_name' => 'Tamamlandı'],
            ['state_id' => 5, 'state_secret_id' => Str::random(16), 'state_name' => 'İptal'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_state');
    }
};
