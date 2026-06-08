<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\CarModel;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Toyota' => ['Camry','Corolla','RAV4','Land Cruiser'],
            'Nissan' => ['Altima','Patrol','X-Trail'],
            'Hyundai' => ['Elantra','Sonata','Tucson'],
            'Kia' => ['Sportage','Sorento','Cerato'],
            'Honda' => ['Civic','Accord','CR-V'],
        ];

        foreach ($data as $brandName => $models) {
            $brand = Brand::where('name', $brandName)->first();
            if (!$brand) continue; // brand seeder should have inserted it
            foreach ($models as $modelName) {
                CarModel::firstOrCreate([
                    'brand_id' => $brand->id,
                    'name' => $modelName,
                ]);
            }
        }
    }
}
