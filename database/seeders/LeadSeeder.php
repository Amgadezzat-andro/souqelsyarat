<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        // create sample buy leads
        foreach (range(1,10) as $i) {
            Lead::create([
                'lead_type' => 'buy',
                'status' => 'new',
                'type' => 'buy',
                'name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->safeEmail(),
                'car_type_model' => fake()->randomElement(['SUV','Sedan','Truck']),
                'target_price' => fake()->numberBetween(60000,180000),
                'edition_trim' => 'Base',
                'mileage' => fake()->numberBetween(0,120000),
            ]);
        }

        // create sample sell leads
        foreach (range(1,8) as $i) {
            Lead::create([
                'lead_type' => 'sell',
                'status' => 'new',
                'type' => 'sell',
                'name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->safeEmail(),
                'car_type_model' => fake()->randomElement(['Corolla 2020','Civic 2019','Camry 2021']),
                'asking_price' => fake()->numberBetween(40000,150000),
                'mileage' => fake()->numberBetween(10000,180000),
            ]);
        }

        // financing leads
        foreach (range(1,5) as $i) {
            Lead::create([
                'lead_type' => 'financing',
                'status' => 'new',
                'type' => 'financing',
                'name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->safeEmail(),
                'amount' => fake()->numberBetween(80000,200000),
                'budget' => fake()->numberBetween(2000,5000),
            ]);
        }
    }
}
