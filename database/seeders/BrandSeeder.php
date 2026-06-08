<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Toyota','Nissan','Hyundai','Kia','Honda','Ford','Chevrolet','BMW','Mercedes','Audi','Lexus','Mazda'
        ];

        foreach ($brands as $name) {
            Brand::firstOrCreate(['name' => $name]);
        }
    }
}
