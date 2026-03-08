<?php

use Botble\SchoolBooklist\Http\Controllers\Fronts\PublicSchoolController;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Botble\SchoolBooklist\Http\Controllers\Fronts', 'middleware' => ['web', 'core']], function () {
    // School grades page
    Route::get('school/{slug}', [PublicSchoolController::class, 'show'])->name('public.school.show');
    
    // Grade products page
    Route::get('school/{schoolSlug}/{gradeSlug}', [PublicSchoolController::class, 'products'])->name('public.school.products');
});
