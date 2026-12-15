<?php

namespace Tests\Feature;

use App\Filament\Resources\AnalysisSeriesResource\Pages\CreateAnalysisSeries;
use App\Filament\Resources\AvailabilityExceptionResource\Pages\CreateAvailabilityException;
use App\Filament\Resources\AvailabilityRuleResource\Pages\CreateAvailabilityRule;
use App\Filament\Resources\AwardResource\Pages\CreateAward;
use App\Filament\Resources\CaseStudyResource\Pages\CreateCaseStudy;
use App\Filament\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Resources\ClientResource\Pages\CreateClient;
use App\Filament\Resources\ClinicCategoryResource\Pages\CreateClinicCategory;
use App\Filament\Resources\ContactMessageResource\Pages\CreateContactMessage;
use App\Filament\Resources\CourseResource\Pages\CreateCourse;
use App\Filament\Resources\EventResource\Pages\CreateEvent;
use App\Filament\Resources\HomeSectionResource\Pages\CreateHomeSection;
use App\Filament\Resources\InsightResource\Pages\CreateInsight;
use App\Filament\Resources\InsightResource\Pages\EditInsight;
use App\Filament\Resources\InsightResource\Pages\ListInsights;
use App\Filament\Resources\JobResource\Pages\CreateJob;
use App\Filament\Resources\LawyerResource\Pages\CreateLawyer;
use App\Filament\Resources\LegalDocumentResource\Pages\CreateLegalDocument;
use App\Filament\Resources\NavigationItemResource\Pages\CreateNavigationItem;
use App\Filament\Resources\OfficeResource\Pages\CreateOffice;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PracticeAreaResource\Pages\CreatePracticeArea;
use App\Filament\Resources\RedirectResource\Pages\CreateRedirect;
use App\Filament\Resources\RegulatoryUpdateResource\Pages\CreateRegulatoryUpdate;
use App\Filament\Resources\SeoMetadataResource\Pages\CreateSeoMetadata;
use App\Filament\Resources\SeoMetadataResource\Pages\ListSeoMetadata;
use App\Filament\Resources\SiteSettingResource\Pages\CreateSiteSetting;
use App\Filament\Resources\TagResource\Pages\CreateTag;
use App\Filament\Resources\TestimonialResource\Pages\CreateTestimonial;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\Category;
use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\Page;
use App\Models\SeoMetadata;
use App\Models\User;
use Database\Seeders\AccessControlSeeder;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CmsResourceFormsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AccessControlSeeder::class);
        $this->admin = User::factory()->create(['name' => 'Admin Uji']);
        $this->admin->assignRole('Super Admin');
        $this->actingAs($this->admin);
    }

    /**
     * Only what an editor must fill in; optional fields stay blank on purpose.
     *
     * @return array<string, array{class-string, array<string, mixed>}>
     */
    public static function createForms(): array
    {
        $both = fn (string $value): array => ['id' => $value, 'en' => $value];
        $slugs = ['slug_id' => 'contoh-id', 'slug_en' => 'sample-en'];
        $rich = $both('<p>Isi</p>');

        return [
            'category' => [CreateCategory::class, ['name' => $both('Nama')] + $slugs],
            'tag' => [CreateTag::class, ['name' => $both('Nama')] + $slugs],
            'page' => [CreatePage::class, ['title' => $both('Judul'), 'content' => $rich, 'status' => 'draft'] + $slugs],
            'practice area' => [CreatePracticeArea::class, ['name' => $both('Nama'), 'content' => $rich, 'status' => 'draft'] + $slugs],
            'lawyer' => [CreateLawyer::class, ['name' => $both('Nama'), 'position' => $both('Partner'), 'status' => 'draft'] + $slugs],
            'case study' => [CreateCaseStudy::class, ['title' => $both('Judul'), 'content' => $rich, 'status' => 'draft'] + $slugs],
            'insight' => [CreateInsight::class, ['title' => $both('Judul'), 'content' => $rich, 'status' => 'draft'] + $slugs],
            'job' => [CreateJob::class, ['title' => $both('Judul'), 'description' => $rich, 'employment_type' => 'full_time', 'status' => 'draft'] + $slugs],
            'client' => [CreateClient::class, ['name' => $both('Nama'), 'display_mode' => 'name_only']],
            'testimonial' => [CreateTestimonial::class, ['quote' => $both('Kutipan'), 'person_name' => $both('Nama'), 'status' => 'draft']],
            'award' => [CreateAward::class, ['name' => $both('Nama'), 'issuer' => $both('Penerbit'), 'award_year' => 2025, 'status' => 'draft']],
            'office' => [CreateOffice::class, ['name' => $both('Kantor'), 'address' => $both('Alamat')]],
            'home section' => [CreateHomeSection::class, ['block_type' => 'hero', 'content' => $rich]],
            'navigation item' => [CreateNavigationItem::class, ['label' => $both('Tentang'), 'url' => '/id', 'placement' => 'footer']],
            'redirect' => [CreateRedirect::class, ['from_path' => '/lama', 'to_path' => '/baru']],
            'site setting' => [CreateSiteSetting::class, ['key' => 'nama', 'value' => ['a' => 'b']]],
            'availability rule' => [CreateAvailabilityRule::class, ['weekday' => 1, 'starts_at' => '09:00', 'ends_at' => '17:00']],
            'availability exception' => [CreateAvailabilityException::class, ['exception_date' => '2027-01-01']],
            'contact message' => [CreateContactMessage::class, ['name' => 'Nama', 'email' => 'a@example.test', 'message' => 'Halo', 'status' => 'new']],
            'legal document' => [CreateLegalDocument::class, ['collection' => 'regulations', 'number' => 'UU 1/2026', 'slug' => 'uu-1-2026', 'title' => $both('Judul'), 'type' => $both('Undang-Undang'), 'legal_status' => $both('Berlaku'), 'summary' => $both('Ringkasan'), 'year' => 2026, 'issued_at' => '2026-01-02', 'status' => 'published']],
            'regulatory update' => [CreateRegulatoryUpdate::class, ['title' => $both('Judul'), 'area' => $both('Pajak'), 'impact' => 'high', 'status' => 'published']],
            'clinic category' => [CreateClinicCategory::class, ['name' => $both('Nama'), 'slug' => 'nama']],
            'event' => [CreateEvent::class, ['title' => $both('Judul'), 'format' => $both('Seminar'), 'starts_at' => '2027-01-01 09:00', 'status' => 'published']],
            'course' => [CreateCourse::class, ['title' => $both('Judul'), 'topic' => $both('Pajak'), 'level' => $both('Dasar'), 'status' => 'published']],
            'analysis series' => [CreateAnalysisSeries::class, ['title' => $both('Judul'), 'summary' => $both('Ringkasan'), 'status' => 'published']],
            'user' => [CreateUser::class, ['name' => 'Nama', 'email' => 'b@example.test', 'password' => 'rahasia-sekali', 'roles' => ['Editor']]],
        ];
    }

    /**
     * @param  class-string  $page
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('createForms')]
    public function test_records_can_be_created_and_reopened_from_the_panel(string $page, array $data): void
    {
        Livewire::test($page)->fillForm($data)->call('create')->assertHasNoFormErrors();

        $resource = $page::getResource();
        $record = $resource::getModel()::query()->latest('id')->firstOrFail();

        if (isset($data['slug_id'])) {
            $this->assertSame($data['slug_id'], $record->slug_id);
        }

        Livewire::test($resource::getPages()['edit']->getPage(), ['record' => $record->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get($resource::getUrl('index'))->assertOk();
    }

    /**
     * @param  class-string  $page
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('createForms')]
    public function test_blank_forms_report_validation_errors_instead_of_crashing(string $page, array $data): void
    {
        Livewire::test($page)->call('create')->assertHasFormErrors();
    }

    public function test_indonesian_slug_is_an_editable_field(): void
    {
        Livewire::test(CreateInsight::class)->assertFormFieldExists('slug_id', fn (Field $field): bool => $field instanceof TextInput);
    }

    public function test_case_studies_are_anonymized_by_default(): void
    {
        Livewire::test(CreateCaseStudy::class)->assertFormSet(['is_anonymized' => true]);
    }

    public function test_publishing_without_a_date_publishes_now(): void
    {
        Livewire::test(CreateInsight::class)->fillForm([
            'title' => ['id' => 'Judul', 'en' => 'Title'],
            'content' => ['id' => '<p>Isi</p>', 'en' => '<p>Body</p>'],
            'slug_id' => 'judul',
            'slug_en' => 'title',
            'status' => 'published',
        ])->call('create')->assertHasNoFormErrors();

        $this->assertNotNull(Insight::firstOrFail()->published_at);
    }

    public function test_trashed_records_can_be_filtered_and_restored(): void
    {
        $kept = $this->insight('tetap');
        $trashed = $this->insight('terhapus');
        $trashed->delete();

        Livewire::test(ListInsights::class)
            ->assertCanSeeTableRecords([$kept])
            ->assertCanNotSeeTableRecords([$trashed])
            ->filterTable('trashed', false)
            ->assertCanSeeTableRecords([$trashed])
            ->callTableBulkAction('restore', [$trashed]);

        $this->assertFalse($trashed->fresh()->trashed());

        $trashed->delete();
        Livewire::test(EditInsight::class, ['record' => $trashed->getKey()])->assertOk();
    }

    public function test_tables_show_related_names_instead_of_ids(): void
    {
        $category = Category::create(['name' => ['id' => 'Kategori Uji', 'en' => 'Test'], 'slug_id' => 'k', 'slug_en' => 'c']);
        $this->insight('satu', ['category_id' => $category->id, 'author_id' => $this->admin->id]);

        Livewire::test(ListInsights::class)
            ->assertSee('Kategori Uji')
            ->assertTableColumnExists('author.name')
            ->searchTable('Admin Uji')
            ->assertCountTableRecords(1);
    }

    public function test_seo_metadata_table_handles_polymorphic_records(): void
    {
        $page = Page::create(['title' => ['id' => 'A', 'en' => 'A'], 'slug_id' => 'a', 'slug_en' => 'a', 'content' => ['id' => 'x', 'en' => 'x'], 'status' => 'draft']);
        $lawyer = Lawyer::create(['name' => ['id' => 'B', 'en' => 'B'], 'position' => ['id' => 'P', 'en' => 'P'], 'slug_id' => 'b', 'slug_en' => 'b', 'status' => 'draft']);
        foreach ([$page] as $record) {
            $record->seoMetadata()->create(['title' => ['id' => 'T', 'en' => 'T']]);
        }

        Livewire::test(ListSeoMetadata::class)->assertCountTableRecords(SeoMetadata::count());

        Livewire::test(CreateSeoMetadata::class)
            ->fillForm(['seoable_type' => Lawyer::class])
            ->fillForm(['seoable_id' => $lawyer->id, 'title' => ['id' => 'T', 'en' => 'T']])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function insight(string $slug, array $attributes = []): Insight
    {
        return Insight::create($attributes + [
            'title' => ['id' => $slug, 'en' => $slug],
            'slug_id' => $slug,
            'slug_en' => $slug.'-en',
            'content' => ['id' => '<p>x</p>', 'en' => '<p>x</p>'],
            'status' => 'draft',
        ]);
    }
}
