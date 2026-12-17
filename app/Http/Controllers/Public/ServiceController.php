<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\Seo\JsonLdBuilder;
use App\Services\Seo\SeoData;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        $categories = ServiceCategory::with(['services' => function ($q) {
            $q->published()->orderBy('sort_order');
        }])->orderBy('sort_order')->get();

        $breadcrumbs = [
            'Home' => url('/'),
            'Treatments' => url('/services'),
        ];
        $desc = 'Explore skin & facial care, injectables, body contouring, wood therapy, beauty and wellness treatments at GlowByZee Aesthetics Clinic in the UK.';

        $seo = (new SeoData(
            title: 'Treatments & Services',
            description: $desc,
            keywords: 'beauty treatments UK, facial therapy, skin booster, wood therapy, cavitation, waist line contouring, lymphatic drainage, massage therapy, waxing, IV vitamin drip',
            jsonLd: [
                JsonLdBuilder::webPage('CollectionPage', 'Treatments & Services', $desc, url('/services')),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('Services/Index', [
            'categories' => $categories,
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }

    public function show(string $slug): Response
    {
        $service = Service::published()
            ->where('slug', $slug)
            ->with(['category'])
            ->firstOrFail();

        $relatedServices = Service::published()
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->take(4)
            ->get(['id', 'name', 'slug', 'summary', 'icon']);

        $breadcrumbs = [
            'Home' => url('/'),
            'Treatments' => url('/services'),
            $service->name => url("/services/{$service->slug}"),
        ];

        $categoryName = $service->category?->name ?? 'Aesthetics Treatment';
        $seo = (new SeoData(
            title: $service->name,
            description: $service->summary ?: "{$service->name} at GlowByZee Aesthetics Clinic in the United Kingdom. Personalised consultation and suitability assessment.",
            keywords: "{$service->name}, {$service->name} UK, {$categoryName}",
            jsonLd: [
                JsonLdBuilder::service($service),
                JsonLdBuilder::breadcrumbs($breadcrumbs),
            ],
            breadcrumbs: $breadcrumbs
        ))->toArray();

        return Inertia::render('Services/Show', [
            'service' => $service,
            'relatedServices' => $relatedServices,
            'seo' => $seo,
        ])->withViewData(['meta' => $seo]);
    }
}
