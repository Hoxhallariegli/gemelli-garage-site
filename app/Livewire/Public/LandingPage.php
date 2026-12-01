<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Service;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use App\Models\Material;
use App\Models\JobRequest;
use App\Domain\JobRequest\DTOs\JobRequestDTO;
use App\Domain\JobRequest\Actions\CreateJobRequestAction;
use Illuminate\Support\Facades\Mail;
use App\Mail\Public\JobRequestConfirmation;

class LandingPage extends Component
{
    // Form Data
    public $brand;
    public $model;
    public $body_type_id = 3;
    public $selected_size = 'small'; // 'small', 'medium', 'large'
    public $selected_services = [];
    public $material_id;
    public $name, $email, $phone, $message;

    // UI State
    public $step = 1; // 1: Vehicle, 2: Configurator, 3: Contact
    public $success = false;
    public $validationError = null;

    public function selectVehicleSize($size)
    {
        $this->selected_size = $size;
        $this->validationError = null;

        $map = [
            'small' => 3,  // Hatchback / Small
            'medium' => 1, // Sedan / Medium
            'large' => 2,  // SUV / Large
        ];

        $this->body_type_id = $map[$size] ?? 3;
        $this->step = 2;
        $this->dispatch('scroll-to-configurator');
    }

    public function selectBodyType($id)
    {
        $this->body_type_id = $id;
        $this->validationError = null;

        if (in_array($id, [3, 5, 9, 17, 18])) {
            $this->selected_size = 'small';
        } elseif (in_array($id, [1, 6, 7, 8])) {
            $this->selected_size = 'medium';
        } else {
            $this->selected_size = 'large';
        }

        $this->step = 2;
        $this->dispatch('scroll-to-configurator');
    }

    public function toggleService($id)
    {
        $this->validationError = null;
        if (in_array($id, $this->selected_services)) {
            $this->selected_services = array_diff($this->selected_services, [$id]);
        } else {
            $this->selected_services[] = $id;
        }
    }

    public function addServiceAndScroll($id)
    {
        $this->validationError = null;
        if (!in_array($id, $this->selected_services)) {
            $this->selected_services[] = $id;
        }
        $this->step = 2;
        $this->dispatch('scroll-to-configurator');
    }

    public function selectMaterial($id)
    {
        $this->validationError = null;
        if ($this->material_id == $id) {
            $this->material_id = null;
        } else {
            $this->material_id = $id;
        }
    }

    public function goToStep($step)
    {
        $this->validationError = null;

        // Validation before going to Step 3
        if ($step == 3) {
            if (empty($this->selected_services) && !$this->material_id) {
                $this->validationError = __('front.select_at_least_one');
                $this->dispatch('scroll-to-configurator');
                return;
            }

            if ($this->isWrapSelected && !$this->material_id) {
                $this->validationError = __('front.material_required') ?? 'Ju lutem zgjidhni materialin për Wrapping.';
                $this->dispatch('scroll-to-configurator');
                return;
            }
        }

        if ($step == 2 && !$this->body_type_id) {
            $this->step = 1;
            $this->dispatch('scroll-to-configurator');
            return;
        }

        $this->step = $step;
        $this->dispatch('scroll-to-configurator');
    }

