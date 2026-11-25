@php
    $cssUrl = \Modules\VisualBuilder\VisualBuilderServiceProvider::assetUrl('visual-builder.css');
    $jsUrl = \Modules\VisualBuilder\VisualBuilderServiceProvider::assetUrl('visual-builder.js');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-frontend-theme="{{ function_exists('setting') ? setting('frontend_theme', 'ocean') : 'ocean' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title inertia>{{ config('app.name', 'Celios CMS') }} — Visual Designer</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="{{ $cssUrl }}" />
        <script type="module" src="{{ $jsUrl }}" @nonce></script>
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-surface text-on-surface min-h-screen">
        @inertia
    </body>
</html>
