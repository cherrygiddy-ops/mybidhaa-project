<?php

namespace Botble\ExpenseCalculator\Http\Controllers;

use Botble\ExpenseCalculator\Models\Expense;
use Botble\ExpenseCalculator\Models\Income;
use Illuminate\Http\Request;
use Botble\Base\Http\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'monthly');
        $expensesQuery = Expense::query();
        $incomesQuery = Income::query();
        $now = now();

        switch ($filter) {
            case 'weekly':
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;
            case 'yearly':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;
            case 'monthly':
            default:
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;
        }

        $expensesQuery->whereBetween('date', [$start, $end]);
        $incomesQuery->whereBetween('date', [$start, $end]);

        $totalExpenses = $expensesQuery->sum('amount');
        $totalIncomes = $incomesQuery->sum('amount');
        $savings = $totalIncomes - $totalExpenses;

        // For chart: group by day (for week/month) or by month (for year)
        if ($filter === 'yearly') {
            $expenseChart = Expense::selectRaw('MONTH(date) as label, SUM(amount) as total')
                ->whereBetween('date', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->pluck('total', 'label');
            $incomeChart = Income::selectRaw('MONTH(date) as label, SUM(amount) as total')
                ->whereBetween('date', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->pluck('total', 'label');
        } else {
            $expenseChart = Expense::selectRaw('DATE(date) as label, SUM(amount) as total')
                ->whereBetween('date', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->pluck('total', 'label');
            $incomeChart = Income::selectRaw('DATE(date) as label, SUM(amount) as total')
                ->whereBetween('date', [$start, $end])
                ->groupBy('label')
                ->orderBy('label')
                ->pluck('total', 'label');
        }

        return view('plugins/expense-calculator::dashboard.index', compact(
            'totalExpenses', 'totalIncomes', 'savings', 'filter', 'expenseChart', 'incomeChart'
        ));
    }
} 