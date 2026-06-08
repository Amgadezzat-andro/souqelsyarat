<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarModel;
use App\Models\Car;

class EgyptianCarSeeder extends Seeder
{
    public function run(): void
    {
        $carModels = CarModel::with('brand')->get();
        if ($carModels->isEmpty()) return;

        // Egyptian market realistic data
        $fuelTypes = ['petrol', 'diesel', 'hybrid'];
        $transmissions = ['automatic', 'manual'];
        $colors = [
            'White' => 'أبيض',
            'Black' => 'أسود', 
            'Silver' => 'فضي',
            'Gray' => 'رمادي',
            'Blue' => 'أزرق',
            'Red' => 'أحمر',
            'Green' => 'أخضر',
            'Brown' => 'بني',
            'Gold' => 'ذهبي',
            'Beige' => 'بيج'
        ];
        $conditions = ['new', 'used'];
        $statuses = ['available', 'hot', 'new', 'sold'];
        
        // Popular trims in Egyptian market
        $trims = [
            'Base' => 'أساسي',
            'Standard' => 'عادي',
            'Comfort' => 'راحة',
            'Luxury' => 'فاخر',
            'Premium' => 'مميز',
            'Sport' => 'رياضي',
            'Limited' => 'محدود',
            'Executive' => 'تنفيذي',
            'Elite' => 'نخبة',
            'Ultimate' => 'أقصى'
        ];

        // Price ranges based on brand and model popularity in Egypt
        $priceRanges = [
            'Toyota' => ['min' => 200000, 'max' => 2000000],
            'Nissan' => ['min' => 150000, 'max' => 1500000],
            'Hyundai' => ['min' => 120000, 'max' => 800000],
            'Kia' => ['min' => 100000, 'max' => 700000],
            'Honda' => ['min' => 180000, 'max' => 1200000],
            'Mitsubishi' => ['min' => 130000, 'max' => 900000],
            'BMW' => ['min' => 400000, 'max' => 3000000],
            'Mercedes-Benz' => ['min' => 500000, 'max' => 4000000],
            'Volkswagen' => ['min' => 200000, 'max' => 1000000],
            'Peugeot' => ['min' => 150000, 'max' => 800000],
            'Renault' => ['min' => 100000, 'max' => 600000],
            'Chevrolet' => ['min' => 120000, 'max' => 800000],
            'Ford' => ['min' => 150000, 'max' => 1000000],
            'BYD' => ['min' => 80000, 'max' => 300000],
            'Geely' => ['min' => 90000, 'max' => 350000],
            'Chery' => ['min' => 70000, 'max' => 250000],
        ];

        // Popular models with specific trim variations
        $popularModels = [
            'Toyota Corolla' => ['Base', 'Standard', 'Comfort', 'Luxury'],
            'Toyota Camry' => ['Standard', 'Comfort', 'Luxury', 'Premium'],
            'Nissan Sunny' => ['Base', 'Standard', 'Comfort'],
            'Nissan Sentra' => ['Standard', 'Comfort', 'Luxury'],
            'Hyundai Elantra' => ['Base', 'Standard', 'Comfort', 'Premium'],
            'Kia Cerato' => ['Standard', 'Comfort', 'Luxury'],
            'Honda Civic' => ['Base', 'Standard', 'Sport', 'Premium'],
            'Mitsubishi Lancer' => ['Base', 'Standard', 'Sport'],
            'BMW 3 Series' => ['Standard', 'Luxury', 'Sport', 'M Sport'],
            'Mercedes-Benz C-Class' => ['Standard', 'Luxury', 'AMG Line'],
        ];

        foreach ($carModels as $model) {
            $brandName = $model->brand->name;
            $modelName = $model->name;
            $fullModelName = $brandName . ' ' . $modelName;
            
            // Get price range for this brand
            $priceRange = $priceRanges[$brandName] ?? ['min' => 100000, 'max' => 500000];
            
            // Get trims for popular models, otherwise use random selection
            $modelTrims = $popularModels[$fullModelName] ?? array_slice(array_keys($trims), 0, rand(2, 4));
            
            // Create 3-8 cars per model based on popularity
            $carCount = in_array($fullModelName, array_keys($popularModels)) ? rand(5, 8) : rand(3, 5);
            
            for ($i = 0; $i < $carCount; $i++) {
                $year = rand(2015, 2025);
                $isNew = $year >= 2023;
                $condition = $isNew ? 'new' : 'used';
                
                // Mileage based on condition and year
                $mileage = $isNew ? rand(0, 10000) : rand(10000, 200000);
                
                // Price based on condition, year, and brand
                $basePrice = rand($priceRange['min'], $priceRange['max']);
                if ($condition === 'used') {
                    $basePrice = $basePrice * (0.4 + (2025 - $year) * 0.1); // Depreciation
                }
                $price = round($basePrice, -3); // Round to nearest 1000
                
                // Status based on condition and price
                $status = $condition === 'new' ? 'new' : 
                         ($price < $priceRange['min'] * 0.6 ? 'hot' : 'available');
                
                // Random chance for sold status
                if (rand(1, 10) === 1) {
                    $status = 'sold';
                }
                
                Car::create([
                    'car_model_id' => $model->id,
                    'trim' => $modelTrims[array_rand($modelTrims)],
                    'year' => $year,
                    'mileage' => $mileage,
                    'fuel_type' => $fuelTypes[array_rand($fuelTypes)],
                    'transmission' => $transmissions[array_rand($transmissions)],
                    'color' => array_rand($colors),
                    'price' => $price,
                    'condition' => $condition,
                    'status' => $status,
                ]);
            }
        }
    }
}
