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
        Schema::create('return_state', function (Blueprint $table) {
            $table->id('state_id');
            $table->uuid('state_secret_id')->unique();
            $table->string('state_name',50);
        });

        DB::table('return_state')->insert([
            ['state_id'=> 1, 'state_secret_id' => Str::random(16),'state_name' => 'Onay Bekliyor'],
            ['state_id' => 2, 'state_secret_id' => Str::random(16),'state_name' => 'Onaylandı'],
            ['state_id' => 3, 'state_secret_id' => Str::random(16), 'state_name' => 'Reddedildi'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_return_state');
    }
};
