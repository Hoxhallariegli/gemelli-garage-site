<div>
    <style>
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
        #configurator textarea.form-control {
            height: auto !important;
        }
        #configurator .form-control:focus {
            border-color: #28a745 !important;
            background: rgba(40, 167, 69, 0.1) !important;
            outline: none !important;
        }
        .price-estimate-container {
            background: rgba(40, 167, 69, 0.05);
            border-left: 3px solid #28a745;
            padding: 20px;
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .wizard-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.07);
            padding: 20px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .wizard-card:hover {
            background: rgba(40, 167, 69, 0.06);
            border-color: rgba(40, 167, 69, 0.35);
            transform: translateY(-4px);
        }
        .wizard-card.active {
            background: rgba(40, 167, 69, 0.12);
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
        .step-progress-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 24px;
            position: relative;
        }
        .step-progress-wrapper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 2px;
            background: rgba(255,255,255,0.08);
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
            width: 34px;
            height: 34px;
            background: #1a1a1a;
            border: 2px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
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
        .selection-summary-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            padding: 14px 16px;
            margin-bottom: 24px;
            border-radius: 6px;
        }
        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding-bottom: 8px;
        }
        .summary-items {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .summary-tag {
            display: inline-flex;
            align-items: center;
            background: rgba(40, 167, 69, 0.12);
            border: 1px solid rgba(40, 167, 69, 0.35);
            color: #28a745;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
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
            opacity: 0.65;
            transition: opacity 0.25s;
        }
        .summary-tag i.fa-times:hover {
            opacity: 1;
        }
        .summary-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #9ca3af;
            white-space: nowrap;
        }
        .btn-change-vehicle {
            font-size: 10px;
            color: #28a745;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
        }
        .btn-change-vehicle:hover {
            text-decoration: underline;
            opacity: 0.85;
        }
        .sticky-action-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #111;
            border-top: 1px solid rgba(40, 167, 69, 0.35);
            padding: 15px 20px;
            z-index: 9999;
            display: none;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.5);
        }
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @media (max-width: 768px) {
            .wizard-card {
                padding: 14px 12px;
                min-height: auto !important;
            }
            .wizard-card img {
                max-width: 90px;
                margin-bottom: 8px;
            }
            .wizard-card.flex-row img {
                width: 60px !important;
                height: 55px !important;
                max-width: 60px !important;
                margin-bottom: 0 !important;
            }
            .price-estimate-container {
                display: none !important;
            }
            .sticky-action-bar {
                display: flex;
                gap: 12px;
                padding: 12px 16px;
            }
            #configurator.has-sticky-bar {
                padding-bottom: 100px !important;
            }
        }
    </style>

    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => __('front.home'),
                    'item' => route('home'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => __('front.quote_nav'),
                    'item' => route('configurator'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    {{-- COMPACT HERO HEADER --}}
    <section wire:ignore class="page-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 32vh; padding: 145px 0 45px 0; position: relative;">
        <div class="sw-overlay"></div>
        <div class="gradient-edge-bottom"></div>
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb justify-content-center mb-0" style="background: transparent; font-size: 13px;">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">{{ __('front.home') }}</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ __('front.quote_nav') }}</li>
                        </ol>
                    </nav>
                    <div class="subtitle mb-2">{{ __('front.quote_hero_badge') }}</div>
                    <h1 class="text-uppercase mb-2">{{ __('front.quote_hero_title') }}</h1>
                    <p class="text-gray-200 col-lg-8 mx-auto mb-0">{{ __('front.quote_hero_subtitle') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- DEDICATED CONFIGURATOR SECTION --}}
    <section id="configurator" class="pt-4 pb-100 {{ (!$success && $step == 2) ? 'has-sticky-bar' : '' }}">
        <div class="container">
            {{-- Progress Indicator --}}
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6">
                    <div class="step-progress-wrapper">
                        <div class="step-progress-bar" style="width: {{ ($step - 1) * 50 }}%"></div>
                        <div wire:click="goToStep(1)" class="step-item {{ $step >= 1 ? 'active' : '' }} {{ $step > 1 ? 'completed' : '' }}">1</div>
                        <div wire:click="goToStep(2)" class="step-item {{ $step >= 2 ? 'active' : '' }} {{ $step > 2 ? 'completed' : '' }}">2</div>
                        <div wire:click="goToStep(3)" class="step-item {{ $step >= 3 ? 'active' : '' }}">3</div>
                    </div>
                    <div class="d-flex justify-content-between text-uppercase" style="font-size: 11px; letter-spacing: 1px;">
                        <span class="{{ $step == 1 ? 'text-white fw-bold' : 'text-white-50' }}">{{ __('front.step_1_label') }}</span>
                        <span class="{{ $step == 2 ? 'text-white fw-bold' : 'text-white-50' }}">{{ __('front.step_2_label') }}</span>
                        <span class="{{ $step == 3 ? 'text-white fw-bold' : 'text-white-50' }}">{{ __('front.step_3_label') }}</span>
                    </div>
                </div>
            </div>

            @if($success)
                <div class="row justify-content-center">
                    <div class="col-lg-7 text-center p-5 bg-dark-2 rounded-1" style="border: 1px solid rgba(40, 167, 69, 0.35);">
                        <i class="fa fa-check-circle id-color fa-4x mb-4"></i>
                        <h2 class="text-white mb-2">{{ __('front.request_sent') }}</h2>
                        <p class="text-gray-300 mb-4">{{ __('front.contact_soon') }}</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <button wire:click="$set('success', false)" class="btn-main fx-slide"><span>{{ __('front.configure_another') }}</span></button>
                            <a href="{{ route('home') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.home') }}</span></a>
                        </div>
                    </div>
                </div>
            @else
                {{-- SELECTION SUMMARY WIDGET --}}
                @if($step > 1 || count($selected_services) > 0)
                <div class="row justify-content-center animate-fadeIn">
                    <div class="col-lg-12">
                        <div class="selection-summary-container">
                            <div class="summary-header">
                                <span class="summary-label"><i class="fa fa-shopping-basket me-2"></i> {{ __('front.your_selection') }}</span>
                                @if($step == 2)
                                    <a wire:click="goToStep(1)" class="btn-change-vehicle"><i class="fa fa-sync-alt me-1"></i> {{ __('front.change_vehicle_short') }}</a>
                                @elseif($step == 3)
                                    <a wire:click="goToStep(2)" class="btn-change-vehicle"><i class="fa fa-arrow-left me-1"></i> {{ __('front.change_services') }}</a>
                                @endif
                            </div>

                            <div class="summary-items">
                                @if($step > 1 && $this->selectedBodyTypeData)
                                    <div class="summary-tag">
                                        <i class="fa fa-car me-2"></i> {{ $this->selectedFrontendPrice?->resolved_name ?? $this->selectedBodyTypeData->name }}
                                        <i class="fa fa-times" wire:click="goToStep(1)"></i>
                                    </div>
                                @elseif($step > 1)
                                    <div class="summary-tag warning" wire:click="goToStep(1)" style="cursor:pointer;">
                                        <i class="fa fa-exclamation-triangle me-2"></i> {{ __('front.vehicle_required') }}
                                    </div>
                                @endif

                                @foreach($this->selectedServicesData as $s)
                                    <div class="summary-tag">
                                        {{ $s->resolved_name }}
                                        <i class="fa fa-times" wire:click="toggleService({{ $s->id }})"></i>
                                    </div>
                                @endforeach

                                @if($this->selectedMaterialData)
                                    <div class="summary-tag">
                                        <i class="fa fa-fill-drip me-2"></i> {{ $this->selectedMaterialData->name }}
                                        <i class="fa fa-times" wire:click="selectMaterial({{ $this->selectedMaterialData->id }})"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- STEP 1: VEHICLE SIZE / PACKAGE --}}
                @if($step == 1)
                <div class="row g-4 animate-fadeIn justify-content-center">
                    <div class="col-12 text-center mb-2">
                        <div class="subtitle">{{ __('front.personalize') }}</div>
                        <h2 class="fs-32">{{ __('front.step_1_title') }}</h2>
                    </div>

                    @forelse($frontendPrices as $fp)
                    <div class="col-lg-4 col-md-4 col-12" wire:key="fp-card-{{ $fp->id }}">
                        <div wire:click="selectFrontendPrice({{ $fp->id }})"
                             class="wizard-card text-center p-4 {{ $selected_frontend_price_id == $fp->id ? 'active' : '' }}"
                             style="min-height: 230px; border-radius: 12px; cursor: pointer;">
                            <img src="{{ $fp->resolved_image }}" alt="{{ $fp->resolved_name }}" class="img-fluid mb-3" style="max-height: 95px; object-fit: contain;">
                            <h3 class="fs-18 text-white font-black mb-1 uppercase" style="color: #fff !important;">{{ $fp->resolved_name }}</h3>
                            <p class="fs-11 text-gray-400 mb-0" style="color: #aaa !important;">{{ $fp->resolved_notes }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-gray-400 font-bold p-5">
                        {{ __('front.packages_updating') }}
                    </div>
                    @endforelse
                </div>
                @endif

                {{-- STEP 2: SERVICES & MATERIALS --}}
                @if($step == 2)
                <div class="row g-4 animate-fadeIn mt-0">
                    @if($validationError)
                    <div class="col-12" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.set('validationError', null); }, 5000)">
                        <div class="alert alert-danger d-flex align-items-center justify-content-between p-3 mb-2 rounded-1 border-2 text-danger font-bold text-uppercase fs-11 shadow-lg" style="background: rgba(220, 53, 69, 0.2) !important; border-color: #dc3545 !important; color: #ff6b6b !important;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa fa-exclamation-triangle fs-16 text-danger me-2"></i>
                                <span class="fw-bold">{{ $validationError }}</span>
                            </div>
                            <button type="button" @click="show = false; $wire.set('validationError', null)" class="btn-close btn-close-white" style="font-size: 10px;"></button>
                        </div>
                    </div>
                    @endif

                    <div class="{{ $this->isWrapSelected ? 'col-lg-7' : 'col-lg-12' }}">
                        <h5 class="text-white text-uppercase tracking-widest fs-10 mb-3" style="border-left: 3px solid #28a745; padding-left: 12px;">{{ __('front.detailing_services') }}</h5>
                        <div class="row g-3">
                            @foreach($services as $s)
                            <div class="{{ $this->isWrapSelected ? 'col-md-6' : 'col-md-4' }}" wire:key="srv-opt-{{ $s->id }}">
                                <div wire:click="toggleService({{ $s->id }})" class="wizard-card flex-row align-items-center gap-3 p-3 {{ in_array($s->id, $selected_services) ? 'active' : '' }}" style="min-height: 95px;">
                                    <img src="{{ $s->resolved_image }}" alt="{{ $s->resolved_name }}" class="rounded-1 object-cover shrink-0 mb-0" style="width: 75px; height: 65px; border-radius: 6px;">
                                    <div class="text-start flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-1">
                                            <h4 class="mb-0 text-white font-bold" style="font-size: 13px !important; color: #ffffff !important;">{{ $s->resolved_name }}</h4>
                                            <span style="color: #28a745 !important; font-size: 11px !important; font-weight: 800; white-space: nowrap;">
                                                @if(str_contains(strtolower($s->name), 'wrap'))
                                                    {{ $this->selectedFrontendPrice ? '€' . number_format($this->selectedFrontendPrice->min_price, 0) . ' - €' . number_format($this->selectedFrontendPrice->max_price, 0) : __('front.from') . ' €1,000' }}
                                                @else
                                                    €{{ number_format($s->base_price, 0) }}
                                                @endif
                                            </span>
                                        </div>
                                        <p class="mb-0" style="font-size: 11px !important; line-height: 1.35 !important; color: #d1d5db !important; opacity: 1 !important;">{{ \Illuminate\Support\Str::limit($s->resolved_description, 95) }}</p>
                                    </div>
                                    @if(in_array($s->id, $selected_services))
                                        <i class="fa fa-check-circle fs-16 shrink-0 ms-1" style="color: #28a745 !important;"></i>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    @if($this->isWrapSelected)
                    <div class="col-lg-5 animate-fadeIn">
                        <div class="p-4 bg-dark-2 rounded-1 shadow-lg" style="border: 2px solid {{ ($validationError && !$material_id) ? '#dc3545' : '#28a745' }} !important;">
                            <h5 class="{{ ($validationError && !$material_id) ? 'text-danger' : 'text-white' }} text-uppercase tracking-widest fs-10 mb-4 d-flex align-items-center gap-2">
                                @if($validationError && !$material_id)
                                    <i class="fa fa-exclamation-circle text-danger me-1"></i>
                                @endif
                                {{ __('front.choose_wrap') }}
                            </h5>
                            <div class="row g-2">
                                @foreach($materials as $mat)
                                <div class="col-6" wire:key="mat-opt-{{ $mat->id }}">
                                    <div wire:click="selectMaterial({{ $mat->id }})" class="wizard-card p-2 {{ $material_id == $mat->id ? 'active' : '' }}" style="min-height: 55px; {{ ($validationError && !$material_id) ? 'border-color: rgba(220, 53, 69, 0.5) !important;' : '' }}">
                                        <h4 class="fs-10 mb-1 text-white">{{ $mat->name }}</h4>
                                        @if(!empty($mat->brand))
                                            <span style="color: #28a745 !important; font-size: 10px; font-weight: 800;">{{ $mat->brand }}</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-12 mt-4">
                        <div class="price-estimate-container rounded-1 p-4 m-0" style="border: 1px solid rgba(40, 167, 69, 0.25);">
                            <div>
                                <span class="text-uppercase" style="font-size: 10px; letter-spacing: 2px; color: #9ca3af;">{{ __('front.estimated_total') }}</span>
                                <div class="text-white" style="font-size: 32px; font-weight: 900;">{{ $this->estimatedPriceDisplay }}</div>
                            </div>
                            <button wire:click="goToStep(3)" class="btn-main fx-slide {{ (empty($selected_services) && !$material_id) || !$body_type_id ? 'opacity-50' : '' }}">
                                <span>{{ __('front.continue_to_contact') }} <i class="fa fa-arrow-right ms-2"></i></span>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                {{-- STEP 3: CONTACT DETAILS --}}
                @if($step == 3)
                <div class="row justify-content-center animate-fadeIn mt-2">
                    <div class="col-lg-9">
                        <div class="p-4 p-md-5 bg-dark-2 rounded-1" style="border: 1px solid rgba(255,255,255,0.08);">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                                <h2 class="mb-0 fs-24">{{ __('front.your_data') }}</h2>
                                <div class="text-end">
                                    <span class="d-block text-uppercase" style="font-size: 10px; letter-spacing: 1px; color: #9ca3af;">{{ __('front.estimated_total') }}</span>
                                    <strong style="font-size: 22px; color: #28a745;">{{ $this->estimatedPriceDisplay }}</strong>
                                </div>
                            </div>

                            <form wire:submit.prevent="submitAppointment" class="form-border">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="text" wire:model="brand" class="form-control" placeholder="{{ __('front.brand_placeholder') }}" required>
                                        @error('brand') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" wire:model="model" class="form-control" placeholder="{{ __('front.model_placeholder') }}" required>
                                        @error('model') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" wire:model="name" class="form-control" placeholder="{{ __('front.name_placeholder') }}" required>
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" wire:model="phone" class="form-control" placeholder="{{ __('front.phone_placeholder') }}" required inputmode="tel">
                                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <input type="email" wire:model="email" class="form-control" placeholder="{{ __('front.email_placeholder') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <textarea wire:model="message" class="form-control" placeholder="{{ __('front.notes_placeholder') }}" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn-main fx-slide w-100 py-3">
                                            <span>{{ __('front.send_request') }} <i class="fa fa-paper-plane ms-2"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @endif
        </div>

        {{-- STICKY FOOTER (MOBILE ONLY) --}}
        @if(!$success && $step == 2)
        <div class="sticky-action-bar">
            <div class="text-start">
                <span class="text-uppercase d-block" style="font-size: 9px; letter-spacing: 1px; color: #9ca3af;">{{ __('front.total') }}</span>
                <span class="text-white fw-bold" style="font-size: 17px; white-space: nowrap;">{{ $this->estimatedPriceDisplay }}</span>
            </div>
            <button wire:click="goToStep(3)" class="btn-main fx-slide {{ (empty($selected_services) && !$material_id) || !$body_type_id ? 'opacity-50' : '' }}" style="padding: 10px 18px; white-space: nowrap;">
                <span>{{ __('front.continue') }} <i class="fa fa-arrow-right ms-1"></i></span>
            </button>
        </div>
        @endif
    </section>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('scroll-to-configurator', () => {
                const element = document.getElementById('configurator');
                if (element) {
                    const top = element.getBoundingClientRect().top + window.pageYOffset - 90;
                    window.scrollTo({ top, behavior: 'smooth' });
                }
            });
        });
    </script>
</div>
