<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Find Your Perfect Car',
                'title_ar' => 'اعثر على سيارتك المثالية',
                'description' => 'Discover our wide selection of quality used cars at unbeatable prices.',
                'description_ar' => 'اكتشف مجموعتنا الواسعة من السيارات المستعملة عالية الجودة بأسعار لا تقبل المنافسة.',
                'desktop_image' => 'banner-1.jpg',
                'mobile_image' => 'banner-1.jpg',
                'link_url' => '/cars',
                'button_text' => 'View Cars',
                'button_text_ar' => 'عرض السيارات',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Sell Your Car Fast',
                'title_ar' => 'بع سيارتك بسرعة',
                'description' => 'Get the best price for your car with our professional evaluation service.',
                'description_ar' => 'احصل على أفضل سعر لسيارتك مع خدمة التقييم المهنية لدينا.',
                'desktop_image' => 'banner-2.jpg',
                'mobile_image' => 'banner-2.jpg',
                'link_url' => '/sell',
                'button_text' => 'Sell Now',
                'button_text_ar' => 'بع الآن',
                'is_active' => true,
                'sort_order' => 2
            ]
        ];

        foreach ($banners as $bannerData) {
            Banner::create($bannerData);
        }
    }
}