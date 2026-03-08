<?php

return [
    // Define permissions for the plugin here
    // 'expense-calculator.view' => 'View expenses',
    [
        'name' => 'Expense Calculator',
        'flag' => 'expense-calculator.index',
    ],
    [
        'name' => 'Manage Expenses',
        'flag' => 'expense-calculator.expenses',
    ],
    [
        'name' => 'Manage Categories',
        'flag' => 'expense-calculator.categories',
    ],
    [
        'name' => 'Manage Incomes',
        'flag' => 'expense-calculator.incomes',
    ],
]; 