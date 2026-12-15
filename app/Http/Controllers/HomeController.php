<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\PracticeArea;
use App\Models\Testimonial;
use App\Support\PortalContent;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $practiceAreas = PracticeArea::query()
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $insights = Insight::query()
            ->with(['category', 'media'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $lawyers = Lawyer::query()
            ->with('media')
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $awards = Award::query()
            ->where('status', 'published')
            ->orderByDesc('award_year')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $testimonials = Testimonial::displayable()
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('home', [
            'practiceAreas' => $practiceAreas,
            'insights' => $insights,
            'lawyers' => $lawyers,
            'awards' => $awards,
            'testimonials' => $testimonials,
            'documents' => PortalContent::documents(),
            'analysisSeries' => PortalContent::analysisSeries(),
            'intelligence' => PortalContent::intelligence(),
            'clinicQuestions' => PortalContent::clinic()->take(4),
            'clinicCategories' => PortalContent::clinicCategories(),
            'events' => PortalContent::events(),
            'courses' => PortalContent::courses(),
        ]);
    }
}
