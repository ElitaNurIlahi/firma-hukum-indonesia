<?php

namespace App\Support;

/**
 * The four navigation pillars shared by the mega-menu and the footer.
 *
 * Items without a destination yet are flagged `soon` so the UI never shows a dead link
 * pretending to be a finished feature.
 */
class Navigation
{
    /**
     * @return array<string, array{label: string, summary: string, items: list<array{key: string, label: string, description: string, url: string, soon: bool, pro: bool}>}>
     */
    public static function pillars(): array
    {
        $home = route('home');
        $research = route('research');
        $clinic = route('clinic.index');

        $destinations = [
            'research' => [
                'assistant' => [$research.'#asisten', false, true],
                'database' => [$research, false, true],
                'analysis' => [$home.'#analisis', false, true],
                'intelligence' => [$home.'#intelijen', false, true],
                'stories' => [$home.'#wawasan', true, true],
                'campus' => [$home.'#kontak', true, false],
            ],
            'solutions' => [
                'compliance' => [$home.'#layanan', false, false],
                'documents' => [$home.'#layanan', false, false],
                'licensing' => [$home.'#layanan', false, false],
                'consultation' => [$clinic.'#ajukan', false, false],
                'drafting' => [$home.'#layanan', false, false],
                'corporate' => [$home.'#layanan', false, false],
            ],
            'insights' => [
                'news' => [$home.'#wawasan', false, false],
                'clinic' => [$clinic, false, false],
                'journal' => [$home.'#indeks', true, false],
                'stream' => [$home.'#indeks', true, false],
                'privacy' => [route('research', ['q' => app()->getLocale() === 'en' ? 'personal data' : 'data pribadi']), false, false],
                'infographics' => [$home.'#indeks', true, false],
            ],
            'firm' => [
                'events' => [$home.'#acara', false, false],
                'courses' => [$home.'#kelas', false, false],
                'advocate' => [$home.'#pkpa', false, false],
                'awards' => [$home.'#penghargaan', false, false],
                'people' => [$home.'#praktisi', false, false],
                'contact' => [$home.'#kontak', false, false],
            ],
        ];

        $pillars = [];

        foreach ($destinations as $pillar => $items) {
            $pillars[$pillar] = [
                'label' => __("portal.pillars.$pillar.label"),
                'summary' => __("portal.pillars.$pillar.summary"),
                'items' => [],
            ];

            foreach ($items as $key => [$url, $soon, $pro]) {
                [$label, $description] = __("portal.pillars.$pillar.items.$key");

                $pillars[$pillar]['items'][] = compact('key', 'label', 'description', 'url', 'soon', 'pro');
            }
        }

        return $pillars;
    }
}
