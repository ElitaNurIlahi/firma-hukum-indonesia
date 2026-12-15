<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Support\PortalContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ClinicController extends Controller
{
    public function index(Request $request): View
    {
        $categories = PortalContent::clinicCategories();
        $category = $this->queryText($request, 'category');
        $category = array_key_exists($category, $categories) ? $category : null;

        return view('clinic.index', [
            'categories' => $categories,
            'category' => $category,
            'questions' => PortalContent::clinic($category),
        ]);
    }

    public function show(string $slug): View
    {
        $question = PortalContent::clinicQuestion($slug);

        abort_unless($question, 404);

        return view('clinic.show', [
            'question' => $question,
            'categories' => PortalContent::clinicCategories(),
            'document' => $question['related_doc'] ? PortalContent::document($question['related_doc']) : null,
            'related' => PortalContent::clinic()
                ->where('slug', '!=', $slug)
                ->sortByDesc(fn (array $item): bool => $item['category'] === $question['category'])
                ->take(3),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $categories = PortalContent::clinicCategories();

        $formUrl = LaravelLocalization::getURLFromRouteNameTranslated(app()->getLocale(), 'routes.clinic').'#ajukan';

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'category' => ['required', Rule::in(array_keys($categories))],
            'question' => ['required', 'string', 'min:20', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        // The form sits far down the page: land on it so the errors are visible.
        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo($formUrl);
        }

        $data = $validator->validated();

        Consultation::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'meeting_mode' => null,
            'case_summary' => '['.__('portal.clinic.title').': '.$categories[$data['category']].'] '.$data['question'],
            'status' => 'new',
            'consent_at' => now(),
        ]);

        return redirect()
            ->to($formUrl)
            ->with('clinic_sent', true);
    }
}
