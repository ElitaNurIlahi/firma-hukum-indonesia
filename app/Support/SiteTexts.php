<?php

namespace App\Support;

use App\Models\SiteText;
use Illuminate\Support\Facades\Cache;

/**
 * Interface texts an admin can change. Defaults live in lang/{locale}/portal.php;
 * only the differences are stored, so clearing a field brings the default back.
 */
class SiteTexts
{
    public const LOCALES = ['id', 'en'];

    private const CACHE_KEY = 'site-texts';

    /** Put the stored texts in front of the language files for this request. */
    public static function apply(): void
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, fn (): array => SiteText::query()
            ->get()
            ->groupBy('locale')
            ->map(fn ($texts) => $texts->mapWithKeys(fn (SiteText $text): array => ['portal.'.$text->key => $text->value])->all())
            ->all());

        foreach ($stored as $locale => $lines) {
            // addLines() marks the group as loaded, so the file has to be read first.
            app('translator')->load('*', 'portal', $locale);
            app('translator')->addLines($lines, $locale);
        }
    }

    /**
     * Editable texts of one group, keyed like `home.hero_copy`. Plain lists stay together;
     * menu items are [label, description] pairs and become `….0` and `….1`.
     *
     * @return array<string, string|list<string>>
     */
    public static function defaults(string $locale, string $group): array
    {
        $texts = require lang_path("$locale/portal.php");

        return self::flatten($texts[$group] ?? [], $group);
    }

    /**
     * @return list<string>
     */
    public static function groups(): array
    {
        return array_keys(require lang_path('id/portal.php'));
    }

    /**
     * @return array<string, string|list<string>>
     */
    public static function stored(string $locale): array
    {
        return SiteText::query()->where('locale', $locale)->get()->pluck('value', 'key')->all();
    }

    /**
     * @param  string|list<string>  $value
     */
    public static function save(string $locale, string $key, string|array $value, ?int $userId = null): void
    {
        $default = self::defaults($locale, explode('.', $key)[0])[$key] ?? null;

        if ($value === '' || $value === [] || $value === $default) {
            SiteText::query()->where(['locale' => $locale, 'key' => $key])->delete();
        } else {
            SiteText::query()->updateOrCreate(['locale' => $locale, 'key' => $key], ['value' => $value, 'updated_by' => $userId]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @param  array<int|string, mixed>  $texts
     * @return array<string, string|list<string>>
     */
    private static function flatten(array $texts, string $prefix): array
    {
        $flat = [];

        foreach ($texts as $name => $value) {
            $key = "$prefix.$name";
            $isPlainList = is_array($value) && array_is_list($value) && ! str_ends_with($prefix, '.items');
            $flat += is_array($value) && ! $isPlainList ? self::flatten($value, $key) : [$key => $value];
        }

        return $flat;
    }
}
