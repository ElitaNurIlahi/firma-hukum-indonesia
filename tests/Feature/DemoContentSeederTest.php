<?php

namespace Tests\Feature;

use App\Models\Award;
use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\PracticeArea;
use App\Models\Testimonial;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_content_fills_the_homepage_and_is_idempotent(): void
    {
        $this->seed(DemoContentSeeder::class);
        $this->seed(DemoContentSeeder::class);

        $this->assertSame(6, PracticeArea::count());
        $this->assertSame(4, Lawyer::count());
        $this->assertSame(4, Insight::count());

        // Claims about the firm are never fabricated.
        $this->assertSame(0, Award::count());
        $this->assertSame(0, Testimonial::count());

        $this->withoutMiddleware();
        app()->setLocale('id');

        $this->get('/')
            ->assertOk()
            ->assertSee('Korporasi &amp; Merger-Akuisisi', false)
            ->assertSee('KUHP baru sudah berlaku')
            ->assertSee('Partner (profil contoh)')
            ->assertSee('Kantor Pusat (contoh)');
    }
}
