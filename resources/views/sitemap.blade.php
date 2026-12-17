{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">

    <!-- Home Page (includes primary brand image & embedded clinic videos) -->
    <url>
        <loc>{{ $baseUrl }}/</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
        <image:image>
            <image:loc>{{ $ogImage }}</image:loc>
            <image:title>GlowByZee Aesthetics Clinic — Beauty, Aesthetics &amp; Wellness</image:title>
        </image:image>
        @foreach ($videos as $video)
        <video:video>
            <video:thumbnail_loc>{{ $video['thumbnail_url'] }}</video:thumbnail_loc>
            <video:title>{{ $video['title'] }}</video:title>
            <video:description>{{ $video['description'] }}</video:description>
            <video:content_loc>{{ $video['url'] }}</video:content_loc>
            <video:publication_date>{{ $video['upload_date'] }}</video:publication_date>
            <video:family_friendly>yes</video:family_friendly>
            <video:live>no</video:live>
        </video:video>
        @endforeach
    </url>

    <!-- Core Public Pages -->
    <url>
        <loc>{{ $baseUrl }}/about</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
        <image:image>
            <image:loc>{{ $ogImage }}</image:loc>
            <image:title>About GlowByZee Aesthetics Clinic</image:title>
        </image:image>
        @if (!empty($founderImage))
        <image:image>
            <image:loc>{{ $founderImage }}</image:loc>
            <image:title>GlowByZee Aesthetics Clinic — Inside the Clinic</image:title>
        </image:image>
        @endif
    </url>

    <url>
        <loc>{{ $baseUrl }}/services</loc>
        <lastmod>{{ $servicesLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    <url>
        <loc>{{ $baseUrl }}/book</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>

    <url>
        <loc>{{ $baseUrl }}/contact</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <url>
        <loc>{{ $baseUrl }}/faq</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    @if ($posts->isNotEmpty())
    <url>
        <loc>{{ $baseUrl }}/blog</loc>
        <lastmod>{{ $blogLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endif

    @if ($hasTestimonials)
    <url>
        <loc>{{ $baseUrl }}/testimonials</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    @endif

    <!-- Legal Pages -->
    <url>
        <loc>{{ $baseUrl }}/privacy-policy</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.4</priority>
    </url>

    <url>
        <loc>{{ $baseUrl }}/terms</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.4</priority>
    </url>

    <!-- Published Treatment Pages -->
    @foreach ($services as $service)
    <url>
        <loc>{{ $baseUrl }}/services/{{ $service->slug }}</loc>
        @if ($service->updated_at)
        <lastmod>{{ $service->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        <image:image>
            <image:loc>{{ $ogImage }}</image:loc>
            <image:title>{{ $service->name }} — GlowByZee Aesthetics Clinic</image:title>
        </image:image>
    </url>
    @endforeach

    <!-- Published Journal / Blog Posts -->
    @foreach ($posts as $post)
    <url>
        <loc>{{ $baseUrl }}/blog/{{ $post->slug }}</loc>
        @if ($post->updated_at)
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
        @endif
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
        <image:image>
            <image:loc>{{ $post->cover_image ? (str_starts_with($post->cover_image, 'http') ? $post->cover_image : $baseUrl . '/' . ltrim($post->cover_image, '/')) : $ogImage }}</image:loc>
            <image:title>{{ $post->title }}</image:title>
        </image:image>
    </url>
    @endforeach

</urlset>
