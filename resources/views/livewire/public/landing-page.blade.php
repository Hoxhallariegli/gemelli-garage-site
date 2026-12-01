<div>
    {{-- HERO SECTION SLIDER --}}
    <section id="de-carousel" class="no-top no-bottom carousel slide carousel-fade text-light" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-inner">
            <div class="carousel-item active" style="background: url('{{ asset('assets/front/gemelli-garage/images/slider/1.webp') }}') center/cover no-repeat;">
                <div class="mask-bg"></div>
                <div class="align-items-center flex h-100 min-h-screen">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <div class="subtitle text-uppercase font-black text-[#28a745] mb-2 tracking-widest">{{ __('front.subtitle') }}</div>
                                <h1 class="mb-3 text-uppercase text-white font-black text-5xl md:text-7xl leading-tight">Gemelli Car Garage</h1>
                                <p class="lead font-medium text-gray-300 max-w-2xl mb-8 fs-18">{{ __('front.description') }}</p>
                                <div class="d-flex align-items-center gap-3">
                                    <a href="#configurator" class="btn-main fx-slide"><span>{{ __('front.configure_now') }} <i class="fa fa-arrow-right ms-2"></i></span></a>
                                    <a href="#section-services" class="btn-main btn-line fx-slide"><span>{{ __('front.our_services') }}</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background: url('{{ asset('assets/front/gemelli-garage/images/slider/2.webp') }}') center/cover no-repeat;">
                <div class="mask-bg"></div>
                <div class="align-items-center flex h-100 min-h-screen">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <div class="subtitle text-uppercase font-black text-[#28a745] mb-2 tracking-widest">{{ __('front.premium_detailing') }}</div>
                                <h1 class="mb-3 text-uppercase text-white font-black text-5xl md:text-7xl leading-tight">Car Wrapping & Tinting</h1>
                                <p class="lead font-medium text-gray-300 max-w-2xl mb-8 fs-18">{{ __('front.choose_treatment') }}</p>
                                <div class="d-flex align-items-center gap-3">
                                    <a href="#configurator" class="btn-main fx-slide"><span>{{ __('front.configure_now') }} <i class="fa fa-arrow-right ms-2"></i></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#de-carousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#de-carousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </section>

    {{-- SERVICES OVERVIEW SECTION --}}
    <section id="section-services" class="bg-dark-2 pt-16 pb-16 text-white border-b border-white/5">
        <div class="container">
            <div class="row justify-content-center text-center mb-12">
                <div class="col-lg-8">
                    <div class="subtitle text-[#28a745] font-black uppercase tracking-widest text-xs mb-2">{{ __('front.our_services') }}</div>
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white mb-4">{{ __('front.our_services_title') }}</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto fs-15">{{ __('front.choose_treatment') }}</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($services as $s)
                <div class="col-lg-4 col-md-6">
                    <div class="p-6 bg-dark-1 rounded-2 border border-white/5 hover:border-[#28a745]/50 transition-all h-100 flex flex-col justify-between group">
                        <div>
                            <div class="overflow-hidden rounded-1 mb-4 h-48">
                                <img src="{{ $s->resolved_image }}" alt="{{ $s->name }}" class="w-100 h-100 object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <h3 class="text-xl font-black uppercase text-white mb-2">{{ $s->name }}</h3>
                            <p class="text-gray-400 text-xs line-clamp-3 mb-4 leading-relaxed">{{ $s->resolved_description }}</p>
                        </div>
                        <div class="pt-4 border-t border-white/5 d-flex align-items-center justify-between">
                            <span class="text-[#28a745] font-black text-lg">€{{ number_format($s->base_price, 0) }}</span>
                            <button wire:click="addServiceAndScroll({{ $s->id }})" class="btn-main fx-slide py-1.5 px-4 text-xs"><span>{{ __('front.add_to_quote') }}</span></button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONFIGURATOR WIZARD SECTION --}}
    <section id="configurator" class="pt-16 pb-20 bg-dark-1 text-white relative"
             x-data="{
                step: 1,
                selectedFpId: {{ $selected_frontend_price_id ?? ($frontendPrices->first()?->id ?? 1) }},
                selectedServices: @json($selected_services ?? []),
                selectedMaterialId: {{ $material_id ? $material_id : 'null' }},
                validationError: null,
                services: @json($services->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'base_price' => (float)$s->base_price, 'is_wrap' => str_contains(strtolower($s->name), 'wrap')] )),
                packages: @json($frontendPrices->map(fn($f) => ['id' => $f->id, 'min_price' => (float)$f->min_price, 'max_price' => (float)$f->max_price] )),
                materials: @json($materials->map(fn($m) => ['id' => $m->id, 'sell_price' => (float)$m->sell_price] )),

                get activeFp() {
                    return this.packages.find(p => p.id == this.selectedFpId) || this.packages[0] || {};
                },

                get isWrapSelected() {
                    return this.selectedServices.some(sId => {
                        let s = this.services.find(item => item.id == sId);
                        return s && s.is_wrap;
                    });
                },

                get computedPriceDisplay() {
                    let fp = this.activeFp;
                    let minBase = fp ? fp.min_price : 1000;
                    let maxBase = fp ? fp.max_price : 1300;

                    let minTotal = 0;
                    let maxTotal = 0;
                    let hasRange = false;

                    this.selectedServices.forEach(sId => {
                        let s = this.services.find(item => item.id == sId);
                        if (s) {
                            if (s.is_wrap) {
                                hasRange = true;
                                minTotal += minBase;
                                maxTotal += maxBase;
                            } else {
                                minTotal += s.base_price;
                                maxTotal += s.base_price;
                            }
                        }
                    });

                    if (this.selectedMaterialId) {
                        hasRange = true;
                        let m = this.materials.find(item => item.id == this.selectedMaterialId);
                        let matPrice = m ? m.sell_price : 0;
                        if (minTotal == 0) {
                            minTotal = minBase + matPrice;
                            maxTotal = maxBase + matPrice;
                        } else {
                            minTotal += matPrice;
                            maxTotal += matPrice;
                        }
                    }

                    if (hasRange && maxTotal > minTotal) {
                        return '€' + Math.round(minTotal).toLocaleString() + ' - €' + Math.round(maxTotal).toLocaleString();
                    }
                    return '€' + Math.round(minTotal).toLocaleString();
                },

                toggleService(id) {
                    this.validationError = null;
                    let idx = this.selectedServices.indexOf(id);
                    if (idx > -1) {
                        this.selectedServices.splice(idx, 1);
                    } else {
                        this.selectedServices.push(id);
                    }
                    $wire.set('selected_services', this.selectedServices, false);
                },

                selectFrontendPrice(id) {
                    this.validationError = null;
                    this.selectedFpId = id;
                    $wire.set('selected_frontend_price_id', id, false);
                },

                selectMaterial(id) {
                    this.validationError = null;
                    if (this.selectedMaterialId == id) {
                        this.selectedMaterialId = null;
                        $wire.set('material_id', null, false);
                    } else {
                        this.selectedMaterialId = id;
                        $wire.set('material_id', id, false);
                    }
                },

                goToStep(s) {
                    this.validationError = null;
                    if (s == 2) {
                        if (this.selectedServices.length === 0) {
                            this.validationError = '{{ __("front.select_at_least_one") }}';
                            this.scrollToConfigurator();
                            return;
                        }
                    }
                    if (s == 3) {
                        if (!this.selectedFpId) {
                            this.validationError = '{{ __("front.vehicle_required") ?? "Ju lutem zgjidhni madhësinë e mjetit." }}';
                            this.scrollToConfigurator();
                            return;
                        }
                        if (this.isWrapSelected && !this.selectedMaterialId) {
                            this.validationError = '{{ __("front.material_required") ?? "Ju lutem zgjidhni materialin për Wrapping." }}';
                            this.scrollToConfigurator();
                            return;
                        }
                    }
                    this.step = s;
                    $wire.set('step', s, false);
                    this.scrollToConfigurator();
                },

                scrollToConfigurator() {
                    let el = document.getElementById('configurator');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }
             }">
        <div class="container">
            <div class="row justify-content-center text-center mb-10">
                <div class="col-lg-8">
                    <div class="subtitle text-[#28a745] font-black uppercase tracking-widest text-xs mb-2">{{ __('front.personalize') }}</div>
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white mb-3">{{ __('front.configure_your_service') }}</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto fs-15">{{ __('front.steps_description') }}</p>
                </div>
            </div>

            {{-- WIZARD STEPPERS --}}
            <div class="row justify-content-center mb-8">
                <div class="col-lg-8 text-center">
                    <div class="step-progress-wrapper">
                        <div class="step-progress-bar" :style="'width: ' + ((step - 1) * 50) + '%'"></div>
                        <div class="step-item" :class="{ 'active': step == 1, 'completed': step > 1 }" @click="goToStep(1)" style="cursor: pointer;">1</div>
                        <div class="step-item" :class="{ 'active': step == 2, 'completed': step > 2 }" @click="goToStep(2)" style="cursor: pointer;">2</div>
                        <div class="step-item" :class="{ 'active': step == 3 }" style="cursor: pointer;">3</div>
                    </div>
                    <div class="d-flex justify-content-between text-xs font-black uppercase tracking-widest text-gray-400 px-1 mt-2">
                        <span>{{ __('front.step_1_label') }}</span>
                        <span>{{ __('front.step_2_label') }}</span>
                        <span>{{ __('front.step_3_label') }}</span>
                    </div>
                </div>
            </div>

            {{-- SELECTION SUMMARY BAR --}}
            @if(!$success)
                <template x-if="selectedServices.length > 0 || selectedFpId">
                    <div class="row justify-content-center mb-4 animate-fadeIn">
                        <div class="col-lg-12">
                            <div class="selection-summary-container">
                                <div class="summary-header">
                                    <span class="summary-label"><i class="fa fa-shopping-basket me-2"></i> {{ __('front.your_selection') ?? 'Zgjedhja Juaj' }}</span>
                                    <span class="text-emerald-400 font-black text-sm" x-text="computedPriceDisplay"></span>
                                </div>

                                <div class="summary-items">
                                    <template x-for="sId in selectedServices" :key="'sum-serv-' + sId">
                                        <div class="summary-tag">
                                            <span x-text="(services.find(item => item.id == sId) || {}).name"></span>
                                            <i class="fa fa-times ms-1 cursor-pointer" @click="toggleService(sId)"></i>
                                        </div>
                                    </template>

                                    <template x-if="selectedFpId">
                                        <div class="summary-tag bg-emerald-950/80 border border-emerald-500/40 text-emerald-400">
                                            <i class="fa fa-car me-1"></i> <span x-text="step == 2 ? 'Mjet i Zgjedhur' : 'Madhësia e Mjetit'"></span>
                                            <i class="fa fa-times ms-1 cursor-pointer" @click="goToStep(2)"></i>
                                        </div>
                                    </template>

                                    <template x-if="selectedMaterialId">
                                        <div class="summary-tag">
                                            <i class="fa fa-fill-drip me-1"></i> <span x-text="(materials.find(item => item.id == selectedMaterialId) || {}).name"></span>
                                            <i class="fa fa-times ms-1 cursor-pointer" @click="selectMaterial(selectedMaterialId)"></i>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- STEP 1: SELECT SERVICES FIRST --}}
                <div x-show="step == 1" class="row g-4 animate-fadeIn">
                    <div class="col-12 text-center mb-2">
                        <h3 class="fs-24 text-white uppercase font-black">{{ __('front.step_1_title') }}</h3>
                        <p class="text-gray-400 fs-13">{{ __('front.basket_description') }}</p>
                    </div>

                    <template x-if="validationError">
                        <div class="col-12">
                            <div class="alert alert-danger p-3 mb-2 rounded-1 border-2 text-danger font-bold text-uppercase fs-11 shadow-lg" style="background: rgba(220, 53, 69, 0.2) !important; border-color: #dc3545 !important; color: #ff6b6b !important;">
                                <i class="fa fa-exclamation-triangle fs-16 me-2"></i> <span x-text="validationError"></span>
                            </div>
                        </div>
                    </template>

                    <div class="col-12">
                        <div class="row g-3">
                            @foreach($services as $s)
                            <div class="col-lg-4 col-md-6" wire:key="serv-card-{{ $s->id }}">
                                <div @click="toggleService({{ $s->id }})"
                                     class="wizard-card flex-row align-items-center gap-3 p-3"
                                     :class="{ 'active': selectedServices.includes({{ $s->id }}) }"
                                     style="min-height: 105px; cursor: pointer;">
                                    <img src="{{ $s->resolved_image }}" alt="{{ $s->name }}" class="rounded-1 object-cover shrink-0" style="width: 80px; height: 70px; border-radius: 6px;">
                                    <div class="text-start flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                            <h4 class="mb-0 text-white font-bold" style="font-size: 14px !important; color: #ffffff !important;">{{ $s->name }}</h4>
                                            <span class="text-[#28a745] font-black" style="color: #28a745 !important; font-size: 12px !important;">
                                                @if(str_contains(strtolower($s->name), 'wrap'))
                                                    <span x-text="'€' + Math.round(activeFp.min_price || 1000).toLocaleString() + ' - €' + Math.round(activeFp.max_price || 1300).toLocaleString()"></span>
                                                @else
                                                    €{{ number_format($s->base_price, 0) }}
                                                @endif
                                            </span>
                                        </div>
                                        <p class="mb-0 line-clamp-2" style="font-size: 11px !important; line-height: 1.35 !important; color: #d1d5db !important; opacity: 1 !important;">{{ $s->resolved_description }}</p>
                                    </div>
                                    <i class="fa fa-check-circle text-[#28a745] fs-18 shrink-0 ms-1" x-show="selectedServices.includes({{ $s->id }})" style="color: #28a745 !important;"></i>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12 text-center mt-5">
                        <button @click="goToStep(2)" class="btn-main fx-slide px-10 py-3" :class="{ 'opacity-50': selectedServices.length === 0 }">
                            <span>{{ __('front.continue') }} <i class="fa fa-arrow-right ms-2"></i></span>
                        </button>
                    </div>
                </div>

                {{-- STEP 2: SELECT VEHICLE SIZE & MATERIAL --}}
                <div x-show="step == 2" class="row g-4 animate-fadeIn justify-content-center">
                    <div class="col-12 text-center mb-2">
                        <h3 class="fs-24 text-white uppercase font-black">{{ __('front.step_2_title') }}</h3>
                        <p class="text-gray-400 fs-13">Zgjidhni madhësinë e mjetit tuaj për të parë çmimin e saktë të përshtatur.</p>
                    </div>

                    <template x-if="validationError">
                        <div class="col-12">
                            <div class="alert alert-danger p-3 mb-2 rounded-1 border-2 text-danger font-bold text-uppercase fs-11 shadow-lg" style="background: rgba(220, 53, 69, 0.2) !important; border-color: #dc3545 !important; color: #ff6b6b !important;">
                                <i class="fa fa-exclamation-triangle fs-16 me-2"></i> <span x-text="validationError"></span>
                            </div>
                        </div>
                    </template>

                    <div :class="isWrapSelected ? 'col-lg-7' : 'col-lg-12'">
                        <div class="row g-3 justify-content-center">
                            @forelse($frontendPrices as $fp)
                            <div class="{{ $this->isWrapSelected ? 'col-md-6' : 'col-md-4' }}" wire:key="fp-card-{{ $fp->id }}">
                                <div @click="selectFrontendPrice({{ $fp->id }})"
                                     class="wizard-card text-center p-4"
                                     :class="{ 'active': selectedFpId == {{ $fp->id }} }"
                                     style="min-height: 220px; border-radius: 12px; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <img src="{{ $fp->resolved_image }}" alt="{{ $fp->resolved_name }}" class="img-fluid mb-3" style="max-height: 90px; object-fit: contain;">
                                    <h3 class="fs-16 text-white font-black mb-1 uppercase" style="color: #fff !important;">
                                        @if(str_contains(strtolower($fp->name), 'piccola') || str_contains(strtolower($fp->name), 'small') || str_contains(strtolower($fp->name), 'vog'))
                                            {{ __('front.small_car_title') }}
                                        @elseif(str_contains(strtolower($fp->name), 'media') || str_contains(strtolower($fp->name), 'medium') || str_contains(strtolower($fp->name), 'mesm'))
                                            {{ __('front.medium_car_title') }}
                                        @elseif(str_contains(strtolower($fp->name), 'grande') || str_contains(strtolower($fp->name), 'large') || str_contains(strtolower($fp->name), 'madh'))
                                            {{ __('front.large_car_title') }}
                                        @else
                                            {{ $fp->name }}
                                        @endif
                                    </h3>
                                    <p class="fs-11 text-gray-400 mb-0" style="color: #aaa !important;">
                                        @if(str_contains(strtolower($fp->name), 'piccola') || str_contains(strtolower($fp->name), 'small') || str_contains(strtolower($fp->name), 'vog'))
                                            {{ __('front.small_car_desc') }}
                                        @elseif(str_contains(strtolower($fp->name), 'media') || str_contains(strtolower($fp->name), 'medium') || str_contains(strtolower($fp->name), 'mesm'))
                                            {{ __('front.medium_car_desc') }}
                                        @elseif(str_contains(strtolower($fp->name), 'grande') || str_contains(strtolower($fp->name), 'large') || str_contains(strtolower($fp->name), 'madh'))
                                            {{ __('front.large_car_desc') }}
                                        @else
                                            {{ $fp->notes }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center text-gray-400 font-bold p-8">
                                Çmimet e paketave po përditësohen.
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-lg-5 animate-fadeIn" x-show="isWrapSelected" x-transition:enter="transition ease-out duration-300">
                        <div class="p-4 bg-dark-2 rounded-1 shadow-2xl transition-all" style="border: 2px solid #28a745 !important;">
                            <h5 class="text-white text-uppercase tracking-widest fs-10 mb-4 flex align-items-center gap-2">
                                {{ __('front.choose_wrap') }}
                            </h5>
                            <div class="row g-2">
                                @foreach($materials as $mat)
                                <div class="col-6" wire:key="mat-card-{{ $mat->id }}">
                                    <div @click="selectMaterial({{ $mat->id }})" class="wizard-card p-2" :class="{ 'active': selectedMaterialId == {{ $mat->id }} }" style="min-height: 50px; cursor: pointer;">
                                        <h4 class="fs-10 mb-1 text-white">{{ $mat->name }}</h4>
                                        <span class="text-[#28a745] font-black fs-9" style="color: #28a745 !important;">{{ $mat->brand ? $mat->brand : '3M / Avery' }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <div class="price-estimate-container border border-white/5 rounded-1 p-3 m-0 d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-[9px] text-gray-500 uppercase tracking-widest block">{{ __('front.estimated_total') }}</span>
                                <div class="text-3xl font-black text-white" x-text="computedPriceDisplay"></div>
                            </div>
                            <button @click="goToStep(3)" class="btn-main fx-slide px-8 py-2">
                                <span>{{ __('front.continue_to_contact') }} <i class="fa fa-arrow-right ms-2"></i></span>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                {{-- STEP 3: CONTACT --}}
                <div x-show="step == 3" class="row justify-content-center animate-fadeIn mt-2">
                    <div class="col-lg-10">
                        <div class="p-30 bg-dark-2 rounded-1 section-padding-mobile" style="padding: 25px !important;">
                            <h2 class="mb-3 fs-24">{{ __('front.your_data') }}</h2>
                            <form wire:submit.prevent="submitAppointment" class="form-border">
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" wire:model="brand" class="form-control" placeholder="{{ __('front.brand_placeholder') }}" required style="height: 40px !important;"></div>
                                    <div class="col-md-6"><input type="text" wire:model="model" class="form-control" placeholder="{{ __('front.model_placeholder') }}" required style="height: 40px !important;"></div>
                                    <div class="col-md-6"><input type="text" wire:model="name" class="form-control" placeholder="{{ __('front.name_placeholder') }}" required style="height: 40px !important;"></div>
                                    <div class="col-md-6"><input type="text" wire:model="phone" class="form-control" placeholder="{{ __('front.phone_placeholder') }}" required inputmode="tel" style="height: 40px !important;"></div>
                                    <div class="col-md-12"><input type="email" wire:model="email" class="form-control" placeholder="{{ __('front.email_placeholder') }}" style="height: 40px !important;"></div>
                                    <div class="col-md-12"><textarea wire:model="message" class="form-control" placeholder="{{ __('front.notes_placeholder') }}" rows="2"></textarea></div>
                                    <div class="col-md-12 mt-3"><button type="submit" class="btn-main fx-slide w-100 py-2"><span>{{ __('front.send_request') }} <i class="fa fa-paper-plane ms-2"></i></span></button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @endif
        </div>

        {{-- STICKY FOOTER (MOBILE ONLY) --}}
        @if(!$success)
        <div class="sticky-action-bar animate-fadeInUp" x-show="step == 2">
            <div class="text-start">
                <span class="text-[9px] text-gray-500 uppercase tracking-widest block">{{ __('front.total') ?? 'Totali' }}</span>
                <span class="text-xl font-black text-white" x-text="computedPriceDisplay"></span>
            </div>
            <button @click="goToStep(3)" class="btn-main fx-slide" style="padding: 10px 20px;">
                <span>{{ __('front.continue') ?? 'Vazhdo' }} <i class="fa fa-arrow-right ms-2"></i></span>
            </button>
        </div>
        @endif
    </section>

    {{-- WHY WRAP SECTION --}}
    <section class="bg-dark-2 pt-16 pb-16 text-white border-t border-b border-white/5">
        <div class="container">
            <div class="row justify-content-center text-center mb-10">
                <div class="col-lg-8">
                    <div class="subtitle text-[#28a745] font-black uppercase tracking-widest text-xs mb-2">{{ __('front.personalize') }}</div>
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white mb-3">{{ __('front.why_wrap_title') }}</h2>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="p-6 bg-dark-1 rounded-2 border border-white/5 h-100">
                        <div class="size-12 rounded-xl bg-[#28a745]/10 border border-[#28a745]/30 flex items-center justify-center text-[#28a745] mb-4 text-xl">
                            <i class="fa fa-shield-alt"></i>
                        </div>
                        <h4 class="text-lg font-black uppercase text-white mb-2">{{ __('front.benefit_1_title') }}</h4>
                        <p class="text-gray-400 text-xs leading-relaxed mb-0">{{ __('front.benefit_1_desc') }}</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="p-6 bg-dark-1 rounded-2 border border-white/5 h-100">
                        <div class="size-12 rounded-xl bg-[#28a745]/10 border border-[#28a745]/30 flex items-center justify-center text-[#28a745] mb-4 text-xl">
                            <i class="fa fa-paint-brush"></i>
                        </div>
                        <h4 class="text-lg font-black uppercase text-white mb-2">{{ __('front.benefit_2_title') }}</h4>
                        <p class="text-gray-400 text-xs leading-relaxed mb-0">{{ __('front.benefit_2_desc') }}</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="p-6 bg-dark-1 rounded-2 border border-white/5 h-100">
                        <div class="size-12 rounded-xl bg-[#28a745]/10 border border-[#28a745]/30 flex items-center justify-center text-[#28a745] mb-4 text-xl">
                            <i class="fa fa-gem"></i>
                        </div>
                        <h4 class="text-lg font-black uppercase text-white mb-2">{{ __('front.benefit_3_title') }}</h4>
                        <p class="text-gray-400 text-xs leading-relaxed mb-0">{{ __('front.benefit_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ SECTION --}}
    <section class="pt-16 pb-16 bg-dark-1 text-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="subtitle text-[#28a745] font-black uppercase tracking-widest text-xs mb-2">{{ __('front.personalize') }}</div>
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white mb-8">{{ __('front.faq_title') }}</h2>

                    <div class="accordion s2" x-data="{ active: 1 }">
                        <div class="accordion-section mb-3">
                            <div class="accordion-section-title p-4 bg-dark-2 rounded-1 font-bold cursor-pointer text-start text-white flex justify-between items-center" :class="{ 'active': active === 1 }" @click.stop="active = (active === 1 ? null : 1)">
                                <span>{{ __('front.faq_1_q') }}</span>
                                <i class="fa" :class="active === 1 ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </div>
                            <div class="accordion-section-content p-4 bg-dark-2/50 rounded-b-1 text-start text-gray-400 text-sm" x-show="active === 1" x-transition>
                                <p class="mb-0">{{ __('front.faq_1_a') }}</p>
                            </div>
                        </div>

                        <div class="accordion-section mb-3">
                            <div class="accordion-section-title p-4 bg-dark-2 rounded-1 font-bold cursor-pointer text-start text-white flex justify-between items-center" :class="{ 'active': active === 2 }" @click.stop="active = (active === 2 ? null : 2)">
                                <span>{{ __('front.faq_2_q') }}</span>
                                <i class="fa" :class="active === 2 ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </div>
                            <div class="accordion-section-content p-4 bg-dark-2/50 rounded-b-1 text-start text-gray-400 text-sm" x-show="active === 2" x-transition>
                                <p class="mb-0">{{ __('front.faq_2_a') }}</p>
                            </div>
                        </div>

                        <div class="accordion-section">
                            <div class="accordion-section-title p-4 bg-dark-2 rounded-1 font-bold cursor-pointer text-start text-white flex justify-between items-center" :class="{ 'active': active === 3 }" @click.stop="active = (active === 3 ? null : 3)">
                                <span>{{ __('front.faq_3_q') }}</span>
                                <i class="fa" :class="active === 3 ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </div>
                            <div class="accordion-section-content p-4 bg-dark-2/50 rounded-b-1 text-start text-gray-400 text-sm" x-show="active === 3" x-transition>
                                <p class="mb-0">{{ __('front.faq_3_a') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BRANDS WE TRUST SECTION --}}
    @if(!$materialBrands->isEmpty())
    <section class="py-12 bg-dark-2 border-t border-white/5">
        <div class="container">
            <div class="text-center mb-8">
                <span class="text-xs font-black uppercase tracking-widest text-gray-400">{{ __('front.brands_title') }}</span>
            </div>
            <div class="row align-items-center justify-content-center g-4">
                @foreach($materialBrands as $b)
                <div class="col-lg-2 col-md-3 col-6 text-center">
                    <div class="p-3 bg-dark-1/50 rounded-2 border border-white/5 hover:border-[#28a745]/30 transition-all">
                        <span class="text-sm font-black uppercase text-gray-300 tracking-wider">{{ $b->name }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
