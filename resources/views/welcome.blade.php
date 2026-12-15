<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ app()->getLocale() === 'en' ? 'Clear, business-minded legal counsel for companies navigating their next move.' : 'Pendampingan hukum yang jernih dan memahami kebutuhan bisnis untuk setiap langkah perusahaan.' }}">
    <meta name="theme-color" content="#f8f7f3">
    <title>{{ config('app.name') === 'Laravel' ? 'Firma Hukum Indonesia' : config('app.name') }} — {{ app()->getLocale() === 'en' ? 'Business Legal Counsel' : 'Pendamping Hukum Bisnis' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $isEnglish = app()->getLocale() === 'en';
        $brandName = config('app.name') === 'Laravel' ? 'Firma Hukum Indonesia' : config('app.name');
        $whatsappUrl = $office?->whatsapp
            ? 'https://wa.me/' . preg_replace('/\D+/', '', $office->whatsapp)
            : null;
        $contactUrl = $whatsappUrl
            ?? ($office?->email ? 'mailto:' . $office->email : null)
            ?? ($office?->phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $office->phone) : '#kontak');
    @endphp

    <div class="site-shell">
        <header class="site-header">
            <div class="site-container header-inner">
                <a class="brand" href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), null, [], true) }}" aria-label="{{ $brandName }} — {{ $isEnglish ? 'Home' : 'Beranda' }}">
                    <span class="brand-mark" aria-hidden="true">F</span>
                    <span>{{ $brandName }}</span>
                </a>

                <nav class="desktop-nav" aria-label="{{ $isEnglish ? 'Main navigation' : 'Navigasi utama' }}">
                    <a href="#layanan">{{ $isEnglish ? 'Practice areas' : 'Area praktik' }}</a>
                    <a href="#pendekatan">{{ $isEnglish ? 'Our approach' : 'Pendekatan' }}</a>
                    @if ($insights->isNotEmpty())
                        <a href="#wawasan">{{ $isEnglish ? 'Insights' : 'Wawasan' }}</a>
                    @endif
                    <a href="#kontak">{{ $isEnglish ? 'Contact' : 'Kontak' }}</a>
                </nav>

                <div class="header-actions">
                    <div class="language-switch" aria-label="{{ $isEnglish ? 'Choose language' : 'Pilih bahasa' }}">
                        @foreach (['id' => 'ID', 'en' => 'EN'] as $localeCode => $localeLabel)
                            @if ($localeCode !== app()->getLocale())
                                <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" hreflang="{{ $localeCode }}">{{ $localeLabel }}</a>
                            @else
                                <span aria-current="page">{{ $localeLabel }}</span>
                            @endif
                            @if (! $loop->last)
                                <span class="language-divider" aria-hidden="true">/</span>
                            @endif
                        @endforeach
                    </div>
                    <a class="button" href="{{ $contactUrl }}" @if ($whatsappUrl) target="_blank" rel="noopener noreferrer" @endif>
                        {{ $isEnglish ? 'Talk to our team' : 'Hubungi kami' }}
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8h9m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <details class="mobile-menu">
                        <summary aria-label="{{ $isEnglish ? 'Open navigation menu' : 'Buka menu navigasi' }}">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            </svg>
                        </summary>
                        <nav class="mobile-nav" aria-label="{{ $isEnglish ? 'Main navigation' : 'Navigasi utama' }}">
                            <a href="#layanan">{{ $isEnglish ? 'Practice areas' : 'Area praktik' }}</a>
                            <a href="#pendekatan">{{ $isEnglish ? 'Our approach' : 'Pendekatan' }}</a>
                            @if ($insights->isNotEmpty())
                                <a href="#wawasan">{{ $isEnglish ? 'Insights' : 'Wawasan' }}</a>
                            @endif
                            <a href="#kontak">{{ $isEnglish ? 'Contact' : 'Kontak' }}</a>
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="site-container hero-grid">
                    <div>
                        <span class="eyebrow">{{ $isEnglish ? 'Legal counsel for business' : 'Pendamping hukum bisnis' }}</span>
                        <h1>
                            @if ($isEnglish)
                                Legal clarity for business that <em>moves forward.</em>
                            @else
                                Hukum yang jernih untuk bisnis yang <em>terus melangkah.</em>
                            @endif
                        </h1>
                        <p class="hero-copy">
                            {{ $isEnglish
                                ? 'Thoughtful legal guidance, grounded in your business context, so you can make important decisions with confidence.'
                                : 'Pendampingan hukum yang memahami konteks bisnis Anda, agar setiap keputusan penting dapat diambil dengan lebih yakin.' }}
                        </p>
                        <div class="hero-actions">
                            <a class="button" href="{{ $contactUrl }}" @if ($whatsappUrl) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $isEnglish ? 'Start a conversation' : 'Mulai percakapan' }}
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3.5 8h9m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a class="button button-secondary" href="#layanan">{{ $isEnglish ? 'Explore our work' : 'Kenali layanan kami' }}</a>
                        </div>
                        <p class="hero-note">{{ $isEnglish ? 'Practical perspective. Trusted partnership.' : 'Perspektif praktis. Kemitraan yang tepercaya.' }}</p>
                    </div>

                    <div class="hero-art" aria-label="{{ $isEnglish ? 'Abstract illustration of a modern legal office' : 'Ilustrasi abstrak kantor hukum modern' }}" role="img">
                        <svg class="hero-building" viewBox="0 0 560 460" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M105 396V176L280 70L455 176V396H105Z" fill="#D6D4CA"/>
                            <path d="M80 396H480M130 396V190L280 100L430 190V396" stroke="#172E35" stroke-width="2"/>
                            <path d="M169 396V218H225V396M254 396V218H310V396M339 396V218H395V396" fill="#F8F7F3" stroke="#172E35" stroke-width="2"/>
                            <path d="M155 190H405L280 112L155 190Z" fill="#BD8C53"/>
                            <path d="M140 205H420M95 396H465" stroke="#172E35" stroke-width="3"/>
                            <path d="M280 70V40M264 40H296" stroke="#172E35" stroke-width="2"/>
                            <path d="M85 421H475" stroke="#BD8C53" stroke-width="2"/>
                            <path d="M112 176H448" stroke="#172E35" stroke-width="1" stroke-dasharray="4 7" opacity=".45"/>
                            <circle cx="455" cy="106" r="20" fill="#F8F7F3" stroke="#BD8C53"/>
                            <path d="M455 96V116M445 106H465" stroke="#BD8C53"/>
                        </svg>
                        <div class="hero-caption">
                            <div>
                                <strong>{{ $isEnglish ? 'Built on clarity' : 'Berangkat dari kejelasan' }}</strong>
                                <span>{{ $isEnglish ? 'A thoughtful partner for your next decision.' : 'Mitra berpikir untuk keputusan bisnis Anda.' }}</span>
                            </div>
                            <span class="caption-index" aria-hidden="true">01</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="principles" aria-label="{{ $isEnglish ? 'Our principles' : 'Prinsip kami' }}">
                <div class="site-container principles-inner">
                    <div class="principle">
                        <span class="principle-number">01</span>
                        <span>{{ $isEnglish ? 'Business-minded advice' : 'Nasihat yang memahami bisnis' }}</span>
                    </div>
                    <div class="principle">
                        <span class="principle-number">02</span>
                        <span>{{ $isEnglish ? 'Clear communication' : 'Komunikasi yang jelas' }}</span>
                    </div>
                    <div class="principle">
                        <span class="principle-number">03</span>
                        <span>{{ $isEnglish ? 'A considered way forward' : 'Langkah ke depan yang terarah' }}</span>
                    </div>
                </div>
            </section>

            <section class="content-section" id="layanan">
                <div class="site-container">
                    <div class="section-heading">
                        <div class="section-heading-copy">
                            <span class="eyebrow">{{ $isEnglish ? 'Practice areas' : 'Area praktik' }}</span>
                            <h2 class="section-title">{{ $isEnglish ? 'Legal support shaped around your business.' : 'Pendampingan hukum yang dekat dengan kebutuhan bisnis.' }}</h2>
                            <p class="section-description">
                                {{ $isEnglish
                                    ? 'Explore the areas where our team can support your business. Published practice areas are managed by the firm.'
                                    : 'Kenali bidang yang dapat mendukung perjalanan bisnis Anda. Area praktik yang ditampilkan dikelola langsung oleh firma.' }}
                            </p>
                        </div>
                        <a class="text-link" href="#kontak">
                            {{ $isEnglish ? 'Discuss your needs' : 'Diskusikan kebutuhan Anda' }}
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8h9m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>

                    @if ($practiceAreas->isNotEmpty())
                        <div class="practice-grid">
                            @foreach ($practiceAreas as $practiceArea)
                                <article class="practice-card">
                                    <span class="card-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3>{{ $practiceArea->name }}</h3>
                                    @if ($practiceArea->summary)
                                        <p>{{ $practiceArea->summary }}</p>
                                    @endif
                                    <a class="card-arrow" href="#kontak" aria-label="{{ $isEnglish ? 'Ask about' : 'Tanyakan tentang' }} {{ $practiceArea->name }}">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M4.5 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="empty-content">
                            {{ $isEnglish
                                ? 'Practice areas will appear here once they are published in the content manager.'
                                : 'Area praktik akan ditampilkan di sini setelah dipublikasikan melalui pengelola konten.' }}
                        </p>
                    @endif
                </div>
            </section>

            <section class="content-section approach-section" id="pendekatan">
                <div class="site-container approach-grid">
                    <div>
                        <span class="eyebrow">{{ $isEnglish ? 'Our approach' : 'Pendekatan kami' }}</span>
                        <h2 class="section-title">{{ $isEnglish ? 'Good counsel starts with understanding.' : 'Nasihat yang baik dimulai dari memahami.' }}</h2>
                        <p class="section-description">
                            {{ $isEnglish
                                ? 'Every business has its own context. We begin by listening, then work with you to make the legal path clearer.'
                                : 'Setiap bisnis memiliki konteksnya sendiri. Kami mulai dengan mendengarkan, lalu bekerja bersama Anda untuk menjernihkan langkah hukum.' }}
                        </p>
                    </div>
                    <div class="approach-list">
                        <article class="approach-item">
                            <span>01</span>
                            <div>
                                <h3>{{ $isEnglish ? 'Understand the context' : 'Memahami konteks' }}</h3>
                                <p>{{ $isEnglish ? 'We take time to learn your goals, priorities, and the decision in front of you.' : 'Kami memahami tujuan, prioritas, dan keputusan yang sedang Anda hadapi.' }}</p>
                            </div>
                        </article>
                        <article class="approach-item">
                            <span>02</span>
                            <div>
                                <h3>{{ $isEnglish ? 'Make the options clear' : 'Menjernihkan pilihan' }}</h3>
                                <p>{{ $isEnglish ? 'We explain relevant considerations and practical options in straightforward language.' : 'Kami menjelaskan pertimbangan dan pilihan yang relevan dengan bahasa yang mudah dipahami.' }}</p>
                            </div>
                        </article>
                        <article class="approach-item">
                            <span>03</span>
                            <div>
                                <h3>{{ $isEnglish ? 'Agree on next steps' : 'Menyepakati langkah berikutnya' }}</h3>
                                <p>{{ $isEnglish ? 'Together, we determine a considered way forward for your business.' : 'Bersama-sama, kita menentukan langkah selanjutnya yang tepat bagi bisnis Anda.' }}</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            @if ($testimonials->isNotEmpty())
                <section class="content-section" aria-labelledby="testimonials-title">
                    <div class="site-container">
                        <div class="section-heading">
                            <div class="section-heading-copy">
                                <span class="eyebrow">{{ $isEnglish ? 'Client perspective' : 'Perspektif klien' }}</span>
                                <h2 class="section-title" id="testimonials-title">{{ $isEnglish ? 'Partnership, in their words.' : 'Kemitraan, dari sudut pandang mereka.' }}</h2>
                            </div>
                        </div>
                        <div class="testimonial-grid">
                            @foreach ($testimonials as $testimonial)
                                <figure class="quote-card">
                                    <div>
                                        <span class="quote-mark" aria-hidden="true">“</span>
                                        <blockquote>{{ $testimonial->quote }}</blockquote>
                                    </div>
                                    <figcaption>
                                        <div class="quote-person">{{ $testimonial->person_name }}</div>
                                        @if ($testimonial->person_role)
                                            <div class="quote-role">{{ $testimonial->person_role }}</div>
                                        @endif
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($insights->isNotEmpty())
                <section class="content-section" id="wawasan">
                    <div class="site-container">
                        <div class="section-heading">
                            <div class="section-heading-copy">
                                <span class="eyebrow">{{ $isEnglish ? 'Insights' : 'Wawasan' }}</span>
                                <h2 class="section-title">{{ $isEnglish ? 'Perspectives for informed decisions.' : 'Perspektif untuk keputusan yang lebih terarah.' }}</h2>
                            </div>
                        </div>
                        <div class="insight-grid">
                            @foreach ($insights as $insight)
                                <article class="insight-card">
                                    <div class="insight-meta">{{ $insight->published_at->format('d.m.Y') }}</div>
                                    <h3>{{ $insight->title }}</h3>
                                    @if ($insight->excerpt)
                                        <p>{{ $insight->excerpt }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <section class="contact-section" id="kontak">
                <div class="site-container contact-inner">
                    <div>
                        <span class="eyebrow">{{ $isEnglish ? 'Get in touch' : 'Mari berdiskusi' }}</span>
                        <h2 class="contact-title">{{ $isEnglish ? 'Let’s talk about what your business needs next.' : 'Mari bicarakan langkah berikutnya untuk bisnis Anda.' }}</h2>
                    </div>
                    <div class="contact-address">
                        @if ($office)
                            @if ($office->name)
                                <strong>{{ $office->name }}</strong><br>
                            @endif
                            @if ($office->address)
                                {{ $office->address }}<br>
                            @endif
                            @if ($office->phone || $office->email || $whatsappUrl)
                                <div class="contact-links">
                                    @if ($office->phone)
                                        <a class="text-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $office->phone) }}">{{ $office->phone }}</a>
                                    @endif
                                    @if ($office->email)
                                        <a class="text-link" href="mailto:{{ $office->email }}">{{ $office->email }}</a>
                                    @endif
                                    @if ($whatsappUrl)
                                        <a class="text-link" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                                    @endif
                                </div>
                            @endif
                        @else
                            <p>{{ $isEnglish ? 'Contact details will appear here once an active office is added in the content manager.' : 'Informasi kontak akan ditampilkan setelah kantor aktif ditambahkan melalui pengelola konten.' }}</p>
                        @endif
                        <a class="button" href="{{ $contactUrl }}" @if ($whatsappUrl) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $isEnglish ? 'Contact the firm' : 'Hubungi firma' }}
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8h9m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="site-container footer-inner">
                <span class="footer-brand">{{ $brandName }}</span>
                <span class="footer-note">{{ $isEnglish ? 'Clear counsel. Considered decisions.' : 'Nasihat yang jernih. Keputusan yang terarah.' }}</span>
                <span>&copy; {{ now()->year }} {{ $brandName }}</span>
            </div>
        </footer>
    </div>
</body>
</html>
