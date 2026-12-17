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
        Schema::create('variation', function (Blueprint $table) {
            $table->id('variation_id');
            $table->string('product_id')->nullable();
            $table->uuid('variation_secret_id');
            $table->string('variation_value',100);
            $table->string('variation_type_id');
        });

        DB::table('variation')->insert([
            ['variation_id' => 1, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'XXS', 'variation_type_id' => 1],
            ['variation_id' => 2, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'XS', 'variation_type_id' => 1],
            ['variation_id' => 3, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'S', 'variation_type_id' => 1],
            ['variation_id' => 4, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'M', 'variation_type_id' => 1],
            ['variation_id' => 5, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L', 'variation_type_id' => 1],
            ['variation_id' => 6, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'XL', 'variation_type_id' => 1],
            ['variation_id' => 7, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '2XL', 'variation_type_id' => 1],
            ['variation_id' => 8, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '3XL', 'variation_type_id' => 1],
            ['variation_id' => 9, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '4XL', 'variation_type_id' => 1],
            ['variation_id' => 10, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '5XL+', 'variation_type_id' => 1],
            ['variation_id' => 11, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '44', 'variation_type_id' => 2],
            ['variation_id' => 12, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '46', 'variation_type_id' => 2],
            ['variation_id' => 13, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '48', 'variation_type_id' => 2],
            ['variation_id' => 14, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '50', 'variation_type_id' => 2],
            ['variation_id' => 15, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '52', 'variation_type_id' => 2],
            ['variation_id' => 16, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '54', 'variation_type_id' => 2],
            ['variation_id' => 17, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '56', 'variation_type_id' => 2],
            ['variation_id' => 18, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '58', 'variation_type_id' => 2],
            ['variation_id' => 19, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '60', 'variation_type_id' => 2],
            ['variation_id' => 20, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Drop 4', 'variation_type_id' => 2],
            ['variation_id' => 21, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Drop 6', 'variation_type_id' => 2],
            ['variation_id' => 22, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Drop 7', 'variation_type_id' => 2],
            ['variation_id' => 23, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Drop 8', 'variation_type_id' => 2],
            ['variation_id' => 24, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W24', 'variation_type_id' => 2],
            ['variation_id' => 25, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W25', 'variation_type_id' => 2],
            ['variation_id' => 26, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W26', 'variation_type_id' => 2],
            ['variation_id' => 27, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W27', 'variation_type_id' => 2],
            ['variation_id' => 28, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W28', 'variation_type_id' => 2],
            ['variation_id' => 29, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W29', 'variation_type_id' => 2],
            ['variation_id' => 30, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W30', 'variation_type_id' => 2],
            ['variation_id' => 31, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W31', 'variation_type_id' => 2],
            ['variation_id' => 32, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W32', 'variation_type_id' => 2],
            ['variation_id' => 33, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W33', 'variation_type_id' => 2],
            ['variation_id' => 34, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W34', 'variation_type_id' => 2],
            ['variation_id' => 35, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W36', 'variation_type_id' => 2],
            ['variation_id' => 36, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W38', 'variation_type_id' => 2],
            ['variation_id' => 37, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W40', 'variation_type_id' => 2],
            ['variation_id' => 38, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W42', 'variation_type_id' => 2],
            ['variation_id' => 39, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'W44', 'variation_type_id' => 2],
            ['variation_id' => 40, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L28', 'variation_type_id' => 2],
            ['variation_id' => 41, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L30', 'variation_type_id' => 2],
            ['variation_id' => 42, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L32', 'variation_type_id' => 2],
            ['variation_id' => 43, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L34', 'variation_type_id' => 2],
            ['variation_id' => 44, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'L36', 'variation_type_id' => 2],
            ['variation_id' => 45, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 32', 'variation_type_id' => 3],
            ['variation_id' => 46, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 34', 'variation_type_id' => 3],
            ['variation_id' => 47, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 36', 'variation_type_id' => 3],
            ['variation_id' => 48, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 38', 'variation_type_id' => 3],
            ['variation_id' => 49, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 40', 'variation_type_id' => 3],
            ['variation_id' => 50, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 42', 'variation_type_id' => 3],
            ['variation_id' => 51, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 44', 'variation_type_id' => 3],
            ['variation_id' => 52, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 46', 'variation_type_id' => 3],
            ['variation_id' => 53, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 48', 'variation_type_id' => 3],
            ['variation_id' => 54, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 50', 'variation_type_id' => 3],
            ['variation_id' => 55, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 52', 'variation_type_id' => 3],
            ['variation_id' => 56, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 0', 'variation_type_id' => 3],
            ['variation_id' => 57, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 2', 'variation_type_id' => 3],
            ['variation_id' => 58, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 4', 'variation_type_id' => 3],
            ['variation_id' => 59, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 6', 'variation_type_id' => 3],
            ['variation_id' => 60, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 8', 'variation_type_id' => 3],
            ['variation_id' => 61, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 10', 'variation_type_id' => 3],
            ['variation_id' => 62, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 12', 'variation_type_id' => 3],
            ['variation_id' => 63, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 14', 'variation_type_id' => 3],
            ['variation_id' => 64, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 16', 'variation_type_id' => 3],
            ['variation_id' => 65, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 4', 'variation_type_id' => 3],
            ['variation_id' => 66, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 6', 'variation_type_id' => 3],
            ['variation_id' => 67, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 8', 'variation_type_id' => 3],
            ['variation_id' => 68, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 10', 'variation_type_id' => 3],
            ['variation_id' => 69, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 12', 'variation_type_id' => 3],
            ['variation_id' => 70, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 14', 'variation_type_id' => 3],
            ['variation_id' => 71, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 16', 'variation_type_id' => 3],
            ['variation_id' => 72, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'UK 18', 'variation_type_id' => 3],
            ['variation_id' => 73, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 38', 'variation_type_id' => 3],
            ['variation_id' => 74, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 40', 'variation_type_id' => 3],
            ['variation_id' => 75, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 42', 'variation_type_id' => 3],
            ['variation_id' => 76, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 44', 'variation_type_id' => 3],
            ['variation_id' => 77, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 46', 'variation_type_id' => 3],
            ['variation_id' => 78, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 48', 'variation_type_id' => 3],
            ['variation_id' => 79, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'IT 50', 'variation_type_id' => 3],
            ['variation_id' => 80, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Petite (Kısa Boy)', 'variation_type_id' => 4],
            ['variation_id' => 81, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Tall (Uzun Boy)', 'variation_type_id' => 4],
            ['variation_id' => 82, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Plus Size (Büyük Beden)', 'variation_type_id' => 4],
            ['variation_id' => 83, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'Maternity (Hamile)', 'variation_type_id' => 4],
            ['variation_id' => 84, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '1X', 'variation_type_id' => 4],
            ['variation_id' => 85, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '2X', 'variation_type_id' => 4],
            ['variation_id' => 86, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '3X', 'variation_type_id' => 4],
            ['variation_id' => 87, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '4X', 'variation_type_id' => 4],
            ['variation_id' => 88, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 36', 'variation_type_id' => 5],
            ['variation_id' => 89, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 37', 'variation_type_id' => 5],
            ['variation_id' => 90, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 38', 'variation_type_id' => 5],
            ['variation_id' => 91, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 39', 'variation_type_id' => 5],
            ['variation_id' => 92, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 40', 'variation_type_id' => 5],
            ['variation_id' => 93, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 41', 'variation_type_id' => 5],
            ['variation_id' => 94, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 42', 'variation_type_id' => 5],
            ['variation_id' => 95, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 43', 'variation_type_id' => 5],
            ['variation_id' => 96, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 44', 'variation_type_id' => 5],
            ['variation_id' => 97, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 45', 'variation_type_id' => 5],
            ['variation_id' => 98, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 46', 'variation_type_id' => 5],
            ['variation_id' => 99, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 47', 'variation_type_id' => 5],
            ['variation_id' => 100, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'EU 48', 'variation_type_id' => 5],
            ['variation_id' => 101, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 5', 'variation_type_id' => 5],
            ['variation_id' => 102, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 6', 'variation_type_id' => 5],
            ['variation_id' => 103, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 7', 'variation_type_id' => 5],
            ['variation_id' => 104, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 8', 'variation_type_id' => 5],
            ['variation_id' => 105, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 9', 'variation_type_id' => 5],
            ['variation_id' => 106, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 10', 'variation_type_id' => 5],
            ['variation_id' => 107, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 11', 'variation_type_id' => 5],
            ['variation_id' => 108, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 12', 'variation_type_id' => 5],
            ['variation_id' => 109, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => 'US 13', 'variation_type_id' => 5],
            ['variation_id' => 110, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '23 cm', 'variation_type_id' => 5],
            ['variation_id' => 111, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '24 cm', 'variation_type_id' => 5],
            ['variation_id' => 112, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '25 cm', 'variation_type_id' => 5],
            ['variation_id' => 113, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '26 cm', 'variation_type_id' => 5],
            ['variation_id' => 114, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '27 cm', 'variation_type_id' => 5],
            ['variation_id' => 115, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '28 cm', 'variation_type_id' => 5],
            ['variation_id' => 116, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '29 cm', 'variation_type_id' => 5],
            ['variation_id' => 117, 'product_id' => null, 'variation_secret_id' => Str::random(16), 'variation_value' => '30 cm', 'variation_type_id' => 5],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variation');
    }
};
