<?php

namespace App\Services\Seo;

use App\Models\Setting;
use Illuminate\Support\Str;

class SeoData
{
    public string $title;
    public string $description;
    public string $canonical;
    public string $robots;
    public string $ogImage;
    public string $ogType;
    public array $jsonLd;
    public array $breadcrumbs;
    public string $keywords;

    public function __construct(
        string $title = '',
        string $description = '',
        string $canonical = '',
        string $robots = 'index, follow',
        ?string $ogImage = null,
        string $ogType = 'website',
        array $jsonLd = [],
        array $breadcrumbs = [],
        ?string $keywords = null
    ) {
        $company = Setting::get('company_name', 'GlowByZee Aesthetics Clinic') ?: 'GlowByZee Aesthetics Clinic';
        $this->title = $title
            ? (str_contains($title, $company) ? $title : "{$title} | {$company}")
            : "{$company} | Beauty, Aesthetics & Wellness in the UK";

        $rawDesc = trim($description ?: 'A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.');
        $this->description = Str::limit(preg_replace('/\s+/', ' ', strip_tags($rawDesc)), 160, '…');

        $baseUrl = rtrim((string) (Setting::get('website_url') ?: config('app.url') ?: url('/')), '/');
        if ($canonical) {
            $this->canonical = $canonical;
        } else {
            $path = '/' . ltrim(request()->path(), '/');
            $this->canonical = $path === '/' ? $baseUrl . '/' : $baseUrl . $path;
        }

        $this->robots = $robots;
        $this->ogImage = $ogImage ?: url('/images/og-default.jpg');
        $this->ogType = $ogType;
        $this->jsonLd = $jsonLd;
        $this->breadcrumbs = $breadcrumbs;

        $baseKeywords = 'GlowByZee Aesthetics Clinic, GlowByZee, beauty clinic UK, aesthetics clinic United Kingdom, personalised skin care, wellness UK';
        $this->keywords = $keywords ? "{$keywords}, {$baseKeywords}" : $baseKeywords;
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'canonical' => $this->canonical,
            'robots' => $this->robots,
            'ogImage' => $this->ogImage,
            'image' => $this->ogImage,
            'ogType' => $this->ogType,
            'type' => $this->ogType,
            'jsonLd' => $this->jsonLd,
            'breadcrumbs' => $this->breadcrumbs,
            'keywords' => $this->keywords,
        ];
    }
}
