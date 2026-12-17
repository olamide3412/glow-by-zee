<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $this->getAuthUser('web'),
                'check' => $this->isAuthenticated(),
                'type' => $this->getAuthType(),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'message' => fn () => $request->session()->get('message'),
                'success_tracking' => fn () => $request->session()->get('success_tracking'),
                'booking_reference' => fn () => $request->session()->get('booking_reference'),
                'whatsapp_link' => fn () => $request->session()->get('whatsapp_link'),
            ],
            'site' => function () {
                $phone = Setting::get('phone', '07450031259');
                $whatsapp = Setting::get('whatsapp', '+447450031259');
                $socials = array_values(array_filter([
                    ['key' => 'instagram', 'label' => 'Instagram', 'icon' => 'instagram', 'url' => Setting::get('instagram_url', '')],
                    ['key' => 'facebook', 'label' => 'Facebook', 'icon' => 'facebook', 'url' => Setting::get('facebook_url', '')],
                    ['key' => 'tiktok', 'label' => 'TikTok', 'icon' => 'tiktok', 'url' => Setting::get('tiktok_url', '')],
                    ['key' => 'twitter', 'label' => 'X (Twitter)', 'icon' => 'x-twitter', 'url' => Setting::get('twitter_url', '')],
                    ['key' => 'youtube', 'label' => 'YouTube', 'icon' => 'youtube', 'url' => Setting::get('youtube_url', '')],
                    ['key' => 'linkedin', 'label' => 'LinkedIn', 'icon' => 'linkedin', 'url' => Setting::get('linkedin_url', '')],
                ], fn ($item) => !empty(trim((string) $item['url']))));

                return [
                    'name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
                    'short_name' => 'GlowByZee',
                    'logo_url' => ($rawLogo = Setting::get('site_logo_url'))
                        ? (str_starts_with($rawLogo, 'http') ? $rawLogo : url($rawLogo))
                        : asset('images/logo.png'),
                    'tagline' => Setting::get('tagline', 'Enhancing Beauty. Inspiring Confidence. Creating Your Glow.'),
                    'phone' => $phone,
                    'phone_international' => $phone ? normalize_uk_phone($phone) : '+447450031259',
                    'whatsapp' => $whatsapp,
                    'email' => Setting::get('email', 'glowbyzeeglitz@gmail.com'),
                    'website_url' => Setting::get('website_url', ''),
                    'address' => Setting::get('address', 'United Kingdom'),
                    'hours' => Setting::get('hours', ''),
                    'coverage_scope' => Setting::get('coverage_scope', 'United Kingdom'),
                    'legal_entity_name' => Setting::get('legal_entity_name', ''),
                    'company_number' => Setting::get('company_number', ''),
                    'vat_number' => Setting::get('vat_number', ''),
                    'practitioner_note' => Setting::get('practitioner_note', ''),
                    'instagram_url' => Setting::get('instagram_url', ''),
                    'facebook_url' => Setting::get('facebook_url', ''),
                    'tiktok_url' => Setting::get('tiktok_url', ''),
                    'twitter_url' => Setting::get('twitter_url', ''),
                    'youtube_url' => Setting::get('youtube_url', ''),
                    'linkedin_url' => Setting::get('linkedin_url', ''),
                    'socials' => $socials,
                    'founder' => [
                        'name' => Setting::get('about_founder_name', ''),
                        'title' => Setting::get('about_founder_title', ''),
                        'bio' => Setting::get('about_founder_bio', ''),
                        'image' => Setting::get('about_founder_image', ''),
                    ],
                    'enable_profile_download' => filter_var(Setting::get('enable_company_profile_download', 'true'), FILTER_VALIDATE_BOOLEAN),
                    'company_profile_url' => Setting::get('company_profile_url', '/docs/glowbyzee-company-profile.pdf'),
                    'blog_banner_url' => Setting::get('blog_banner_url', ''),
                ];
            },
            'support' => function () {
                $phone = Setting::get('phone', '07450031259');
                $whatsapp = Setting::get('whatsapp', '+447450031259');

                return [
                    'phone' => $phone,
                    'phone_international' => $phone ? normalize_uk_phone($phone) : '+447450031259',
                    'phone_whatsapp' => preg_replace('/[^\d]/', '', normalize_uk_phone($whatsapp ?: '+447450031259')),
                    'whatsapp' => $whatsapp,
                    'email' => Setting::get('email', 'glowbyzeeglitz@gmail.com'),
                    'location' => Setting::get('address', 'United Kingdom'),
                    'hours' => Setting::get('hours', ''),
                ];
            },
            'nav' => [
                'service_categories' => fn () => \App\Models\ServiceCategory::with([
                    'services' => fn ($q) => $q->published()->orderBy('sort_order')->select('id', 'category_id', 'name', 'slug'),
                ])->orderBy('sort_order')->get(['id', 'name', 'slug', 'icon', 'description']),
                'has_blog_posts' => fn () => \App\Models\BlogPost::where('status', 'published')->exists(),
                'has_testimonials' => fn () => \App\Models\Testimony::where('status', 'approved')->exists(),
            ],
            'csrf_token' => csrf_token(),
            'turnstileSiteKey' => config('services.turnstile.site_key'),
        ];
    }

    protected function getAuthUser($guard)
    {
        return fn () => Auth::guard($guard)->check() ? Auth::guard($guard)->user() : null;
    }

    protected function isAuthenticated()
    {
        return fn () => Auth::guard('web')->check();
    }

    protected function getAuthType()
    {
        return Auth::guard('web')->check() ? 'staff' : null;
    }
}
