<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\Page;
use App\Models\PracticeArea;
use App\Support\PortalContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public const SCOPES = ['all', 'analysis', 'regulations', 'decisions', 'intelligence', 'news', 'clinic', 'events'];

    /** Which result types each scope includes. */
    private const SCOPE_TYPES = [
        'analysis' => ['insight', 'analysis'],
        'regulations' => ['regulation', 'consolidated'],
        'decisions' => ['decision'],
        'intelligence' => ['intelligence'],
        'news' => ['insight'],
        'clinic' => ['clinic'],
        'events' => ['event', 'course'],
    ];

    /** Words too common to say anything about relevance. */
    private const STOPWORDS = [
        'yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada', 'apa', 'apakah', 'bagaimana', 'saat', 'jika',
        'the', 'and', 'for', 'with', 'what', 'when', 'how', 'does', 'are', 'can', 'after', 'from', 'about', 'tentang',
    ];

    public function __invoke(Request $request): JsonResponse
    {
        $query = Str::limit(trim($this->queryText($request, 'q')), 200, '');
        $scope = in_array($request->query('scope'), self::SCOPES, true) ? $request->query('scope') : 'all';
        $terms = $this->terms($query);

        if ($terms === []) {
            return response()->json(['query' => $query, 'scope' => $scope, 'results' => []]);
        }

        $results = $this->index()
            ->when($scope !== 'all', fn (Collection $items) => $items->whereIn('type', self::SCOPE_TYPES[$scope]))
            ->map(function (array $item) use ($terms): array {
                $title = $this->normalize($item['title']);
                $body = $this->normalize($item['title'].' '.$item['excerpt'].' '.$item['meta']);
                $item['score'] = collect($terms)->sum(fn (string $term): int => (str_contains($title, $term) ? 3 : 0) + (str_contains($body, $term) ? 1 : 0));

                return $item;
            })
            ->filter(fn (array $item): bool => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(20)
            ->map(fn (array $item): array => array_merge($item, ['label' => __('portal.search.types.'.$item['type'])]))
            ->values();

        return response()->json(['query' => $query, 'scope' => $scope, 'results' => $results]);
    }

    /**
     * @return list<string>
     */
    private function terms(string $query): array
    {
        return collect(preg_split('/[^\p{L}\p{N}\/]+/u', $this->normalize($query)) ?: [])
            ->filter(fn (string $term): bool => mb_strlen($term) >= 2 && ! in_array($term, self::STOPWORDS, true))
            ->unique()
            ->values()
            ->all();
    }

    private function normalize(string $text): string
    {
        return Str::lower(Str::ascii($text));
    }

    /**
     * Everything the portal can find, as flat search entries.
     *
     * @return Collection<int, array{type: string, title: string, excerpt: string, meta: string, url: string}>
     */
    private function index(): Collection
    {
        $published = fn ($query) => $query->where('status', 'published')
            ->where(fn ($inner) => $inner->whereNull('published_at')->orWhere('published_at', '<=', now()));

        $insights = Insight::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(300)
            ->get()
            ->map(fn (Insight $insight): array => [
                'type' => 'insight',
                'title' => (string) $insight->title,
                'excerpt' => Str::limit(strip_tags((string) $insight->excerpt), 160),
                'meta' => $insight->published_at->translatedFormat('d M Y'),
                'url' => route('insights.show', ['slug' => app()->getLocale() === 'en' ? $insight->slug_en : $insight->slug_id]),
            ]);

        $practiceAreas = PracticeArea::query()->tap($published)->limit(100)->get()
            ->map(fn (PracticeArea $area): array => [
                'type' => 'practice',
                'title' => (string) $area->name,
                'excerpt' => Str::limit(strip_tags((string) $area->summary), 160),
                'meta' => '',
                'url' => route('home').'#layanan',
            ]);

        $lawyers = Lawyer::query()->tap($published)->limit(100)->get()
            ->map(fn (Lawyer $lawyer): array => [
                'type' => 'lawyer',
                'title' => (string) $lawyer->name,
                'excerpt' => (string) $lawyer->position,
                'meta' => '',
                'url' => route('home').'#praktisi',
            ]);

        $documents = PortalContent::documents()->map(fn (array $document): array => [
            'type' => match ($document['collection']) {
                'decisions' => 'decision',
                'consolidated' => 'consolidated',
                default => 'regulation',
            },
            'title' => $document['title'],
            'excerpt' => $document['summary'],
            'meta' => $document['number'],
            'url' => route('research', ['doc' => $document['slug']]),
            'doc' => $document['slug'],
        ]);

        $intelligence = PortalContent::intelligence()->map(fn (array $item): array => [
            'type' => 'intelligence',
            'title' => $item['title'],
            'excerpt' => $item['area'],
            'meta' => __('portal.impact.label').': '.__('portal.impact.'.$item['impact']),
            'url' => $item['document'] ? route('research', ['doc' => $item['document']['slug']]) : route('home').'#intelijen',
            'doc' => $item['document']['slug'] ?? null,
        ]);

        $clinic = PortalContent::clinic()->map(fn (array $item): array => [
            'type' => 'clinic',
            'title' => $item['title'],
            'excerpt' => $item['excerpt'],
            'meta' => $item['category_label'],
            'url' => route('clinic.show', ['slug' => $item['slug']]),
        ]);

        $analysis = PortalContent::analysisSeries()->map(fn (array $item): array => [
            'type' => 'analysis',
            'title' => $item['title'],
            'excerpt' => $item['copy'],
            'meta' => 'ID · EN',
            'url' => route('home').'#analisis',
        ]);

        $events = PortalContent::events()->map(fn (array $item): array => [
            'type' => 'event',
            'title' => $item['title'],
            'excerpt' => $item['format'],
            'meta' => $item['date']->translatedFormat('d M Y'),
            'url' => route('home').'#acara',
        ]);

        $courses = PortalContent::courses()->map(fn (array $item): array => [
            'type' => 'course',
            'title' => $item['title'],
            'excerpt' => $item['topic'].' · '.$item['level'],
            'meta' => '',
            'url' => route('home').'#acara',
        ]);

        $pages = Page::published()->get()->toBase()->map(fn (Page $page): array => [
            'type' => 'page',
            'title' => (string) $page->title,
            'excerpt' => Str::limit(strip_tags((string) $page->excerpt), 160),
            'meta' => '',
            'url' => route('pages.show', ['slug' => $page->localizedSlug()]),
        ]);

        return collect()
            ->concat($documents)
            ->concat($clinic)
            ->concat($intelligence)
            ->concat($insights)
            ->concat($analysis)
            ->concat($practiceAreas)
            ->concat($lawyers)
            ->concat($events)
            ->concat($courses)
            ->concat($pages)
            ->values();
    }
}
