<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    // Display all categories
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    // Show create category form
    public function create()
    {
        return view('admin.categories.create');
    }

    // Save new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = true;

        Category::create($validated);

        return redirect('/admin/categories')
            ->with('success', 'Category added successfully!');
    }

    // Show edit category form
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    // Update category
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect('/admin/categories')
            ->with('success', 'Category updated successfully!');
    }

    // Delete category
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->foodItems()->exists()) {
            return redirect('/admin/categories')
                ->with('error', 'Cannot delete this category because it contains food items.');
        }

        $category->delete();

        return redirect('/admin/categories')
            ->with('success', 'Category deleted successfully!');
    }

    // Activate or deactivate category
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);

        $category->is_active = !$category->is_active;
        $category->save();

        return redirect('/admin/categories')
            ->with('success', 'Category status updated successfully!');
    }
}