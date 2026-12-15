<?php

use App\Models\Insight;
use App\Models\Office;
use App\Models\PracticeArea;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect'],
], function (): void {
    Route::get('/', function () {
        $practiceAreas = PracticeArea::query()
            ->where('status', 'published')
            ->where(function ($query): void {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $testimonials = Testimonial::displayable()
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $insights = Insight::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $office = Office::query()
            ->where('is_active', true)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->first();

        return view('welcome', compact('insights', 'office', 'practiceAreas', 'testimonials'));
    })->name('home');
});
