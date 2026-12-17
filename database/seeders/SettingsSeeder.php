<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'company_name' => 'GlowByZee Aesthetics Clinic',
            'tagline' => 'Enhancing Beauty. Inspiring Confidence. Creating Your Glow.',
            'closing_tagline' => 'Where Beauty Meets Confidence. Where Self-Care Becomes a Lifestyle.',
            'phone' => '07450031259',
            'phone_whatsapp' => '447450031259',
            'whatsapp' => '+447450031259',
            'email' => 'glowbyzeeglitz@gmail.com',
            'notification_email' => 'glowbyzeeglitz@gmail.com',
            'website_url' => '',
            'instagram_url' => 'https://www.instagram.com/glowbyzeeaestheticsclinic',
            'facebook_url' => '',
            'tiktok_url' => '',
            'twitter_url' => '',
            'youtube_url' => '',
            'linkedin_url' => '',
            'address' => 'United Kingdom',
            'coverage_scope' => 'United Kingdom',
            'hours' => '',
            'legal_entity_name' => '',
            'company_number' => '',
            'vat_number' => '',
            'vat_percent' => '0',
            'practitioner_note' => '',
            'about_founder_image' => '/images/clinic/founder-clinic.jpg',
            'enable_company_profile_download' => 'true',
            'company_profile_url' => '/docs/glowbyzee-company-profile.pdf',
            'hero_slides' => json_encode([]),
            'hero_title' => 'Enhancing Beauty. Inspiring Confidence. Creating Your Glow.',
            'hero_subtitle' => 'A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.',
        ];

        foreach ($settings as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
