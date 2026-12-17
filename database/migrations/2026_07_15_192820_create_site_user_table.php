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
        Schema::create('site_user', function (Blueprint $table) {
            $table->id('user_id');
            $table->uuid('user_secret_id')->nullable();
            $table->string('user_phone',20)->nullable();
            $table->string('user_name' , 70);
            $table->string('user_mail', 100)->unique();
            $table->string('password' ,255)->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_user');
    }
};
