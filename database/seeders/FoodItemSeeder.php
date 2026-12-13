<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\FoodItem;

class FoodItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category' => 'Breakfast',
                'name' => 'Veg Sandwich',
                'description' => 'Fresh vegetable sandwich',
                'price' => 40,
            ],
            [
                'category' => 'Breakfast',
                'name' => 'Bread Omelette',
                'description' => 'Fresh bread omelette',
                'price' => 50,
            ],
            [
                'category' => 'Snacks',
                'name' => 'Samosa',
                'description' => 'Crispy potato samosa',
                'price' => 15,
            ],
            [
                'category' => 'Snacks',
                'name' => 'Veg Burger',
                'description' => 'Fresh vegetable burger',
                'price' => 60,
            ],
            [
                'category' => 'Snacks',
                'name' => 'French Fries',
                'description' => 'Crispy salted fries',
                'price' => 70,
            ],
            [
                'category' => 'Main Course',
                'name' => 'Veg Thali',
                'description' => 'Complete vegetarian meal',
                'price' => 100,
            ],
            [
                'category' => 'Main Course',
                'name' => 'Chicken Biryani',
                'description' => 'Chicken biryani with spices',
                'price' => 120,
            ],
            [
                'category' => 'Soft Drinks',
                'name' => 'Coca-Cola',
                'description' => 'Chilled soft drink',
                'price' => 40,
            ],
            [
                'category' => 'Soft Drinks',
                'name' => 'Sprite',
                'description' => 'Refreshing lemon drink',
                'price' => 40,
            ],
            [
                'category' => 'Cold Drinks',
                'name' => 'Cold Coffee',
                'description' => 'Chilled creamy coffee',
                'price' => 70,
            ],
            [
                'category' => 'Cold Drinks',
                'name' => 'Chocolate Shake',
                'description' => 'Chocolate milkshake',
                'price' => 80,
            ],
        ];

        foreach ($items as $item) {

            $category = Category::where(
                'name',
                $item['category']
            )->firstOrFail();

            FoodItem::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                ],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'is_available' => true,
                ]
            );
        }
    }
}