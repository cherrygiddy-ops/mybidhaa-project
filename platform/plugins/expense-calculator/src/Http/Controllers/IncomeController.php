<?php

namespace Botble\ExpenseCalculator\Http\Controllers;

use Botble\ExpenseCalculator\Models\Income;
use Illuminate\Http\Request;
use Botble\Base\Http\Controllers\BaseController;

class IncomeController extends BaseController
{
    public function index()
    {
        $incomes = Income::with('user')->paginate(20);
        return view('plugins/expense-calculator::incomes.index', compact('incomes'));
    }

    public function create()
    {
        return view('plugins/expense-calculator::incomes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'source' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);
        \Botble\ExpenseCalculator\Models\Income::create([
            'user_id' => auth()->id(),
            'source' => $request->input('source'),
            'amount' => $request->input('amount'),
            'description' => $request->input('description'),
            'date' => $request->input('date'),
        ]);
        return redirect()->route('expense-calculator.incomes.index')->with('success', 'Income created successfully.');
    }

    public function edit($id)
    {
        $income = Income::findOrFail($id);
        return view('plugins/expense-calculator::incomes.edit', compact('income'));
    }

    public function update(Request $request, $id)
    {
        $income = Income::findOrFail($id);
        $income->update($request->except('currency'));
        return redirect()->route('expense-calculator.incomes.index')->with('success', 'Income updated successfully.');
    }

    public function destroy($id)
    {
        $income = Income::findOrFail($id);
        $income->delete();
        return redirect()->back()->with('success', 'Income deleted successfully.');
    }

    public function importForm()
    {
        return view('plugins/expense-calculator::incomes.import');
    }

    public function importFromOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:ec_orders,id',
        ]);

        $orderId = $request->input('order_id');

        // Prevent duplicate import
        if (Income::where('order_id', $orderId)->exists()) {
            return redirect()->back()->with('error', 'This order has already been imported as income.');
        }

        $order = \Botble\Ecommerce\Models\Order::find($orderId);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        Income::create([
            'user_id' => auth()->id(),
            'source' => 'Order #' . $order->id,
            'amount' => $order->amount,
            'currency' => 'USD', // Adjust if you have multi-currency
            'description' => 'Imported from order',
            'date' => $order->created_at ? $order->created_at->toDateString() : now()->toDateString(),
            'order_id' => $order->id,
        ]);

        return redirect()->route('expense-calculator.incomes.index')->with('success', 'Income imported from order successfully.');
    }
} 