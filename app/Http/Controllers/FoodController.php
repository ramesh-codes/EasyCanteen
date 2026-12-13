<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        // Show only active categories
        $categories = Category::where('is_active', true)->get();

        // Show only available food items from active categories
        $foods = FoodItem::with('category')
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();

        return view('student.menu', compact('categories', 'foods'));
    }
}