<?php

namespace App\Providers;

use App\Models\NavigationItem;
use App\Models\Office;
use App\Models\Page;
use App\Support\Navigation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Shared by the layout and the home page; computed once per request.
        View::composer(['layouts.site', 'home'], function ($view): void {
            $attributes = request()->attributes;

            if (! $attributes->has('site.shared')) {
                $attributes->set('site.shared', $this->sharedSiteData());
            }

            $view->with($attributes->get('site.shared'));
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedSiteData(): array
    {
        return [
            'brandName' => __('portal.meta.brand'),
            'navPillars' => Navigation::pillars(),
            'office' => Office::query()
                ->where('is_active', true)
                ->orderByDesc('is_primary')
                ->orderBy('sort_order')
                ->first(),
            'footerPages' => Page::published()->orderBy('published_at')->get(),
            'footerLinks' => NavigationItem::query()
                ->where('placement', 'footer')
                ->where('is_enabled', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get(),
        ];
    }
}
