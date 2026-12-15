<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class InsightController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $insight = Insight::query()
            ->with(['category', 'lawyers'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(fn ($query) => $query->where('slug_id', $slug)->orWhere('slug_en', $slug))
            ->firstOrFail();

        $localizedSlug = app()->getLocale() === 'en' ? $insight->slug_en : $insight->slug_id;

        // The language switcher keeps the slug from the other locale; send readers to the right one.
        if ($localizedSlug !== $slug) {
            return redirect()->route('insights.show', ['slug' => $localizedSlug], 301);
        }

        $related = Insight::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereKeyNot($insight->getKey())
            ->when($insight->category_id, fn ($query) => $query->orderByRaw('category_id = ? desc', [$insight->category_id]))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('insights.show', compact('insight', 'related'));
    }
}
