<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Tests\TestCase;

class PortalRobustnessTest extends TestCase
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
    }

    public function test_array_query_parameters_do_not_crash_public_pages(): void
    {
        $this->get(route('research').'?q[]=x&doc[]=y&collection[]=z')->assertOk();
        $this->get(route('clinic.index').'?category[]=x')->assertOk();
        $this->get(route('search').'?q[]=x&scope[]=y')->assertOk()->assertJsonPath('results', []);
    }

    public function test_invalid_clinic_question_returns_to_the_form(): void
    {
        $response = $this->from(route('clinic.index'))->post(route('clinic.ask'), ['category' => 'tidak-ada']);

        $response->assertSessionHasErrors(['name', 'email', 'question', 'consent', 'category']);
        $this->assertStringEndsWith('#ajukan', $response->headers->get('Location'));

        $this->withSession([])->get(route('clinic.index'))->assertSee('Kategori yang dipilih tidak valid.');
    }

    public function test_interface_text_is_not_double_encoded(): void
    {
        foreach (['id', 'en'] as $locale) {
            $text = file_get_contents(lang_path("$locale/portal.php"));
            $this->assertDoesNotMatchRegularExpression('/\x{00E2}\x{20AC}|\x{00C2}[\x{00A0}-\x{00BF}]/u', $text);
        }

        foreach (glob(resource_path('views/*/*.blade.php')) as $view) {
            $this->assertDoesNotMatchRegularExpression('/\x{00E2}\x{20AC}|\x{00C2}[\x{00A0}-\x{00BF}]/u', file_get_contents($view), $view);
        }
    }
}
