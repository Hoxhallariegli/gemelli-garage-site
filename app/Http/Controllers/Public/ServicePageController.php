<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ServicePageController extends Controller
{
    /**
     * @return array<string, array<string, string>>
     */
    public static function catalog(): array
    {
        return [
            'car-wrapping' => [
                'slug' => 'car-wrapping',
                'number' => '01',
                'prefix' => 'srv_wrap',
                'short_key' => 'front.wrapping',
                'image' => 'assets/front/gemelli-garage/images/services/3.webp',
            ],
            'oscuramento-vetri' => [
                'slug' => 'oscuramento-vetri',
                'number' => '02',
                'prefix' => 'srv_tint',
                'short_key' => 'front.tinting',
                'image' => 'assets/front/gemelli-garage/images/services/1.webp',
            ],
            'car-detailing' => [
                'slug' => 'car-detailing',
                'number' => '03',
                'prefix' => 'srv_detail',
                'short_key' => 'front.detailing',
                'image' => 'assets/front/gemelli-garage/images/services/5.webp',
            ],
            'lucidatura-auto' => [
                'slug' => 'lucidatura-auto',
                'number' => '04',
                'prefix' => 'srv_polish',
                'short_key' => 'front.polishing',
                'image' => 'assets/front/gemelli-garage/images/services/4.webp',
            ],
        ];
    }

    public function index(): View
    {
        return view('public.services');
    }

    public function show(string $slug): View
    {
        $catalog = self::catalog();

        abort_unless(isset($catalog[$slug]), 404);

        $service = $catalog[$slug];
        $otherServices = collect($catalog)->except($slug)->values()->all();

        return view('public.service-detail', [
            'service' => $service,
            'otherServices' => $otherServices,
        ]);
    }
}
