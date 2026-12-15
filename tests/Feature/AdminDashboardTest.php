<?php

namespace Tests\Feature;

use App\Filament\Widgets\ContentSummary;
use App\Filament\Widgets\LatestConsultations;
use App\Filament\Widgets\PendingWork;
use App\Models\Consultation;
use App\Models\User;
use Database\Seeders\AccessControlSeeder;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([AccessControlSeeder::class, PortalContentSeeder::class]);
    }

    public function test_super_admin_sees_pending_work_and_content_counts(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $consultation = Consultation::create(['name' => 'Nama', 'email' => 'a@example.test', 'case_summary' => 'Isi', 'status' => 'new', 'consent_at' => now()]);

        $this->get('/admin')->assertOk()->assertSee('Lihat situs')->assertSee('Buat konten');
        Livewire::test(PendingWork::class)->assertSee('Konsultasi baru')->assertSeeHtml('data-waiting');
        Livewire::test(LatestConsultations::class)->assertSee('No. '.$consultation->id)->assertSee('Baru');
        Livewire::test(ContentSummary::class)->assertSee('Peraturan & putusan')->assertSeeInOrder(['Peraturan', '11', '0', '11']);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function roles(): array
    {
        return ['Editor' => ['Editor'], 'Penulis' => ['Penulis'], 'HR' => ['HR'], 'Resepsionis' => ['Resepsionis / Legal Admin']];
    }

    #[DataProvider('roles')]
    public function test_dashboard_opens_for_every_role(string $role): void
    {
        $this->actingAs(User::factory()->create()->assignRole($role));

        $this->get('/admin')->assertOk();
    }

    public function test_writers_do_not_see_client_data(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Penulis'));

        $this->assertFalse(PendingWork::canView());
        $this->assertFalse(LatestConsultations::canView());
        $this->assertTrue(ContentSummary::canView());
        Livewire::test(ContentSummary::class)->assertDontSee('Peraturan & putusan');
    }
}