    public function getEstimatedPriceRangeProperty(): array
    {
        $minTotal = 0;
        $maxTotal = 0;
        $hasRange = false;

        $sizeRanges = [
            'small' => ['min' => 1000, 'max' => 1300],
            'medium' => ['min' => 1300, 'max' => 1700],
            'large' => ['min' => 1700, 'max' => 2300],
        ];

        try {
            $fpSmall = \App\Models\FrontendPrice::where('active', true)->where(function($q) {
                $q->where('name', 'LIKE', '%Piccola%')->orWhere('name', 'LIKE', '%Vog%')->orWhere('name', 'LIKE', '%Small%');
            })->first();
            if ($fpSmall) {
                $sizeRanges['small'] = ['min' => (float)$fpSmall->min_price, 'max' => (float)$fpSmall->max_price];
            }

            $fpMedium = \App\Models\FrontendPrice::where('active', true)->where(function($q) {
                $q->where('name', 'LIKE', '%Media%')->orWhere('name', 'LIKE', '%Mesm%')->orWhere('name', 'LIKE', '%Medium%');
            })->first();
            if ($fpMedium) {
                $sizeRanges['medium'] = ['min' => (float)$fpMedium->min_price, 'max' => (float)$fpMedium->max_price];
            }

            $fpLarge = \App\Models\FrontendPrice::where('active', true)->where(function($q) {
                $q->where('name', 'LIKE', '%Grande%')->orWhere('name', 'LIKE', '%Madh%')->orWhere('name', 'LIKE', '%Large%');
            })->first();
            if ($fpLarge) {
                $sizeRanges['large'] = ['min' => (float)$fpLarge->min_price, 'max' => (float)$fpLarge->max_price];
            }
        } catch (\Throwable $e) {}

        $activeRange = $sizeRanges[$this->selected_size] ?? $sizeRanges['small'];

        foreach ($this->selected_services as $sId) {
            $service = Service::find($sId);
            if ($service) {
                if (str_contains(strtolower($service->name), 'wrap')) {
                    $hasRange = true;
                    $minTotal += $activeRange['min'];
                    $maxTotal += $activeRange['max'];
                } else {
                    $minTotal += (float) $service->base_price;
                    $maxTotal += (float) $service->base_price;
                }
            }
        }

        if ($this->material_id) {
            $hasRange = true;
            $material = Material::find($this->material_id);
            $bt = \App\Models\BodyType::find($this->body_type_id);
            $matAdd = ($bt ? $bt->wrap_meters : 15) * ($material ? $material->sell_price : 0);

            if ($minTotal == 0) {
                $minTotal = $activeRange['min'] + $matAdd;
                $maxTotal = $activeRange['max'] + $matAdd;
            } else {
                $minTotal += $matAdd;
                $maxTotal += $matAdd;
            }
        }

        return [
            'min' => $minTotal,
            'max' => $maxTotal,
            'has_range' => $hasRange && ($maxTotal > $minTotal),
            'active_range' => $activeRange,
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
        return $this->body_type_id ? \App\Models\BodyType::find($this->body_type_id) : null;
    }

    public function getIsWrapSelectedProperty()
    {
        $wrapServices = Service::whereIn('id', $this->selected_services)
            ->where('name', 'LIKE', '%Wrap%')
            ->count();

        return $wrapServices > 0;
    }

    public function submitAppointment(CreateJobRequestAction $action)
    {
        $this->validate([
            'name' => 'required|min:3',
            'phone' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'body_type_id' => 'required',
        ]);

        $serviceIds = empty($this->selected_services) ? null : $this->selected_services[0];

        $dto = JobRequestDTO::fromArray([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'brand' => $this->brand,
            'model' => $this->model,
            'body_type_id' => $this->body_type_id,
            'service_id' => $serviceIds,
            'material_id' => $this->material_id,
            'estimated_price' => $this->estimatedPriceDisplay,
            'message' => __('front.chosen_services') . ": " . implode(', ', Service::whereIn('id', $this->selected_services)->pluck('name')->toArray()) . "\n\n" . $this->message,
            'status' => 'pending',
        ]);

        $item = $action->execute($dto);

        if ($this->email) {
            try {
                Mail::to($this->email)->send(new JobRequestConfirmation($item));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Mail failed: ' . $e->getMessage());
            }
        }

        if ($item->phone) {
            try {
                $whatsapp = app(\App\Services\WhatsAppService::class);
                $brandStr = $item->brand ?? '';
                $modelStr = $item->model ?? '';
                $vehicleStr = trim("$brandStr $modelStr");
                $garageName = mb_strtoupper($item->garage?->name ?? 'GEMELLI GARAGE');

                $templateBody = \App\Models\SmsTemplate::getTemplate('booking_confirmation');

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
                \Illuminate\Support\Facades\Log::warning('WhatsApp booking notification error: ' . $e->getMessage());
            }
        }

        $this->success = true;
        $this->reset(['name', 'email', 'phone', 'message', 'brand', 'model', 'body_type_id', 'selected_services', 'material_id', 'step']);
    }

    public function render()
    {
        $materialBrands = \App\Models\MaterialBrand::all();

        // Fallback to materials table if material_brands is empty
        if ($materialBrands->isEmpty()) {
            $materialBrands = Material::query()
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->pluck('brand')
                ->unique()
                ->map(fn($name) => (object)['name' => $name, 'image' => null]);
        }

        return view('livewire.public.landing-page', [
            'services' => Service::where('active', true)->get(),
            'materials' => Material::all(),
            'bodyTypes' => \App\Models\BodyType::all(),
            'materialBrands' => $materialBrands,
        ])->layout('components.layouts.guest');
    }
}
