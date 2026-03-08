<?php

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Botble\\ExpenseCalculator\\Http\\Controllers', 'middleware' => ['web', 'core'], 'prefix' => 'admin', 'as' => 'expense-calculator.'], function () {
    Route::get('dashboard', 'DashboardController@index')->name('dashboard');
    Route::get('expenses', 'ExpenseController@index')->name('expenses.index');
    Route::get('expenses/create', 'ExpenseController@create')->name('expenses.create');
    Route::post('expenses', 'ExpenseController@store')->name('expenses.store');
    Route::get('expenses/{expense}/edit', 'ExpenseController@edit')->name('expenses.edit');
    Route::put('expenses/{expense}', 'ExpenseController@update')->name('expenses.update');
    Route::delete('expenses/{expense}', 'ExpenseController@destroy')->name('expenses.destroy');
    Route::get('categories', 'CategoryController@index')->name('categories.index');
    Route::get('categories/create', 'CategoryController@create')->name('categories.create');
    Route::post('categories', 'CategoryController@store')->name('categories.store');
    Route::get('categories/{category}/edit', 'CategoryController@edit')->name('categories.edit');
    Route::put('categories/{category}', 'CategoryController@update')->name('categories.update');
    Route::delete('categories/{category}', 'CategoryController@destroy')->name('categories.destroy');
    Route::get('incomes', 'IncomeController@index')->name('incomes.index');
    Route::get('incomes/create', 'IncomeController@create')->name('incomes.create');
    Route::post('incomes', 'IncomeController@store')->name('incomes.store');
    Route::get('incomes/{income}/edit', 'IncomeController@edit')->name('incomes.edit');
    Route::put('incomes/{income}', 'IncomeController@update')->name('incomes.update');
    Route::delete('incomes/{income}', 'IncomeController@destroy')->name('incomes.destroy');
    Route::get('incomes/import', 'IncomeController@importForm')->name('incomes.importForm');
    Route::post('incomes/import', 'IncomeController@importFromOrder')->name('incomes.importFromOrder');

});

Route::group(['namespace' => 'Botble\\ExpenseCalculator\\Http\\Controllers', 'middleware' => ['web', 'core']], function () {
    // Define your plugin routes here
    // Route::get('expenses', 'ExpenseController@index')->name('expense-calculator.expenses.index');
}); 