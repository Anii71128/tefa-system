<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TEFA') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div x-data="{ sidebarOpen: true, open: false }" class="min-h-screen bg-[#F3F4F6]">

        @include('layouts.navigation')

        <div class="min-h-screen pt-16 transition-all duration-300 ease-in-out lg:pt-[76px]"
            :class="sidebarOpen ? 'lg:ml-[250px]' : 'lg:ml-[88px]'">
            @isset($header)
                <header>
                    {{ $header }}
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>

    </div>
</body>

</html>