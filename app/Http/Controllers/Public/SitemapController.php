<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimony;
use App\Services\Seo\JsonLdBuilder;
use App\Services\Seo\MediaInventory;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $services = Service::published()
            ->with('category:id,name')
            ->orderBy('sort_order')
            ->get(['id', 'category_id', 'name', 'slug', 'summary', 'updated_at']);

        $posts = BlogPost::published()
            ->latest('published_at')
            ->get(['title', 'slug', 'cover_image', 'updated_at', 'published_at']);

        $hasTestimonials = Testimony::where('status', 'approved')->exists();
        $videos = MediaInventory::clinicVideos();

        $latestService = $services->max('updated_at');
        $latestSetting = Setting::max('updated_at');
        $latestPost = $posts->max('updated_at');
        $latestVideo = collect($videos)->max('lastmod');

        $homeLastMod = collect([$latestService, $latestSetting, $latestVideo])
            ->filter()
            ->map(fn ($d) => \Carbon\Carbon::parse($d))
            ->max()
            ?? now();

        $servicesLastMod = $latestService ? \Carbon\Carbon::parse($latestService) : $homeLastMod;
        $blogLastMod = $latestPost ? \Carbon\Carbon::parse($latestPost) : $homeLastMod;

        $baseUrl = JsonLdBuilder::getBaseUrl();
        $rawFounderImg = trim((string) Setting::get('about_founder_image', '/images/clinic/founder-clinic.jpg'));
        $founderImage = $rawFounderImg !== ''
            ? (str_starts_with($rawFounderImg, 'http') ? $rawFounderImg : $baseUrl . '/' . ltrim($rawFounderImg, '/'))
            : null;

        $content = view('sitemap', [
            'baseUrl' => $baseUrl,
            'services' => $services,
            'posts' => $posts,
            'videos' => $videos,
            'hasTestimonials' => $hasTestimonials,
            'homeLastMod' => $homeLastMod->toAtomString(),
            'servicesLastMod' => $servicesLastMod->toAtomString(),
            'blogLastMod' => $blogLastMod->toAtomString(),
            'ogImage' => $baseUrl . '/images/og-default.jpg',
            'founderImage' => $founderImage,
        ])->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('X-Robots-Tag', 'noindex, follow');
    }

    public function videoSitemap(): Response
    {
        $videos = MediaInventory::clinicVideos();

        $content = view('video-sitemap', [
            'baseUrl' => JsonLdBuilder::getBaseUrl(),
            'videos' => $videos,
        ])->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('X-Robots-Tag', 'noindex, follow');
    }

    public function robots(): Response
    {
        $domain = rtrim((string) (Setting::get('website_url') ?: request()->getSchemeAndHttpHost()), '/');

        $robots = "User-agent: *\n" .
            "Disallow: /dashboard\n" .
            "Disallow: /admin\n" .
            "Disallow: /login\n" .
            "Disallow: /invoices\n" .
            "Disallow: /i/\n" .
            "Allow: /\n\n" .
            "Sitemap: {$domain}/sitemap.xml\n" .
            "Sitemap: {$domain}/video-sitemap.xml\n";

        return response($robots, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
