<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimony;
use App\Services\Seo\JsonLdBuilder;
use App\Services\Seo\MediaInventory;
use App\Services\Seo\SeoData;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $categories = ServiceCategory::with(['services' => function ($q) {
            $q->published()->orderBy('sort_order')->select('id', 'category_id', 'name', 'slug', 'summary', 'icon');
        }])->orderBy('sort_order')->get();

        $featuredServices = Service::published()
            ->featured()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $testimonials = Testimony::where('status', 'approved')
            ->latest()
            ->take(6)
            ->get(['id', 'name', 'occupation', 'rating', 'message']);

        $clinicVideos = MediaInventory::clinicVideos();

        $jsonLd = [
            JsonLdBuilder::organization(),
            ...JsonLdBuilder::videoObjects($clinicVideos),
        ];

        $seo = new SeoData(
            title: 'GlowByZee Aesthetics Clinic | Beauty, Aesthetics & Wellness in the UK',
            description: 'Enhancing Beauty. Inspiring Confidence. Creating Your Glow. Personalised beauty, skin, body contouring and wellness treatments in the United Kingdom.',
            keywords: 'facial therapy, wood therapy, maderotherapy, cavitation, body contouring, waist line, lymphatic drainage, skin booster, IV vitamin drip, waxing',
            jsonLd: $jsonLd
        );

        $seoArray = $seo->toArray();

        return Inertia::render('Home', [
            'heroSlides' => json_decode(\App\Models\Setting::get('hero_slides', '[]'), true) ?: [],
            'categories' => $categories,
            'featuredServices' => $featuredServices,
            'testimonials' => $testimonials,
            'clinicVideos' => $clinicVideos,
            'seo' => $seoArray,
        ])->withViewData(['meta' => $seoArray]);
    }
}
