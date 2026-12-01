<div>
    {{-- WIZARD MAIN CONTAINER --}}
    <section id="section-configurator" class="pt-10 pb-16 bg-dark-1 text-white relative">
        <div class="container"
             x-data="{
                step: @entangle('step'),
                selectedFpId: @entangle('selected_frontend_price_id'),
                selectedServices: @entangle('selected_services'),
                selectedMaterialId: @entangle('material_id'),
                packages: @json($frontendPrices->map(fn($f) => [
                    'id' => $f->id,
                    'name' => $f->name,
                    'notes' => $f->notes,
                    'min_price' => (float)$f->min_price,
                    'max_price' => (float)$f->max_price,
                    'image' => $f->resolved_image,
                    'body_type_ids' => $f->body_type_ids ?? [],
                ])),
                services: @json($services->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'base_price' => (float)$s->base_price,
                    'is_wrap' => str_contains(strtolower($s->name), 'wrap'),
                    'image' => $s->resolved_image,
                    'description' => $s->resolved_description,
                ])),
                materials: @json($materials->map(fn($m) => [
                    'id' => $m->id,
                    'name' => $m->name,
                    'brand' => $m->brand,
                    'sell_price' => (float)$m->sell_price,
                ])),

                get activePackage() {
                    return this.packages.find(p => p.id == this.selectedFpId) || this.packages[0] || {};
                },

                get isWrapSelected() {
                    return this.selectedServices.some(sId => {
                        let s = this.services.find(item => item.id == sId);
                        return s && s.is_wrap;
                    });
                },

                get computedPriceDisplay() {
                    let fp = this.activePackage;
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

                selectPackage(id) {
                    this.selectedFpId = id;
                    let fp = this.packages.find(p => p.id == id);
                    if (fp && fp.body_type_ids && fp.body_type_ids.length > 0) {
                        $wire.set('body_type_id', fp.body_type_ids[0]);
                    }
                    this.step = 2;
                    this.scrollToConfigurator();
                },

                toggleService(id) {
                    let idx = this.selectedServices.indexOf(id);
                    if (idx > -1) {
                        this.selectedServices.splice(idx, 1);
                    } else {
                        this.selectedServices.push(id);
                    }
                },

                selectMaterial(id) {
                    if (this.selectedMaterialId == id) {
                        this.selectedMaterialId = null;
                    } else {
                        this.selectedMaterialId = id;
                    }
                },

                goToStep(s) {
                    if (s == 3) {
                        if (this.selectedServices.length === 0 && !this.selectedMaterialId) {
                            $wire.set('validationError', '{{ __("front.select_at_least_one") }}');
                            this.scrollToConfigurator();
                            return;
                        }
                        if (this.isWrapSelected && !this.selectedMaterialId) {
                            $wire.set('validationError', '{{ __("front.material_required") ?? "Ju lutem zgjidhni materialin për Wrapping." }}');
                            this.scrollToConfigurator();
                            return;
                        }
                    }
                    this.step = s;
                    this.scrollToConfigurator();
                },

                scrollToConfigurator() {
                    let el = document.getElementById('section-configurator');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }
             }">

            {{-- WIZARD STEPPERS --}}
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <div class="wizard-steps-container">
                        <div class="wizard-step-item" :class="{ 'active': step == 1, 'completed': step > 1 }" @click="goToStep(1)">
                            <div class="step-icon">1</div>
                            <span class="step-label">{{ __('front.step_1_label') }}</span>
                        </div>
                        <div class="step-line" :class="{ 'active': step > 1 }"></div>
                        <div class="wizard-step-item" :class="{ 'active': step == 2, 'completed': step > 2 }" @click="goToStep(2)">
                            <div class="step-icon">2</div>
                            <span class="step-label">{{ __('front.step_2_label') }}</span>
                        </div>
                        <div class="step-line" :class="{ 'active': step > 2 }"></div>
                        <div class="wizard-step-item" :class="{ 'active': step == 3 }">
                            <div class="step-icon">3</div>
                            <span class="step-label">{{ __('front.step_3_label') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- WIZARD CARDS & SELECTION SUMMARY BAR --}}
            <div class="wizard-content-wrapper">
                <template x-if="selectedFpId || selectedServices.length > 0">
                    <div class="selection-summary-bar mb-4 p-3 bg-dark-2 rounded-1 border border-white/5 flex items-center justify-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="text-xs text-gray-400 font-bold uppercase tracking-widest me-2">{{ __('front.selected') }}:</span>

                            <template x-if="activePackage && activePackage.name">
                                <div class="summary-tag bg-emerald-950/80 border border-emerald-500/40 text-emerald-400">
                                    <i class="fa fa-car me-1"></i> <span x-text="activePackage.name"></span>
                                    <i class="fa fa-times ms-1 cursor-pointer" @click="step = 1"></i>
                                </div>
                            </template>

                            <template x-for="sId in selectedServices" :key="'sum-serv-' + sId">
                                <div class="summary-tag bg-gray-800 text-white border border-gray-700">
                                    <span x-text="(services.find(item => item.id == sId) || {}).name"></span>
                                    <i class="fa fa-times ms-1 cursor-pointer" @click="toggleService(sId)"></i>
                                </div>
                            </template>

                            <template x-if="selectedMaterialId">
                                <div class="summary-tag bg-gray-800 text-white border border-gray-700">
                                    <i class="fa fa-fill-drip me-1"></i> <span x-text="(materials.find(item => item.id == selectedMaterialId) || {}).name"></span>
                                    <i class="fa fa-times ms-1 cursor-pointer" @click="selectMaterial(selectedMaterialId)"></i>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- STEP 1: VEHICLE SIZE SELECTION --}}
                <div x-show="step == 1" x-transition:enter="transition ease-out duration-200" class="row g-4 justify-content-center">
                    <div class="col-12 text-center mb-4">
                        <div class="subtitle">{{ __('front.personalize') }}</div>
                        <h2 class="fs-32">{{ __('front.step_1_title') }}</h2>
                    </div>

                    <template x-for="fp in packages" :key="'fp-card-' + fp.id">
                        <div class="col-lg-4 col-md-4 col-12">
                            <div @click="selectPackage(fp.id)"
                                 class="wizard-card text-center p-4"
                                 :class="{ 'active': selectedFpId == fp.id }"
                                 style="min-height: 230px; border-radius: 12px; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img :src="fp.image" :alt="fp.name" class="img-fluid mb-3" style="max-height: 95px; object-fit: contain;">
                                <h3 class="fs-18 text-white font-black mb-1 uppercase" style="color: #fff !important;" x-text="fp.name"></h3>
                                <p class="fs-11 text-gray-400 mb-3" style="color: #aaa !important;" x-text="fp.notes"></p>
                                <div class="inline-block px-3 py-1.5 rounded-full text-emerald-400 font-black text-xs" style="background: rgba(40, 167, 69, 0.15); border: 1px solid rgba(40, 167, 69, 0.4); color: #28a745 !important;">
                                    <span x-text="'€' + Math.round(fp.min_price).toLocaleString() + ' - €' + Math.round(fp.max_price).toLocaleString()"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- STEP 2: MULTI-SERVICES & MATERIALS SELECTION --}}
                <div x-show="step == 2" x-transition:enter="transition ease-out duration-200" class="row g-4 mt-0">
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

                    <div :class="isWrapSelected ? 'col-lg-7' : 'col-lg-12'">
                        <h5 class="text-white text-uppercase tracking-widest fs-10 mb-3 border-l-2 border-[#28a745] pl-3">{{ __('front.detailing_services') }}</h5>
                        <div class="row g-2">
                            <template x-for="s in services" :key="'serv-card-' + s.id">
                                <div :class="isWrapSelected ? 'col-md-6' : 'col-md-4'">
                                    <div @click="toggleService(s.id)"
                                         class="wizard-card flex-row align-items-center gap-3 p-3"
                                         :class="{ 'active': selectedServices.includes(s.id) }"
                                         style="min-height: 95px; cursor: pointer;">
                                        <img :src="s.image" :alt="s.name" class="rounded-1 object-cover shrink-0" style="width: 75px; height: 65px; border-radius: 6px;">
                                        <div class="text-start flex-grow-1">
                                            <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                                <h4 class="mb-0 text-white font-bold" style="font-size: 13px !important; color: #ffffff !important;" x-text="s.name"></h4>
                                                <span class="text-[#28a745] font-black" style="color: #28a745 !important; font-size: 11px !important;">
                                                    <template x-if="s.is_wrap">
                                                        <span x-text="'€' + Math.round(activePackage.min_price || 1000).toLocaleString() + ' - €' + Math.round(activePackage.max_price || 1300).toLocaleString()"></span>
                                                    </template>
                                                    <template x-if="!s.is_wrap">
                                                        <span x-text="'€' + Math.round(s.base_price).toLocaleString()"></span>
                                                    </template>
                                                </span>
                                            </div>
                                            <p class="mb-0 line-clamp-2" style="font-size: 11px !important; line-height: 1.35 !important; color: #d1d5db !important; opacity: 1 !important; font-weight: 500 !important;" x-text="s.description"></p>
                                        </div>
                                        <i class="fa fa-check-circle text-[#28a745] fs-16 shrink-0 ms-1" x-show="selectedServices.includes(s.id)" style="color: #28a745 !important;"></i>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="col-lg-5" x-show="isWrapSelected" x-transition:enter="transition ease-out duration-200">
                        <div class="p-4 bg-dark-2 rounded-1 shadow-2xl transition-all" style="border: 2px solid {{ ($validationError && !$material_id) ? '#dc3545' : '#28a745' }} !important;">
                            <h5 class="{{ ($validationError && !$material_id) ? 'text-danger' : 'text-white' }} text-uppercase tracking-widest fs-10 mb-4 flex align-items-center gap-2">
                                {{ __('front.choose_wrap') }}
                            </h5>
                            <div class="row g-2">
                                <template x-for="mat in materials" :key="'mat-card-' + mat.id">
                                    <div class="col-6">
                                        <div @click="selectMaterial(mat.id)"
                                             class="wizard-card p-2"
                                             :class="{ 'active': selectedMaterialId == mat.id }"
                                             style="min-height: 50px; cursor: pointer;">
                                            <h4 class="fs-10 mb-1 text-white" x-text="mat.name"></h4>
                                            <span class="text-[#28a745] font-black fs-9" style="color: #28a745 !important;" x-text="mat.brand || '3M / Avery'"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- INSTANT TOTAL ESTIMATE BAR --}}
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

                {{-- STEP 3: CONTACT & APPOINTMENT FORM --}}
                <div x-show="step == 3" x-transition:enter="transition ease-out duration-200" class="row justify-content-center mt-0">
                    <div class="col-lg-8">
                        <div class="bg-dark-2 p-5 rounded-1 border border-white/5">
                            <div class="text-center mb-4">
                                <h3 class="text-white fs-24 mb-1">{{ __('front.final_step') }}</h3>
                                <p class="text-gray-400 text-sm">{{ __('front.fill_details') }}</p>
                            </div>

                            <form wire:submit.prevent="submitAppointment" class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.your_name') }} *</label>
                                    <input type="text" wire:model="name" class="form-control bg-dark border-gray-700 text-white rounded-1" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.your_phone') }} *</label>
                                    <input type="text" wire:model="phone" class="form-control bg-dark border-gray-700 text-white rounded-1" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.your_email') }}</label>
                                    <input type="email" wire:model="email" class="form-control bg-dark border-gray-700 text-white rounded-1">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.car_brand') }} *</label>
                                    <input type="text" wire:model="brand" placeholder="e.g. BMW" class="form-control bg-dark border-gray-700 text-white rounded-1" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.car_model') }} *</label>
                                    <input type="text" wire:model="model" placeholder="e.g. M3" class="form-control bg-dark border-gray-700 text-white rounded-1" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-xs text-gray-400 uppercase font-bold">{{ __('front.additional_notes') }}</label>
                                    <textarea wire:model="message" rows="3" class="form-control bg-dark border-gray-700 text-white rounded-1" placeholder="Shkruani ndonjë kërkesë apo detaj shtesë..."></textarea>
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button type="submit" class="btn-main fx-slide px-10 py-3 w-100">
                                        <span>{{ __('front.send_booking_request') }} <i class="fa fa-paper-plane ms-2"></i></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- SUCCESS STATE --}}
                @if($success)
                <div class="row justify-content-center mt-4">
                    <div class="col-lg-8 text-center p-5 bg-emerald-950/80 border border-emerald-500/50 rounded-1">
                        <i class="fa fa-check-circle text-emerald-400 fs-48 mb-3"></i>
                        <h3 class="text-white fs-28 mb-2">{{ __('front.request_received_title') }}</h3>
                        <p class="text-emerald-200 text-sm mb-4">{{ __('front.request_received_desc') }}</p>
                        <button wire:click="$set('success', false)" class="btn-main fx-slide px-8 py-2">
                            <span>{{ __('front.new_configuration') }}</span>
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
