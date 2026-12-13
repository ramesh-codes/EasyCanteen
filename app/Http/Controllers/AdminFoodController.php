<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminFoodController extends Controller
{
    // Display all food items
    public function index()
    {
        $foodItems = FoodItem::with('category')
            ->latest()
            ->get();

        return view('admin.food.index', compact('foodItems'));
    }

    // Show add food form
    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.food.create', compact('categories'));
    }

    // Save new food item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Upload food image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('food-images', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');

        FoodItem::create($validated);

        return redirect('/admin/food')
            ->with('success', 'Food item added successfully!');
    }

    // Show edit food form
    public function edit($id)
    {
        $foodItem = FoodItem::findOrFail($id);

        $categories = Category::where('is_active', true)->get();

        return view('admin.food.edit', compact('foodItem', 'categories'));
    }

    // Update food item
    public function update(Request $request, $id)
    {
        $foodItem = FoodItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Upload new image if selected
        if ($request->hasFile('image')) {

            // Delete previous image
            if ($foodItem->image) {
                Storage::disk('public')->delete($foodItem->image);
            }

            $validated['image'] = $request->file('image')
                ->store('food-images', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');

        $foodItem->update($validated);

        return redirect('/admin/food')
            ->with('success', 'Food item updated successfully!');
    }

    // Delete food item
    public function destroy($id)
    {
        $foodItem = FoodItem::findOrFail($id);

        if ($foodItem->orderItems()->exists()) {
            return redirect('/admin/food')
                ->with('error', 'This item is already part of an order. Mark it as unavailable instead.');
        }

        // Delete associated image
        if ($foodItem->image) {
            Storage::disk('public')->delete($foodItem->image);
        }

        $foodItem->delete();

        return redirect('/admin/food')
            ->with('success', 'Food item deleted successfully!');
    }

    // Change food availability
    public function toggleAvailability($id)
    {
        $foodItem = FoodItem::findOrFail($id);

        $foodItem->is_available = !$foodItem->is_available;
        $foodItem->save();

        return redirect('/admin/food')
            ->with('success', 'Food availability updated successfully!');
    }
}