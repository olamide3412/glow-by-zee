<?php

namespace Tests\Feature;

use Database\Seeders\CatalogSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_is_valid_and_includes_pages_images_and_videos(): void
    {
        $this->seed([CatalogSeeder::class, SettingsSeeder::class]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertHeader('X-Robots-Tag', 'noindex, follow');

        $content = $response->getContent();
        $xml = @simplexml_load_string($content);
        $this->assertNotFalse($xml, 'sitemap.xml must be valid XML');

        $this->assertStringContainsString('xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"', $content);
        $this->assertStringContainsString('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', $content);
        $this->assertStringContainsString('<video:video>', $content);
        $this->assertStringContainsString('clinic-reel-1.mp4', $content);
        $this->assertStringContainsString('/services/wood-therapy', $content);
        $this->assertStringContainsString('/book', $content);
        $this->assertStringContainsString('/about', $content);
        $this->assertStringContainsString('/contact', $content);
        $this->assertStringContainsString('/faq', $content);
        $this->assertStringContainsString('/privacy-policy', $content);
        $this->assertStringContainsString('/terms', $content);
        $this->assertStringNotContainsString('/equipment', $content);
        $this->assertStringNotContainsString('/packages', $content);
        $this->assertStringNotContainsString('<loc>' . url('/blog') . '</loc>', $content);
    }

    public function test_video_sitemap_xml_is_valid_and_lists_clinic_videos(): void
    {
        $response = $this->get('/video-sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $content = $response->getContent();
        $this->assertNotFalse(@simplexml_load_string($content), 'video-sitemap.xml must be valid XML');
        $this->assertStringContainsString('<video:content_loc>', $content);
        $this->assertStringContainsString('clinic-reel-1.mp4', $content);
    }

    public function test_robots_txt_includes_both_sitemaps_and_disallows_admin(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $this->assertStringContainsString('User-agent: *', $response->getContent());
        $this->assertStringContainsString('Disallow: /admin', $response->getContent());
        $this->assertStringContainsString('Disallow: /dashboard', $response->getContent());
        $this->assertStringContainsString('sitemap.xml', $response->getContent());
        $this->assertStringContainsString('video-sitemap.xml', $response->getContent());
    }

    public function test_public_pages_render_server_side_seo_meta_and_jsonld(): void
    {
        $this->seed([CatalogSeeder::class, SettingsSeeder::class]);

        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('rel="canonical"', $home);
        $this->assertStringContainsString('hreflang="en-GB"', $home);
        $this->assertStringContainsString('BeautySalon', $home);
        $this->assertStringContainsString('VideoObject', $home);

        $faq = $this->get('/faq')->getContent();
        $this->assertStringContainsString('FAQPage', $faq);

        $service = $this->get('/services/facial-therapy')->getContent();
        $this->assertStringContainsString('Facial Therapy', $service);
        $this->assertStringContainsString('"@type":"Service"', $service);

        $login = $this->get('/login')->getContent();
        $this->assertStringContainsString('noindex, nofollow', $login);

        $emptyBlog = $this->get('/blog')->getContent();
        $this->assertStringContainsString('noindex, follow', $emptyBlog);
    }
}
