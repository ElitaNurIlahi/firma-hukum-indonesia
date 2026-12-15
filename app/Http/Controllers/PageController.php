<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $page = Page::published()
            ->where(fn ($query) => $query->where('slug_id', $slug)->orWhere('slug_en', $slug))
            ->firstOrFail();

        // The language switcher keeps the slug from the other locale; send readers to the right one.
        if ($page->localizedSlug() !== $slug) {
            return redirect()->route('pages.show', ['slug' => $page->localizedSlug()], 301);
        }

        return view('pages.show', ['page' => $page]);
    }
}
