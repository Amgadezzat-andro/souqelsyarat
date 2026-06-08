<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Services\SeoService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts
     */
    public function index()
    {
        $posts = Blog::published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        // SEO Data
        $siteName = __('navigation.site_name');
        $blogTitle = app()->getLocale() === 'ar' ? 'المدونة' : 'Blog';
        $seoTitle = $blogTitle . ' - ' . $siteName;
        $defaultDescription = app()->getLocale() === 'ar' 
            ? "اقرأ أحدث مقالاتنا حول السيارات ونصائح الشراء والصيانة والمزيد. ابقَ على اطلاع بآخر الأخبار من {$siteName}."
            : "Read our latest blog posts about cars, car buying tips, maintenance guides, and more. Stay updated with the latest news from {$siteName}.";
        $defaultKeywords = app()->getLocale() === 'ar'
            ? 'مدونة سيارات، نصائح السيارات، صيانة السيارات، سيارات مستعملة، دليل شراء السيارات'
            : 'car blog, car tips, car maintenance, used cars, car buying guide';
        
        $seoData = [
            'title' => $seoTitle,
            'description' => SeoService::generateDescription($defaultDescription),
            'keywords' => $defaultKeywords,
            'url' => route('blog.index'),
            'type' => 'website',
            'image' => asset('images/logo.png'),
        ];

        // Structured data for blog listing
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => $seoTitle,
            'description' => $defaultDescription,
            'url' => route('blog.index'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => route('home')
            ],
            'blogPost' => $posts->map(function ($post) {
                return [
                    '@type' => 'BlogPosting',
                    'headline' => $post->meta_title ?: $post->title,
                    'description' => $post->meta_description ?: $post->excerpt,
                    'image' => $post->meta_image_url,
                    'url' => $post->url,
                    'datePublished' => $post->published_at->toISOString(),
                    'author' => [
                        '@type' => 'Organization',
                        'name' => __('navigation.site_name')
                    ]
                ];
            })->toArray()
        ];

        return view('blog.index', [
            'posts' => $posts,
            'seoTitle' => $seoData['title'],
            'seoDescription' => $seoData['description'],
            'seoKeywords' => $seoData['keywords'],
            'seoUrl' => $seoData['url'],
            'seoType' => $seoData['type'],
            'seoImage' => $seoData['image'],
            'seoStructuredData' => $structuredData,
        ]);
    }

    /**
     * Display the specified blog post
     */
    public function show($slug)
    {
        $post = Blog::published()
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $post->increment('views');

        // Get related posts
        $relatedPosts = Blog::published()
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // SEO Data
        $siteName = __('navigation.site_name');
        $seoTitle = ($post->meta_title ?: $post->title) . ' - ' . $siteName;
        $seoDescription = $post->meta_description ?: SeoService::generateDescription($post->excerpt ?: strip_tags($post->content));
        $defaultKeywords = app()->getLocale() === 'ar'
            ? 'مدونة سيارات، نصائح السيارات'
            : 'car blog, car tips';
        $seoKeywords = $post->meta_keywords ?: $defaultKeywords;

        // Breadcrumbs
        $blogTitle = app()->getLocale() === 'ar' ? 'المدونة' : 'Blog';
        $breadcrumbs = SeoService::generateBreadcrumbStructuredData([
            ['name' => __('navigation.home'), 'url' => route('home')],
            ['name' => $blogTitle, 'url' => route('blog.index')],
            ['name' => $post->title, 'url' => $post->url],
        ]);

        // Structured data for blog post
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $seoDescription,
            'image' => $post->meta_image_url,
            'datePublished' => $post->published_at->toISOString(),
            'dateModified' => $post->updated_at->toISOString(),
            'author' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => route('home')
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png')
                ]
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $post->url
            ],
            'wordCount' => str_word_count(strip_tags($post->content)),
            'timeRequired' => 'PT' . $post->reading_time . 'M',
        ];

        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'seoTitle' => $seoTitle,
            'seoDescription' => $seoDescription,
            'seoKeywords' => $seoKeywords,
            'seoUrl' => $post->url,
            'seoType' => 'article',
            'seoImage' => $post->meta_image_url,
            'seoPublishedTime' => $post->published_at->toISOString(),
            'seoStructuredData' => $structuredData,
            'seoBreadcrumbs' => $breadcrumbs,
        ]);
    }
}
