<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarModel;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $carModels = CarModel::all();
        if ($carModels->isEmpty()) return;

        $fuel = ['petrol','diesel','hybrid'];
        $transmissions = ['automatic','manual'];
        $colors = ['White','Black','Silver','Gray','Blue','Red'];
        $conditions = ['new','used'];
        $statuses = ['available','hot','new'];

        // create sample inventory
        foreach ($carModels as $model) {
            foreach (range(1,2) as $i) { // two cars per model
                Car::create([
                    'car_model_id' => $model->id,
                    'trim' => 'Base',
                    'year' => fake()->numberBetween(2018, 2025),
                    'mileage' => fake()->numberBetween(0, 150000),
                    'fuel_type' => fake()->randomElement($fuel),
                    'transmission' => fake()->randomElement($transmissions),
                    'color' => fake()->randomElement($colors),
                    'price' => fake()->numberBetween(50000, 250000),
                    'condition' => fake()->randomElement($conditions),
                    'status' => fake()->randomElement($statuses),
                ]);
            }
        }
    }
}
