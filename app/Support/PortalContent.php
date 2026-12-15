<?php

namespace App\Support;

use App\Models\AnalysisSeries;
use App\Models\ClinicCategory;
use App\Models\ClinicQuestion;
use App\Models\Course;
use App\Models\Event;
use App\Models\LegalDocument;
use App\Models\RegulatoryUpdate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Published portal content from the CMS, in the active language, shaped for the views.
 *
 * Items flagged `sample` are starting content; the UI labels any section that shows one.
 */
class PortalContent
{
    public const COLLECTIONS = ['regulations', 'decisions', 'precedents', 'regional', 'consolidated'];

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function documents(): Collection
    {
        return LegalDocument::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->get()
            ->toBase()
            ->map(self::documentData(...));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function document(string $slug): ?array
    {
        return self::documentData(LegalDocument::query()->firstWhere('slug', $slug));
    }

    /**
     * Null unless the document is published.
     *
     * @return array<string, mixed>|null
     */
    private static function documentData(?LegalDocument $document): ?array
    {
        if ($document?->status !== 'published') {
            return null;
        }

        return [
            'slug' => $document->slug,
            'collection' => $document->collection,
            'number' => $document->number,
            'type' => $document->type,
            'year' => $document->year,
            'issued_at' => $document->issued_at,
            'status' => $document->legal_status,
            'title' => $document->title,
            'summary' => $document->summary,
            'source' => $document->source_url,
            'sample' => $document->is_sample,
        ];
    }

    /**
     * The shape the quick-preview drawer and the research reader expect.
     *
     * @param  array<string, mixed>  $document
     * @return array<string, mixed>
     */
    public static function preview(array $document): array
    {
        return [
            'slug' => $document['slug'],
            'collection' => $document['collection'],
            'kicker' => __('portal.collections.'.$document['collection']),
            'number' => $document['number'],
            'title' => $document['title'],
            'type' => $document['type'],
            'year' => $document['year'],
            'status' => $document['status'],
            'issued' => $document['issued_at']->translatedFormat('j F Y'),
            'summary' => $document['summary'],
            'url' => route('research', ['doc' => $document['slug']]),
            'source' => $document['source'],
        ];
    }

    /**
     * @return Collection<int, array{title: string, copy: string}>
     */
    public static function analysisSeries(): Collection
    {
        return AnalysisSeries::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get()
            ->toBase()
            ->map(fn (AnalysisSeries $series): array => ['title' => $series->title, 'copy' => $series->summary]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function intelligence(): Collection
    {
        return RegulatoryUpdate::query()
            ->with('legalDocument')
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->toBase()
            ->map(fn (RegulatoryUpdate $update): array => [
                'impact' => $update->impact,
                'area' => $update->area,
                'title' => $update->title,
                'document' => self::documentData($update->legalDocument),
                'sample' => $update->is_sample,
            ]);
    }

    /**
     * @return array<string, string>
     */
    public static function clinicCategories(): array
    {
        return ClinicCategory::query()
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (ClinicCategory $category): array => [$category->slug => $category->name])
            ->all();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function clinic(?string $category = null): Collection
    {
        return ClinicQuestion::query()
            ->with(['clinicCategory', 'legalDocument'])
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->when($category, fn ($query) => $query->whereRelation('clinicCategory', 'slug', $category))
            ->latest('published_at')
            ->get()
            ->toBase()
            ->map(fn (ClinicQuestion $question): array => [
                'slug' => $question->slug,
                'category' => $question->clinicCategory->slug,
                'category_label' => $question->clinicCategory->name,
                'date' => $question->published_at,
                'title' => $question->title,
                'excerpt' => $question->excerpt,
                'content' => $question->content,
                'basis' => array_values(array_filter(array_map('trim', explode("\n", (string) $question->legal_basis)))),
                'document' => self::documentData($question->legalDocument),
                'sample' => $question->is_sample,
            ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function clinicQuestion(string $slug): ?array
    {
        return self::clinic()->firstWhere('slug', $slug);
    }

    /**
     * Events from today onwards; past ones drop off by themselves.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function events(): Collection
    {
        return Event::query()
            ->where('status', 'published')
            ->where('starts_at', '>=', Carbon::today())
            ->orderBy('starts_at')
            ->get()
            ->toBase()
            ->map(fn (Event $event): array => [
                'title' => $event->title,
                'format' => $event->format,
                'location' => $event->location,
                'date' => $event->starts_at,
                'url' => $event->registration_url,
                'sample' => $event->is_sample,
            ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function courses(): Collection
    {
        return Course::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get()
            ->toBase()
            ->map(fn (Course $course): array => [
                'title' => $course->title,
                'topic' => $course->topic,
                'level' => $course->level,
                'modules' => $course->modules,
                'url' => $course->registration_url,
                'sample' => $course->is_sample,
            ]);
    }

    /**
     * Sanitized rich text whose h2 headings can be linked to from a table of contents.
     *
     * @return array{html: string, headings: array<string, string>}
     */
    public static function article(?string $html): array
    {
        $headings = [];

        $html = preg_replace_callback('/<h2(?:\s[^>]*)?>(.*?)<\/h2>/si', function (array $match) use (&$headings): string {
            $id = 'bagian-'.(count($headings) + 1);
            $headings[$id] = html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5);

            return '<h2 id="'.$id.'">'.$match[1].'</h2>';
        }, Str::sanitizeHtml((string) $html));

        return ['html' => (string) $html, 'headings' => $headings];
    }

    /**
     * Estimated reading time for a body of text.
     */
    public static function readingMinutes(string $text): int
    {
        return max(1, (int) ceil(Str::wordCount(strip_tags(str_replace('<', ' <', $text))) / 200));
    }
}
