<?php

namespace Botble\ExpenseCalculator\Http\Controllers;

use Botble\ExpenseCalculator\Models\Category;
use Illuminate\Http\Request;
use Botble\Base\Http\Controllers\BaseController;

class CategoryController extends BaseController
{
    public function index()
    {
        $categories = Category::paginate(20);
        return view('plugins/expense-calculator::categories.index', compact('categories'));
    }

    public function create()
    {
        return view('plugins/expense-calculator::categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
        ]);
        Category::create([
            'name' => $request->input('name'),
            'type' => $request->input('type'),
            'user_id' => auth()->id(),
            'color' => $request->input('color'),
        ]);
        return redirect()->route('expense-calculator.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('plugins/expense-calculator::categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
        ]);
        $category->update($validated);
        return redirect()->route('expense-calculator.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
} 