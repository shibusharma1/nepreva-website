
@php
    /*
    |--------------------------------------------------------------------------
    | NEPREVA - Centralized SEO, AEO & GEO Configuration
    |--------------------------------------------------------------------------
    | Dynamic SEO metadata and structured data for all frontend pages.
    */
    // ---------------------------------------------------------
    // 1. SITE CONFIGURATION
    // ---------------------------------------------------------
    $site_url = rtrim(config('app.url'), '/');
    $site_name = 'Nepreva Global Solutions';
    $default_title = 'Nepreva | Global Finance & Accounting Delivery Partner';
    $default_description = 'Chartered Accountant-led accounting, audit support and finance delivery for international firms and businesses. Dedicated teams, partner governance, delivered from Nepal.';
    $default_image = $site_url . '/assets/img/logo-colour.webp';

    // ---------------------------------------------------------
    // 2. CURRENT PAGE INFORMATION
    // ---------------------------------------------------------
    $page = $data ?? null;
    $page_title = data_get($page, 'post_title');
    $page_type = data_get($page, 'post_type');
    $meta_description = data_get($page, 'meta_description');
    $meta_keyword = data_get($page, 'meta_keyword');
    $clean_title = strip_tags(html_entity_decode(
        filled($page_title)
            ? $page_title
            : (filled($page_type) ? $page_type : $default_title),
        ENT_QUOTES,
        'UTF-8'
    ));

    $clean_description = strip_tags(html_entity_decode(
        filled($meta_description) ? $meta_description : $default_description,
        ENT_QUOTES,
        'UTF-8'
    ));

    $clean_keywords = filled($meta_keyword)
        ? strip_tags($meta_keyword)
        : null;
    // ---------------------------------------------------------
    // 3. URL AND ROUTE IDENTIFICATION
    // ---------------------------------------------------------
    $current_path = trim(request()->path(), '/');
    $current_url = request()->url();
    $is_home = $current_path === '';
    $route_name = request()->route()?->getName();
    $segments = array_values(array_filter(
        explode('/', $current_path)
    ));

    /*
     * Your routes:
     *
     * product/{uri}
     * {parent}/{uri}.html
     * {uri}.html
     */
    $is_service_page = (
        $route_name === 'page.pagedetail'
        && ($segments[0] ?? '') === 'services'
    );

    // ---------------------------------------------------------
    // 4. PAGE TYPE IDENTIFICATION
    // ---------------------------------------------------------
    $normalized_page_type = strtolower(trim((string) $page_type));
    $is_article_page = in_array($normalized_page_type, [
        'why-nepreva',
        'contact',
        'services',
        'faq',
        'insight',
        'how-we-work',
        'careers',
    ], true);

    $is_faq_page = in_array(
        strtolower((string) ($segments[count($segments) - 1] ?? '')),
        ['faq', 'faqs', 'frequently-asked-questions'],
        true
    );

    // ---------------------------------------------------------
    // 5. CANONICAL URL
    // ---------------------------------------------------------

    /*
     * request()->url() excludes:
     * - Query strings
     * - URL fragments (#wn-advantage)
     */

    $canonical_url = $is_home
        ? $site_url . '/'
        : $current_url;

    // ---------------------------------------------------------
    // 6. INDEXING CONFIGURATION
    // ---------------------------------------------------------

    $is_indexable = (bool) config('app.seo_indexing');

    $meta_robots = $is_indexable ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' : 'noindex, nofollow';

    // ---------------------------------------------------------
    // 7. OPEN GRAPH CONFIGURATION
    // ---------------------------------------------------------
    $og_type = $is_article_page ? 'article' : 'website';
    $og_image = $default_image;

    // ---------------------------------------------------------
    // 8. DYNAMIC BREADCRUMBS
    // ---------------------------------------------------------

    $breadcrumbs = [
        [
            'name' => 'Home',
            'url' => $site_url . '/',
        ],
    ];

    if ($is_service_page) {
        $breadcrumbs[] = [
            'name' => 'services',
            'url' => $site_url . '/services',
        ];
    }

    if (!$is_home) {
        $breadcrumbs[] = [
            'name' => $clean_title,
            'url' => $canonical_url,
        ];
    }

    // ---------------------------------------------------------
    // 9. ORGANIZATION SCHEMA
    // ---------------------------------------------------------

    $organization_schema = [
        '@type' => 'AccountingService',
        '@id' => $site_url . '/#organization',
        'name' => $site_name,
        'url' => $site_url . '/',
        'logo' => [
            '@type' => 'ImageObject',
            '@id' => $site_url . '/#logo',
            'url' => $og_image,
            'contentUrl' => $og_image,
            'caption' => $site_name,
        ],
        'image' => $og_image,
        'description' => $default_description,
        'email' => 'hello@nepreva.com',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Kathmandu',
            'addressRegion' => 'Bagmati',
            'addressCountry' => 'NP',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
        ],
        'areaServed' => [
            [
                '@type' => 'Country',
                'name' => 'United Kingdom',
            ],
            [
                '@type' => 'Country',
                'name' => 'Canada',
            ],
            [
                '@type' => 'Country',
                'name' => 'Australia',
            ],
            [
                '@type' => 'Country',
                'name' => 'United Arab Emirates',
            ],
            [
                '@type' => 'Country',
                'name' => 'United States',
            ],
            [
                '@type' => 'Country',
                'name' => 'Mauritius',
            ],
        ],
        'knowsAbout' => [
            'Chartered Accounting',
            'Audit & Assurance Support',
            'Accounting & Bookkeeping',
            'Financial Reporting',
            'FP&A & Financial Modelling',
            'Virtual CFO Support',
            'Tax & Compliance Support',
            'Payroll Processing',
            'Employer of Record (EOR) in Nepal',
        ],
        'parentOrganization' => [
            '@type' => 'Organization',
            'name' => 'NBSM',
            'description' => 'Independent member of Moore Global',
        ],
    ];

    // ---------------------------------------------------------
    // 10. WEBSITE SCHEMA
    // ---------------------------------------------------------
    $website_schema = [
        '@type' => 'WebSite',
        '@id' => $site_url . '/#website',
        'url' => $site_url . '/',
        'name' => $site_name,
        'description' => $default_description,
        'publisher' => [
            '@id' => $site_url . '/#organization',
        ],
        'inLanguage' => 'en',
    ];

    // ---------------------------------------------------------
    // 11. BREADCRUMB SCHEMA
    // ---------------------------------------------------------
    $breadcrumb_schema = [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical_url . '/#breadcrumb',
        'itemListElement' => [],
    ];

    foreach ($breadcrumbs as $index => $breadcrumb) {
        $breadcrumb_schema['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $breadcrumb['name'],
            'item' => $breadcrumb['url'],
        ];
    }

    // ---------------------------------------------------------
    // 12. CURRENT PAGE SCHEMA
    // ---------------------------------------------------------
    if ($is_service_page) {
        // Service pages: /services/{uri}.html
        $page_schema = [
            '@type' => 'Service',
            '@id' => $canonical_url . '/#service',
            'name' => $clean_title,
            'serviceType' => $clean_title,
            'description' => $clean_description,
            'url' => $canonical_url,
            'provider' => [
                '@id' => $site_url . '/#organization',
            ],
            'areaServed' => [
                '@type' => 'GeoShape',
                'name' => 'Global',
            ],
        ];

    } elseif ($is_article_page) {
        // Article / Blog / Insight pages
        $page_schema = [
            '@type' => 'Article',
            '@id' => $canonical_url . '/#article',
            'headline' => $clean_title,
            'description' => $clean_description,
            'articleSection' => $page_type,
            'inLanguage' => 'en',
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonical_url,
            ],
            'publisher' => [
                '@id' => $site_url . '/#organization',
            ],
            'author' => [
                '@id' => $site_url . '/#organization',
            ],
        ];
    } else {
        // About, Contact, Why Nepreva, Build Your Delivery Team, etc.
        $page_schema = [
            '@type' => 'WebPage',
            '@id' => $canonical_url . '/#webpage',
            'url' => $canonical_url,
            'name' => $clean_title,
            'description' => $clean_description,
            'isPartOf' => [
                '@id' => $site_url . '/#website',
            ],
            'about' => [
                '@id' => $site_url . '/#organization',
            ],
            'inLanguage' => 'en',
            'breadcrumb' => [
                '@id' => $canonical_url . '/#breadcrumb',
            ],
        ];
    }

    // ---------------------------------------------------------
    // 13. COMPLETE JSON-LD GRAPH
    // ---------------------------------------------------------
    $schema_graph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $organization_schema,
            $website_schema,
            $breadcrumb_schema,
            $page_schema,
        ],
    ];

