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
        Schema::create('variation_type', function (Blueprint $table) {
            $table->id('variation_type_id');
            $table->uuid('variation_type_secret_id')->unique();
            $table->string('variation_type_name',50);
        });

        DB::table('variation_type')->insert([
            [
                'variation_type_id' => 1,
                'variation_type_secret_id' => Str::random(16),
                'variation_type_name' => 'Harf Bazlı Standart Bedenler',
                
            ],
            [
                'variation_type_id' => 2,
                'variation_type_secret_id' => Str::random(16),
                'variation_type_name' => 'Sayısal ve Ölçü Bazlı Bedenler',
                
            ],
            [
                'variation_type_id' => 3,
                'variation_type_secret_id' => Str::random(16),
                'variation_type_name' => 'Bölgesel ve Ülke Bazlı Beden Sistemleri',
                
            ],
            [
                'variation_type_id' => 4,
                'variation_type_secret_id' => Str::random(16),
                'variation_type_name' => 'Vücut Yapısı ve Özel Tip Bedenleri',
                
            ],
            [
                'variation_type_id' => 5,
                'variation_type_secret_id' => Str::random(16),
                'variation_type_name' => 'Ayakkabı Beden Sistemleri',
                
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variation_type');
    }
};
