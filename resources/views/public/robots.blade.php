User-agent: *
@if($disallowAll)
Disallow: /
@else
Disallow: /dashboard/
Disallow: /dashboard/*
Disallow: /profile
Disallow: /notifications
{{ $customRules ?? '' }}
@endif

Sitemap: {{ $sitemapUrl }}
