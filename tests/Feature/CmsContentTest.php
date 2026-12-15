<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteTexts;
use App\Filament\Resources\ClinicCategoryResource;
use App\Filament\Resources\ClinicQuestionResource\Pages\CreateClinicQuestion;
use App\Filament\Resources\ClinicQuestionResource\Pages\EditClinicQuestion;
use App\Models\ClinicCategory;
use App\Models\ClinicQuestion;
use App\Models\Event;
use App\Models\Insight;
use App\Models\LegalDocument;
use App\Models\Page;
use App\Models\RegulatoryUpdate;
use App\Models\SiteText;
use App\Models\User;
use Database\Seeders\AccessControlSeeder;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Tests\TestCase;

class CmsContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            LocaleSessionRedirect::class,
            LaravelLocalizationRedirectFilter::class,
            LaravelLocalizationRoutes::class,
        ]);
        app()->setLocale('id');
        $this->seed(AccessControlSeeder::class);
        $this->actingAs($this->userWithRole('Super Admin'));
    }

    public function test_the_site_works_with_no_portal_content(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Belum ada acara mendatang.')
            ->assertDontSee('Data contoh');
        $this->get(route('research'))->assertOk()->assertDontSee('Data contoh');
        $this->get(route('clinic.index'))->assertOk()->assertDontSee('Data contoh');
    }

    public function test_a_clinic_answer_written_in_the_panel_appears_on_the_site(): void
    {
        $category = ClinicCategory::create(['name' => ['id' => 'Pajak', 'en' => 'Tax'], 'slug' => 'pajak']);

        Livewire::test(CreateClinicQuestion::class)->fillForm([
            'clinic_category_id' => $category->id,
            'title' => ['id' => 'Kapan pajak dibayar?', 'en' => 'When is tax due?'],
            'slug' => 'kapan-pajak-dibayar',
            'excerpt' => ['id' => 'Ringkas', 'en' => 'Short'],
            'content' => ['id' => '<h2>Batas waktu</h2><p>Isi jawaban.</p><script>alert(1)</script>', 'en' => '<p>Answer</p>'],
            'legal_basis' => "Dasar satu\nDasar dua",
            'status' => 'published',
        ])->call('create')->assertHasNoFormErrors();

        $this->get(route('clinic.show', ['slug' => 'kapan-pajak-dibayar']))
            ->assertOk()
            ->assertSee('<h2 id="bagian-1">Batas waktu</h2>', false)
            ->assertSee('Dasar dua')
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('Data contoh');

        Livewire::test(EditClinicQuestion::class, ['record' => ClinicQuestion::sole()->id])
            ->fillForm(['status' => 'draft'])->call('save')->assertHasNoFormErrors();
        $this->get(route('clinic.show', ['slug' => 'kapan-pajak-dibayar']))->assertNotFound();
        $this->assertFalse(ClinicCategoryResource::canDelete($category));
    }

    public function test_site_texts_override_the_defaults_and_can_be_reset(): void
    {
        $this->get('/admin/teks-situs?bagian=meta')->assertOk()->assertSee('Nama firma');

        Livewire::withQueryParams(['bagian' => 'meta'])->test(ManageSiteTexts::class)
            ->set('data.id.meta__brand', 'Firma Uji Coba')
            ->call('save')->assertHasNoErrors();
        $this->assertSame(1, SiteText::count());
        $this->get(route('home'))->assertSee('Firma Uji Coba')->assertSee(__('portal.home.hero_cta'));

        Livewire::withQueryParams(['bagian' => 'meta'])->test(ManageSiteTexts::class)
            ->assertSet('data.id.meta__brand', 'Firma Uji Coba')
            ->set('data.id.meta__brand', '')
            ->call('save')->assertSet('data.id.meta__brand', 'Firma Hukum Indonesia');
        $this->assertSame(0, SiteText::count());
    }

    public function test_every_text_group_opens_and_saves_unchanged_without_storing_anything(): void
    {
        foreach (array_keys(require lang_path('id/portal.php')) as $group) {
            Livewire::withQueryParams(['bagian' => $group])->test(ManageSiteTexts::class)
                ->call('save')->assertHasNoErrors();
        }

        $this->assertSame([], SiteText::pluck('key')->all());
    }

    public function test_menu_and_list_texts_reach_the_site(): void
    {
        Livewire::withQueryParams(['bagian' => 'pillars'])->test(ManageSiteTexts::class)
            ->set('data.id.pillars__research__items__database__0', 'Bank Peraturan')->call('save')->assertHasNoErrors();
        Livewire::withQueryParams(['bagian' => 'home'])->test(ManageSiteTexts::class)
            ->set('data.id.home__hero_lines', "Baris satu\nBaris dua")->call('save')->assertHasNoErrors();

        $this->get(route('home'))->assertOk()->assertSee('Bank Peraturan')->assertSee('Baris dua');
    }

    public function test_required_placeholders_cannot_be_removed(): void
    {
        Livewire::withQueryParams(['bagian' => 'home'])->test(ManageSiteTexts::class)
            ->set('data.id.home__modules', 'modul')->call('save')->assertHasErrors('data.id.home__modules');
    }

    public function test_only_authorized_roles_can_edit_site_texts(): void
    {
        $this->actingAs($this->userWithRole('Penulis'));

        $this->assertFalse(ManageSiteTexts::canAccess());
        $this->get('/admin/teks-situs')->assertForbidden();
    }

    public function test_published_pages_are_public_and_listed_in_the_footer(): void
    {
        $page = Page::create([
            'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'], 'slug_id' => 'tentang-kami', 'slug_en' => 'about-us',
            'content' => ['id' => '<p>Profil firma.</p>', 'en' => '<p>Profile.</p>'], 'status' => 'published', 'published_at' => now()->subMinute(),
        ]);

        $this->get(route('pages.show', ['slug' => 'tentang-kami']))->assertOk()->assertSee('Profil firma.');
        $this->get(route('pages.show', ['slug' => 'about-us']))->assertRedirect(route('pages.show', ['slug' => 'tentang-kami']));
        $this->get(route('home'))->assertSee(route('pages.show', ['slug' => 'tentang-kami']));

        $page->update(['published_at' => now()->addDay()]);
        $this->get(route('pages.show', ['slug' => 'tentang-kami']))->assertNotFound();
    }

    public function test_cover_image_replaces_the_typographic_cover(): void
    {
        Storage::fake('public');
        $insight = Insight::create([
            'title' => ['id' => 'Judul', 'en' => 'Title'], 'slug_id' => 'judul', 'slug_en' => 'title',
            'content' => ['id' => '<p>Isi</p>', 'en' => '<p>Body</p>'], 'status' => 'published', 'published_at' => now()->subMinute(),
        ]);
        $insight->addMedia(UploadedFile::fake()->image('sampul.jpg'))->toMediaCollection('cover');

        $this->get(route('home'))->assertOk()->assertSee($insight->fresh()->getFirstMediaUrl('cover'));
    }

    public function test_updates_without_a_published_document_and_past_events_are_handled(): void
    {
        $draft = LegalDocument::create([
            'collection' => 'regulations', 'number' => 'RAHASIA 1', 'slug' => 'rahasia-1', 'title' => ['id' => 'Draf dokumen'], 'type' => ['id' => 'UU'],
            'legal_status' => ['id' => 'Berlaku'], 'summary' => ['id' => 'x'], 'year' => 2026, 'issued_at' => '2026-01-01', 'status' => 'draft',
        ]);
        RegulatoryUpdate::create(['legal_document_id' => $draft->id, 'title' => ['id' => 'Pembaruan pajak'], 'area' => ['id' => 'Pajak'], 'impact' => 'high', 'status' => 'published']);
        foreach (['Acara lampau' => -2, 'Acara depan' => 2] as $title => $days) {
            Event::create(['title' => ['id' => $title], 'format' => ['id' => 'Seminar'], 'starts_at' => now()->addDays($days), 'status' => 'published']);
        }

        $this->get(route('home'))->assertOk()->assertSee('Pembaruan pajak')->assertDontSee('RAHASIA 1')
            ->assertSee('Acara depan')->assertDontSee('Acara lampau');
    }

    public function test_seeding_again_keeps_the_admins_changes(): void
    {
        $this->seed(PortalContentSeeder::class);
        $count = LegalDocument::count();
        LegalDocument::firstOrFail()->delete();
        $this->seed(PortalContentSeeder::class);

        $this->assertSame($count - 1, LegalDocument::count());
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }
}
