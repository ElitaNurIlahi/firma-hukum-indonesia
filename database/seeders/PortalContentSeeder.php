<?php

namespace Database\Seeders;

use App\Models\AnalysisSeries;
use App\Models\ClinicCategory;
use App\Models\ClinicQuestion;
use App\Models\Course;
use App\Models\Event;
use App\Models\LegalDocument;
use App\Models\RegulatoryUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Starting content for the legal portal modules. Only real, verifiable regulations and
 * decisions are listed, and every record is flagged `is_sample` so the site labels it.
 *
 * Each module is filled only while its table is empty, so running this again never
 * overwrites or brings back anything an admin has changed or deleted.
 */
class PortalContentSeeder extends Seeder
{
    private const SOURCE_BPK = 'https://peraturan.bpk.go.id/';

    private const SOURCE_MK = 'https://www.mkri.id/';

    public function run(): void
    {
        if (LegalDocument::withTrashed()->doesntExist()) {
            foreach ($this->documents() as $index => $item) {
                LegalDocument::create([
                    'collection' => $item['collection'],
                    'number' => $item['number'],
                    'slug' => $item['slug'],
                    'title' => $item['title'],
                    'type' => $this->both($item['type']),
                    'legal_status' => $item['status'],
                    'summary' => $item['summary'],
                    'year' => $item['year'],
                    'issued_at' => $item['issued_at'],
                    'source_url' => $item['source'],
                    'status' => 'published',
                    'is_sample' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (RegulatoryUpdate::withTrashed()->doesntExist()) {
            foreach ($this->intelligence() as $index => $item) {
                RegulatoryUpdate::create([
                    'legal_document_id' => $this->documentId($item['related']),
                    'title' => $item['title'],
                    'area' => $item['area'],
                    'impact' => $item['impact'],
                    'status' => 'published',
                    'is_sample' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        if (ClinicCategory::doesntExist()) {
            foreach ($this->clinicCategories() as $slug => [$nameId, $nameEn]) {
                ClinicCategory::create([
                    'slug' => $slug,
                    'name' => ['id' => $nameId, 'en' => $nameEn],
                    'sort_order' => ClinicCategory::count() + 1,
                ]);
            }
        }

        if (ClinicQuestion::withTrashed()->doesntExist()) {
            foreach ($this->clinicQuestions() as $item) {
                $category = ClinicCategory::firstWhere('slug', $item['category']);
                if ($category === null) {
                    continue;
                }

                ClinicQuestion::create([
                    'clinic_category_id' => $category->id,
                    'legal_document_id' => $item['related_doc'] ? $this->documentId($item['related_doc']) : null,
                    'title' => $item['title'],
                    'slug' => $item['slug'],
                    'excerpt' => $item['excerpt'],
                    'content' => array_map($this->html(...), $item['body']),
                    'legal_basis' => implode("\n", $item['basis']),
                    'status' => 'published',
                    'published_at' => $item['date'],
                    'is_sample' => true,
                ]);
            }
        }

        if (Event::withTrashed()->doesntExist()) {
            foreach ($this->events() as $item) {
                Event::create($item + ['status' => 'published', 'is_sample' => true]);
            }
        }

        if (Course::withTrashed()->doesntExist()) {
            foreach ($this->courses() as $index => $item) {
                unset($item['slug']);
                Course::create($item + ['status' => 'published', 'is_sample' => true, 'sort_order' => $index + 1]);
            }
        }

        if (AnalysisSeries::withTrashed()->doesntExist()) {
            foreach ($this->analysisSeries() as $index => $item) {
                AnalysisSeries::create([
                    'title' => $item['title'],
                    'summary' => $item['copy'],
                    'status' => 'published',
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }

    private function documentId(string $slug): ?int
    {
        return LegalDocument::firstWhere('slug', $slug)?->id;
    }

    /**
     * @param  string|array{id: string, en: string}  $value
     * @return array{id: string, en: string}
     */
    private function both(string|array $value): array
    {
        return is_array($value) ? $value : ['id' => $value, 'en' => $value];
    }

    /**
     * @param  list<array{string, string}>  $sections
     */
    private function html(array $sections): string
    {
        return implode('', array_map(
            fn (array $section): string => '<h2>'.e($section[0]).'</h2><p>'.e($section[1]).'</p>',
            $sections,
        ));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function events(): array
    {
        $base = Carbon::now()->startOfWeek()->addWeeks(2)->setTime(9, 0);

        return [
            ['starts_at' => $base->copy()->addDays(1), 'format' => ['id' => 'Seminar daring', 'en' => 'Online seminar'], 'title' => ['id' => 'KUHP baru dan pertanggungjawaban pidana korporasi', 'en' => 'The new Criminal Code and corporate criminal liability']],
            ['starts_at' => $base->copy()->addDays(9), 'format' => ['id' => 'Pelatihan in-house', 'en' => 'In-house training'], 'title' => ['id' => 'Menyusun program kepatuhan pelindungan data pribadi', 'en' => 'Building a personal data protection compliance programme']],
            ['starts_at' => $base->copy()->addDays(16), 'format' => ['id' => 'Lokakarya', 'en' => 'Workshop'], 'title' => ['id' => 'Merancang PKWT dan alih daya yang patuh', 'en' => 'Drafting compliant fixed-term and outsourcing arrangements']],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function documents(): array
    {
        return [
            [
                'slug' => 'uu-1-2023-kuhp',
                'collection' => 'regulations',
                'number' => 'UU No. 1 Tahun 2023',
                'type' => 'UU',
                'year' => 2023,
                'issued_at' => '2023-01-02',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => ['id' => 'Kitab Undang-Undang Hukum Pidana', 'en' => 'Criminal Code'],
                'summary' => [
                    'id' => 'KUHP nasional yang menggantikan Wetboek van Strafrecht peninggalan kolonial. Mulai berlaku tiga tahun sejak diundangkan, yaitu 2 Januari 2026, dan mengatur antara lain pertanggungjawaban pidana korporasi.',
                    'en' => 'The national Criminal Code replacing the colonial-era Wetboek van Strafrecht. It took effect three years after promulgation, on 2 January 2026, and regulates among other things corporate criminal liability.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'uu-1-2024-ite',
                'collection' => 'regulations',
                'number' => 'UU No. 1 Tahun 2024',
                'type' => 'UU',
                'year' => 2024,
                'issued_at' => '2024-01-02',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'Perubahan Kedua atas UU Informasi dan Transaksi Elektronik',
                    'en' => 'Second Amendment to the Electronic Information and Transactions Law',
                ],
                'summary' => [
                    'id' => 'Mengubah kembali UU No. 11 Tahun 2008, antara lain ketentuan mengenai penyerangan kehormatan, penyebaran informasi bohong, serta kewajiban penyelenggara sistem elektronik terhadap perlindungan anak.',
                    'en' => 'Further amends Law No. 11 of 2008, including provisions on attacks on reputation, the spread of false information, and electronic system operators’ child-protection obligations.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'uu-6-2023-cipta-kerja',
                'collection' => 'regulations',
                'number' => 'UU No. 6 Tahun 2023',
                'type' => 'UU',
                'year' => 2023,
                'issued_at' => '2023-03-31',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'Penetapan Perppu No. 2 Tahun 2022 tentang Cipta Kerja menjadi Undang-Undang',
                    'en' => 'Enactment of Government Regulation in Lieu of Law No. 2 of 2022 on Job Creation into Law',
                ],
                'summary' => [
                    'id' => 'Menetapkan Perppu Cipta Kerja sebagai undang-undang setelah Putusan MK No. 91/PUU-XVIII/2020 menyatakan UU No. 11 Tahun 2020 inkonstitusional bersyarat.',
                    'en' => 'Enacts the Job Creation Perppu as law after Constitutional Court Decision No. 91/PUU-XVIII/2020 declared Law No. 11 of 2020 conditionally unconstitutional.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'uu-4-2023-p2sk',
                'collection' => 'regulations',
                'number' => 'UU No. 4 Tahun 2023',
                'type' => 'UU',
                'year' => 2023,
                'issued_at' => '2023-01-12',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'Pengembangan dan Penguatan Sektor Keuangan',
                    'en' => 'Financial Sector Development and Strengthening',
                ],
                'summary' => [
                    'id' => 'Omnibus sektor keuangan yang menyentuh perbankan, pasar modal, asuransi, dana pensiun, dan memindahkan pengawasan aset kripto ke Otoritas Jasa Keuangan.',
                    'en' => 'A financial-sector omnibus covering banking, capital markets, insurance, and pensions, and moving crypto-asset supervision to the Financial Services Authority.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'uu-27-2022-pdp',
                'collection' => 'regulations',
                'number' => 'UU No. 27 Tahun 2022',
                'type' => 'UU',
                'year' => 2022,
                'issued_at' => '2022-10-17',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => ['id' => 'Pelindungan Data Pribadi', 'en' => 'Personal Data Protection'],
                'summary' => [
                    'id' => 'Kerangka komprehensif pelindungan data pribadi dengan masa penyesuaian dua tahun. Sanksi administratif dapat berupa denda hingga 2% dari pendapatan tahunan.',
                    'en' => 'A comprehensive personal data protection framework with a two-year transition period. Administrative sanctions include fines of up to 2% of annual revenue.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'pp-35-2021',
                'collection' => 'regulations',
                'number' => 'PP No. 35 Tahun 2021',
                'type' => 'PP',
                'year' => 2021,
                'issued_at' => '2021-02-02',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'PKWT, Alih Daya, Waktu Kerja dan Waktu Istirahat, serta Pemutusan Hubungan Kerja',
                    'en' => 'Fixed-Term Employment, Outsourcing, Working Hours and Rest Periods, and Termination of Employment',
                ],
                'summary' => [
                    'id' => 'Peraturan pelaksana klaster ketenagakerjaan, termasuk kewajiban uang kompensasi ketika PKWT berakhir.',
                    'en' => 'Implementing regulation for the employment cluster, including the obligation to pay compensation when a fixed-term contract ends.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'putusan-mk-91-puu-xviii-2020',
                'collection' => 'decisions',
                'number' => '91/PUU-XVIII/2020',
                'type' => ['id' => 'Pengujian UU', 'en' => 'Judicial review'],
                'year' => 2021,
                'issued_at' => '2021-11-25',
                'status' => ['id' => 'Dikabulkan sebagian', 'en' => 'Partially granted'],
                'title' => [
                    'id' => 'Pengujian formil UU No. 11 Tahun 2020 tentang Cipta Kerja',
                    'en' => 'Formal review of Law No. 11 of 2020 on Job Creation',
                ],
                'summary' => [
                    'id' => 'Mahkamah Konstitusi menyatakan UU Cipta Kerja inkonstitusional bersyarat dan memerintahkan perbaikan dalam dua tahun.',
                    'en' => 'The Constitutional Court declared the Job Creation Law conditionally unconstitutional and ordered it to be remedied within two years.',
                ],
                'source' => self::SOURCE_MK,
            ],
            [
                'slug' => 'putusan-mk-168-puu-xxi-2023',
                'collection' => 'decisions',
                'number' => '168/PUU-XXI/2023',
                'type' => ['id' => 'Pengujian UU', 'en' => 'Judicial review'],
                'year' => 2024,
                'issued_at' => '2024-10-31',
                'status' => ['id' => 'Dikabulkan sebagian', 'en' => 'Partially granted'],
                'title' => [
                    'id' => 'Pengujian klaster ketenagakerjaan UU No. 6 Tahun 2023',
                    'en' => 'Review of the employment cluster of Law No. 6 of 2023',
                ],
                'summary' => [
                    'id' => 'Mahkamah Konstitusi mengabulkan sebagian permohonan dan meminta pembentuk undang-undang menyusun undang-undang ketenagakerjaan baru yang terpisah dalam waktu dua tahun.',
                    'en' => 'The Constitutional Court partially granted the petition and asked lawmakers to draft a new, standalone employment law within two years.',
                ],
                'source' => self::SOURCE_MK,
            ],
            [
                'slug' => 'putusan-mk-69-puu-xiii-2015',
                'collection' => 'decisions',
                'number' => '69/PUU-XIII/2015',
                'type' => ['id' => 'Pengujian UU', 'en' => 'Judicial review'],
                'year' => 2016,
                'issued_at' => '2016-10-27',
                'status' => ['id' => 'Dikabulkan sebagian', 'en' => 'Partially granted'],
                'title' => [
                    'id' => 'Pengujian UU Perkawinan tentang perjanjian perkawinan',
                    'en' => 'Review of the Marriage Law on marital agreements',
                ],
                'summary' => [
                    'id' => 'Perjanjian perkawinan dapat dibuat sebelum, pada waktu, atau selama dalam ikatan perkawinan.',
                    'en' => 'A marital agreement may be made before, at the time of, or during the marriage.',
                ],
                'source' => self::SOURCE_MK,
            ],
            [
                'slug' => 'konsolidasi-uu-ite',
                'collection' => 'consolidated',
                'number' => 'UU No. 11 Tahun 2008 jo. UU No. 19 Tahun 2016 jo. UU No. 1 Tahun 2024',
                'type' => ['id' => 'Konsolidasi', 'en' => 'Consolidated'],
                'year' => 2024,
                'issued_at' => '2024-01-02',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'Informasi dan Transaksi Elektronik (naskah konsolidasi)',
                    'en' => 'Electronic Information and Transactions (consolidated text)',
                ],
                'summary' => [
                    'id' => 'Naskah gabungan UU ITE beserta dua perubahannya, agar pasal yang berlaku dapat dibaca dalam satu dokumen.',
                    'en' => 'A combined text of the EIT Law and its two amendments, so the provisions in force can be read in one document.',
                ],
                'source' => self::SOURCE_BPK,
            ],
            [
                'slug' => 'konsolidasi-uu-ketenagakerjaan',
                'collection' => 'consolidated',
                'number' => 'UU No. 13 Tahun 2003 jo. UU No. 6 Tahun 2023',
                'type' => ['id' => 'Konsolidasi', 'en' => 'Consolidated'],
                'year' => 2023,
                'issued_at' => '2023-03-31',
                'status' => ['id' => 'Berlaku', 'en' => 'In force'],
                'title' => [
                    'id' => 'Ketenagakerjaan (naskah konsolidasi)',
                    'en' => 'Manpower (consolidated text)',
                ],
                'summary' => [
                    'id' => 'UU Ketenagakerjaan sebagaimana diubah oleh klaster ketenagakerjaan UU Cipta Kerja.',
                    'en' => 'The Manpower Law as amended by the employment cluster of the Job Creation Law.',
                ],
                'source' => self::SOURCE_BPK,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function intelligence(): array
    {
        return [
            [
                'slug' => 'kuhp-nasional-berlaku',
                'impact' => 'high',
                'area' => ['id' => 'Pidana korporasi', 'en' => 'Corporate crime'],
                'title' => ['id' => 'KUHP nasional berlaku: tinjau kebijakan kepatuhan dan pertanggungjawaban pidana korporasi', 'en' => 'The national Criminal Code is in force: review compliance policies and corporate criminal liability'],
                'related' => 'uu-1-2023-kuhp',
            ],
            [
                'slug' => 'uu-ketenagakerjaan-baru',
                'impact' => 'high',
                'area' => ['id' => 'Ketenagakerjaan', 'en' => 'Employment'],
                'title' => ['id' => 'Penyusunan UU ketenagakerjaan baru pasca-Putusan MK 168/PUU-XXI/2023', 'en' => 'Drafting of a new employment law following Constitutional Court Decision 168/PUU-XXI/2023'],
                'related' => 'putusan-mk-168-puu-xxi-2023',
            ],
            [
                'slug' => 'aturan-pelaksana-pdp',
                'impact' => 'mid',
                'area' => ['id' => 'Data pribadi', 'en' => 'Data privacy'],
                'title' => ['id' => 'Peraturan pelaksana UU PDP: pantau kewajiban teknis pengendali data', 'en' => 'PDP Law implementing regulations: watch the technical duties of data controllers'],
                'related' => 'uu-27-2022-pdp',
            ],
            [
                'slug' => 'aturan-turunan-p2sk',
                'impact' => 'low',
                'area' => ['id' => 'Jasa keuangan', 'en' => 'Financial services'],
                'title' => ['id' => 'Aturan turunan UU P2SK di sektor jasa keuangan', 'en' => 'Implementing rules of the Financial Sector Law'],
                'related' => 'uu-4-2023-p2sk',
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function clinicQuestions(): array
    {
        return [
            [
                'slug' => 'kompensasi-pkwt-berakhir',
                'category' => 'ketenagakerjaan',
                'date' => '2026-11-24',
                'title' => [
                    'id' => 'Apakah karyawan kontrak berhak atas uang kompensasi saat kontraknya berakhir?',
                    'en' => 'Is a fixed-term employee entitled to compensation when the contract ends?',
                ],
                'excerpt' => [
                    'id' => 'Ya. Pengusaha wajib memberikan uang kompensasi kepada pekerja PKWT ketika kontrak berakhir, dengan besaran yang dihitung dari masa kerja.',
                    'en' => 'Yes. Employers must pay compensation to fixed-term (PKWT) employees when the contract ends, calculated on length of service.',
                ],
                'body' => [
                    'id' => [
                        ['Kewajiban kompensasi', 'Sejak berlakunya klaster ketenagakerjaan UU Cipta Kerja, pengusaha wajib memberikan uang kompensasi kepada pekerja dengan perjanjian kerja waktu tertentu (PKWT) ketika PKWT berakhir. Kewajiban ini berlaku bagi pekerja yang telah mempunyai masa kerja paling sedikit satu bulan secara terus-menerus.'],
                        ['Cara menghitung', 'Untuk PKWT selama 12 bulan secara terus-menerus, kompensasi diberikan sebesar satu bulan upah. Untuk masa kerja kurang atau lebih dari 12 bulan, besarannya dihitung secara proporsional: masa kerja dibagi 12, dikalikan satu bulan upah.'],
                        ['Yang perlu diperhatikan', 'Kompensasi juga wajib diberikan apabila PKWT diperpanjang, yaitu pada saat PKWT pertama berakhir sebelum perpanjangan dimulai. Pekerja asing tidak termasuk dalam kewajiban ini.'],
                    ],
                    'en' => [
                        ['The compensation duty', 'Since the employment cluster of the Job Creation Law took effect, employers must pay compensation to employees on a fixed-term employment agreement (PKWT) when it ends. The duty applies to employees with at least one month of continuous service.'],
                        ['How it is calculated', 'For a PKWT of 12 continuous months, compensation equals one month’s wages. For shorter or longer service, it is calculated proportionally: months of service divided by 12, multiplied by one month’s wages.'],
                        ['Points to note', 'Compensation is also due when a PKWT is extended, at the end of the first term before the extension begins. Foreign workers are not covered by this duty.'],
                    ],
                ],
                'basis' => ['UU No. 6 Tahun 2023 (klaster ketenagakerjaan)', 'PP No. 35 Tahun 2021, Pasal 15–17'],
                'related_doc' => 'pp-35-2021',
            ],
            [
                'slug' => 'pejabat-pelindungan-data-pribadi',
                'category' => 'teknologi',
                'date' => '2026-11-17',
                'title' => [
                    'id' => 'Kapan perusahaan wajib menunjuk pejabat pelindungan data pribadi?',
                    'en' => 'When must a company appoint a data protection officer?',
                ],
                'excerpt' => [
                    'id' => 'UU PDP mewajibkan penunjukan pejabat atau petugas pelindungan data pribadi dalam tiga keadaan tertentu.',
                    'en' => 'The PDP Law requires a data protection officer to be appointed in three specific situations.',
                ],
                'body' => [
                    'id' => [
                        ['Tiga keadaan', 'Pengendali dan prosesor data pribadi wajib menunjuk pejabat atau petugas yang melaksanakan fungsi pelindungan data pribadi apabila: (a) pemrosesan dilakukan untuk kepentingan pelayanan publik; (b) kegiatan inti memerlukan pemantauan secara teratur dan sistematis atas data pribadi dalam skala besar; atau (c) kegiatan inti terdiri dari pemrosesan data pribadi dalam skala besar untuk data pribadi yang bersifat spesifik dan/atau data pribadi yang berkaitan dengan tindak pidana.'],
                        ['Tugas pejabat', 'Pejabat tersebut antara lain menginformasikan dan memberikan saran kepada pengendali atau prosesor agar mematuhi UU PDP, memantau kepatuhan, memberikan saran atas penilaian dampak pelindungan data pribadi, serta berkoordinasi dengan pihak terkait.'],
                    ],
                    'en' => [
                        ['Three situations', 'Personal data controllers and processors must appoint an officer to carry out data protection functions where: (a) processing serves public-service purposes; (b) their core activities require regular and systematic monitoring of personal data on a large scale; or (c) their core activities consist of large-scale processing of specific personal data and/or data relating to criminal offences.'],
                        ['The officer’s role', 'The officer informs and advises the controller or processor on compliance with the PDP Law, monitors compliance, advises on data protection impact assessments, and coordinates with relevant parties.'],
                    ],
                ],
                'basis' => ['UU No. 27 Tahun 2022, Pasal 53–54'],
                'related_doc' => 'uu-27-2022-pdp',
            ],
            [
                'slug' => 'pt-perorangan-satu-orang',
                'category' => 'startup-umkm',
                'date' => '2026-11-10',
                'title' => [
                    'id' => 'Bisakah PT didirikan oleh satu orang saja?',
                    'en' => 'Can a limited liability company be set up by a single person?',
                ],
                'excerpt' => [
                    'id' => 'Bisa, dalam bentuk perseroan perorangan yang khusus diperuntukkan bagi usaha mikro dan kecil.',
                    'en' => 'Yes, as an individual company (perseroan perorangan), which is reserved for micro and small businesses.',
                ],
                'body' => [
                    'id' => [
                        ['Perseroan perorangan', 'UU Cipta Kerja memperkenalkan perseroan perorangan, yaitu badan hukum perorangan yang memenuhi kriteria usaha mikro dan kecil. Perseroan ini didirikan oleh satu orang warga negara Indonesia yang telah berusia paling rendah 17 tahun dan cakap melakukan perbuatan hukum.'],
                        ['Cara pendirian', 'Pendirian dilakukan dengan mengisi surat pernyataan pendirian secara elektronik dan didaftarkan kepada Menteri Hukum, tanpa akta notaris. Jika usahanya tumbuh melampaui kriteria usaha mikro dan kecil, perseroan wajib mengubah statusnya menjadi perseroan persekutuan modal.'],
                    ],
                    'en' => [
                        ['The individual company', 'The Job Creation Law introduced the individual company: a single-person legal entity that meets the criteria for micro and small businesses. It is founded by one Indonesian citizen aged at least 17 who has legal capacity.'],
                        ['How to set one up', 'It is established by completing an electronic statement of establishment registered with the Minister of Law, without a notarial deed. If the business outgrows the micro and small criteria, it must convert into a capital-partnership company.'],
                    ],
                ],
                'basis' => ['UU No. 6 Tahun 2023 (perubahan UU No. 40 Tahun 2007)', 'PP No. 8 Tahun 2021'],
                'related_doc' => 'uu-6-2023-cipta-kerja',
            ],
            [
                'slug' => 'barang-dibeli-tidak-dapat-dikembalikan',
                'category' => 'perlindungan-konsumen',
                'date' => '2026-11-03',
                'title' => [
                    'id' => 'Bolehkah toko menulis “barang yang sudah dibeli tidak dapat dikembalikan”?',
                    'en' => 'May a shop state that “goods purchased cannot be returned”?',
                ],
                'excerpt' => [
                    'id' => 'Klausula baku seperti itu dilarang oleh UU Perlindungan Konsumen dan dinyatakan batal demi hukum.',
                    'en' => 'Standard clauses of that kind are prohibited by the Consumer Protection Law and are void by law.',
                ],
                'body' => [
                    'id' => [
                        ['Larangan klausula baku', 'Pelaku usaha dilarang mencantumkan klausula baku pada dokumen atau perjanjian apabila klausula itu menyatakan bahwa pelaku usaha berhak menolak penyerahan kembali barang yang dibeli konsumen.'],
                        ['Akibat hukumnya', 'Klausula baku yang melanggar larangan tersebut dinyatakan batal demi hukum, dan pelaku usaha wajib menyesuaikannya. Konsumen tetap dapat menempuh penyelesaian sengketa melalui BPSK atau pengadilan.'],
                    ],
                    'en' => [
                        ['The ban on standard clauses', 'Businesses may not include a standard clause in documents or agreements stating that the business may refuse the return of goods bought by the consumer.'],
                        ['Legal consequence', 'A standard clause that breaches this ban is void by law, and the business must amend it. Consumers may still pursue dispute resolution through the Consumer Dispute Settlement Body (BPSK) or the courts.'],
                    ],
                ],
                'basis' => ['UU No. 8 Tahun 1999, Pasal 18 ayat (1) huruf b dan ayat (3)'],
                'related_doc' => null,
            ],
            [
                'slug' => 'perjanjian-perkawinan-setelah-menikah',
                'category' => 'keluarga',
                'date' => '2026-10-27',
                'title' => [
                    'id' => 'Apakah perjanjian perkawinan bisa dibuat setelah menikah?',
                    'en' => 'Can a marital agreement be made after the wedding?',
                ],
                'excerpt' => [
                    'id' => 'Bisa. Sejak Putusan MK No. 69/PUU-XIII/2015, perjanjian perkawinan dapat dibuat selama dalam ikatan perkawinan.',
                    'en' => 'Yes. Since Constitutional Court Decision No. 69/PUU-XIII/2015, a marital agreement may be made during the marriage.',
                ],
                'body' => [
                    'id' => [
                        ['Perubahan setelah putusan MK', 'Semula, perjanjian perkawinan hanya dapat dibuat pada waktu atau sebelum perkawinan dilangsungkan. Mahkamah Konstitusi memperluasnya sehingga perjanjian dapat dibuat sebelum, pada waktu, atau selama dalam ikatan perkawinan, atas persetujuan bersama.'],
                        ['Agar berlaku bagi pihak ketiga', 'Perjanjian dibuat secara tertulis, disahkan oleh pegawai pencatat perkawinan atau notaris, dan berlaku terhadap pihak ketiga sepanjang pihak ketiga tersangkut.'],
                    ],
                    'en' => [
                        ['What the decision changed', 'Previously, a marital agreement could only be made at or before the wedding. The Constitutional Court broadened this so that it may be made before, at the time of, or during the marriage, by mutual consent.'],
                        ['Binding third parties', 'The agreement must be in writing, ratified by the marriage registrar or a notary, and binds third parties insofar as they are involved.'],
                    ],
                ],
                'basis' => ['UU No. 1 Tahun 1974, Pasal 29', 'Putusan MK No. 69/PUU-XIII/2015'],
                'related_doc' => 'putusan-mk-69-puu-xiii-2015',
            ],
            [
                'slug' => 'masa-perlindungan-merek',
                'category' => 'kekayaan-intelektual',
                'date' => '2026-10-20',
                'title' => [
                    'id' => 'Berapa lama perlindungan merek terdaftar?',
                    'en' => 'How long does a registered trademark stay protected?',
                ],
                'excerpt' => [
                    'id' => 'Sepuluh tahun sejak tanggal penerimaan permohonan, dan dapat diperpanjang untuk jangka waktu yang sama.',
                    'en' => 'Ten years from the filing date, renewable for the same period.',
                ],
                'body' => [
                    'id' => [
                        ['Jangka waktu', 'Merek terdaftar mendapat pelindungan hukum untuk jangka waktu 10 tahun sejak tanggal penerimaan permohonan, dan dapat diperpanjang untuk jangka waktu yang sama.'],
                        ['Perpanjangan', 'Permohonan perpanjangan dapat diajukan secara elektronik maupun nonelektronik dalam jangka waktu enam bulan sebelum berakhirnya masa pelindungan, atau paling lama enam bulan setelahnya dengan dikenai biaya tambahan.'],
                    ],
                    'en' => [
                        ['Duration', 'A registered trademark is protected for 10 years from the filing date, renewable for the same period.'],
                        ['Renewal', 'A renewal may be filed electronically or on paper within six months before protection expires, or up to six months afterwards on payment of an additional fee.'],
                    ],
                ],
                'basis' => ['UU No. 20 Tahun 2016, Pasal 35'],
                'related_doc' => null,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function courses(): array
    {
        return [
            ['slug' => 'dasar-kontrak-bisnis', 'level' => ['id' => 'Dasar', 'en' => 'Foundation'], 'modules' => 6, 'topic' => ['id' => 'Kontrak', 'en' => 'Contracts'], 'title' => ['id' => 'Dasar-dasar kontrak bisnis', 'en' => 'Business contract fundamentals']],
            ['slug' => 'kepatuhan-pdp', 'level' => ['id' => 'Menengah', 'en' => 'Intermediate'], 'modules' => 8, 'topic' => ['id' => 'Data pribadi', 'en' => 'Data privacy'], 'title' => ['id' => 'Kepatuhan pelindungan data pribadi', 'en' => 'Personal data protection compliance']],
            ['slug' => 'hukum-ketenagakerjaan-praktis', 'level' => ['id' => 'Menengah', 'en' => 'Intermediate'], 'modules' => 7, 'topic' => ['id' => 'Ketenagakerjaan', 'en' => 'Employment'], 'title' => ['id' => 'Hukum ketenagakerjaan praktis', 'en' => 'Practical employment law']],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function analysisSeries(): array
    {
        return [
            ['key' => 'brief', 'title' => ['id' => 'Ringkasan Hukum Indonesia', 'en' => 'Indonesian Legal Brief'], 'copy' => ['id' => 'Satu isu, satu halaman: apa yang berubah dan apa artinya.', 'en' => 'One issue, one page: what changed and what it means.']],
            ['key' => 'digest', 'title' => ['id' => 'Digest Hukum Indonesia', 'en' => 'Indonesian Law Digest'], 'copy' => ['id' => 'Ulasan mendalam atas peraturan penting beserta implikasinya.', 'en' => 'In-depth reviews of key regulations and their implications.']],
            ['key' => 'monthly', 'title' => ['id' => 'Tinjauan Hukum Bulanan', 'en' => 'Monthly Law Review'], 'copy' => ['id' => 'Rangkuman perkembangan regulasi dalam satu bulan.', 'en' => 'A round-up of a month of regulatory developments.']],
            ['key' => 'translation', 'title' => ['id' => 'Terjemahan Peraturan', 'en' => 'Regulation Translation'], 'copy' => ['id' => 'Terjemahan bahasa Inggris untuk peraturan yang sering dirujuk.', 'en' => 'English translations of frequently cited regulations.']],
        ];
    }

    /**
     * @return array<string, array{string, string}>
     */
    private function clinicCategories(): array
    {
        return [
            'tips-hukum' => ['Tips Hukum', 'Legal Tips'],
            'pidana' => ['Pidana', 'Criminal'],
            'keluarga' => ['Keluarga', 'Family'],
            'perdata' => ['Perdata', 'Civil'],
            'kenegaraan' => ['Kenegaraan', 'Constitutional'],
            'profesi-hukum' => ['Profesi Hukum', 'Legal Profession'],
            'ilmu-hukum' => ['Ilmu Hukum', 'Legal Theory'],
            'bisnis' => ['Bisnis', 'Business'],
            'pertanahan-properti' => ['Pertanahan & Properti', 'Land & Property'],
            'ketenagakerjaan' => ['Ketenagakerjaan', 'Employment'],
            'perlindungan-konsumen' => ['Perlindungan Konsumen', 'Consumer Protection'],
            'ham' => ['HAM', 'Human Rights'],
            'kekayaan-intelektual' => ['Kekayaan Intelektual', 'Intellectual Property'],
            'teknologi' => ['Teknologi', 'Technology'],
            'startup-umkm' => ['Startup & UMKM', 'Startups & SMEs'],
            'olahraga' => ['Olahraga', 'Sports'],
        ];
    }
}
