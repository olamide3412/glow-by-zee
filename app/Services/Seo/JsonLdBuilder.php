<?php

namespace App\Services\Seo;

use App\Models\Setting;

class JsonLdBuilder
{
    public static function getBaseUrl(): string
    {
        return rtrim((string) (Setting::get('website_url') ?: config('app.url') ?: url('/')), '/');
    }

    public static function getLogoUrl(): string
    {
        $siteLogo = Setting::get('site_logo_url');
        if (!empty($siteLogo)) {
            return str_starts_with($siteLogo, 'http') ? $siteLogo : url($siteLogo);
        }
        return url('/images/logo.png');
    }

    protected static function getSameAs(): array
    {
        return array_values(array_filter([
            Setting::get('instagram_url'),
            Setting::get('facebook_url'),
            Setting::get('tiktok_url'),
            Setting::get('twitter_url'),
            Setting::get('youtube_url'),
            Setting::get('linkedin_url'),
        ], fn ($url) => !empty(trim((string) $url))));
    }

    public static function website(): array
    {
        $base = self::getBaseUrl();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $base . '/#website',
            'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
            'alternateName' => 'GlowByZee',
            'url' => $base . '/',
            'inLanguage' => 'en-GB',
            'description' => 'A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.',
            'publisher' => [
                '@id' => $base . '/#organization',
            ],
        ];
    }

    public static function organization(): array
    {
        $base = self::getBaseUrl();
        $phone = Setting::get('phone', '07450031259');
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $base . '/#organization',
            'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
            'alternateName' => 'GlowByZee',
            'url' => $base . '/',
            'logo' => self::getLogoUrl(),
            'image' => url('/images/og-default.jpg'),
            'email' => Setting::get('email', 'glowbyzeeglitz@gmail.com'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => normalize_uk_phone($phone),
                'contactType' => 'customer service',
                'areaServed' => 'GB',
                'availableLanguage' => 'en-GB',
            ],
        ];

        $sameAs = self::getSameAs();
        if (!empty($sameAs)) {
            $data['sameAs'] = $sameAs;
        }

        return $data;
    }

    public static function localBusiness(): array
    {
        $base = self::getBaseUrl();
        $phone = Setting::get('phone', '07450031259');
        $address = trim((string) Setting::get('address', 'United Kingdom'));
        $hours = trim((string) Setting::get('hours', ''));

        $postalAddress = [
            '@type' => 'PostalAddress',
            'addressCountry' => 'GB',
        ];
        if ($address !== '' && strcasecmp($address, 'United Kingdom') !== 0) {
            $postalAddress['streetAddress'] = $address;
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BeautySalon',
            '@id' => $base . '/#localbusiness',
            'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
            'url' => $base . '/',
            'logo' => self::getLogoUrl(),
            'image' => url('/images/og-default.jpg'),
            'telephone' => normalize_uk_phone($phone),
            'email' => Setting::get('email', 'glowbyzeeglitz@gmail.com'),
            'address' => $postalAddress,
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'United Kingdom',
            ],
        ];

        if ($hours !== '') {
            $data['openingHours'] = $hours;
        }

        $sameAs = self::getSameAs();
        if (!empty($sameAs)) {
            $data['sameAs'] = $sameAs;
        }

        return $data;
    }

    public static function service($service): array
    {
        $base = self::getBaseUrl();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->name,
            'description' => $service->summary,
            'serviceType' => $service->category?->name ?? 'Beauty & Aesthetics Treatment',
            'audience' => [
                '@type' => 'PeopleAudience',
                'requiredMinAge' => 18,
            ],
            'provider' => [
                '@type' => 'BeautySalon',
                '@id' => $base . '/#localbusiness',
                'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'United Kingdom',
            ],
            'url' => $base . "/services/{$service->slug}",
        ];
    }

    public static function webPage(string $type, string $name, string $description, string $url): array
    {
        $base = self::getBaseUrl();

        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => $name,
            'description' => $description,
            'url' => $url,
            'inLanguage' => 'en-GB',
            'isPartOf' => [
                '@id' => $base . '/#website',
            ],
        ];
    }

    public static function faqPage(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($item) => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['answer'],
                ],
            ], $faqs),
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $videos
     * @return array<int, array<string, mixed>>
     */
    public static function videoObjects(array $videos): array
    {
        $base = self::getBaseUrl();

        return array_map(fn ($video) => [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $video['title'],
            'description' => $video['description'],
            'thumbnailUrl' => [$video['thumbnail_url']],
            'uploadDate' => $video['upload_date'],
            'contentUrl' => $video['url'],
            'embedUrl' => $base . '/',
            'inLanguage' => 'en-GB',
            'publisher' => [
                '@type' => 'Organization',
                '@id' => $base . '/#organization',
                'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::getLogoUrl(),
                ],
            ],
        ], $videos);
    }

    public static function breadcrumbs(array $items): array
    {
        $itemList = [];
        $position = 1;

        foreach ($items as $name => $url) {
            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $name,
                'item' => $url,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemList,
        ];
    }
}
