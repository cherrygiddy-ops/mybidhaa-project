<?php

namespace Botble\ExpenseCalculator\Http\Controllers;

use Botble\ExpenseCalculator\Models\Expense;
use Illuminate\Http\Request;
use Botble\Base\Http\Controllers\BaseController;

class ExpenseController extends BaseController
{
    public function index()
    {
        $expenses = Expense::with('category', 'user')->paginate(20);
        return view('plugins/expense-calculator::expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = \Botble\ExpenseCalculator\Models\Category::all();
        return view('plugins/expense-calculator::expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'category_id' => 'required|exists:expense_categories,id',
            'payment_method' => 'nullable|string|max:255',
            'receipt' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);
        \Botble\ExpenseCalculator\Models\Expense::create([
            'user_id' => auth()->id(),
            'category_id' => $request->input('category_id'),
            'amount' => $request->input('amount'),
            'payment_method' => $request->input('payment_method'),
            'receipt' => $request->input('receipt'),
            'description' => $request->input('description'),
            'date' => $request->input('date'),
        ]);
        return redirect()->route('expense-calculator.expenses.index')->with('success', 'Expense created successfully.');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $categories = \Botble\ExpenseCalculator\Models\Category::all();
        return view('plugins/expense-calculator::expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        $request->validate([
            'amount' => 'required|numeric',
            'category_id' => 'required|exists:expense_categories,id',
            'payment_method' => 'nullable|string|max:255',
            'receipt' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);
        $expense->update($request->except('currency'));
        return redirect()->route('expense-calculator.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();
        return redirect()->back()->with('success', 'Expense deleted successfully.');
    }
} 