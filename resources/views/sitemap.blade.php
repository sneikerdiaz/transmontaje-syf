@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
    <url>
        <loc>{{ $page }}</loc>
    </url>
@endforeach
@foreach ($projects as $project)
    <url>
        <loc>{{ $project['url'] }}</loc>
        @if (!empty($project['lastmod']))<lastmod>{{ $project['lastmod'] }}</lastmod>@endif
    </url>
@endforeach
</urlset>
