<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Blog;
use App\Models\Offer;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Handle search requests (AJAX and regular)
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $query = trim($query);

        // If query is empty, return empty results
        if (empty($query)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'cars' => [],
                    'blogs' => [],
                    'offers' => [],
                    'total' => 0
                ]);
            }
            return view('search.results', [
                'query' => '',
                'cars' => collect([]),
                'blogs' => collect([]),
                'offers' => collect([]),
                'total' => 0
            ]);
        }

        $locale = app()->getLocale();
        $results = $this->performSearch($query, $locale);
        $homePageHeadings = $this->searchHomePageHeadings($query, $locale);

        // If AJAX request, return JSON
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'cars' => $results['cars']->map(function ($car) {
                    return [
                        'id' => $car->id,
                        'title' => $car->carModel->brand->name . ' ' . $car->carModel->name . ' ' . $car->year,
                        'url' => route('cars.show', $car),
                        'price' => $car->price,
                        'image' => $car->primary_image_url ?? asset('images/default-car.jpg'),
                        'type' => 'car'
                    ];
                }),
                'blogs' => $results['blogs']->map(function ($blog) {
                    return [
                        'id' => $blog->id,
                        'title' => $blog->getLocalizedTitle(),
                        'url' => $blog->url,
                        'excerpt' => $blog->getLocalizedExcerpt(),
                        'image' => $blog->featured_image_url,
                        'type' => 'blog'
                    ];
                }),
                'offers' => $results['offers']->map(function ($offer) {
                    return [
                        'id' => $offer->id,
                        'title' => $offer->title,
                        'url' => route('offers.index') . '#offer-' . $offer->id,
                        'description' => $offer->description,
                        'type' => 'offer'
                    ];
                }),
                'headings' => $homePageHeadings,
                'total' => $results['total'] + count($homePageHeadings)
            ]);
        }

        // Regular request, return view
        return view('search.results', [
            'query' => $query,
            'cars' => $results['cars'],
            'blogs' => $results['blogs'],
            'offers' => $results['offers'],
            'headings' => $homePageHeadings,
            'total' => $results['total'] + count($homePageHeadings)
        ]);
    }

    /**
     * Perform search across all models
     */
    private function performSearch(string $query, string $locale)
    {
        $searchTerm = '%' . $query . '%';

        // Search Cars
        $cars = Car::with(['carModel.brand', 'images'])
            ->where(function ($q) use ($searchTerm) {
                $q->whereHas('carModel', function ($modelQuery) use ($searchTerm) {
                    $modelQuery->where('name', 'LIKE', $searchTerm)
                        ->orWhereHas('brand', function ($brandQuery) use ($searchTerm) {
                            $brandQuery->where('name', 'LIKE', $searchTerm);
                        });
                })
                ->orWhere('trim', 'LIKE', $searchTerm)
                ->orWhere('year', 'LIKE', $searchTerm)
                ->orWhere('color', 'LIKE', $searchTerm)
                ->orWhere('fuel_type', 'LIKE', $searchTerm)
                ->orWhere('transmission', 'LIKE', $searchTerm);
            })
            ->limit(10)
            ->get();

        // Search Blogs
        $blogs = Blog::published()
            ->where(function ($q) use ($searchTerm, $locale) {
                if ($locale === 'ar') {
                    $q->where('title_ar', 'LIKE', $searchTerm)
                      ->orWhere('content_ar', 'LIKE', $searchTerm)
                      ->orWhere('excerpt_ar', 'LIKE', $searchTerm);
                }
                $q->orWhere('title', 'LIKE', $searchTerm)
                  ->orWhere('content', 'LIKE', $searchTerm)
                  ->orWhere('excerpt', 'LIKE', $searchTerm);
            })
            ->limit(10)
            ->get();

        // Search Offers
        $offers = Offer::where('validity', '>=', now())
            ->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', $searchTerm)
                  ->orWhere('description', 'LIKE', $searchTerm);
            })
            ->limit(10)
            ->get();

        $total = $cars->count() + $blogs->count() + $offers->count();

        return [
            'cars' => $cars,
            'blogs' => $blogs,
            'offers' => $offers,
            'total' => $total
        ];
    }

    /**
     * Search home page headings and content
     */
    private function searchHomePageHeadings(string $query, string $locale): array
    {
        $query = strtolower(trim($query));
        $results = [];

        // Define home page headings and their keywords
        $headings = [
            [
                'keywords' => ['new cars', 'new car', 'سيارات جديدة', 'جديدة', 'سيارة جديدة'],
                'title' => $locale === 'ar' ? 'سيارات جديدة' : 'New Cars',
                'url' => route('cars.new'),
                'description' => $locale === 'ar' ? 'تصفح مجموعة السيارات الجديدة' : 'Browse our collection of new cars',
                'section' => 'hero'
            ],
            [
                'keywords' => ['used cars', 'used car', 'سيارات مستعملة', 'مستعملة', 'سيارة مستعملة'],
                'title' => $locale === 'ar' ? 'سيارات مستعملة' : 'Used Cars',
                'url' => route('cars.used'),
                'description' => $locale === 'ar' ? 'تصفح مجموعة السيارات المستعملة' : 'Browse our collection of used cars',
                'section' => 'hero'
            ],
            [
                'keywords' => ['featured', 'featured cars', 'سيارات مميزة', 'مميزة'],
                'title' => $locale === 'ar' ? 'السيارات المميزة' : 'Featured Cars',
                'url' => route('home') . '#featured-cars',
                'description' => $locale === 'ar' ? 'أفضل السيارات المختارة بعناية' : 'Best cars carefully selected',
                'section' => 'featured'
            ],
            [
                'keywords' => ['latest', 'latest cars', 'أحدث', 'أحدث السيارات'],
                'title' => $locale === 'ar' ? 'أحدث السيارات' : 'Latest Cars',
                'url' => route('home') . '#latest-cars',
                'description' => $locale === 'ar' ? 'أحدث الإضافات إلى مجموعتنا' : 'Latest additions to our collection',
                'section' => 'latest'
            ],
            [
                'keywords' => ['warranty', 'one year', 'year warranty', 'ضمان', 'سنة', 'ضمان سنة', 'ضمان لمدة سنة'],
                'title' => $locale === 'ar' ? 'ضمان لمدة سنة على العربيات المستعملة' : 'Warranty for one year on used cars',
                'url' => route('home') . '#offers',
                'description' => $locale === 'ar' ? 'ضمان شامل لمدة سنة على جميع السيارات المستعملة' : 'Comprehensive one-year warranty on all used cars',
                'section' => 'offers'
            ],
            [
                'keywords' => ['maintenance', 'free maintenance', 'صيانة', 'صيانة مجانية', 'اول صيانة'],
                'title' => $locale === 'ar' ? 'أول صيانة مجانا و خصم 20% على الصيانات الأخرى' : 'First maintenance free and 20% discount on other maintenances',
                'url' => route('home') . '#offers',
                'description' => $locale === 'ar' ? 'صيانة مجانية للصيانة الأولى وخصم على الصيانات التالية' : 'Free first maintenance and discount on subsequent maintenances',
                'section' => 'offers'
            ],
            [
                'keywords' => ['exchange', '7 days', 'return', 'استرجاع', 'أيام', '7 أيام', 'سبعة أيام'],
                'title' => $locale === 'ar' ? '7 أيام استرجاع العربية المستعملة' : '7 days exchange for used cars',
                'url' => route('home') . '#offers',
                'description' => $locale === 'ar' ? 'إمكانية استرجاع أو استبدال السيارة خلال 7 أيام' : 'Return or exchange option within 7 days',
                'section' => 'offers'
            ],
            [
                'keywords' => ['provide', 'car you need', 'don\'t have', 'نوفر', 'العربية', 'محتاجها', 'مش عندنا'],
                'title' => $locale === 'ar' ? 'بنقدر نوفرلك العربية اللي محتاجها حتي لو مش عندنا' : 'We can provide you with the car you need even if we don\'t have it',
                'url' => route('home') . '#offers',
                'description' => $locale === 'ar' ? 'نوفر لك السيارة التي تحتاجها حتى لو لم تكن متوفرة لدينا' : 'We can find and provide the car you need',
                'section' => 'offers'
            ],
            [
                'keywords' => ['hotline', 'hot line', '17508', 'خط', 'ساخن', 'خط ساخن'],
                'title' => $locale === 'ar' ? 'خط الساخن: 17508' : 'Hot line: 17508',
                'url' => route('home'),
                'description' => $locale === 'ar' ? 'اتصل بنا على الخط الساخن' : 'Contact us on our hotline',
                'section' => 'banner'
            ],
            [
                'keywords' => ['why choose', 'why choose us', 'لماذا', 'لماذا نحن', 'اخترنا'],
                'title' => $locale === 'ar' ? 'لماذا تختارنا' : 'Why Choose Us',
                'url' => route('home') . '#why-choose-us',
                'description' => $locale === 'ar' ? 'اكتشف ما يجعلنا مختلفين' : 'Discover what makes us different',
                'section' => 'why-choose'
            ],
            [
                'keywords' => ['quality', 'guarantee', 'جودة', 'ضمان الجودة'],
                'title' => $locale === 'ar' ? 'ضمان الجودة' : 'Quality Guarantee',
                'url' => route('home') . '#why-choose-us',
                'description' => $locale === 'ar' ? 'جميع سياراتنا مفحوصة ومعتمدة' : 'All our cars are inspected and certified',
                'section' => 'why-choose'
            ],
            [
                'keywords' => ['best prices', 'best price', 'أفضل', 'أسعار', 'أفضل الأسعار'],
                'title' => $locale === 'ar' ? 'أفضل الأسعار' : 'Best Prices',
                'url' => route('home') . '#why-choose-us',
                'description' => $locale === 'ar' ? 'أسعار تنافسية وعروض مميزة' : 'Competitive prices and special offers',
                'section' => 'why-choose'
            ],
            [
                'keywords' => ['financing', 'easy financing', 'تقسيط', 'تقسيط سهل'],
                'title' => $locale === 'ar' ? 'تقسيط سهل' : 'Easy Financing',
                'url' => route('home') . '#why-choose-us',
                'description' => $locale === 'ar' ? 'خطط تقسيط مرنة ومناسبة' : 'Flexible and suitable installment plans',
                'section' => 'why-choose'
            ],
            [
                'keywords' => ['after sales', 'after sale', 'خدمة', 'خدمة ما بعد البيع'],
                'title' => $locale === 'ar' ? 'خدمة ما بعد البيع' : 'After Sales Service',
                'url' => route('home') . '#why-choose-us',
                'description' => $locale === 'ar' ? 'دعم مستمر بعد الشراء' : 'Ongoing support after purchase',
                'section' => 'why-choose'
            ],
            [
                'keywords' => ['statistics', 'stats', '2025', 'إحصائيات', 'إحصائياتنا'],
                'title' => $locale === 'ar' ? 'إحصائياتنا في 2025' : 'Our Statistics in 2025',
                'url' => route('home') . '#statistics',
                'description' => $locale === 'ar' ? 'إنجازاتنا وأرقامنا' : 'Our achievements and numbers',
                'section' => 'statistics'
            ],
            [
                'keywords' => ['buy', 'buy car', 'شراء', 'شراء سيارة'],
                'title' => $locale === 'ar' ? 'شراء سيارة' : 'Buy a Car',
                'url' => route('buy.form'),
                'description' => $locale === 'ar' ? 'ابحث عن السيارة المثالية لك' : 'Find your perfect car',
                'section' => 'cta'
            ],
            [
                'keywords' => ['sell', 'sell car', 'بيع', 'بيع سيارة'],
                'title' => $locale === 'ar' ? 'بيع سيارتك' : 'Sell Your Car',
                'url' => route('sell.form'),
                'description' => $locale === 'ar' ? 'بيع سيارتك بسهولة' : 'Sell your car easily',
                'section' => 'cta'
            ],
        ];

        // Search through headings
        foreach ($headings as $heading) {
            foreach ($heading['keywords'] as $keyword) {
                if (stripos($keyword, $query) !== false || stripos($query, $keyword) !== false) {
                    $results[] = [
                        'id' => 'heading-' . md5($heading['url']),
                        'title' => $heading['title'],
                        'url' => $heading['url'],
                        'description' => $heading['description'],
                        'type' => 'heading',
                        'section' => $heading['section']
                    ];
                    break; // Avoid duplicates
                }
            }
        }

        // Remove duplicates based on URL
        $uniqueResults = [];
        $seenUrls = [];
        foreach ($results as $result) {
            if (!in_array($result['url'], $seenUrls)) {
                $uniqueResults[] = $result;
                $seenUrls[] = $result['url'];
            }
        }

        return $uniqueResults;
    }
}

