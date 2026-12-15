<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\Office;
use App\Models\PracticeArea;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Demo CMS content so the public site can be reviewed locally.
 *
 * Every record is visibly marked as sample content (lawyer positions, office details,
 * and the insight category). Awards and testimonials are deliberately NOT seeded: the
 * project only shows those from real, approved data.
 *
 * Run explicitly: php artisan db:seed --class=DemoContentSeeder
 * Idempotent: records are matched by slug and updated in place.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoContentSeeder must not run in production.');
        }

        $areas = $this->practiceAreas();
        $lawyers = $this->lawyers($areas);
        $this->insights($areas, $lawyers);
        $this->office();
    }

    /**
     * @return array<string, PracticeArea>
     */
    private function practiceAreas(): array
    {
        $areas = [
            ['korporasi-ma', 'corporate-ma', 'Korporasi & Merger-Akuisisi', 'Corporate & M&A',
                'Pendirian dan restrukturisasi perusahaan, uji tuntas, serta transaksi merger dan akuisisi.',
                'Incorporation and restructuring, due diligence, and merger and acquisition transactions.'],
            ['ketenagakerjaan', 'employment', 'Ketenagakerjaan', 'Employment',
                'Perjanjian kerja, peraturan perusahaan, alih daya, hingga penyelesaian perselisihan hubungan industrial.',
                'Employment contracts, company regulations, outsourcing, and industrial relations disputes.'],
            ['data-pribadi-teknologi', 'data-privacy-technology', 'Pelindungan Data & Teknologi', 'Data Protection & Technology',
                'Program kepatuhan UU PDP, kontrak teknologi, dan penanganan insiden kebocoran data.',
                'PDP Law compliance programmes, technology contracts, and data breach response.'],
            ['sengketa', 'disputes', 'Penyelesaian Sengketa', 'Dispute Resolution',
                'Litigasi perdata dan niaga, arbitrase, serta mediasi untuk sengketa bisnis.',
                'Civil and commercial litigation, arbitration, and mediation of business disputes.'],
            ['perizinan-regulasi', 'licensing-regulatory', 'Perizinan & Regulasi', 'Licensing & Regulatory',
                'Perizinan berusaha berbasis risiko, pemetaan kewajiban regulasi, dan hubungan dengan regulator.',
                'Risk-based business licensing, regulatory obligation mapping, and regulator engagement.'],
            ['kekayaan-intelektual', 'intellectual-property', 'Kekayaan Intelektual', 'Intellectual Property',
                'Pendaftaran dan perpanjangan merek, lisensi, serta penegakan hak kekayaan intelektual.',
                'Trademark filing and renewal, licensing, and enforcement of intellectual property rights.'],
        ];

        $result = [];

        foreach ($areas as $index => [$slugId, $slugEn, $nameId, $nameEn, $summaryId, $summaryEn]) {
            $result[$slugId] = PracticeArea::updateOrCreate(['slug_id' => $slugId], [
                'slug_en' => $slugEn,
                'name' => ['id' => $nameId, 'en' => $nameEn],
                'summary' => ['id' => $summaryId, 'en' => $summaryEn],
                'content' => ['id' => "<p>{$summaryId}</p>", 'en' => "<p>{$summaryEn}</p>"],
                'status' => 'published',
                'published_at' => now()->subMonth(),
                'sort_order' => $index + 1,
            ]);
        }

        return $result;
    }

    /**
     * @param  array<string, PracticeArea>  $areas
     * @return array<string, Lawyer>
     */
    private function lawyers(array $areas): array
    {
        // Fictional people; the position label says so on the page.
        $people = [
            ['andini-pratama', 'Andini Pratama', 'Partner', 'Partner', ['korporasi-ma', 'perizinan-regulasi']],
            ['bagus-wicaksono', 'Bagus Wicaksono', 'Partner', 'Partner', ['sengketa', 'ketenagakerjaan']],
            ['citra-lestari', 'Citra Lestari', 'Associate Senior', 'Senior Associate', ['data-pribadi-teknologi', 'kekayaan-intelektual']],
            ['dimas-saputra', 'Dimas Saputra', 'Associate', 'Associate', ['ketenagakerjaan', 'korporasi-ma']],
        ];

        $result = [];

        foreach ($people as $index => [$slug, $name, $positionId, $positionEn, $areaSlugs]) {
            $lawyer = Lawyer::updateOrCreate(['slug_id' => $slug], [
                'slug_en' => $slug,
                'name' => ['id' => $name, 'en' => $name],
                'position' => ['id' => "{$positionId} (profil contoh)", 'en' => "{$positionEn} (sample profile)"],
                'bio' => ['id' => 'Profil contoh untuk peninjauan tampilan.', 'en' => 'Sample profile for design review.'],
                'status' => 'published',
                'published_at' => now()->subMonth(),
                'sort_order' => $index + 1,
            ]);

            $lawyer->practiceAreas()->sync(collect($areaSlugs)->map(fn (string $area) => $areas[$area]->id));
            $result[$slug] = $lawyer;
        }

        return $result;
    }

    /**
     * @param  array<string, PracticeArea>  $areas
     * @param  array<string, Lawyer>  $lawyers
     */
    private function insights(array $areas, array $lawyers): void
    {
        $category = Category::updateOrCreate(['slug_id' => 'contoh'], [
            'slug_en' => 'sample',
            'name' => ['id' => 'Contoh', 'en' => 'Sample'],
        ]);

        $insights = [
            [
                'slug_id' => 'kuhp-baru-pidana-korporasi',
                'slug_en' => 'new-criminal-code-corporate-liability',
                'featured' => true,
                'days_ago' => 3,
                'areas' => ['korporasi-ma', 'sengketa'],
                'lawyers' => ['andini-pratama', 'bagus-wicaksono'],
                'title' => [
                    'id' => 'KUHP baru sudah berlaku: saatnya meninjau ulang kepatuhan korporasi',
                    'en' => 'The new Criminal Code is in force: time to review corporate compliance',
                ],
                'excerpt' => [
                    'id' => 'Sejak 2 Januari 2026, KUHP nasional menempatkan korporasi sebagai subjek tindak pidana. Ini yang perlu diperiksa direksi.',
                    'en' => 'Since 2 January 2026, the national Criminal Code treats corporations as subjects of criminal offences. Here is what boards should check.',
                ],
                'content' => [
                    'id' => '<p>UU No. 1 Tahun 2023 tentang Kitab Undang-Undang Hukum Pidana mulai berlaku pada 2 Januari 2026, tiga tahun setelah diundangkan. Salah satu perubahan terpenting bagi dunia usaha adalah pengaturan korporasi sebagai subjek tindak pidana secara umum, tidak lagi hanya dalam undang-undang sektoral.</p><h2>Kapan korporasi dapat dimintai pertanggungjawaban</h2><p>Secara garis besar, tindak pidana dapat dipertanggungjawabkan kepada korporasi apabila perbuatan itu termasuk dalam lingkup usaha korporasi, menguntungkan korporasi secara melawan hukum, atau diterima sebagai kebijakan korporasi. Korporasi juga berisiko apabila tidak melakukan langkah pencegahan atau membiarkan terjadinya tindak pidana.</p><h2>Langkah praktis</h2><ul><li>Petakan kegiatan usaha yang paling berisiko dan pastikan ada kebijakan tertulis.</li><li>Dokumentasikan langkah pencegahan: pelatihan, saluran pelaporan, dan pengawasan.</li><li>Tinjau kewenangan pengurus dan pihak yang bertindak atas nama korporasi.</li></ul><p>Artikel ini adalah konten contoh untuk peninjauan tampilan dan bukan nasihat hukum.</p>',
                    'en' => '<p>Law No. 1 of 2023 on the Criminal Code took effect on 2 January 2026, three years after promulgation. One of the most important changes for business is that corporations are now treated generally as subjects of criminal offences, not only under sector-specific laws.</p><h2>When a corporation can be held liable</h2><p>Broadly, an offence may be attributed to a corporation where the act falls within its line of business, unlawfully benefits it, or is accepted as corporate policy. A corporation is also exposed where it fails to take preventive measures or allows the offence to occur.</p><h2>Practical steps</h2><ul><li>Map the riskiest business activities and make sure written policies exist.</li><li>Document preventive measures: training, reporting channels, and oversight.</li><li>Review the authority of officers and anyone acting on the corporation’s behalf.</li></ul><p>This article is sample content for design review and is not legal advice.</p>',
                ],
            ],
            [
                'slug_id' => 'kebocoran-data-kewajiban-pengendali',
                'slug_en' => 'data-breach-controller-duties',
                'featured' => false,
                'days_ago' => 9,
                'areas' => ['data-pribadi-teknologi'],
                'lawyers' => ['citra-lestari'],
                'title' => [
                    'id' => 'Terjadi kebocoran data pribadi: apa kewajiban perusahaan?',
                    'en' => 'A personal data breach happened: what must the company do?',
                ],
                'excerpt' => [
                    'id' => 'UU PDP mewajibkan pemberitahuan tertulis paling lambat 3 x 24 jam kepada subjek data dan lembaga pelindungan data.',
                    'en' => 'The PDP Law requires written notice within 3 x 24 hours to data subjects and the data protection authority.',
                ],
                'content' => [
                    'id' => '<p>Ketika terjadi kegagalan pelindungan data pribadi, pengendali data wajib menyampaikan pemberitahuan secara tertulis paling lambat 3 x 24 jam kepada subjek data pribadi dan lembaga pelindungan data pribadi.</p><h2>Isi pemberitahuan</h2><p>Pemberitahuan setidaknya memuat data pribadi yang terungkap, kapan dan bagaimana data terungkap, serta upaya penanganan dan pemulihan yang dilakukan pengendali.</p><h2>Risiko sanksi</h2><p>Pelanggaran kewajiban ini dapat dikenai sanksi administratif, termasuk denda administratif hingga 2% dari pendapatan tahunan.</p><p>Artikel ini adalah konten contoh untuk peninjauan tampilan dan bukan nasihat hukum.</p>',
                    'en' => '<p>When personal data protection fails, the data controller must give written notice within 3 x 24 hours to the data subjects and the personal data protection authority.</p><h2>What the notice covers</h2><p>The notice must at least state which personal data was exposed, when and how it was exposed, and the handling and recovery steps the controller has taken.</p><h2>Sanction risk</h2><p>Breaching this duty can lead to administrative sanctions, including administrative fines of up to 2% of annual revenue.</p><p>This article is sample content for design review and is not legal advice.</p>',
                ],
            ],
            [
                'slug_id' => 'kompensasi-pkwt-panduan-hr',
                'slug_en' => 'fixed-term-compensation-hr-guide',
                'featured' => false,
                'days_ago' => 16,
                'areas' => ['ketenagakerjaan'],
                'lawyers' => ['bagus-wicaksono', 'dimas-saputra'],
                'title' => [
                    'id' => 'Menghitung uang kompensasi PKWT: panduan singkat untuk tim HR',
                    'en' => 'Calculating fixed-term contract compensation: a short guide for HR',
                ],
                'excerpt' => [
                    'id' => 'Satu bulan upah untuk 12 bulan masa kerja, dihitung proporsional untuk masa kerja lainnya.',
                    'en' => 'One month’s wages for 12 months of service, pro-rated for other periods.',
                ],
                'content' => [
                    'id' => '<p>PP No. 35 Tahun 2021 mewajibkan pengusaha memberikan uang kompensasi ketika perjanjian kerja waktu tertentu (PKWT) berakhir, bagi pekerja dengan masa kerja paling sedikit satu bulan secara terus-menerus.</p><h2>Rumus dasar</h2><p>PKWT 12 bulan terus-menerus mendapat kompensasi satu bulan upah. Untuk masa kerja lain, gunakan rumus proporsional: masa kerja (bulan) dibagi 12, dikalikan satu bulan upah.</p><h2>Saat kontrak diperpanjang</h2><p>Kompensasi dibayarkan ketika PKWT pertama berakhir, sebelum perpanjangan dimulai.</p><p>Artikel ini adalah konten contoh untuk peninjauan tampilan dan bukan nasihat hukum.</p>',
                    'en' => '<p>Government Regulation No. 35 of 2021 requires employers to pay compensation when a fixed-term employment agreement (PKWT) ends, for employees with at least one month of continuous service.</p><h2>The basic formula</h2><p>A 12-month continuous PKWT earns one month’s wages. For other periods, pro-rate it: months of service divided by 12, multiplied by one month’s wages.</p><h2>When the contract is extended</h2><p>Compensation is paid when the first PKWT ends, before the extension begins.</p><p>This article is sample content for design review and is not legal advice.</p>',
                ],
            ],
            [
                'slug_id' => 'perseroan-perorangan-umkm',
                'slug_en' => 'individual-company-smes',
                'featured' => false,
                'days_ago' => 24,
                'areas' => ['korporasi-ma', 'perizinan-regulasi'],
                'lawyers' => ['andini-pratama'],
                'title' => [
                    'id' => 'Perseroan perorangan: badan hukum untuk usaha mikro dan kecil',
                    'en' => 'The individual company: a legal entity for micro and small businesses',
                ],
                'excerpt' => [
                    'id' => 'Didirikan satu orang lewat surat pernyataan elektronik, tanpa akta notaris.',
                    'en' => 'Set up by one person through an electronic statement, without a notarial deed.',
                ],
                'content' => [
                    'id' => '<p>Perseroan perorangan adalah badan hukum yang memenuhi kriteria usaha mikro dan kecil, didirikan oleh satu orang warga negara Indonesia berusia paling rendah 17 tahun.</p><h2>Pendirian</h2><p>Pendiri mengisi surat pernyataan pendirian secara elektronik yang didaftarkan kepada Menteri Hukum. Tidak diperlukan akta notaris.</p><h2>Ketika usaha tumbuh</h2><p>Jika tidak lagi memenuhi kriteria usaha mikro dan kecil, perseroan perorangan wajib berubah menjadi perseroan persekutuan modal.</p><p>Artikel ini adalah konten contoh untuk peninjauan tampilan dan bukan nasihat hukum.</p>',
                    'en' => '<p>An individual company is a legal entity that meets the micro and small business criteria, founded by one Indonesian citizen aged at least 17.</p><h2>Setting it up</h2><p>The founder completes an electronic statement of establishment registered with the Minister of Law. No notarial deed is required.</p><h2>When the business grows</h2><p>Once it no longer meets the micro and small criteria, the individual company must convert into a capital-partnership company.</p><p>This article is sample content for design review and is not legal advice.</p>',
                ],
            ],
        ];

        foreach ($insights as $data) {
            $insight = Insight::updateOrCreate(['slug_id' => $data['slug_id']], [
                'slug_en' => $data['slug_en'],
                'category_id' => $category->id,
                'title' => $data['title'],
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'status' => 'published',
                'is_featured' => $data['featured'],
                'published_at' => now()->subDays($data['days_ago']),
            ]);

            $insight->practiceAreas()->sync(collect($data['areas'])->map(fn (string $area) => $areas[$area]->id));
            $insight->lawyers()->sync(collect($data['lawyers'])->map(fn (string $lawyer) => $lawyers[$lawyer]->id));
        }
    }

    private function office(): void
    {
        Office::updateOrCreate(['email' => 'kantor@example.com'], [
            'name' => ['id' => 'Kantor Pusat (contoh)', 'en' => 'Head Office (sample)'],
            'address' => ['id' => 'Alamat contoh, Jakarta Selatan', 'en' => 'Sample address, South Jakarta'],
            'opening_hours' => ['id' => 'Senin–Jumat, 09.00–17.00 WIB', 'en' => 'Monday–Friday, 09:00–17:00 WIB'],
            'phone' => '+62 21 0000 0000',
            'is_primary' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }
}
