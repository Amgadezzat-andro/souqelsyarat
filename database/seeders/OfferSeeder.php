<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offer;
use Illuminate\Support\Carbon; // not strictly needed but available

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'title' => 'Winter Service Package',
                'description' => 'Discounted full inspection and service for winter readiness.',
                'validity' => now()->addMonth(),
            ],
            [
                'title' => 'New Year Financing Deal',
                'description' => 'Special low-interest financing on select 2024/2025 models.',
                'validity' => now()->addMonths(2),
            ],
        ];

        foreach ($offers as $data) {
            Offer::create($data);
        }
    }
}
