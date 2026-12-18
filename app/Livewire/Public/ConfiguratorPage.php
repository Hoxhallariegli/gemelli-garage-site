<?php

namespace App\Livewire\Public;

use App\Domain\JobRequest\Actions\CreateJobRequestAction;
use App\Domain\JobRequest\DTOs\JobRequestDTO;
use App\Mail\Public\JobRequestConfirmation;
use App\Models\BodyType;
use App\Models\FrontendPrice;
use App\Models\Material;
use App\Models\Service;
use App\Models\SmsTemplate;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ConfiguratorPage extends Component
{
    // Form Data
    public $brand;
    public $model;
    public $body_type_id = 3;
    public $selected_frontend_price_id;
    public $selected_services = [];
    public $material_id;
    public $name, $email, $phone, $message;

    // UI State
    public $step = 1; // 1: Vehicle, 2: Services & Wrap, 3: Contact
    public $success = false;
    public $validationError = null;

    public function mount(): void
    {
        $firstFp = FrontendPrice::where('active', true)->first();
        if ($firstFp) {
            $this->selected_frontend_price_id = $firstFp->id;
            if (!empty($firstFp->body_type_ids) && is_array($firstFp->body_type_ids)) {
                $this->body_type_id = $firstFp->body_type_ids[0];
            }
        }

        // Pre-select by explicit service_id (from Homepage cards)
        $serviceId = request()->integer('service_id');
        if ($serviceId > 0) {
            $service = Service::where('active', true)->find($serviceId);
            if ($service) {
                $this->selected_services = [$service->id];
                $this->step = 2;
                return;
            }
        }

        // Pre-select by service slug (from /servizi or dedicated service pages)
        $serviceSlug = strtolower((string) request()->query('service', ''));
        if ($serviceSlug !== '') {
            $keywordsBySlug = [
                'car-wrapping' => ['wrap'],
                'oscuramento-vetri' => ['oscuramento vetri', 'vetri', 'tinting', 'xham'],
                'car-detailing' => ['detailing', 'tappezzeria'],
                'lucidatura-auto' => ['lucidatura', 'polishing', 'lucidim', 'polir'],
            ];

            if (isset($keywordsBySlug[$serviceSlug])) {
                $keywords = $keywordsBySlug[$serviceSlug];
                $matched = Service::where('active', true)->get()->first(function ($s) use ($keywords) {
                    $name = strtolower((string) $s->name);
                    foreach ($keywords as $kw) {
                        if (str_contains($name, $kw)) {
                            return true;
                        }
                    }
                    return false;
                });

                if ($matched) {
                    $this->selected_services = [$matched->id];
                }
            }
        }
    }

    public function selectFrontendPrice($id): void
    {
        $this->selected_frontend_price_id = $id;
        $this->validationError = null;

        $fp = FrontendPrice::find($id);
        if ($fp && !empty($fp->body_type_ids) && is_array($fp->body_type_ids)) {
            $this->body_type_id = $fp->body_type_ids[0];
        }

        $this->step = 2;
        $this->dispatch('scroll-to-configurator');
    }

    public function selectBodyType($id): void
    {
        $this->body_type_id = $id;
        $this->validationError = null;
        $this->step = 2;
        $this->dispatch('scroll-to-configurator');
    }

    public function toggleService($id): void
    {
        $this->validationError = null;
        if (in_array($id, $this->selected_services)) {
            $this->selected_services = array_values(array_diff($this->selected_services, [$id]));
        } else {
            $this->selected_services[] = $id;
        }
    }

    public function selectMaterial($id): void
    {
        $this->validationError = null;
        if ($this->material_id == $id) {
            $this->material_id = null;
        } else {
            $this->material_id = $id;
        }
    }

    public function goToStep($step): void
    {
        $this->validationError = null;

        if ($step == 3) {
            if (empty($this->selected_services) && !$this->material_id) {
                $this->validationError = __('front.select_at_least_one');
                $this->dispatch('scroll-to-configurator');
                return;
            }

            if ($this->isWrapSelected && !$this->material_id) {
                $this->validationError = __('front.material_required') ?? 'Per favore seleziona un materiale per il Wrapping.';
                $this->dispatch('scroll-to-configurator');
                return;
            }
        }

        if ($step == 2 && !$this->body_type_id && !$this->selected_frontend_price_id) {
            $this->step = 1;
            $this->dispatch('scroll-to-configurator');
            return;
        }

        $this->step = $step;
        $this->dispatch('scroll-to-configurator');
    }

    public function getSelectedFrontendPriceProperty()
    {
        if ($this->selected_frontend_price_id) {
            return FrontendPrice::find($this->selected_frontend_price_id);
        }
        return FrontendPrice::where('active', true)->first();
    }

    public function getEstimatedPriceRangeProperty(): array
    {
        $minTotal = 0;
        $maxTotal = 0;
        $hasRange = false;

        $activeFp = $this->selectedFrontendPrice;
        $minBase = $activeFp ? (float) $activeFp->min_price : 1000.0;
        $maxBase = $activeFp ? (float) $activeFp->max_price : 1300.0;

        foreach ($this->selected_services as $sId) {
            $service = Service::find($sId);
            if ($service) {
                if (str_contains(strtolower($service->name), 'wrap')) {
                    $hasRange = true;
                    $minTotal += $minBase;
                    $maxTotal += $maxBase;
                } else {
                    $minTotal += (float) $service->base_price;
                    $maxTotal += (float) $service->base_price;
                }
            }
        }

        if ($this->material_id) {
            $hasRange = true;
            $material = Material::find($this->material_id);
            $matAdd = $material ? (float) $material->sell_price : 0;

            if ($minTotal == 0) {
                $minTotal = $minBase + $matAdd;
                $maxTotal = $maxBase + $matAdd;
            } else {
                $minTotal += $matAdd;
                $maxTotal += $matAdd;
            }
        }

        return [
            'min' => $minTotal,
            'max' => $maxTotal,
            'has_range' => $hasRange && ($maxTotal > $minTotal),
            'active_fp' => $activeFp,
        ];
    }

    public function getEstimatedPriceDisplayProperty(): string
    {
        $range = $this->estimatedPriceRange;
        if ($range['has_range']) {
            return '€' . number_format($range['min'], 0) . ' - €' . number_format($range['max'], 0);
        }

        return '€' . number_format($range['min'], 0);
    }

    public function getEstimatedPriceProperty()
    {
        return $this->estimatedPriceRange['min'];
    }

    public function getSelectedServicesDataProperty()
    {
        return Service::whereIn('id', $this->selected_services)->get();
    }

    public function getSelectedMaterialDataProperty()
    {
        return $this->material_id ? Material::find($this->material_id) : null;
    }

    public function getSelectedBodyTypeDataProperty()
    {
        return $this->body_type_id ? BodyType::find($this->body_type_id) : null;
    }

    public function getIsWrapSelectedProperty(): bool
    {
        return Service::whereIn('id', $this->selected_services)
            ->where('name', 'LIKE', '%Wrap%')
            ->count() > 0;
    }

    public function submitAppointment(CreateJobRequestAction $action): void
    {
        $this->validate([
            'name' => 'required|min:3',
            'phone' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'body_type_id' => 'required',
        ]);

        $serviceId = empty($this->selected_services) ? null : $this->selected_services[0];

        $dto = JobRequestDTO::fromArray([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'brand' => $this->brand,
            'model' => $this->model,
            'body_type_id' => $this->body_type_id,
            'service_id' => $serviceId,
            'material_id' => $this->material_id,
            'estimated_price' => $this->estimatedPriceDisplay,
            'message' => __('front.chosen_services') . ': ' . implode(', ', Service::whereIn('id', $this->selected_services)->pluck('name')->toArray()) . "\n\n" . $this->message,
            'status' => 'pending',
        ]);

        $item = $action->execute($dto);

        if ($this->email) {
            try {
                Mail::to($this->email)->send(new JobRequestConfirmation($item));
            } catch (\Exception $e) {
                Log::error('Mail failed: ' . $e->getMessage());
            }
        }

        if ($item->phone) {
            try {
                $whatsapp = app(WhatsAppService::class);
                $brandStr = $item->brand ?? '';
                $modelStr = $item->model ?? '';
                $vehicleStr = trim("$brandStr $modelStr");
                $garageName = mb_strtoupper($item->garage?->name ?? 'GEMELLI GARAGE');

                $templateBody = SmsTemplate::getTemplate('booking_confirmation');

                if ($templateBody) {
                    $msg = str_replace(
                        ['{name}', '{vehicle}', '{garage}'],
                        [$item->name, $vehicleStr, $garageName],
                        $templateBody
                    );
                } else {
                    $msg = "--- {$garageName} ---\n\n" .
                           "Përshëndetje *" . $item->name . "*,\n\n" .
                           "Aplikimi juaj për rezervim të mjetit (" . $vehicleStr . ") u realizua me sukses!\n\n" .
                           "Ekipi ynë po e shqyrton kërkesën dhe do t'ju kontaktojë së shpejti për konfirmimin përfundimtar.\n\n" .
                           "Faleminderit!";
                }

                $whatsapp->send(
                    phone: $item->phone,
                    message: $msg,
                    tenantId: $item->tenant_id ?? 1
                );
            } catch (\Throwable $e) {
                Log::warning('WhatsApp booking notification error: ' . $e->getMessage());
            }
        }

        $this->success = true;
        $this->reset(['name', 'email', 'phone', 'message', 'brand', 'model', 'body_type_id', 'selected_services', 'material_id', 'step']);
    }

    public function render()
    {
        return view('livewire.public.configurator-page', [
            'services' => Service::where('tenant_id', 1)->where('active', true)->get(),
            'materials' => Material::where('tenant_id', 1)->get(),
            'bodyTypes' => BodyType::all(),
            'frontendPrices' => FrontendPrice::where('tenant_id', 1)->where('active', true)->get(),
        ])->layout('components.layouts.guest', [
            'metaTitle' => __('front.quote_meta_title'),
            'metaDescription' => __('front.quote_meta_description'),
            'metaKeywords' => __('front.quote_meta_keywords'),
        ]);
    }
}
