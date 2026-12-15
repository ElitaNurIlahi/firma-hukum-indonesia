<?php

namespace Tests\Feature;

use App\Filament\Resources\BookingResource;
use App\Filament\Resources\InsightResource;
use App\Models\Client;
use App\Models\Consultation;
use App\Models\Insight;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ContentSecurityAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_client_and_testimonial_queries_require_written_consent(): void
    {
        $approvedClient = Client::create([
            'name' => ['id' => 'Klien uji', 'en' => 'Test client'],
            'consent_at' => now(),
            'is_active' => true,
        ]);
        $unapprovedClient = Client::create([
            'name' => ['id' => 'Klien lain', 'en' => 'Another client'],
            'is_active' => true,
        ]);

        $approvedTestimonial = Testimonial::create([
            'client_id' => $approvedClient->id,
            'quote' => ['id' => 'Kutipan uji', 'en' => 'Test quote'],
            'person_name' => ['id' => 'Nama uji', 'en' => 'Test name'],
            'consent_at' => now(),
            'status' => 'published',
        ]);
        Testimonial::create([
            'client_id' => $unapprovedClient->id,
            'quote' => ['id' => 'Kutipan tanpa izin', 'en' => 'Unapproved quote'],
            'person_name' => ['id' => 'Nama lain', 'en' => 'Another name'],
            'consent_at' => now(),
            'status' => 'published',
        ]);

        $this->assertSame(
            [$approvedClient->id],
            Client::displayable()->pluck('id')->all(),
        );
        $this->assertSame(
            [$approvedTestimonial->id],
            Testimonial::displayable()->pluck('id')->all(),
        );
    }

    public function test_sensitive_consultation_content_is_encrypted_in_the_database(): void
    {
        $caseSummary = 'Rincian perkara bersifat rahasia.';

        $consultation = Consultation::create([
            'name' => 'Klien uji',
            'email' => 'client@example.test',
            'case_summary' => $caseSummary,
            'consent_at' => now(),
            'status' => 'new',
        ]);

        $storedSummary = $consultation->getRawOriginal('case_summary');

        $this->assertIsString($storedSummary);
        $this->assertStringNotContainsString($caseSummary, $storedSummary);
        $this->assertSame($caseSummary, $consultation->fresh()->case_summary);
    }

    public function test_role_seeder_keeps_author_and_operational_permissions_scoped(): void
    {
        $this->seed(AccessControlSeeder::class);

        $author = Role::findByName('Penulis', 'web');
        $editor = Role::findByName('Editor', 'web');
        $hr = Role::findByName('HR', 'web');
        $receptionist = Role::findByName('Resepsionis / Legal Admin', 'web');

        $this->assertTrue($author->hasPermissionTo('create_insight'));
        $this->assertFalse($author->hasPermissionTo('publish_insight'));
        $this->assertTrue($hr->hasPermissionTo('view_any_job_application'));
        $this->assertFalse($hr->hasPermissionTo('view_any_booking'));
        $this->assertTrue($receptionist->hasPermissionTo('view_any_booking'));
        $this->assertFalse($receptionist->hasPermissionTo('view_any_lawyer'));
        $this->assertTrue($editor->hasPermissionTo('view_any_newsletter_subscriber'));
        $this->assertTrue($editor->hasPermissionTo('update_newsletter_subscriber'));
        $this->assertFalse($editor->hasPermissionTo('view_any_user'));
    }

    public function test_filament_author_can_only_edit_their_own_insights(): void
    {
        $this->seed(AccessControlSeeder::class);

        $author = User::factory()->create();
        $author->assignRole('Penulis');
        $otherAuthor = User::factory()->create();

        $ownInsight = Insight::create([
            'author_id' => $author->id,
            'title' => ['id' => 'Artikel sendiri', 'en' => 'Own article'],
            'slug_id' => 'artikel-sendiri',
            'slug_en' => 'own-article',
            'content' => ['id' => 'Konten', 'en' => 'Content'],
            'status' => 'draft',
        ]);
        $otherInsight = Insight::create([
            'author_id' => $otherAuthor->id,
            'title' => ['id' => 'Artikel lain', 'en' => 'Other article'],
            'slug_id' => 'artikel-lain',
            'slug_en' => 'other-article',
            'content' => ['id' => 'Konten', 'en' => 'Content'],
            'status' => 'draft',
        ]);

        $this->actingAs($author);

        $this->assertTrue(InsightResource::canViewAny());
        $this->assertTrue(InsightResource::canEdit($ownInsight));
        $this->assertFalse(InsightResource::canEdit($otherInsight));
        $this->assertSame(
            [$ownInsight->id],
            InsightResource::getEloquentQuery()->pluck('id')->all(),
        );
        $this->assertFalse(BookingResource::canCreate());
    }

    public function test_filament_admin_pages_render_and_restricted_roles_are_denied(): void
    {
        $this->seed(AccessControlSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $this->actingAs($admin)
            ->get('/admin/pages/create')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/seo-metadatas/create')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/clients')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/bookings')
            ->assertOk();

        foreach ([
            '/admin/home-sections/create',
            '/admin/insights/create',
            '/admin/availability-rules/create',
            '/admin/jobs/create',
            '/admin/users/create',
            '/admin/job-applications',
            '/admin/newsletter-subscribers',
        ] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }

        $author = User::factory()->create();
        $author->assignRole('Penulis');

        $this->actingAs($author)
            ->get('/admin/lawyers')
            ->assertForbidden();
    }
}
