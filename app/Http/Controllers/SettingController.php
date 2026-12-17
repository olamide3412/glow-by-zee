<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index()
    {
        $heroSlides = json_decode(Setting::get('hero_slides', '[]'), true) ?: [];

        return Inertia::render('Auth/Settings', [
            'settings' => [
                'enable_company_profile_download' => filter_var(Setting::get('enable_company_profile_download', 'true'), FILTER_VALIDATE_BOOLEAN),
                'company_profile_url' => Setting::get('company_profile_url', '/docs/glowbyzee-company-profile.pdf') ?: '/docs/glowbyzee-company-profile.pdf',
                'hero_slides' => $heroSlides,
                'company_name' => Setting::get('company_name', 'GlowByZee Aesthetics Clinic'),
                'phone' => Setting::get('phone', '07450031259'),
                'whatsapp' => Setting::get('whatsapp', '+447450031259'),
                'email' => Setting::get('email', 'glowbyzeeglitz@gmail.com'),
                'notification_email' => Setting::get('notification_email', Setting::get('email', 'glowbyzeeglitz@gmail.com')),
                'website_url' => Setting::get('website_url', ''),
                'address' => Setting::get('address', 'United Kingdom'),
                'hours' => Setting::get('hours', ''),
                // Social links (blank = hidden on public site)
                'instagram_url' => Setting::get('instagram_url', 'https://www.instagram.com/glowbyzeeaestheticsclinic'),
                'facebook_url' => Setting::get('facebook_url', ''),
                'tiktok_url' => Setting::get('tiktok_url', ''),
                'twitter_url' => Setting::get('twitter_url', ''),
                'youtube_url' => Setting::get('youtube_url', ''),
                'linkedin_url' => Setting::get('linkedin_url', ''),
                // Legal & Business Entity
                'legal_entity_name' => Setting::get('legal_entity_name', ''),
                'company_number' => Setting::get('company_number', ''),
                'vat_number' => Setting::get('vat_number', ''),
                'practitioner_note' => Setting::get('practitioner_note', ''),
                // Founder & Branding
                'about_founder_name' => Setting::get('about_founder_name', ''),
                'about_founder_title' => Setting::get('about_founder_title', ''),
                'about_founder_bio' => Setting::get('about_founder_bio', ''),
                'about_founder_image' => Setting::get('about_founder_image', ''),
                'site_logo_url' => Setting::get('site_logo_url', ''),
                'blog_banner_url' => Setting::get('blog_banner_url', ''),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_logo_url' => 'nullable|string|max:500',
            'enable_company_profile_download' => 'required|boolean',
            'company_profile_url' => 'nullable|string|max:500',
            'company_profile_file' => 'nullable|file|mimes:pdf|max:30720',
            'hero_slides' => 'nullable|array',
            'company_name' => 'nullable|string|max:200',
            'phone' => 'nullable|string|max:100',
            'whatsapp' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:200',
            'notification_email' => 'nullable|email|max:200',
            'website_url' => 'nullable|url|max:300',
            'address' => 'nullable|string|max:500',
            'hours' => 'nullable|string|max:300',
            'instagram_url' => 'nullable|url|max:300',
            'facebook_url' => 'nullable|url|max:300',
            'tiktok_url' => 'nullable|url|max:300',
            'twitter_url' => 'nullable|url|max:300',
            'youtube_url' => 'nullable|url|max:300',
            'linkedin_url' => 'nullable|url|max:300',
            'legal_entity_name' => 'nullable|string|max:200',
            'company_number' => 'nullable|string|max:100',
            'vat_number' => 'nullable|string|max:100',
            'practitioner_note' => 'nullable|string|max:1000',
            'about_founder_name' => 'nullable|string|max:200',
            'about_founder_title' => 'nullable|string|max:200',
            'about_founder_bio' => 'nullable|string',
            'about_founder_image' => 'nullable|string|max:500',
            'blog_banner_url' => 'nullable|string|max:500',
        ]);

        Setting::set('enable_company_profile_download', $validated['enable_company_profile_download'] ? 'true' : 'false');

        if ($request->hasFile('company_profile_file')) {
            $file = $request->file('company_profile_file');
            $fileName = 'glowbyzee-company-profile-' . time() . '.pdf';
            if (!file_exists(public_path('docs'))) {
                mkdir(public_path('docs'), 0755, true);
            }
            $file->move(public_path('docs'), $fileName);
            Setting::set('company_profile_url', '/docs/' . $fileName);
        } elseif (array_key_exists('company_profile_url', $validated)) {
            Setting::set('company_profile_url', $validated['company_profile_url'] ?? '');
        }

        if (array_key_exists('company_name', $validated)) {
            Setting::set('company_name', $validated['company_name'] ?: 'GlowByZee Aesthetics Clinic');
        }

        if (array_key_exists('whatsapp', $validated)) {
            $rawWa = $validated['whatsapp'] ?? '';
            Setting::set('whatsapp', $rawWa);
            $cleanWa = $rawWa ? preg_replace('/[^0-9]/', '', normalize_uk_phone($rawWa)) : '';
            Setting::set('phone_whatsapp', $cleanWa);
        }

        $heroSlides = [];
        if (isset($validated['hero_slides']) && is_array($validated['hero_slides'])) {
            foreach ($validated['hero_slides'] as $slide) {
                if (!empty($slide['value']) && in_array($slide['type'] ?? '', ['link', 'upload'])) {
                    $heroSlides[] = [
                        'type' => $slide['type'],
                        'value' => $slide['value'],
                    ];
                }
            }
        }
        Setting::set('hero_slides', json_encode($heroSlides));

        $stringKeys = [
            'phone', 'email', 'notification_email', 'website_url', 'address', 'hours',
            'instagram_url', 'facebook_url', 'tiktok_url', 'twitter_url', 'youtube_url', 'linkedin_url',
            'legal_entity_name', 'company_number', 'vat_number', 'practitioner_note',
            'about_founder_name', 'about_founder_title', 'about_founder_bio', 'about_founder_image',
            'blog_banner_url', 'site_logo_url',
        ];

        foreach ($stringKeys as $key) {
            if (array_key_exists($key, $validated)) {
                Setting::set($key, trim((string) ($validated[$key] ?? '')));
            }
        }

        return redirect()->back()->with('message', 'Settings updated successfully!');
    }
}
