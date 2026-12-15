<?php

namespace Tests\Feature;

use App\Models\PracticeArea;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_published_practice_areas_in_the_selected_language(): void
    {
        PracticeArea::create([
            'name' => [
                'id' => 'Hukum Korporasi',
                'en' => 'Corporate Law',
            ],
            'slug_id' => 'hukum-korporasi',
            'slug_en' => 'corporate-law',
            'summary' => [
                'id' => 'Pendampingan untuk kebutuhan korporasi.',
                'en' => 'Counsel for corporate matters.',
            ],
            'content' => [
                'id' => 'Konten Indonesia.',
                'en' => 'English content.',
            ],
            'status' => 'published',
            'published_at' => now(),
        ]);

        PracticeArea::create([
            'name' => [
                'id' => 'Layanan draf',
                'en' => 'Draft service',
            ],
            'slug_id' => 'layanan-draf',
            'slug_en' => 'draft-service',
            'content' => [
                'id' => 'Belum dipublikasikan.',
                'en' => 'Not published.',
            ],
            'status' => 'draft',
        ]);

        PracticeArea::create([
            'name' => [
                'id' => 'Layanan mendatang',
                'en' => 'Upcoming service',
            ],
            'slug_id' => 'layanan-mendatang',
            'slug_en' => 'upcoming-service',
            'content' => [
                'id' => 'Belum waktunya tampil.',
                'en' => 'Not ready to appear.',
            ],
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);

        $this->withoutMiddleware();

        app()->setLocale('id');

        $this->get('/')
            ->assertOk()
            ->assertSee('Hukum Korporasi')
            ->assertSee('Pendampingan untuk kebutuhan korporasi.')
            ->assertDontSee('Layanan draf')
            ->assertDontSee('Layanan mendatang');

        app()->setLocale('en');

        $this->get('/')
            ->assertOk()
            ->assertSee('Corporate Law')
            ->assertSee('Counsel for corporate matters.')
            ->assertDontSee('Draft service')
            ->assertDontSee('Upcoming service');
    }
}
