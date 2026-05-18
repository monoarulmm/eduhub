<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Course;
use App\Models\Company;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('content.admin.categories.index', compact('categories'));
    }

    // Show add category form
    public function create()
    {
        return view('content.admin.categories.create');
    }

    // Store category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('category.index')->with('success', 'Category added successfully!');
    }

    // Show edit form
    public function edit(Category $category)
    {
        return view('content.admin.categories.edit', compact('category'));
    }

    // Update category
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('category.index')->with('success', 'Category updated successfully!');
    }

    // Delete category
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully!');
    }

 public function show($id)
    {
        // Get the category
        $category = Category::findOrFail($id);

        // Get all courses in this category
        $courses = Course::where('category', $category->name)->get();
         $page = Company::latest()->first();
        return view('content.user.pages.category_courses', compact('category', 'courses','page'));
    }



}
