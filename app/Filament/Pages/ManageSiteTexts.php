<?php

namespace App\Filament\Pages;

use App\Support\SiteTexts;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

class ManageSiteTexts extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    protected static ?int $navigationSort = -1;

    protected static string $view = 'filament.pages.manage-site-texts';

    protected static ?string $slug = 'teks-situs';

    protected static ?string $title = 'Teks situs';

    #[Locked]
    public string $group = 'home';

    /** @var array<string, array<string, ?string>>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('update_site_setting') ?? false;
    }

    public static function getNavigationGroup(): ?string
    {
        return __('cms.groups.Website content');
    }

    public function mount(): void
    {
        $group = request()->query('bagian', 'home');
        abort_unless(in_array($group, SiteTexts::groups(), true), 404);
        $this->group = $group;

        $state = [];
        foreach (SiteTexts::LOCALES as $locale) {
            $stored = SiteTexts::stored($locale);
            foreach (SiteTexts::defaults($locale, $group) as $key => $default) {
                $state[$locale][self::field($key)] = self::text($stored[$key] ?? $default);
            }
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        $sections = [];
        foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $locale => $label) {
            $fields = [];
            foreach (SiteTexts::defaults($locale, $this->group) as $key => $default) {
                $fields[] = $this->textField($locale, $key, $default);
            }
            $sections[] = Section::make($label)->schema($fields)->columnSpan(1);
        }

        return $form->schema($sections)->columns(['default' => 1, 'lg' => 2])->statePath('data');
    }

    /**
     * @return array<string, string>
     */
    public function groupLabels(): array
    {
        return collect(SiteTexts::groups())
            ->mapWithKeys(fn (string $group): array => [$group => self::label("cms.text_groups.$group", $group)])
            ->all();
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $state = $this->form->getState();
        foreach (SiteTexts::LOCALES as $locale) {
            foreach (SiteTexts::defaults($locale, $this->group) as $key => $default) {
                $value = trim((string) ($state[$locale][self::field($key)] ?? ''));
                SiteTexts::save($locale, $key, is_array($default) ? self::lines($value) : $value, auth()->id());

                // A cleared field goes back to the default; show that.
                if ($value === '') {
                    $this->data[$locale][self::field($key)] = self::text($default);
                }
            }
        }

        Notification::make()->title('Teks situs tersimpan')->success()->send();
    }

    /**
     * @param  string|list<string>  $default
     */
    private function textField(string $locale, string $key, string|array $default): Field
    {
        $isList = is_array($default);
        $name = $locale.'.'.self::field($key);
        $field = $isList || mb_strlen($default) > 70
            ? Textarea::make($name)->rows($isList ? min(8, count($default) + 1) : 3)
            : TextInput::make($name);

        preg_match_all('/:[a-z]+\b/', $isList ? '' : $default, $matches);
        $placeholders = $matches[0];

        return $field
            ->label($this->keyLabel($key))
            ->maxLength(2000)
            ->helperText(match (true) {
                $isList => 'Satu item per baris.',
                $placeholders !== [] => 'Pertahankan '.implode(', ', $placeholders).'; diganti otomatis oleh sistem.',
                default => null,
            })
            ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail) use ($placeholders): void {
                foreach ($placeholders as $placeholder) {
                    if (filled($value) && ! str_contains((string) $value, $placeholder)) {
                        $fail("Teks ini harus memuat $placeholder.");
                    }
                }
            });
    }

    /** "pillars.research.items.database.1" becomes "Research › Database › Deskripsi". */
    private function keyLabel(string $key): string
    {
        $parts = array_slice(explode('.', $key), 1);

        if (str_contains($key, '.items.')) {
            $index = array_key_last($parts);
            $parts[$index] = $parts[$index] === '0' ? 'Nama' : 'Deskripsi';
        }

        return collect($parts)
            ->reject(fn (string $part): bool => $part === 'items')
            ->map(fn (string $part): string => self::label("cms.text_keys.$part", $part))
            ->implode(' › ');
    }

    private static function label(string $translation, string $fallback): string
    {
        return Lang::has($translation) ? __($translation) : Str::headline($fallback);
    }

    /** Dots would nest the form state. */
    private static function field(string $key): string
    {
        return str_replace('.', '__', $key);
    }

    /**
     * @param  string|list<string>  $value
     */
    private static function text(string|array $value): string
    {
        return is_array($value) ? implode("\n", $value) : $value;
    }

    /**
     * @return list<string>
     */
    private static function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $value)), filled(...)));
    }
}
