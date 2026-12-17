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
        Schema::create('page_auth', function (Blueprint $table) {
            $table->id('page_id');
            $table->string('auth_id')->default(1);
            $table->uuid('page_secret_id')->unique();
            $table->string('route_id');
            $table->string('page_name',60)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
