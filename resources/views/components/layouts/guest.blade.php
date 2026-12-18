@props([
    'metaTitle' => null,
    'metaDescription' => null,
    'metaKeywords' => null,
    'metaRobots' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
])
@php
    $resolvedTitle = $metaTitle ?: __('front.meta_title');
    $resolvedDescription = $metaDescription ?: __('front.meta_description');
    $resolvedKeywords = $metaKeywords ?: (__('front.meta_keywords') ?? '');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ $resolvedTitle }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('assets/front/gemelli-garage/images/icon-192.png') }}" type="image/png" sizes="192x192">
    <link rel="icon" href="{{ asset('assets/front/gemelli-garage/images/icon.webp') }}" type="image/webp" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('assets/front/gemelli-garage/images/apple-touch-icon.png') }}" sizes="180x180">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Multi-language Alternate Indexing (hreflang) -->
    <link rel="alternate" hreflang="it" href="{{ url()->current() }}?lang=it">
    <link rel="alternate" hreflang="sq" href="{{ url()->current() }}?lang=sq">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}?lang=en">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    <meta content="text/html;charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="{{ $resolvedDescription }}" name="description">
    <meta content="{{ $resolvedKeywords }}" name="keywords">
    <meta content="Gemelli Car Garage" name="author">
    <meta content="{{ $metaRobots }}" name="robots">

    <!-- Geo Targeting for Italy / Lombardia / Milano / Melegnano -->
    <meta name="geo.region" content="IT-MI">
    <meta name="geo.placename" content="Melegnano">
    <meta name="geo.position" content="45.3582;9.3243">
    <meta name="ICBM" content="45.3582, 9.3243">

    <!-- Schema.org JSON-LD Structured Data for Google Italy Search & Maps Indexing -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "AutoRepair",
        "name": "Gemelli Car Garage",
        "image": "{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}",
        "@id": "https://www.gemellicargarage.com",
        "url": "https://www.gemellicargarage.com",
        "telephone": "+393248019211",
        "priceRange": "€€",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Viale della Repubblica 30",
            "addressLocality": "Melegnano",
            "postalCode": "20077",
            "addressRegion": "MI",
            "addressCountry": "IT"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 45.3582,
            "longitude": 9.3243
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
                "opens": "08:00",
                "closes": "18:00"
            },
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": "Saturday",
                "opens": "08:30",
                "closes": "14:30"
            }
        ],
        "areaServed": [
            {"@type": "City", "name": "Melegnano"},
            {"@type": "City", "name": "Milano"},
            {"@type": "City", "name": "San Giuliano Milanese"},
            {"@type": "City", "name": "San Donato Milanese"},
            {"@type": "City", "name": "Lodi"}
        ],
        "sameAs": [
            "https://instagram.com/gemellicargarage"
        ],
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Servizi di Car Wrapping, Oscuramento Vetri e Detailing",
            "itemListElement": [
                {
                    "@type": "Offer",
                    "url": "https://www.gemellicargarage.com/servizi/car-wrapping",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Car Wrapping Milano e Melegnano"
                    }
                },
                {
                    "@type": "Offer",
                    "url": "https://www.gemellicargarage.com/servizi/oscuramento-vetri",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Oscuramento Vetri Auto e Oscuramento Fari"
                    }
                },
                {
                    "@type": "Offer",
                    "url": "https://www.gemellicargarage.com/servizi/car-detailing",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Auto Detailing e Lavaggio Tappezzeria"
                    }
                },
                {
                    "@type": "Offer",
                    "url": "https://www.gemellicargarage.com/servizi/lucidatura-auto",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Lucidatura Auto e Protezione Carrozzeria"
                    }
                }
            ]
        }
    }
    </script>

    <!-- Schema.org JSON-LD SiteNavigationElement for Google Sitelinks -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ItemList",
        "name": "Gemelli Car Garage - Navigazione Principale",
        "itemListElement": [
            {
                "@type": "SiteNavigationElement",
                "position": 1,
                "name": "Preventivo Online Gratuito",
                "description": "Calcola subito il preventivo gratuito online per Car Wrapping, Oscuramento Vetri, Detailing e Lucidatura a Melegnano, Milano.",
                "url": "https://www.gemellicargarage.com/preventivo"
            },
            {
                "@type": "SiteNavigationElement",
                "position": 2,
                "name": "Car Wrapping Milano e Melegnano",
                "description": "Servizio di car wrapping totale e parziale con pellicole cast professionali APA (Made in Italy).",
                "url": "https://www.gemellicargarage.com/servizi/car-wrapping"
            },
            {
                "@type": "SiteNavigationElement",
                "position": 3,
                "name": "Oscuramento Vetri e Fari",
                "description": "Oscuramento vetri auto omologato con protezione UV 99% e oscuramento fanali.",
                "url": "https://www.gemellicargarage.com/servizi/oscuramento-vetri"
            },
            {
                "@type": "SiteNavigationElement",
                "position": 4,
                "name": "Auto Detailing e Tappezzeria",
                "description": "Detailing interno ed esterno, lavaggio tappezzeria e sanificazione abitacolo a Melegnano e Milano.",
                "url": "https://www.gemellicargarage.com/servizi/car-detailing"
            },
            {
                "@type": "SiteNavigationElement",
                "position": 5,
                "name": "Lucidatura Auto",
                "description": "Lucidatura auto multi-step, rimozione graffi superficiali e protezione carrozzeria.",
                "url": "https://www.gemellicargarage.com/servizi/lucidatura-auto"
            },
            {
                "@type": "SiteNavigationElement",
                "position": 6,
                "name": "Contatti e Sede Melegnano",
                "description": "Contattaci, scopri orari e sede a Melegnano (Milano), Viale della Repubblica 30.",
                "url": "https://www.gemellicargarage.com/contatti"
            }
        ]
    }
    </script>

    <!-- Google Fonts Preconnect for Fast LCP & Zero CLS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600;1,700;1,800&display=swap" rel="stylesheet">

    <!-- OpenGraph / Social Media Share Preview (WhatsApp, Facebook, Instagram, LinkedIn, Twitter) -->
    <meta property="og:site_name" content="Gemelli Car Garage">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:image" content="{{ asset('assets/front/gemelli-garage/images/og-share.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/front/gemelli-garage/images/og-share.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Card Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDescription }}">
    <meta name="twitter:image" content="{{ asset('assets/front/gemelli-garage/images/og-share.png') }}">

    <!-- Chrome, Firefox OS and Opera -->
    <meta name="theme-color" content="#111111">
    <meta name="color-scheme" content="dark">
    <!-- Windows Phone -->
    <meta name="msapplication-navbutton-color" content="#111111">
    <!-- iOS & Mobile Safari -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- CSS Files ================================================== -->
    <link href="{{ asset('assets/front/gemelli-garage/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" id="bootstrap">
    <link href="{{ asset('assets/front/gemelli-garage/css/plugins.css') }}" rel="stylesheet" type="text/css" >
    <link href="{{ asset('assets/front/gemelli-garage/css/swiper.css') }}" rel="stylesheet" type="text/css" >
    <link href="{{ asset('assets/front/gemelli-garage/css/style.css') }}" rel="stylesheet" type="text/css" >
    <link id="colors" href="{{ asset('assets/front/gemelli-garage/css/colors/scheme-1.css') }}" rel="stylesheet" type="text/css" >
    <link href="{{ asset('assets/front/gemelli-garage/css/custom-swiper-1.css') }}" rel="stylesheet" type="text/css" >

    <style>
        #de-loader {
            position: fixed;
            z-index: 20000;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: #0d0d0d !important;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        #de-loader .lds-roller,
        #de-loader .lds-roller div {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
        .loader-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .loader-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 3px solid rgba(40, 167, 69, 0.12);
            border-top: 3px solid #28a745;
            border-right: 3px solid #28a745;
            animation: spinRing 0.9s linear infinite;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.25);
        }
        .loader-logo-center {
            height: 75px;
            width: auto;
            object-fit: contain;
            z-index: 2;
            animation: pulseLogo 1.2s ease-in-out infinite alternate;
        }
        @keyframes spinRing {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes pulseLogo {
            0% { transform: scale(0.95); opacity: 0.8; filter: drop-shadow(0 0 4px rgba(40, 167, 69, 0.3)); }
            100% { transform: scale(1.05); opacity: 1; filter: drop-shadow(0 0 18px rgba(40, 167, 69, 0.8)); }
        }

        a.lang-flag {
            opacity: .55;
            transition: all .25s ease;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 2px !important;
            margin: 0 !important;
            width: auto !important;
            height: auto !important;
            border-radius: 4px;
            text-decoration: none !important;
            line-height: 1 !important;
        }
        a.lang-flag:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        a.lang-flag.active {
            opacity: 1;
            border: 1.5px solid #28a745 !important;
            box-shadow: 0 0 8px rgba(40, 167, 69, 0.6);
        }
        .lang-flag-img {
            width: 22px !important;
            height: 15px !important;
            border-radius: 2px;
            object-fit: cover;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .mobile-lang-switcher {
            display: none;
            align-items: center;
            gap: 8px;
            margin-right: 14px;
        }

        /* Global responsive & layout fixes across all public pages */
        html {
            color-scheme: dark;
            background-color: #111111;
        }
        html, body, #wrapper {
            overflow-x: hidden;
            max-width: 100%;
        }
        nav[aria-label="breadcrumb"] {
            height: auto !important;
            min-height: 22px !important;
            overflow: visible !important;
            position: relative !important;
            display: block !important;
            margin-bottom: 14px !important;
        }
        nav[aria-label="breadcrumb"] .breadcrumb {
            flex-wrap: wrap;
            row-gap: 4px;
            line-height: 1.4;
        }
        .subtitle {
            letter-spacing: 3px !important;
            padding: 6px 4px 5px 4px !important;
            max-width: 100%;
        }

        @media only screen and (max-width: 992px) {
            .mobile-lang-switcher {
                display: inline-flex !important;
            }
            .menu_side_area {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
            }
            .page-hero {
                padding: 115px 0 48px 0 !important;
                min-height: auto !important;
            }
        }

        @media only screen and (max-width: 768px) {
            .mobile-lang-switcher {
                gap: 6px !important;
                margin-right: 10px !important;
            }
            .lang-flag-img {
                width: 20px !important;
                height: 14px !important;
            }
            #logo .logo-mobile {
                height: 42px !important;
                width: auto !important;
            }
            .page-hero {
                padding: 102px 0 38px 0 !important;
                min-height: auto !important;
            }
            .home-hero {
                min-height: auto !important;
                padding: 102px 0 40px 0 !important;
            }
            .home-hero .spacer-double {
                height: 8px !important;
            }
            section {
                padding: 50px 0;
            }
            section.no-top,
            section.pt-0 {
                padding-top: 0 !important;
            }
            section.pt-4 {
                padding-top: 1.5rem !important;
            }
            .subtitle {
                letter-spacing: 1.5px !important;
                font-size: 10.5px !important;
                line-height: 1.45 !important;
                padding: 5px 6px !important;
                margin-bottom: 14px !important;
            }
            h1 {
                font-size: clamp(26px, 7.2vw, 38px) !important;
                line-height: 1.18 !important;
            }
            h2 {
                font-size: clamp(22px, 5.8vw, 30px) !important;
                line-height: 1.25 !important;
            }
            h3 {
                font-size: clamp(18px, 4.8vw, 24px) !important;
            }
            .lead {
                font-size: 15px !important;
                line-height: 1.55 !important;
            }
            .p-5,
            .p-40 {
                padding: 24px 18px !important;
            }
            .btn-main {
                padding: 10px 20px !important;
                font-size: 13px !important;
            }
            .subfooter .de-flex {
                flex-direction: column !important;
                gap: 10px;
                text-align: center;
            }
            .subfooter .menu-simple {
                justify-content: center;
            }
        }
    </style>

    @livewireStyles
    {{ $head ?? '' }}
</head>

<body class="dark-scheme">
    <div id="wrapper">
        <a href="#" id="back-to-top"></a>

        <!-- preloader begin -->
        <div id="de-loader">
            <div class="loader-wrapper">
                <div class="loader-ring"></div>
                <img src="{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}" alt="Gemelli Car Garage" class="loader-logo-center">
            </div>
        </div>
        <!-- preloader end -->

        <script>
            (function() {
                function hideLoader() {
                    var loader = document.getElementById('de-loader');
                    if (loader) {
                        loader.style.opacity = '0';
                        loader.style.visibility = 'hidden';
                        setTimeout(function() { if(loader) loader.remove(); }, 300);
                    }
                }
                if (document.readyState === 'complete' || document.readyState === 'interactive') {
                    setTimeout(hideLoader, 350);
                } else {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(hideLoader, 350);
                    });
                }
                setTimeout(hideLoader, 1500);
            })();
        </script>
        <!-- preloader end -->

        <!-- header begin -->
        <header class="transparent">
            <div id="topbar">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-between xs-hide">
                                <div class="d-flex">
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="topbar-widget me-4 d-flex align-items-center gap-2">
                                        <a href="{{ route('language.switch', 'sq') }}" class="lang-flag {{ app()->getLocale() == 'sq' ? 'active' : '' }}" title="Shqip">
                                            <img src="{{ asset('country/al.svg') }}" alt="Shqip" class="lang-flag-img">
                                        </a>
                                        <a href="{{ route('language.switch', 'en') }}" class="lang-flag {{ app()->getLocale() == 'en' ? 'active' : '' }}" title="English">
                                            <img src="{{ asset('country/gb.svg') }}" alt="English" class="lang-flag-img">
                                        </a>
                                        <a href="{{ route('language.switch', 'it') }}" class="lang-flag {{ app()->getLocale() == 'it' ? 'active' : '' }}" title="Italiano">
                                            <img src="{{ asset('country/it.svg') }}" alt="Italiano" class="lang-flag-img">
                                        </a>
                                    </div>
                                    <div class="topbar-widget me-5"><a href="tel:+393248019211"><img src="{{ asset('assets/front/gemelli-garage/images/svg-white/phone.svg') }}" class="" alt="">{{ __('front.call_us') }}: +39 324 801 9211</a></div>
                                    <div class="topbar-widget"><a href="mailto:gemellicargarage@gmail.com"><img src="{{ asset('assets/front/gemelli-garage/images/svg-white/envelope.svg') }}" class="" alt="">{{ __('front.message_us') }}: gemellicargarage@gmail.com</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="de-flex sm-pt10">
                            <div class="de-flex-col">
                                <!-- logo begin -->
                                <div id="logo">
                                    <a href="/">
                                        <img class="logo-main" src="{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}" alt="Gemelli Car Garage" width="160" height="60" style="height: 60px; width: auto;">
                                        <img class="logo-mobile" src="{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}" alt="Gemelli Car Garage" width="130" height="50" style="height: 50px; width: auto;">
                                    </a>
                                </div>
                                <!-- logo end -->
                            </div>
                            <div class="de-flex-col header-col-mid">
                                <!-- mainemenu begin -->
                                <ul id="mainmenu">
                                    <li><a class="menu-item" href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                                    <li><a class="menu-item" href="{{ route('home') }}#about">{{ __('front.about') }}</a></li>
                                    <li>
                                        <a class="menu-item {{ request()->routeIs('services*') ? 'active' : '' }}" href="{{ route('services') }}">{{ __('front.services') }}</a>
                                        <ul>
                                            <li><a href="{{ route('services.show', 'car-wrapping') }}">{{ __('front.wrapping') }}</a></li>
                                            <li><a href="{{ route('services.show', 'oscuramento-vetri') }}">{{ __('front.tinting') }}</a></li>
                                            <li><a href="{{ route('services.show', 'car-detailing') }}">{{ __('front.detailing') }}</a></li>
                                            <li><a href="{{ route('services.show', 'lucidatura-auto') }}">{{ __('front.polishing') }}</a></li>
                                        </ul>
                                    </li>
                                    <li><a class="menu-item {{ request()->routeIs('configurator') ? 'active' : '' }}" href="{{ route('configurator') }}">{{ __('front.quote_nav') }}</a></li>
                                    <li><a class="menu-item {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ __('front.contact') }}</a></li>
                                    <li class="d-md-none"><a class="menu-item text-color" href="{{ route('login') }}"><i class="fa fa-user-lock me-2"></i>{{ __('front.admin_login') }}</a></li>
                                </ul>
                                <!-- mainmenu end -->
                            </div>
                            <div class="de-flex-col">
                                <div class="menu_side_area">
                                    <div class="mobile-lang-switcher" aria-label="Language switcher">
                                        <a href="{{ route('language.switch', 'sq') }}" class="lang-flag {{ app()->getLocale() == 'sq' ? 'active' : '' }}" title="Shqip">
                                            <img src="{{ asset('country/al.svg') }}" alt="Shqip" class="lang-flag-img">
                                        </a>
                                        <a href="{{ route('language.switch', 'en') }}" class="lang-flag {{ app()->getLocale() == 'en' ? 'active' : '' }}" title="English">
                                            <img src="{{ asset('country/gb.svg') }}" alt="English" class="lang-flag-img">
                                        </a>
                                        <a href="{{ route('language.switch', 'it') }}" class="lang-flag {{ app()->getLocale() == 'it' ? 'active' : '' }}" title="Italiano">
                                            <img src="{{ asset('country/it.svg') }}" alt="Italiano" class="lang-flag-img">
                                        </a>
                                    </div>
                                    <a href="{{ route('configurator') }}" class="btn-main fx-slide hover-white"><span>{{ __('front.make_appointment') }}</span></a>
                                    <span id="menu-btn"></span>
                                </div>

                                <div id="btn-extra">
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- header end -->

        <!-- content begin -->
        <div class="no-bottom no-top" id="content">
            {{ $slot }}
        </div>
        <!-- content end -->

        <!-- footer begin -->
        <footer>
          <div class="container">
            <div class="row gx-5">
              <div class="col-lg-4 col-sm-6">
                <img src="{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}" class="logo-footer" alt="Gemelli Car Garage" width="200" height="100" style="height: 100px; width: auto;" loading="lazy">
                <div class="spacer-20"></div>
                <p>{{ __('front.footer_about') }}</p>

                <div class="social-icons mb-sm-30">
                  <a href="https://instagram.com/gemellicargarage" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                  <a href="https://wa.me/393248019211" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
              </div>

              <div class="col-lg-4 col-sm-12 order-lg-1 order-sm-2">
                <div class="row">
                  <div class="col-lg-5">
                    <div class="widget">
                      <h5>{{ __('front.company') }}</h5>
                      <ul>
                        <li><a href="{{ route('home') }}">{{ __('front.home') }}</a></li>
                        <li><a href="{{ route('services') }}">{{ __('front.services') }}</a></li>
                        <li><a href="{{ route('configurator') }}">{{ __('front.quote_nav') }}</a></li>
                        <li><a href="{{ route('home') }}#about">{{ __('front.about') }}</a></li>
                        <li><a href="{{ route('contact') }}">{{ __('front.contact') }}</a></li>
                      </ul>
                    </div>
                  </div>

                  <div class="col-lg-7">
                    <div class="widget">
                      <h5>{{ __('front.our_services') }}</h5>
                      <ul>
                        <li><a href="{{ route('services.show', 'car-wrapping') }}">{{ __('front.wrapping') }}</a></li>
                        <li><a href="{{ route('services.show', 'oscuramento-vetri') }}">{{ __('front.tinting') }}</a></li>
                        <li><a href="{{ route('services.show', 'oscuramento-vetri') }}">{{ __('front.light_tinting') }}</a></li>
                        <li><a href="{{ route('services.show', 'car-detailing') }}">{{ __('front.detailing') }}</a></li>
                        <li><a href="{{ route('services.show', 'lucidatura-auto') }}">{{ __('front.polishing') }}</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-sm-6 order-lg-2 order-sm-1">
                <div class="widget">
                  <h5>{{ __('front.working_hours') }}</h5>
                  <div class="mb-4">
                    <div class="d-flex flex-wrap justify-content-between gap-1 text-white-50 border-bottom border-white/5 py-1"><span>{{ __('front.mon_fri') }}</span> <span class="text-white">08:00 - 13:00, 14:00 - 18:00</span></div>
                    <div class="d-flex flex-wrap justify-content-between gap-1 text-white-50 border-bottom border-white/5 py-1"><span>{{ __('front.sat') }}</span> <span class="text-white">08:30 - 14:30</span></div>
                    <div class="d-flex flex-wrap justify-content-between gap-1 text-white-50 py-1"><span>{{ __('front.sun') }}</span> <span class="text-white">{{ __('front.closed') }}</span></div>
                  </div>

                  <h5>{{ __('front.contact') }}</h5>

                  <div class="fw-bold text-white">
                    <i class="icofont-location-pin me-2 id-color"></i>{{ __('front.legal_office') }}
                  </div>
                  Viale della repubblica 30, Melegnano 20077

                  <div class="spacer-20"></div>

                  <div class="fw-bold text-white">
                    <i class="icofont-phone me-2 id-color"></i>{{ __('front.call_us') }}
                  </div>
                  +39 324 801 9211

                  <div class="spacer-20"></div>

                  <div class="fw-bold text-white">
                    <i class="icofont-envelope me-2 id-color"></i>{{ __('front.message_us') }}
                  </div>
                  gemellicargarage@gmail.com
                </div>
              </div>
            </div>
          </div>

          <div class="subfooter">
            <div class="container">
              <div class="row">
                <div class="col-md-12">
                  <div class="de-flex">
                    <div class="de-flex-col">
                      &copy; {{ date('Y') }} - Gemelli Car Garage by E4ProTech
                    </div>
                    <ul class="menu-simple">
                      <li><a href="{{ route('terms') }}">{{ __('front.terms') }}</a></li>
                      <li><a href="{{ route('privacy') }}">{{ __('front.privacy') }}</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </footer>
        <!-- footer end -->
    </div>

    <!-- overlay content begin -->
    <div id="extra-wrap" class="text-light">
        <div id="btn-close">
            <span></span>
            <span></span>
        </div>

        <div id="extra-content">
            <img src="{{ asset('assets/front/gemelli-garage/images/logo-gemelli.png') }}" class="w-150px" alt="">
            <div class="spacer-30-line"></div>
            <h5>{{ __('front.premium_services') }}</h5>
            <ul class="ul-check">
              <li><a href="{{ route('services.show', 'car-wrapping') }}" class="text-light">{{ __('front.wrapping') }}</a></li>
              <li><a href="{{ route('services.show', 'oscuramento-vetri') }}" class="text-light">{{ __('front.tinting') }}</a></li>
              <li><a href="{{ route('services.show', 'oscuramento-vetri') }}" class="text-light">{{ __('front.light_tinting') }}</a></li>
              <li><a href="{{ route('services.show', 'car-detailing') }}" class="text-light">{{ __('front.detailing') }}</a></li>
              <li><a href="{{ route('services.show', 'lucidatura-auto') }}" class="text-light">{{ __('front.polishing') }}</a></li>
            </ul>
            <div class="mt-3">
              <a href="{{ route('configurator') }}" class="btn-main fx-slide hover-white w-100 text-center"><span>{{ __('front.request_free_quote') }}</span></a>
            </div>
            <div class="spacer-30-line"></div>
            <h5>{{ __('front.working_hours') }}</h5>
            <div class="mb-4 text-sm">
                <div class="d-flex justify-content-between mb-1"><span>{{ __('front.mon_fri') }}:</span> <span class="text-white">08:00-13:00, 14:00-18:00</span></div>
                <div class="d-flex justify-content-between mb-1"><span>{{ __('front.sat') }}:</span> <span class="text-white">08:30-14:30</span></div>
                <div class="d-flex justify-content-between"><span>{{ __('front.sun') }}:</span> <span class="text-white">{{ __('front.closed') }}</span></div>
            </div>
            <h5>{{ __('front.contact') }}</h5>
            <div><i class="icofont-location-pin me-2 op-5"></i>{{ __('front.location') }}</div>
            <div class="social-icons mt-4">
                <a href="https://instagram.com/gemellicargarage"><i class="fa-brands fa-instagram"></i></a>
            </div>
            <div class="spacer-30-line"></div>
            <a href="{{ route('login') }}" class="btn-main fx-slide hover-white w-100 text-center"><span>{{ __('front.admin_login') }}</span></a>
        </div>
    </div>

    <!-- Javascript Files ================================================== -->
    <script src="{{ asset('assets/front/gemelli-garage/js/plugins.js') }}" defer></script>
    <script src="{{ asset('assets/front/gemelli-garage/js/designesia.js') }}" defer></script>
    <script src="{{ asset('assets/front/gemelli-garage/js/swiper.js') }}" defer></script>
    <script src="{{ asset('assets/front/gemelli-garage/js/custom-swiper-2.js') }}" defer></script>

    @livewireScripts
</body>
</html>
