<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Insight;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Only the locale redirects get in the way of testing; keep sessions, errors and throttling.
        $this->withoutMiddleware([
            LocaleSessionRedirect::class,
            LaravelLocalizationRedirectFilter::class,
            LaravelLocalizationRoutes::class,
        ]);
        app()->setLocale('id');
        $this->seed(PortalContentSeeder::class);
    }

    public function test_homepage_renders_all_four_pillars_and_labels_sample_content(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Riset &amp; Intelijen', false)
            ->assertSee('Solusi &amp; Layanan', false)
            ->assertSee('Wawasan Hukum')
            ->assertSee('Acara, Edukasi &amp; Firma', false)
            ->assertSee('UU No. 27 Tahun 2022')
            ->assertSee('Data contoh');
    }

    public function test_research_mode_lists_documents_and_preselects_a_requested_one(): void
    {
        $this->get(route('research', ['doc' => 'uu-27-2022-pdp']))
            ->assertOk()
            ->assertSee('Mode Riset')
            ->assertSee('Pelindungan Data Pribadi')
            // Documents are handed to Alpine via @js (escaped JSON), so match escape-free fragments.
            ->assertSee('PUU-XVIII', false)
            ->assertSee("selected: 'uu-27-2022-pdp'", false);
    }

    public function test_clinic_lists_questions_and_filters_by_category(): void
    {
        $this->get(route('clinic.index', ['category' => 'ketenagakerjaan']))
            ->assertOk()
            ->assertSee('Apakah karyawan kontrak berhak atas uang kompensasi')
            ->assertDontSee('Berapa lama perlindungan merek terdaftar?');
    }

    public function test_clinic_question_page_shows_answer_and_legal_basis(): void
    {
        $this->get(route('clinic.show', ['slug' => 'masa-perlindungan-merek']))
            ->assertOk()
            ->assertSee('Berapa lama perlindungan merek terdaftar?')
            ->assertSee('UU No. 20 Tahun 2016, Pasal 35');

        $this->get(route('clinic.show', ['slug' => 'tidak-ada']))->assertNotFound();
    }

    public function test_clinic_question_is_stored_as_an_encrypted_consultation(): void
    {
        $this->post(route('clinic.ask'), [
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'category' => 'ketenagakerjaan',
            'question' => 'Kontrak saya berakhir bulan depan, apakah saya mendapat kompensasi?',
            'consent' => '1',
        ])->assertRedirect()->assertSessionHas('clinic_sent', true);

        $consultation = Consultation::sole();

        $this->assertSame('Rina', $consultation->name);
        $this->assertSame('new', $consultation->status);
        $this->assertStringContainsString('Ketenagakerjaan', $consultation->case_summary);
        $this->assertNotNull($consultation->consent_at);
        $this->assertStringNotContainsString('Rina', (string) $consultation->getRawOriginal('name'));
    }

    public function test_clinic_question_requires_consent_and_a_known_category(): void
    {
        $this->post(route('clinic.ask'), [
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'category' => 'bukan-kategori',
            'question' => 'Pertanyaan yang cukup panjang untuk lolos validasi.',
        ])->assertSessionHasErrors(['consent', 'category']);

        $this->assertSame(0, Consultation::count());
    }

    public function test_search_returns_ranked_results_and_respects_scope(): void
    {
        $this->getJson(route('search', ['q' => 'data pribadi']))
            ->assertOk()
            ->assertJsonPath('results.0.doc', 'uu-27-2022-pdp');

        $clinicOnly = $this->getJson(route('search', ['q' => 'merek', 'scope' => 'clinic']))->assertOk()->json('results');

        $this->assertNotEmpty($clinicOnly);
        $this->assertSame(['clinic'], array_values(array_unique(array_column($clinicOnly, 'type'))));

        $this->getJson(route('search', ['q' => '  ']))->assertOk()->assertJsonCount(0, 'results');
    }

    public function test_search_includes_published_insights_only(): void
    {
        $this->makeInsight('Panduan merger perusahaan', 'panduan-merger', 'merger-guide');
        $this->makeInsight('Draf merger rahasia', 'draf-merger', 'draft-merger', ['status' => 'draft']);

        $titles = array_column($this->getJson(route('search', ['q' => 'merger', 'scope' => 'news']))->json('results'), 'title');

        $this->assertContains('Panduan merger perusahaan', $titles);
        $this->assertNotContains('Draf merger rahasia', $titles);
    }

    public function test_insight_page_sanitizes_html_and_hides_unpublished_insights(): void
    {
        $this->makeInsight('Wawasan aman', 'wawasan-aman', 'safe-insight', [
            'content' => ['id' => '<p>Isi artikel.</p><script>alert(1)</script>', 'en' => '<p>Body.</p>'],
        ]);
        $this->makeInsight('Belum terbit', 'belum-terbit', 'not-yet', ['published_at' => now()->addDay()]);

        $this->get(route('insights.show', ['slug' => 'wawasan-aman']))
            ->assertOk()
            ->assertSee('Isi artikel.')
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get(route('insights.show', ['slug' => 'belum-terbit']))->assertNotFound();
    }

    public function test_insight_slug_from_the_other_language_redirects_to_the_localized_slug(): void
    {
        $this->makeInsight('Wawasan', 'wawasan-id', 'insight-en');

        $this->get(route('insights.show', ['slug' => 'insight-en']))
            ->assertRedirect(route('insights.show', ['slug' => 'wawasan-id']));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeInsight(string $title, string $slugId, string $slugEn, array $overrides = []): Insight
    {
        return Insight::create(array_merge([
            'title' => ['id' => $title, 'en' => $title],
            'slug_id' => $slugId,
            'slug_en' => $slugEn,
            'excerpt' => ['id' => 'Ringkasan.', 'en' => 'Summary.'],
            'content' => ['id' => '<p>Isi.</p>', 'en' => '<p>Body.</p>'],
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $overrides));
    }
}
