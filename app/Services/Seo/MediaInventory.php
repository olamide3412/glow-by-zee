<?php

namespace App\Services\Seo;

class MediaInventory
{
    /**
     * Scan public/videos for clinic videos in natural sorted order.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function clinicVideos(): array
    {
        $videosDir = public_path('videos');
        if (!is_dir($videosDir)) {
            return [];
        }

        $files = glob($videosDir . '/*.{mp4,webm,MP4,WEBM}', GLOB_BRACE) ?: [];
        natsort($files);

        $videos = [];
        $index = 1;
        foreach (array_values($files) as $file) {
            $name = basename($file);
            $mtime = filemtime($file) ?: time();
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $relativeSrc = '/videos/' . rawurlencode($name);
            $baseUrl = JsonLdBuilder::getBaseUrl();

            $videos[] = [
                'index' => $index,
                'name' => $name,
                'title' => "Inside GlowByZee Aesthetics Clinic — Clinic Moment {$index}",
                'description' => 'A look inside GlowByZee Aesthetics Clinic in the United Kingdom — personalised beauty, skin and wellness care.',
                'src' => $relativeSrc,
                'url' => $baseUrl . $relativeSrc,
                'thumbnail_url' => $baseUrl . '/images/og-default.jpg',
                'mime_type' => $ext === 'webm' ? 'video/webm' : 'video/mp4',
                'upload_date' => date('c', $mtime),
                'lastmod' => date('c', $mtime),
            ];
            $index++;
        }

        return $videos;
    }
}
