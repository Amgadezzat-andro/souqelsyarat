<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class EgyptianBrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            // Popular Egyptian Market Brands
            ['name' => 'Toyota', 'name_ar' => 'تويوتا'],
            ['name' => 'Nissan', 'name_ar' => 'نيسان'],
            ['name' => 'Hyundai', 'name_ar' => 'هيونداي'],
            ['name' => 'Kia', 'name_ar' => 'كيا'],
            ['name' => 'Honda', 'name_ar' => 'هوندا'],
            ['name' => 'Mitsubishi', 'name_ar' => 'ميتسوبيشي'],
            ['name' => 'Suzuki', 'name_ar' => 'سوزوكي'],
            ['name' => 'Mazda', 'name_ar' => 'مازدا'],
            ['name' => 'Subaru', 'name_ar' => 'سوبارو'],
            ['name' => 'Isuzu', 'name_ar' => 'إيسوزو'],
            
            // European Brands
            ['name' => 'BMW', 'name_ar' => 'بي إم دبليو'],
            ['name' => 'Mercedes-Benz', 'name_ar' => 'مرسيدس بنز'],
            ['name' => 'Audi', 'name_ar' => 'أودي'],
            ['name' => 'Volkswagen', 'name_ar' => 'فولكس فاجن'],
            ['name' => 'Peugeot', 'name_ar' => 'بيجو'],
            ['name' => 'Renault', 'name_ar' => 'رينو'],
            ['name' => 'Opel', 'name_ar' => 'أوبل'],
            ['name' => 'Skoda', 'name_ar' => 'سكودا'],
            ['name' => 'Seat', 'name_ar' => 'سيات'],
            ['name' => 'Fiat', 'name_ar' => 'فيات'],
            
            // American Brands
            ['name' => 'Chevrolet', 'name_ar' => 'شيفروليه'],
            ['name' => 'Ford', 'name_ar' => 'فورد'],
            ['name' => 'Jeep', 'name_ar' => 'جيب'],
            ['name' => 'Dodge', 'name_ar' => 'دودج'],
            ['name' => 'Cadillac', 'name_ar' => 'كاديلاك'],
            ['name' => 'Buick', 'name_ar' => 'بويك'],
            
            // Chinese Brands (Growing in Egypt)
            ['name' => 'BYD', 'name_ar' => 'بي واي دي'],
            ['name' => 'Geely', 'name_ar' => 'جلي'],
            ['name' => 'Chery', 'name_ar' => 'شيري'],
            ['name' => 'Great Wall', 'name_ar' => 'جريت وول'],
            ['name' => 'JAC', 'name_ar' => 'جاك'],
            ['name' => 'MG', 'name_ar' => 'إم جي'],
            ['name' => 'Haval', 'name_ar' => 'هافال'],
            
            // Luxury Brands
            ['name' => 'Lexus', 'name_ar' => 'لكزس'],
            ['name' => 'Infiniti', 'name_ar' => 'إنفينيتي'],
            ['name' => 'Acura', 'name_ar' => 'أكيورا'],
            ['name' => 'Genesis', 'name_ar' => 'جينيسيس'],
            ['name' => 'Porsche', 'name_ar' => 'بورش'],
            ['name' => 'Jaguar', 'name_ar' => 'جاكوار'],
            ['name' => 'Land Rover', 'name_ar' => 'لاند روفر'],
            ['name' => 'Range Rover', 'name_ar' => 'رينج روفر'],
            ['name' => 'Bentley', 'name_ar' => 'بنتلي'],
            ['name' => 'Rolls-Royce', 'name_ar' => 'رولز رويس'],
            ['name' => 'Ferrari', 'name_ar' => 'فيراري'],
            ['name' => 'Lamborghini', 'name_ar' => 'لامبورغيني'],
            ['name' => 'Maserati', 'name_ar' => 'مازيراتي'],
            ['name' => 'Aston Martin', 'name_ar' => 'أستون مارتن'],
            
            // Commercial Vehicles
            ['name' => 'Isuzu', 'name_ar' => 'إيسوزو'],
            ['name' => 'Hino', 'name_ar' => 'هينو'],
            ['name' => 'Iveco', 'name_ar' => 'إيفيكو'],
            ['name' => 'MAN', 'name_ar' => 'مان'],
            ['name' => 'Volvo', 'name_ar' => 'فولفو'],
            ['name' => 'Scania', 'name_ar' => 'سكانيا'],
            
            // Other Popular Brands in Egypt
            ['name' => 'Daihatsu', 'name_ar' => 'دايهاتسو'],
            ['name' => 'SsangYong', 'name_ar' => 'سانج يونج'],
            ['name' => 'Proton', 'name_ar' => 'بروتون'],
            ['name' => 'Perodua', 'name_ar' => 'بيرودوا'],
            ['name' => 'Tata', 'name_ar' => 'تاتا'],
            ['name' => 'Mahindra', 'name_ar' => 'ماهيندرا'],
            ['name' => 'Force', 'name_ar' => 'فورس'],
            ['name' => 'Ashok Leyland', 'name_ar' => 'أشوك ليلاند'],
        ];

        foreach ($brands as $brandData) {
            Brand::firstOrCreate(
                ['name' => $brandData['name']],
                $brandData
            );
        }
    }
}
