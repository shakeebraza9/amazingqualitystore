<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ad_category_fields');

        Schema::create('ad_category_fields', function (Blueprint $table) {
            $table->id();$table->string('category_name');
            $table->string('sub_type')->nullable();$table->string('field_label');
            $table->string('field_name');$table->string('field_type')->default('text'); // text, number, select, checkbox, checkbox_qty
            $table->json('options')->nullable();$table->string('placeholder')->nullable();
            $table->boolean('is_required')->default(false);$table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_category_fields');
    }
};