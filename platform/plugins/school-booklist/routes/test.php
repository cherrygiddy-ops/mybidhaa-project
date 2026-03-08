<?php

use Botble\SchoolBooklist\Models\School;
use Botble\Theme\Facades\Theme;
use Illuminate\Support\Facades\Route;

Route::get('/test-schools', function () {
    $schools = School::where('status', 'published')->get();
    
    return Theme::scope('test-schools', compact('schools'))->render();
})->name('test.schools');
