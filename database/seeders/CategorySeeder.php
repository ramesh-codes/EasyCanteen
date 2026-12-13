<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Breakfast',
                'description' => 'Fresh breakfast items',
            ],
            [
                'name' => 'Snacks',
                'description' => 'Quick snacks for students',
            ],
            [
                'name' => 'Main Course',
                'description' => 'Full meals and lunch items',
            ],
            [
                'name' => 'Soft Drinks',
                'description' => 'Refreshing soft drinks',
            ],
            [
                'name' => 'Cold Drinks',
                'description' => 'Chilled beverages',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}