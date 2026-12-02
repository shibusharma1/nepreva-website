<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>
        {{ !empty($data->meta_keyword) ? ($data->meta_keyword) : 'Nepreva | Global Finance & Accounting Delivery Partner' }}
    </title>
    {{-- <title>
        {{ !empty($data->post_title) || !empty($data->post_type)
            ? ($data->post_title ?? $data->post_type) . ' | ' . config('app.name')
            : 'Nepreva | Global Finance & Accounting Delivery Partner' }}
    </title> --}}
    {{-- Dynamic SEO Description --}}
    <meta name="description"
        content="{{ $data->meta_description ?? 'Chartered Accountant-led accounting, audit support and finance delivery for international firms and businesses. Dedicated teams, partner governance, delivered from Nepal.' }}">

    {{-- Dynamic SEO Keywords --}}
    @if (!empty($data->meta_keyword))
        <meta name="keywords" content="{{ $data->meta_keyword }}">
    @endif
    @if (config('app.seo_indexing'))
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}">
        @include('themes.default.common.seo')
    @else
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('themes-assets/img/favicon.svg') }}">
    <link rel="icon" type="image/webp" href="{{ asset('themes-assets/img/favicon.webp') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('themes-assets/img/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('themes-assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <a class="skip" href="#main">Skip to content</a>
    <div class="scrim" id="scrim"></div>
    @include('themes.default.common.svg-icons')
    @include('themes.default.common.navbar')
