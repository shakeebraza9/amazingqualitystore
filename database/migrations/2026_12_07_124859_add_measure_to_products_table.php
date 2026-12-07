<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // On / Off - is product pe measurement dikhana ha ya nahi
            $table->boolean('measure_enabled')->default(0)->after('description');

            // Kis cheez ka measure ha? shoes / cloth / perfume / etc
            $table->string('measure_type')->nullable()->after('measure_enabled'); // shoes, cloth, perfume, general

            // Title / Text / Image - jo bhi daalna ho
            $table->string('measure_title')->nullable()->after('measure_type');
            $table->text('measure_text')->nullable()->after('measure_title');
            $table->string('measure_image')->nullable()->after('measure_text');

            // Unit - CM / Inch / ML / KG / etc - agay kuch bhi ho sakta ha
            $table->string('measure_unit')->default('CM')->after('measure_image');

            // Chart / Data - JSON me kuch bhi daal sakta ha
            // Shoes: [{"uk":"7","eu":"40","us":"8","cm":"25.5"}]
            // Cloth: [{"size":"M","chest":"38","length":"27"}]
            // Perfume: [{"volume":"50","price":"2500"}]
            $table->json('measure_data')->nullable()->after('measure_unit');

            // Min / Max - Scale ke liye, koi bhi unit ho
            $table->decimal('measure_min', 10, 2)->nullable()->after('measure_data');
            $table->decimal('measure_max', 10, 2)->nullable()->after('measure_min');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'measure_enabled',
                'measure_type',
                'measure_title',
                'measure_text',
                'measure_image',
                'measure_unit',
                'measure_data',
                'measure_min',
                'measure_max',
            ]);
        });
    }
};