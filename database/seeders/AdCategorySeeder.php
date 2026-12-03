<?php

namespace Database\Seeders;

use App\Models\AdCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Real Estate',
            'Electronic',
            'Perfumes',
            'Cloths',
        ];

        foreach ($categories as $category) {
            AdCategory::updateOrCreate(
                ['slug' => Str::slug($category)],
                [
                    'name'      => $category,
                    'is_active' => true,
                ]
            );
        }
    }
}