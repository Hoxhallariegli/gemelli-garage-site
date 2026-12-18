<div>
    <style>
        /* GEMELLI PREMIUM SYNC - NO TAILWIND TRASH */

        /* 1. Reset & Sync Input Styles */
        #contact .relative input[type="text"],
        #contact .form-control,
        #configurator .form-control {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(40, 167, 69, 0.3) !important;
            color: #fff !important;
            border-radius: 0px !important;
            height: 50px !important;
            padding: 10px 15px !important;
            font-size: 14px !important;
            font-weight: 400 !important;
            box-shadow: none !important;
            width: 100% !important;
            transition: all 0.3s ease;
        }

        #contact input:focus,
        #contact .form-control:focus,
        #configurator .form-control:focus {
            border-color: #28a745 !important;
            background: rgba(40, 167, 69, 0.1) !important;
            outline: none !important;
        }

        /* 3. Section Headers Sync */
        .gem-form-group {
            margin-bottom: 25px;
        }

        .gem-form-group h5 {
            color: #fff !important;
            font-size: 13px !important;
            letter-spacing: 2px;
            margin-bottom: 15px !important;
            text-transform: uppercase;
        }

        /* 4. Premium Price Box */
        .price-estimate-container {
            background: rgba(40, 167, 69, 0.05);
            border-left: 3px solid #28a745;
            padding: 20px;
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* 5. Wizard Selection Cool Styles */
        .wizard-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            border-radius: 4px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .wizard-card:hover {
            background: rgba(40, 167, 69, 0.05);
            border-color: rgba(40, 167, 69, 0.3);
            transform: translateY(-5px);
        }

        .wizard-card.active {
            background: rgba(40, 167, 69, 0.1);
            border-color: #28a745;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.2);
        }

        .wizard-card img {
            width: 100%;
            height: auto;
            max-width: 150px;
            margin-bottom: 15px;
            transition: all 0.5s ease;
        }

        .wizard-card.active img {
            transform: scale(1.05);
        }

        .wizard-card h4 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            font-weight: 900;
            color: #666;
            transition: color 0.3s ease;
        }

        .wizard-card:hover h4,
        .wizard-card.active h4 {
            color: #28a745;
        }

        .home-map-wrapper {
            position: relative;
            width: 100%;
            height: 380px;
            border: 1px solid rgba(40, 167, 69, 0.25);
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .wizard-card {
                padding: 12px;
            }
            .wizard-card img {
                max-width: 80px;
                margin-bottom: 6px;
            }
            .wizard-card h4 {
                font-size: 10px;
                letter-spacing: 1px;
            }
            .section-padding-mobile {
                padding-top: 40px !important;
                padding-bottom: 40px !important;
            }
            .home-map-wrapper {
                height: 300px;
            }
        }

        /* Step Progress Indicator */
        .step-progress-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        .step-progress-wrapper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 2px;
            background: rgba(255,255,255,0.05);
            z-index: 1;
        }
        .step-progress-bar {
            position: absolute;
            top: 50%;
            left: 0;
            height: 2px;
            background: #28a745;
            z-index: 2;
            transition: width 0.5s ease;
        }
        .step-item {
            position: relative;
            z-index: 3;
            width: 30px;
            height: 30px;
            background: #1a1a1a;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            color: #666;
            transition: all 0.3s ease;
        }
        .step-item.active {
            border-color: #28a745;
            color: #fff;
            background: #28a745;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.5);
        }
        .step-item.completed {
            border-color: #28a745;
            color: #28a745;
            background: #1a1a1a;
        }

        /* Summary Widget Styles */
        .selection-summary-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding-bottom: 8px;
        }
        .summary-items {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }
        .summary-tag {
            display: inline-flex;
            align-items: center;
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }
        .summary-tag.warning {
            background: rgba(255, 0, 0, 0.1);
            border-color: rgba(255, 0, 0, 0.3);
            color: #ff4444;
        }
        .summary-tag i.fa-times {
            margin-left: 8px;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.3s;
        }
        .summary-tag i.fa-times:hover {
            opacity: 1;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #666;
            white-space: nowrap;
        }
        .btn-change-vehicle {
            font-size: 9px;
            color: #28a745;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 700;
        }
        .btn-change-vehicle:hover {
            text-decoration: underline;
            opacity: 0.8;
        }
        /* Service Card Fix - No Hover Reveal */
        .hover .abs-centered {
            opacity: 1 !important;
            pointer-events: auto !important;
            transform: translate(-50%, -50%) !important;
            top: 50% !important;
            left: 50% !important;
            width: 100% !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
        }
        .hover .hover-op-0 {
            opacity: 1 !important;
        }
        .hover .bg-blur {
            display: none !important;
        }
        .sw-overlay.op-8 {
            opacity: 0.3 !important; /* Lighter overlay to see colors */
        }
        .hover-scale-1-1:hover {
            transform: none !important;
        }
        .abs-middle {
            top: 80% !important; /* Move title down to not overlap button */
        }

        /* FAQ Override */
        .accordion-section-content.show-active {
            display: block !important;
        }

        /* Brand Slider Fix */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .brand-card-wrapper {
            flex: 0 0 auto;
        }
        .brand-card-wrapper .wizard-card img {
            filter: none !important;
            opacity: 1 !important;
        }
        /* Quick Fade Animation */
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>

    <div wire:ignore wire:key="landing-static-part">
        <div id="top"></div>

        <section class="home-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 100vh; position: relative;">
            <div class="sw-overlay"></div>
            <div class="gradient-edge-bottom"></div>
            <div class="container relative z-3">
                <div class="spacer-double"></div>
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h1 class="fs-72 fs-xs-10vw text-uppercase">{{ __('front.subtitle') }}</h1>
                        <p class="mb-0 col-lg-6 offset-lg-3">{{ __('front.description') }}</p>
                        <div class="spacer-single"></div>
                        <a class="btn-main fx-slide" href="{{ route('configurator') }}"><span>{{ __('front.configure_now') }}</span></a>
                    </div>

                    <div class="spacer-single"></div>

                    <div class="col-lg-12">
                        <img src="{{ asset('assets/front/gemelli-garage/images/misc/c2.webp') }}" class="w-100" alt="Gemelli Car Garage - Car Wrapping & Detailing">
                    </div>
                </div>
            </div>
        </section>

        {{-- ABOUT SECTION --}}
        <section id="about">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <div class="subtitle">{{ __('front.about') }}</div>
                        <h2 class="fs-40">{{ __('front.about_title') }}</h2>
                        <p class="lead font-bold text-emerald-400 mb-3">{{ __('front.about_subtitle') }}</p>
                        <p class="lead text-gray-200 mb-3">{{ __('front.about_desc_1') }}</p>
                        <p class="text-gray-300">{{ __('front.about_desc_2') }}</p>
                        <div class="spacer-10"></div>
                        <a class="btn-main fx-slide" href="{{ route('configurator') }}"><span>{{ __('front.make_appointment') }}</span></a>
                    </div>
                    <div class="col-lg-6">
                        <div class="relative">
                            <img src="{{ asset('assets/front/gemelli-garage/images/misc/c1.webp') }}" loading="lazy" decoding="async" class="img-fluid rounded-1" alt="">
                            <div class="abs p-4 bg-color text-light rounded-1 start-0 bottom-0 m-4 sm-hide">
                                <h3 class="mb-0">10+</h3>
                                <div class="text-sm uppercase tracking-widest">{{ __('front.years_experience') ?? 'Vite Eksperiencë' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-0" id="services">
            <div class="container">
                <div class="row g-4 justify-content-center mb-2">
                    <div class="col-lg-6">
                        <div class="text-center">
                            <div class="subtitle">{{ __('front.our_services') }}</div>
                            <h2>{{ __('front.premium_detailing') }}</h2>
                            <p>{{ __('front.choose_treatment') }}</p>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($services as $index => $service)
                    <div class="col-sm-6 col-md-4" wire:key="service-card-{{ $service->id }}">
                        <div class="hover rounded-1 overflow-hidden relative text-light text-center animate-fadeIn">
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" class="hover-scale-1-1 w-100 object-cover h-64" alt="{{ $service->resolved_name }}">
                            @else
                                <img src="{{ asset('assets/front/gemelli-garage/images/services-2/'.(($index % 4) + 1).'.webp') }}" class="hover-scale-1-1 w-100 h-64 object-cover" alt="{{ $service->resolved_name }}">
                            @endif
                            <div class="abs w-100 px-4 z-4 abs-centered">
                                <a href="{{ route('configurator', ['service_id' => $service->id]) }}" class="btn-main fx-slide">
                                    <span>{{ __('front.add_to_quote') }}</span>
                                </a>
                            </div>
                            <h3 class="abs fs-32 lh-1 p-4 top-0 start-0 z-2">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</h3>
                            <div class="sw-overlay op-8"></div>
                            <div class="abs z-2 abs-middle mt-2 w-100 text-center">
                                <h4 class="mb-1">{{ $service->resolved_name }}</h4>
                                <p class="text-xs text-gray-300">{{ __('front.from') }} €{{ number_format($service->base_price, 0) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="row mt-5">
                    <div class="col-lg-12 text-center">
                        <a href="{{ route('services') }}" class="btn-main fx-slide"><span>{{ __('front.view_all_services_details') }}</span></a>
                    </div>
                </div>
            </div>
        </section>

        {{-- BENEFITS SECTION --}}
        <section class="no-top pb-20">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-lg-12">
                        <div class="subtitle">{{ __('front.personalize') }}</div>
                        <h2 class="fs-32">{{ __('front.why_wrap_title') }}</h2>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box f-boxed style-3">
                            <i class="bg-color i-circle fa fa-shield-halved"></i>
                            <div class="text">
                                <h4>{{ __('front.benefit_1_title') }}</h4>
                                {{ __('front.benefit_1_desc') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box f-boxed style-3">
                            <i class="bg-color i-circle fa fa-palette"></i>
                            <div class="text">
                                <h4>{{ __('front.benefit_2_title') }}</h4>
                                {{ __('front.benefit_2_desc') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box f-boxed style-3">
                            <i class="bg-color i-circle fa fa-clock-rotate-left"></i>
                            <div class="text">
                                <h4>{{ __('front.benefit_3_title') }}</h4>
                                {{ __('front.benefit_3_desc') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- BRANDS SECTION --}}
    @if($materialBrands->count() > 0)
    <section class="no-top pb-20">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-12">
                    <h3 class="text-white text-uppercase tracking-widest mb-4 d-block font-bold" style="color: #ffffff !important; font-size: 18px !important; letter-spacing: 2px;">{{ __('front.brands_title') }}</h3>

                    <div class="row g-3 justify-content-center">
                        @foreach($materialBrands as $brand)
                        <div class="col-lg-2 col-md-3 col-6">
                            <div class="wizard-card" style="padding: 20px; height: 130px; transform: none !important; cursor: default; background: rgba(255,255,255,0.02) !important;">
                                @if($brand->image)
                                    <img src="{{ asset($brand->image) }}" class="img-fluid mb-3" alt="{{ $brand->name }}" style="max-height: 55px; object-fit: contain; filter: none !important; opacity: 1 !important;">
                                @endif
                                <h4 class="mb-0 text-white fs-11 tracking-wider uppercase" style="color: #fff !important;">{{ $brand->name }}</h4>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- DEDICATED CONFIGURATOR CTA BANNER --}}
    <section id="configurator" class="no-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="p-5 bg-dark-2 rounded-1 text-center" style="border: 1px solid rgba(40, 167, 69, 0.35); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);">
                        <div class="subtitle mb-2">{{ __('front.home_cta_badge') }}</div>
                        <h2 class="mb-3">{{ __('front.home_cta_title') }}</h2>
                        <p class="text-gray-300 col-lg-8 mx-auto mb-4">{{ __('front.home_cta_desc') }}</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('configurator') }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }} <i class="fa fa-arrow-right ms-2"></i></span></a>
                            <a href="{{ route('services') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.view_all_services_details') }}</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ SECTION --}}
    <section class="no-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="subtitle">{{ __('front.personalize') }}</div>
                    <h2>{{ __('front.faq_title') }}</h2>
                    <div class="spacer-single"></div>

                    <div class="accordion s2" x-data="{ active: 1 }">
                        <div class="accordion-section">
                            <div class="accordion-section-title" :class="{ 'active': active === 1 }" @click.stop="active = (active === 1 ? null : 1)">
                                {{ __('front.faq_1_q') }}
                            </div>
                            <div class="accordion-section-content" :class="{ 'show-active': active === 1 }">
                                <p>{{ __('front.faq_1_a') }}</p>
                            </div>
                        </div>

                        <div class="accordion-section">
                            <div class="accordion-section-title" :class="{ 'active': active === 2 }" @click.stop="active = (active === 2 ? null : 2)">
                                {{ __('front.faq_2_q') }}
                            </div>
                            <div class="accordion-section-content" :class="{ 'show-active': active === 2 }">
                                <p>{{ __('front.faq_2_a') }}</p>
                            </div>
                        </div>

                        <div class="accordion-section">
                            <div class="accordion-section-title" :class="{ 'active': active === 3 }" @click.stop="active = (active === 3 ? null : 3)">
                                {{ __('front.faq_3_q') }}
                            </div>
                            <div class="accordion-section-content" :class="{ 'show-active': active === 3 }">
                                <p>{{ __('front.faq_3_a') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT SECTION --}}
    <section id="contact" class="no-top">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="subtitle">{{ __('front.contact') }}</div>
                    <h2>{{ __('front.contact_title') }}</h2>
                </div>
                <div class="col-lg-10">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="feature-box f-boxed style-3 text-center p-4" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px;">
                                <i class="bg-color i-circle fa fa-location-dot mb-3"></i>
                                <div class="text">
                                    <h4 class="text-white font-bold mb-2" style="color: #ffffff !important; font-size: 16px !important; font-weight: 800 !important;">{{ __('front.visit_us') }}</h4>
                                    <p class="text-white mb-0" style="color: #ffffff !important; font-size: 15px !important; font-weight: 700 !important; opacity: 1 !important; line-height: 1.4;">Viale della repubblica 30,<br>Melegnano 20077</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box f-boxed style-3 text-center p-4" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px;">
                                <i class="bg-color i-circle fa fa-phone mb-3"></i>
                                <div class="text">
                                    <h4 class="text-white font-bold mb-2" style="color: #ffffff !important; font-size: 16px !important; font-weight: 800 !important;">{{ __('front.call_us') }}</h4>
                                    <a href="tel:+393248019211" class="text-white text-decoration-none" style="color: #ffffff !important; font-size: 15px !important; font-weight: 700 !important; opacity: 1 !important;">+39 324 801 9211</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box f-boxed style-3 text-center p-4" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px;">
                                <i class="bg-color i-circle fa fa-envelope mb-3"></i>
                                <div class="text">
                                    <h4 class="text-white font-bold mb-2" style="color: #ffffff !important; font-size: 16px !important; font-weight: 800 !important;">{{ __('front.message_us') }}</h4>
                                    <a href="mailto:gemellicargarage@gmail.com" class="text-white text-decoration-none block mb-1" style="color: #ffffff !important; font-size: 14px !important; font-weight: 700 !important; opacity: 1 !important;">gemellicargarage@gmail.com</a>
                                    <a href="mailto:info@gemellicargarage.it" class="text-white text-decoration-none block" style="color: #ffffff !important; font-size: 14px !important; font-weight: 700 !important; opacity: 1 !important;">info@gemellicargarage.it</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-5">
                    <div class="home-map-wrapper rounded-1 overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2801.344405370425!2d9.324321676646875!3d45.35821037107238!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4786d708f51a7005%3A0x8673a5a4b7f87c8d!2sViale%20della%20Repubblica%2C%2030%2C%2020077%20Melegnano%20MI%2C%20Italy!5e0!3m2!1sen!2s!4v1710000000000!5m2!1sen!2s" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; display: block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Gemelli Car Garage - Melegnano, Milano"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function scrollToConfigurator() {
            const element = document.getElementById('configurator');
            if (element) {
                const offset = 80; // Offset for potential sticky header
                const bodyRect = document.body.getBoundingClientRect().top;
                const elementRect = element.getBoundingClientRect().top;
                const elementPosition = elementRect - bodyRect;
                const offsetPosition = elementPosition - offset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        }

        document.addEventListener('livewire:init', () => {
           Livewire.on('scroll-to-configurator', () => {
               scrollToConfigurator();
           });
        });
    </script>


</div>
