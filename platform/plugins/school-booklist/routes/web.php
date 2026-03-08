<?php

use Botble\SchoolBooklist\Http\Controllers\SchoolController;
use Botble\SchoolBooklist\Http\Controllers\GradeController;

Route::group(['namespace' => 'Botble\SchoolBooklist\Http\Controllers', 'prefix' => 'admin/school-booklist', 'as' => 'school-booklist.', 'middleware' => ['web', 'core', 'auth']], function () {
    // Schools - use match to allow both GET and POST for DataTables AJAX
    Route::match(['GET', 'POST'], 'schools', [SchoolController::class, 'index'])->name('schools.index');
    Route::get('schools/create', [SchoolController::class, 'create'])->name('schools.create');
    Route::post('schools/store', [SchoolController::class, 'store'])->name('schools.store');
    Route::get('schools/{id}/edit', [SchoolController::class, 'edit'])->name('schools.edit');
    Route::put('schools/{id}', [SchoolController::class, 'update'])->name('schools.update');
    Route::delete('schools/{id}', [SchoolController::class, 'destroy'])->name('schools.destroy');

    // Grades
    Route::group(['prefix' => 'schools/{schoolId}/grades', 'as' => 'grades.'], function () {
        Route::get('/', [GradeController::class, 'index'])->name('index');
        Route::get('create', [GradeController::class, 'create'])->name('create');
        Route::post('create', [GradeController::class, 'store'])->name('store');
        Route::get('{gradeId}/edit', [GradeController::class, 'edit'])->name('edit');
        Route::put('{gradeId}', [GradeController::class, 'update'])->name('update');
        Route::delete('{gradeId}', [GradeController::class, 'destroy'])->name('destroy');

        // Grade products
        Route::get('{gradeId}/products', [GradeController::class, 'products'])->name('products');
        Route::get('{gradeId}/products/search', [GradeController::class, 'searchProducts'])->name('products.search');
        Route::post('{gradeId}/products', [GradeController::class, 'updateProducts'])->name('products.update');
    });
});
