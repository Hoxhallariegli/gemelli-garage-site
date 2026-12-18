@php
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('front.home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('front.contact'), 'item' => route('contact')],
        ],
    ];

    $contactPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => __('front.contact_hero_title'),
        'description' => __('front.contact_meta_description'),
        'url' => route('contact'),
        'mainEntity' => [
            '@type' => 'AutoRepair',
            'name' => 'Gemelli Car Garage',
            'telephone' => '+393248019211',
            'email' => 'gemellicargarage@gmail.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Viale della Repubblica 30',
                'addressLocality' => 'Melegnano',
                'postalCode' => '20077',
                'addressRegion' => 'MI',
                'addressCountry' => 'IT',
            ],
        ],
    ];
@endphp

<x-layouts.guest
    :meta-title="__('front.contact_meta_title')"
    :meta-description="__('front.contact_meta_description')"
    :meta-keywords="__('front.contact_meta_keywords')"
>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/ld+json">{!! json_encode($contactPageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <style>
            .contact-card {
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 8px;
                padding: 32px 24px;
                height: 100%;
                transition: all 0.25s ease;
            }
            .contact-card:hover {
                border-color: rgba(40, 167, 69, 0.45);
                transform: translateY(-3px);
            }
            .contact-icon-circle {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                background: rgba(40, 167, 69, 0.14);
                border: 1px solid rgba(40, 167, 69, 0.4);
                color: #28a745;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                margin-bottom: 18px;
            }
            .area-tag {
                display: inline-block;
                padding: 6px 14px;
                margin: 4px;
                background: rgba(40, 167, 69, 0.1);
                border: 1px solid rgba(40, 167, 69, 0.3);
                border-radius: 999px;
                color: #e5e7eb;
                font-size: 13px;
                font-weight: 600;
            }
            .contact-map-wrapper {
                position: relative;
                width: 100%;
                height: 420px;
                border: 1px solid rgba(40, 167, 69, 0.25);
            }
            @media (max-width: 768px) {
                .contact-card {
                    padding: 22px 18px;
                }
                .contact-map-wrapper {
                    height: 300px;
                }
            }
        </style>
    </x-slot:head>

    {{-- HERO --}}
    <section class="page-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 36vh; padding: 150px 0 60px 0; position: relative;">
        <div class="sw-overlay"></div>
        <div class="gradient-edge-bottom"></div>
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb justify-content-center mb-0" style="background: transparent; font-size: 13px;">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">{{ __('front.home') }}</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ __('front.contact') }}</li>
                        </ol>
                    </nav>
                    <div class="subtitle mb-2">{{ __('front.contact_hero_badge') }}</div>
                    <h1 class="text-uppercase mb-3">{{ __('front.contact_hero_title') }}</h1>
                    <p class="lead text-gray-200 col-lg-9 mx-auto mb-4">{{ __('front.contact_hero_subtitle') }}</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="tel:+393248019211" class="btn-main fx-slide"><span><i class="fa fa-phone me-2"></i>+39 324 801 9211</span></a>
                        <a href="https://wa.me/393248019211" target="_blank" rel="noopener noreferrer" class="btn-main btn-line fx-slide"><span><i class="fa-brands fa-whatsapp me-2"></i>{{ __('front.whatsapp_us') }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT INFO CARDS --}}
    <section>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon-circle"><i class="fa fa-location-dot"></i></div>
                        <h3 class="fs-20 text-white mb-2">{{ __('front.visit_us') }}</h3>
                        <p class="text-gray-200 fw-bold mb-3">Viale della Repubblica 30<br>20077 Melegnano (MI), Italia</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Viale+della+Repubblica+30,+20077+Melegnano+MI,+Italy" target="_blank" rel="noopener noreferrer" style="color: #28a745; font-weight: 700; text-decoration: none;">
                            {{ __('front.open_in_maps') }} <i class="fa fa-arrow-up-right-from-square ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon-circle"><i class="fa fa-phone"></i></div>
                        <h3 class="fs-20 text-white mb-2">{{ __('front.call_us') }}</h3>
                        <p class="mb-2">
                            <a href="tel:+393248019211" class="text-white fw-bold text-decoration-none" style="font-size: 18px;">+39 324 801 9211</a>
                        </p>
                        <a href="https://wa.me/393248019211" target="_blank" rel="noopener noreferrer" style="color: #28a745; font-weight: 700; text-decoration: none;">
                            <i class="fa-brands fa-whatsapp me-1"></i> {{ __('front.whatsapp_us') }}
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-card text-center">
                        <div class="contact-icon-circle"><i class="fa fa-envelope"></i></div>
                        <h3 class="fs-20 text-white mb-2">{{ __('front.message_us') }}</h3>
                        <p class="mb-1">
                            <a href="mailto:gemellicargarage@gmail.com" class="text-gray-200 fw-bold text-decoration-none">gemellicargarage@gmail.com</a>
                        </p>
                        <p class="mb-3">
                            <a href="mailto:info@gemellicargarage.it" class="text-gray-200 fw-bold text-decoration-none">info@gemellicargarage.it</a>
                        </p>
                        <a href="https://instagram.com/gemellicargarage" target="_blank" rel="noopener noreferrer" style="color: #28a745; font-weight: 700; text-decoration: none;">
                            <i class="fa-brands fa-instagram me-1"></i> @gemellicargarage
                        </a>
                    </div>
                </div>
            </div>

            {{-- OPENING HOURS + DIRECTIONS --}}
            <div class="row g-4 mt-4">
                <div class="col-lg-5">
                    <div class="contact-card">
                        <div class="subtitle mb-2">{{ __('front.working_hours') }}</div>
                        <h2 class="fs-28 mb-4">{{ __('front.working_hours') }}</h2>
                        <div class="d-flex flex-wrap justify-content-between gap-1 border-bottom py-3" style="border-color: rgba(255,255,255,0.08) !important;">
                            <span class="text-gray-300">{{ __('front.mon_fri') }}</span>
                            <span class="text-white fw-bold">08:00 - 13:00, 14:00 - 18:00</span>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between gap-1 border-bottom py-3" style="border-color: rgba(255,255,255,0.08) !important;">
                            <span class="text-gray-300">{{ __('front.sat') }}</span>
                            <span class="text-white fw-bold">08:30 - 14:30</span>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between gap-1 py-3">
                            <span class="text-gray-300">{{ __('front.sun') }}</span>
                            <span class="text-white-50 fw-bold">{{ __('front.closed') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-card">
                        <div class="subtitle mb-2">{{ __('front.srv_area_badge') }}</div>
                        <h2 class="fs-28 mb-3">{{ __('front.contact_directions_title') }}</h2>
                        <p class="text-gray-300 mb-4">{{ __('front.contact_directions_desc') }}</p>
                        <div>
                            <span class="area-tag">Melegnano</span>
                            <span class="area-tag">Milano Sud</span>
                            <span class="area-tag">San Giuliano Milanese</span>
                            <span class="area-tag">San Donato Milanese</span>
                            <span class="area-tag">Lodi</span>
                            <span class="area-tag">Carpiano</span>
                            <span class="area-tag">Cerro al Lambro</span>
                            <span class="area-tag">Paullo</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- GOOGLE MAPS EMBED --}}
            <div class="row mt-5">
                <div class="col-12">
                    <div class="contact-map-wrapper rounded-1 overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2801.344405370425!2d9.324321676646875!3d45.35821037107238!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4786d708f51a7005%3A0x8673a5a4b7f87c8d!2sViale%20della%20Repubblica%2C%2030%2C%2020077%20Melegnano%20MI%2C%20Italy!5e0!3m2!1sen!2s!4v1710000000000!5m2!1sen!2s" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; display: block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Gemelli Car Garage - Melegnano, Milano"></iframe>
                    </div>
                </div>
            </div>

            {{-- QUICK ONLINE QUOTE CTA --}}
            <div class="row justify-content-center mt-5">
                <div class="col-lg-10">
                    <div class="p-5 bg-dark-2 rounded-1 text-center" style="border: 1px solid rgba(40, 167, 69, 0.35);">
                        <div class="subtitle mb-2">{{ __('front.quote_hero_badge') }}</div>
                        <h2 class="mb-3">{{ __('front.contact_quick_cta_title') }}</h2>
                        <p class="text-gray-300 col-lg-8 mx-auto mb-4">{{ __('front.contact_quick_cta_desc') }}</p>
                        <a href="{{ route('configurator') }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }} <i class="fa fa-arrow-right ms-2"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