@endphp

{{-- =========================================================
     SEO META TAGS
========================================================= --}}
<meta name="robots" content="{{ $meta_robots }}">
<link rel="canonical" href="{{ $canonical_url }}">
<meta name="author" content="Nepreva Global Solutions">
<meta name="publisher" content="Nepreva Global Solutions">
@if($clean_keywords)
    <meta name="keywords" content="{{ $clean_keywords }}">
@endif
{{-- =========================================================
     GEOGRAPHIC SEO
========================================================= --}}
<meta name="geo.region" content="NP-BA">
<meta name="geo.placename" content="Kathmandu">
<meta name="geo.position" content="27.7172;85.3240">
<meta name="ICBM" content="27.7172, 85.3240">
{{-- =========================================================
     OPEN GRAPH / FACEBOOK / LINKEDIN
========================================================= --}}
<meta property="og:locale" content="en_US">
<meta property="og:type" content="{{ $og_type }}">
<meta property="og:site_name" content="{{ $site_name }}">
<meta property="og:title" content="{{ $clean_title }}">
<meta property="og:description" content="{{ $clean_description }}">
<meta property="og:url" content="{{ $canonical_url }}">
<meta property="og:image" content="{{ $og_image }}">
<meta property="og:image:width" content="640">
<meta property="og:image:height" content="140">
<meta property="og:image:alt" content="{{ $site_name }}">
@if($is_article_page)
    <meta property="article:publisher" content="{{ $site_url }}">
@endif

{{-- =========================================================
     TWITTER / X CARDS
========================================================= --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $clean_title }}">
<meta name="twitter:description" content="{{ $clean_description }}">
<meta name="twitter:image" content="{{ $og_image }}">
<meta name="twitter:image:alt" content="{{ $site_name }}">

{{-- =========================================================
     STRUCTURED DATA / JSON-LD
========================================================= --}}
<script type="application/ld+json">
{!! json_encode(
    $schema_graph,
    JSON_UNESCAPED_SLASHES
    | JSON_UNESCAPED_UNICODE
    | JSON_HEX_TAG
    | JSON_HEX_AMP
    | JSON_HEX_APOS
    | JSON_HEX_QUOT
    | JSON_INVALID_UTF8_SUBSTITUTE
) !!}
</script>
