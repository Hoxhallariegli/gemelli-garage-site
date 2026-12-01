<?php

namespace Database\Seeders;

use App\Models\FrontendPrice;
use Illuminate\Database\Seeder;

class FrontendPriceSeeder extends Seeder
{
    public function run(): void
    {
        FrontendPrice::updateOrCreate(
            ['name' => 'Auto Piccola'],
            [
                'tenant_id' => 1,
                'min_price' => 1000,
                'max_price' => 1300,
                'body_type_ids' => [3, 5, 9],
                'active' => true,
                'notes' => 'Hatchback, Mini, City Car, Coupe',
            ]
        );

        FrontendPrice::updateOrCreate(
            ['name' => 'Auto Media'],
            [
                'tenant_id' => 1,
                'min_price' => 1300,
                'max_price' => 1700,
                'body_type_ids' => [1, 6],
                'active' => true,
                'notes' => 'Sedan, Station Wagon, Crossover',
            ]
        );

        FrontendPrice::updateOrCreate(
            ['name' => 'Auto Grande / SUV'],
            [
                'tenant_id' => 1,
                'min_price' => 1700,
                'max_price' => 2300,
                'body_type_ids' => [2, 7, 8, 10, 11, 12],
                'active' => true,
                'notes' => 'SUV, Pickup, Van, 4x4, Commercial',
            ]
        );
    }
}
