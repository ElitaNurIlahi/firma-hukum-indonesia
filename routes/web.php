<?php

use App\Http\Controllers\ClinicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize'],
], function (): void {
    Route::get('/', HomeController::class)->name('home');

    Route::get(LaravelLocalization::transRoute('routes.research'), ResearchController::class)->name('research');

    Route::get(LaravelLocalization::transRoute('routes.clinic'), [ClinicController::class, 'index'])->name('clinic.index');
    Route::post(LaravelLocalization::transRoute('routes.clinic_ask'), [ClinicController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('clinic.ask');
    Route::get(LaravelLocalization::transRoute('routes.clinic_show'), [ClinicController::class, 'show'])->name('clinic.show');

    Route::get(LaravelLocalization::transRoute('routes.insight_show'), [InsightController::class, 'show'])->name('insights.show');

    Route::get(LaravelLocalization::transRoute('routes.page_show'), [PageController::class, 'show'])->name('pages.show');

    Route::get(LaravelLocalization::transRoute('routes.search'), SearchController::class)
        ->middleware('throttle:60,1')
        ->name('search');
});
