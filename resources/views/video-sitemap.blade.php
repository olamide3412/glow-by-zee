{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">
    @if (!empty($videos))
    <url>
        <loc>{{ $baseUrl }}/</loc>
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
    @endif
</urlset>
